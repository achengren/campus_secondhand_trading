<?php

namespace App\Model;

use App\Core\Database;

class Goods
{
    public const STATUS_UNSOLD   = 'unsold';
    public const STATUS_SOLD     = 'sold';
    public const STATUS_DELISTED = 'delisted';

    private static function baseSelect(bool $withPhone = false): string
    {
        $phone = $withPhone ? ', u.phone AS seller_phone' : '';
        return "SELECT g.*, u.name AS seller_name{$phone}
                FROM goods g JOIN users u ON g.seller_id = u.id";
    }

    public static function allUnsold(string $sort = 'newest'): array
    {
        $order = self::orderClause($sort);
        $pdo = Database::connect();
        $stmt = $pdo->query(
            self::baseSelect() . " WHERE g.status = 'unsold' ORDER BY {$order}"
        );
        return $stmt->fetchAll();
    }

    public static function allUnsoldByTag(string $tag, string $sort = 'newest'): array
    {
        $order = self::orderClause($sort);
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            self::baseSelect() . " WHERE g.status = 'unsold' AND FIND_IN_SET(?, g.type_tags) ORDER BY {$order}"
        );
        $stmt->execute([$tag]);
        return $stmt->fetchAll();
    }

    /**
     * 排序方式白名单（match 保证只有三种取值，可安全内插到 SQL）
     */
    private static function orderClause(string $sort): string
    {
        return match ($sort) {
            'price_asc'  => 'g.price ASC, g.id DESC',
            'price_desc' => 'g.price DESC, g.id DESC',
            default      => 'g.created_at DESC, g.id DESC',
        };
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(self::baseSelect(true) . ' WHERE g.id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function searchByName(string $keyword): array
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            self::baseSelect() . " WHERE g.status = 'unsold' AND g.name LIKE ? ORDER BY g.created_at DESC, g.id DESC"
        );
        $stmt->execute(['%' . $keyword . '%']);
        return $stmt->fetchAll();
    }

    public static function create(array $data): int
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'INSERT INTO goods (name, price, summary, type_tags, picture, qrcode, seller_id, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, CURDATE())'
        );
        $stmt->execute([
            $data['name'],
            $data['price'],
            $data['summary'],
            $data['type_tags'],
            $data['picture'],
            $data['qrcode'],
            $data['seller_id'],
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function updateStatus(int $id, string $status): void
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('UPDATE goods SET status = ? WHERE id = ?');
        $stmt->execute([$status, $id]);
    }

    public static function findBySeller(int $sellerId): array
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            self::baseSelect() . ' WHERE g.seller_id = ? ORDER BY g.created_at DESC, g.id DESC'
        );
        $stmt->execute([$sellerId]);
        return $stmt->fetchAll();
    }

    public static function findUnsoldBySeller(int $sellerId): array
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            self::baseSelect() . " WHERE g.seller_id = ? AND g.status = 'unsold' ORDER BY g.created_at DESC, g.id DESC"
        );
        $stmt->execute([$sellerId]);
        return $stmt->fetchAll();
    }

    public static function findFavoritesByUser(int $userId): array
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            self::baseSelect() . " JOIN favorites f ON g.id = f.goods_id WHERE f.user_id = ? AND g.status = 'unsold' ORDER BY f.created_at DESC"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function findHistoryByUser(int $userId): array
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            self::baseSelect() . " JOIN browse_history h ON g.id = h.goods_id WHERE h.user_id = ? AND g.status = 'unsold' ORDER BY h.viewed_at DESC"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function recordBrowse(int $userId, int $goodsId): void
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'INSERT INTO browse_history (user_id, goods_id, viewed_at)
             VALUES (?, ?, NOW())
             ON DUPLICATE KEY UPDATE viewed_at = NOW()'
        );
        $stmt->execute([$userId, $goodsId]);
    }

    public static function addFavorite(int $userId, int $goodsId): void
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('INSERT IGNORE INTO favorites (user_id, goods_id) VALUES (?, ?)');
        $stmt->execute([$userId, $goodsId]);
    }

    public static function removeFavorite(int $userId, int $goodsId): void
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('DELETE FROM favorites WHERE user_id = ? AND goods_id = ?');
        $stmt->execute([$userId, $goodsId]);
    }

    public static function isFavorited(int $userId, int $goodsId): bool
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('SELECT 1 FROM favorites WHERE user_id = ? AND goods_id = ?');
        $stmt->execute([$userId, $goodsId]);
        return (bool) $stmt->fetch();
    }

    public static function updateReview(int $goodsId, string $message): void
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('UPDATE goods SET review_msg = ? WHERE id = ?');
        $stmt->execute([$message, $goodsId]);
    }
}
