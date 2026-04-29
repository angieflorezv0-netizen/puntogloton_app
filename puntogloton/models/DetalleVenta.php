<?php
require_once BASE_PATH . '/config/database.php';
class DetalleVenta {
    public static function bulkInsert($venta_id, $items) {
        $pdo = Database::connection();
        $st = $pdo->prepare('INSERT INTO detalle_ventas(venta_id,producto_id,cantidad,precio_unitario, subtotal) VALUES(?,?,?,?,?)');
        foreach ($items as $it) {
            $st->execute([$venta_id, $it['producto_id'], $it['cantidad'], $it['precio_unitario'], $it['subtotal']]);
        }
    }
}*** End Patch
