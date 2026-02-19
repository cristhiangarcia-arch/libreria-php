<?php
require_once "./includes/sessions.php";
require_once("./includes/crudCategorias.php");
require_once("./includes/cookies.php");
require_once("./includes/logger.php");

$sesion = new Sessions();
if (!$sesion->comprobarSesion()) {
    header("Location: ../index.php");
    exit();
}

cookie_set('ultimo_modulo', 'categorias');
cookie_set('ultima_visita', date('Y-m-d H:i:s'));

$categoriaObj = new Categorias();
$accion = $_GET['accion'] ?? null;
$id = $_GET['id'] ?? null;
$mensaje = "";


if ($accion === "eliminar" && $id) {
    $categoriaObj->eliminarCategoria($id);
    
    log_accion('DELETE', 'categorias', $id, '');
    $mensaje = "Categoría eliminada correctamente.";
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Gestión de Categorías</title>
</head>

<body>
    <?php include("./menu.php"); ?>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <main class="col-md-10">
                <h2>Categorías</h2>

                <?php if ($mensaje): ?>
                    <div class="alert alert-success"><?= $mensaje ?></div>
                <?php endif; ?>

                <a href="categorias.php?accion=crear" class="btn btn-success mb-3">Añadir nueva categoría</a>

                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nombre de la categoría</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categoriaObj->showCategorias() as $cat): ?>
                            <tr>
                                <td><?= $cat['categoria'] ?></td>
                                <td>
                                    <a href="categorias.php?accion=editar&id=<?= $cat['id_categoria'] ?>"
                                        class="btn btn-sm btn-primary">Editar</a>
                                    <a href="categorias.php?accion=eliminar&id=<?= $cat['id_categoria'] ?>"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('¿Estás seguro?')">Eliminar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <?php
                
                if ($accion === "crear" || ($accion === "editar" && $id)) {
                    $categoria = ['categoria' => ''];
                    if ($accion === "editar") {
                        $categoria = $categoriaObj->getById($id);
                    }

                    if ($_SERVER["REQUEST_METHOD"] === "POST") {
                        $nombre = $_POST['categoria'];
                        if ($accion === "crear") {
                            $categoriaObj->insertarCategoria($nombre);
                            
                            log_accion('CREATE', 'categorias', '', 'categoria=' . $nombre);
                        } else {
                            $categoriaObj->actualizarCategoria($id, $nombre);
                            
                            log_accion('UPDATE', 'categorias', $id, 'categoria=' . $nombre);
                        }
                        if(!headers_sent()){
                            header("Location: categorias.php");
                            exit();
                        }else{
                            echo '<script type="text/javascript">';
                            echo 'window.location.href="categorias.php";';
                            echo '</script>';
                            exit();
                        }
                    }
                    ?>
                    <h3><?= $accion === "crear" ? "Nueva categoría" : "Editar categoría" ?></h3>
                    <form method="post" class="mb-4" style="max-width: 400px;">
                        <div class="mb-2">
                            <label class="form-label">Nombre de la categoría:</label>
                            <input type="text" name="categoria" class="form-control" value="<?= $categoria['categoria'] ?>"
                                required>
                        </div>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="categorias.php" class="btn btn-secondary">Cancelar</a>
                    </form>
                <?php } ?>
            </main>
        </div>
    </div>

    <?php include("./footer.php"); ?>