<?php
function portada_dir()
{
    return __DIR__ . '/../../portadas';
}

function portada_subir($file, $portadaActual, &$error)
{
    $error = '';

    if (!isset($file) || !is_array($file)) {
        return $portadaActual;
    }

    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return $portadaActual;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Error al subir el archivo.';
        return false;
    }

    $info = getimagesize($file['tmp_name']);
    if ($info === false) {
        $error = 'El archivo no es una imagen válida.';
        return false;
    }

    $mime = $info['mime'];
    $ext = '';

    if ($mime === 'image/png') {
        $ext = 'png';
    } elseif ($mime === 'image/jpeg') {
        $origExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $ext = ($origExt === 'jpeg') ? 'jpeg' : 'jpg';
    } else {
        $error = 'Portada inválida (solo PNG/JPG/JPEG).';
        return false;
    }

    $dir = portada_dir();
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $nombreNuevo = 'portada_' . date('Ymd_His') . '_' . mt_rand(1000, 9999) . '.' . $ext;
    $destino = $dir . '/' . $nombreNuevo;

    if (!move_uploaded_file($file['tmp_name'], $destino)) {
        $error = 'No se pudo guardar la portada.';
        return false;
    }

    if (!empty($portadaActual)) {
        $vieja = $dir . '/' . $portadaActual;
        if (file_exists($vieja)) {
            unlink($vieja);
        }
    }

    return $nombreNuevo;
}

function portada_borrar($nombre)
{
    if (empty($nombre)) {
        return;
    }

    $path = portada_dir() . '/' . $nombre;
    if (file_exists($path)) {
        unlink($path);
    }
}
