<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($page_title ?? 'My买卖 - 校园二手交易平台') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<?php if (empty($hide_header)): ?>
<div class="utility-bar">
    <div class="utility-left">
        <a href="/my-orders">订单</a>
        <a href="/favorites">收藏</a>
        <a href="/history">浏览记录</a>
    </div>
    <div class="utility-right">
        <?php if (\App\Core\Auth::userId()): ?>
            <span class="hdr-user">欢迎，<?= h(\App\Core\Auth::userName()) ?></span>
            <a class="hdr-logout" href="/user/logout">退出</a>
        <?php else: ?>
            <a class="hdr-login" href="/user/login">登录</a>
            <a class="hdr-register" href="/user/register">注册</a>
        <?php endif; ?>
    </div>
</div>

<nav class="top">
    <div class="hdr-left">
        <a class="hdr-logo" href="/"><img src="/assets/img/logo_header.png" alt="My买卖"></a>
    </div>

    <div class="hdr-center">
        <form action="/goods/search" method="get" class="hdr-search">
            <input type="search" name="q" placeholder="搜索你想要的宝贝..." value="<?= h($_GET['q'] ?? '') ?>">
            <button type="submit">搜索</button>
        </form>
    </div>

    <div class="hdr-right">
        <a href="/goods/sell" class="btn-sell">我想卖</a>
    </div>
</nav>
<?php endif; ?>

<?php if (!empty($show_categories)): ?>
<div class="category-bar">
    <span class="cate-trigger has-mega">
        全部分类 <span class="arrow">▾</span>
        <div class="mega-menu">
            <div class="mega-inner">
                <div class="mega-col">
                    <h4>衣服</h4>
                    <a href="/goods/category/<?= rawurlencode('衣服') ?>">帽子</a><a href="/goods/category/<?= rawurlencode('衣服') ?>">上衣</a><a href="/goods/category/<?= rawurlencode('衣服') ?>">外套</a><a href="/goods/category/<?= rawurlencode('衣服') ?>">裤子</a><a href="/goods/category/<?= rawurlencode('衣服') ?>">裙子</a>
                </div>
                <div class="mega-col">
                    <h4>交通工具</h4>
                    <a href="/goods/category/<?= rawurlencode('交通工具') ?>">电动车</a><a href="/goods/category/<?= rawurlencode('交通工具') ?>">自行车</a><a href="/goods/category/<?= rawurlencode('交通工具') ?>">滑板</a>
                </div>
                <div class="mega-col">
                    <h4>食品</h4>
                    <a href="/goods/category/<?= rawurlencode('食品') ?>">零食</a><a href="/goods/category/<?= rawurlencode('食品') ?>">即食食品</a><a href="/goods/category/<?= rawurlencode('食品') ?>">消费券</a><a href="/goods/category/<?= rawurlencode('食品') ?>">奶制品</a><a href="/goods/category/<?= rawurlencode('食品') ?>">水果</a>
                </div>
                <div class="mega-col">
                    <h4>游戏</h4>
                    <a href="/goods/category/<?= rawurlencode('游戏') ?>">桌游</a><a href="/goods/category/<?= rawurlencode('游戏') ?>">棋牌</a><a href="/goods/category/<?= rawurlencode('游戏') ?>">剧本</a>
                </div>
                <div class="mega-col">
                    <h4>电子产品</h4>
                    <a href="/goods/category/<?= rawurlencode('电子产品') ?>">手机</a><a href="/goods/category/<?= rawurlencode('电子产品') ?>">平板</a><a href="/goods/category/<?= rawurlencode('电子产品') ?>">耳机</a><a href="/goods/category/<?= rawurlencode('电子产品') ?>">充电宝</a><a href="/goods/category/<?= rawurlencode('电子产品') ?>">电脑</a>
                </div>
                <div class="mega-col">
                    <h4>电器</h4>
                    <a href="/goods/category/<?= rawurlencode('电器') ?>">台灯</a><a href="/goods/category/<?= rawurlencode('电器') ?>">加湿器</a><a href="/goods/category/<?= rawurlencode('电器') ?>">吹风机</a><a href="/goods/category/<?= rawurlencode('电器') ?>">卷发棒</a><a href="/goods/category/<?= rawurlencode('电器') ?>">小火锅</a>
                </div>
                <div class="mega-col">
                    <h4>首饰</h4>
                    <a href="/goods/category/<?= rawurlencode('首饰') ?>">手表</a><a href="/goods/category/<?= rawurlencode('首饰') ?>">发夹</a><a href="/goods/category/<?= rawurlencode('首饰') ?>">耳钉</a><a href="/goods/category/<?= rawurlencode('首饰') ?>">项链</a>
                </div>
                <div class="mega-col">
                    <h4>日用品</h4>
                    <a href="/goods/category/<?= rawurlencode('日用品') ?>">洗面奶</a><a href="/goods/category/<?= rawurlencode('日用品') ?>">洗发水</a><a href="/goods/category/<?= rawurlencode('日用品') ?>">香水</a><a href="/goods/category/<?= rawurlencode('日用品') ?>">防晒霜</a><a href="/goods/category/<?= rawurlencode('日用品') ?>">纸巾</a>
                </div>
                <div class="mega-col">
                    <h4>书籍</h4>
                    <a href="/goods/category/<?= rawurlencode('书籍') ?>">教材</a><a href="/goods/category/<?= rawurlencode('书籍') ?>">课外</a><a href="/goods/category/<?= rawurlencode('书籍') ?>">工具书</a><a href="/goods/category/<?= rawurlencode('书籍') ?>">字典</a>
                </div>
            </div>
        </div>
    </span>
    <a href="/goods/category/<?= rawurlencode('衣服') ?>">衣服</a><a href="/goods/category/<?= rawurlencode('交通工具') ?>">交通工具</a><a href="/goods/category/<?= rawurlencode('食品') ?>">食品</a><a href="/goods/category/<?= rawurlencode('游戏') ?>">游戏</a>
    <a href="/goods/category/<?= rawurlencode('电子产品') ?>">电子产品</a><a href="/goods/category/<?= rawurlencode('电器') ?>">电器</a><a href="/goods/category/<?= rawurlencode('首饰') ?>">首饰</a><a href="/goods/category/<?= rawurlencode('日用品') ?>">日用品</a><a href="/goods/category/<?= rawurlencode('书籍') ?>">书籍</a>
</div>
<?php endif; ?>

<main class="content">
    <?php require __DIR__ . '/' . $__template . '.php'; ?>
</main>

<footer class="contact">
    <p>联系方式：12345678901 | 邮箱：112233123@126.com</p>
</footer>

<button id="fan_hui_ding_bu" title="回到顶部"><span></span></button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('fan_hui_ding_bu').addEventListener('click', function() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
});
</script>
</body>
</html>
