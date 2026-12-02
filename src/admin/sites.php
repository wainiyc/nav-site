<?php
/** 后台站点管理：列表（按分类筛选）/ 新增 / 编辑 / 删除 / 自动获取图标 */
define('NAV_BASE', '../');
require dirname(__DIR__) . '/app/bootstrap.php';

if (!NAV_INSTALLED || !$nav_pdo) {
    redirect('install.php');
}
require_admin();

$active = 'sites';
$pageTitle = '站点管理';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_is_valid()) {
        flash_set('表单校验失败，请刷新后重试', 'err');
    } else {
        $op = post_param('op');
        $id = (int)post_param('id');

        if ($op === 'delete') {
            db_exec('DELETE FROM `' . tbl('sites') . '` WHERE id = :id', array(':id' => $id));
            flash_set('站点已删除');
        } elseif ($op === 'add' || $op === 'edit') {
            $name = trim(post_param('name'));
            $url = trim(post_param('url'));
            $icon = trim(post_param('icon'));
            $description = trim(post_param('description'));
            $categoryId = (int)post_param('category_id');
            $sort = (int)post_param('sort');
            $isPinned = isset($_POST['is_pinned']) ? 1 : 0;
            $targetBlank = isset($_POST['target_blank']) ? 1 : 0;

            $error = '';
            if ($name === '' || strlen($name) > 100) {
                $error = '站点名称需为 1-100 个字符';
            } elseif ($url === '' || strlen($url) > 500 || filter_var($url, FILTER_VALIDATE_URL) === false
                || preg_match('#^https?://#i', $url) !== 1) {
                $error = '请填写合法的 http:// 或 https:// 网址';
            } elseif (strlen($description) > 255) {
                $error = '描述不能超过 255 个字符';
            } elseif (strlen($icon) > 500 || preg_match('/^(javascript|data|vbscript):/i', $icon) === 1) {
                $error = '图标地址不合法';
            } elseif ($categoryId > 0 && !db_value('SELECT id FROM `' . tbl('categories') . '` WHERE id = :id', array(':id' => $categoryId))) {
                $error = '所选分类不存在';
            }

            if ($error !== '') {
                flash_set($error, 'err');
            } elseif ($op === 'add') {
                db_exec('INSERT INTO `' . tbl('sites') . '`
                    (category_id, name, url, icon, description, sort, is_pinned, target_blank, created_at)
                    VALUES (:cid, :n, :u, :i, :d, :s, :p, :b, :t)',
                    array(':cid' => $categoryId, ':n' => $name, ':u' => $url, ':i' => ($icon !== '' ? $icon : null),
                          ':d' => ($description !== '' ? $description : null), ':s' => $sort,
                          ':p' => $isPinned, ':b' => $targetBlank, ':t' => date('Y-m-d H:i:s')));
                flash_set('站点已添加');
            } else {
                db_exec('UPDATE `' . tbl('sites') . '` SET category_id = :cid, name = :n, url = :u, icon = :i,
                    description = :d, sort = :s, is_pinned = :p, target_blank = :b WHERE id = :id',
                    array(':cid' => $categoryId, ':n' => $name, ':u' => $url, ':i' => ($icon !== '' ? $icon : null),
                          ':d' => ($description !== '' ? $description : null), ':s' => $sort,
                          ':p' => $isPinned, ':b' => $targetBlank, ':id' => $id));
                flash_set('站点已更新');
            }
        }
    }
    $backCat = (int)post_param('filter_cat');
    redirect_admin('sites.php' . ($backCat > 0 ? '?cat=' . $backCat : ''));
}

$categories = db_all('SELECT id, name FROM `' . tbl('categories') . '` ORDER BY sort ASC, id ASC');
$filterCat = (int)get_param('cat');

$where = '';
$params = array();
if ($filterCat > 0) {
    $where = ' WHERE s.category_id = :cat';
    $params[':cat'] = $filterCat;
}
$sites = db_all('SELECT s.*, c.name AS category_name
    FROM `' . tbl('sites') . '` s
    LEFT JOIN `' . tbl('categories') . '` c ON c.id = s.category_id'
    . $where . ' ORDER BY s.is_pinned DESC, s.sort ASC, s.id ASC', $params);

$editing = null;
$editId = (int)get_param('id');
if ($editId > 0) {
    $editing = db_one('SELECT * FROM `' . tbl('sites') . '` WHERE id = :id', array(':id' => $editId));
}
$showForm = (get_param('action') === 'add') || $editing !== null;

include __DIR__ . '/_header.php';
?>

<div class="page-head">
    <div><h1>站点管理</h1><p class="muted">共 <?php echo count($sites); ?> 个站点</p></div>
    <div class="head-actions"><a class="btn btn-primary" href="sites.php?action=add">+ 新增站点</a></div>
</div>

<!-- 分类筛选 -->
<div class="filter-bar">
    <a class="filter-chip <?php echo $filterCat === 0 ? 'active' : ''; ?>" href="sites.php">全部</a>
    <?php foreach ($categories as $cat): ?>
        <a class="filter-chip <?php echo $filterCat === (int)$cat['id'] ? 'active' : ''; ?>" href="sites.php?cat=<?php echo (int)$cat['id']; ?>"><?php echo e($cat['name']); ?></a>
    <?php endforeach; ?>
