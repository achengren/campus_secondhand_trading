<h3 class="mb-4"><?= h($seller['name']) ?> 的在售商品</h3>

<div class="content-box">
    <?php foreach ($goods as $row): ?>
        <a href="/goods/detail/<?= $row['id'] ?>">
            <div class="box">
                <div class="box-img">
                    <img src="/<?= h($row['picture']) ?>" width="100%" height="180px" alt="<?= h($row['name']) ?>">
                </div>
                <div class="box-name">
                    <span>名称：<?= h($row['name']) ?></span>
                    <span><?= h($row['price']) ?>￥</span>
                </div>
                <div class="box-btn2">
                    <div class="shangjia">
                        <span><?= h($row['seller_name']) ?></span><br>
                        <img src="/assets/img/xingxing.png" width="25px" alt="">
                    </div>
                </div>
            </div>
        </a>
    <?php endforeach; ?>
    <?php if (empty($goods)): ?>
        <p class="text-muted p-4">该卖家暂无在售商品</p>
    <?php endif; ?>
</div>
