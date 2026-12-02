<?php
/** 后台外观设置：切换前台主题、修改站点名称 */
define('NAV_BASE', '../');
require dirname(__DIR__) . '/app/bootstrap.php';

if (!NAV_INSTALLED || !$nav_pdo) {
    redirect('install.php');
}
require_admin();

$active = 'settings';
$pageTitle = '外观设置';
$themes = nav_themes();
$currentTheme = nav_current_theme();
$currentName = isset($nav_config['site_name']) && $nav_config['site_name'] !== '' ? $nav_config['site_name'] : '我的导航';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_is_valid()) {
        flash_set('表单校验失败，请刷新后重试', 'err');
    } else {
        $theme = post_param('theme');
        $name = trim(post_param('site_name'));
        $nameLength = function_exists('mb_strlen') ? mb_strlen($name, 'UTF-8') : strlen($name);

        if (!isset($themes[$theme])) {
            flash_set('所选主题不存在，请重新选择', 'err');
        } elseif ($name === '' || $nameLength > 50) {
            flash_set('网站名称需为 1-50 个字符', 'err');
        } elseif (!nav_save_config(array('theme' => $theme, 'site_name' => $name))) {
            flash_set('保存失败：请确认 config/ 目录与 config/config.php 可写（755 / 644）', 'err');
        } else {
            flash_set('设置已保存，前台已切换为「' . $themes[$theme]['name'] . '」');
        }
    }
    redirect_admin('settings.php');
}

include __DIR__ . '/_header.php';
?>

<div class="page-head">
    <div><h1>外观设置</h1><p class="muted">选择前台样式，保存后立即可在前台生效</p></div>
    <div class="head-actions">
        <a class="btn btn-ghost" href="<?php echo url('index.php'); ?>" target="_blank" rel="noopener">预览首页 ↗</a>
    </div>
</div>

<form method="post" action="settings.php">
    <?php echo csrf_field(); ?>

    <section class="panel-box">
        <h2>基本信息</h2>
        <div class="field">
            <label for="site_name">网站名称</label>
            <input type="text" id="site_name" name="site_name" maxlength="50" required value="<?php echo e($currentName); ?>">
            <small class="hint">显示在首页顶部与浏览器标题中。</small>
        </div>
    </section>

    <section class="panel-box">
        <h2>前台主题</h2>
        <p class="muted theme-tip">当前主题：<strong><?php echo e($themes[$currentTheme]['name']); ?></strong>。切换后无需改代码，刷新首页即可看到新样式。</p>
        <div class="theme-grid">
            <?php foreach ($themes as $key => $theme): ?>
                <label class="theme-card <?php echo $key === $currentTheme ? 'selected' : ''; ?>">
                    <input type="radio" name="theme" value="<?php echo e($key); ?>" <?php echo $key === $currentTheme ? 'checked' : ''; ?>>
                    <span class="theme-demo demo-<?php echo e($key); ?>" aria-hidden="true">
                        <span class="d-head"><i></i><i></i></span>
                        <span class="d-title"></span>
                        <span class="d-cards"><i></i><i></i><i></i><i></i></span>
                    </span>
                    <span class="theme-meta">
                        <strong><?php echo e($theme['name']); ?></strong>
                        <small><?php echo e($theme['desc']); ?></small>
                    </span>
                    <span class="theme-check">✓</span>
                </label>
            <?php endforeach; ?>
        </div>
    </section>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary btn-lg">保存设置</button>
    </div>
</form>

<?php include __DIR__ . '/_footer.php'; ?>
