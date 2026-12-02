<?php
/**
 * 公共辅助函数
 * 全站原生 PHP，兼容 PHP 7.4 / 8.x
 */

if (!defined('NAV_ROOT')) {
    define('NAV_ROOT', dirname(__DIR__));
}
if (!defined('NAV_BASE')) {
    define('NAV_BASE', '');
}

/** 启动会话（幂等） */
function nav_session_start()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        @session_start();
    }
}

/** HTML 转义，防 XSS */
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/** 站内相对路径（根目录页面传空 NAV_BASE，后台页面传 ../） */
function url($path = '')
{
    return NAV_BASE . ltrim((string)$path, '/');
}

/** 静态资源相对路径 */
function asset($path)
{
    return NAV_BASE . 'assets/' . ltrim((string)$path, '/');
}

/** 跳转（路径相对站点根目录，NAV_BASE 由入口页面定义） */
function redirect($path)
{
    header('Location: ' . url($path));
    exit;
}

/**
 * 后台模块内跳转。
 * 后台页面已把 NAV_BASE 设为 ../，若仍用 redirect() 会再叠加一层，
 * 导致 Location 指向站点根目录（/sites.php 等）而出现 404。
 */
function redirect_admin($path)
{
    $path = ltrim((string)$path, '/');
    header('Location: ' . NAV_BASE . 'admin/' . $path);
    exit;
}

/** 输出 JSON 并结束 */
function json_out($data)
{
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/** 读取 POST 字符串参数 */
function post_param($key, $default = '')
{
    if (!isset($_POST[$key])) {
        return $default;
    }
    return is_string($_POST[$key]) ? $_POST[$key] : $default;
}

/** 读取 GET 字符串参数 */
function get_param($key, $default = '')
{
    if (!isset($_GET[$key])) {
        return $default;
    }
    return is_string($_GET[$key]) ? $_GET[$key] : $default;
}

/** CSRF token */
function csrf_token()
{
    nav_session_start();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** 校验 CSRF token */
function csrf_is_valid()
{
    nav_session_start();
    $token = post_param('csrf_token', '');
    if ($token === '' || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals((string)$_SESSION['csrf_token'], (string)$token);
}

/** 表单隐藏字段 */
function csrf_field()
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** 闪存提示 */
function flash_set($message, $type = 'ok')
{
    nav_session_start();
    $_SESSION['nav_flash'] = array('message' => $message, 'type' => $type);
}

function flash_take()
{
    nav_session_start();
    if (empty($_SESSION['nav_flash'])) {
        return null;
    }
    $flash = $_SESSION['nav_flash'];
    unset($_SESSION['nav_flash']);
    return $flash;
}

/** 是否已初始化 */
function is_installed()
{
    return defined('NAV_INSTALLED') && NAV_INSTALLED;
}

/** 后台是否已登录 */
function admin_logged_in()
{
    nav_session_start();
    return !empty($_SESSION['admin_id']);
}

/** 后台页面权限守卫 */
function require_admin()
{
    if (!admin_logged_in()) {
        redirect_admin('login.php');
    }
}

/** 表前缀合法性（防 SQL 注入） */
function valid_prefix($prefix)
{
    return is_string($prefix) && preg_match('/^[A-Za-z0-9_]{1,30}$/', $prefix) === 1;
}

/** 随机字符串 */
function random_token($bytes = 16)
{
    return bin2hex(random_bytes($bytes));
}

/**
 * 可用前台主题。键名对应 app/themes/<键名>.php
 * 后台“外观设置”页据此渲染选项，前台 index.php 据此校验配置值。
 */
function nav_themes()
{
    return array(
        'neon-space'   => array('name' => '霓虹深空', 'desc' => '深空蓝 + 透视网格 + 青紫霓虹，卡片扫光，冲击感最强'),
        'aurora-glass' => array('name' => '极光玻璃', 'desc' => '流动极光背景 + 毛玻璃卡片，明亮轻盈，久看不累'),
        'cyber-hud'    => array('name' => '赛博终端', 'desc' => 'CRT 扫描线 + 等宽字体 + 切角描边 + 实时时钟，极客感最足'),
        'bento-grid'   => array('name' => '方格矩阵', 'desc' => '大小不一的 Bento 方格 + 深色主卡，克制精致'),
        'orbital-dark' => array('name' => '星轨暗夜', 'desc' => '星空 + 旋转轨道 + 虚线光环图标，沉稳未来感'),
        'classic'      => array('name' => '经典简约', 'desc' => '原版浅色三栏吸顶布局，干净直观'),
    );
}

/** 当前前台主题（配置缺失或非法时回退到默认） */
function nav_current_theme()
{
    global $nav_config;
    $themes = nav_themes();
    $theme = isset($nav_config['theme']) ? (string)$nav_config['theme'] : '';
    return isset($themes[$theme]) ? $theme : 'neon-space';
}

/**
 * 原子更新 config/config.php 中的配置项（保留数据库账号等原有内容）。
 * 返回 true 表示成功；目录/文件不可写时返回 false，由调用方给出提示。
 */
function nav_save_config($updates)
{
    global $nav_config;

    $file = NAV_ROOT . '/config/config.php';
    if (!is_file($file) || !is_writable($file) || !is_writable(dirname($file))) {
        return false;
    }

    $config = is_array($nav_config) ? $nav_config : array();
    foreach ((array)$updates as $key => $value) {
        $config[$key] = $value;
    }

    $content = "<?php\n/**\n * 由安装向导生成，后台外观设置会更新其中的显示项。\n * 本目录已通过 .htaccess / Nginx 规则禁止直接访问。\n */\nreturn " . var_export($config, true) . ";\n";

    $tmp = $file . '.tmp.' . bin2hex(random_bytes(4));
    if (file_put_contents($tmp, $content, LOCK_EX) === false) {
        return false;
    }
    if (!@rename($tmp, $file)) {
        @unlink($tmp);
        return false;
    }
    @chmod($file, 0644);
    $nav_config = $config;
    return true;
}
