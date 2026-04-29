<h2>Clientes</h2>
<a class="btn" href="/puntogloton/index.php?route=clientes/create">Nuevo Cliente</a>
<table class="tabla">
  <thead><tr><th>ID</th><th>Nombre</th><th>Email</th><th>Teléfono</th><th>Dirección</th></tr></thead>
  <tbody>
  <?php foreach($clientes as $c): ?>
    <tr>
      <td><?php echo (int)$c['id']; ?></td>
      <td><?php echo htmlspecialchars($c['nombre']); ?></td>
      <td><?php echo htmlspecialchars($c['email']); ?></td>
      <td><?php echo htmlspecialchars($c['telefono']); ?></td>
      <td><?php echo htmlspecialchars($c['direccion']); ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
