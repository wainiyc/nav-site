<?php
/** 后台分类管理：列表 / 新增 / 编辑 / 删除 */
define('NAV_BASE', '../');
require dirname(__DIR__) . '/app/bootstrap.php';

if (!NAV_INSTALLED || !$nav_pdo) {
    redirect('install.php');
}
require_admin();

$active = 'categories';
$pageTitle = '分类管理';

/* 处理提交（PRG 模式，避免刷新重复提交） */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_is_valid()) {
        flash_set('表单校验失败，请刷新后重试', 'err');
    } else {
        $op = post_param('op');
        $id = (int)post_param('id');
        if ($op === 'delete') {
            $count = (int)db_value('SELECT COUNT(*) FROM `' . tbl('sites') . '` WHERE category_id = :id', array(':id' => $id));
            if ($count > 0) {
                flash_set('该分类下还有 ' . $count . ' 个站点，请先移走站点后再删除', 'err');
            } else {
                db_exec('DELETE FROM `' . tbl('categories') . '` WHERE id = :id', array(':id' => $id));
                flash_set('分类已删除');
            }
        } elseif ($op === 'add' || $op === 'edit') {
            $name = trim(post_param('name'));
            $sort = (int)post_param('sort');
            if ($name === '' || mb_strlen_safe($name) > 50) {
                flash_set('分类名称需为 1-50 个字符', 'err');
            } elseif ($op === 'add') {
                db_exec('INSERT INTO `' . tbl('categories') . '` (name, sort, created_at) VALUES (:n, :s, :t)',
                    array(':n' => $name, ':s' => $sort, ':t' => date('Y-m-d H:i:s')));
                flash_set('分类已添加');
            } else {
                db_exec('UPDATE `' . tbl('categories') . '` SET name = :n, sort = :s WHERE id = :id',
                    array(':n' => $name, ':s' => $sort, ':id' => $id));
                flash_set('分类已更新');
            }
        }
    }
    redirect_admin('categories.php');
}

function mb_strlen_safe($str)
{
    return function_exists('mb_strlen') ? mb_strlen($str, 'UTF-8') : strlen($str);
}

$editing = null;
$editId = (int)get_param('edit');
if ($editId > 0) {
    $editing = db_one('SELECT * FROM `' . tbl('categories') . '` WHERE id = :id', array(':id' => $editId));
}

$categories = db_all('SELECT c.id, c.name, c.sort, COUNT(s.id) AS site_count
    FROM `' . tbl('categories') . '` c
    LEFT JOIN `' . tbl('sites') . '` s ON s.category_id = c.id
    GROUP BY c.id, c.name, c.sort
    ORDER BY c.sort ASC, c.id ASC');

include __DIR__ . '/_header.php';
?>

<div class="page-head">
    <div><h1>分类管理</h1><p class="muted">共 <?php echo count($categories); ?> 个分类</p></div>
    <div class="head-actions"><a class="btn btn-primary" href="categories.php?action=add">+ 新增分类</a></div>
</div>

<?php if (get_param('action') === 'add' || $editing): ?>
    <section class="panel-box form-panel">
        <h2><?php echo $editing ? '编辑分类' : '新增分类'; ?></h2>
        <form method="post" action="categories.php">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="op" value="<?php echo $editing ? 'edit' : 'add'; ?>">
            <?php if ($editing): ?><input type="hidden" name="id" value="<?php echo (int)$editing['id']; ?>"><?php endif; ?>
            <div class="form-grid">
                <div class="field">
                    <label for="name">分类名称 <em>*</em></label>
                    <input type="text" id="name" name="name" maxlength="50" required value="<?php echo e($editing ? $editing['name'] : ''); ?>">
                </div>
                <div class="field">
                    <label for="sort">排序（数字越小越靠前）</label>
                    <input type="number" id="sort" name="sort" value="<?php echo e($editing ? $editing['sort'] : '0'); ?>">
                </div>
            </div>
            <div class="form-actions">
                <a class="btn btn-ghost" href="categories.php">取消</a>
                <button type="submit" class="btn btn-primary"><?php echo $editing ? '保存修改' : '添加分类'; ?></button>
            </div>
        </form>
    </section>
<?php endif; ?>

<section class="panel-box">
    <?php if (empty($categories)): ?>
        <p class="muted">暂无分类，请点击“新增分类”。</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>分类名称</th><th>排序</th><th>站点数</th><th>操作</th></tr></thead>
                <tbody>
                <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td data-label="分类名称"><strong><?php echo e($cat['name']); ?></strong></td>
                        <td data-label="排序"><?php echo (int)$cat['sort']; ?></td>
                        <td data-label="站点数"><?php echo (int)$cat['site_count']; ?></td>
                        <td data-label="操作">
                            <div class="row-actions">
                                <a class="btn btn-sm btn-ghost" href="sites.php?cat=<?php echo (int)$cat['id']; ?>">查看站点</a>
                                <a class="btn btn-sm btn-ghost" href="categories.php?edit=<?php echo (int)$cat['id']; ?>">编辑</a>
                                <form method="post" action="categories.php" class="inline-form" data-confirm="确定删除分类“<?php echo e($cat['name']); ?>”吗？">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="op" value="delete">
                                    <input type="hidden" name="id" value="<?php echo (int)$cat['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">删除</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/_footer.php'; ?>
