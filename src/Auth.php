<?php
declare(strict_types=1);
namespace HCP;
use PDO;
final class Auth {
 public static function issueToken(PDO $pdo, int $playerId): string {
  $token = bin2hex(random_bytes(32));
  $hours = max(1, (int)(getenv('TOKEN_TTL_HOURS') ?: 168));
  $stmt = $pdo->prepare("INSERT INTO player_tokens (player_id, token_hash, expires_at) VALUES (:id, :hash, NOW() + (:hours * INTERVAL '1 hour'))");
  $stmt->execute(['id'=>$playerId,'hash'=>hash('sha256',$token),'hours'=>$hours]);
  return $token;
 }
 public static function currentPlayer(PDO $pdo): ?array {
  $token = Http::bearerToken();
  if ($token === null || strlen($token) !== 64) return null;
  $stmt = $pdo->prepare('SELECT p.id,p.username,p.email,p.created_at FROM player_tokens t JOIN players p ON p.id=t.player_id WHERE t.token_hash=:hash AND t.expires_at>NOW()');
  $stmt->execute(['hash'=>hash('sha256',$token)]);
  return $stmt->fetch() ?: null;
 }
}
