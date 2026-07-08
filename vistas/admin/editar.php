<?php
if (!defined('APP_INICIO')) {
    http_response_code(403);
    exit;
}

require 'vistas/layout/menu.php';
?>
<link rel="stylesheet" href="assets/css/estilos.css">
<h1>Editar Película</h1>

<form method="POST">

    <input
        type="hidden"
        name="csrf_token"
        value="<?= generarTokenCSRF() ?>">

    <input
        type="text"
        name="titulo"
        value="<?= escapar($pelicula['titulo']) ?>"
        required>

    <br><br>

    <textarea
        name="descripcion"
        required><?= escapar($pelicula['descripcion']) ?></textarea>

    <br><br>

    <input
        type="number"
        name="anio"
        value="<?= escapar($pelicula['anio']) ?>"
        required>

    <br><br>

    <input
        type="text"
        name="imagen"
        value="<?= escapar($pelicula['imagen']) ?>"
        required>

    <br><br>

    <select name="id_genero">

        <option value="1" <?= $pelicula['id_genero'] == 1 ? 'selected' : '' ?>>
            Acción
        </option>

        <option value="2" <?= $pelicula['id_genero'] == 2 ? 'selected' : '' ?>>
            Comedia
        </option>

        <option value="3" <?= $pelicula['id_genero'] == 3 ? 'selected' : '' ?>>
            Drama
        </option>

        <option value="4" <?= $pelicula['id_genero'] == 4 ? 'selected' : '' ?>>
            Terror
        </option>

        <option value="5" <?= $pelicula['id_genero'] == 5 ? 'selected' : '' ?>>
            Ciencia Ficción
        </option>

    </select>

    <br><br>

    <button type="submit">
        Actualizar
    </button>

</form>
<a href="index.php?accion=listar_peliculas">
    Volver al Listado de Películas
</a>
