<?php
if (!defined('APP_INICIO')) {
    http_response_code(403);
    exit;
}

$errorLogin = obtenerFlash('login_error');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>

<body class="auth-page">

<main class="auth-card">

    <span class="hero-eyebrow">
        Acceso a cartelera
    </span>

    <h1>Iniciar Sesión</h1>

    <?php if($errorLogin): ?>

        <div class="alerta alerta-error">
            <?= escapar($errorLogin) ?>
        </div>

    <?php endif; ?>

    <form method="POST" action="index.php?accion=procesar_login">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= generarTokenCSRF() ?>">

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
            maxlength="72"
            autocomplete="current-password"
            required>

        <br><br>

        <button type="submit">
            Entrar
        </button>

    </form>

    <a href="index.php?accion=registro">
<<<<<<< HEAD
        Registrarse
=======
        Crear cuenta
>>>>>>> 3835961d6659e568f65b2da3c56127bf5d6d0b85
    </a>

</main>

</body>

</html>
