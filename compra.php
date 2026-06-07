<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Compra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
    <style>
        #tabla-detalle { width:100%; border-collapse:collapse; margin-top:12px; }
        #tabla-detalle th { background:#1a6b3c; color:#fff; padding:8px 12px; }
        #tabla-detalle td { padding:8px 12px; border-bottom:1px solid #e0f0e8; }
        #total-general { font-size:20px; font-weight:700; color:#1a6b3c; margin-top:14px; }
    </style>
</head>
<body>

<div class="contenedormenu">
    <a href="compra.php">Nueva Compra</a>
    <a href="compra.php?opcion=listado"> Ver Compras</a>
</div>

<div class="contenedor">
<h2> Registrar Compra</h2>

<?php
require_once "conexion.php";

/* ── REGISTRAR COMPRA ── */
if (isset($_POST['btnregistrar'])) {
    $idcliente   = $_POST['id_cliente'];
    $idtrabajador= $_POST['id_trabajador'];
    $fecha       = $_POST['fecha'];
    $total       = $_POST['total_hidden'];

    // medicamentos y cantidades enviados como arrays
    $meds = $_POST['id_medicamento'] ?? [];
    $cants= $_POST['cantidad'] ?? [];
    $precios = $_POST['precio_unit'] ?? [];

    try {
        $cn->beginTransaction();

        
        $maxId = $cn->query("SELECT COALESCE(MAX(id_compra),400) FROM compra")->fetchColumn();
        $idCompra = $maxId + 1;

        $sql = "INSERT INTO compra (id_compra,fecha,id_cliente,id_trabajador,total)
                VALUES (:idc,:fecha,:idcl,:idt,:total)";
        $stmt = $cn->prepare($sql);
        $stmt->bindParam(':idc',$idCompra); $stmt->bindParam(':fecha',$fecha);
        $stmt->bindParam(':idcl',$idcliente); $stmt->bindParam(':idt',$idtrabajador);
        $stmt->bindParam(':total',$total);
        $stmt->execute();

        
        $maxDet = $cn->query("SELECT COALESCE(MAX(id_detalle),500) FROM detalle_compra")->fetchColumn();
        foreach ($meds as $i => $idMed) {
            if (empty($idMed)) continue;
            $maxDet++;
            $cant = $cants[$i];
            $precUnit = $precios[$i];
            $sub = $cant * $precUnit;
            $sqlD = "INSERT INTO detalle_compra (id_detalle,id_compra,id_medicamento,cantidad,precio_unitario,subtotal)
                     VALUES (:idd,:idc,:idm,:cant,:pu,:sub)";
            $stmtD = $cn->prepare($sqlD);
            $stmtD->bindParam(':idd',$maxDet); $stmtD->bindParam(':idc',$idCompra);
            $stmtD->bindParam(':idm',$idMed);  $stmtD->bindParam(':cant',$cant);
            $stmtD->bindParam(':pu',$precUnit); $stmtD->bindParam(':sub',$sub);
            $stmtD->execute();

            // Descontar stock
            $stmtSt = $cn->prepare("UPDATE medicamento SET stock = stock - :cant WHERE id_medicamento = :idm");
            $stmtSt->bindParam(':cant',$cant); $stmtSt->bindParam(':idm',$idMed);
            $stmtSt->execute();
        }

        // Boleta automática
        $maxBol = $cn->query("SELECT COALESCE(MAX(id_boleta),600) FROM boleta")->fetchColumn();
        $idBol  = $maxBol + 1;
        $numBol = 'B'.str_pad($idBol - 600, 3, '0', STR_PAD_LEFT);
        $sqlB = "INSERT INTO boleta (id_boleta,numero,fecha,total,id_compra) VALUES (:idb,:num,:fecha,:total,:idc)";
        $stmtB = $cn->prepare($sqlB);
        $stmtB->bindParam(':idb',$idBol); $stmtB->bindParam(':num',$numBol);
        $stmtB->bindParam(':fecha',$fecha); $stmtB->bindParam(':total',$total);
        $stmtB->bindParam(':idc',$idCompra);
        $stmtB->execute();

        $cn->commit();
        echo '<div class="alerta-ok">Compra #'.$idCompra.' registrada. Boleta: '.$numBol.'</div>';
    } catch (Exception $e) {
        $cn->rollBack();
        echo '<div class="alerta-error">Error: '.$e->getMessage().'</div>';
    }
}

/* ── LISTADO ── */
if (isset($_GET['opcion']) && $_GET['opcion'] == 'listado') {
    listado($cn);
} else {
    formulario($cn);
}

