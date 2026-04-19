SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- 创建数据库
-- ----------------------------
CREATE DATABASE IF NOT EXISTS `classmate_book` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `classmate_book`;

-- ----------------------------
-- 管理员表
-- ----------------------------
DROP TABLE IF EXISTS `cb_admin`;
CREATE TABLE `cb_admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL COMMENT '用户名',
  `password` varchar(255) NOT NULL COMMENT '密码',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 初始管理员账号 admin/123456
INSERT INTO `cb_admin` (`username`, `password`) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- ----------------------------
-- 学生表
-- ----------------------------
DROP TABLE IF EXISTS `cb_students`;
CREATE TABLE `cb_students` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL COMMENT '姓名',
  `avatar` varchar(255) DEFAULT NULL COMMENT '头像',
  `password` varchar(255) DEFAULT NULL COMMENT '个人页面密码',
  `bio` text COMMENT '个人简介',
  `birthday` date DEFAULT NULL COMMENT '生日',
  `phone` varchar(20) DEFAULT NULL COMMENT '电话',
  `email` varchar(100) DEFAULT NULL COMMENT '邮箱',
  `qq` varchar(20) DEFAULT NULL COMMENT 'QQ',
  `wechat` varchar(50) DEFAULT NULL COMMENT '微信',
  `address` varchar(255) DEFAULT NULL COMMENT '地址',
  `company` varchar(100) DEFAULT NULL COMMENT '公司',
  `position` varchar(50) DEFAULT NULL COMMENT '职位',
  `hobby` text COMMENT '爱好',
  `motto` varchar(255) DEFAULT NULL COMMENT '座右铭',
  `background_music` varchar(255) DEFAULT NULL COMMENT '背景音乐URL',
  `page_background` varchar(255) DEFAULT NULL COMMENT '页面背景图',
  `page_theme` varchar(20) DEFAULT 'default' COMMENT '页面主题',
  `custom_css` text COMMENT '自定义CSS',
  `posts` longtext COMMENT '自定义帖子(JSON)',
  `status` tinyint(1) DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- 相册分类表
-- ----------------------------
DROP TABLE IF EXISTS `cb_albums`;
CREATE TABLE `cb_albums` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL COMMENT '相册名称',
  `description` text COMMENT '相册描述',
  `cover` varchar(255) DEFAULT NULL COMMENT '封面图',
  `type` varchar(20) DEFAULT 'normal' COMMENT '类型 normal普通 panoramic全景',
  `sort_order` int(11) DEFAULT 0 COMMENT '排序',
  `status` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- 照片表
-- ----------------------------
DROP TABLE IF EXISTS `cb_photos`;
CREATE TABLE `cb_photos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `album_id` int(11) NOT NULL COMMENT '相册ID',
  `title` varchar(100) DEFAULT NULL COMMENT '标题',
  `description` text COMMENT '描述',
  `file_path` varchar(255) NOT NULL COMMENT '文件路径',
  `file_type` varchar(20) DEFAULT NULL COMMENT '文件类型',
  `file_size` int(11) DEFAULT NULL COMMENT '文件大小(字节)',
  `width` int(11) DEFAULT NULL COMMENT '宽度',
  `height` int(11) DEFAULT NULL COMMENT '高度',
  `is_360` tinyint(1) DEFAULT 0 COMMENT '是否360全景',
  `sort_order` int(11) DEFAULT 0,
  `view_count` int(11) DEFAULT 0,
  `status` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_album_id` (`album_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- 系统配置表
-- ----------------------------
DROP TABLE IF EXISTS `cb_config`;
CREATE TABLE `cb_config` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `config_key` varchar(50) NOT NULL COMMENT '配置键',
  `config_value` text COMMENT '配置值',
  `description` varchar(255) DEFAULT NULL COMMENT '说明',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `config_key` (`config_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 默认配置
INSERT INTO `cb_config` (`config_key`, `config_value`, `description`) VALUES
('site_title', '班级同学录', '网站标题'),
('site_description', '记录我们共同的青春岁月', '网站描述'),
('site_keywords', '同学录,班级,毕业,回忆', '网站关键词'),
('site_icp', '', '备案号'),
('site_footer', 'Copyright © 2024 班级同学录', '底部信息'),
('intro_title', '关于这个同学录', '引言页标题'),
('intro_content', '这是我们班级专属的同学录网站，记录着每一位同学的信息和我们共同的美好回忆。\n\n这个网站由热爱编程的班长开发，希望能够为我们的班级留下珍贵的数字记忆。', '引言页内容'),
('intro_developer', '班长', '开发者名称'),
('intro_developer_bio', '一个热爱编程和设计的普通学生', '开发者简介'),
('intro_contact', 'admin@example.com', '联系方式'),
('entrance_encryption', '1', '入口加密开关 1开启 0关闭');

-- ----------------------------
-- 访问日志表
-- ----------------------------
DROP TABLE IF EXISTS `cb_visitors`;
CREATE TABLE `cb_visitors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ip` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `page` varchar(100) DEFAULT NULL,
  `student_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;