<?php
require_once "./admin/includes/crudLibros.php";

$libroObj = new Libros();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$catId = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;

$libro = null;

if ($id > 0) {
    $libroObj->incrementarVisitas($id);
    $libro = $libroObj->getLibroById($id);
}

$backUrl = $catId > 0 ? "index.php?cat=" . $catId : "index.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detalle libro</title>
</head>
<body>

<?php include("menu.php"); ?>

<main class="col-md-9">
  <?php if (!$libro): ?>
    <div class="alert alert-danger">No se ha encontrado el libro.</div>
    <a class="btn btn-secondary" href="<?= htmlspecialchars($backUrl) ?>">Volver</a>
  <?php else: ?>
    <?php $portada = !empty($libro['portada']) ? basename($libro['portada']) : null; ?>

    <a class="btn btn-outline-secondary mb-3" href="<?= htmlspecialchars($backUrl) ?>">← Volver</a>

    <div class="card">
      <div class="row g-0">
        <div class="col-md-4">
          <?php if ($portada): ?>
            <img
              src="portadas/<?= htmlspecialchars($portada) ?>"
              class="img-fluid rounded-start"
              alt="<?= htmlspecialchars($libro['titulo']) ?>"
              style="object-fit: cover; height: 100%;"
            >
          <?php endif; ?>
        </div>

        <div class="col-md-8">
          <div class="card-body">
            <h2 class="card-title"><?= htmlspecialchars($libro['titulo']) ?></h2>
            <p class="card-text"><strong>Autor:</strong> <?= htmlspecialchars($libro['autor']) ?></p>
            <p class="card-text"><strong>Categoría:</strong> <?= htmlspecialchars($libro['categoria'] ?? '') ?></p>
            <p class="card-text"><strong>Precio:</strong> <?= htmlspecialchars($libro['precio']) ?> €</p>
            <p class="card-text"><strong>Fecha:</strong> <?= htmlspecialchars($libro['fecha']) ?></p>
            <p class="card-text"><strong>Visitas:</strong> <?= (int)$libro['visitas'] ?></p>

            <?php if (!empty($libro['editorial'])): ?>
              <hr>
              <p class="card-text"><strong>Editorial:</strong> <?= htmlspecialchars($libro['editorial']) ?></p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>
</main>

<?php include("footer.php"); ?>
