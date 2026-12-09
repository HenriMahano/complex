<?php

require_once("connect.php");

class Database
{
    private static $con = null;

    public static function getConnection()
    {
        if (self::$con === null) {

            self::$con = new PDO(
                DB_TYPE . ":host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PWD,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_PERSISTENT => true
                ]
            );

        }

        return self::$con;
    }
}