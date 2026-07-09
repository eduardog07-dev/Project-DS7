<?php
if (!defined('APP_INICIO')) {
    http_response_code(403);
    exit;
}

require 'vistas/layout/menu.php';
?>
<section class="hero-panel">
    <span class="hero-eyebrow">
        Cartelera personalizada
    </span>

    <h1>MovieMatch DS7</h1>

    <?php if(isset($_SESSION['nombre'])): ?>

        <p>
            Bienvenido <?= escapar($_SESSION['nombre']) ?>. Explora la cartelera,
            guarda tus géneros favoritos y califica las películas que vas viendo.
        </p>

        <div class="action-grid">

            <a class="action-tile" href="index.php?accion=cartelera">
                Cartelera completa
            </a>

            <a class="action-tile" href="index.php?accion=preferencias">
                Mis preferencias
            </a>

            <a class="action-tile" href="index.php?accion=recomendaciones">
                Recomendaciones
            </a>

            <a class="action-tile" href="index.php?accion=perfil">
                Mi perfil
            </a>

            <?php if($_SESSION['rol'] === 'admin'): ?>

                <a class="action-tile" href="index.php?accion=dashboard">
                    Panel administrador
                </a>

                <a class="action-tile" href="index.php?accion=listar_peliculas">
                    Gestionar películas
                </a>

            <?php endif; ?>

        </div>

    <?php else: ?>

        <p>
            Crea una cuenta para recibir recomendaciones por género, consultar
            la cartelera y llevar tu historial de películas.
        </p>

        <div class="action-grid">
            <a class="action-tile" href="index.php?accion=login">
                Iniciar sesión
            </a>

            <a class="action-tile" href="index.php?accion=registro">
                Crear cuenta
            </a>
        </div>

    <?php endif; ?>
</section>
