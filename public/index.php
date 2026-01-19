<?php

// Load Composer autoload
require __DIR__ . '/../vendor/autoload.php';

// Load database connection
require __DIR__ . '/../db.php';

// Load controller
require __DIR__ . '/../app/controllers/StudentController.php';

use Jenssegers\Blade\Blade;

// Setup Blade
$views = __DIR__ . '/../app/views';
$cache = __DIR__ . '/../cache/views';

$blade = new Blade($views, $cache);

// Create controller instance
$controller = new StudentController($conn, $blade);

// Simple routing
$page = $_GET['page'] ?? 'index';
$id   = $_GET['id'] ?? null;

switch ($page) {

    case 'create':
        $controller->create();
        break;

    case 'store':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->store();
        }
        break;

    case 'edit':
        if ($id) {
            $controller->edit($id);
        }
        break;

    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
            $controller->update($id);
        }
        break;

    case 'delete':
        if ($id) {
            $controller->delete($id);
        }
        break;

    default:
        $controller->index();
        break;
}
