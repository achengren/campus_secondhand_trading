<?php

namespace App\Core;

class Auth
{
    public const CSRF_FIELD = '_csrf_token';

    public static function requireLogin(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /user/login');
            exit;
        }
    }

    public static function userId(): ?int
    {
        return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
    }

    public static function userName(): string
    {
        return $_SESSION['user_name'] ?? '';
    }

    public static function login(int $id, string $name, string $phone): void
    {
        // 重新生成会话 ID，防止会话固定攻击
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
        $_SESSION['user_id'] = $id;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_phone'] = $phone;
    }

    public static function logout(): void
    {
        session_destroy();
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
    }

    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    public static function csrfToken(): string
    {
        if (empty($_SESSION[self::CSRF_FIELD])) {
            $_SESSION[self::CSRF_FIELD] = bin2hex(random_bytes(32));
        }
        return $_SESSION[self::CSRF_FIELD];
    }

    public static function validateCsrf(string $token): bool
    {
        if (empty($_SESSION[self::CSRF_FIELD])) {
            return false;
        }
        return hash_equals($_SESSION[self::CSRF_FIELD], $token);
    }
}
