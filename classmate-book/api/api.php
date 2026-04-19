<?php
// api/api.php
// 主API接口文件

require_once __DIR__ . '/db.php';

// CORS设置
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$db = Database::getInstance();
$action = $_GET['action'] ?? '';

// 路由处理
switch ($action) {
    // ==================== 公开接口 ====================
    
    // 验证入口姓名
    case 'verify_entrance':
        handle_verify_entrance();
        break;
    
    // 获取系统配置
    case 'get_config':
        handle_get_config();
        break;
    
    // 获取引言页内容
    case 'get_intro':
        handle_get_intro();
        break;
    
    // 获取学生列表
    case 'get_students':
        handle_get_students();
        break;
    
    // 获取学生详情
    case 'get_student':
        handle_get_student();
        break;
    
    // 获取相册列表
    case 'get_albums':
        handle_get_albums();
        break;
    
    // 获取相册照片
    case 'get_photos':
        handle_get_photos();
        break;
    
    // 验证学生密码
    case 'verify_student_password':
        handle_verify_student_password();
        break;
    
    // ==================== 后台接口 ====================
    
    // 管理员登录
    case 'admin_login':
        handle_admin_login();
        break;
    
    // 检查登录状态
    case 'check_admin':
        handle_check_admin();
        break;
    
    // 管理员登出
    case 'admin_logout':
        handle_admin_logout();
        break;
    
    // 获取统计数据
    case 'get_stats':
        handle_get_stats();
        break;
    
    // CRUD操作
    case 'create_student':
        handle_create_student();
        break;
    
    case 'update_student':
        handle_update_student();
        break;
    
    case 'delete_student':
        handle_delete_student();
        break;
    
    case 'update_config':
        handle_update_config();
        break;
    
    case 'upload_file':
        handle_upload_file();
        break;
    
    default:
        json_response(false, '未知操作');
}

// ==================== 处理函数 ====================

// 验证入口姓名
function handle_verify_entrance() {
    global $db;
    
    $data = json_decode(file_get_contents('php://input'), true);
    $name = sanitize($data['name'] ?? '');
    
    if (empty($name)) {
        json_response(false, '请输入姓名');
    }
    
    // 检查加密是否开启
    $encryption = $db->fetchOne(
        "SELECT config_value FROM " . DB_PREFIX . "config WHERE config_key = 'entrance_encryption'"
    );
    
    // 查询学生
    $student = $db->fetchOne(
        "SELECT id, name, avatar FROM " . DB_PREFIX . "students WHERE name = ? AND status = 1",
        [$name]
    );
    
    if ($student) {
        // 生成访问token
        $token = encrypt_data(json_encode([
            'student_id' => $student['id'],
            'name' => $student['name'],
            'time' => time()
        ]));
        
        json_response(true, '验证成功', [
            'token' => $token,
            'student' => $student
        ]);
    }
    
    json_response(false, '姓名不存在，请检查输入或联系管理员');
}

// 获取系统配置
function handle_get_config() {
    global $db;
    
    $configs = $db->fetchAll("SELECT config_key, config_value FROM " . DB_PREFIX . "config");
    $result = [];
    
    foreach ($configs as $config) {
        $result[$config['config_key']] = $config['config_value'];
    }
    
    json_response(true, '', $result);
}

// 获取引言页内容
function handle_get_intro() {
    global $db;
    
    $keys = ['intro_title', 'intro_content', 'intro_developer', 'intro_developer_bio', 'intro_contact'];
    $configs = $db->fetchAll(
        "SELECT config_key, config_value FROM " . DB_PREFIX . "config WHERE config_key IN (" . implode(',', array_fill(0, count($keys), '?')) . ")",
        $keys
    );
    
    $result = [];
    foreach ($configs as $config) {
        $result[$config['config_key']] = $config['config_value'];
    }
    
    json_response(true, '', $result);
}

// 获取学生列表
function handle_get_students() {
    global $db;
    
    $students = $db->fetchAll(
        "SELECT id, name, avatar, bio, motto FROM " . DB_PREFIX . "students WHERE status = 1 ORDER BY id ASC"
    );
    
    json_response(true, '', $students);
}

// 获取学生详情
function handle_get_student() {
    global $db;
    
    $id = (int)($_GET['id'] ?? 0);
    
    if ($id <= 0) {
        json_response(false, '参数错误');
    }
    
    $student = $db->fetchOne(
        "SELECT id, name, avatar, bio, birthday, phone, email, qq, wechat, address, company, position, hobby, motto, background_music, page_background, page_theme, custom_css, posts FROM " . DB_PREFIX . "students WHERE id = ? AND status = 1",
        [$id]
    );
    
    if (!$student) {
        json_response(false, '学生不存在');
    }
    
    // 解析posts JSON
    if ($student['posts']) {
        $student['posts'] = json_decode($student['posts'], true);
    } else {
        $student['posts'] = [];
    }
    
    json_response(true, '', $student);
}

