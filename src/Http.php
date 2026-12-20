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
 public static function cors(): void {
  $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
  $allowed = array_filter(array_map('trim', explode(',', getenv('CORS_ORIGINS') ?: '')));
  if ($origin !== '' && in_array($origin, $allowed, true)) {
   header('Access-Control-Allow-Origin: '.$origin);
   header('Vary: Origin');
   header('Access-Control-Allow-Headers: Content-Type, Authorization');
   header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
  }
  if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') { http_response_code(204); exit; }
 }
 public static function requireMethod(string $method): void {
  if (($_SERVER['REQUEST_METHOD'] ?? '') !== $method) self::json(['error'=>'Método não permitido.'],405);
 }
}
