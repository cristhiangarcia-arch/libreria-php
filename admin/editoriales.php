<?php
require_once "./includes/sessions.php";
require_once("./includes/crudEditoriales.php");
require_once("./includes/cookies.php");
require_once("./includes/logger.php");

$sesion = new Sessions();
if (!$sesion->comprobarSesion()) {
    header("Location: ../index.php");
    exit();
}


cookie_set('ultimo_modulo', 'editoriales');
cookie_set('ultima_visita', date('Y-m-d H:i:s'));

$editorialObj = new Editoriales();
$accion = $_GET['accion'] ?? null;
$id = $_GET['id'] ?? null;
$mensaje = "";


if ($accion === "eliminar" && $id) {
    $editorialObj->eliminarEditorial($id);
    
    log_accion('DELETE', 'editoriales', $id, '');
    $mensaje = "Editorial eliminada correctamente.";
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Gestión de Editoriales</title>
</head>

<body>
    <?php include("./menu.php"); ?>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <main class="col-md-10">
                <h2>Editoriales</h2>

                <?php if ($mensaje): ?>
                    <div class="alert alert-success"><?= $mensaje ?></div>
                <?php endif; ?>

                <a href="editoriales.php?accion=crear" class="btn btn-success mb-3">Añadir nueva editorial</a>

                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Editorial</th>
                            <th>Teléfono</th>
                            <th>Dirección</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($editorialObj->showEditoriales() as $ed): ?>
                            <tr>
                                <td><?= $ed['editorial'] ?></td>
                                <td><?= $ed['telefono'] ?></td>
                                <td><?= $ed['direccion'] ?></td>
                                <td>
                                    <a href="editoriales.php?accion=editar&id=<?= $ed['id_editorial'] ?>"
                                        class="btn btn-sm btn-primary">Editar</a>
                                    <a href="editoriales.php?accion=eliminar&id=<?= $ed['id_editorial'] ?>"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('¿Estás seguro?')">Eliminar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <?php
                
                if ($accion === "crear" || ($accion === "editar" && $id)) {
                    $editorial = ['editorial' => '', 'telefono' => '', 'direccion' => ''];
                    if ($accion === "editar") {
                        $editorial = $editorialObj->getById($id);
                    }

                    if ($_SERVER["REQUEST_METHOD"] === "POST") {
                        $nombre = $_POST['editorial'];
                        $telefono = $_POST['telefono'];
                        $direccion = $_POST['direccion'];

                        if ($accion === "crear") {
                            $editorialObj->insertarEditorial($nombre, $telefono, $direccion);
                           
                            log_accion('CREATE', 'editoriales', '', 'editorial=' . $nombre);
                        } else {
                            $editorialObj->actualizarEditorial($id, $nombre, $telefono, $direccion);
                           
                            log_accion('UPDATE', 'editoriales', $id, 'editorial=' . $nombre);
                        }
                        if (!headers_sent()) {
                            header("Location: editoriales.php");
                            exit();
                        } else {
                            echo '<script type="text/javascript">';
                            echo 'window.location.href="editoriales.php";';
                            echo '</script>';
                            exit();
                        }
                    }
                    ?>
                    <h3><?= $accion === "crear" ? "Nueva editorial" : "Editar editorial" ?></h3>
                    <form method="post" class="mb-4" style="max-width: 500px;">
                        <div class="mb-2">
                            <label class="form-label">Editorial:</label>
                            <input type="text" name="editorial" class="form-control" value="<?= $editorial['editorial'] ?>" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Teléfono:</label>
                            <input type="number" name="telefono" class="form-control" value="<?= $editorial['telefono'] ?>" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Dirección:</label>
                            <input type="text" name="direccion" class="form-control" value="<?= $editorial['direccion'] ?>" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="editoriales.php" class="btn btn-secondary">Cancelar</a>
                    </form>
                <?php } ?>
            </main>
        </div>
    </div>

    <?php include("./footer.php"); ?>
