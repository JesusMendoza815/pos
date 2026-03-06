<?php
// Establece que la respuesta será en formato JSON
header("Content-Type: application/json");

// Captura el método HTTP (GET, POST, PUT o DELETE)
$method = $_SERVER["REQUEST_METHOD"];

// Ruta del archivo JSON que actúa como base de datos
$dataFile = "data.json";

// Lee y decodifica el contenido del archivo JSON como un array asociativo
$data = json_decode(file_get_contents($dataFile), true);

// ==============================
// MÉTODO GET - Leer todos los registros
// ==============================
if ($method === 'GET') {
    // Devuelve todos los registros en formato JSON
    echo json_encode($data);
    exit;
}

// ==============================
// MÉTODO POST - Crear un nuevo registro
// ==============================
if ($method === 'POST') {
    // Lee y decodifica los datos enviados en el cuerpo de la solicitud
    $input = json_decode(file_get_contents("php://input"), true);

    // Asigna un nuevo ID secuencial basado en el último ID existente
    $input['id'] = end($data)['id'] + 1;

    // Agrega el nuevo registro al array de datos
    $data[] = $input;

    // Guarda los datos actualizados nuevamente en el archivo JSON
    file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT));

    // Devuelve un mensaje de éxito con el nuevo registro creado
    echo json_encode(["mensaje" => "creado", "persona"=> $input]);
    exit;
}

// ==============================
// MÉTODO PUT - Actualizar un registro existente
// ==============================
if ($method === 'PUT') {
    // Lee los datos enviados en la solicitud PUT
    $input = json_decode(file_get_contents("php://input"), true);

    // Recorre cada persona para encontrar la que coincida por ID
    foreach ($data as &$persona) {
        if ($persona["id"] == $input["id"]){
            // Actualiza los campos `nombre` y `email` con los nuevos valores
            $persona['nombre'] = $input["nombre"];
            $persona['email'] = $input["email"];
        }
    }

    // Guarda los datos modificados en el archivo JSON
    file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT));

    // Devuelve un mensaje indicando que la actualización fue exitosa
    echo json_encode(["mensaje" => "Actualizado"]);
    exit;
}

// ==============================
// MÉTODO DELETE - Eliminar un registro existente
// ==============================
if ($method === 'DELETE') {
    // Lee el cuerpo de la solicitud DELETE
    $input = json_decode(file_get_contents("php://input"), true);

    // Filtra el array quitando el registro cuyo ID coincide
    $data = array_filter($data, fn($persona) => $persona["id"] != $input["id"]);

    // Reindexa el array (para que los índices no queden desordenados)
    file_put_contents($dataFile, json_encode(array_values($data), JSON_PRETTY_PRINT));

    // Devuelve un mensaje indicando que fue eliminado
    echo json_encode(["mensaje" => "Eliminado"]);
    exit;
}