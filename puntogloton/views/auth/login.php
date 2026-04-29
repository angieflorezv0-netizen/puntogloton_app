<h2>Iniciar Sesión</h2>
<?php if(isset($error)): ?><div class="alert"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
<form method="post" action="/puntogloton/index.php?route=auth/login_post" class="form-registro">
  <input type="email" name="email" placeholder="Correo" required>
  <input type="password" name="password" placeholder="Contraseña" required>
  <button type="submit">Entrar</button>
</form>
<p>¿No tienes cuenta? <a href="/puntogloton/index.php?route=auth/register">Registrarse</a></p>
