<?php
session_start();
if (!isset($_SESSION["auth"])) {
  header("Location: index.php");
  exit();
}

include "productos.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel privado</title>
</head>
<body>
  <h1>Bienvenido al panel privado</h1>
  <h3>Has iniciado sesión como administrador</h3>
  <ul>
    <?php foreach($productos as $p){ ?>
    <?php echo "<li>".$p."</li>"?>
    <?php } ?>
  </ul>
  <p><a href="logout.php">Cerrar sesión</a></p>
</body>
</html>