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

        <?php if (($goods['status'] ?? '') === 'unsold' && \App\Core\Auth::userId() !== (int) $goods['seller_id']): ?>
            <div class="d-flex gap-3 align-items-center mt-2">
                <a href="/order/pay/<?= $goods['id'] ?>" class="btn btn-danger">购买商品</a>
                <form method="post" action="/goods/favorite/<?= $goods['id'] ?>" style="display:inline;">
                    <input type="hidden" name="<?= \App\Core\Auth::CSRF_FIELD ?>" value="<?= \App\Core\Auth::csrfToken() ?>">
                    <button type="submit" class="btn <?= $is_favorited ? 'btn-outline-secondary' : 'btn-outline-danger' ?>">
                        <?= $is_favorited ? '取消收藏' : '收藏' ?>
                    </button>
                </form>
            </div>
        <?php elseif (($goods['status'] ?? '') !== 'unsold'): ?>
            <span class="badge bg-secondary fs-6"><?= h($goods['status']) ?></span>
        <?php endif; ?>

        <?php if (!empty($goods['qrcode'])): ?>
            <div class="mt-4">
                <p class="text-muted">卖家收款码：</p>
                <img src="/<?= h($goods['qrcode']) ?>" width="200" alt="收款码">
            </div>
        <?php endif; ?>
    </div>
</div>
