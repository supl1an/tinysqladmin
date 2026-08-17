<?php

class DatabaseModel
{


    public function all()
    {

        $pdo =
            DatabaseConnection::connect();


        return $pdo
            ->query("SHOW DATABASES")
            ->fetchAll(PDO::FETCH_COLUMN);
    }

    public function tables(string $database): array
    {
        $pdo = DatabaseConnection::connect();

        $database = str_replace('`', '``', $database);

        return $pdo
            ->query("SHOW TABLES FROM `$database`")
            ->fetchAll(PDO::FETCH_COLUMN);
    }
}
