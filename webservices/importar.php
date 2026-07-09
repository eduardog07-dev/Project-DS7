<?php

require_once '../helpers/seguridad.php';
require_once '../config/conexion.php';

<<<<<<< HEAD
configurarEntornoSeguro();
=======
>>>>>>> 3835961d6659e568f65b2da3c56127bf5d6d0b85
configurarSesionSegura();
aplicarCabecerasSeguridad();
session_start();

requireAdminJson();

if (!esMetodoPost()) {
    responderJson([
        'estado' => 'error',
        'mensaje' => 'Método no permitido'
    ], 405);
}

validarTokenCSRFJson($_POST['csrf_token'] ?? '');

$rutaArchivo = __DIR__ . '/peliculas.json';

if (!is_file($rutaArchivo)) {
    responderJson([
        'estado' => 'error',
        'mensaje' => 'No se encontró el archivo peliculas.json'
    ], 404);
}

$contenido = file_get_contents($rutaArchivo);
$peliculas = json_decode($contenido, true);

if (
    json_last_error() !== JSON_ERROR_NONE ||
    !is_array($peliculas)
) {
    responderJson([
        'estado' => 'error',
        'mensaje' => 'El archivo JSON no tiene un formato válido'
    ], 400);
}

if (count($peliculas) > 100) {
    responderJson([
        'estado' => 'error',
        'mensaje' => 'El archivo supera el máximo de películas permitido'
    ], 400);
}

$db = new Conexion();
$conexion = $db->conectar();

$sqlExiste = "
    SELECT id
    FROM peliculas
    WHERE titulo = ?
";

$stmtExiste = $conexion->prepare($sqlExiste);

$sqlInsertar = "
    INSERT INTO peliculas
    (
        titulo,
        descripcion,
        anio,
        imagen,
        id_genero
    )
    VALUES
    (?, ?, ?, ?, ?)
";

$stmtInsertar = $conexion->prepare($sqlInsertar);

$insertadas = 0;
$duplicadas = 0;
$invalidas = 0;

foreach ($peliculas as $pelicula) {
    if (!is_array($pelicula)) {
        $invalidas++;
        continue;
    }

    $titulo = sanitizar($pelicula['titulo'] ?? '');
    $descripcion = sanitizar($pelicula['descripcion'] ?? '');
    $anio = filter_var(
        $pelicula['anio'] ?? null,
        FILTER_VALIDATE_INT
    );
    $imagen = sanitizar($pelicula['imagen'] ?? '');
    $idGenero = filter_var(
        $pelicula['id_genero'] ?? null,
        FILTER_VALIDATE_INT
    );

    if (
        empty($titulo) ||
        empty($descripcion) ||
        empty($imagen) ||
        strlen($titulo) > 200 ||
        strlen($descripcion) > 2000 ||
        strlen($imagen) > 255 ||
        $anio === false ||
        $anio < 1888 ||
        $anio > ((int) date('Y') + 1) ||
        $idGenero === false ||
        $idGenero < 1 ||
        $idGenero > 5 ||
        !preg_match('/^[a-zA-Z0-9_.-]+\.(jpg|jpeg|png|webp)$/i', $imagen)
    ) {
        $invalidas++;
        continue;
    }

    $stmtExiste->execute([$titulo]);
    $existe = $stmtExiste->fetch(PDO::FETCH_ASSOC);

    if ($existe) {
        $duplicadas++;
        continue;
    }

    $stmtInsertar->execute([
        $titulo,
        $descripcion,
        $anio,
        $imagen,
        $idGenero
    ]);

    $insertadas++;
}

responderJson([
    'estado' => 'ok',
    'mensaje' => 'Importación finalizada',
    'insertadas' => $insertadas,
    'duplicadas' => $duplicadas,
    'invalidas' => $invalidas
]);
