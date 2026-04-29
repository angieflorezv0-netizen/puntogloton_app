<?php
require_once MODEL_PATH . '/Venta.php';
require_once MODEL_PATH . '/DetalleVenta.php';
require_once MODEL_PATH . '/Producto.php';
require_once MODEL_PATH . '/Cliente.php';
class VentaController {
    public function index() {
        $ventas = Venta::all();
        view('ventas/index', compact('ventas'));
    }
    public function create() {
        $productos = Producto::all();
        $clientes = Cliente::all();
        view('ventas/create', compact('productos','clientes'));
    }
    public function store() {
        $cliente_id = isset($_POST['cliente_id']) ? (int)$_POST['cliente_id'] : 0;
        $productos = isset($_POST['producto_id']) ? $_POST['producto_id'] : [];
        $cantidades = isset($_POST['cantidad']) ? $_POST['cantidad'] : [];
        if ($cliente_id <= 0 || count($productos) === 0) {
            $error = 'Datos inválidos';
            $productosData = Producto::all();
            $clientes = Cliente::all();
            view('ventas/create', ['error'=>$error,'productos'=>$productosData,'clientes'=>$clientes]);
            return;
        }
        $map = [];
        foreach ($productos as $i => $pid) {
            $pid = (int)$pid;
            $qty = isset($cantidades[$i]) ? (int)$cantidades[$i] : 1;
            if ($pid > 0 && $qty > 0) {
                $map[$pid] = ($map[$pid] ?? 0) + $qty;
            }
        }
        $items = [];
        $total = 0;
        foreach ($map as $pid => $qty) {
            $p = Producto::find($pid);
            if ($p) {
                $subtotal = $qty * (float)$p['precio'];
                $items[] = ['producto_id'=>$pid,'cantidad'=>$qty,'precio_unitario'=>$p['precio'],'subtotal'=>$subtotal];
                $total += $subtotal;
            }
        }
        if ($total <= 0) {
            $error = 'Total inválido';
            $productosData = Producto::all();
            $clientes = Cliente::all();
            view('ventas/create', ['error'=>$error,'productos'=>$productosData,'clientes'=>$clientes]);
            return;
        }
        $venta_id = Venta::create($_SESSION['user_id'], $cliente_id, $total);
        DetalleVenta::bulkInsert($venta_id, $items);
        header('Location: /puntogloton/index.php?route=ventas/index');
        exit;
    }
}
