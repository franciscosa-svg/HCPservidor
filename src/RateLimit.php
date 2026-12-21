<?php
declare(strict_types=1);

namespace HCP;

use PDO;

/** Limite simples de tentativas, guardado no próprio Postgres (tabela auth_attempts). */
final class RateLimit
{
    public static function key(string $value): string
    {
        return hash('sha256', mb_strtolower(trim(mb_substr($value, 0, 254))));
    }

    public static function tooMany(PDO $pdo, string $kind, string $key, int $max, int $minutes): bool
    {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM auth_attempts WHERE kind=:k AND key_hash=:h AND created_at > NOW() - make_interval(mins => CAST(:m AS INTEGER))');
        $stmt->execute(['k' => $kind, 'h' => $key, 'm' => $minutes]);
        return (int)$stmt->fetchColumn() >= $max;
    }

    public static function hit(PDO $pdo, string $kind, string $key): void
    {
        if (random_int(1, 50) === 1) {
            $pdo->exec("DELETE FROM auth_attempts WHERE created_at < NOW() - INTERVAL '1 day'");
        }
        $stmt = $pdo->prepare('INSERT INTO auth_attempts(kind,key_hash) VALUES(:k,:h)');
        $stmt->execute(['k' => $kind, 'h' => $key]);
    }

    public static function clear(PDO $pdo, string $kind, string $key): void
    {
        $stmt = $pdo->prepare('DELETE FROM auth_attempts WHERE kind=:k AND key_hash=:h');
        $stmt->execute(['k' => $kind, 'h' => $key]);
    }
}