// 获取相册列表
function handle_get_albums() {
    global $db;
    
    $albums = $db->fetchAll(
        "SELECT id, name, description, cover, type FROM " . DB_PREFIX . "albums WHERE status = 1 ORDER BY sort_order ASC, id DESC"
    );
    
    foreach ($albums as &$album) {
        $album['photo_count'] = $db->count(
            "SELECT COUNT(*) FROM " . DB_PREFIX . "photos WHERE album_id = ? AND status = 1",
            [$album['id']]
        );
    }
    
    json_response(true, '', $albums);
}

// 获取相册照片
function handle_get_photos() {
    global $db;
    
    $albumId = (int)($_GET['album_id'] ?? 0);
    
    if ($albumId > 0) {
        $photos = $db->fetchAll(
            "SELECT id, title, description, file_path, is_360, width, height FROM " . DB_PREFIX . "photos WHERE album_id = ? AND status = 1 ORDER BY sort_order ASC, id DESC",
            [$albumId]
        );
    } else {
        $photos = $db->fetchAll(
            "SELECT id, title, description, file_path, is_360, width, height, album_id FROM " . DB_PREFIX . "photos WHERE status = 1 ORDER BY created_at DESC LIMIT 50"
        );
    }
    
    json_response(true, '', $photos);
}

// 验证学生密码
function handle_verify_student_password() {
    global $db;
    
    $data = json_decode(file_get_contents('php://input'), true);
    $id = (int)($data['id'] ?? 0);
    $password = $data['password'] ?? '';
    
    if ($id <= 0 || empty($password)) {
        json_response(false, '参数错误');
    }
    
    $student = $db->fetchOne(
        "SELECT id, password FROM " . DB_PREFIX . "students WHERE id = ? AND status = 1",
        [$id]
    );
    
    if (!$student) {
        json_response(false, '学生不存在');
    }
    
    if (empty($student['password'])) {
        json_response(false, '该学生尚未设置密码');
    }
    
    if (verify_password($password, $student['password'])) {
        $token = encrypt_data(json_encode([
            'student_id' => $student['id'],
            'edit' => true,
            'time' => time()
        ]));
        
        json_response(true, '验证成功', ['edit_token' => $token]);
    }
    
    json_response(false, '密码错误');
}

