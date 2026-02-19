<?php
function log_accion($accion, $modulo, $id = '', $extra = '')
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $user = $_SESSION['usuario']['username'] ?? ($_SESSION['usuario']['nombre'] ?? 'anon');
    $fecha = date('Y-m-d H:i:s');

    $linea = $fecha . ' | ' . $user . ' | ' . $accion . ' | ' . $modulo . ' | ' . $id . ' | ' . $extra . PHP_EOL;

    $ruta = __DIR__ . '/../logs/acciones.log';
    if (!is_dir(dirname($ruta))) {
        mkdir(dirname($ruta), 0777, true);
    }

    $f = fopen($ruta, 'a');
    if ($f) {
        fwrite($f, $linea);
        fclose($f);
    }
}
