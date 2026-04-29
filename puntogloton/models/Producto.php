<?php
require_once BASE_PATH . '/config/database.php';
class Producto {
    public static function all() {
        $pdo = Database::connection();
        return $pdo->query('SELECT * FROM productos ORDER BY id DESC')->fetchAll();
    }
    public static function find($id) {
        $pdo = Database::connection();
        $st = $pdo->prepare('SELECT * FROM productos WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch();
    }
    public static function create($nombre, $precio, $descripcion) {
        $pdo = Database::connection();
        $st = $pdo->prepare('INSERT INTO productos(nombre,precio,descripcion) VALUES(?,?,?)');
        $st->execute([$nombre, $precio, $descripcion]);
        return $pdo->lastInsertId();
    }
    public static function update($id, $nombre, $precio, $descripcion) {
        $pdo = Database::connection();
        $st = $pdo->prepare('UPDATE productos SET nombre=?, precio=?, descripcion=? WHERE id=?');
        return $st->execute([$nombre, $precio, $descripcion, $id]);
    }
    public static function delete($id) {
        $pdo = Database::connection();
        $st = $pdo->prepare('DELETE FROM productos WHERE id=?');
        return $st->execute([$id]);
    }
    public static function countAll() {
        $pdo = Database::connection();
        return (int)$pdo->query('SELECT COUNT(*) c FROM productos')->fetch()['c'];
    }
}*** End Patch
