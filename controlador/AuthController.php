<?php

require_once 'modelo/Usuario.php';
require_once 'helpers/seguridad.php';

class AuthController
{
    private $usuarioModel;
    private const MAX_INTENTOS_LOGIN = 5;
    private const MINUTOS_BLOQUEO_LOGIN = 15;
    private const MENSAJE_LOGIN_INVALIDO =
        "Usuario o contraseña incorrectos.";

    public function __construct()
    {
        $this->usuarioModel = new Usuario();
    }

    /**
     * Mostrar formulario de login
     */
    public function mostrarLogin()
    {
        if (isset($_SESSION['usuario_id'])) {
            validarSesionActiva();
            header("Location: index.php");
            exit;
        }

        require 'vistas/login.php';
    }

    /**
     * Mostrar formulario de registro
     */
    public function mostrarRegistro()
    {
        if (isset($_SESSION['usuario_id'])) {
            validarSesionActiva();
            header("Location: index.php");
            exit;
        }

        require 'vistas/registro.php';
    }

    /**
     * Registrar usuario
     */
    public function registro()
    {
        if (!esMetodoPost()) {
            require 'vistas/registro.php';
            return;
        }

        validarTokenCSRF($_POST['csrf_token'] ?? '');

        $nombre = obtenerTexto($_POST, 'nombre', 100);
        $email = strtolower(obtenerTexto($_POST, 'email', 150));
        $password = $_POST['password'] ?? '';

        if (!is_string($password)) {
            die("Todos los campos son obligatorios");
        }

        if (
            empty($nombre) ||
            empty($email) ||
            empty($password)
        ) {
            die("Todos los campos son obligatorios");
        }

        if (!validarEmail($email)) {
            die("Correo electrónico inválido");
        }

        if (
            strlen($nombre) > 100 ||
            strlen($email) > 150
        ) {
            die("Los datos ingresados exceden el tamaño permitido");
        }

        if (
            strlen($password) < 8 ||
            strlen($password) > 72
        ) {
            die("La contraseña debe tener entre 8 y 72 caracteres");
        }

        if ($this->usuarioModel->existeEmail($email)) {
            die("El correo ya está registrado");
        }

        $passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $registrado = $this->usuarioModel->registrar(
            $nombre,
            $email,
            $passwordHash
        );

        if (!$registrado) {
            die("Error al registrar usuario");
        }

        header("Location: index.php?accion=login");
        exit;
    }

    /**
     * Iniciar sesión
     */
    public function login()
    {
        if (!esMetodoPost()) {
            require 'vistas/login.php';
            return;
        }

        if (!tokenCSRFValido($_POST['csrf_token'] ?? '')) {
            $this->redirigirLoginConError(
                "La sesión del formulario expiró. Intenta nuevamente."
            );
        }

        $email = strtolower(obtenerTexto($_POST, 'email', 150));
        $password = $_POST['password'] ?? '';

        if (!is_string($password)) {
            $this->rechazarLogin();
        }

        if (
            empty($email) ||
            empty($password)
        ) {
            $this->redirigirLoginConError(
                "Debe completar todos los campos."
            );
        }

        if (
            strlen($email) > 150 ||
            strlen($password) > 72 ||
            !validarEmail($email)
        ) {
            $this->rechazarLogin();
        }

        $usuario = $this->usuarioModel->buscarPorEmail($email);

        if (!$usuario) {
            $this->rechazarLogin();
        }

        if (
            !empty($usuario['bloqueado_hasta']) &&
            strtotime($usuario['bloqueado_hasta']) > time()
        ) {
            $this->redirigirLoginConError(
                $this->mensajeCuentaBloqueada($usuario['bloqueado_hasta'])
            );
        }

        if (!empty($usuario['bloqueado_hasta'])) {
            $this->usuarioModel->limpiarIntentosFallidos($usuario['id']);
            $usuario['intentos_fallidos'] = 0;
        }

        if (
            !password_verify(
                $password,
                $usuario['password']
            )
        ) {
            $resultadoIntento = $this->usuarioModel->registrarIntentoFallido(
                $usuario['id'],
                $usuario['intentos_fallidos'],
                self::MAX_INTENTOS_LOGIN,
                self::MINUTOS_BLOQUEO_LOGIN
            );

            $this->rechazarLogin($resultadoIntento);
        }

        $this->usuarioModel->limpiarIntentosFallidos($usuario['id']);

        session_regenerate_id(true);

        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['email'] = $usuario['email'];
        $_SESSION['rol'] = $usuario['rol'];
        $_SESSION['ultimo_acceso'] = time();
        $_SESSION['user_agent'] = hash(
            'sha256',
            $_SERVER['HTTP_USER_AGENT'] ?? ''
        );

        header("Location: index.php");
        exit;
    }

    /**
     * Cerrar sesión
     */
    public function logout()
    {
        if (!esMetodoPost()) {
            header("Location: index.php");
            exit;
        }

        validarTokenCSRF($_POST['csrf_token'] ?? '');

        cerrarSesionSegura();

        header("Location: index.php");
        exit;
    }

    private function rechazarLogin($resultadoIntento = null)
    {
<<<<<<< HEAD
        // Retardo aleatorio uniforme para dificultar ataques de temporización.
        usleep(random_int(250000, 600000));

        // Mensaje de bloqueo solo tras agotar los intentos permitidos (feedback
        // necesario para el usuario legítimo que quedó bloqueado por fuerza bruta).
=======
        usleep(random_int(250000, 600000));

>>>>>>> 3835961d6659e568f65b2da3c56127bf5d6d0b85
        if (
            is_array($resultadoIntento) &&
            !empty($resultadoIntento['bloqueado'])
        ) {
            $this->redirigirLoginConError(
                "Cuenta temporalmente bloqueada por " .
                self::MINUTOS_BLOQUEO_LOGIN .
                " minutos."
            );
        }

<<<<<<< HEAD
        // Mensaje genérico e IDÉNTICO para "correo inexistente" y "contraseña
        // incorrecta". No se revela el número de intentos restantes porque solo
        // aparecía en cuentas válidas, permitiendo enumerar correos registrados.
=======
        if (
            is_array($resultadoIntento) &&
            isset($resultadoIntento['intentos_restantes'])
        ) {
            $intentosRestantes = (int) $resultadoIntento['intentos_restantes'];

            $this->redirigirLoginConError(
                self::MENSAJE_LOGIN_INVALIDO .
                " Intentos restantes: " .
                $intentosRestantes .
                "."
            );
        }

>>>>>>> 3835961d6659e568f65b2da3c56127bf5d6d0b85
        $this->redirigirLoginConError(self::MENSAJE_LOGIN_INVALIDO);
    }

    private function redirigirLoginConError($mensaje)
    {
        guardarFlash('login_error', $mensaje);

        header("Location: index.php?accion=login");
        exit;
    }

    private function mensajeCuentaBloqueada($bloqueadoHasta)
    {
        $segundosRestantes = max(
            60,
            strtotime($bloqueadoHasta) - time()
        );

        $minutosRestantes = (int) ceil($segundosRestantes / 60);

        return "Cuenta temporalmente bloqueada. Intenta nuevamente en " .
            $minutosRestantes .
            " minutos.";
    }
}
