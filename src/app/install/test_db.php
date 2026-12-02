<?php
/** 安装按钮：测试数据库连接（库不存在则尝试创建） */
require __DIR__ . '/common.php';
install_guard();

$c = install_config_from_post();
$err = install_validate_db($c);
if ($err !== '') {
    json_out(array('ok' => false, 'msg' => $err));
}

try {
    $pdo = install_pdo_db($c, true);
    $version = $pdo->query('SELECT VERSION()')->fetchColumn();
    json_out(array(
        'ok'      => true,
        'msg'     => '数据库连接成功',
        'version' => 'MySQL ' . $version,
    ));
} catch (Throwable $e) {
    json_out(array('ok' => false, 'msg' => '数据库连接失败：' . install_safe_error($e, $c)));
}
