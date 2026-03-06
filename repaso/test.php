<?php

$url = "https://rickandmortyapi.com/api/character";

$response = file_get_contents($url);
$data = json_decode($response, true);
// print_r($data);

foreach ($data["results"] as $character) {
  echo $character["name"]."<br>";
}

// $response = file_get_contents($url);

// $data = json_decode($response, true);

// // Mostrar el nombre de los personajes
// foreach ($data['results'] as $character) {
//     echo $character['name'] . "<br>";
// }