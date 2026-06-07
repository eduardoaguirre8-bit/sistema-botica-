<?php

$conexion = mysqli_connect(
    "localhost",
    "root",
    "",
    "botica"
);

if(!$conexion){
    die("Error de conexión");
}

?>