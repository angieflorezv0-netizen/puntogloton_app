<h2>Nueva Venta</h2>
<?php if(isset($error)): ?><div class="alert"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
<form method="post" action="/puntogloton/index.php?route=ventas/store" id="form-venta">
  <label>Cliente</label>
  <select name="cliente_id" required>
    <option value="">Seleccione</option>
    <?php foreach($clientes as $c): ?>
      <option value="<?php echo (int)$c['id']; ?>"><?php echo htmlspecialchars($c['nombre']); ?></option>
    <?php endforeach; ?>
  </select>
  <div id="items">
    <div class="venta-row">
      <select name="producto_id[]" required>
        <option value="">Producto</option>
        <?php foreach($productos as $p): ?>
          <option value="<?php echo (int)$p['id']; ?>" data-precio="<?php echo htmlspecialchars($p['precio']); ?>">
            <?php echo htmlspecialchars($p['nombre']); ?> — $<?php echo number_format($p['precio'],2); ?>
          </option>
        <?php endforeach; ?>
      </select>
      <input type="number" name="cantidad[]" min="1" value="1" required>
      <button type="button" class="btn btn-danger" onclick="removeRow(this)">Quitar</button>
    </div>
  </div>
  <button type="button" class="btn" onclick="addRow()">Agregar producto</button>
  <button type="submit" class="btn">Guardar Venta</button>
</form>
<p><a href="/puntogloton/index.php?route=ventas/index">Volver</a></p>
<script>
function addRow() {
  const items = document.getElementById('items');
  const row = items.querySelector('.venta-row').cloneNode(true);
  row.querySelector('select').selectedIndex = 0;
  row.querySelector('input[name="cantidad[]"]').value = 1;
  items.appendChild(row);
}
function removeRow(btn) {
  const items = document.getElementById('items');
  if (items.children.length > 1) {
    btn.parentNode.remove();
  }
}
</script>
