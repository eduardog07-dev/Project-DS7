<?php
if (!defined('APP_INICIO')) {
    http_response_code(403);
    exit;
}

require 'vistas/layout/menu.php';
?>
<link rel="stylesheet" href="assets/css/estilos.css">
<h1>
    <?= escapar($pelicula['titulo']) ?>
</h1>

<p>
    <?= escapar($pelicula['descripcion']) ?>
</p>

<p>
    Año:
    <?= escapar($pelicula['anio']) ?>
</p>

<hr>

<h3>Calificar Película</h3>

<form method="POST">
<input
    type="hidden"
    name="csrf_token"
    value="<?= generarTokenCSRF() ?>">
    <label>Puntuación</label>
    <br>

    <select name="puntuacion" required>
        <option value="5">5 - Excelente</option>
        <option value="4">4 - Muy buena</option>
        <option value="3">3 - Regular</option>
        <option value="2">2 - Mala</option>
        <option value="1">1 - Muy mala</option>
    </select>

    <br><br>

    <label>Comentario</label>
    <br>

    <textarea
        name="comentario"
        placeholder="Escribe tu comentario"
        maxlength="1000"
        required></textarea>

    <br><br>

    <button type="submit">
        Enviar Calificación
    </button>

</form>

<hr>

<h3>Comentarios</h3>

<?php if(empty($comentarios)): ?>

    <p>No hay comentarios todavía.</p>

<?php endif; ?>

<?php foreach($comentarios as $comentario): ?>

    <div class="card">

        <strong>
            <?= escapar($comentario['nombre']) ?>
        </strong>

        -

        ⭐ <?= escapar($comentario['puntuacion']) ?>/5

        <br><br>

        <?= escapar($comentario['comentario']) ?>

        <br><br>

        <small>
            <?= escapar($comentario['fecha']) ?>
        </small>

    </div>

<?php endforeach; ?>

<br>

<a href="index.php?accion=recomendaciones">
    Volver a recomendaciones
</a>

&nbsp; | &nbsp;

<a href="index.php?accion=cartelera">
    Volver a cartelera
</a>
