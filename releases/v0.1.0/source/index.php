<?php
/**
 * 导航首页：未初始化则引导安装；已初始化则按后台所选主题渲染只读首页。
 */
define('NAV_BASE', '');
require __DIR__ . '/app/bootstrap.php';

if (!NAV_INSTALLED) {
    header('Location: ' . NAV_BASE . 'install.php');
    exit;
}

if (!$nav_pdo) {
    http_response_code(500);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html lang="zh-CN"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
        . '<title>数据库连接失败</title></head><body style="font-family:system-ui,sans-serif;padding:40px;text-align:center">'
        . '<h2>数据库连接失败</h2><p>请检查 config/config.php 中的数据库配置，或确认 MySQL 服务已启动。</p>'
        . '<p><a href="install.php">前往安装向导</a></p></body></html>';
    exit;
}

$siteName = isset($nav_config['site_name']) && $nav_config['site_name'] !== '' ? $nav_config['site_name'] : '我的导航';

$pinned = db_all('SELECT * FROM `' . tbl('sites') . '` WHERE is_pinned = 1 ORDER BY sort ASC, id ASC');
$categories = db_all('SELECT * FROM `' . tbl('categories') . '` ORDER BY sort ASC, id ASC');
$otherSites = db_all('SELECT * FROM `' . tbl('sites') . '` WHERE is_pinned = 0 ORDER BY sort ASC, id ASC');

$byCategory = array();
foreach ($otherSites as $site) {
    $byCategory[(int)$site['category_id']][] = $site;
}

/* 空分类不在前台展示 */
$groups = array();
foreach ($categories as $cat) {
    $catId = (int)$cat['id'];
    if (!empty($byCategory[$catId])) {
        $groups[] = array('category' => $cat, 'sites' => $byCategory[$catId]);
    }
}

/**
 * 渲染单张站点卡片（经典主题使用；其余主题在各自模板中用 JS 渲染）。
 */
function render_site_card($site)
{
    $name = (string)$site['name'];
    $desc = (string)$site['description'];
    $url  = (string)$site['url'];
    $icon = trim((string)$site['icon']);
    $blank = (int)$site['target_blank'] === 1;

    if (function_exists('mb_substr')) {
        $initial = mb_substr($name, 0, 1, 'UTF-8');
    } else {
        $initial = $name !== '' ? $name[0] : '?';
    }
    if ($initial === '') {
        $initial = '?';
    }

    $searchText = strtolower($name . ' ' . $desc . ' ' . $url);

    echo '<a class="site-card" href="' . e($url) . '" target="' . ($blank ? '_blank' : '_self') . '"'
        . ' rel="noopener noreferrer" data-search="' . e($searchText) . '">';
    echo '<span class="site-icon"><span class="icon-letter">' . e($initial) . '</span>';
    if ($icon !== '') {
        echo '<img src="' . e($icon) . '" alt="" loading="lazy" decoding="async" onerror="this.remove()">';
    }
    echo '</span>';
    echo '<span class="site-body"><span class="site-name">' . e($name) . '</span>';
    echo '<span class="site-desc">' . ($desc !== '' ? e($desc) : e($url)) . '</span></span>';
    echo '</a>';
}

/* ---------------------------------------------------------------- *
 * 为 JS 驱动的主题准备数据。配色按名称哈希稳定生成，切换主题不变色。
 * ---------------------------------------------------------------- */
$palette = array(
    array('#6d5efc', '#3b82f6'), array('#10b981', '#059669'), array('#f97316', '#ef4444'),
    array('#0ea5e9', '#0369a1'), array('#8b5cf6', '#6d28d9'), array('#14b8a6', '#0d9488'),
    array('#ec4899', '#a855f7'), array('#eab308', '#b45309'), array('#475569', '#1e293b'),
    array('#22c55e', '#15803d'), array('#3b82f6', '#1e3a8a'), array('#ef4444', '#991b1b'),
);

$themeCats = array();
foreach ($groups as $group) {
    $themeCats[] = array(
        'id'   => (string)(int)$group['category']['id'],
        'name' => (string)$group['category']['name'],
    );
}

$themeSites = array();
$orderedSites = array_merge($pinned, $otherSites);
foreach ($orderedSites as $site) {
    $name = (string)$site['name'];
    $desc = trim((string)$site['description']);
    if ($desc === '') {
        $desc = (string)$site['url'];
    }
    if (function_exists('mb_substr')) {
        $initial = mb_substr($name, 0, 1, 'UTF-8');
    } else {
        $initial = $name !== '' ? $name[0] : '?';
    }
    if ($initial === '') {
        $initial = '?';
    }
    $colorIndex = hexdec(substr(md5($name), 0, 4)) % count($palette);

    $themeSites[] = array(
        'name'  => $name,
        'url'   => (string)$site['url'],
        'desc'  => $desc,
        'cat'   => (string)(int)$site['category_id'],
        'icon'  => $initial,
        'img'   => trim((string)$site['icon']),
        'c1'    => $palette[$colorIndex][0],
        'c2'    => $palette[$colorIndex][1],
        'pin'   => (int)$site['is_pinned'] === 1 ? 1 : 0,
        'blank' => (int)$site['target_blank'] === 1 ? 1 : 0,
    );
}

/* 主题白名单校验，避免配置被改写后包含任意路径 */
$theme = nav_current_theme();
$themes = nav_themes();
if (!isset($themes[$theme]) || !is_file(NAV_ROOT . '/app/themes/' . $theme . '.php')) {
    $theme = 'classic';
}
include NAV_ROOT . '/app/themes/' . $theme . '.php';