// 管理员登录
function handle_admin_login() {
    global $db;
    
    session_name(SESSION_NAME);
    session_start();
    
    $data = json_decode(file_get_contents('php://input'), true);
    $username = sanitize($data['username'] ?? '');
    $password = $data['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        json_response(false, '请输入用户名和密码');
    }
    
    $admin = $db->fetchOne(
        "SELECT * FROM " . DB_PREFIX . "admin WHERE username = ?",
        [$username]
    );
    
    if (!$admin) {
        json_response(false, '用户名或密码错误');
    }
    
    if (verify_password($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['admin_login_time'] = time();
        
        // 更新最后登录时间
        $db->execute(
            "UPDATE " . DB_PREFIX . "admin SET updated_at = NOW() WHERE id = ?",
            [$admin['id']]
        );
        
        json_response(true, '登录成功');
    }
    
    json_response(false, '用户名或密码错误');
}

// 检查管理员登录状态
function handle_check_admin() {
    session_name(SESSION_NAME);
    session_start();
    
    if (isset($_SESSION['admin_id']) && $_SESSION['admin_id'] > 0) {
        json_response(true, '', [
            'id' => $_SESSION['admin_id'],
            'username' => $_SESSION['admin_username']
        ]);
    }
    
    json_response(false, '未登录');
}

// 管理员登出
function handle_admin_logout() {
    session_name(SESSION_NAME);
    session_start();
    session_destroy();
    
    json_response(true, '已退出登录');
}

// 获取统计数据
function handle_get_stats() {
    global $db;
    
    check_admin_auth();
    
    $stats = [
        'student_count' => $db->count("SELECT COUNT(*) FROM " . DB_PREFIX . "students WHERE status = 1"),
        'album_count' => $db->count("SELECT COUNT(*) FROM " . DB_PREFIX . "albums WHERE status = 1"),
        'photo_count' => $db->count("SELECT COUNT(*) FROM " . DB_PREFIX . "photos WHERE status = 1"),
        'today_visits' => $db->count("SELECT COUNT(*) FROM " . DB_PREFIX . "visitors WHERE DATE(created_at) = CURDATE()"),
        'total_visits' => $db->count("SELECT COUNT(*) FROM " . DB_PREFIX . "visitors"),
        'recent_students' => $db->fetchAll(
            "SELECT id, name, avatar, created_at FROM " . DB_PREFIX . "students WHERE status = 1 ORDER BY created_at DESC LIMIT 5"
        )
    ];
    
    json_response(true, '', $stats);
}

// 创建学生
function handle_create_student() {
    global $db;
    
    check_admin_auth();
    
    $data = json_decode(file_get_contents('php://input'), true);
    $name = sanitize($data['name'] ?? '');
    
    if (empty($name)) {
        json_response(false, '请输入学生姓名');
    }
    
    // 检查姓名是否已存在
    $exists = $db->fetchOne(
        "SELECT id FROM " . DB_PREFIX . "students WHERE name = ?",
        [$name]
    );
    
    if ($exists) {
        json_response(false, '该姓名已存在');
    }
    
    $id = $db->insert(
        "INSERT INTO " . DB_PREFIX . "students (name, bio, motto) VALUES (?, ?, ?)",
        [$name, '这是' . $name . '的个人简介', '这是我的座右铭']
    );
    
    json_response(true, '创建成功', ['id' => $id]);
}

// 更新学生信息
function handle_update_student() {
    global $db;
    
    check_admin_auth();
    
    $data = json_decode(file_get_contents('php://input'), true);
    $id = (int)($data['id'] ?? 0);
    
    if ($id <= 0) {
        json_response(false, '参数错误');
    }
    
    $fields = [];
    $values = [];
    
    $allowFields = ['name', 'avatar', 'bio', 'birthday', 'phone', 'email', 'qq', 'wechat', 'address', 'company', 'position', 'hobby', 'motto', 'background_music', 'page_background', 'page_theme', 'custom_css', 'posts', 'password'];
    
    foreach ($allowFields as $field) {
        if (isset($data[$field])) {
            if ($field === 'password' && !empty($data[$field])) {
                $fields[] = "$field = ?";
                $values[] = hash_password($data[$field]);
            } elseif ($field === 'posts') {
                $fields[] = "$field = ?";
                $values[] = json_encode($data[$field], JSON_UNESCAPED_UNICODE);
            } else {
                $fields[] = "$field = ?";
                $values[] = sanitize($data[$field]);
            }
        }
    }
    
    if (empty($fields)) {
        json_response(false, '没有要更新的数据');
    }
    
    $values[] = $id;
    
    $db->execute(
        "UPDATE " . DB_PREFIX . "students SET " . implode(', ', $fields) . " WHERE id = ?",
        $values
    );
    
    json_response(true, '更新成功');
}

// 删除学生
function handle_delete_student() {
    global $db;
    
    check_admin_auth();
    
    $id = (int)($_GET['id'] ?? 0);
    
    if ($id <= 0) {
        json_response(false, '参数错误');
    }
    
    $db->execute(
        "UPDATE " . DB_PREFIX . "students SET status = 0 WHERE id = ?",
        [$id]
    );
    
    json_response(true, '删除成功');
}

// 更新配置
function handle_update_config() {
    global $db;
    
    check_admin_auth();
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    foreach ($data as $key => $value) {
        $db->execute(
            "UPDATE " . DB_PREFIX . "config SET config_value = ? WHERE config_key = ?",
            [$value, sanitize($key)]
        );
    }
    
    json_response(true, '配置已保存');
}

// 上传文件
function handle_upload_file() {
    check_admin_auth();
    
    if (!isset($_FILES['file'])) {
        json_response(false, '没有上传文件');
    }
    
    $file = $_FILES['file'];
    
    // 检查错误
    if ($file['error'] !== UPLOAD_ERR_OK) {
        json_response(false, '上传失败: ' . $file['error']);
    }
    
    // 检查大小
    if ($file['size'] > MAX_UPLOAD_SIZE) {
        json_response(false, '文件过大');
    }
    
    // 检查类型
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowedTypes = explode(',', ALLOWED_TYPES);
    
    if (!in_array($ext, $allowedTypes)) {
        json_response(false, '不支持的文件类型');
    }
    
    // 创建上传目录
    $uploadDir = UPLOAD_PATH . date('Y/m/d/');
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // 生成文件名
    $filename = uniqid() . '_' . time() . '.' . $ext;
    $filepath = $uploadDir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        // 返回相对URL
        $url = '/uploads/' . date('Y/m/d/') . $filename;
        
        // 获取图片尺寸
        $width = $height = null;
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            $size = @getimagesize($filepath);
            if ($size) {
                $width = $size[0];
                $height = $size[1];
            }
        }
        
        json_response(true, '上传成功', [
            'url' => $url,
            'filename' => $filename,
            'size' => $file['size'],
            'width' => $width,
            'height' => $height
        ]);
    }
    
    json_response(false, '保存文件失败');
}

// 检查管理员权限
function check_admin_auth() {
    session_name(SESSION_NAME);
    session_start();
    
    if (!isset($_SESSION['admin_id']) || $_SESSION['admin_id'] <= 0) {
        json_response(false, '请先登录', ['need_login' => true]);
    }
}