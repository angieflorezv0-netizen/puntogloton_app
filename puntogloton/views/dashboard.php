<h2>Panel</h2>
<div class="grid-cards">
  <div class="card"><h3>Total Ventas</h3><p>$<?php echo number_format($totalVentas,2); ?></p></div>
  <div class="card"><h3>Total Productos</h3><p><?php echo (int)$totalProductos; ?></p></div>
  <div class="card"><h3>Total Clientes</h3><p><?php echo (int)$totalClientes; ?></p></div>
</div>
<p>Bienvenido, <?php echo htmlspecialchars($_SESSION['user_name']); ?>.</p>
