<?php
/**
 * 安装向导公共逻辑：参数读取、校验、数据库连接、错误脱敏
 * 仅被 app/install/*.php 引入。
 */

require_once dirname(__DIR__) . '/helpers.php';
require_once dirname(__DIR__) . '/db.php';

/** 读取 POST 配置项 */
function install_config_from_post()
{
    $dbPass = isset($_POST['db_pass']) && is_string($_POST['db_pass']) ? $_POST['db_pass'] : '';
    $adminPass = isset($_POST['admin_pass']) && is_string($_POST['admin_pass']) ? $_POST['admin_pass'] : '';
    return array(
        'site_name'  => install_input('site_name'),
        'db_host'    => install_input('db_host', 'localhost'),
        'db_port'    => install_input('db_port', '3306'),
        'db_name'    => install_input('db_name'),
        'db_user'    => install_input('db_user'),
        'db_pass'    => $dbPass,
        'prefix'     => install_input('prefix', 'nav_'),
        'admin_user' => install_input('admin_user'),
        'admin_pass' => $adminPass,
    );
}

function install_input($key, $default = '')
{
    if (!isset($_POST[$key]) || !is_string($_POST[$key])) {
        return $default;
    }
    return trim($_POST[$key]);
}

/** 兼容未安装 mbstring 的长度计算 */
function install_strlen($str)
{
    return function_exists('mb_strlen') ? mb_strlen($str, 'UTF-8') : strlen($str);
}

/** 数据库相关字段校验，返回空串表示通过 */
function install_validate_db($c)
{
    if ($c['db_host'] === '' || preg_match('/^[A-Za-z0-9_.:-]{1,120}$/', $c['db_host']) !== 1) {
        return '数据库主机格式不正确';
    }
    if (!ctype_digit($c['db_port']) || (int)$c['db_port'] < 1 || (int)$c['db_port'] > 65535) {
        return '数据库端口需在 1-65535 之间';
    }
    if (preg_match('/^[A-Za-z0-9_]{1,64}$/', $c['db_name']) !== 1) {
        return '数据库名只能包含字母、数字、下划线（1-64 位）';
    }
    if ($c['db_user'] === '' || strlen($c['db_user']) > 64) {
        return '请填写数据库用户名';
    }
    return '';
}

/** 全量校验（建种子数据 / 写配置时使用） */
function install_validate_full($c)
{
    $err = install_validate_db($c);
    if ($err !== '') {
        return $err;
    }
    if ($c['site_name'] === '' || install_strlen($c['site_name']) > 50) {
        return '网站名称需为 1-50 个字符';
    }
    if (!valid_prefix($c['prefix'])) {
        return '表前缀只能包含字母、数字、下划线（1-30 位）';
    }
    if (preg_match('/^[A-Za-z0-9_]{3,30}$/', $c['admin_user']) !== 1) {
        return '管理员用户名需为 3-30 位字母、数字或下划线';
    }
    if (strlen($c['admin_pass']) < 6 || strlen($c['admin_pass']) > 128) {
        return '管理员密码长度需在 6-128 位之间';
    }
    return '';
}

/** 不指定库名连接 MySQL 服务器 */
function install_pdo_server($c)
{
    $dsn = 'mysql:host=' . $c['db_host'] . ';port=' . $c['db_port'] . ';charset=utf8mb4';
    return new PDO($dsn, $c['db_user'], $c['db_pass'], array(
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ));
}

/** 连接目标库；库不存在时按需创建 */
function install_pdo_db($c, $createIfMissing = false)
{
    try {
        return db_connect_config($c);
    } catch (PDOException $e) {
        $isMissingDb = (isset($e->errorInfo[1]) && (int)$e->errorInfo[1] === 1049)
            || stripos($e->getMessage(), 'Unknown database') !== false;
        if (!$createIfMissing || !$isMissingDb) {
            throw $e;
        }
        $server = install_pdo_server($c);
        $server->exec('CREATE DATABASE IF NOT EXISTS `' . $c['db_name'] . '` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        return db_connect_config($c);
    }
}

/** 错误脱敏：绝不回显密码 */
function install_safe_error($e, $c)
{
    $message = $e instanceof Exception ? $e->getMessage() : (string)$e;
    if (!empty($c['db_pass'])) {
        $message = str_replace($c['db_pass'], '***', $message);
    }
    $message = preg_replace('/pwd=[^;\s]*/i', 'pwd=***', $message);
    $message = preg_replace('/password\s*[:=]\s*[^,\s]+/i', 'password=***', $message);
    return $message;
}

/** 未安装才允许调用各步骤接口 */
function install_guard()
{
    if (is_file(NAV_ROOT . '/install.lock')) {
        json_out(array('ok' => false, 'msg' => '站点已完成初始化，如需重装请先删除 install.lock 与 config/config.php'));
    }
    if (!csrf_is_valid()) {
        json_out(array('ok' => false, 'msg' => '请求校验失败，请刷新页面后重试'));
    }
}
