<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Clientes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<!-- MENÚ OPCIONES -->
<div class="contenedormenu">
    <a href="cliente.php?opcion=1"> Listado</a>
    <a href="cliente.php?opcion=2"> Nuevo</a>
    <a href="cliente.php?opcion=3"> Editar</a>
    <a href="cliente.php?opcion=4">Eliminar</a>
</div>

<div class="contenedor">
<h2> Clientes</h2>

<?php
require_once "conexion.php";

/* ── GUARDAR ── */
if (isset($_POST['btnguardar'])) {
    $id  = $_POST['id_cliente'];
    $nom = $_POST['nombres'];
    $ape = $_POST['apellidos'];
    $tel = $_POST['telefono'];
    $sql = "INSERT INTO cliente (id_cliente,nombres,apellidos,telefono) VALUES (:id,:nom,:ape,:tel)";
    $stmt = $cn->prepare($sql);
    $stmt->bindParam(':id', $id); $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':ape', $ape); $stmt->bindParam(':tel', $tel);
    echo $stmt->execute() ? '<div class="alerta-ok">Cliente guardado correctamente.</div>'
                          : '<div class="alerta-error">Error al guardar.</div>';
}

/* ── ACTUALIZAR ── */
if (isset($_POST['btnactualizar'])) {
    $id  = $_POST['id_cliente'];
    $nom = $_POST['nombres'];
    $ape = $_POST['apellidos'];
    $tel = $_POST['telefono'];
    $sql = "UPDATE cliente SET nombres=:nom, apellidos=:ape, telefono=:tel WHERE id_cliente=:id";
    $stmt = $cn->prepare($sql);
    $stmt->bindParam(':id', $id); $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':ape', $ape); $stmt->bindParam(':tel', $tel);
    echo $stmt->execute() ? '<div class="alerta-ok"> Cliente actualizado.</div>'
                          : '<div class="alerta-error"> Error al actualizar.</div>';
}

/* ── SELECCIONAR ── */
if (isset($_GET['id'])) {
    $_SESSION['cod'] = $_GET['id'];
    mostrar($_GET['id'], $cn);
}

/* ── OPCIONES ── */
if (isset($_GET['opcion'])) {
    $op = $_GET['opcion'];
    if ($op == "1") listado($cn);
    if ($op == "2") nuevo();
    if ($op == "3") editar($_SESSION['cod'] ?? null, $cn);
    if ($op == "4") eliminar($_SESSION['cod'] ?? null, $cn);
}



function listado($cn) {
    $stmt = $cn->query("SELECT * FROM cliente ORDER BY id_cliente");
    echo '<table class="tabla-listado">
            <thead><tr><th>ID</th><th>Nombres</th><th>Apellidos</th><th>Teléfono</th><th>Acción</th></tr></thead><tbody>';
    while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo '<tr>
                <td>'.$r['id_cliente'].'</td>
                <td>'.$r['nombres'].'</td>
                <td>'.$r['apellidos'].'</td>
                <td>'.$r['telefono'].'</td>
                <td><a href="cliente.php?id='.$r['id_cliente'].'" class="btn btn-sm btn-outline-success btn-accion">Seleccionar</a></td>
              </tr>';
    }
    echo '</tbody></table>';
}

function mostrar($id, $cn) {
    $stmt = $cn->prepare("SELECT * FROM cliente WHERE id_cliente=:id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $r = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($r) {
        echo '<div class="formulario">
                <p><strong>ID:</strong> '.$r['id_cliente'].'</p>
                <p><strong>Nombres:</strong> '.$r['nombres'].'</p>
                <p><strong>Apellidos:</strong> '.$r['apellidos'].'</p>
                <p><strong>Teléfono:</strong> '.$r['telefono'].'</p>
              </div>';
    }
}

function nuevo() {
    echo '
    <div class="formulario">
    <form action="cliente.php" method="post">
        <div class="mb-3"><label>ID Cliente</label>
            <input class="form-control" type="number" name="id_cliente" required></div>
        <div class="mb-3"><label>Nombres</label>
            <input class="form-control" type="text" name="nombres" required></div>
        <div class="mb-3"><label>Apellidos</label>
            <input class="form-control" type="text" name="apellidos" required></div>
        <div class="mb-3"><label>Teléfono</label>
            <input class="form-control" type="text" name="telefono"></div>
        <input name="btnguardar" class="btn btn-success w-100" type="submit" value="Guardar">
    </form></div>';
}

function editar($id, $cn) {
    if (!$id) { echo '<div class="alerta-error">Primero selecciona un cliente desde el Listado.</div>'; return; }
    $stmt = $cn->prepare("SELECT * FROM cliente WHERE id_cliente=:id");
    $stmt->bindParam(':id', $id); $stmt->execute();
    $r = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$r) { echo '<div class="alerta-error">Cliente no encontrado.</div>'; return; }
    echo '
    <div class="formulario">
    <form action="cliente.php" method="post">
        <div class="mb-3"><label>ID Cliente</label>
            <input class="form-control" type="number" name="id_cliente" value="'.$r['id_cliente'].'" readonly></div>
        <div class="mb-3"><label>Nombres</label>
            <input class="form-control" type="text" name="nombres" value="'.$r['nombres'].'" required></div>
        <div class="mb-3"><label>Apellidos</label>
            <input class="form-control" type="text" name="apellidos" value="'.$r['apellidos'].'" required></div>
        <div class="mb-3"><label>Teléfono</label>
            <input class="form-control" type="text" name="telefono" value="'.$r['telefono'].'"></div>
        <input name="btnactualizar" class="btn btn-warning w-100" type="submit" value="Actualizar">
    </form></div>';
}

function eliminar($id, $cn) {
    if (!$id) { echo '<div class="alerta-error">Primero selecciona un cliente desde el Listado.</div>'; return; }
    try {
        $stmt = $cn->prepare("DELETE FROM cliente WHERE id_cliente=:id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        echo '<div class="alerta-ok"> Cliente eliminado.</div>';
        session_unset();
    } catch (Exception $e) {
        echo '<div class="alerta-error">No se puede eliminar: el cliente tiene registros relacionados.</div>';
    }
}
?>
</div>
</body>
</html>
