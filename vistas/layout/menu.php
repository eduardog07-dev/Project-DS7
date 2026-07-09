<?php
if (!defined('APP_INICIO')) {
    http_response_code(403);
    exit;
}
?>
<link rel="stylesheet" href="assets/css/estilos.css">
<script src="assets/js/main.js" defer></script>

<nav>
    <a href="index.php" class="brand-link">
        <span class="brand-mark">MM</span>
        <span>MovieMatch DS7</span>
    </a>

    <?php if(isset($_SESSION['usuario_id'])): ?>

        <a href="index.php?accion=perfil">
            Mi Perfil
        </a>

        <a href="index.php?accion=preferencias">
            Preferencias
        </a>

        <a href="index.php?accion=recomendaciones">
            Recomendaciones
        </a>

        <a href="index.php?accion=cartelera">
            Cartelera
        </a>

        <?php if($_SESSION['rol'] === 'admin'): ?>

            <a href="index.php?accion=dashboard">
                Dashboard Admin
            </a>

            <a href="index.php?accion=listar_peliculas">
                Películas
            </a>

            <a href="index.php?accion=reportes">
                Reportes
            </a>

        <?php endif; ?>

        <form
            method="POST"
            action="index.php?accion=logout"
            class="logout-form">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= generarTokenCSRF() ?>">

            <button type="submit" class="logout-button">
                Cerrar Sesión
            </button>

        </form>

    <?php else: ?>

        <a href="index.php?accion=login">
            Iniciar Sesión
        </a>

        <a href="index.php?accion=registro">
            Registrarse
        </a>

    <?php endif; ?>
</nav>

<div class="container">
