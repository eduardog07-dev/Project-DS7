<?php
if (!defined('APP_INICIO')) {
    http_response_code(403);
    exit;
}

require 'vistas/layout/menu.php';
?>
<link rel="stylesheet" href="assets/css/estilos.css">
<h1>Mi Perfil</h1>

<h3>
    Nombre:
    <?= escapar($usuario['nombre']) ?>
</h3>

<p>
    Email:
    <?= escapar($usuario['email']) ?>
</p>

<p>
    Rol:
    <?= escapar($usuario['rol']) ?>
</p>

<hr>

<h3>
    Mis Preferencias
</h3>

<ul>

<?php foreach($preferencias as $preferencia): ?>

    <li>
        <?= escapar($preferencia['nombre']) ?>
    </li>

<?php endforeach; ?>

</ul>

<hr>

<h3>
    Historial de Películas
</h3>

<ul>

<?php foreach($historial as $item): ?>

    <li>

        <?= escapar($item['titulo']) ?>

        -

        <?= escapar($item['fecha_vista']) ?>

    </li>

<?php endforeach; ?>

</ul>

<br>

<a href="index.php">
    Volver al Inicio
</a>
