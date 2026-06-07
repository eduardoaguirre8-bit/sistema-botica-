<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Boletas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<div class="contenedormenu">
    <a href="boleta.php?opcion=1"> Listado</a>
</div>
<div class="contenedor">
<h2>Boletas</h2>
<?php
require_once "conexion.php";

if (isset($_GET['opcion']) && $_GET['opcion'] == "1") {
    $stmt = $cn->query("SELECT b.*, cl.nombres, cl.apellidos
                        FROM boleta b
                        LEFT JOIN compra c ON b.id_compra = c.id_compra
                        LEFT JOIN cliente cl ON c.id_cliente = cl.id_cliente
                        ORDER BY b.id_boleta DESC");
    echo '<table class="tabla-listado">
        <thead><tr><th>N° Boleta</th><th>Fecha</th><th>Cliente</th><th>Total</th><th>Compra</th></tr></thead><tbody>';
    while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo '<tr>
            <td>'.$r['numero'].'</td>
            <td>'.$r['fecha'].'</td>
            <td>'.$r['apellidos'].', '.$r['nombres'].'</td>
            <td>S/ '.number_format($r['total'],2).'</td>
            <td><a href="detalle_compra.php?id='.$r['id_compra'].'" class="btn btn-sm btn-outline-success btn-accion">Ver compra</a></td>
        </tr>';
    }
    echo '</tbody></table>';
}
?>
</div>
</body>
</html> 
