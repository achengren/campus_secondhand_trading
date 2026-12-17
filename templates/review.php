<div class="goods-box">
    <div class="goodimg">
        <img src="/<?= h($goods['picture'] ?? '') ?>" width="100%" height="100%" alt="">
    </div>
    <div class="gooddetail">
        <h2><?= h($goods['name']) ?></h2>
        <p class="price"><?= h($goods['price']) ?>￥</p>
        <p>卖家：<a href="/seller/<?= (int) $goods['seller_id'] ?>" class="link-dark text-decoration-none"><?= h($goods['seller_name']) ?></a></p>
        <p>卖家电话：<?= h($goods['seller_phone'] ?? '') ?></p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= h($error) ?></div>
        <?php endif; ?>

        <form method="post" action="/order/review/<?= $goods['id'] ?>">
            <input type="hidden" name="<?= \App\Core\Auth::CSRF_FIELD ?>" value="<?= \App\Core\Auth::csrfToken() ?>">
            <div class="mb-3">
                <label>评分</label>
                <select name="rating" class="form-select">
                    <option value="5">5 星</option>
                    <option value="4">4 星</option>
                    <option value="3">3 星</option>
                    <option value="2">2 星</option>
                    <option value="1">1 星</option>
                </select>
            </div>
            <div class="mb-3">
                <label>评价内容</label>
                <textarea name="message" class="form-control" rows="4" maxlength="255" required></textarea>
            </div>
            <button type="submit" class="btn btn-dark">提交评价</button>
        </form>
    </div>
</div>
