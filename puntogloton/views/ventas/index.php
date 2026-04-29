<h2>Ventas</h2>
<a class="btn" href="/puntogloton/index.php?route=ventas/create">Crear Venta</a>
<table class="tabla">
  <thead><tr><th>ID</th><th>Cliente</th><th>Total</th><th>Fecha</th></tr></thead>
  <tbody>
  <?php foreach($ventas as $v): ?>
    <tr>
      <td><?php echo (int)$v['id']; ?></td>
      <td><?php echo htmlspecialchars($v['cliente']); ?></td>
      <td><?php echo number_format($v['total'],2); ?></td>
      <td><?php echo htmlspecialchars($v['creado_en']); ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
