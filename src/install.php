<?php
/**
 * 初始化向导（单页 + 弹窗）
 * 已完成初始化时拒绝访问。
 */
if (is_file(__DIR__ . '/install.lock')) {
    http_response_code(403);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html lang="zh-CN"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
        . '<title>已安装</title><style>body{font-family:system-ui,-apple-system,"Microsoft YaHei",sans-serif;background:#f5f7fb;color:#1f2937;'
        . 'display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;padding:20px}'
        . '.box{background:#fff;padding:32px;border-radius:16px;box-shadow:0 8px 30px rgba(0,0,0,.06);max-width:480px;text-align:center}'
        . 'a{color:#4f46e5;text-decoration:none}</style></head><body><div class="box">'
        . '<h2>站点已完成初始化</h2><p>出于安全考虑，安装向导已关闭。</p>'
        . '<p>如需重装，请手动删除 <code>install.lock</code> 与 <code>config/config.php</code>。</p>'
        . '<p><a href="index.php">返回首页</a></p></div></body></html>';
    exit;
}

define('NAV_BASE', '');
require __DIR__ . '/app/helpers.php';
$csrf = csrf_token();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex,nofollow">
    <title>初始化向导 - 个人导航站</title>
    <link rel="stylesheet" href="<?php echo asset('css/common.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset('css/install.css'); ?>">
</head>
<body>
<div class="install-wrap">
    <header class="install-header">
        <div class="install-logo">N</div>
        <div>
            <h1>个人导航站</h1>
            <p>初始化向导 · 只需几步即可开始使用</p>
        </div>
    </header>

    <!-- 欢迎区 -->
    <section class="panel" id="welcomePanel">
        <div class="welcome-icon">✦</div>
        <h2>欢迎使用</h2>
        <p class="muted">请准备 MySQL 数据库账户信息。向导会自动检查环境、创建数据表并生成配置。</p>
        <ul class="tips">
            <li>PHP 7.4+，需启用 PDO / pdo_mysql</li>
            <li>MySQL 5.7 / 8.0，数据库不存在时会自动创建</li>
            <li>config/ 与 assets/favicons/ 目录需要可写</li>
        </ul>
        <button type="button" class="btn btn-primary btn-lg btn-block" id="btnStart">开始初始化</button>
    </section>

    <!-- 配置表单 -->
    <section class="panel" id="configPanel" hidden>
        <h2>站点与数据库配置</h2>
        <p class="muted">带 <em>*</em> 为必填项。密码仅用于本次初始化，不会显示在页面中。</p>
        <form id="installForm" autocomplete="off">
            <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">

            <fieldset>
                <legend>站点信息</legend>
                <div class="field">
                    <label for="site_name">网站名称 <em>*</em></label>
                    <input type="text" id="site_name" name="site_name" maxlength="50" placeholder="例如：我的导航" required>
                </div>
            </fieldset>

            <fieldset>
                <legend>数据库</legend>
                <div class="field-row">
                    <div class="field">
                        <label for="db_host">数据库主机 <em>*</em></label>
                        <input type="text" id="db_host" name="db_host" value="localhost" required>
                    </div>
                    <div class="field field-sm">
                        <label for="db_port">端口 <em>*</em></label>
                        <input type="text" id="db_port" name="db_port" value="3306" inputmode="numeric" required>
                    </div>
                </div>
                <div class="field-row">
                    <div class="field">
                        <label for="db_name">数据库名 <em>*</em></label>
                        <input type="text" id="db_name" name="db_name" placeholder="nav_site" required>
                    </div>
                    <div class="field">
                        <label for="db_user">用户名 <em>*</em></label>
                        <input type="text" id="db_user" name="db_user" autocomplete="off" required>
                    </div>
                </div>
                <div class="field-row">
                    <div class="field">
                        <label for="db_pass">数据库密码</label>
                        <input type="password" id="db_pass" name="db_pass" autocomplete="new-password" placeholder="允许为空">
                    </div>
                    <div class="field">
                        <label for="prefix">表前缀 <em>*</em></label>
                        <input type="text" id="prefix" name="prefix" value="nav_" maxlength="30" required>
                    </div>
                </div>
                <button type="button" class="btn btn-ghost" id="btnTest">测试数据库</button>
            </fieldset>

            <fieldset>
                <legend>管理员账号</legend>
                <div class="field-row">
                    <div class="field">
                        <label for="admin_user">管理员用户名 <em>*</em></label>
                        <input type="text" id="admin_user" name="admin_user" maxlength="30" placeholder="admin" required>
                    </div>
                    <div class="field">
                        <label for="admin_pass">管理员密码 <em>*</em></label>
                        <input type="password" id="admin_pass" name="admin_pass" autocomplete="new-password" minlength="6" required>
                    </div>
                </div>
                <div class="field">
                    <label for="admin_pass2">确认密码 <em>*</em></label>
                    <input type="password" id="admin_pass2" name="admin_pass2" autocomplete="new-password" minlength="6" required>
                </div>
            </fieldset>

            <div class="form-actions">
                <button type="button" class="btn btn-ghost" id="btnBackWelcome">返回</button>
                <button type="submit" class="btn btn-primary" id="btnInstall">开始初始化</button>
            </div>
        </form>
    </section>
</div>

<!-- 测试结果弹窗 -->
<div class="modal" id="testModal" hidden>
    <div class="modal-mask" data-close="testModal"></div>
    <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="testTitle">
        <h3 id="testTitle">数据库连接测试</h3>
        <div id="testResult" class="result-box"></div>
        <div class="modal-actions">
            <button type="button" class="btn btn-primary" data-close="testModal">知道了</button>
        </div>
    </div>
</div>

<!-- 进度弹窗 -->
<div class="modal" id="progressModal" hidden>
    <div class="modal-mask"></div>
    <div class="modal-box modal-wide" role="dialog" aria-modal="true" aria-labelledby="progressTitle">
        <h3 id="progressTitle">正在初始化</h3>
        <p class="muted" id="progressHint">请勿关闭页面...</p>
        <ol class="step-list" id="stepList"></ol>
        <div class="modal-actions" id="progressActions" hidden>
            <button type="button" class="btn btn-ghost" id="btnBackConfig">返回修改配置</button>
            <button type="button" class="btn btn-primary" id="btnRetry">重试</button>
        </div>
    </div>
</div>

<!-- 完成弹窗 -->
<div class="modal" id="doneModal" hidden>
    <div class="modal-mask"></div>
    <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="doneTitle">
        <div class="done-icon">✓</div>
        <h3 id="doneTitle">初始化完成</h3>
        <p class="muted">正在跳转到导航首页...</p>
        <div class="modal-actions">
            <a class="btn btn-primary" href="index.php">立即进入首页</a>
        </div>
    </div>
</div>

<script src="<?php echo asset('js/install.js'); ?>"></script>
</body>
</html>
