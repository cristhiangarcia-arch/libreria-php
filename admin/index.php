<?php
require_once("./includes/sessions.php");
require_once("./includes/cookies.php");
require_once("./includes/logger.php");
$sesion = new Sessions();

if (!$sesion->comprobarSesion()) {
    header("Location: ../index.php");
    exit();
}


cookie_set('ultimo_modulo', 'admin_index');
cookie_set('ultima_visita', date('Y-m-d H:i:s'));

$usuario = $_SESSION['usuario'];

log_accion('VIEW', 'admin', '', 'panel');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de administración</title>
</head>
<body>

<?php include("./menu.php"); ?>


<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <h2 class="mb-4">Bienvenido al panel de administración</h2>
            <p>Hola, <strong><?= $usuario['nombre'] . " " . $usuario['apellidos'] ?></strong>. Has accedido correctamente al área privada.</p>
        </div>
    </div>
</div>

<?php include("./footer.php"); ?>
