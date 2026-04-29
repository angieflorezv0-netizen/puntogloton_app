<?php
require_once MODEL_PATH . '/Usuario.php';
class AuthController {
    public function login() {
        if (isset($_SESSION['user_id'])) {
            header('Location: /puntogloton/index.php?route=dashboard');
            exit;
        }
        view('auth/login');
    }
    public function register() {
        if (isset($_SESSION['user_id'])) {
            header('Location: /puntogloton/index.php?route=dashboard');
            exit;
        }
        view('auth/register');
    }
    public function login_post() {
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        if ($email === '' || $password === '') {
            $error = 'Credenciales inválidas';
            view('auth/login', compact('error'));
            return;
        }
        $u = Usuario::findByEmail($email);
        if (!$u || !password_verify($password, $u['password'])) {
            $error = 'Correo o contraseña incorrectos';
            view('auth/login', compact('error'));
            return;
        }
        $_SESSION['user_id'] = $u['id'];
        $_SESSION['user_name'] = $u['nombre'];
        header('Location: /puntogloton/index.php?route=dashboard');
        exit;
    }
    public function register_post() {
        $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        if ($nombre === '' || $email === '' || $password === '') {
            $error = 'Complete todos los campos';
            view('auth/register', compact('error'));
            return;
        }
        if (Usuario::findByEmail($email)) {
            $error = 'El correo ya existe';
            view('auth/register', compact('error'));
            return;
        }
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $id = Usuario::create($nombre, $email, $hash);
        $_SESSION['user_id'] = $id;
        $_SESSION['user_name'] = $nombre;
        header('Location: /puntogloton/index.php?route=dashboard');
        exit;
    }
}*** End Patch*** """
