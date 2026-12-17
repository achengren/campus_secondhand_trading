<?php
/**
 * 种子数据导入脚本
 * 用法: php database/seed.php
 *
 * 将 database/seeds/*.json 的数据导入数据库（可重复运行，运行前清空旧数据）。
 * 必须先运行 database/schema.sql 创建表结构。
 *
 * 数据说明：
 *   users.json        用户（密码明文入库前经 password_hash 加密）
 *   goods.json        商品；已售商品可带 buyer_student_id（生成订单）与 review（买家评价）
 *   interactions.json 收藏与浏览记录（按商品名引用）
 */

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../src/Core/Autoloader.php';

\App\Core\Autoloader::register(__DIR__ . '/../src/');

$pdo = \App\Core\Database::connect();

echo "=== 导入种子数据 ===\n\n";

// 0. 清空旧数据，保证脚本可重复运行
$pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
foreach (['users', 'goods', 'orders', 'favorites', 'browse_history'] as $table) {
    $pdo->exec("TRUNCATE TABLE {$table}");
}
$pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
echo "  已清空旧数据\n\n";

// 1. 导入用户
$users = json_decode(file_get_contents(__DIR__ . '/seeds/users.json'), true);
$userMap = []; // student_id → user_id

$stmt = $pdo->prepare(
    'INSERT INTO users (student_id, password, phone, name) VALUES (?, ?, ?, ?)'
);

foreach ($users as $u) {
    $hash = \App\Core\Auth::hashPassword($u['password']);
    $stmt->execute([$u['student_id'], $hash, $u['phone'], $u['name']]);
    $userMap[$u['student_id']] = (int) $pdo->lastInsertId();
    echo "  用户: {$u['name']} ({$u['student_id']})\n";
}

echo "  → 导入 " . count($users) . " 个用户\n\n";

// 2. 导入商品（sold 商品的订单与评价一并生成）
$goods = json_decode(file_get_contents(__DIR__ . '/seeds/goods.json'), true);
$goodsMap = []; // 商品名 → goods_id

$stmt = $pdo->prepare(
    'INSERT INTO goods (name, price, summary, type_tags, status, picture, qrcode, seller_id, created_at)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
);
$orderStmt  = $pdo->prepare('INSERT INTO orders (buyer_id, goods_id) VALUES (?, ?)');
$reviewStmt = $pdo->prepare('UPDATE goods SET review_msg = ? WHERE id = ?');

$statusMap = [
    'unsold'   => 'unsold',
    'sold'     => 'sold',
    'delisted' => 'delisted',
];

$orderCount  = 0;
$reviewCount = 0;

foreach ($goods as $g) {
    $sellerId = $userMap[$g['seller_student_id']] ?? null;
    if (!$sellerId) {
        echo "  ⚠ 跳过 {$g['name']}: 卖家 {$g['seller_student_id']} 不存在\n";
        continue;
    }
    $stmt->execute([
        $g['name'],
        $g['price'],
        $g['summary'],
        $g['tags'] ?? '',
        $statusMap[$g['status']] ?? 'unsold',
        $g['picture'],
        $g['qrcode'] ?? '',
        $sellerId,
        $g['date'],
    ]);
    $goodsId = (int) $pdo->lastInsertId();
    $goodsMap[$g['name']] = $goodsId;
    echo "  商品: {$g['name']} ({$g['status']})\n";

    // 已售商品 → 生成购买订单
    if (!empty($g['buyer_student_id'])) {
        $buyerId = $userMap[$g['buyer_student_id']] ?? null;
        if ($buyerId) {
            $orderStmt->execute([$buyerId, $goodsId]);
            $orderCount++;
        }
    }

    // 买家已评价
    if (!empty($g['review'])) {
        $reviewStmt->execute([$g['review'], $goodsId]);
        $reviewCount++;
    }
}

echo "  → 导入 " . count($goods) . " 个商品，{$orderCount} 笔订单，{$reviewCount} 条评价\n\n";

// 3. 导入收藏与浏览记录
$inter = json_decode(file_get_contents(__DIR__ . '/seeds/interactions.json'), true) ?: [];

$favStmt = $pdo->prepare('INSERT IGNORE INTO favorites (user_id, goods_id) VALUES (?, ?)');
$histStmt = $pdo->prepare(
    'INSERT INTO browse_history (user_id, goods_id, viewed_at) VALUES (?, ?, NOW())
     ON DUPLICATE KEY UPDATE viewed_at = NOW()'
);
$favCount  = 0;
$histCount = 0;

foreach ($inter['favorites'] ?? [] as $row) {
    $uid = $userMap[$row['student_id']] ?? null;
    if (!$uid) continue;
    foreach ($row['goods'] ?? [] as $name) {
        $gid = $goodsMap[$name] ?? null;
        if (!$gid) continue;
        $favStmt->execute([$uid, $gid]);
        $favCount++;
    }
}

foreach ($inter['browse_history'] ?? [] as $row) {
    $uid = $userMap[$row['student_id']] ?? null;
    if (!$uid) continue;
    foreach ($row['goods'] ?? [] as $name) {
        $gid = $goodsMap[$name] ?? null;
        if (!$gid) continue;
        $histStmt->execute([$uid, $gid]);
        $histCount++;
    }
}

echo "  → 导入 {$favCount} 条收藏，{$histCount} 条浏览记录\n\n";
echo "=== 导入完成 ===\n";
