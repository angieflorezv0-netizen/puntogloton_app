<h2>Nuevo Producto</h2>
<?php if(isset($error)): ?><div class="alert"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
<form method="post" action="/puntogloton/index.php?route=productos/store" class="form-registro">
  <input type="text" name="nombre" placeholder="Nombre" required>
  <input type="number" step="0.01" name="precio" placeholder="Precio" required>
  <input type="text" name="descripcion" placeholder="Descripción">
  <button type="submit">Guardar</button>
</form>
<p><a href="/puntogloton/index.php?route=productos/index">Volver</a></p>
