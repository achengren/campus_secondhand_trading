<h3 class="mb-4">我购买的</h3>

<div class="content-box">
    <?php foreach ($items as $row): ?>
        <div class="box">
            <a href="/order/status/<?= $row['id'] ?>">
                <div class="box-img">
                    <img src="/<?= h($row['picture']) ?>" width="100%" height="180px" alt="<?= h($row['name']) ?>">
                </div>
                <div class="box-name">
                    <span>名称：<?= h($row['name']) ?></span>
                    <span><?= h($row['price']) ?>￥</span>
                </div>
            </a>
            <div class="box-btn2">
                <span>卖家：<a href="/seller/<?= (int) $row['seller_id'] ?>" class="link-dark text-decoration-none"><?= h($row['seller_name']) ?></a></span>
                <?php if (empty($row['review_msg'])): ?>
                    <a href="/order/review/<?= $row['id'] ?>" class="btn btn-sm btn-outline-dark mt-1">去评价</a>
                <?php else: ?>
                    <span class="text-muted small">已评价</span>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
    <?php if (empty($items)): ?>
        <p class="text-muted p-4">暂无购买记录</p>
    <?php endif; ?>
</div>
