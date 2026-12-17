<?php

namespace App\Model;

use App\Core\Database;
use PDOException;

class Order
{
    public const RESULT_OK          = 'ok';
    public const RESULT_UNAVAILABLE = 'unavailable';
    public const RESULT_OWN_GOODS   = 'own_goods';
    public const RESULT_DUPLICATE   = 'duplicate';
    public const RESULT_ERROR       = 'error';

    public static function findByBuyer(int $buyerId): array
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'SELECT o.id AS order_id, o.created_at AS order_date,
                    g.*, u.name AS seller_name
             FROM orders o
             JOIN goods g ON o.goods_id = g.id
             JOIN users u ON g.seller_id = u.id
             WHERE o.buyer_id = ?
             ORDER BY o.created_at DESC'
        );
        $stmt->execute([$buyerId]);
        return $stmt->fetchAll();
    }

    public static function existsByBuyerAndGoods(int $buyerId, int $goodsId): bool
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('SELECT 1 FROM orders WHERE buyer_id = ? AND goods_id = ?');
        $stmt->execute([$buyerId, $goodsId]);
        return (bool) $stmt->fetch();
    }

    /**
     * 购买商品 — 在事务中创建订单并更新商品状态
     */
    public static function purchase(int $buyerId, int $goodsId): string
    {
        $pdo = Database::connect();

        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare('SELECT status, seller_id FROM goods WHERE id = ? FOR UPDATE');
            $stmt->execute([$goodsId]);
            $goods = $stmt->fetch();

            if (!$goods || $goods['status'] !== 'unsold') {
                $pdo->rollBack();
                return self::RESULT_UNAVAILABLE;
            }

            if ((int) $goods['seller_id'] === $buyerId) {
                $pdo->rollBack();
                return self::RESULT_OWN_GOODS;
            }

            $stmt = $pdo->prepare('INSERT INTO orders (buyer_id, goods_id) VALUES (?, ?)');
            $stmt->execute([$buyerId, $goodsId]);

            $stmt = $pdo->prepare("UPDATE goods SET status = 'sold' WHERE id = ?");
            $stmt->execute([$goodsId]);

            $pdo->commit();
            return self::RESULT_OK;
        } catch (PDOException $e) {
            $pdo->rollBack();
            if ($e->getCode() === '23000') {
                return self::RESULT_DUPLICATE;
            }
            return self::RESULT_ERROR;
        }
    }
}
