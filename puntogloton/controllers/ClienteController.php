<?php
require_once MODEL_PATH . '/Cliente.php';
class ClienteController {
    public function index() {
        $clientes = Cliente::all();
        view('clientes/index', compact('clientes'));
    }
    public function create() {
        view('clientes/create');
    }
    public function store() {
        $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $telefono = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';
        $direccion = isset($_POST['direccion']) ? trim($_POST['direccion']) : '';
        if ($nombre === '') {
            $error = 'Nombre requerido';
            view('clientes/create', compact('error'));
            return;
        }
        Cliente::create($nombre, $email, $telefono, $direccion);
        header('Location: /puntogloton/index.php?route=clientes/index');
        exit;
    }
}
