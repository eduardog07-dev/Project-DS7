<?php

require_once 'modelo/Pelicula.php';
require_once 'helpers/seguridad.php';

class AdminController
{
    private $peliculaModel;

    public function __construct()
    {
        requireAdmin();

        $this->peliculaModel = new Pelicula();
    }

    public function dashboard()
    {
        require 'vistas/admin/dashboard.php';
    }

    public function listar()
    {
        $peliculas = $this->peliculaModel->listar();

        require 'vistas/admin/listar.php';
    }

    public function crear()
    {
        if (esMetodoPost()) {

            validarTokenCSRF($_POST['csrf_token'] ?? '');

            $titulo = obtenerTexto($_POST, 'titulo', 200);
            $descripcion = obtenerTexto($_POST, 'descripcion', 2000);
            $anio = obtenerEntero($_POST, 'anio');
            $imagen = obtenerTexto($_POST, 'imagen', 255);
            $id_genero = obtenerEntero($_POST, 'id_genero');

            $this->validarDatosPelicula(
                $titulo,
                $descripcion,
                $anio,
                $imagen,
                $id_genero
            );

            $this->peliculaModel->crear(
                $titulo,
                $descripcion,
                $anio,
                $imagen,
                $id_genero
            );

            header("Location: index.php?accion=listar_peliculas");
            exit;
        }

        require 'vistas/admin/crear.php';
    }

    public function editar()
    {
        $id = obtenerEntero($_GET, 'id');

        if ($id <= 0) {
            header("Location: index.php?accion=listar_peliculas");
            exit;
        }

        if (esMetodoPost()) {

            validarTokenCSRF($_POST['csrf_token'] ?? '');

            $titulo = obtenerTexto($_POST, 'titulo', 200);
            $descripcion = obtenerTexto($_POST, 'descripcion', 2000);
            $anio = obtenerEntero($_POST, 'anio');
            $imagen = obtenerTexto($_POST, 'imagen', 255);
            $id_genero = obtenerEntero($_POST, 'id_genero');

            $this->validarDatosPelicula(
                $titulo,
                $descripcion,
                $anio,
                $imagen,
                $id_genero
            );

            $this->peliculaModel->actualizar(
                $id,
                $titulo,
                $descripcion,
                $anio,
                $imagen,
                $id_genero
            );

            header("Location: index.php?accion=listar_peliculas");
            exit;
        }

        $pelicula = $this->peliculaModel->obtenerPorId($id);

        if (!$pelicula) {
            header("Location: index.php?accion=listar_peliculas");
            exit;
        }

        require 'vistas/admin/editar.php';
    }

    public function eliminar()
    {
        if (!esMetodoPost()) {
            header("Location: index.php?accion=listar_peliculas");
            exit;
        }

        validarTokenCSRF($_POST['csrf_token'] ?? '');

        $id = obtenerEntero($_POST, 'id');

        if ($id <= 0) {
            header("Location: index.php?accion=listar_peliculas");
            exit;
        }

        $this->peliculaModel->eliminar($id);

        header("Location: index.php?accion=listar_peliculas");
        exit;
    }

    public function reportes()
    {
        $totalPeliculas =
            $this->peliculaModel->totalPeliculas();

        $totalUsuarios =
            $this->peliculaModel->totalUsuarios();

        $totalCalificaciones =
            $this->peliculaModel->totalCalificaciones();

        $peliculasMasCalificadas =
            $this->peliculaModel->peliculasMasCalificadas();

        $usuariosMasActivos =
            $this->peliculaModel->usuariosMasActivos();

        $generosMasVistos =
            $this->peliculaModel->generosMasVistos();

        require 'vistas/admin/reportes.php';
    }

    private function validarDatosPelicula(
        $titulo,
        $descripcion,
        $anio,
        $imagen,
        $idGenero
    )
    {
        $anioMaximo = (int) date('Y') + 1;

        if (
            empty($titulo) ||
            empty($descripcion) ||
            empty($imagen)
        ) {
            die("Todos los campos de la película son obligatorios");
        }

        if ($anio < 1888 || $anio > $anioMaximo) {
            die("El año de la película no es válido");
        }

        if ($idGenero < 1 || $idGenero > 5) {
            die("El género seleccionado no es válido");
        }

        if (!preg_match('/^[a-zA-Z0-9_.-]+\.(jpg|jpeg|png|webp)$/i', $imagen)) {
            die("El nombre de imagen no es válido");
        }
    }
}
