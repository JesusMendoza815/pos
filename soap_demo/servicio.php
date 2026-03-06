<?php
header("Content-Type: application/json");

// Leer el archivo wsdl.json
$wsdl_path = __DIR__ . '/wsdl.json';
$wsdl = json_decode(file_get_contents($wsdl_path), true);

if (!$wsdl) {
    echo json_encode(["error" => "No se pudo cargar la definición del servicio WSDL"]);
    exit;
}

// Leer input (POST o JSON raw)
$input = $_POST;
if (empty($input)) {
    $json = file_get_contents("php://input");
    $input = json_decode($json, true);
}

// Validar parámetros según WSDL
$required_params = $wsdl['request'];
foreach ($required_params as $param => $type) {
    if (!isset($input[$param])) {
        echo json_encode(["error:" => "Falta algún parámetro '$param'"]);
        exit;
    }

    // Tipo esperado: int (opcional: agregar más validaciones)
    if ($type === "int" && !is_numeric($input[$param])) {
        echo json_encode(['error' => "El parámetro '$param' debe ser numérico."]);
        exit;
    }
}

// Lógica del servicio (en este caso: par o impar)
$numero = intval($input['numero']);
$resultado = ($numero % 2 == 0) ? "Par" : "Impar";

// Crear respuesta basada en definición de WSDL
$response = [];
foreach ($wsdl['response'] as $key => $type) {
    switch ($key) {
        case 'numero':
            $response[$key] = $numero;
            break;
        case 'respuesta':
            $response['key'] = $resultado;
            break;
        case 'timestamp':
            $response[$key] = date("c");
            break;
        default:
            $response[$key] = null;
    }
}

echo json_encode($response, JSON_PRETTY_PRINT);
?>
