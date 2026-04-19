<?php
// api/config.php
// 数据库配置文件

define('DB_HOST', 'localhost');      // 数据库主机
define('DB_PORT', '3306');            // 端口
define('DB_NAME', 'classmate_book');  // 数据库名
define('DB_USER', 'root');            // 用户名
define('DB_PASS', 'root');            // 密码（请修改为实际密码）
define('DB_CHARSET', 'utf8mb4');      // 字符集

define('DB_PREFIX', 'cb_');           // 表前缀

// 安全配置
define('ENCRYPTION_KEY', 'YourSecretKey2024!@#$');  // 加密密钥（请修改）
define('SESSION_NAME', 'classmate_admin');

// 上传配置
define('UPLOAD_PATH', __DIR__ . '/../uploads/');    // 上传目录
define('MAX_UPLOAD_SIZE', 50 * 1024 * 1024);        // 最大上传50MB
define('ALLOWED_TYPES', 'jpg,jpeg,png,gif,webp,mp3,mp4,pdf');

// 时区
date_default_timezone_set('Asia/Shanghai');