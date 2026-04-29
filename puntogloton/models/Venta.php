<?php
require_once BASE_PATH . '/config/database.php';
class Venta {
    public static function all() {
        $pdo = Database::connection();
        $sql = 'SELECT v.*, c.nombre cliente FROM ventas v JOIN clientes c ON c.id = v.cliente_id ORDER BY v.id DESC';
        return $pdo->query($sql)->fetchAll();
    }
    public static function create($usuario_id, $cliente_id, $total) {
        $pdo = Database::connection();
        $st = $pdo->prepare('INSERT INTO ventas(usuario_id,cliente_id,total) VALUES(?,?,?)');
        $st->execute([$usuario_id, $cliente_id, $total]);
        return $pdo->lastInsertId();
    }
    public static function sumTotal() {
        $pdo = Database::connection();
        $r = $pdo->query('SELECT IFNULL(SUM(total),0) t FROM ventas')->fetch();
        return (float)$r['t'];
    }
}*** End Patch  */
