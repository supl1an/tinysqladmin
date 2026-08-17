<?php

class DatabaseConnection
{
    public static function connect(): PDO
    {
        if (!isset($_SESSION['db_user'])) {
            throw new RuntimeException('Not authenticated.');
        }

        return new PDO(
            'mysql:host=' . $_SESSION['db_host'],
            $_SESSION['db_user'],
            $_SESSION['db_pass'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }

    public static function connectTo(string $database): PDO
    {
        if (!isset($_SESSION['db_user'])) {
            throw new RuntimeException('Not authenticated.');
        }

        return new PDO(
            'mysql:host=' . $_SESSION['db_host']
                . ';dbname=' . $database,
            $_SESSION['db_user'],
            $_SESSION['db_pass'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }
}
