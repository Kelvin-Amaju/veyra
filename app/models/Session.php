<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Session
{
    public static function create(int $userId): string
    {
        $id = bin2hex(random_bytes(32));
        $statement = Database::connection()->prepare(
            'INSERT INTO sessions (id, user_id, ip_address, user_agent, expires_at)
             VALUES (:id, :user_id, :ip_address, :user_agent, DATE_ADD(NOW(), INTERVAL 30 DAY))'
        );

        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        $statement->execute([
            'id' => $id,
            'user_id' => $userId,
            'ip_address' => $ip ? inet_pton($ip) : null,
            'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
        ]);

        return $id;
    }

    public static function destroy(string $id): void
    {
        $statement = Database::connection()->prepare('DELETE FROM sessions WHERE id = :id');
        $statement->execute(['id' => $id]);
    }
}
