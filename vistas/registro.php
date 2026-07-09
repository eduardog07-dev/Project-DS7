<?php
if (!defined('APP_INICIO')) {
    http_response_code(403);
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>

<body class="auth-page">

<main class="auth-card">

    <span class="hero-eyebrow">
        Nueva función
    </span>

    <h1>Registro de Usuario</h1>

    <form method="POST" action="index.php?accion=procesar_registro">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= generarTokenCSRF() ?>">

        <label>Nombre</label>
        <input
            type="text"
            name="nombre"
            maxlength="100"
            autocomplete="name"
            required>

        <label>Email</label>
        <input
            type="email"
            name="email"
            maxlength="150"
            autocomplete="username"
            required>

        <label>Contraseña</label>
        <input
            type="password"
            name="password"
            minlength="8"
            maxlength="72"
            autocomplete="new-password"
            required>

        <br><br>

        <button type="submit">
            Registrarse
        </button>

    </form>

    <a href="index.php?accion=login">
        Ya tengo cuenta
    </a>

</main>

</body>

</html>
