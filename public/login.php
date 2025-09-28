<?php
require_once __DIR__ . '/../includes/db.php';

session_start();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = $mysqli->real_escape_string($_POST['correo']);
    $contrasena = $_POST['contrasena'];
    $res = $mysqli->query("SELECT * FROM usuarios WHERE correo='$correo' LIMIT 1");
    if ($res && $row = $res->fetch_assoc()) {
        if (password_verify($contrasena, $row['contrasena'])) {
            $_SESSION['id_usuario'] = $row['id'];
            $_SESSION['nombre_usuario'] = $row['nombre'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Contraseña incorrecta.';
        }
    } else {
        $error = 'Usuario no encontrado.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Agrolink</title>
    <link rel="stylesheet" href="/agrolink/assets/css/style.css">
    <style>
        .login-container { max-width: 400px; margin: 4rem auto; background: #fff; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .login-container h2 { text-align: center; margin-bottom: 1.5rem; }
        .login-container .form-row { margin-bottom: 1rem; }
        .login-container label { display: block; margin-bottom: 0.5rem; }
        .login-container input { width: 100%; padding: 0.5rem; border-radius: 5px; border: 1px solid #ccc; }
        .login-container .btn { width: 100%; margin-top: 1rem; }
        .login-container .error { color: #b00; text-align: center; margin-bottom: 1rem; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Iniciar Sesión</h2>
        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="form-row">
                <label for="correo">Correo</label>
                <input type="email" name="correo" id="correo" required>
            </div>
            <div class="form-row">
                <label for="contrasena">Contraseña</label>
                <input type="password" name="contrasena" id="contrasena" required>
            </div>
            <button class="btn btn-primary" type="submit">Entrar</button>
        </form>
    </div>
</body>
</html>
