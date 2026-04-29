<?php
require_once MODEL_PATH . '/Producto.php';
class ProductoController {
    public function index() {
        $productos = Producto::all();
        view('productos/index', compact('productos'));
    }
    public function create() {
        view('productos/create');
    }
    public function store() {
        $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
        $precio = isset($_POST['precio']) ? trim($_POST['precio']) : '';
        $descripcion = isset($_POST['descripcion']) ? trim($_POST['descripcion']) : '';
        if ($nombre === '' || !is_numeric($precio)) {
            $error = 'Datos inválidos';
            view('productos/create', compact('error'));
            return;
        }
        Producto::create($nombre, $precio, $descripcion);
        header('Location: /puntogloton/index.php?route=productos/index');
        exit;
    }
    public function edit() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $producto = Producto::find($id);
        if (!$producto) {
            header('Location: /puntogloton/index.php?route=productos/index');
            exit;
        }
        view('productos/edit', compact('producto'));
    }
    public function update() {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
        $precio = isset($_POST['precio']) ? trim($_POST['precio']) : '';
        $descripcion = isset($_POST['descripcion']) ? trim($_POST['descripcion']) : '';
        if ($id <= 0 || $nombre === '' || !is_numeric($precio)) {
            $error = 'Datos inválidos';
            $producto = ['id'=>$id,'nombre'=>$nombre,'precio'=>$precio,'descripcion'=>$descripcion];
            view('productos/edit', compact('error','producto'));
            return;
        }
        Producto::update($id, $nombre, $precio, $descripcion);
        header('Location: /puntogloton/index.php?route=productos/index');
        exit;
    }
    public function delete() {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        if ($id > 0) {
            Producto::delete($id);
        }
        header('Location: /puntogloton/index.php?route=productos/index');
        exit;
    }
    public function show() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $producto = Producto::find($id);
        if (!$producto) {
            header('Location: /puntogloton/index.php?route=productos/index');
            exit;
        }
        view('productos/show', compact('producto'));
    }
}
