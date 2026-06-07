<?php
require_once "conexion.php";

$mensaje = "";
$tipo    = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario    = trim($_POST['usuario']    ?? '');
    $contrasena = trim($_POST['contrasena'] ?? '');
    $confirmar  = trim($_POST['confirmar']  ?? '');

    if (strlen($usuario) < 4) {
        $mensaje = "El usuario debe tener al menos 4 caracteres.";
        $tipo    = "error";
    } elseif (strlen($contrasena) < 4) {
        $mensaje = "La contraseña debe tener al menos 4 caracteres.";
        $tipo    = "error";
    } elseif ($contrasena !== $confirmar) {
        $mensaje = "Las contraseñas no coinciden.";
        $tipo    = "error";
    } else {
        // Verificar si el usuario ya existe
        $check = $cn->prepare("SELECT COUNT(*) FROM usuarios WHERE usuario = :u");
        $check->execute([':u' => $usuario]);
        if ($check->fetchColumn() > 0) {
            $mensaje = "Ese nombre de usuario ya está en uso. Elige otro.";
            $tipo    = "error";
        } else {
            // Insertar nuevo usuario
            $sql  = "INSERT INTO usuarios (usuario, contraseña) VALUES (:u, :c)";
            $stmt = $cn->prepare($sql);
            $stmt->execute([':u' => $usuario, ':c' => $contrasena]);
            $mensaje = "¡Cuenta creada correctamente! Ya puedes iniciar sesión.";
            $tipo    = "exito";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Botica ClariPharma</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            padding: 20px;
        }
        .card {
            width: 100%;
            max-width: 400px;
            border-radius: 20px;
            border: none;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 2rem;
        }
        .card h3 {
            color: #667eea;
            font-weight: 700;
            font-size: 1.8rem;
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .form-control {
            border-radius: 12px;
            border: 2px solid #eee;
            padding: 12px 15px;
            font-size: 0.95rem;
            margin-bottom: 1rem;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }
        .btn-register {
            background: linear-gradient(135deg, #4CAF50, #2e7d32);
            color: white;
            padding: 12px;
            border-radius: 12px;
            border: none;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(76,175,80,0.3);
            color: white;
        }
        .alerta-ok    { background:#d4edda; color:#155724; border-radius:12px; padding:12px; margin-bottom:1rem; }
        .alerta-error { background:#f8d7da; color:#721c24; border-radius:12px; padding:12px; margin-bottom:1rem; }
        .text-link { color:#667eea; font-weight:600; text-decoration:none; }
        .text-link:hover { text-decoration:underline; }
        .form-text { color:#999; font-size:.85rem; margin-top:.25rem; }
    </style>
</head>
<body>

<div class="card">
    <h3><i class="fas fa-user-plus"></i> Crear Cuenta</h3>

    <?php if ($mensaje): ?>
        <div class="<?= $tipo === 'exito' ? 'alerta-ok' : 'alerta-error' ?>">
            <i class="fas fa-<?= $tipo === 'exito' ? 'check' : 'exclamation' ?>-circle"></i>
            <?= htmlspecialchars($mensaje) ?>
        </div>
    <?php endif; ?>

    <?php if ($tipo !== 'exito'): ?>
    <form method="POST" action="nuevouser.php">

        <div class="form-group">
            <label style="color:#333;font-weight:600;margin-bottom:.5rem;display:block;">Usuario</label>
            <input type="text"
                   name="usuario"
                   class="form-control"
                   placeholder="Elige un usuario"
                   value="<?= htmlspecialchars($_POST['usuario'] ?? '') ?>"
                   required autofocus minlength="4">
            <small class="form-text">Mínimo 4 caracteres</small>
        </div>

        <div class="form-group">
            <label style="color:#333;font-weight:600;margin-bottom:.5rem;display:block;">Contraseña</label>
            <input type="password"
                   name="contrasena"
                   class="form-control"
                   placeholder="Elige una contraseña segura"
                   required minlength="4">
            <small class="form-text">Mínimo 4 caracteres</small>
        </div>

        <div class="form-group">
            <label style="color:#333;font-weight:600;margin-bottom:.5rem;display:block;">Confirmar Contraseña</label>
            <input type="password"
                   name="confirmar"
                   class="form-control"
                   placeholder="Confirma tu contraseña"
                   required>
        </div>

        <button type="submit" class="btn-register">
            <i class="fas fa-check-circle"></i> Registrarse
        </button>
    </form>
    <?php else: ?>
        <div class="text-center mt-2">
            <a href="index.php" class="btn-register" style="display:inline-block;text-decoration:none;">
                <i class="fas fa-sign-in-alt"></i> Ir al inicio de sesión
            </a>
        </div>
    <?php endif; ?>

    <div class="text-center mt-4">
        <p style="color:#666;">¿Ya tienes cuenta?
            <a href="index.html" class="text-link">Inicia sesión</a>
        </p>
    </div>
</div>

</body>
</html>

