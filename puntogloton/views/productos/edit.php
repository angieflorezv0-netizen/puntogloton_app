<?php if(isset($error)): ?><div class="alert"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
<h2>Editar Producto</h2>
<form method="post" action="/puntogloton/index.php?route=productos/update" class="form-registro">
  <input type="hidden" name="id" value="<?php echo (int)$producto['id']; ?>">
  <input type="text" name="nombre" placeholder="Nombre" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required>
  <input type="number" step="0.01" name="precio" placeholder="Precio" value="<?php echo htmlspecialchars($producto['precio']); ?>" required>
  <input type="text" name="descripcion" placeholder="Descripción" value="<?php echo htmlspecialchars($producto['descripcion']); ?>">
  <button type="submit">Actualizar</button>
</form>
<p><a href="/puntogloton/index.php?route=productos/index">Volver</a></p>
