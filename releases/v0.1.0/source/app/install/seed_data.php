<?php
/** 安装步骤 4：写入默认数据（示例分类 / 示例站点 / 管理员账号），可重复执行 */
require __DIR__ . '/common.php';
install_guard();

$c = install_config_from_post();
$err = install_validate_full($c);
if ($err !== '') {
    json_out(array('ok' => false, 'msg' => $err));
}

$p = $c['prefix'];
$now = date('Y-m-d H:i:s');

try {
    $pdo = install_pdo_db($c, true);
    $pdo->beginTransaction();

    /* 管理员：用户名已存在则更新密码，便于初始化失败后重试 */
    $stmt = $pdo->prepare('SELECT id FROM `' . $p . 'admins` WHERE username = :u LIMIT 1');
    $stmt->execute(array(':u' => $c['admin_user']));
    $adminId = $stmt->fetchColumn();
    $hash = password_hash($c['admin_pass'], PASSWORD_DEFAULT);
    if ($adminId) {
        $upd = $pdo->prepare('UPDATE `' . $p . 'admins` SET password = :pwd WHERE id = :id');
        $upd->execute(array(':pwd' => $hash, ':id' => $adminId));
    } else {
        $ins = $pdo->prepare('INSERT INTO `' . $p . 'admins` (username, password, created_at) VALUES (:u, :pwd, :t)');
        $ins->execute(array(':u' => $c['admin_user'], ':pwd' => $hash, ':t' => $now));
    }

    /* 示例分类：仅当分类表为空时写入 */
    $count = (int)$pdo->query('SELECT COUNT(*) FROM `' . $p . 'categories`')->fetchColumn();
    if ($count === 0) {
        $categories = array(
            array('常用工具', 10),
            array('开发资源', 20),
            array('设计灵感', 30),
            array('学习资料', 40),
        );
        $insCat = $pdo->prepare('INSERT INTO `' . $p . 'categories` (name, sort, created_at) VALUES (:n, :s, :t)');
        foreach ($categories as $cat) {
            $insCat->execute(array(':n' => $cat[0], ':s' => $cat[1], ':t' => $now));
        }
    }

    /* 示例站点：仅当站点表为空时写入 */
    $countSites = (int)$pdo->query('SELECT COUNT(*) FROM `' . $p . 'sites`')->fetchColumn();
    if ($countSites === 0) {
        $catRows = $pdo->query('SELECT id, name FROM `' . $p . 'categories` ORDER BY sort ASC, id ASC')->fetchAll();
        $catIds = array();
        foreach ($catRows as $row) {
            $catIds[$row['name']] = (int)$row['id'];
        }
        $defaultCat = isset($catIds['常用工具']) ? $catIds['常用工具'] : (isset($catRows[0]) ? (int)$catRows[0]['id'] : 0);

        $samples = array(
            array('category_id' => $defaultCat, 'name' => '百度', 'url' => 'https://www.baidu.com/', 'description' => '常用搜索引擎', 'sort' => 10, 'is_pinned' => 1, 'target_blank' => 1),
            array('category_id' => $defaultCat, 'name' => 'GitHub', 'url' => 'https://github.com/', 'description' => '代码托管与开源社区', 'sort' => 20, 'is_pinned' => 1, 'target_blank' => 1),
            array('category_id' => isset($catIds['开发资源']) ? $catIds['开发资源'] : $defaultCat, 'name' => 'MDN Web Docs', 'url' => 'https://developer.mozilla.org/', 'description' => 'Web 开发文档', 'sort' => 10, 'is_pinned' => 0, 'target_blank' => 1),
            array('category_id' => isset($catIds['设计灵感']) ? $catIds['设计灵感'] : $defaultCat, 'name' => 'Dribbble', 'url' => 'https://dribbble.com/', 'description' => '设计作品灵感社区', 'sort' => 10, 'is_pinned' => 0, 'target_blank' => 1),
            array('category_id' => isset($catIds['学习资料']) ? $catIds['学习资料'] : $defaultCat, 'name' => '中国大学 MOOC', 'url' => 'https://www.icourse163.org/', 'description' => '在线课程学习平台', 'sort' => 10, 'is_pinned' => 0, 'target_blank' => 1),
        );
        $insSite = $pdo->prepare('INSERT INTO `' . $p . 'sites`
            (category_id, name, url, icon, description, sort, is_pinned, target_blank, created_at)
            VALUES (:cid, :n, :u, NULL, :d, :s, :pin, :blank, :t)');
        foreach ($samples as $site) {
            $insSite->execute(array(
                ':cid'   => $site['category_id'],
                ':n'     => $site['name'],
                ':u'     => $site['url'],
                ':d'     => $site['description'],
                ':s'     => $site['sort'],
                ':pin'   => $site['is_pinned'],
                ':blank' => $site['target_blank'],
                ':t'     => $now,
            ));
        }
    }

    $pdo->commit();
    json_out(array('ok' => true, 'msg' => '默认数据写入完成（示例分类 / 站点 / 管理员）'));
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    json_out(array('ok' => false, 'msg' => '写入默认数据失败：' . install_safe_error($e, $c)));
}
