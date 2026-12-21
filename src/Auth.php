<?php
declare(strict_types=1);

namespace HCP;

use PDO;

final class Auth
{
    private const MAX_TOKENS_PER_PLAYER = 10;

    public static function issueToken(PDO $pdo, int $playerId): string
    {
        // Limpeza: tokens expirados em ~5% das chamadas; por jogador, mantém só os mais recentes.
        if (random_int(1, 20) === 1) {
            $pdo->exec('DELETE FROM player_tokens WHERE expires_at < NOW()');
        }
        $trim = $pdo->prepare('DELETE FROM player_tokens WHERE player_id = :id AND id NOT IN (SELECT id FROM player_tokens WHERE player_id = :id2 ORDER BY id DESC LIMIT ' . (self::MAX_TOKENS_PER_PLAYER - 1) . ')');
        $trim->execute(['id' => $playerId, 'id2' => $playerId]);

        $token = bin2hex(random_bytes(32));
        $hours = max(1, (int)(getenv('TOKEN_TTL_HOURS') ?: 168));
        $stmt = $pdo->prepare("INSERT INTO player_tokens (player_id, token_hash, expires_at) VALUES (:id, :hash, NOW() + (:hours * INTERVAL '1 hour'))");
        $stmt->execute(['id' => $playerId, 'hash' => hash('sha256', $token), 'hours' => $hours]);
        return $token;
    }

    public static function currentPlayer(PDO $pdo): ?array
    {
        $token = Http::bearerToken();
        if ($token === null || strlen($token) !== 64 || !ctype_xdigit($token)) {
            return null;
        }
        $stmt = $pdo->prepare('SELECT p.id,p.username,p.email,p.created_at FROM player_tokens t JOIN players p ON p.id=t.player_id WHERE t.token_hash=:hash AND t.expires_at>NOW()');
        $stmt->execute(['hash' => hash('sha256', $token)]);
        return $stmt->fetch() ?: null;
    }

    /** Invalida o token usado na requisição (logout de verdade). */
    public static function revokeCurrentToken(PDO $pdo): void
    {
        $token = Http::bearerToken();
        if ($token === null || strlen($token) !== 64 || !ctype_xdigit($token)) {
            return;
        }
        $stmt = $pdo->prepare('DELETE FROM player_tokens WHERE token_hash=:hash');
        $stmt->execute(['hash' => hash('sha256', $token)]);
    }
}
