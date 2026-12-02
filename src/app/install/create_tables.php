<?php
/** 安装步骤 3：创建数据表（幂等，使用 CREATE TABLE IF NOT EXISTS） */
require __DIR__ . '/common.php';
install_guard();

$c = install_config_from_post();
$err = install_validate_db($c);
if ($err !== '') {
    json_out(array('ok' => false, 'msg' => $err));
}
if (!valid_prefix($c['prefix'])) {
    json_out(array('ok' => false, 'msg' => '表前缀只能包含字母、数字、下划线（1-30 位）'));
}

$p = $c['prefix'];
$ddl = array();

$ddl[] = 'CREATE TABLE IF NOT EXISTS `' . $p . 'categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(50) NOT NULL,
  `sort` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_sort` (`sort`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';

$ddl[] = 'CREATE TABLE IF NOT EXISTS `' . $p . 'sites` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `name` VARCHAR(100) NOT NULL,
  `url` VARCHAR(500) NOT NULL,
  `icon` VARCHAR(500) DEFAULT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `sort` INT NOT NULL DEFAULT 0,
  `is_pinned` TINYINT NOT NULL DEFAULT 0,
  `target_blank` TINYINT NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_category_id` (`category_id`),
  KEY `idx_pinned` (`is_pinned`, `sort`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';

$ddl[] = 'CREATE TABLE IF NOT EXISTS `' . $p . 'admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';

try {
    $pdo = install_pdo_db($c, true);
    foreach ($ddl as $sql) {
        $pdo->exec($sql);
    }
    json_out(array('ok' => true, 'msg' => '数据表已就绪（categories / sites / admins）'));
} catch (Throwable $e) {
    json_out(array('ok' => false, 'msg' => '创建数据表失败：' . install_safe_error($e, $c)));
}
