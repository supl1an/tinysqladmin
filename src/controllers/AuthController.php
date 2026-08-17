<?php

class AuthController extends Controller
{
    public function login(): void
    {
        // Already logged in
        if ($this->isAuthenticated()) {
            $this->redirect('?view=databases');
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $host = $_POST['host'] ?? 'localhost';
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            try {
                // Test the credentials
                $pdo = new PDO(
                    "mysql:host={$host}",
                    $username,
                    $password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    ]
                );

                // Credentials are valid, save them in the session
                $_SESSION['db_host'] = $host;
                $_SESSION['db_user'] = $username;
                $_SESSION['db_pass'] = $password;

                $this->redirect('?view=databases');
            } catch (PDOException $e) {
                $error = 'Could not connect to the database.';
            }
        }

        $this->view('auth/login', [
            'error' => $error,
        ]);
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        $this->redirect('?view=login');
    }
}
