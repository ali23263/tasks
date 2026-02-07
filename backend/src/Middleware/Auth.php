<?php
namespace App\Middleware;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;

class Auth
{
    private static string $secret = '';

    private static function getSecret(): string
    {
        if (empty(self::$secret)) {
            self::$secret = getenv('JWT_SECRET') ?: 'super-secret-jwt-key-change-in-production';
        }
        return self::$secret;
    }

    public static function generateToken(array $user): string
    {
        $payload = [
            'sub' => $user['id'],
            'email' => $user['email'],
            'role' => $user['role'],
            'iat' => time(),
            'exp' => time() + 86400 * 7, // 7 days
        ];

        return JWT::encode($payload, self::getSecret(), 'HS256');
    }

    public static function getUser(): ?array
    {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if (!str_starts_with($header, 'Bearer ')) {
            return null;
        }

        $token = substr($header, 7);
        try {
            $decoded = JWT::decode($token, new Key(self::getSecret(), 'HS256'));
            return (array) $decoded;
        } catch (Exception $e) {
            return null;
        }
    }

    public static function requireAuth(): array
    {
        $user = self::getUser();
        if (!$user) {
            throw new Exception('Unauthorized', 401);
        }
        return $user;
    }

    public static function requireRole(string ...$roles): array
    {
        $user = self::requireAuth();
        if (!in_array($user['role'], $roles)) {
            throw new Exception('Forbidden', 403);
        }
        return $user;
    }
}
