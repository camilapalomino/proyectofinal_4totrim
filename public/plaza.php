<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

$action = $_GET['action'] ?? 'list';

if ($action === 'list') {
    $res = $mysqli->query("SELECT p.*, pr.nombre as proveedor_nombre FROM plaza_comercializacion p LEFT JOIN proveedores pr ON p.id_proveedor = pr.id_proveedor");
    ?>
    <div class="card">
        <h2>Plazas de Comercialización <a class="btn btn-primary" href="?action=create">Nuevo</a></h2>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre Plaza</th>
                    <th>Dirección</th>
                    <th>Ciudad</th>
                    <th>Horario</th>
                    <th>Subasta</th>
                    <th>Proveedor</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($r = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?= $r['id_plaza'] ?></td>
                        <td><?= e($r['nombre_plaza']) ?></td>
                        <td><?= e($r['direccion']) ?></td>
                        <td><?= e($r['ciudad']) ?></td>
                        <td><?= e($r['horario']) ?></td>
                        <td><?= e($r['subasta']) ?></td>
                        <td><?= e($r['proveedor_nombre']) ?></td>
                        <td>
                            <a class="btn" href="?action=edit&id=<?= $r['id_plaza'] ?>">Editar</a>
                            <a class="btn btn-danger" href="?action=delete&id=<?= $r['id_plaza'] ?>" onclick="return confirm('¿Eliminar esta plaza?')">Eliminar</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php
} elseif ($action === 'create') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nombre = $mysqli->real_escape_string($_POST['nombre_plaza']);
        $direccion = $mysqli->real_escape_string($_POST['direccion']);
        $ciudad = $mysqli->real_escape_string($_POST['ciudad']);
        $horario = $mysqli->real_escape_string($_POST['horario']);
        $subasta = $mysqli->real_escape_string($_POST['subasta']);
        $id_proveedor = intval($_POST['id_proveedor']);

        $mysqli->query("INSERT INTO plaza_comercializacion (nombre_plaza, direccion, ciudad, horario, subasta, id_proveedor) VALUES ('$nombre', '$direccion', '$ciudad', '$horario', '$subasta', $id_proveedor)");
        header('Location: plaza.php?action=list');
        exit;
    }

    // Obtener lista de proveedores para seleccionar en el formulario
    $proveedores = $mysqli->query("SELECT id_proveedor, nombre FROM proveedores");
    ?>
    <div class="card">
        <h2>Crear Plaza de Comercialización</h2>
        <form method="post" class="form">
            <div class="form-row">
                <label>Nombre Plaza</label>
                <input name="nombre_plaza" required>
            </div>
            <div class="form-row">
                <label>Dirección</label>
                <input name="direccion" required>
            </div>
            <div class="form-row">
                <label>Ciudad</label>
                <input name="ciudad" required>
            </div>
            <div class="form-row">
                <label>Horario (HH:MM:SS)</label>
                <input name="horario" type="time" required>
            </div>
            <div class="form-row">
                <label>Subasta</label>
                <input name="subasta" required placeholder="Ej: Holandesa, Inglesa, Configurable...">
            </div>
            <div class="form-row">
                <label>Proveedor</label>
                <select name="id_proveedor" required>
                    <option value="">Seleccione proveedor</option>
                    <?php while ($p = $proveedores->fetch_assoc()): ?>
                        <option value="<?= $p['id_proveedor'] ?>"><?= e($p['nombre']) ?></option>
                    <?php endwhile; ?>
                </select>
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
        $nombre = $mysqli->real_escape_string($_POST['nombre_plaza']);
        $direccion = $mysqli->real_escape_string($_POST['direccion']);
        $ciudad = $mysqli->real_escape_string($_POST['ciudad']);
        $horario = $mysqli->real_escape_string($_POST['horario']);
        $subasta = $mysqli->real_escape_string($_POST['subasta']);
        $id_proveedor = intval($_POST['id_proveedor']);

        $mysqli->query("UPDATE plaza_comercializacion SET nombre_plaza='$nombre', direccion='$direccion', ciudad='$ciudad', horario='$horario', subasta='$subasta', id_proveedor=$id_proveedor WHERE id_plaza=$id");
        header('Location: plaza.php?action=list');
        exit;
    }
    $r = $mysqli->query("SELECT * FROM plaza_comercializacion WHERE id_plaza=$id")->fetch_assoc();
    $proveedores = $mysqli->query("SELECT id_proveedor, nombre FROM proveedores");
    ?>
    <div class="card">
        <h2>Editar Plaza de Comercialización</h2>
        <form method="post" class="form">
            <div class="form-row">
                <label>Nombre Plaza</label>
                <input name="nombre_plaza" value="<?= e($r['nombre_plaza']) ?>" required>
            </div>
            <div class="form-row">
                <label>Dirección</label>
                <input name="direccion" value="<?= e($r['direccion']) ?>" required>
            </div>
            <div class="form-row">
                <label>Ciudad</label>
                <input name="ciudad" value="<?= e($r['ciudad']) ?>" required>
            </div>
            <div class="form-row">
                <label>Horario (HH:MM:SS)</label>
                <input name="horario" type="time" value="<?= e($r['horario']) ?>" required>
            </div>
            <div class="form-row">
                <label>Subasta</label>
                <input name="subasta" value="<?= e($r['subasta']) ?>" required>
            </div>
            <div class="form-row">
                <label>Proveedor</label>
                <select name="id_proveedor" required>
                    <option value="">Seleccione proveedor</option>
                    <?php while ($p = $proveedores->fetch_assoc()): ?>
                        <option value="<?= $p['id_proveedor'] ?>" <?= $p['id_proveedor'] == $r['id_proveedor'] ? 'selected' : '' ?>><?= e($p['nombre']) ?></option>
                    <?php endwhile; ?>
                </select>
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
    $mysqli->query("DELETE FROM plaza_comercializacion WHERE id_plaza=$id");
    header('Location: plaza.php?action=list');
    exit;
}

require_once __DIR__ . '/../includes/footer.php';
