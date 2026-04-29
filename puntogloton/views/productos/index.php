<h2>Productos</h2>
<a class="btn" href="/puntogloton/index.php?route=productos/create">Nuevo Producto</a>
<table class="tabla">
  <thead><tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Acciones</th></tr></thead>
  <tbody>
  <?php foreach($productos as $p): ?>
    <tr>
      <td><?php echo (int)$p['id']; ?></td>
      <td><?php echo htmlspecialchars($p['nombre']); ?></td>
      <td><?php echo number_format($p['precio'],2); ?></td>
      <td>
        <a href="/puntogloton/index.php?route=productos/show&id=<?php echo (int)$p['id']; ?>">Ver</a>
        <a href="/puntogloton/index.php?route=productos/edit&id=<?php echo (int)$p['id']; ?>">Editar</a>
        <form method="post" action="/puntogloton/index.php?route=productos/delete" style="display:inline">
          <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
          <button type="submit" onclick="return confirm('Eliminar?')">Eliminar</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