</div>

<?php if ($showForm): ?>
<section class="panel-box form-panel">
    <h2><?php echo $editing ? '编辑站点' : '新增站点'; ?></h2>
    <form method="post" action="sites.php" id="siteForm">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="op" value="<?php echo $editing ? 'edit' : 'add'; ?>">
        <input type="hidden" name="id" value="<?php echo $editing ? (int)$editing['id'] : 0; ?>">
        <input type="hidden" name="filter_cat" value="<?php echo $filterCat; ?>">

        <div class="form-grid">
            <div class="field">
                <label for="name">站点名称 <em>*</em></label>
                <input type="text" id="name" name="name" maxlength="100" required value="<?php echo e($editing ? $editing['name'] : ''); ?>">
            </div>
            <div class="field">
                <label for="category_id">所属分类</label>
                <select id="category_id" name="category_id">
                    <option value="0">未分类</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo (int)$cat['id']; ?>" <?php echo ($editing && (int)$editing['category_id'] === (int)$cat['id']) ? 'selected' : ''; ?>>
                            <?php echo e($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="field">
            <label for="url">网址 <em>*</em></label>
            <input type="url" id="url" name="url" maxlength="500" placeholder="https://example.com/" required value="<?php echo e($editing ? $editing['url'] : ''); ?>">
        </div>

        <div class="field">
            <label for="icon">图标路径</label>
            <div class="input-with-btn">
                <input type="text" id="icon" name="icon" maxlength="500" placeholder="assets/favicons/xxx.png" value="<?php echo e($editing ? $editing['icon'] : ''); ?>">
                <button type="button" class="btn btn-ghost" id="btnFetchIcon" data-csrf="<?php echo e(csrf_token()); ?>">自动获取图标</button>
            </div>
            <small class="hint" id="iconHint">留空则显示首字母占位；也可手动填写图片地址。</small>
        </div>

        <div class="field">
            <label for="description">描述</label>
            <input type="text" id="description" name="description" maxlength="255" value="<?php echo e($editing ? $editing['description'] : ''); ?>">
        </div>

        <div class="form-grid form-grid-3">
            <div class="field">
                <label for="sort">排序</label>
                <input type="number" id="sort" name="sort" value="<?php echo e($editing ? $editing['sort'] : '0'); ?>">
            </div>
            <div class="field">
                <label class="check"><input type="checkbox" name="is_pinned" value="1" <?php echo ($editing && (int)$editing['is_pinned'] === 1) ? 'checked' : ''; ?>> 置顶到“常用”</label>
            </div>
            <div class="field">
                <label class="check"><input type="checkbox" name="target_blank" value="1" <?php echo (!$editing || (int)$editing['target_blank'] === 1) ? 'checked' : ''; ?>> 新窗口打开</label>
            </div>
        </div>

        <div class="form-actions">
            <a class="btn btn-ghost" href="sites.php<?php echo $filterCat > 0 ? '?cat=' . $filterCat : ''; ?>">取消</a>
            <button type="submit" class="btn btn-primary"><?php echo $editing ? '保存修改' : '添加站点'; ?></button>
        </div>
    </form>
</section>
<?php endif; ?>

<section class="panel-box">
    <?php if (empty($sites)): ?>
        <p class="muted">该分类下暂无站点，点击“新增站点”添加。</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>站点</th><th>分类</th><th>排序/置顶</th><th>操作</th></tr></thead>
                <tbody>
                <?php foreach ($sites as $site): ?>
                    <tr>
                        <td data-label="站点">
                            <strong><?php echo e($site['name']); ?></strong>
                            <span class="cell-sub" title="<?php echo e($site['url']); ?>"><?php echo e($site['url']); ?></span>
                        </td>
                        <td data-label="分类"><?php echo e($site['category_name'] ? $site['category_name'] : '未分类'); ?></td>
                        <td data-label="排序/置顶">
                            <span class="cell-sub"><?php echo (int)$site['sort']; ?></span>
                            <?php if ((int)$site['is_pinned'] === 1): ?><span class="badge">常用</span><?php endif; ?>
                            <?php if ((int)$site['target_blank'] === 0): ?><span class="badge badge-muted">本窗口</span><?php endif; ?>
                        </td>
                        <td data-label="操作">
                            <div class="row-actions">
                                <a class="btn btn-sm btn-ghost" href="sites.php?action=edit&id=<?php echo (int)$site['id']; ?><?php echo $filterCat > 0 ? '&cat=' . $filterCat : ''; ?>">编辑</a>
                                <form method="post" action="sites.php" class="inline-form" data-confirm="确定删除站点“<?php echo e($site['name']); ?>”吗？此操作不可恢复。">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="op" value="delete">
                                    <input type="hidden" name="id" value="<?php echo (int)$site['id']; ?>">
                                    <input type="hidden" name="filter_cat" value="<?php echo $filterCat; ?>">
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