function formulario($cn) {
    // Clientes
    $clientes = $cn->query("SELECT * FROM cliente ORDER BY apellidos")->fetchAll(PDO::FETCH_ASSOC);
    $optCli = '';
    foreach ($clientes as $c)
        $optCli .= '<option value="'.$c['id_cliente'].'">'.$c['apellidos'].', '.$c['nombres'].'</option>';

    // Trabajadores
    $trabajadores = $cn->query("SELECT * FROM trabajador ORDER BY apellidos")->fetchAll(PDO::FETCH_ASSOC);
    $optTrab = '';
    foreach ($trabajadores as $t)
        $optTrab .= '<option value="'.$t['id_trabajador'].'">'.$t['apellidos'].', '.$t['nombres'].' ('.$t['cargo'].')</option>';

    // Medicamentos para JS
    $meds = $cn->query("SELECT * FROM medicamento WHERE stock > 0 ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
    $optMed = '<option value="">-- seleccione --</option>';
    $medJson = [];
    foreach ($meds as $m) {
        $optMed .= '<option value="'.$m['id_medicamento'].'" data-precio="'.$m['precio'].'">'
                    .$m['nombre'].' (S/ '.$m['precio'].') - Stock: '.$m['stock'].'</option>';
        $medJson[$m['id_medicamento']] = ['precio' => $m['precio'], 'nombre' => $m['nombre']];
    }

    echo '
    <form action="compra.php" method="post">
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <label class="form-label fw-bold">Cliente</label>
            <select class="form-control" name="id_cliente" required>'.$optCli.'</select>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-bold">Trabajador</label>
            <select class="form-control" name="id_trabajador" required>'.$optTrab.'</select>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-bold">Fecha</label>
            <input class="form-control" type="date" name="fecha" value="'.date('Y-m-d').'" required>
        </div>
    </div>

    <h5 style="color:#1a6b3c;">Detalle de Medicamentos</h5>
    <table id="tabla-detalle">
        <thead><tr><th>Medicamento</th><th>Cantidad</th><th>Precio Unit.</th><th>Subtotal</th><th></th></tr></thead>
        <tbody id="filas"></tbody>
    </table>

    <button type="button" class="btn btn-outline-success mt-3" onclick="agregarFila()">Agregar medicamento</button>

    <div id="total-general">Total: S/ <span id="totalMostrar">0.00</span></div>
    <input type="hidden" name="total_hidden" id="total_hidden" value="0">

    <input name="btnregistrar" class="btn btn-success mt-3 px-5" type="submit" value="Registrar Compra">
    </form>

    <script>
    const medicamentos = '.json_encode($medJson).';
    const optMedHtml = `'.$optMed.'`;
    let total = 0;

    function agregarFila() {
        const tbody = document.getElementById("filas");
        const tr = document.createElement("tr");
        tr.innerHTML = `
            <td><select class="form-control form-control-sm" name="id_medicamento[]" onchange="actualizarPrecio(this)">'.$optMed.'</select></td>
            <td><input class="form-control form-control-sm" type="number" name="cantidad[]" min="1" value="1" oninput="recalcular()" style="width:70px"></td>
            <td><input class="form-control form-control-sm" type="number" name="precio_unit[]" step="0.01" readonly style="width:90px" value="0"></td>
            <td class="subtotal-celda">S/ 0.00</td>
            <td><button type="button" class="btn btn-sm btn-outline-danger" onclick="eliminarFila(this)">✕</button></td>
        `;
        tbody.appendChild(tr);
    }

    function actualizarPrecio(sel) {
        const idMed = sel.value;
        const row = sel.closest("tr");
        const precioInput = row.querySelector("input[name=\'precio_unit[]\']");
        if (medicamentos[idMed]) {
            precioInput.value = medicamentos[idMed].precio;
        } else {
            precioInput.value = 0;
        }
        recalcular();
    }

    function recalcular() {
        let t = 0;
        document.querySelectorAll("#filas tr").forEach(tr => {
            const cant = parseFloat(tr.querySelector("input[name=\'cantidad[]\']")?.value) || 0;
            const prec = parseFloat(tr.querySelector("input[name=\'precio_unit[]\']")?.value) || 0;
            const sub = cant * prec;
            tr.querySelector(".subtotal-celda").textContent = "S/ " + sub.toFixed(2);
            t += sub;
        });
        document.getElementById("totalMostrar").textContent = t.toFixed(2);
        document.getElementById("total_hidden").value = t.toFixed(2);
    }

    function eliminarFila(btn) {
        btn.closest("tr").remove();
        recalcular();
    }

    // Agregar una fila inicial
    agregarFila();
    </script>';
}

function listado($cn) {
    $stmt = $cn->query("SELECT c.*, cl.nombres, cl.apellidos, t.nombres AS tnombres, t.apellidos AS tapellidos
                        FROM compra c
                        LEFT JOIN cliente cl ON c.id_cliente = cl.id_cliente
                        LEFT JOIN trabajador t ON c.id_trabajador = t.id_trabajador
                        ORDER BY c.id_compra DESC");
    echo '<table class="tabla-listado">
        <thead><tr><th>ID</th><th>Fecha</th><th>Cliente</th><th>Trabajador</th><th>Total</th><th>Detalle</th></tr></thead><tbody>';
    while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo '<tr>
            <td>'.$r['id_compra'].'</td>
            <td>'.$r['fecha'].'</td>
            <td>'.$r['apellidos'].', '.$r['nombres'].'</td>
            <td>'.$r['tapellidos'].', '.$r['tnombres'].'</td>
            <td>S/ '.number_format($r['total'],2).'</td>
            <td><a href="detalle_compra.php?id='.$r['id_compra'].'" class="btn btn-sm btn-outline-success btn-accion">Ver</a></td>
        </tr>';
    }
    echo '</tbody></table>';
}
?>
</div>
</body>
</html>
