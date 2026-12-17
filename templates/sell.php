<h3 class="mb-4">发布商品</h3>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= h($error) ?></div>
<?php endif; ?>

<form method="post" action="/goods/sell" enctype="multipart/form-data" class="sell-form">
    <input type="hidden" name="<?= \App\Core\Auth::CSRF_FIELD ?>" value="<?= \App\Core\Auth::csrfToken() ?>">

    <div class="mb-3">
        <label>商品名称</label>
        <input type="text" name="name" class="form-control" required maxlength="100" value="<?= h($_POST['name'] ?? '') ?>">
    </div>

    <div class="mb-3">
        <label>价格（元）</label>
        <input type="number" name="price" class="form-control" step="0.01" min="0" required value="<?= h($_POST['price'] ?? '') ?>">
    </div>

    <div class="mb-3">
        <label>商品描述</label>
        <textarea name="summary" class="form-control" rows="4" maxlength="500"><?= h($_POST['summary'] ?? '') ?></textarea>
    </div>

    <div class="mb-3">
        <label>商品图片</label>
        <input type="file" name="picture" class="form-control" required accept="image/*">
    </div>

    <div class="mb-3">
        <label>收款二维码</label>
        <input type="file" name="qrcode" class="form-control" required accept="image/*">
    </div>

    <div class="mb-3">
        <label>分类标签</label>
        <div class="tag-checkboxes">
            <?php
            $labels = ['衣服', '交通工具', '食品', '游戏', '电子产品', '电器', '首饰', '日用品', '书籍'];
            foreach ($labels as $label): ?>
            <label class="tag-label">
                <input type="checkbox" name="tags[]" value="<?= h($label) ?>"> <?= h($label) ?>
            </label>
            <?php endforeach; ?>
        </div>
    </div>

    <button type="submit" class="btn btn-danger btn-lg w-100">发布商品</button>
</form>
