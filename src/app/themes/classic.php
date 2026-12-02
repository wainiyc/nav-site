<?php
/** 前台主题：经典简约 —— 保留原版浅色吸顶布局，由 index.php 引入。 */
if (!defined('NAV_ROOT')) { http_response_code(404); exit; }
?>
<!DOCTYPE html><html lang="zh-CN"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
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

$groups = array();
foreach ($categories as $cat) {
    $catId = (int)$cat['id'];
    if (!empty($byCategory[$catId])) {
        $groups[] = array('category' => $cat, 'sites' => $byCategory[$catId]);
    }
}

/** 渲染单张站点卡片 */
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
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#ffffff">
    <title><?php echo e($siteName); ?></title>
    <link rel="stylesheet" href="<?php echo asset('css/common.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset('css/main.css'); ?>">
</head>
<body>
<header class="site-header">
    <a class="brand" href="index.php" aria-label="<?php echo e($siteName); ?> 首页">
        <span class="brand-mark">N</span>
        <span class="brand-name"><?php echo e($siteName); ?></span>
    </a>
    <div class="search-wrap">
        <span class="search-icon" aria-hidden="true">⌕</span>
        <input type="search" id="siteSearch" placeholder="搜索名称、描述或网址..." autocomplete="off" aria-label="搜索站点">
        <button type="button" id="searchClear" class="search-clear" aria-label="清空搜索" hidden>×</button>
    </div>
</header>

<nav class="quickbar" id="quickbar" aria-label="分类快捷导航">
    <div class="quickbar-inner">
        <?php if (!empty($pinned)): ?>
            <a class="quick-link" href="#pinned">常用</a>
        <?php endif; ?>
        <?php foreach ($groups as $group): ?>
            <a class="quick-link" href="#cat-<?php echo (int)$group['category']['id']; ?>"><?php echo e($group['category']['name']); ?></a>
        <?php endforeach; ?>
    </div>
</nav>

<main class="container" id="main">
    <div id="sections">
        <?php if (!empty($pinned)): ?>
            <section class="category-section" id="pinned" data-section>
                <h2 class="category-title"><span class="title-dot"></span>常用<span class="category-count"><?php echo count($pinned); ?></span></h2>
                <div class="site-grid">
                    <?php foreach ($pinned as $site) { render_site_card($site); } ?>
                </div>
            </section>
        <?php endif; ?>

        <?php foreach ($groups as $group): ?>
            <section class="category-section" id="cat-<?php echo (int)$group['category']['id']; ?>" data-section>
                <h2 class="category-title"><span class="title-dot"></span><?php echo e($group['category']['name']); ?><span class="category-count"><?php echo count($group['sites']); ?></span></h2>
                <div class="site-grid">
                    <?php foreach ($group['sites'] as $site) { render_site_card($site); } ?>
                </div>
            </section>
        <?php endforeach; ?>
    </div>

    <div class="empty-state" id="noResult" hidden>
        <div class="empty-icon">⌕</div>
        <p>未找到相关站点</p>
        <span>换个关键词试试吧</span>
    </div>

    <?php if (empty($pinned) && empty($groups)): ?>
        <div class="empty-state">
            <div class="empty-icon">✦</div>
            <p>还没有任何站点</p>
            <span>登录后到后台添加分类与站点</span>
        </div>
    <?php endif; ?>
</main>

<footer class="site-footer">
    <span><?php echo e($siteName); ?></span>
    <span class="footer-sep">·</span>
    <a href="<?php echo url('admin/index.php'); ?>">管理后台</a>
</footer>

<button type="button" id="backTop" class="back-top" aria-label="回到顶部" title="回到顶部" hidden>↑</button>

<script src="<?php echo asset('js/app.js'); ?>"></script>
</body>
</html>
