<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proveedores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="contenedormenu">
    <a href="proveedor.php?opcion=1"> Listado</a>
    <a href="proveedor.php?opcion=2"> Nuevo</a>
    <a href="proveedor.php?opcion=3"> Editar</a>
    <a href="proveedor.php?opcion=4">Eliminar</a>
</div>

<div class="contenedor">
<h2> Proveedores</h2>

<?php
require_once "conexion.php";

if (isset($_POST['btnguardar'])) {
    $id  = $_POST['id_proveedor'];
    $nom = $_POST['nombre'];
    $tel = $_POST['telefono'];
    $dir = $_POST['direccion'];
    $sql = "INSERT INTO proveedor (id_proveedor,nombre,telefono,direccion) VALUES (:id,:nom,:tel,:dir)";
    $stmt = $cn->prepare($sql);
    $stmt->bindParam(':id',$id); $stmt->bindParam(':nom',$nom);
    $stmt->bindParam(':tel',$tel); $stmt->bindParam(':dir',$dir);
    echo $stmt->execute() ? '<div class="alerta-ok"> Proveedor guardado.</div>'
                          : '<div class="alerta-error"> Error al guardar.</div>';
}

if (isset($_POST['btnactualizar'])) {
    $id  = $_POST['id_proveedor'];
    $nom = $_POST['nombre'];
    $tel = $_POST['telefono'];
    $dir = $_POST['direccion'];
    $sql = "UPDATE proveedor SET nombre=:nom, telefono=:tel, direccion=:dir WHERE id_proveedor=:id";
    $stmt = $cn->prepare($sql);
    $stmt->bindParam(':id',$id); $stmt->bindParam(':nom',$nom);
    $stmt->bindParam(':tel',$tel); $stmt->bindParam(':dir',$dir);
    echo $stmt->execute() ? '<div class="alerta-ok"> Proveedor actualizado.</div>'
                          : '<div class="alerta-error">Error al actualizar.</div>';
}

if (isset($_GET['id'])) {
    $_SESSION['cod'] = $_GET['id'];
    mostrar($_GET['id'], $cn);
}

if (isset($_GET['opcion'])) {
    $op = $_GET['opcion'];
    if ($op=="1") listado($cn);
    if ($op=="2") nuevo();
    if ($op=="3") editar($_SESSION['cod'] ?? null, $cn);
    if ($op=="4") eliminar($_SESSION['cod'] ?? null, $cn);
}

function listado($cn) {
    $stmt = $cn->query("SELECT * FROM proveedor ORDER BY id_proveedor");
    echo '<table class="tabla-listado">
            <thead><tr><th>ID</th><th>Nombre</th><th>Teléfono</th><th>Dirección</th><th>Acción</th></tr></thead><tbody>';
    while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo '<tr>
                <td>'.$r['id_proveedor'].'</td><td>'.$r['nombre'].'</td>
                <td>'.$r['telefono'].'</td><td>'.$r['direccion'].'</td>
                <td><a href="proveedor.php?id='.$r['id_proveedor'].'" class="btn btn-sm btn-outline-success btn-accion">Seleccionar</a></td>
              </tr>';
    }
    echo '</tbody></table>';
}

function mostrar($id, $cn) {
    $stmt = $cn->prepare("SELECT * FROM proveedor WHERE id_proveedor=:id");
    $stmt->bindParam(':id',$id); $stmt->execute();
    $r = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($r) echo '<div class="formulario">
        <p><strong>ID:</strong> '.$r['id_proveedor'].'</p>
        <p><strong>Nombre:</strong> '.$r['nombre'].'</p>
        <p><strong>Teléfono:</strong> '.$r['telefono'].'</p>
        <p><strong>Dirección:</strong> '.$r['direccion'].'</p></div>';
}

function nuevo() {
    echo '<div class="formulario"><form action="proveedor.php" method="post">
        <div class="mb-3"><label>ID Proveedor</label>
            <input class="form-control" type="number" name="id_proveedor" required></div>
        <div class="mb-3"><label>Nombre</label>
            <input class="form-control" type="text" name="nombre" required></div>
        <div class="mb-3"><label>Teléfono</label>
            <input class="form-control" type="text" name="telefono"></div>
        <div class="mb-3"><label>Dirección</label>
            <input class="form-control" type="text" name="direccion"></div>
        <input name="btnguardar" class="btn btn-success w-100" type="submit" value="Guardar">
    </form></div>';
}

function editar($id, $cn) {
    if (!$id) { echo '<div class="alerta-error">Primero selecciona un proveedor desde el Listado.</div>'; return; }
    $stmt = $cn->prepare("SELECT * FROM proveedor WHERE id_proveedor=:id");
    $stmt->bindParam(':id',$id); $stmt->execute();
    $r = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$r) { echo '<div class="alerta-error">No encontrado.</div>'; return; }
    echo '<div class="formulario"><form action="proveedor.php" method="post">
        <div class="mb-3"><label>ID Proveedor</label>
            <input class="form-control" type="number" name="id_proveedor" value="'.$r['id_proveedor'].'" readonly></div>
        <div class="mb-3"><label>Nombre</label>
            <input class="form-control" type="text" name="nombre" value="'.$r['nombre'].'" required></div>
        <div class="mb-3"><label>Teléfono</label>
            <input class="form-control" type="text" name="telefono" value="'.$r['telefono'].'"></div>
        <div class="mb-3"><label>Dirección</label>
            <input class="form-control" type="text" name="direccion" value="'.$r['direccion'].'"></div>
        <input name="btnactualizar" class="btn btn-warning w-100" type="submit" value="Actualizar">
    </form></div>';
}

function eliminar($id, $cn) {
    if (!$id) { echo '<div class="alerta-error">Primero selecciona un proveedor desde el Listado.</div>'; return; }
    try {
        $stmt = $cn->prepare("DELETE FROM proveedor WHERE id_proveedor=:id");
        $stmt->bindParam(':id',$id); $stmt->execute();
        echo '<div class="alerta-ok"> Proveedor eliminado.</div>';
        session_unset();
    } catch (Exception $e) {
        echo '<div class="alerta-error">No se puede eliminar: tiene medicamentos relacionados.</div>';
    }
}
?>
</div>
</body>
</html>

