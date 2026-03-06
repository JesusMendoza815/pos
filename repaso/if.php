<?php

$edad;

for ($i = 0; $i < 15; $i++) {
  $edad = random_int(1, 90);
    echo "<br>";
  if ($edad < 18) {
    echo "$i.-Eres menor de edad con $edad años";
  } else if ($edad == 18) {
    echo "$i.-Justo eres mayor de edad con $edad años";
  } else if ($edad > 18 && $edad < 60) {
    echo "$i.-Eres un adulto con $edad años";
  } else {
    echo "$i.-Eres un adulto mayor con $edad años";
  }
}
