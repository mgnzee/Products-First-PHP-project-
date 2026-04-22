<?php

namespace Vlad\First;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $instance = null;

    public static function getConnection(): PDO
    {
        if(self::$instance === null){
            $host = $_ENV['DB_HOST'] ?? '127.0.0.1';
            $db   = $_ENV['DB_NAME'] ?? '';
            $user = $_ENV['DB_USER'] ?? '';
            $pass = $_ENV['DB_PASS'] ?? '';
            $charset = 'utf8mb4';

            // dsn - data source name
            $dsn = "mysql:host=$host;dbname=$db;charset=$charset";

            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            try{
                self::$instance = new PDO($dsn, $user, $pass, $options);
            } catch (PDOException $ex){
                throw new PDOException($ex->getMessage(), (int)$ex->getCode());
            }
        }

        return self::$instance;
    }
}
