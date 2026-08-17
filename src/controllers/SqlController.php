<?php

class SqlController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();

        $database = $_GET['database'] ?? '';

        $this->view('dashboard/sql', [
            'selectedDatabase' => null,
            'selectedTable' => null,
            'database' => $database,
            'query' => '',
            'columns' => [],
            'rows' => [],
            'affectedRows' => null,
            'error' => null,
        ]);
    }

    public function execute(): void
    {
        $this->requireAuth();

        $database = $_POST['database'] ?? '';
        $query = trim($_POST['query'] ?? '');

        if ($query === '') {
            $this->view('dashboard/sql', [
                'selectedDatabase' => null,
                'selectedTable' => null,
                'database' => $database,
                'query' => $query,
                'columns' => [],
                'rows' => [],
                'affectedRows' => null,
                'error' => 'Please enter a SQL query.',
            ]);

            return;
        }

        try {
            $pdo = DatabaseConnection::connectTo($database);

            $statement = $pdo->query($query);

            // SELECT / SHOW / DESCRIBE
            if ($statement->columnCount() > 0) {
                $columns = [];

                for ($i = 0; $i < $statement->columnCount(); $i++) {
                    $columns[] = $statement->getColumnMeta($i)['name'];
                }

                $rows = $statement->fetchAll(PDO::FETCH_ASSOC);

                $this->view('dashboard/sql', [
                    'selectedDatabase' => null,
                    'selectedTable' => null,
                    'database' => $database,
                    'query' => $query,
                    'columns' => $columns,
                    'rows' => $rows,
                    'affectedRows' => null,
                    'error' => null,
                ]);

                return;
            }

            // INSERT / UPDATE / DELETE
            $this->view('dashboard/sql', [
                'selectedDatabase' => null,
                'selectedTable' => null,
                'database' => $database,
                'query' => $query,
                'columns' => [],
                'rows' => [],
                'affectedRows' => $statement->rowCount(),
                'error' => null,
            ]);
        } catch (PDOException $e) {
            error_log($e->getMessage());

            $this->view('dashboard/sql', [
                'selectedDatabase' => null,
                'selectedTable' => null,
                'database' => $database,
                'query' => $query,
                'columns' => [],
                'rows' => [],
                'affectedRows' => null,
                'error' => 'SQL error: ' . $e->getMessage(),
            ]);
        }
    }
}
