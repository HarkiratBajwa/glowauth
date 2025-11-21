<?php

declare(strict_types=1);

namespace GlowAuth\Core;

use GlowAuth\Core\Database;
use GlowAuth\Core\Session;
use PDO;

class Auth
{
    private static ?Auth $instance = null;
    private ?array $user = null;

    public static function init(): void
    {
        if (self::$instance === null) {
            self::$instance = new self();
            self::$instance->loadUserFromSession();
        }
    }

    public static function user(): ?array
    {
        return self::$instance?->user;
    }

    public static function check(): bool
    {
        return self::$instance?->user !== null;
    }

    public static function id(): ?int
    {
        return self::$instance?->user['id'] ?? null;
    }

    private function loadUserFromSession(): void
    {
        $userId = Session::get('user_id');
        if (! $userId) {
            return;
        }

        $stmt = Database::pdo()->prepare('SELECT id, name, email FROM users WHERE id = :id');
        $stmt->execute(['id' => $userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $this->user = $user;
        } else {
            Session::forget('user_id');
        }
    }

    public static function attemptLogin(string $email, string $password): bool
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (! $user) {
            return false;
        }

        if (! password_verify($password, $user['password_hash'])) {
            return false;
        }

        Session::put('user_id', (int)$user['id']);
        self::$instance->user = [
            'id'    => $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
        ];

        return true;
    }

    public static function register(string $name, string $email, string $password): bool
    {
        // Check if email exists
        $stmt = Database::pdo()->prepare('SELECT id FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);

        if ($stmt->fetch()) {
            return false;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = Database::pdo()->prepare(
            'INSERT INTO users (name, email, password_hash, created_at) VALUES (:name, :email, :hash, NOW())'
        );

        return $stmt->execute([
            'name'  => $name,
            'email' => $email,
            'hash'  => $hash,
        ]);
    }

    public static function logout(): void
    {
        Session::forget('user_id');
        if (self::$instance) {
            self::$instance->user = null;
        }
    }
}
