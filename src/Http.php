<?php
declare(strict_types=1);
namespace HCP;
final class Http {
 public static function json(array $data, int $status = 200): never {
  http_response_code($status);
  header('Content-Type: application/json; charset=utf-8');
  header('Cache-Control: no-store');
  echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
  exit;
 }
 public static function body(): array {
  $data = json_decode(file_get_contents('php://input') ?: '', true);
  if (!is_array($data)) self::json(['error' => 'Corpo JSON inválido.'], 400);
  return $data;
 }
 public static function bearerToken(): ?string {
  $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
  return preg_match('/^Bearer\\s+(.+)$/i', $header, $m) ? trim($m[1]) : null;
 }
 public static function requireMethod(string $method): void {
  if (($_SERVER['REQUEST_METHOD'] ?? '') !== $method) self::json(['error'=>'Método não permitido.'],405);
 }
}
