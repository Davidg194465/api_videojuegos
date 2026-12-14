
<?php

header("Content-Type: application/json; charset=UTF-8");


$archivo = "videojuego.json";


function cargarVideojuegos($archivo) {

    if (!file_exists($archivo)) {
        file_put_contents($archivo, "[]");
    }

    $contenido = file_get_contents($archivo);
    $videojuegos = json_decode($contenido, true);

    return is_array($videojuegos) ? $videojuegos : [];
}


function guardarVideojuegos($archivo, $videojuegos) {

    $contenido = json_encode(
        $videojuegos,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    );

    return file_put_contents($archivo, $contenido, LOCK_EX) !== false;
}

$metodo = $_SERVER["REQUEST_METHOD"];

$videojuegos = cargarVideojuegos($archivo);



if ($metodo === "GET") {

    $id = isset($_GET["id"]) ? (int) $_GET["id"] : null;

    if ($id === null) {
        echo json_encode($videojuegos);
        exit;
    }

    foreach ($videojuegos as $juego) {

        if ($juego["id"] === $id) {

            echo json_encode([
                "ok" => true,
                "videojuego" => $juego
            ]);

            exit;
        }
    }

    http_response_code(404);

    echo json_encode([
        "ok" => false,
        "mensaje" => "Videojuego no encontrado"
    ]);

    exit;
}



if ($metodo === "POST") {

    $entrada = file_get_contents("php://input");
    $datos = json_decode($entrada, true);

    if (
        !is_array($datos) ||
        !isset($datos["nombre"], $datos["plataforma"], $datos["precio"]) ||
        !is_string($datos["nombre"]) ||
        !is_string($datos["plataforma"]) ||
        trim($datos["nombre"]) === "" ||
        trim($datos["plataforma"]) === "" ||
        !is_numeric($datos["precio"]) ||
        (float) $datos["precio"] <= 0
    ) {

        http_response_code(400);

        echo json_encode([
            "ok" => false,
            "mensaje" => "Debes completar los tres campos correctamente"
        ]);

        exit;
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

        http_response_code(500);

        echo json_encode([
            "ok" => false,
            "mensaje" => "No se pudo guardar el videojuego"
        ]);

        exit;
    }

    http_response_code(201);

    echo json_encode([
        "ok" => true,
        "mensaje" => "Videojuego registrado correctamente",
        "videojuego" => $nuevoJuego
    ]);

    exit;
}



http_response_code(405);

echo json_encode([
    "ok" => false,
    "mensaje" => "Método no permitido"
]);

?>
