<?php
class Database
{
    public static function getConnection(): PDO
    {
        static $pdo = null;
        if ($pdo instanceof PDO) {
            return $pdo;
        }

        $host = getenv('MYSQL_HOST') ?: 'database';
        $port = getenv('MYSQL_PORT') ?: 3306;
        $user = getenv('MYSQL_USER') ?: 'docker';
        $pass = getenv('MYSQL_PASSWORD') ?: 'docker';
        $dbname = getenv('MYSQL_DATABASE') ?: 'galactic_bulletin';

        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8";
        try {
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            return $pdo;
        } catch (PDOException $e) {
            throw $e;
        }
    }
}
