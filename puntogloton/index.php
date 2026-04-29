<?php
session_start();
define('BASE_PATH', __DIR__);
define('VIEW_PATH', BASE_PATH . '/views');
define('CTRL_PATH', BASE_PATH . '/controllers');
define('MODEL_PATH', BASE_PATH . '/models');
require_once BASE_PATH . '/config/database.php';
function view($path, $data = []) {
    extract($data);
    require VIEW_PATH . '/layout/header.php';
    require VIEW_PATH . '/' . $path . '.php';
    require VIEW_PATH . '/layout/footer.php';
}
function redirect($url) {
    header('Location: ' . $url);
    exit;
}
$route = isset($_GET['route']) ? trim($_GET['route'], '/') : '';
if ($route === '') {
    if (isset($_SESSION['user_id'])) {
        $route = 'dashboard';
    } else {
        $route = 'auth/login';
    }
}
$segments = explode('/', $route);
$controller = $segments[0];
$action = isset($segments[1]) ? $segments[1] : 'index';
function requireAuth() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: /puntogloton/index.php?route=auth/login');
        exit;
    }
}
switch ($controller) {
    case 'auth':
        require CTRL_PATH . '/AuthController.php';
        $c = new AuthController();
        if ($action === 'login') {
            $c->login();
        } elseif ($action === 'register') {
            $c->register();
        } elseif ($action === 'login_post') {
            $c->login_post();
        } elseif ($action === 'register_post') {
            $c->register_post();
        } else {
            http_response_code(404);
            echo '404';
        }
        break;
    case 'logout':
        require CTRL_PATH . '/LogoutController.php';
        $c = new LogoutController();
        $c->index();
        break;
    case 'productos':
        requireAuth();
        require CTRL_PATH . '/ProductoController.php';
        $c = new ProductoController();
        if ($action === 'index') {
            $c->index();
        } elseif ($action === 'create') {
            $c->create();
        } elseif ($action === 'store') {
            $c->store();
        } elseif ($action === 'edit') {
            $c->edit();
        } elseif ($action === 'update') {
            $c->update();
        } elseif ($action === 'delete') {
            $c->delete();
        } elseif ($action === 'show') {
            $c->show();
        } else {
            http_response_code(404);
            echo '404';
        }
        break;
    case 'clientes':
        requireAuth();
        require CTRL_PATH . '/ClienteController.php';
        $c = new ClienteController();
        if ($action === 'index') {
            $c->index();
        } elseif ($action === 'create') {
            $c->create();
        } elseif ($action === 'store') {
            $c->store();
        } else {
            http_response_code(404);
            echo '404';
        }
        break;
    case 'ventas':
        requireAuth();
        require CTRL_PATH . '/VentaController.php';
        $c = new VentaController();
        if ($action === 'index') {
            $c->index();
        } elseif ($action === 'create') {
            $c->create();
        } elseif ($action === 'store') {
            $c->store();
        } else {
            http_response_code(404);
            echo '404';
        }
        break;
    case 'dashboard':
        requireAuth();
        require MODEL_PATH . '/Producto.php';
        require MODEL_PATH . '/Cliente.php';
        require MODEL_PATH . '/Venta.php';
        $totalProductos = Producto::countAll();
        $totalClientes = Cliente::countAll();
        $totalVentas = Venta::sumTotal();
        view('dashboard', compact('totalProductos', 'totalClientes', 'totalVentas'));
        break;
    default:
        http_response_code(404);
        echo '404';
}
