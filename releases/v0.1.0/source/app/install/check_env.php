<?php
/** 安装步骤 1：环境检查 */
require __DIR__ . '/common.php';
install_guard();

$items = array();
$allOk = true;

function env_item($label, $ok, $detail = '')
{
    return array('label' => $label, 'ok' => (bool)$ok, 'detail' => $detail);
}

$phpOk = version_compare(PHP_VERSION, '7.4.0', '>=');
$items[] = env_item('PHP 版本 ≥ 7.4（当前 ' . PHP_VERSION . '）', $phpOk);

$pdoOk = extension_loaded('PDO');
$mysqlOk = extension_loaded('pdo_mysql');
$items[] = env_item('PDO 扩展', $pdoOk);
$items[] = env_item('pdo_mysql 扩展', $mysqlOk);
$configDir = NAV_ROOT . '/config';
$configOk = is_dir($configDir) && is_writable($configDir);
$items[] = env_item('config/ 目录可写', $configOk);

$faviconDir = NAV_ROOT . '/assets/favicons';
$faviconOk = is_dir($faviconDir) && is_writable($faviconDir);
$items[] = env_item('assets/favicons/ 目录可写', $faviconOk);

$sessionOk = (session_status() === PHP_SESSION_ACTIVE);
$items[] = env_item('Session 可用', $sessionOk);

foreach ($items as $item) {
    if (!$item['ok']) {
        $allOk = false;
    }
}

json_out(array(
    'ok'    => $allOk,
    'items' => $items,
    'msg'   => $allOk ? '环境检查通过' : '环境检查未通过，请按提示处理后重试',
));
