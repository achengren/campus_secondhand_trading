<h3 class="mb-4">分类：<?= h($tag) ?></h3>

<div class="d-flex justify-content-end gap-2 mb-3">
    <?php
    $sort = $sort ?? 'newest';
    $sortOptions = ['newest' => '最新', 'price_asc' => '价格从低到高', 'price_desc' => '价格从高到低'];
    foreach ($sortOptions as $key => $label): ?>
        <a href="/goods/category/<?= rawurlencode($tag) ?>?sort=<?= h($key) ?>" class="btn btn-sm <?= $sort === $key ? 'btn-dark' : 'btn-outline-secondary' ?>"><?= h($label) ?></a>
    <?php endforeach; ?>
</div>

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
        <p class="text-muted p-4">该分类下暂无商品</p>
    <?php endif; ?>
</div>
