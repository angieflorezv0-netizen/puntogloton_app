<h2>Detalle de Producto</h2>
<p><strong>ID:</strong> <?php echo (int)$producto['id']; ?></p>
<p><strong>Nombre:</strong> <?php echo htmlspecialchars($producto['nombre']); ?></p>
<p><strong>Precio:</strong> <?php echo number_format($producto['precio'],2); ?></p>
<p><strong>Descripción:</strong> <?php echo htmlspecialchars($producto['descripcion']); ?></p>
<p><a href="/puntogloton/index.php?route=productos/index">Volver</a></p>
