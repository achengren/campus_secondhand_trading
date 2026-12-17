<?php

namespace App\Model;

use App\Core\Database;

class User
{
    public static function findByStudentId(string $studentId): ?array
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE student_id = ?');
        $stmt->execute([$studentId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(string $studentId, string $password, string $phone, string $name): int
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'INSERT INTO users (student_id, password, phone, name) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$studentId, $password, $phone, $name]);
        return (int) $pdo->lastInsertId();
    }

    public static function existsByStudentId(string $studentId): bool
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('SELECT 1 FROM users WHERE student_id = ?');
        $stmt->execute([$studentId]);
        return (bool) $stmt->fetch();
    }

    public static function existsByPhone(string $phone): bool
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('SELECT 1 FROM users WHERE phone = ?');
        $stmt->execute([$phone]);
        return (bool) $stmt->fetch();
    }
}
