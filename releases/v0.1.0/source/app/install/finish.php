<?php
/** 安装步骤 6：写入 install.lock，完成初始化 */
require __DIR__ . '/common.php';
install_guard();

if (is_file(NAV_ROOT . '/install.lock')) {
    json_out(array('ok' => true, 'msg' => '初始化已完成'));
}

$configFile = NAV_ROOT . '/config/config.php';
if (!is_file($configFile)) {
    json_out(array('ok' => false, 'msg' => '配置文件不存在，请先完成上一步'));
}

$config = require $configFile;
if (!is_array($config) || empty($config['db_name']) || empty($config['db_user'])) {
    json_out(array('ok' => false, 'msg' => '配置文件内容无效，请返回修改配置后重试'));
}

/* 用生成的配置实际连一次库，确保安装结果可用 */
try {
    $pdo = db_connect_config($config);
    $pdo->query('SELECT 1')->fetchColumn();
} catch (Throwable $e) {
    json_out(array('ok' => false, 'msg' => '配置校验失败：' . install_safe_error($e, $config)));
}

$lockFile = NAV_ROOT . '/install.lock';
$content = 'installed_at=' . date('Y-m-d H:i:s') . "\n" . 'token=' . random_token(16) . "\n";
if (file_put_contents($lockFile, $content, LOCK_EX) === false) {
    json_out(array('ok' => false, 'msg' => '写入 install.lock 失败，请检查站点根目录是否可写'));
}
@chmod($lockFile, 0644);

json_out(array('ok' => true, 'msg' => '初始化完成'));
