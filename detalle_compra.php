<?php
require_once "conexion.php";
$id = $_GET['id'] ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle de Compra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<div class="contenedor">
<h2>Detalle de Compra #<?php echo $id; ?></h2>
<?php
if ($id) {
    // Cabecera compra
    $stmt = $cn->prepare("SELECT c.*, cl.nombres, cl.apellidos, t.nombres AS tnombres, t.apellidos AS tapellidos,
                          b.numero AS boleta
                          FROM compra c
                          LEFT JOIN cliente cl ON c.id_cliente=cl.id_cliente
                          LEFT JOIN trabajador t ON c.id_trabajador=t.id_trabajador
                          LEFT JOIN boleta b ON b.id_compra=c.id_compra
                          WHERE c.id_compra=:id");
    $stmt->bindParam(':id',$id); $stmt->execute();
    $cab = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($cab) {
        echo '<div class="formulario mb-4">
            <p><strong>Boleta:</strong> '.$cab['boleta'].'</p>
            <p><strong>Fecha:</strong> '.$cab['fecha'].'</p>
            <p><strong>Cliente:</strong> '.$cab['apellidos'].', '.$cab['nombres'].'</p>
            <p><strong>Atendido por:</strong> '.$cab['tapellidos'].', '.$cab['tnombres'].'</p>
            <p><strong>Total:</strong> S/ '.number_format($cab['total'],2).'</p>
        </div>';
    }

    // Detalles
    $stmt2 = $cn->prepare("SELECT d.*, m.nombre FROM detalle_compra d
                           LEFT JOIN medicamento m ON d.id_medicamento=m.id_medicamento
                           WHERE d.id_compra=:id");
    $stmt2->bindParam(':id',$id); $stmt2->execute();
    echo '<table class="tabla-listado">
        <thead><tr><th>Medicamento</th><th>Cantidad</th><th>Precio Unit.</th><th>Subtotal</th></tr></thead><tbody>';
    while ($r = $stmt2->fetch(PDO::FETCH_ASSOC)) {
        echo '<tr>
            <td>'.$r['nombre'].'</td>
            <td>'.$r['cantidad'].'</td>
            <td>S/ '.number_format($r['precio_unitario'],2).'</td>
            <td>S/ '.number_format($r['subtotal'],2).'</td>
        </tr>';
    }
    echo '</tbody></table>';
}
?>
<div style="margin-top:20px;">
    <a href="compra.php?opcion=listado" class="btn btn-outline-success">← Volver a Compras</a>
</div>
</div>
</body>
</html>
