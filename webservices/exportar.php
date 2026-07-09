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

$db = new Conexion();
$conexion = $db->conectar();

$formato = obtenerTexto($_GET, 'formato', 10);

if ($formato === '') {
    $formato = 'json';
}

if (!in_array($formato, ['json', 'xml'], true)) {
    responderJson([
        'estado' => 'error',
        'mensaje' => 'Formato no permitido'
    ], 400);
}

$sql = "
    SELECT
        p.id,
        p.titulo,
        p.descripcion,
        p.anio,
        p.imagen,
        g.nombre AS genero
    FROM peliculas p

    INNER JOIN generos g
        ON g.id = p.id_genero

    ORDER BY p.id
";

$stmt = $conexion->prepare($sql);
$stmt->execute();

$peliculas = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($formato === 'xml') {

    header('Content-Type: application/xml; charset=utf-8');

    $xml = new DOMDocument('1.0', 'UTF-8');
    $xml->formatOutput = true;

    $raiz = $xml->createElement('peliculas');
    $xml->appendChild($raiz);

    $agregarElemento = function (
        DOMDocument $xml,
        DOMElement $padre,
        $nombre,
        $valor
    ) {
        $elemento = $xml->createElement($nombre);
        $elemento->appendChild(
            $xml->createTextNode((string) $valor)
        );
        $padre->appendChild($elemento);
    };

    foreach ($peliculas as $pelicula) {

        $item = $xml->createElement('pelicula');

        $agregarElemento($xml, $item, 'id', $pelicula['id']);
        $agregarElemento($xml, $item, 'titulo', $pelicula['titulo']);
        $agregarElemento($xml, $item, 'descripcion', $pelicula['descripcion']);
        $agregarElemento($xml, $item, 'anio', $pelicula['anio']);
        $agregarElemento($xml, $item, 'imagen', $pelicula['imagen']);
        $agregarElemento($xml, $item, 'genero', $pelicula['genero']);

        $raiz->appendChild($item);
    }

    echo $xml->saveXML();

    exit;
}

header('Content-Type: application/json; charset=utf-8');

echo json_encode(
    [
        'estado' => 'ok',
        'total' => count($peliculas),
        'peliculas' => $peliculas
    ],
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
);
