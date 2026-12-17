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

        <div class="alert alert-info mt-3">
            确认购买此商品？请扫描卖家收款码完成支付。
        </div>

        <?php if (!empty($goods['qrcode'])): ?>
            <div class="text-center my-4">
                <p class="text-muted">卖家收款码：</p>
                <img src="/<?= h($goods['qrcode']) ?>" width="250" alt="收款码">
            </div>
        <?php endif; ?>

        <form method="post" action="/order/pay/<?= $goods['id'] ?>">
            <input type="hidden" name="<?= \App\Core\Auth::CSRF_FIELD ?>" value="<?= \App\Core\Auth::csrfToken() ?>">
            <button type="submit" class="btn btn-danger btn-lg w-100">确认支付</button>
        </form>
    </div>
</div>
