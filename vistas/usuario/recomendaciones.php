<?php
if (!defined('APP_INICIO')) {
    http_response_code(403);
    exit;
}

require 'vistas/layout/menu.php';
?>
<link rel="stylesheet" href="assets/css/estilos.css">
<h1>Películas Recomendadas</h1>

<?php if(empty($peliculas)): ?>

    <p>
        No tienes preferencias registradas.
    </p>

<?php endif; ?>

<?php foreach($peliculas as $pelicula): ?>

    <div class="card">

        <h3>
            <?= escapar($pelicula['titulo']) ?>
        </h3>

        <p>
            <?= escapar($pelicula['descripcion']) ?>
        </p>

        <span class="badge">
        <?= escapar($pelicula['genero']) ?>
        </span>

        <br><br>

        <a href="index.php?accion=detalle&id=<?= (int) $pelicula['id'] ?>">
            Ver Detalle
        </a>

    </div>

<?php endforeach; ?>
