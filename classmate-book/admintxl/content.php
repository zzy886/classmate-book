<?php
// admintxl/content.php
// 内容管理页面

require_once '../api/db.php';

session_name('classmate_admin');
session_start();

if (!isset($_SESSION['admin_id']) || $_SESSION['admin_id'] <= 0) {
    header('Location: index.php');
    exit;
}

$db = Database::getInstance();

// 获取当前配置
$configs = $db->fetchAll("SELECT config_key, config_value FROM cb_config");
$config = [];
foreach ($configs as $c) {
    $config[$c['config_key']] = $c['config_value'];
}

// 保存配置
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'site_title' => $_POST['site_title'] ?? '',
        'site_description' => $_POST['site_description'] ?? '',
        'site_keywords' => $_POST['site_keywords'] ?? '',
        'site_icp' => $_POST['site_icp'] ?? '',
        'site_footer' => $_POST['site_footer'] ?? '',
        'intro_title' => $_POST['intro_title'] ?? '',
        'intro_content' => $_POST['intro_content'] ?? '',
        'intro_developer' => $_POST['intro_developer'] ?? '',
        'intro_developer_bio' => $_POST['intro_developer_bio'] ?? '',
        'intro_contact' => $_POST['intro_contact'] ?? '',
        'entrance_encryption' => isset($_POST['entrance_encryption']) ? '1' : '0'
    ];

    foreach ($data as $key => $value) {
        $db->execute(
            "UPDATE cb_config SET config_value = ? WHERE config_key = ?",
            [$value, $key]
        );
    }

    $success = true;
    
    // 重新获取配置
    $configs = $db->fetchAll("SELECT config_key, config_value FROM cb_config");
    $config = [];
    foreach ($configs as $c) {
        $config[$c['config_key']] = $c['config_value'];
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>内容管理 - 班级同学录管理</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+SC:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-primary: #0a0f1a;
            --bg-secondary: #111827;
            --fg-primary: #f0f4f8;
            --fg-secondary: #94a3b8;
            --accent: #f59e0b;
            --border: rgba(255, 255, 255, 0.1);
            --sidebar-width: 260px;
            --success: #10b981;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Noto Sans SC', sans-serif;
            background: var(--bg-primary);
            color: var(--fg-primary);
            min-height: 100vh;
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background: var(--bg-secondary);
            border-right: 1px solid var(--border);
            z-index: 100;
        }

        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border);
        }

        .sidebar-brand {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--accent);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .sidebar-nav { padding: 1rem 0; }

        .nav-section { padding: 0 1rem; margin-bottom: 1rem; }

        .nav-section-title {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--fg-secondary);
            padding: 0 1rem;
            margin-bottom: 0.5rem;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            color: var(--fg-secondary);
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 0.25rem;
            transition: all 0.3s ease;
        }

        .nav-item:hover { background: rgba(255, 255, 255, 0.05); color: var(--fg-primary); }
        .nav-item.active { background: rgba(245, 158, 11, 0.15); color: var(--accent); }
        .nav-item svg { width: 20px; height: 20px; }

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            padding: 2rem;
        }

        .page-header { margin-bottom: 2rem; }
        .page-title { font-size: 1.5rem; font-weight: 600; margin-bottom: 0.25rem; }
        .page-subtitle { color: var(--fg-secondary); font-size: 0.9rem; }

        .content-form {
            background: var(--bg-secondary);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 2rem;
        }

        .form-section {
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid var(--border);
        }

        .form-section:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }

        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-title svg { width: 22px; height: 22px; color: var(--accent); }

        .form-group { margin-bottom: 1.25rem; }

        .form-label {
            display: block;
            font-size: 0.85rem;
            color: var(--fg-secondary);
            margin-bottom: 0.5rem;
        }

        .form-input,
        .form-textarea {
            width: 100%;
            padding: 0.875rem 1rem;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--fg-primary);
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.3s ease;
        }

        .form-input:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--accent);
        }

        .form-textarea { min-height: 120px; resize: vertical; }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .form-checkbox {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
        }

        .form-checkbox input {
            width: 20px;
            height: 20px;
            accent-color: var(--accent);
        }

        .submit-btn {
            padding: 1rem 2rem;
            background: var(--accent);
            border: none;
            border-radius: 10px;
            color: var(--bg-primary);
            font-size: 1rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .submit-btn:hover {
            background: #d97706;
            transform: translateY(-2px);
        }

        .success-msg {
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: var(--success);
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
        }

        .mobile-toggle {
            display: none;
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 150;
            background: var(--bg-secondary);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.75rem;
            color: var(--fg-primary);
            cursor: pointer;
        }

        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .mobile-toggle { display: block; }
            .form-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <button class="mobile-toggle" id="mobileToggle">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="3" y1="12" x2="21" y2="12"/>
            <line x1="3" y1="6" x2="21" y2="6"/>
            <line x1="3" y1="18" x2="21" y2="18"/>
        </svg>
    </button>

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-brand">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                </svg>
                班级同学录
            </div>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-section">
                <div class="nav-section-title">主菜单</div>
                <a href="dashboard.php" class="nav-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7"/>
                    </svg>
                    控制台
                </a>
            </div>
            <div class="nav-section">
                <div class="nav-section-title">学生管理</div>
                <a href="students.php" class="nav-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                    </svg>
                    学生列表
                </a>
            </div>
            <div class="nav-section">
                <div class="nav-section-title">系统设置</div>
                <a href="content.php" class="nav-item active">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    </svg>
                    内容管理
                </a>
            </div>
        </nav>
    </aside>

    <main class="main-content">
        <header class="page-header">
            <h1 class="page-title">内容管理</h1>
            <p class="page-subtitle">管理网站基本信息和引言页内容</p>
        </header>

        <?php if (isset($success)): ?>
        <div class="success-msg">配置已保存成功！</div>
        <?php endif; ?>

        <form class="content-form" method="POST">
            <!-- 网站基本信息 -->
            <div class="form-section">
                <h3 class="section-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="16" x2="12" y2="12"/>
                        <line x1="12" y1="8" x2="12.01" y2="8"/>
                    </svg>
                    网站基本信息
                </h3>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">网站标题</label>
                        <input type="text" class="form-input" name="site_title" 
                               value="<?php echo htmlspecialchars($config['site_title'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">备案号</label>
                        <input type="text" class="form-input" name="site_icp" 
                               value="<?php echo htmlspecialchars($config['site_icp'] ?? ''); ?>" placeholder="京ICP备XXXXXXX号">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">网站描述</label>
                    <input type="text" class="form-input" name="site_description" 
                           value="<?php echo htmlspecialchars($config['site_description'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">网站关键词</label>
                    <input type="text" class="form-input" name="site_keywords" 
                           value="<?php echo htmlspecialchars($config['site_keywords'] ?? ''); ?>" placeholder="用逗号分隔">
                </div>

                <div class="form-group">
                    <label class="form-label">底部信息</label>
                    <textarea class="form-textarea" name="site_footer"><?php echo htmlspecialchars($config['site_footer'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label class="form-checkbox">
                        <input type="checkbox" name="entrance_encryption" 
                               <?php echo ($config['entrance_encryption'] ?? '0') === '1' ? 'checked' : ''; ?>>
                        <span>开启入口验证（必须输入正确姓名才能进入）</span>
                    </label>
                </div>
            </div>

            <!-- 引言页内容 -->
            <div class="form-section">
                <h3 class="section-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                    </svg>
                    引言页内容
                </h3>

                <div class="form-group">
                    <label class="form-label">引言页标题</label>
                    <input type="text" class="form-input" name="intro_title" 
                           value="<?php echo htmlspecialchars($config['intro_title'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">引言页内容（支持换行）</label>
                    <textarea class="form-textarea" name="intro_content" style="min-height: 150px;"><?php echo htmlspecialchars($config['intro_content'] ?? ''); ?></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">开发者名称</label>
                        <input type="text" class="form-input" name="intro_developer" 
                               value="<?php echo htmlspecialchars($config['intro_developer'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">联系方式</label>
                        <input type="text" class="form-input" name="intro_contact" 
                               value="<?php echo htmlspecialchars($config['intro_contact'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">开发者简介</label>
                    <input type="text" class="form-input" name="intro_developer_bio" 
                           value="<?php echo htmlspecialchars($config['intro_developer_bio'] ?? ''); ?>">
                </div>
            </div>

            <button type="submit" class="submit-btn">保存配置</button>
        </form>
    </main>

    <script>
        document.getElementById('mobileToggle').addEventListener('click', () => {
            document.getElementById('sidebar').classList.toggle('open');
        });
    </script>
</body>
</html>