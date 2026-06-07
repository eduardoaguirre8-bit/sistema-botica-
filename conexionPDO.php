<?php
$user = "root";
$clave = "";
$cn = new PDO(
    "mysql:host=localhost;dbname=botica;charset=utf8",
    $user,
    $clave
);

$cn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>