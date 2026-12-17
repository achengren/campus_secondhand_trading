<?php

namespace App\Controller;

use App\Core\Auth;
use App\Model\Goods;
use App\Model\Order;

class OrderController extends Controller
{
    public function payForm(array $params): void
    {
        Auth::requireLogin();
        $goods = $this->findGoodsOr404($this->paramId($params));
        if (!$goods) return;

        if ($goods['status'] !== Goods::STATUS_UNSOLD) {
            $this->render('error', ['message' => '商品不可购买', 'page_title' => '错误']);
            return;
        }

        if ((int) $goods['seller_id'] === Auth::userId()) {
            $this->render('error', ['message' => '不能购买自己的商品', 'page_title' => '错误']);
            return;
        }

        $this->render('pay', ['goods' => $goods, 'page_title' => '确认支付', 'show_categories' => false]);
    }

    public function paySubmit(array $params): void
    {
        Auth::requireLogin();
        if (!$this->requireCsrf()) return;

        $id = $this->paramId($params);

        // 已购买过的买家优先提示，避免与"商品已售出"混淆
        if (Order::existsByBuyerAndGoods(Auth::userId(), $id)) {
            $this->render('error', ['message' => '您已购买过此商品', 'page_title' => '错误']);
            return;
        }

        $result = Order::purchase(Auth::userId(), $id);

        match ($result) {
            Order::RESULT_OK          => $this->redirect('/my-purchases'),
            Order::RESULT_UNAVAILABLE => $this->render('error', ['message' => '商品已下架或已售出', 'page_title' => '错误']),
            Order::RESULT_OWN_GOODS   => $this->render('error', ['message' => '不能购买自己的商品', 'page_title' => '错误']),
            Order::RESULT_DUPLICATE   => $this->render('error', ['message' => '您已购买过此商品', 'page_title' => '错误']),
            default                   => $this->render('error', ['message' => '购买失败，请重试', 'page_title' => '错误']),
        };
    }

    public function myPurchases(): void
    {
        Auth::requireLogin();
        $items = Order::findByBuyer(Auth::userId());
        $this->render('my_purchases', ['items' => $items, 'page_title' => '我购买的']);
    }

    public function status(array $params): void
    {
        Auth::requireLogin();
        $goods = $this->findGoodsOr404($this->paramId($params));
        if (!$goods) return;

        $isOwner = (int) $goods['seller_id'] === Auth::userId();

        $this->render('order_status', [
            'goods' => $goods,
            'is_owner' => $isOwner,
            'page_title' => '订单状态',
        ]);
    }

    public function reviewForm(array $params): void
    {
        Auth::requireLogin();
        $id = $this->paramId($params);
        $goods = $this->findGoodsOr404($id);
        if (!$goods) return;

        if (!Order::existsByBuyerAndGoods(Auth::userId(), $id)) {
            $this->render('error', ['message' => '您未购买此商品，无法评价', 'page_title' => '错误']);
            return;
        }

        if (!empty($goods['review_msg'])) {
            $this->render('error', ['message' => '您已评价过此商品', 'page_title' => '错误']);
            return;
        }

        $this->render('review', ['goods' => $goods, 'page_title' => '评价商品', 'show_categories' => false]);
    }

    public function reviewSubmit(array $params): void
    {
        Auth::requireLogin();
        if (!$this->requireCsrf()) return;

        $id = $this->paramId($params);

        if (!Order::existsByBuyerAndGoods(Auth::userId(), $id)) {
            $this->render('error', ['message' => '您未购买此商品，无法评价', 'page_title' => '错误']);
            return;
        }

        $goods = Goods::findById($id);
        if ($goods && !empty($goods['review_msg'])) {
            $this->render('error', ['message' => '您已评价过此商品', 'page_title' => '错误']);
            return;
        }

        $rating = (int) ($_POST['rating'] ?? 5);
        if ($rating < 1 || $rating > 5) {
            $rating = 5;
        }
        $message = trim($_POST['message'] ?? '');

        if ($message === '') {
            $this->render('review', [
                'goods' => Goods::findById($id),
                'page_title' => '评价商品',
                'show_categories' => false,
                'error' => '评价内容不能为空',
            ]);
            return;
        }

        $fullMessage = '【评分：' . $rating . '星】' . $message;
        Goods::updateReview($id, $fullMessage);

        $this->redirect('/my-purchases');
    }
}
