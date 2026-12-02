<?php
/** 安装步骤 5：生成 config/config.php（密码以源码形式保存，目录已禁止 Web 访问） */
require __DIR__ . '/common.php';
install_guard();

$c = install_config_from_post();
$err = install_validate_full($c);
if ($err !== '') {
    json_out(array('ok' => false, 'msg' => $err));
}

$configDir = NAV_ROOT . '/config';
if (!is_dir($configDir) || !is_writable($configDir)) {
    json_out(array('ok' => false, 'msg' => 'config/ 目录不可写，请先设置 755 权限'));
}

$configFile = $configDir . '/config.php';
if (is_file($configFile) && !is_writable($configFile)) {
    json_out(array('ok' => false, 'msg' => 'config/config.php 已存在且不可写，请检查权限'));
}

$toSave = array(
    'site_name' => $c['site_name'],
    'db_host'   => $c['db_host'],
    'db_port'   => $c['db_port'],
    'db_name'   => $c['db_name'],
    'db_user'   => $c['db_user'],
    'db_pass'   => $c['db_pass'],
    'prefix'    => $c['prefix'],
    'theme'     => 'neon-space',
);

$content = "<?php\n/**\n * 由安装向导生成，请勿手动修改。\n * 本目录已通过 .htaccess / Nginx 规则禁止直接访问。\n */\nreturn " . var_export($toSave, true) . ";\n";

$tmp = $configFile . '.tmp';
if (file_put_contents($tmp, $content, LOCK_EX) === false) {
    json_out(array('ok' => false, 'msg' => '写入配置文件失败，请检查目录权限'));
}
if (!@rename($tmp, $configFile)) {
    @unlink($tmp);
    json_out(array('ok' => false, 'msg' => '替换配置文件失败，请检查目录权限'));
}
@chmod($configFile, 0644);

json_out(array('ok' => true, 'msg' => '配置文件已生成'));
