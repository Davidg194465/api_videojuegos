<?php

header("Content-Type: application/json; charset=UTF-8");


$archivo = "videojuego.json";


function responder($codigo, $datos) {
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

function cargarVideojuegos($archivo) {

    if (!file_exists($archivo)) {
        if (file_put_contents($archivo, "[]") === false) {
            responder(500, [
                "ok" => false,
                "mensaje" => "No se pudo crear el archivo JSON"
            ]);
        }
    }

    if (!is_readable($archivo)) {
        responder(500, [
            "ok" => false,
            "mensaje" => "No se puede leer el archivo JSON"
        ]);
    }

    $contenido = file_get_contents($archivo);

    if ($contenido === false) {
        responder(500, [
            "ok" => false,
            "mensaje" => "Error al leer los videojuegos"
        ]);
    }

    $videojuegos = json_decode($contenido, true);

    if (json_last_error() !== JSON_ERROR_NONE || !is_array($videojuegos)) {
        responder(500, [
            "ok" => false,
            "mensaje" => "El archivo JSON contiene información inválida"
        ]);
    }

    return $videojuegos;
}


function guardarVideojuegos($archivo, $videojuegos) {

    $contenido = json_encode(
        $videojuegos,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    );

    if ($contenido === false) {
        return false;
    }

    return file_put_contents($archivo, $contenido, LOCK_EX) !== false;
}


$metodo = $_SERVER["REQUEST_METHOD"] ?? "";

if (!in_array($metodo, ["GET", "POST"])) {
    responder(405, [
        "ok" => false,
        "mensaje" => "Método no permitido"
    ]);
}

$videojuegos = cargarVideojuegos($archivo);



if ($metodo === "GET") {

    if (!isset($_GET["id"])) {
        responder(200, $videojuegos);
    }

    if (!ctype_digit((string) $_GET["id"]) || (int) $_GET["id"] <= 0) {
        responder(400, [
            "ok" => false,
            "mensaje" => "El ID debe ser un número válido"
        ]);
    }

    $id = (int) $_GET["id"];

    foreach ($videojuegos as $juego) {

        if (isset($juego["id"]) && (int) $juego["id"] === $id) {
            responder(200, [
                "ok" => true,
                "videojuego" => $juego
            ]);
        }
    }

    responder(404, [
        "ok" => false,
        "mensaje" => "Videojuego no encontrado"
    ]);
}



if ($metodo === "POST") {

    $entrada = file_get_contents("php://input");

    if ($entrada === false || trim($entrada) === "") {
        responder(400, [
            "ok" => false,
            "mensaje" => "No se recibieron datos"
        ]);
    }

    $datos = json_decode($entrada, true);

    if (json_last_error() !== JSON_ERROR_NONE || !is_array($datos)) {
        responder(400, [
            "ok" => false,
            "mensaje" => "El formato JSON enviado no es válido"
        ]);
    }

    if (
        !isset($datos["nombre"], $datos["plataforma"], $datos["precio"]) ||
        !is_string($datos["nombre"]) ||
        !is_string($datos["plataforma"]) ||
        trim($datos["nombre"]) === "" ||
        trim($datos["plataforma"]) === "" ||
        !is_numeric($datos["precio"]) ||
        (float) $datos["precio"] <= 0
    ) {
        responder(400, [
            "ok" => false,
            "mensaje" => "Debes completar los tres campos correctamente"
        ]);
    }

    $ids = array_column($videojuegos, "id");
    $nuevoId = empty($ids) ? 1 : max($ids) + 1;

    $nuevoJuego = [
        "id" => $nuevoId,
        "nombre" => trim($datos["nombre"]),
        "plataforma" => trim($datos["plataforma"]),
        "precio" => (float) $datos["precio"]
    ];

    $videojuegos[] = $nuevoJuego;

    if (!guardarVideojuegos($archivo, $videojuegos)) {
        responder(500, [
            "ok" => false,
            "mensaje" => "No se pudo guardar el videojuego"
        ]);
    }

    responder(201, [
        "ok" => true,
        "mensaje" => "Videojuego registrado correctamente",
        "videojuego" => $nuevoJuego
    ]);
}

?>
