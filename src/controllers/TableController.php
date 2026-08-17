<?php

class TableController extends Controller
{
    public function show(): void
    {
        $pageNumber = max(1, (int) ($_GET['page_number'] ?? 1));

        $perPage = 50;

        $database = $_GET['database'] ?? '';
        $table = $_GET['table'] ?? '';

        try {

            $model = new TableModel();

            $tables = $model->all($database);
            $totalRows = $model->count($database, $table);
            $totalPages = max(1, (int) ceil($totalRows / $perPage));
            $pageNumber = min($pageNumber, $totalPages);
            $offset = ($pageNumber - 1) * $perPage;

            $rows = $model->rows($database, $table, $perPage, $offset);

            $columns = $model->columns($database, $table);

            $this->view('dashboard/table', [
                'tables' => $tables,
                'selectedDatabase' => $database,
                'selectedTable' => $table,
                'columns' => $columns,
                'rows' => $rows,

                'pageNumber' => $pageNumber,
                'perPage' => $perPage,
                'totalRows' => $totalRows,
                'totalPages' => $totalPages,
            ]);
        } catch (PDOException $e) {
            $this->error($e->getMessage());
        }
    }
}
