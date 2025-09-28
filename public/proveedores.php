<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

$action = $_GET['action'] ?? 'list';

if ($action === 'list') {
    $res = $mysqli->query("SELECT * FROM proveedores");
    ?>
    <div class="card">
        <h2>Proveedores <a class="btn btn-primary" href="?action=create">Nuevo</a></h2>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Teléfono</th>
                    <th>Tipo producto</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($r = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?= $r['id_proveedor'] ?></td>
                        <td><?= htmlspecialchars($r['nombre']) ?></td>
                        <td><?= htmlspecialchars($r['telefono']) ?></td>
                        <td><?= htmlspecialchars($r['tipo_producto']) ?></td>
                        <td>
                            <a class="btn" href="?action=edit&id=<?= $r['id_proveedor'] ?>">Editar</a>
                            <a class="btn btn-danger" href="?action=delete&id=<?= $r['id_proveedor'] ?>" onclick="return confirm('¿Seguro que deseas eliminar este proveedor?')">Eliminar</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

<?php
} elseif ($action === 'create') {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $n = e($_POST['nombre']);
        $t = e($_POST['telefono']);
        $tp = e($_POST['tipo_producto']);

        $mysqli->query("INSERT INTO proveedores (nombre, telefono, tipo_producto) VALUES ('$n', '$t', '$tp')");
        header('Location: proveedores.php?action=list');
        exit;
    }
    ?>
    <div class="card">
        <h2>Crear Proveedor</h2>
        <form method="post" class="form">
            <div class="form-row">
                <label>Nombre</label>
                <input name="nombre" required>
            </div>
            <div class="form-row">
                <label>Teléfono</label>
                <input name="telefono" required>
            </div>
            <div class="form-row">
                <label>Tipo de Producto</label>
                <input name="tipo_producto" required>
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
        $n = e($_POST['nombre']);
        $t = e($_POST['telefono']);
        $tp = e($_POST['tipo_producto']);

        $mysqli->query("UPDATE proveedores SET nombre='$n', telefono='$t', tipo_producto='$tp' WHERE id_proveedor=$id");
        header('Location: proveedores.php?action=list');
        exit;
    }

    $r = $mysqli->query("SELECT * FROM proveedores WHERE id_proveedor=$id")->fetch_assoc();
    ?>
    <div class="card">
        <h2>Editar Proveedor</h2>
        <form method="post" class="form">
            <div class="form-row">
                <label>Nombre</label>
                <input name="nombre" value="<?= htmlspecialchars($r['nombre']) ?>" required>
            </div>
            <div class="form-row">
                <label>Teléfono</label>
                <input name="telefono" value="<?= htmlspecialchars($r['telefono']) ?>" required>
            </div>
            <div class="form-row">
                <label>Tipo de Producto</label>
                <input name="tipo_producto" value="<?= htmlspecialchars($r['tipo_producto']) ?>" required>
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
    $mysqli->query("DELETE FROM proveedores WHERE id_proveedor=$id");
    header('Location: proveedores.php?action=list');
    exit;

}

require_once __DIR__ . '/../includes/footer.php';
