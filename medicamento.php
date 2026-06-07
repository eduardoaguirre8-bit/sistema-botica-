<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Medicamentos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="contenedormenu">
    <a href="medicamento.php?opcion=1">Listado</a>
    <a href="medicamento.php?opcion=2">Nuevo</a>
    <a href="medicamento.php?opcion=3">Editar</a>
    <a href="medicamento.php?opcion=4">Eliminar</a>
</div>

<div class="contenedor">
<h2> Medicamentos</h2>

<?php
require_once "conexion.php";

if (isset($_POST['btnguardar'])) {
    $id   = $_POST['id_medicamento'];
    $nom  = $_POST['nombre'];
    $desc = $_POST['descripcion'];
    $pre  = $_POST['precio'];
    $sto  = $_POST['stock'];
    $fven = $_POST['fecha_vencimiento'];
    $idp  = $_POST['id_proveedor'];
    $sql  = "INSERT INTO medicamento (id_medicamento,nombre,descripcion,precio,stock,fecha_vencimiento,id_proveedor)
             VALUES (:id,:nom,:desc,:pre,:sto,:fven,:idp)";
    $stmt = $cn->prepare($sql);
    $stmt->bindParam(':id',$id);   $stmt->bindParam(':nom',$nom);
    $stmt->bindParam(':desc',$desc); $stmt->bindParam(':pre',$pre);
    $stmt->bindParam(':sto',$sto);  $stmt->bindParam(':fven',$fven);
    $stmt->bindParam(':idp',$idp);
    echo $stmt->execute() ? '<div class="alerta-ok">✅ Medicamento guardado.</div>'
                          : '<div class="alerta-error">❌ Error al guardar.</div>';
}

if (isset($_POST['btnactualizar'])) {
    $id   = $_POST['id_medicamento'];
    $nom  = $_POST['nombre'];
    $desc = $_POST['descripcion'];
    $pre  = $_POST['precio'];
    $sto  = $_POST['stock'];
    $fven = $_POST['fecha_vencimiento'];
    $idp  = $_POST['id_proveedor'];
    $sql  = "UPDATE medicamento SET nombre=:nom, descripcion=:desc, precio=:pre,
             stock=:sto, fecha_vencimiento=:fven, id_proveedor=:idp WHERE id_medicamento=:id";
    $stmt = $cn->prepare($sql);
    $stmt->bindParam(':id',$id);   $stmt->bindParam(':nom',$nom);
    $stmt->bindParam(':desc',$desc); $stmt->bindParam(':pre',$pre);
    $stmt->bindParam(':sto',$sto);  $stmt->bindParam(':fven',$fven);
    $stmt->bindParam(':idp',$idp);
    echo $stmt->execute() ? '<div class="alerta-ok">✅ Medicamento actualizado.</div>'
                          : '<div class="alerta-error">❌ Error al actualizar.</div>';
}

if (isset($_GET['id'])) {
    $_SESSION['cod'] = $_GET['id'];
    mostrar($_GET['id'], $cn);
}

if (isset($_GET['opcion'])) {
    $op = $_GET['opcion'];
    if ($op=="1") listado($cn);
    if ($op=="2") nuevo($cn);
    if ($op=="3") editar($_SESSION['cod'] ?? null, $cn);
    if ($op=="4") eliminar($_SESSION['cod'] ?? null, $cn);
}

function listado($cn) {
    $stmt = $cn->query("SELECT m.*, p.nombre AS proveedor_nombre
                        FROM medicamento m
                        LEFT JOIN proveedor p ON m.id_proveedor = p.id_proveedor
                        ORDER BY m.id_medicamento");
    echo '<table class="tabla-listado">
            <thead><tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Stock</th><th>Vencimiento</th><th>Proveedor</th><th>Acción</th></tr></thead><tbody>';
    while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $alerta = (strtotime($r['fecha_vencimiento']) < time()) ? ' style="color:red;"' : '';
        echo '<tr>
                <td>'.$r['id_medicamento'].'</td>
                <td>'.$r['nombre'].'</td>
                <td>S/ '.number_format($r['precio'],2).'</td>
                <td>'.$r['stock'].'</td>
                <td'.$alerta.'>'.$r['fecha_vencimiento'].'</td>
                <td>'.$r['proveedor_nombre'].'</td>
                <td><a href="medicamento.php?id='.$r['id_medicamento'].'" class="btn btn-sm btn-outline-success btn-accion">Seleccionar</a></td>
              </tr>';
    }
    echo '</tbody></table>';
}

