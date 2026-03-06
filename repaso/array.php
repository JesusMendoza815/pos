<?php

$indexado = ["Juan", 5, 5.5, ["Hola"]];
// Agregar objeto al final del objeto
$indexado[] = "Pedro";

echo $indexado[3][0]."<br>";

$asociativo = [
  "nombre" => "Jesus",
  "lastname" => "Mendoza",
  "edad"=> 25,
];
echo $asociativo["nombre"].$asociativo["lastname"].$asociativo["edad"];