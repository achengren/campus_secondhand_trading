<h3 class="mb-4">我的发布</h3>

<div class="content-box">
    <?php foreach ($goods as $row): ?>
        <a href="/order/status/<?= $row['id'] ?>">
            <div class="box">
                <div class="box-img">
                    <img src="/<?= h($row['picture']) ?>" width="100%" height="180px" alt="<?= h($row['name']) ?>">
                </div>
                <div class="box-name">
                    <span>名称：<?= h($row['name']) ?></span>
                    <span><?= h($row['price']) ?>￥</span>
                </div>
                <div class="box-btn2">
                    <span class="badge bg-<?= $row['status'] === 'unsold' ? 'success' : ($row['status'] === 'sold' ? 'secondary' : 'warning') ?>"><?= h($row['status']) ?></span>
                </div>
            </div>
        </a>
    <?php endforeach; ?>
    <?php if (empty($goods)): ?>
        <p class="text-muted p-4">暂无发布的商品</p>
    <?php endif; ?>
</div>
