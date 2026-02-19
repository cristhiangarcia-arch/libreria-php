<?php
require_once("./includes/sessions.php");
require_once("./includes/crudLibros.php");
require_once("./includes/crudCategorias.php");
require_once("./includes/cookies.php");
require_once("./includes/logger.php");
require_once("./includes/imagenes.php");

$sesion = new Sessions();
if (!$sesion->comprobarSesion()) {
    header("Location: ../index.php");
    exit();
}



cookie_set('ultimo_modulo', 'libros');
cookie_set('ultima_visita', date('Y-m-d H:i:s'));
$libroObj = new Libros();
$categoriaObj = new Categorias();
$categorias = $categoriaObj->showCategorias();

$accion = $_GET['accion'] ?? null;
$id = $_GET['id'] ?? null;
$mensaje = "";



if ($accion === "eliminar" && $id) {

    $libroBorrar = $libroObj->getLibroById($id);
    if ($libroBorrar && !empty($libroBorrar['portada'])) {
        portada_borrar($libroBorrar['portada']);
    }

    $libroObj->eliminarLibro($id);

    $tit = $libroBorrar['titulo'] ?? '';
    log_accion('DELETE', 'libros', $id, 'titulo=' . $tit);

    $mensaje = "Libro eliminado correctamente.";
}

if ($accion === "crear" || ($accion === "editar" && $id)) {

    if ($accion === "crear") {
        $libro = [
            'titulo' => '',
            'autor' => '',
            'id_categoria' => '',
            'precio' => '',
            'fecha' => '',
            'portada' => ''
        ];
    }

    if ($accion === "editar" && $id !== null) {
        $libroDB = $libroObj->getLibroById($id);
        if ($libroDB) {
            $libro = $libroDB;
        } else {
            header("Location: libros.php");
            exit();
        }
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $titulo = $_POST['titulo'];
        $autor = $_POST['autor'];
        $categoria = $_POST['categoria'];
        $precio = $_POST['precio'];
        $fecha = $_POST['fecha'];

        $portadaActual = $_POST['portada_actual'] ?? ($libro['portada'] ?? '');
        $imgError = '';
        $portada = portada_subir($_FILES['portada'] ?? null, $portadaActual, $imgError);

        if ($portada === false) {
            $mensaje = $imgError;
        } else {
            if ($accion === "crear") {
                $libroObj->insertarLibro($titulo, $autor, $categoria, $precio, $fecha, $portada);

                log_accion('CREATE', 'libros', '', 'titulo=' . $titulo);
            } else {
                $libroObj->actualizarLibro($id, $titulo, $autor, $categoria, $precio, $fecha, $portada);

                log_accion('UPDATE', 'libros', $id, 'titulo=' . $titulo);
            }

            header("Location: libros.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Gestión de Libros</title>
</head>

<body>

    <?php include("./menu.php"); ?>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <main class="col-md-10">

                <h2>Libros</h2>

                <?php if ($mensaje): ?>
                    <div class="alert alert-success"><?= $mensaje ?></div>
                <?php endif; ?>

                <a href="libros.php?accion=crear" class="btn btn-success mb-3">Añadir nuevo libro</a>

                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Autor</th>
                            <th>Categoría</th>
                            <th>Precio</th>
                            <th>Fecha</th>
                            <th>Portada</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($libroObj->getAll() as $libroItem): ?>
                            <tr>
                                <td><?= $libroItem['titulo'] ?></td>
                                <td><?= $libroItem['autor'] ?></td>
                                <td><?= $libroItem['categoria'] ?></td>
                                <td><?= $libroItem['precio'] ?> €</td>
                                <td><?= $libroItem['fecha'] ?></td>

                                <td>
                                    <?php if (!empty($libroItem['portada'])): ?>
                                        <img src="../portadas/<?= $libroItem['portada'] ?>" width="50">
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="libros.php?accion=editar&id=<?= $libroItem['id_libro'] ?>" class="btn btn-sm btn-primary">Editar</a>
                                    <a href="libros.php?accion=eliminar&id=<?= $libroItem['id_libro'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro?')">Eliminar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <?php if ($accion === "crear" || ($accion === "editar" && $id)): ?>
                    <h3><?= $accion === "crear" ? "Añadir nuevo libro" : "Editar libro" ?></h3>
                    <form method="post" enctype="multipart/form-data" class="mb-4" style="max-width: 600px;">
                        <div class="mb-2">
                            <label class="form-label">Título:</label>
                            <input type="text" name="titulo" class="form-control" value="<?= $libro['titulo'] ?>" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Autor:</label>
                            <input type="text" name="autor" class="form-control" value="<?= $libro['autor'] ?>" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Categoría:</label>
                            <select name="categoria" class="form-select">
                                <?php foreach ($categorias as $cat): ?>
                                    <option value="<?= $cat['id_categoria'] ?>" <?= $cat['id_categoria'] == $libro['id_categoria'] ? "selected" : "" ?>>
                                        <?= $cat['categoria'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Precio:</label>
                            <input type="number" step="0.01" name="precio" class="form-control" value="<?= $libro['precio'] ?>">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Fecha de alta:</label>
                            <input type="date" name="fecha" class="form-control" value="<?= $libro['fecha'] ?>">
                        </div>

                        <input type="hidden" name="portada_actual" value="<?= $libro['portada'] ?>">
                        <div class="mb-2">
                            <label class="form-label">Portada (PNG/JPG/JPEG):</label>
                            <input type="file" name="portada" class="form-control" accept="image/png,image/jpeg">
                            <?php if (!empty($libro['portada'])): ?>
                                <small>Actual: <?= $libro['portada'] ?></small><br>
                                <img src="../portadas/<?= $libro['portada'] ?>" width="80">
                            <?php endif; ?>
                        </div>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="libros.php" class="btn btn-secondary">Cancelar</a>
                    </form>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <?php include("./footer.php"); ?>