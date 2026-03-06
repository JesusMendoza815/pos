<?php
include "productos.php";
$busqueda = $_GET["campo_buscar"];
$resultado = "";
if ($busqueda !== '') {
  foreach ($productos as $p) {
    if ($busqueda == $p) {
      $resultado = $p;
    }
  }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Resultados</title>
</head>

<body>
  <h3>Resultados para <?php echo $busqueda ?></h3>
  <?php
  if (!empty($resultado)) {
    echo $resultado . ' fue encontrado con éxito';
  ?>
  <?php
  } else {
  ?>
  <?php
    echo $resultado . ' NO ENCONTRADO';
  }
  ?>
</body>

</html>