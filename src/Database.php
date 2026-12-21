<?php
declare(strict_types=1);

namespace HCP;

use PDO;
use PDOException;
use RuntimeException;

final class Database
{
    public static function connection(): PDO
    {
        static $pdo = null;
        if ($pdo instanceof PDO) {
            return $pdo;
        }

        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $port = getenv('DB_PORT') ?: '5432';
        $name = getenv('DB_NAME') ?: 'hcp';
        $user = getenv('DB_USER') ?: 'postgres';
        $password = getenv('DB_PASSWORD') ?: '';

        // Em produção deixe "require". Para um Postgres local sem SSL use DB_SSLMODE=disable.
        $sslmode = getenv('DB_SSLMODE') ?: 'require';
        if (!in_array($sslmode, ['disable', 'allow', 'prefer', 'require', 'verify-ca', 'verify-full'], true)) {
            $sslmode = 'require';
        }

        try {
            $pdo = new PDO("pgsql:host={$host};port={$port};dbname={$name};sslmode={$sslmode}", $user, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            throw new RuntimeException('Não foi possível conectar ao banco de dados.', 0, $e);
        }
        return $pdo;
    }
}
