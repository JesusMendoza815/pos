<?php
  session_start();
  $user = $_POST["user"];
  $password = $_POST["password"];

  if ($user == "admin" && $password === "1111") {
    $_SESSION["auth"] = true;
    header("Location: panel.php");
  } else {
    $_SESSION["auth"] = false;
    echo "Contraseña y usuario incorrectos";
    echo "<p><a href="."index.php".">Regresar</a></p>";
  }

