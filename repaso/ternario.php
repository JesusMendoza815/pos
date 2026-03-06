<?php
  $edad = rand(1,40);
  $mensaje = $edad >= 18 ? "Es mayor" : "Es menor" ;
  echo $edad."  ".$mensaje;