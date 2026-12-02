<?php
/**
 * PDO 数据库封装
 */

/** 用配置数组建立数据库连接（不依赖全局状态，安装向导与前台共用） */
function db_connect_config($config)
{
    $host = isset($config['db_host']) ? $config['db_host'] : 'localhost';
    $port = isset($config['db_port']) && $config['db_port'] !== '' ? $config['db_port'] : '3306';
    $name = isset($config['db_name']) ? $config['db_name'] : '';
    $user = isset($config['db_user']) ? $config['db_user'] : '';
    $pass = isset($config['db_pass']) ? $config['db_pass'] : '';

    $dsn = 'mysql:host=' . $host . ';port=' . $port . ';dbname=' . $name . ';charset=utf8mb4';
    $pdo = new PDO($dsn, $user, $pass, array(
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ));
    $pdo->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
    return $pdo;
}

/** 获取当前全局连接 */
function db()
{
    global $nav_pdo;
    return $nav_pdo;
}

/** 带前缀的完整表名 */
function tbl($name)
{
    $prefix = defined('NAV_PREFIX') ? NAV_PREFIX : 'nav_';
    return $prefix . $name;
}

/** 查询多行 */
function db_all($sql, $params = array())
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/** 查询一行 */
function db_one($sql, $params = array())
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch();
    return $row === false ? null : $row;
}

/** 查询单个值 */
function db_value($sql, $params = array())
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $value = $stmt->fetchColumn();
    return $value === false ? null : $value;
}

/** 执行写操作，返回影响行数 */
function db_exec($sql, $params = array())
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->rowCount();
}
