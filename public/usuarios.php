<?php
$action = $_GET['action'] ?? 'list';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

if ($action === 'list') {
    $res = $mysqli->query("SELECT * FROM usuarios");
?>
    <div class="card">
        <h2>Lista de Usuarios</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['nombre']) . ' ' . htmlspecialchars($row['apellido']) ?></td>
                        <td><?= htmlspecialchars($row['correo']) ?></td>
                        <td>
                            <a class="btn" href="?action=edit&id=<?= $row['id'] ?>">Editar</a>
                            <a class="btn btn-danger" href="?action=delete&id=<?= $row['id'] ?>" onclick="return confirm('¿Eliminar este usuario?')">Eliminar</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <a class="btn" href="?action=create">+ Crear nuevo usuario</a>
    </div>
    <?php
} elseif ($action === 'create') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nombre = e($_POST['nombre']);
        $apellido = e($_POST['apellido']);
        $correo = e($_POST['correo']);
        $pass = password_hash($_POST['contrasena'], PASSWORD_BCRYPT);
        $mysqli->query("INSERT INTO usuarios (nombre, apellido, correo, contrasena) VALUES ('$nombre', '$apellido', '$correo', '$pass')");
        header('Location: usuarios.php?action=list');
        exit;
    }
    ?>
    <div class="card">
        <h2>Crear Usuario</h2>
        <form method="post" class="form">
            <div class="form-row">
                <label>Nombre</label>
                <input name="nombre" required>
            </div>
            <div class="form-row">
                <label>Apellido</label>
                <input name="apellido" required>
            </div>
            <div class="form-row">
                <label>Correo</label>
                <input type="email" name="correo" required>
            </div>
            <div class="form-row">
                <label>Contraseña</label>
                <input type="password" name="contrasena" required>
            </div>
            <div class="form-actions">
                <button class="btn btn-primary" type="submit">Guardar</button>
                <a class="btn cancel" href="?action=list">Cancelar</a>
            </div>
        </form>
    </div>
    <?php
} elseif ($action === 'edit') {
    $id = intval($_GET['id']);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nombre = e($_POST['nombre']);
        $apellido = e($_POST['apellido']);
        $correo = e($_POST['correo']);
        $mysqli->query("UPDATE usuarios SET nombre='$nombre', apellido='$apellido', correo='$correo' WHERE id=$id");
        header('Location: usuarios.php?action=list');
        exit;
    }
    $row = $mysqli->query("SELECT * FROM usuarios WHERE id=$id")->fetch_assoc();
    ?>
    <div class="card">
        <h2>Editar Usuario</h2>
        <form method="post" class="form">
            <div class="form-row">
                <label>Nombre</label>
                <input name="nombre" value="<?= htmlspecialchars($row['nombre']) ?>" required>
            </div>
            <div class="form-row">
                <label>Apellido</label>
                <input name="apellido" value="<?= htmlspecialchars($row['apellido']) ?>" required>
            </div>
            <div class="form-row">
                <label>Correo</label>
                <input type="email" name="correo" value="<?= htmlspecialchars($row['correo']) ?>" required>
            </div>
            <div class="form-actions">
                <button class="btn btn-primary" type="submit">Actualizar</button>
                <a class="btn cancel" href="?action=list">Cancelar</a>
            </div>
        </form>
    </div>
    <?php
} elseif ($action === 'delete') {
    $id = intval($_GET['id']);
    $mysqli->query("DELETE FROM usuarios WHERE id=$id");
    header('Location: usuarios.php?action=list');
    exit;
}

require_once __DIR__ . '/../includes/footer.php';