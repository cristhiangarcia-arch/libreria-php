<?php
require_once "./admin/includes/sessions.php";
require_once "./admin/includes/cookies.php";
require_once "./admin/includes/logger.php";


$sesion = new Sessions();
$error = "";

cookie_set('ultimo_modulo', 'login');
cookie_set('ultima_visita', date('Y-m-d H:i:s'));
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['username'];
    $clave = $_POST['password'];

    $datos = $sesion->comprobarCredenciales($usuario, $clave);
    if ($datos) {
        $sesion->crearSesion($datos);
   
        log_accion('LOGIN_OK', 'auth', '', 'username=' . $usuario);
        
        cookie_set('ultimo_usuario', $usuario);
        header("Location: admin/index.php");
        exit();
    } else {
        log_accion('LOGIN_FAIL', 'auth', '', 'username=' . $usuario);
        $error = "Usuario o contraseña incorrectos";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acceso privado</title>
</head>
<body>

<?php include("menu.php"); ?>

<main class="col-md-9">
  <div class="d-flex justify-content-center">
    <div class="w-100" style="max-width: 420px;">

      <h2 class="text-center">Iniciar sesión</h2>

      <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <div class="alert alert-info text-center">
        Las credenciales son <b>admin</b> / <b>1234</b>
      </div>

      <div class="card shadow-sm">
        <div class="card-body">
          <form method="POST">
            <div class="mb-3">
              <label for="username" class="form-label">Usuario:</label>
              <input type="text" name="username" id="username" class="form-control" required>
            </div>

            <div class="mb-3">
              <label for="password" class="form-label">Contraseña:</label>
              <input type="password" name="password" id="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Entrar</button>
          </form>
        </div>
      </div>

    </div>
  </div>
</main>

<?php include("footer.php"); ?>
