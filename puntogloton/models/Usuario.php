<?php
require_once BASE_PATH . '/config/database.php';
class Usuario {
    public static function findByEmail($email) {
        $pdo = Database::connection();
        $st = $pdo->prepare('SELECT * FROM usuarios WHERE email = ? LIMIT 1');
        $st->execute([$email]);
        return $st->fetch();
    }
    public static function create($nombre, $email, $passwordHash) {
        $pdo = Database::connection();
        $st = $pdo->prepare('INSERT INTO usuarios(nombre, email, password) VALUES(?,?,?)');
        $st->execute([$nombre, $email, $passwordHash]);
        return $pdo->lastInsertId();
    }
}
