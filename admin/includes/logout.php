<?php
require_once("sessions.php");
require_once("cookies.php");
require_once("logger.php");

$sesion = new Sessions();
$sesion->cerrarSesion();

log_accion('LOGOUT', 'auth', '', '');

cookie_set('ultimo_modulo', 'logout');
cookie_set('ultima_visita', date('Y-m-d H:i:s'));

header("Location: ../../index.php");
exit();
