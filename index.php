<?php
require_once "./admin/includes/crudLibros.php";
require_once "./admin/includes/crudCategorias.php";

$libroObj = new Libros();
$categoriaObj = new Categorias();

$catId = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;

$categoriaActual = null;
if ($catId > 0) {
    $categoriaActual = $categoriaObj->getById($catId);
    $libros = $libroObj->getByCategoria($catId);
} else {
    $libros = $libroObj->getAll();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Librería</title>
</head>
<body>

<?php include("menu.php"); ?>

<main class="col-md-9">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">
      <?php if ($categoriaActual): ?>
        <?= htmlspecialchars($categoriaActual['categoria']) ?>
      <?php else: ?>
        Todos los libros
      <?php endif; ?>
    </h2>

    <?php if ($catId > 0): ?>
      <a class="btn btn-outline-secondary btn-sm" href="index.php">Ver todos</a>
    <?php endif; ?>
  </div>

  <?php if (empty($libros)): ?>
    <div class="alert alert-warning">No hay libros para mostrar.</div>
  <?php else: ?>
    <div class="row g-3">
      <?php foreach ($libros as $l): ?>
        <?php
          $idLibro = (int)$l['id_libro'];
          $portada = !empty($l['portada']) ? basename($l['portada']) : null;
        ?>
        <div class="col-12 col-md-6 col-lg-4">
          <div class="card h-100">
            <?php if ($portada): ?>
              <img
                src="portadas/<?= htmlspecialchars($portada) ?>"
                class="card-img-top"
                alt="<?= htmlspecialchars($l['titulo']) ?>"
                style="object-fit: cover; height: 220px;"
              >
            <?php endif; ?>

            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($l['titulo']) ?></h5>
              <p class="card-text mb-1"><strong>Autor:</strong> <?= htmlspecialchars($l['autor']) ?></p>
              <p class="card-text mb-1"><strong>Categoría:</strong> <?= htmlspecialchars($l['categoria'] ?? '') ?></p>
              <p class="card-text"><strong>Precio:</strong> <?= htmlspecialchars($l['precio']) ?> €</p>
            </div>

            <div class="card-footer bg-white border-0">
              <a
                class="btn btn-primary w-100"
                href="libro.php?id=<?= $idLibro ?><?= $catId ? '&cat='.(int)$catId : '' ?>"
              >
                Ver detalle
              </a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>

<?php include("footer.php"); ?>
