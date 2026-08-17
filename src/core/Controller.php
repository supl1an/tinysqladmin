<?php

class Controller
{
    protected function view($view, $data = [])
    {

        if ($this->isAuthenticated()) {
            $model = new DatabaseModel();
            $data['databases'] = $model->all();
        }

        extract($data);

        $content = './views/' . $view . '.php';
        require './views/layouts/layout.php';
    }

    protected function isAuthenticated(): bool
    {
        return isset(
            $_SESSION['db_host'],
            $_SESSION['db_user'],
            $_SESSION['db_pass']
        );
    }

    protected function requireAuth(): void
    {
        if (!$this->isAuthenticated()) {
            $this->redirect('?view=login');
        }
    }

    protected function redirect(string $url): never
    {
        header('Location: ' . $url);
        exit;
    }

    protected function error(string $message): void
    {
        $this->view('error/index', [
            'tables' => [],
            'selectedDatabase' => null,
            'selectedTable' => null,
            'error' => $message,
        ]);
    }
}
