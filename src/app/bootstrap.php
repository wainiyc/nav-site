<?php
/**
 * 公共引导：路径常量、会话、配置、PDO 连接
 * 所有入口页面首先引入本文件。
 */

if (!defined('NAV_ROOT')) {
    define('NAV_ROOT', dirname(__DIR__));
}
if (!defined('NAV_BASE')) {
    define('NAV_BASE', '');
}

require_once NAV_ROOT . '/app/helpers.php';
nav_session_start();

$nav_config_file = NAV_ROOT . '/config/config.php';
$nav_lock_file   = NAV_ROOT . '/install.lock';

/* 必须同时存在配置文件与 install.lock 才视为已安装 */
define('NAV_INSTALLED', is_file($nav_config_file) && is_file($nav_lock_file));

require_once NAV_ROOT . '/app/db.php';

$nav_config = array();
$nav_pdo = null;

if (NAV_INSTALLED) {
    $loaded = require $nav_config_file;
    $nav_config = is_array($loaded) ? $loaded : array();
    $prefix = isset($nav_config['prefix']) ? $nav_config['prefix'] : 'nav_';
    define('NAV_PREFIX', valid_prefix($prefix) ? $prefix : 'nav_');
    try {
        $nav_pdo = db_connect_config($nav_config);
    } catch (PDOException $e) {
        $nav_pdo = null;
        define('NAV_DB_ERROR', $e->getMessage());
    }
} else {
    define('NAV_PREFIX', 'nav_');
}
