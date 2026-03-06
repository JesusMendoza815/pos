<?php
$estacion = random_int(1, 4);
switch ($estacion) {
  case 1:
    echo "$estacion - Es OTOÑO, el clima será rico";
    break;
  case 2:
    echo "$estacion - Es INVIERNO, caerá nieve y hará mucho frío";
    break;
  case 3:
    echo "$estacion - Es VERANO, hará calor";
    break;
  case 4:
    echo "$estacion - Es PRIMAVERA, el clima será cálido";
    break;

  default:
    echo "ALGO SALIÓ MAL";
    break;
}
