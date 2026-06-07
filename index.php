<?php
session_start();
require_once "conexion.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario    = trim($_POST['usuario'] ?? '');
    $contrasena = trim($_POST['contrasena'] ?? '');

    if ($usuario === '' || $contrasena === '') {
        $error = "Completa todos los campos.";
    } else {
        $stmt = $cn->prepare("SELECT * FROM usuarios WHERE usuario = :u AND contraseña = :c");
        $stmt->execute([':u' => $usuario, ':c' => $contrasena]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $_SESSION['usuario'] = $usuario;
            header("Location: portal.html");
            exit;
        } else {
            $error = "Usuario o contraseña incorrectos.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Botica ClariPharma</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: 'Inter', sans-serif;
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
        }
        .btn-primary-custom {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 12px;
            border-radius: 12px;
            border: none;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
        }
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102,126,234,0.3);
            color: white;
        }
        .alert-custom {
            border-radius: 12px;
            border: none;
            background: #fee;
            color: #c33;
            text-align: center;
            padding: 12px;
            margin-bottom: 1rem;
        }
        .text-link {
            color: #667eea;
            font-weight: 600;
            text-decoration: none;
        }
        .text-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="card">
    <h3>Iniciar Sesión</h3>

    <?php if ($error): ?>
        <div class="alert-custom">
            <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php">
        <input type="text"
               name="usuario"
               class="form-control mb-3"
               placeholder="Usuario"
               value="<?= htmlspecialchars($_POST['usuario'] ?? '') ?>"
               required autofocus>
        <input type="password"
               name="contrasena"
               class="form-control mb-4"
               placeholder="Contraseña"
               required>
        <button type="submit" class="btn-primary-custom">
            Ingresar
        </button>
    </form>

    <div class="text-center mt-4">
        <p style="color:#666;">¿No tienes cuenta?
            <a href="nuevouser.php" class="text-link">Crear una</a>
        </p>
    </div>
</div>

</body>
</html>
