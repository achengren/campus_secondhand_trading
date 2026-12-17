<div class="goods-box">
    <div class="goodimg">
        <img src="/<?= h($goods['picture'] ?? '') ?>" width="100%" height="100%" alt="">
    </div>
    <div class="gooddetail">
        <h2><?= h($goods['name']) ?></h2>
        <p class="price"><?= h($goods['price']) ?>￥</p>
        <p>卖家：<a href="/seller/<?= (int) $goods['seller_id'] ?>" class="link-dark text-decoration-none"><?= h($goods['seller_name']) ?></a></p>
        <p>发布时间：<?= h($goods['created_at']) ?></p>
        <p class="detail"><?= nl2br(h($goods['summary'] ?? '')) ?></p>

        <div class="state">
            <span>状态：<?= h($goods['status']) ?></span>
            <?php if (($goods['status'] ?? '') === 'unsold' && $is_owner): ?>
                <form method="post" action="/goods/delist/<?= $goods['id'] ?>" onsubmit="return confirm('确定下架该商品？')" style="display:inline;">
                    <input type="hidden" name="<?= \App\Core\Auth::CSRF_FIELD ?>" value="<?= \App\Core\Auth::csrfToken() ?>">
                    <button type="submit" class="btn btn-warning btn-sm">下架商品</button>
                </form>
            <?php elseif (($goods['status'] ?? '') === 'delisted' && $is_owner): ?>
                <form method="post" action="/goods/relist/<?= $goods['id'] ?>" onsubmit="return confirm('确定重新上架该商品？')" style="display:inline;">
                    <input type="hidden" name="<?= \App\Core\Auth::CSRF_FIELD ?>" value="<?= \App\Core\Auth::csrfToken() ?>">
                    <button type="submit" class="btn btn-success btn-sm">重新上架</button>
                </form>
            <?php endif; ?>
        </div>

        <?php if (!empty($goods['review_msg'])): ?>
            <div class="mt-4 p-3 bg-light rounded">
                <strong>买家评价：</strong><?= nl2br(h($goods['review_msg'])) ?>
            </div>
        <?php endif; ?>
    </div>
</div>
