<?php

<<<<<<< HEAD
/**
 * Configura el entorno de PHP de forma segura.
 * Por defecto oculta los errores al usuario (evita fuga de rutas, SQL,
 * versiones, etc.) y los registra en el log del servidor.
 * Para depurar en desarrollo: define('APP_DEBUG', true); antes de llamarla.
 */
function configurarEntornoSeguro()
{
    $debug = defined('APP_DEBUG') && APP_DEBUG === true;

    error_reporting(E_ALL);
    ini_set('display_errors', $debug ? '1' : '0');
    ini_set('display_startup_errors', $debug ? '1' : '0');
    ini_set('log_errors', '1');

    // No exponer la versión de PHP en las cabeceras.
    if (function_exists('header_remove')) {
        header_remove('X-Powered-By');
    }
}

=======
>>>>>>> 3835961d6659e568f65b2da3c56127bf5d6d0b85
function configurarSesionSegura()
{
    if (session_status() !== PHP_SESSION_NONE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');

    $segura = (
        !empty($_SERVER['HTTPS']) &&
        $_SERVER['HTTPS'] !== 'off'
    );

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $segura,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

function aplicarCabecerasSeguridad()
{
    if (headers_sent()) {
        return;
    }

    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; object-src 'none'; base-uri 'self'; frame-ancestors 'none'; form-action 'self'");
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
<<<<<<< HEAD

    // HSTS: solo se envía bajo HTTPS (no tiene sentido ni efecto en HTTP).
    $segura = (
        !empty($_SERVER['HTTPS']) &&
        $_SERVER['HTTPS'] !== 'off'
    );

    if ($segura) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
=======
>>>>>>> 3835961d6659e568f65b2da3c56127bf5d6d0b85
}

function sanitizar($texto)
{
    if (!is_string($texto)) {
        return '';
    }

    return trim(strip_tags($texto));
}

function escapar($texto)
{
    return htmlspecialchars(
        (string) $texto,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function obtenerTexto($fuente, $clave, $maximo = 255)
{
    if (
        !is_array($fuente) ||
        !array_key_exists($clave, $fuente) ||
        !is_scalar($fuente[$clave])
    ) {
        return '';
    }

    $texto = sanitizar((string) $fuente[$clave]);

<<<<<<< HEAD
    // Truncado seguro respetando caracteres multibyte (UTF-8).
    if (mb_strlen($texto, 'UTF-8') > $maximo) {
        return mb_substr($texto, 0, $maximo, 'UTF-8');
=======
    if (strlen($texto) > $maximo) {
        return substr($texto, 0, $maximo);
>>>>>>> 3835961d6659e568f65b2da3c56127bf5d6d0b85
    }

    return $texto;
}

function obtenerEntero($fuente, $clave, $default = 0)
{
    if (
        !is_array($fuente) ||
        !array_key_exists($clave, $fuente) ||
        !is_scalar($fuente[$clave])
    ) {
        return $default;
    }

    $valor = filter_var($fuente[$clave], FILTER_VALIDATE_INT);

    if ($valor === false) {
        return $default;
    }

    return (int) $valor;
}

function esMetodoPost()
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function rechazarSolicitud($mensaje = 'Solicitud no válida', $codigo = 400)
{
    http_response_code($codigo);
    die($mensaje);
}

function guardarFlash($clave, $mensaje)
{
    $_SESSION['flash'][$clave] = (string) $mensaje;
}

function obtenerFlash($clave)
{
    if (!isset($_SESSION['flash'][$clave])) {
        return '';
    }

    $mensaje = (string) $_SESSION['flash'][$clave];
    unset($_SESSION['flash'][$clave]);

    return $mensaje;
}

function validarEmail($email)
{
    if (!is_string($email)) {
        return false;
    }

    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validarId($id)
{
    return filter_var($id, FILTER_VALIDATE_INT);
}

function requireLogin()
{
    if (!isset($_SESSION['usuario_id'])) {
        header("Location: index.php?accion=login");
        exit;
    }

    validarSesionActiva();
}

function requireAdmin()
{
    requireLogin();

    if ($_SESSION['rol'] !== 'admin') {
        header("Location: index.php");
        exit;
    }
}

function responderJson($datos, $codigo = 200)
{
    http_response_code($codigo);
    header('Content-Type: application/json; charset=utf-8');

    echo json_encode(
        $datos,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    );

    exit;
}

function requireAdminJson()
{
    if (!isset($_SESSION['usuario_id'])) {
        responderJson([
            'estado' => 'error',
            'mensaje' => 'Autenticación requerida'
        ], 401);
    }

    validarSesionActiva(true);

    if (($_SESSION['rol'] ?? '') !== 'admin') {
        responderJson([
            'estado' => 'error',
            'mensaje' => 'Permisos insuficientes'
        ], 403);
    }
}

function validarSesionActiva($responderComoJson = false)
{
    $tiempoMaximoInactividad = 1800;
    $ahora = time();
    $agenteActual = hash(
        'sha256',
        $_SERVER['HTTP_USER_AGENT'] ?? ''
    );

    if (
        isset($_SESSION['ultimo_acceso']) &&
        ($ahora - $_SESSION['ultimo_acceso']) > $tiempoMaximoInactividad
    ) {
        cerrarSesionSegura();

        if ($responderComoJson) {
            responderJson([
                'estado' => 'error',
                'mensaje' => 'Sesión expirada'
            ], 401);
        }

        header("Location: index.php?accion=login");
        exit;
    }

    if (
        isset($_SESSION['user_agent']) &&
        !hash_equals($_SESSION['user_agent'], $agenteActual)
    ) {
        cerrarSesionSegura();

        if ($responderComoJson) {
            responderJson([
                'estado' => 'error',
                'mensaje' => 'Sesión inválida'
            ], 401);
        }

        header("Location: index.php?accion=login");
        exit;
    }

    $_SESSION['ultimo_acceso'] = $ahora;
    $_SESSION['user_agent'] = $agenteActual;
}

function cerrarSesionSegura()
{
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();

        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params["path"],
            'domain' => $params["domain"],
            'secure' => $params["secure"],
            'httponly' => $params["httponly"],
            'samesite' => $params["samesite"] ?? 'Lax'
        ]);
    }

    session_destroy();
}

function generarTokenCSRF()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function validarTokenCSRF($token)
{
    if (!tokenCSRFValido($token)) {
        die("Solicitud no válida. Token CSRF incorrecto.");
    }

    return true;
}

function tokenCSRFValido($token)
{
    return (
        is_string($token) &&
        isset($_SESSION['csrf_token']) &&
        hash_equals($_SESSION['csrf_token'], $token)
    );
}

function validarTokenCSRFJson($token)
{
    if (!tokenCSRFValido($token)) {
        responderJson([
            'estado' => 'error',
            'mensaje' => 'Token CSRF incorrecto'
        ], 403);
    }

    return true;
}
