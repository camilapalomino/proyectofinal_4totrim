<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

$action = $_GET['action'] ?? 'list';

if ($action === 'list') {
    // Mostrar lista de transacciones con info de usuario
    $res = $mysqli->query("SELECT t.*, u.nombre, u.apellido FROM transaccion t LEFT JOIN usuarios u ON t.id_usuario = u.id");
    ?>
    <div class="card">
        <h2>Transacciones <a class="btn btn-primary" href="?action=create">Nuevo</a></h2>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Cantidad</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($r = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?= $r['id_transaccion'] ?></td>
                        <td><?= e($r['nombre'] . ' ' . $r['apellido']) ?></td>
                        <td><?= $r['cantidad'] ?></td>
                        <td><?= $r['fecha_transaccion'] ?></td>
                        <td>
                            <a class="btn" href="?action=edit&id=<?= $r['id_transaccion'] ?>">Editar</a>
                            <a class="btn btn-danger" href="?action=delete&id=<?= $r['id_transaccion'] ?>" onclick="return confirm('¿Eliminar esta transacción?')">Eliminar</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php
} elseif ($action === 'create') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id_usuario = intval($_POST['id_usuario']);
        $cantidad = intval($_POST['cantidad']);
        $fecha_transaccion = $mysqli->real_escape_string($_POST['fecha_transaccion']);

        $mysqli->query("INSERT INTO transaccion (id_usuario, cantidad, fecha_transaccion) VALUES ($id_usuario, $cantidad, '$fecha_transaccion')");
        header('Location: transaccion.php?action=list');
        exit;
    }

    // Obtener lista de usuarios para el select
    $usuarios = $mysqli->query("SELECT id, nombre, apellido FROM usuarios");
    ?>
    <div class="card">
        <h2>Crear Transacción</h2>
        <form method="post" class="form">
            <div class="form-row">
                <label>Usuario</label>
                <select name="id_usuario" required>
                    <option value="">Seleccione usuario</option>
                    <?php while ($u = $usuarios->fetch_assoc()): ?>
                        <option value="<?= $u['id'] ?>"><?= e($u['nombre'] . ' ' . $u['apellido']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-row">
                <label>Cantidad</label>
                <input name="cantidad" type="number" min="1" required>
            </div>
            <div class="form-row">
                <label>Fecha de Transacción</label>
                <input name="fecha_transaccion" type="date" required>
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
        $id_usuario = intval($_POST['id_usuario']);
        $cantidad = intval($_POST['cantidad']);
        $fecha_transaccion = $mysqli->real_escape_string($_POST['fecha_transaccion']);

        $mysqli->query("UPDATE transaccion SET id_usuario=$id_usuario, cantidad=$cantidad, fecha_transaccion='$fecha_transaccion' WHERE id_transaccion=$id");
        header('Location: transaccion.php?action=list');
        exit;
    }

    $r = $mysqli->query("SELECT * FROM transaccion WHERE id_transaccion=$id")->fetch_assoc();
    $usuarios = $mysqli->query("SELECT id, nombre, apellido FROM usuarios");
    ?>
    <div class="card">
        <h2>Editar Transacción</h2>
        <form method="post" class="form">
            <div class="form-row">
                <label>Usuario</label>
                <select name="id_usuario" required>
                    <option value="">Seleccione usuario</option>
                    <?php while ($u = $usuarios->fetch_assoc()): ?>
                        <option value="<?= $u['id'] ?>" <?= $u['id'] == $r['id_usuario'] ? 'selected' : '' ?>><?= e($u['nombre'] . ' ' . $u['apellido']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-row">
                <label>Cantidad</label>
                <input name="cantidad" type="number" min="1" value="<?= $r['cantidad'] ?>" required>
            </div>
            <div class="form-row">
                <label>Fecha de Transacción</label>
                <input name="fecha_transaccion" type="date" value="<?= $r['fecha_transaccion'] ?>" required>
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
    $mysqli->query("DELETE FROM transaccion WHERE id_transaccion=$id");
    header('Location: transaccion.php?action=list');
    exit;
}

require_once __DIR__ . '/../includes/footer.php';
