<?php

session_start();

require_once './core/DatabaseConnection.php';
require_once './core/Controller.php';

require_once './models/DatabaseModel.php';
require_once './models/TableModel.php';

require_once './controllers/AuthController.php';
require_once './controllers/DatabaseController.php';
require_once './controllers/TableController.php';
require_once './controllers/SqlController.php';

$view = $_GET['view'] ?? 'login';

switch ($view) {
    case 'login':
        (new AuthController())->login();
        break;

    case 'logout':
        (new AuthController())->logout();
        break;

    case 'databases':
        (new DatabaseController())->index();
        break;

    case 'database':
        (new DatabaseController())->show();
        break;

    case 'table':
        (new TableController())->show();
        break;

    case 'sql':
        (new SqlController())->index();
        break;

    case 'sql-execute':
        (new SqlController())->execute();
        break;

    default:
        (new AuthController())->login();
        break;
}
