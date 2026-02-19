<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<?php if (isset($_SESSION['usuario'])): ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Mi Librería</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContenido" aria-controls="navbarContenido" aria-expanded="false" aria-label="Menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContenido">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="libros.php">Gestionar libros</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="categorias.php">Gestionar categorías</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="editoriales.php">Gestionar editoriales</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="./includes/logout.php">Cerrar sesión</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<?php endif; ?>
