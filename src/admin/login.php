<?php
/** 后台登录 */
define('NAV_BASE', '../');
require dirname(__DIR__) . '/app/bootstrap.php';

if (!NAV_INSTALLED || !$nav_pdo) {
    redirect('install.php');
}
if (admin_logged_in()) {
    redirect_admin('index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_is_valid()) {
        $error = '表单校验失败，请刷新页面后重试';
    } else {
        nav_session_start();
        $now = time();
        $lockUntil = isset($_SESSION['login_lock_until']) ? (int)$_SESSION['login_lock_until'] : 0;
        if ($lockUntil > $now) {
            $error = '尝试次数过多，请在 ' . ($lockUntil - $now) . ' 秒后重试';
        } else {
            $username = trim(post_param('username'));
            $password = post_param('password');
            $admin = db_one('SELECT * FROM `' . tbl('admins') . '` WHERE username = :u LIMIT 1', array(':u' => $username));
            if ($admin && password_verify($password, $admin['password'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = (int)$admin['id'];
                $_SESSION['admin_user'] = $admin['username'];
                unset($_SESSION['login_attempts'], $_SESSION['login_lock_until']);
                redirect_admin('index.php');
            } else {
                $attempts = isset($_SESSION['login_attempts']) ? (int)$_SESSION['login_attempts'] + 1 : 1;
                $_SESSION['login_attempts'] = $attempts;
                if ($attempts >= 5) {
                    $_SESSION['login_lock_until'] = $now + 600;
                    $_SESSION['login_attempts'] = 0;
                    $error = '连续失败 5 次，已锁定 10 分钟';
                } else {
                    $error = '用户名或密码错误，还可尝试 ' . (5 - $attempts) . ' 次';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex,nofollow">
    <title>后台登录 - 个人导航站</title>
    <link rel="stylesheet" href="<?php echo asset('css/common.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset('css/admin.css'); ?>">
</head>
<body class="login-body">
<div class="login-card">
    <div class="login-brand">
        <span class="brand-mark">N</span>
        <div><strong>管理后台</strong><span class="muted">个人导航站</span></div>
    </div>
    <h2>登录</h2>
    <?php if ($error !== ''): ?>
        <div class="notice notice-err"><?php echo e($error); ?></div>
    <?php endif; ?>
    <form method="post" action="login.php">
        <?php echo csrf_field(); ?>
        <div class="field">
            <label for="username">用户名</label>
            <input type="text" id="username" name="username" autocomplete="username" required autofocus>
        </div>
        <div class="field">
            <label for="password">密码</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required>
        </div>
        <button type="submit" class="btn btn-primary btn-lg btn-block">登录</button>
    </form>
    <p class="login-back"><a href="<?php echo url('index.php'); ?>">← 返回导航首页</a></p>
</div>
</body>
</html>
