<?php
declare(strict_types=1);
use HCP\Auth; use HCP\Database; use HCP\Http;
require dirname(__DIR__).'/vendor/autoload.php';
Http::cors();
try {
 $pdo = Database::connection();
 $path = preg_replace('#^/api#','',parse_url($_SERVER['REQUEST_URI'] ?? '/',PHP_URL_PATH) ?: '/');
 if ($path === '/game/register') {
  Http::requireMethod('POST'); $in=Http::body();
  $username=trim((string)($in['username']??'')); $email=strtolower(trim((string)($in['email']??''))); $password=(string)($in['password']??'');
  if (!preg_match('/^[a-zA-Z0-9_]{3,24}$/',$username)) Http::json(['error'=>'O usuário deve ter de 3 a 24 caracteres e usar letras, números ou _.'],422);
  if (!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>254) Http::json(['error'=>'Informe um e-mail válido.'],422);
  if (strlen($password)<10 || strlen($password)>72) Http::json(['error'=>'A senha deve ter entre 10 e 72 caracteres.'],422);
  $stmt=$pdo->prepare('INSERT INTO players(username,email,password_hash) VALUES(:u,:e,:p) RETURNING id,username,email,created_at');
  try { $stmt->execute(['u'=>$username,'e'=>$email,'p'=>password_hash($password,PASSWORD_DEFAULT)]); }
  catch (PDOException $e) { if ($e->getCode()==='23505') Http::json(['error'=>'Esse usuário ou e-mail já está cadastrado.'],409); throw $e; }
  $player=$stmt->fetch(); $token=Auth::issueToken($pdo,(int)$player['id']);
  Http::json(['message'=>'Conta criada com sucesso.','player'=>$player,'token'=>$token],201);
 }
 if ($path === '/game/login') {
  Http::requireMethod('POST'); $in=Http::body(); $identity=trim((string)($in['identity']??'')); $password=(string)($in['password']??'');
  $stmt=$pdo->prepare('SELECT id,username,email,password_hash,created_at FROM players WHERE LOWER(username)=LOWER(:username_identity) OR email=LOWER(:email_identity) LIMIT 1');
  $stmt->execute(['username_identity'=>$identity,'email_identity'=>$identity]); $player=$stmt->fetch();
  if (!$player || !password_verify($password,$player['password_hash'])) Http::json(['error'=>'Usuário/e-mail ou senha incorretos.'],401);
  unset($player['password_hash']); $token=Auth::issueToken($pdo,(int)$player['id']);
  Http::json(['message'=>'Login realizado.','player'=>$player,'token'=>$token]);
 }
 if ($path === '/game/profile') {
  Http::requireMethod('GET'); $player=Auth::currentPlayer($pdo);
  if (!$player) Http::json(['error'=>'Token ausente ou inválido.'],401);
  Http::json(['player'=>$player]);
 }
 if ($path === '/game/save') {
  $player=Auth::currentPlayer($pdo);
  if (!$player) Http::json(['error'=>'Token ausente ou inválido.'],401);
  if (($_SERVER['REQUEST_METHOD']??'')==='POST') {
   $in=Http::body();
   if (!isset($in['save_data']) || !is_array($in['save_data'])) Http::json(['error'=>'save_data deve ser um objeto JSON.'],422);
   $json=json_encode($in['save_data'],JSON_THROW_ON_ERROR);
   if (strlen($json)>65536) Http::json(['error'=>'O salvamento excede 64 KB.'],413);
   $stmt=$pdo->prepare('INSERT INTO game_saves(player_id,save_data,updated_at) VALUES(:id,CAST(:data AS JSONB),NOW()) ON CONFLICT(player_id) DO UPDATE SET save_data=EXCLUDED.save_data,updated_at=NOW()');
   $stmt->execute(['id'=>$player['id'],'data'=>$json]); Http::json(['message'=>'Progresso salvo.']);
  }
  if (($_SERVER['REQUEST_METHOD']??'')==='GET') {
   $stmt=$pdo->prepare('SELECT save_data,updated_at FROM game_saves WHERE player_id=:id'); $stmt->execute(['id'=>$player['id']]); $save=$stmt->fetch();
   Http::json(['save_data'=>$save?json_decode($save['save_data'],true):new stdClass(),'updated_at'=>$save['updated_at']??null]);
  }
  Http::json(['error'=>'Método não permitido.'],405);
 }
 Http::json(['error'=>'Rota não encontrada.'],404);
} catch (Throwable $e) { error_log((string)$e); Http::json(['error'=>'Erro interno do servidor.'],500); }
