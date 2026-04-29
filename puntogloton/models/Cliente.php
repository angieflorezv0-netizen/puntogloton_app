<?php
require_once BASE_PATH . '/config/database.php';
class Cliente {
    public static function all() {
        $pdo = Database::connection();
        return $pdo->query('SELECT * FROM clientes ORDER BY id DESC')->fetchAll();
    }
    public static function create($nombre, $email, $telefono, $direccion) {
        $pdo = Database::connection();
        $st = $pdo->prepare('INSERT INTO clientes(nombre,email,telefono,direccion) VALUES(?,?,?,?)');
        $st->execute([$nombre, $email, $telefono, $direccion]);
        return $pdo->lastInsertId();
    }
    public static function countAll() {
        $pdo = Database::connection();
        return (int)$pdo->query('SELECT COUNT(*) c FROM clientes')->fetch()['c'];
    }
}*** End Patch``` ***!
