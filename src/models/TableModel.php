<?php


class TableModel
{
    public function all($database)
    {
        $pdo = DatabaseConnection::connect();

        $pdo->exec("USE `$database`");

        return $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    }

    public function columns(string $database, string $table): array
    {
        $pdo = DatabaseConnection::connectTo($database);

        return $pdo->query("SHOW COLUMNS FROM `$table`")->fetchAll();
    }

    public function count(string $database, string $table): int
    {
        $pdo = DatabaseConnection::connectTo($database);

        return (int) $pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
    }

    public function rows(string $database, string $table, int $limit, int $offset): array
    {
        $pdo = DatabaseConnection::connectTo($database);

        $limit = max(1, $limit);
        $offset = max(0, $offset);

        return $pdo->query("SELECT * FROM `$table` LIMIT $limit OFFSET $offset")->fetchAll();
    }
}
