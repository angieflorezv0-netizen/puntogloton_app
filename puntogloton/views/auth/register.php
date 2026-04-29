<h2>Registro</h2>
<?php if(isset($error)): ?><div class="alert"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
<form method="post" action="/puntogloton/index.php?route=auth/register_post" class="form-registro">
  <input type="text" name="nombre" placeholder="Nombre completo" required>
  <input type="email" name="email" placeholder="Correo electrónico" required>
  <input type="password" name="password" placeholder="Contraseña" required>
  <button type="submit">Registrarme</button>
</form>
<p>¿Ya tienes cuenta? <a href="/puntogloton/index.php?route=auth/login">Inicia sesión</a></p>
