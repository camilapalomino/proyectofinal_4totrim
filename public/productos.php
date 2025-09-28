<?php
$action = $_GET['action'] ?? 'list';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

if ($action === 'list') {
    $res = $mysqli->query("SELECT * FROM productos");
    ?>
    <div class="card">
        <h2>Lista de Productos</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id_producto'] ?></td>
                        <td><?= htmlspecialchars($row['nombre_producto']) ?></td>
                        <td><?= htmlspecialchars($row['descripcion']) ?></td>
                        <td>
                            <a class="btn" href="?action=edit&id=<?= $row['id_producto'] ?>">Editar</a>
                            <a class="btn btn-danger" href="?action=delete&id=<?= $row['id_producto'] ?>" onclick="return confirm('¿Eliminar este producto?')">Eliminar</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <a class="btn" href="?action=create">+ Crear nuevo producto</a>
    </div>
    <?php
} elseif ($action === 'create') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nombre = e($_POST['nombre']);
        $descripcion = e($_POST['descripcion']);
        $mysqli->query("INSERT INTO productos (nombre_producto, descripcion) VALUES ('$nombre', '$descripcion')");
        header('Location: productos.php?action=list');
        exit;
    }
    ?>
    <div class="card">
        <h2>Crear Producto</h2>
        <form method="post" class="form">
            <div class="form-row">
                <label>Nombre</label>
                <input name="nombre" required>
            </div>
            <div class="form-row">
                <label>Descripción</label>
                <textarea name="descripcion" required></textarea>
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
        $descripcion = e($_POST['descripcion']);
        $mysqli->query("UPDATE productos SET nombre_producto='$nombre', descripcion='$descripcion' WHERE id_producto=$id");
        header('Location: productos.php?action=list');
        exit;
    }
    $row = $mysqli->query("SELECT * FROM productos WHERE id_producto=$id")->fetch_assoc();
    ?>
    <div class="card">
        <h2>Editar Producto</h2>
        <form method="post" class="form">
            <div class="form-row">
                <label>Nombre</label>
                <input name="nombre" value="<?= htmlspecialchars($row['nombre_producto']) ?>" required>
            </div>
            <div class="form-row">
                <label>Descripción</label>
                <textarea name="descripcion" required><?= htmlspecialchars($row['descripcion']) ?></textarea>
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
    $mysqli->query("DELETE FROM productos WHERE id_producto=$id");
    header('Location: productos.php?action=list');
    exit;
}

require_once __DIR__ . '/../includes/footer.php';
