<?php

namespace App\Controller;

use App\Core\Auth;
use App\Model\Goods;
use App\Model\User;

class GoodsController extends Controller
{
    public function home(): void
    {
        Auth::requireLogin();
        $sort = $this->sortParam();
        $goods = Goods::allUnsold($sort);
        $this->render('home', ['goods' => $goods, 'sort' => $sort, 'page_title' => '首页']);
    }

    public function category(array $params): void
    {
        Auth::requireLogin();
        $tag = trim(urldecode($params['tag'] ?? ''));
        if ($tag === '') {
            $this->notFound('分类不存在');
            return;
        }
        $sort = $this->sortParam();
        $goods = Goods::allUnsoldByTag($tag, $sort);
        $this->render('category', [
            'goods' => $goods,
            'tag' => $tag,
            'sort' => $sort,
            'page_title' => '分类：' . $tag,
        ]);
    }

    public function seller(array $params): void
    {
        Auth::requireLogin();
        $id = $this->paramId($params);
        $seller = User::findById($id);
        if (!$seller) {
            $this->notFound('用户不存在');
            return;
        }
        $goods = Goods::findUnsoldBySeller($id);
        $this->render('seller', [
            'seller' => $seller,
            'goods' => $goods,
            'page_title' => $seller['name'] . '的主页',
        ]);
    }

    private function sortParam(): string
    {
        $sort = $_GET['sort'] ?? 'newest';
        return in_array($sort, ['newest', 'price_asc', 'price_desc'], true) ? $sort : 'newest';
    }

    public function detail(array $params): void
    {
        Auth::requireLogin();
        $id = $this->paramId($params);
        $goods = $this->findGoodsOr404($id);
        if (!$goods) return;

        Goods::recordBrowse(Auth::userId(), $id);

        $this->render('detail', [
            'goods' => $goods,
            'page_title' => $goods['name'],
            'is_favorited' => Goods::isFavorited(Auth::userId(), $id),
        ]);
    }

    public function search(): void
    {
        Auth::requireLogin();
        $keyword = trim($_GET['q'] ?? '');
        $results = $keyword !== '' ? Goods::searchByName($keyword) : [];

        $this->render('search', ['results' => $results, 'keyword' => $keyword, 'page_title' => '搜索']);
    }

    public function sellForm(): void
    {
        Auth::requireLogin();
        $this->render('sell', ['page_title' => '发布商品', 'show_categories' => false]);
    }

    public function sellSubmit(): void
    {
        Auth::requireLogin();
        if (!$this->requireCsrf()) return;

        $name = trim($_POST['name'] ?? '');
        $price = $_POST['price'] ?? '';
        $summary = trim($_POST['summary'] ?? '');
        $tags = is_array($_POST['tags'] ?? null) ? $_POST['tags'] : [];

        if ($name === '' || $price === '') {
            $this->render('sell', ['page_title' => '发布商品', 'show_categories' => false, 'error' => '商品名称和价格不能为空']);
            return;
        }

        if (!is_numeric($price) || (float) $price < 0) {
            $this->render('sell', ['page_title' => '发布商品', 'show_categories' => false, 'error' => '价格格式不正确']);
            return;
        }

        $picture = null;
        try {
            $picture = $this->uploadImage($_FILES['picture'] ?? null);
            $qrcode = $this->uploadImage($_FILES['qrcode'] ?? null);
        } catch (\RuntimeException $e) {
            // 避免留下孤儿文件：第二张图上传失败时删除已成功的第一张
            if ($picture !== null) {
                @unlink(UPLOAD_DIR . basename($picture));
            }
            $this->render('sell', ['page_title' => '发布商品', 'show_categories' => false, 'error' => $e->getMessage()]);
            return;
        }

        Goods::create([
            'name' => $name,
            'price' => $price,
            'summary' => $summary,
            'type_tags' => implode(',', $tags),
            'picture' => $picture,
            'qrcode' => $qrcode,
            'seller_id' => Auth::userId(),
        ]);

        $this->redirect('/my-orders');
    }

    public function delist(array $params): void
    {
        Auth::requireLogin();
        if (!$this->requireCsrf()) return;

        $id = $this->paramId($params);
        $goods = Goods::findById($id);

        if ($goods && (int) $goods['seller_id'] === Auth::userId() && $goods['status'] === Goods::STATUS_UNSOLD) {
            Goods::updateStatus($id, Goods::STATUS_DELISTED);
        }

        $this->redirect('/my-orders');
    }

    public function relist(array $params): void
    {
        Auth::requireLogin();
        if (!$this->requireCsrf()) return;

        $id = $this->paramId($params);
        $goods = Goods::findById($id);

        if ($goods && (int) $goods['seller_id'] === Auth::userId() && $goods['status'] === Goods::STATUS_DELISTED) {
            Goods::updateStatus($id, Goods::STATUS_UNSOLD);
        }

        $this->redirect('/order/status/' . $id);
    }

    public function favoriteToggle(array $params): void
    {
        Auth::requireLogin();
        if (!$this->requireCsrf()) return;

        $id = $this->paramId($params);
        $goods = Goods::findById($id);
        if (!$goods) {
            $this->notFound('商品不存在');
            return;
        }

        if (Goods::isFavorited(Auth::userId(), $id)) {
            Goods::removeFavorite(Auth::userId(), $id);
        } else {
            Goods::addFavorite(Auth::userId(), $id);
        }

        $this->redirect('/goods/detail/' . $id);
    }

    public function favorites(): void
    {
        Auth::requireLogin();
        $items = Goods::findFavoritesByUser(Auth::userId());
        $this->render('favorites', ['items' => $items, 'page_title' => '收藏']);
    }

    public function history(): void
    {
        Auth::requireLogin();
        $items = Goods::findHistoryByUser(Auth::userId());
        $this->render('history', ['items' => $items, 'page_title' => '浏览记录']);
    }

    public function myOrders(): void
    {
        Auth::requireLogin();
        $goods = Goods::findBySeller(Auth::userId());
        $this->render('my_orders', ['goods' => $goods, 'page_title' => '我的订单']);
    }
}