function mostrar($id, $cn) {
    $stmt = $cn->prepare("SELECT * FROM medicamento WHERE id_medicamento=:id");
    $stmt->bindParam(':id',$id); $stmt->execute();
    $r = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($r) echo '<div class="formulario">
        <p><strong>ID:</strong> '.$r['id_medicamento'].'</p>
        <p><strong>Nombre:</strong> '.$r['nombre'].'</p>
        <p><strong>Descripción:</strong> '.$r['descripcion'].'</p>
        <p><strong>Precio:</strong> S/ '.$r['precio'].'</p>
        <p><strong>Stock:</strong> '.$r['stock'].'</p>
        <p><strong>Vencimiento:</strong> '.$r['fecha_vencimiento'].'</p></div>';
}

function selectProveedores($cn, $seleccionado = null) {
    $stmt = $cn->query("SELECT * FROM proveedor ORDER BY nombre");
    $html = '<select class="form-control" name="id_proveedor">';
    while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $sel = ($r['id_proveedor'] == $seleccionado) ? 'selected' : '';
        $html .= '<option value="'.$r['id_proveedor'].'" '.$sel.'>'.$r['nombre'].'</option>';
    }
    $html .= '</select>';
    return $html;
}

function nuevo($cn) {
    echo '<div class="formulario"><form action="medicamento.php" method="post">
        <div class="mb-3"><label>ID Medicamento</label>
            <input class="form-control" type="number" name="id_medicamento" required></div>
        <div class="mb-3"><label>Nombre</label>
            <input class="form-control" type="text" name="nombre" required></div>
        <div class="mb-3"><label>Descripción</label>
            <input class="form-control" type="text" name="descripcion"></div>
        <div class="mb-3"><label>Precio (S/)</label>
            <input class="form-control" type="number" step="0.01" name="precio" required></div>
        <div class="mb-3"><label>Stock</label>
            <input class="form-control" type="number" name="stock" required></div>
        <div class="mb-3"><label>Fecha Vencimiento</label>
            <input class="form-control" type="date" name="fecha_vencimiento"></div>
        <div class="mb-3"><label>Proveedor</label>'.selectProveedores($cn).'</div>
        <input name="btnguardar" class="btn btn-success w-100" type="submit" value="💾 Guardar">
    </form></div>';
}

function editar($id, $cn) {
    if (!$id) { echo '<div class="alerta-error">Primero selecciona un medicamento desde el Listado.</div>'; return; }
    $stmt = $cn->prepare("SELECT * FROM medicamento WHERE id_medicamento=:id");
    $stmt->bindParam(':id',$id); $stmt->execute();
    $r = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$r) { echo '<div class="alerta-error">No encontrado.</div>'; return; }
    echo '<div class="formulario"><form action="medicamento.php" method="post">
        <div class="mb-3"><label>ID Medicamento</label>
            <input class="form-control" type="number" name="id_medicamento" value="'.$r['id_medicamento'].'" readonly></div>
        <div class="mb-3"><label>Nombre</label>
            <input class="form-control" type="text" name="nombre" value="'.$r['nombre'].'" required></div>
        <div class="mb-3"><label>Descripción</label>
            <input class="form-control" type="text" name="descripcion" value="'.$r['descripcion'].'"></div>
        <div class="mb-3"><label>Precio (S/)</label>
            <input class="form-control" type="number" step="0.01" name="precio" value="'.$r['precio'].'" required></div>
        <div class="mb-3"><label>Stock</label>
            <input class="form-control" type="number" name="stock" value="'.$r['stock'].'" required></div>
        <div class="mb-3"><label>Fecha Vencimiento</label>
            <input class="form-control" type="date" name="fecha_vencimiento" value="'.$r['fecha_vencimiento'].'"></div>
        <div class="mb-3"><label>Proveedor</label>'.selectProveedores($cn, $r['id_proveedor']).'</div>
        <input name="btnactualizar" class="btn btn-warning w-100" type="submit" value="🔄 Actualizar">
    </form></div>';
}

function eliminar($id, $cn) {
    if (!$id) { echo '<div class="alerta-error">Primero selecciona un medicamento desde el Listado.</div>'; return; }
    try {
        $stmt = $cn->prepare("DELETE FROM medicamento WHERE id_medicamento=:id");
        $stmt->bindParam(':id',$id); $stmt->execute();
        echo '<div class="alerta-ok"> Medicamento eliminado.</div>';
        session_unset();
    } catch (Exception $e) {
        echo '<div class="alerta-error"> No se puede eliminar: tiene detalles de compra relacionados.</div>';
    }
}
?>
</div>
</body>
</html>
