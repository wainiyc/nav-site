<?php
/** 后台概览 */
define('NAV_BASE', '../');
require dirname(__DIR__) . '/app/bootstrap.php';

if (!NAV_INSTALLED || !$nav_pdo) {
    redirect('install.php');
}
require_admin();

$active = 'home';
$pageTitle = '概览';

$catCount = (int)db_value('SELECT COUNT(*) FROM `' . tbl('categories') . '`');
$siteCount = (int)db_value('SELECT COUNT(*) FROM `' . tbl('sites') . '`');
$pinnedCount = (int)db_value('SELECT COUNT(*) FROM `' . tbl('sites') . '` WHERE is_pinned = 1');
$recentSites = db_all('SELECT s.id, s.name, c.name AS category_name
    FROM `' . tbl('sites') . '` s
    LEFT JOIN `' . tbl('categories') . '` c ON c.id = s.category_id
    ORDER BY s.id DESC LIMIT 8');

include __DIR__ . '/_header.php';
?>

<div class="page-head">
    <div><h1>概览</h1><p class="muted">站点运行状态一览</p></div>
    <div class="head-actions">
        <a class="btn btn-primary" href="sites.php?action=add">+ 新增站点</a>
        <a class="btn btn-ghost" href="categories.php?action=add">新增分类</a>
    </div>
</div>

<div class="stat-grid">
    <div class="stat-card"><span class="stat-label">分类数量</span><strong><?php echo $catCount; ?></strong><a href="categories.php">管理分类 →</a></div>
    <div class="stat-card"><span class="stat-label">站点数量</span><strong><?php echo $siteCount; ?></strong><a href="sites.php">管理站点 →</a></div>
    <div class="stat-card"><span class="stat-label">置顶站点</span><strong><?php echo $pinnedCount; ?></strong><a href="sites.php">查看常用 →</a></div>
</div>

<section class="panel-box">
    <h2>最近添加的站点</h2>
    <?php if (empty($recentSites)): ?>
        <p class="muted">还没有站点，点击上方“新增站点”开始添加。</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>名称</th><th>分类</th><th>操作</th></tr></thead>
                <tbody>
                <?php foreach ($recentSites as $site): ?>
                    <tr>
                        <td data-label="名称"><?php echo e($site['name']); ?></td>
                        <td data-label="分类"><?php echo e($site['category_name'] ? $site['category_name'] : '未分类'); ?></td>
                        <td data-label="操作"><a href="sites.php?action=edit&id=<?php echo (int)$site['id']; ?>">编辑</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php
$currentThemeKey = nav_current_theme();
$allThemes = nav_themes();
?>
<section class="panel-box theme-shortcut">
    <div><strong>前台外观</strong><span class="muted">当前主题：<?php echo e($allThemes[$currentThemeKey]['name']); ?></span></div>
    <a class="btn btn-ghost" href="settings.php">切换主题 →</a>
</section>

<?php include __DIR__ . '/_footer.php'; ?>
