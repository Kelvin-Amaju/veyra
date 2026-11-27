<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class User
{
    public static function findByEmail(string $email): ?array
    {
        $statement = Database::connection()->prepare(
            'SELECT id, public_id, name, email, phone, password_hash, plan_id, status
             FROM users
             WHERE email = :email AND deleted_at IS NULL
             LIMIT 1'
        );
        $statement->execute(['email' => strtolower(trim($email))]);
        $user = $statement->fetch();
        return $user ?: null;
    }

    public static function findById(int $id): ?array
    {
        $statement = Database::connection()->prepare(
            'SELECT id, public_id, name, email, phone, plan_id, status, avatar_path, timezone, created_at
             FROM users
             WHERE id = :id AND deleted_at IS NULL
             LIMIT 1'
        );
        $statement->execute(['id' => $id]);
        $user = $statement->fetch();
        return $user ?: null;
    }

    public static function emailExists(string $email): bool
    {
        $statement = Database::connection()->prepare('SELECT 1 FROM users WHERE email = :email LIMIT 1');
        $statement->execute(['email' => strtolower(trim($email))]);
        return (bool) $statement->fetchColumn();
    }

    public static function create(array $data): int
    {
        $publicId = bin2hex(random_bytes(11));
        $pdo = Database::connection();

        $plan = $pdo->prepare('SELECT id FROM plans WHERE id = 1 LIMIT 1');
        $plan->execute();
        if (!$plan->fetchColumn()) {
            $seedPlan = $pdo->prepare(
                'INSERT INTO plans (id, name, slug, price_kobo, daily_alert_limit, monthly_credits)
                 VALUES (1, :name, :slug, 0, 10, 20)'
            );
            $seedPlan->execute(['name' => 'Free', 'slug' => 'free']);
        }

        $statement = $pdo->prepare(
            'INSERT INTO users (public_id, name, email, phone, password_hash, plan_id)
             VALUES (:public_id, :name, :email, :phone, :password_hash, 1)'
        );
        $statement->execute([
            'public_id' => $publicId,
            'name' => trim($data['name']),
            'email' => strtolower(trim($data['email'])),
            'phone' => $data['phone'] !== '' ? trim($data['phone']) : null,
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
        ]);

        return (int) $pdo->lastInsertId();
    }

    public static function updateProfile(int $id, array $data): bool
    {
        $email = strtolower(trim((string) $data['email']));
        $pdo = Database::connection();

        $existing = $pdo->prepare(
            'SELECT id FROM users WHERE email = :email AND id <> :id AND deleted_at IS NULL LIMIT 1'
        );
        $existing->execute(['email' => $email, 'id' => $id]);
        if ($existing->fetchColumn()) {
            throw new \DomainException('That email address is already in use.');
        }

        $statement = $pdo->prepare(
            'UPDATE users
             SET name = :name, email = :email, phone = :phone
             WHERE id = :id AND deleted_at IS NULL'
        );

        return $statement->execute([
            'name' => trim((string) $data['name']),
            'email' => $email,
            'phone' => trim((string) ($data['phone'] ?? '')) ?: null,
            'id' => $id,
        ]);
    }

    public static function softDelete(int $id): bool
    {
        $statement = Database::connection()->prepare(
            'UPDATE users
             SET status = :status, deleted_at = CURRENT_TIMESTAMP
             WHERE id = :id AND deleted_at IS NULL'
        );

        return $statement->execute(['status' => 'deleted', 'id' => $id]);
    }
}
