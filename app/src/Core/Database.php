<?php

namespace App\Application\Core;

use PDO;

class Database
{
    public static function open(): PDO
    {
        try {
            $host = $_ENV['DB_HOST'];
            $port = $_ENV['DB_PORT'];
            $user = $_ENV['DB_APPLICATION_USER'];
            $pass = $_ENV['DB_APPLICATION_PASSWORD'];
            $database = "application";

            $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$database", $user, $pass);
            Database::setUserAuth($pdo);
            return $pdo;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    /**
     * Summary of setUserAuth
     * @return void
     */
    private static function setUserAuth(PDO $pdo): void
    {
        $username = $_SESSION["user"];
        $stmt = $pdo->prepare("select set_config('myvars.user_auth', ?, false)");
        $stmt->execute([$username]);
    }
}