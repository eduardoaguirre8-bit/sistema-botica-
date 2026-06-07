<?php
$host = "localhost";
$bd   = "botica";
$user = "root";
$clave = "";

try {
    $cn = new PDO("mysql:host=$host;dbname=$bd;charset=utf8", $user, $clave);
    $cn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>


