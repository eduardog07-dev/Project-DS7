<?php

require_once 'modelo/Preferencia.php';
require_once 'modelo/Pelicula.php';
require_once 'modelo/Historial.php';
require_once 'modelo/Usuario.php';
require_once 'modelo/Calificacion.php';
require_once 'helpers/seguridad.php';

class RecomendacionController
{
    private $preferenciaModel;
    private $peliculaModel;
    private $historialModel;
    private $usuarioModel;
    private $calificacionModel;

    public function __construct()
    {
        requireLogin();

        $this->preferenciaModel = new Preferencia();
        $this->peliculaModel = new Pelicula();
        $this->historialModel = new Historial();
        $this->usuarioModel = new Usuario();
        $this->calificacionModel = new Calificacion();
    }

    public function preferencias()
    {
        $idUsuario = $_SESSION['usuario_id'];

        if (esMetodoPost()) {

            validarTokenCSRF($_POST['csrf_token'] ?? '');

            $generos = $_POST['generos'] ?? [];

            if (!is_array($generos)) {
                $generos = [];
            }

            $generos = array_map('intval', $generos);
            $generos = array_values(
                array_unique(
                    array_filter(
                        $generos,
                        fn($idGenero) => $idGenero >= 1 && $idGenero <= 5
                    )
                )
            );

            $this->preferenciaModel->guardar(
                $idUsuario,
                $generos
            );

            header("Location: index.php?accion=preferencias");
            exit;
        }

        $preferencias =
            $this->preferenciaModel
                ->obtenerPorUsuario($idUsuario);

        require 'vistas/usuario/preferencias.php';
    }

    public function recomendaciones()
    {
        $idUsuario = $_SESSION['usuario_id'];

        $peliculas =
            $this->peliculaModel
                ->recomendacionesPorUsuario($idUsuario);

        require 'vistas/usuario/recomendaciones.php';
    }

    public function cartelera()
    {
        $busqueda = obtenerTexto($_GET, 'q', 100);
        $orden = obtenerTexto($_GET, 'orden', 30);

        $ordenesPermitidos = [
            'titulo',
            'mejor_calificadas',
            'mas_vistas',
            'recientes'
        ];

        if (!in_array($orden, $ordenesPermitidos, true)) {
            $orden = 'titulo';
        }

        $peliculas =
            $this->peliculaModel
                ->cartelera(
                    $busqueda,
                    $orden
                );

        require 'vistas/usuario/cartelera.php';
    }

    public function detalle()
    {
        $idPelicula =
            obtenerEntero($_GET, 'id');

        $pelicula =
            $this->peliculaModel
                ->obtenerPorId($idPelicula);

        if (!$pelicula) {

            header("Location: index.php?accion=recomendaciones");
            exit;
        }

        $this->historialModel
            ->registrar(
                $_SESSION['usuario_id'],
                $idPelicula
            );

        if (esMetodoPost()) {

            validarTokenCSRF($_POST['csrf_token'] ?? '');

            $puntuacion =
                obtenerEntero($_POST, 'puntuacion');

            if ($puntuacion < 1 || $puntuacion > 5) {
                die("Puntuación inválida.");
            }

            $comentario =
                obtenerTexto($_POST, 'comentario', 1000);

            if (empty($comentario)) {
                die("El comentario no puede estar vacío.");
            }

            $this->calificacionModel
                ->guardar(
                    $_SESSION['usuario_id'],
                    $idPelicula,
                    $puntuacion,
                    $comentario
                );

            header("Location: index.php?accion=detalle&id=" . $idPelicula);
            exit;
        }

        $comentarios =
            $this->calificacionModel
                ->obtenerPorPelicula($idPelicula);

        require 'vistas/usuario/detalle.php';
    }

    public function perfil()
    {
        $idUsuario =
            $_SESSION['usuario_id'];

        $usuario =
            $this->usuarioModel
                ->obtenerPorId($idUsuario);

        $preferencias =
            $this->preferenciaModel
                ->nombresPreferencias($idUsuario);

        $historial =
            $this->historialModel
                ->obtenerPorUsuario($idUsuario);

        require 'vistas/usuario/perfil.php';
    }
}
