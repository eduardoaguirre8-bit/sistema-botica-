<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consultas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<div class="contenedor">
<?php
require_once "conexion.php";
$tipo = $_GET['tipo'] ?? null;

if (!$tipo) {
    echo '<p style="color:#888;">Selecciona una consulta del menú lateral.</p>';
    exit;
}

$consultas = [
    1 => ['titulo' => 'Medicamentos por Proveedor',
          'sql'    => "SELECT m.nombre AS medicamento, m.precio, m.stock, p.nombre AS proveedor, p.telefono
                       FROM medicamento m JOIN proveedor p ON m.id_proveedor=p.id_proveedor
                       ORDER BY p.nombre, m.nombre",
          'cols'   => ['Medicamento','Precio','Stock','Proveedor','Teléfono Prov.']],

    2 => ['titulo' => ' Medicamentos con Stock Bajo (< 50)',
          'sql'    => "SELECT nombre, descripcion, precio, stock FROM medicamento WHERE stock < 50 ORDER BY stock",
          'cols'   => ['Nombre','Descripción','Precio','Stock']],

    3 => ['titulo' => 'Medicamentos por Vencer (próximos 2 años)',
          'sql'    => "SELECT nombre, stock, fecha_vencimiento FROM medicamento
                       WHERE fecha_vencimiento <= DATE_ADD(CURDATE(), INTERVAL 2 YEAR)
                       ORDER BY fecha_vencimiento",
          'cols'   => ['Nombre','Stock','Fecha Vencimiento']],

    4 => ['titulo' => 'Compras con Cliente y Trabajador',
          'sql'    => "SELECT c.id_compra, c.fecha,
                              CONCAT(cl.apellidos,', ',cl.nombres) AS cliente,
                              CONCAT(t.apellidos,', ',t.nombres) AS trabajador,
                              c.total, b.numero AS boleta
                       FROM compra c
                       LEFT JOIN cliente cl ON c.id_cliente=cl.id_cliente
                       LEFT JOIN trabajador t ON c.id_trabajador=t.id_trabajador
                       LEFT JOIN boleta b ON b.id_compra=c.id_compra
                       ORDER BY c.fecha DESC",
          'cols'   => ['ID','Fecha','Cliente','Trabajador','Total','Boleta']],

    5 => ['titulo' => 'Total Vendido por Medicamento',
          'sql'    => "SELECT m.nombre, SUM(d.cantidad) AS unidades_vendidas,
                              SUM(d.subtotal) AS total_ingresos
                       FROM detalle_compra d JOIN medicamento m ON d.id_medicamento=m.id_medicamento
                       GROUP BY m.id_medicamento, m.nombre
                       ORDER BY total_ingresos DESC",
          'cols'   => ['Medicamento','Unidades Vendidas','Total Ingresos (S/)']],
];

if (!isset($consultas[$tipo])) { echo '<div class="alerta-error">Consulta no válida.</div>'; exit; }

$q = $consultas[$tipo];
echo '<h2>'.$q['titulo'].'</h2>';

$stmt = $cn->query($q['sql']);
$rows = $stmt->fetchAll(PDO::FETCH_NUM);

echo '<table class="tabla-listado"><thead><tr>';
foreach ($q['cols'] as $col) echo '<th>'.$col.'</th>';
echo '</tr></thead><tbody>';

if (count($rows) === 0) {
    echo '<tr><td colspan="'.count($q['cols']).'" style="text-align:center;color:#888;">Sin resultados.</td></tr>';
} else {
    foreach ($rows as $r) {
        echo '<tr>';
        foreach ($r as $v) echo '<td>'.htmlspecialchars($v ?? '').'</td>';
        echo '</tr>';
    }
}
echo '</tbody></table>';
echo '<p style="color:#888;font-size:13px;margin-top:10px;">'.count($rows).' registro(s) encontrado(s).</p>';
?>
</div>
</body>
</html>
