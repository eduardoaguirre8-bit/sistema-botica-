<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Trabajadores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="contenedormenu">
    <a href="trabajador.php?opcion=1"> Listado</a>
    <a href="trabajador.php?opcion=2"> Nuevo</a>
    <a href="trabajador.php?opcion=3"> Editar</a>
    <a href="trabajador.php?opcion=4"> Eliminar</a>
</div>

<div class="contenedor">
<h2>Trabajadores</h2>

<?php
require_once "conexion.php";

if (isset($_POST['btnguardar'])) {
    $id  = $_POST['id_trabajador'];
    $nom = $_POST['nombres'];
    $ape = $_POST['apellidos'];
    $car = $_POST['cargo'];
    $sql = "INSERT INTO trabajador (id_trabajador,nombres,apellidos,cargo) VALUES (:id,:nom,:ape,:car)";
    $stmt = $cn->prepare($sql);
    $stmt->bindParam(':id',$id); $stmt->bindParam(':nom',$nom);
    $stmt->bindParam(':ape',$ape); $stmt->bindParam(':car',$car);
    echo $stmt->execute() ? '<div class="alerta-ok">Trabajador guardado.</div>'
                          : '<div class="alerta-error"> Error al guardar.</div>';
}

if (isset($_POST['btnactualizar'])) {
    $id  = $_POST['id_trabajador'];
    $nom = $_POST['nombres'];
    $ape = $_POST['apellidos'];
    $car = $_POST['cargo'];
    $sql = "UPDATE trabajador SET nombres=:nom, apellidos=:ape, cargo=:car WHERE id_trabajador=:id";
    $stmt = $cn->prepare($sql);
    $stmt->bindParam(':id',$id); $stmt->bindParam(':nom',$nom);
    $stmt->bindParam(':ape',$ape); $stmt->bindParam(':car',$car);
    echo $stmt->execute() ? '<div class="alerta-ok"> Trabajador actualizado.</div>'
                          : '<div class="alerta-error"> Error al actualizar.</div>';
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
    $stmt = $cn->query("SELECT * FROM trabajador ORDER BY id_trabajador");
    echo '<table class="tabla-listado">
            <thead><tr><th>ID</th><th>Nombres</th><th>Apellidos</th><th>Cargo</th><th>Acción</th></tr></thead><tbody>';
    while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo '<tr>
                <td>'.$r['id_trabajador'].'</td><td>'.$r['nombres'].'</td>
                <td>'.$r['apellidos'].'</td><td>'.$r['cargo'].'</td>
                <td><a href="trabajador.php?id='.$r['id_trabajador'].'" class="btn btn-sm btn-outline-success btn-accion">Seleccionar</a></td>
              </tr>';
    }
    echo '</tbody></table>';
}

function mostrar($id, $cn) {
    $stmt = $cn->prepare("SELECT * FROM trabajador WHERE id_trabajador=:id");
    $stmt->bindParam(':id',$id); $stmt->execute();
    $r = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($r) echo '<div class="formulario">
        <p><strong>ID:</strong> '.$r['id_trabajador'].'</p>
        <p><strong>Nombres:</strong> '.$r['nombres'].'</p>
        <p><strong>Apellidos:</strong> '.$r['apellidos'].'</p>
        <p><strong>Cargo:</strong> '.$r['cargo'].'</p></div>';
}

function nuevo() {
    echo '<div class="formulario"><form action="trabajador.php" method="post">
        <div class="mb-3"><label>ID Trabajador</label>
            <input class="form-control" type="number" name="id_trabajador" required></div>
        <div class="mb-3"><label>Nombres</label>
            <input class="form-control" type="text" name="nombres" required></div>
        <div class="mb-3"><label>Apellidos</label>
            <input class="form-control" type="text" name="apellidos" required></div>
        <div class="mb-3"><label>Cargo</label>
            <input class="form-control" type="text" name="cargo" required></div>
        <input name="btnguardar" class="btn btn-success w-100" type="submit" value="💾 Guardar">
    </form></div>';
}

function editar($id, $cn) {
    if (!$id) { echo '<div class="alerta-error">Primero selecciona un trabajador desde el Listado.</div>'; return; }
    $stmt = $cn->prepare("SELECT * FROM trabajador WHERE id_trabajador=:id");
    $stmt->bindParam(':id',$id); $stmt->execute();
    $r = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$r) { echo '<div class="alerta-error">No encontrado.</div>'; return; }
    echo '<div class="formulario"><form action="trabajador.php" method="post">
        <div class="mb-3"><label>ID Trabajador</label>
            <input class="form-control" type="number" name="id_trabajador" value="'.$r['id_trabajador'].'" readonly></div>
        <div class="mb-3"><label>Nombres</label>
            <input class="form-control" type="text" name="nombres" value="'.$r['nombres'].'" required></div>
        <div class="mb-3"><label>Apellidos</label>
            <input class="form-control" type="text" name="apellidos" value="'.$r['apellidos'].'" required></div>
        <div class="mb-3"><label>Cargo</label>
            <input class="form-control" type="text" name="cargo" value="'.$r['cargo'].'" required></div>
        <input name="btnactualizar" class="btn btn-warning w-100" type="submit" value="🔄 Actualizar">
    </form></div>';
}

function eliminar($id, $cn) {
    if (!$id) { echo '<div class="alerta-error">Primero selecciona un trabajador desde el Listado.</div>'; return; }
    try {
        $stmt = $cn->prepare("DELETE FROM trabajador WHERE id_trabajador=:id");
        $stmt->bindParam(':id',$id); $stmt->execute();
        echo '<div class="alerta-ok">Trabajador eliminado.</div>';
        session_unset();
    } catch (Exception $e) {
        echo '<div class="alerta-error">No se puede eliminar: tiene registros relacionados.</div>';
    }
}
?>
</div>
</body>
</html>
