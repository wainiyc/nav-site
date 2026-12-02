<?php
/** 后台公共头部（需在 bootstrap 与 require_admin 之后引入） */
$active = isset($active) ? $active : '';
$adminUser = isset($_SESSION['admin_user']) ? $_SESSION['admin_user'] : '';
$flash = flash_take();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex,nofollow">
    <title><?php echo e(isset($pageTitle) ? $pageTitle : '管理后台'); ?> - 个人导航站</title>
    <link rel="stylesheet" href="<?php echo asset('css/common.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset('css/admin.css'); ?>">
</head>
<body>
<header class="admin-topbar">
    <div class="topbar-inner">
        <a class="admin-brand" href="index.php">
            <span class="brand-mark">N</span><span>导航后台</span>
        </a>
        <nav class="admin-nav">
            <a href="index.php" class="<?php echo $active === 'home' ? 'active' : ''; ?>">概览</a>
            <a href="categories.php" class="<?php echo $active === 'categories' ? 'active' : ''; ?>">分类管理</a>
            <a href="sites.php" class="<?php echo $active === 'sites' ? 'active' : ''; ?>">站点管理</a>
            <a href="settings.php" class="<?php echo $active === 'settings' ? 'active' : ''; ?>">外观设置</a>
        </nav>
        <div class="topbar-right">
            <span class="admin-name"><?php echo e($adminUser); ?></span>
            <a class="btn btn-sm btn-ghost" href="logout.php">退出</a>
        </div>
    </div>
</header>
<main class="admin-main">
<?php if ($flash): ?>
    <div class="notice notice-<?php echo $flash['type'] === 'err' ? 'err' : 'ok'; ?>"><?php echo e($flash['message']); ?></div>
<?php endif; ?>
