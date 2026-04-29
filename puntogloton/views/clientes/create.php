<h2>Nuevo Cliente</h2>
<?php if(isset($error)): ?><div class="alert"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
<form method="post" action="/puntogloton/index.php?route=clientes/store" class="form-registro">
  <input type="text" name="nombre" placeholder="Nombre" required>
  <input type="email" name="email" placeholder="Correo">
  <input type="text" name="telefono" placeholder="Teléfono">
  <input type="text" name="direccion" placeholder="Dirección">
  <button type="submit">Guardar</button>
</form>
<p><a href="/puntogloton/index.php?route=clientes/index">Volver</a></p>
