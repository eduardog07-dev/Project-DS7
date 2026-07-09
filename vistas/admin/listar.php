<?php
if (!defined('APP_INICIO')) {
    http_response_code(403);
    exit;
}

require 'vistas/layout/menu.php';
?>

<h1>Listado de Películas</h1>

<a href="index.php?accion=crear_pelicula" class="btn-accion btn-editar">
    Nueva Película
</a>

<br><br>

<table border="1">

    <tr>
        <th>ID</th>
        <th>Título</th>
        <th>Género</th>
        <th>Año</th>
        <th>Acciones</th>
    </tr>

    <?php foreach($peliculas as $pelicula): ?>

        <tr>

            <td>
                <?= escapar($pelicula['id']) ?>
            </td>

            <td>
                <?= escapar($pelicula['titulo']) ?>
            </td>

            <td>
                <?= escapar($pelicula['genero']) ?>
            </td>

            <td>
                <?= escapar($pelicula['anio']) ?>
            </td>

            <td>

                <div class="acciones-tabla">

                    <a
                        class="btn-accion btn-editar"
                        href="index.php?accion=editar_pelicula&id=<?= (int) $pelicula['id'] ?>">
                        Editar
                    </a>

                    <form
                        method="POST"
                        action="index.php?accion=eliminar_pelicula"
                        class="form-inline"
                        data-confirm="¿Desea eliminar esta película?">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= generarTokenCSRF() ?>">

                        <input
                            type="hidden"
                            name="id"
                            value="<?= escapar($pelicula['id']) ?>">

                        <button
                            type="submit"
                            class="btn-accion btn-eliminar">
                            Eliminar
                        </button>

                    </form>

                </div>

            </td>

        </tr>

    <?php endforeach; ?>

</table>

<br>

<a href="index.php?accion=dashboard">
    Volver al Dashboard
</a>

</div>
