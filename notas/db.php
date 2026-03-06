<?php
  // Establecemos el formato de contenido
  //header("Content-Type: application/json");

  // Capturar el tipo de metodod HTTP
  $method = $_SERVER["REQUEST_METHOD"];

  // Ruta de nuestro json que usaremos para simular una DB
  $dataFile = "./data/data.json";

  // Leer y decodificar el archivo como un arreglo asociativo
  $data = json_decode(file_get_contents($dataFile), true);
?>