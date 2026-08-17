<?php

class DatabaseController extends Controller
{
    public function index(): void
    {

        $this->requireAuth();
        $this->view('dashboard/index', [
            'tables' => [],
            'selectedDatabase' => null,
            'selectedTable' => null,
        ]);
    }

    public function show(): void
    {

        $this->requireAuth();
        $database = $_GET['name'] ?? '';

        try {

            $model = new DatabaseModel();

            $tables = $model->tables($database);

            $this->view('dashboard/tables', [
                'tables' => $tables,
                'selectedDatabase' => $database,
                'selectedTable' => null,
            ]);
        } catch (PDOException $e) {
            $this->error($e->getMessage());
        }
    }
}
