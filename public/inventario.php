<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

$action = $_GET['action'] ?? 'list';


if ($action === 'list') {
    $res = $mysqli->query("SELECT * FROM inventario");
    ?>
    <div class="card">
        <h2>Inventario <a class="btn btn-primary" href="?action=create">Nuevo</a></h2>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($r = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?= $r['id_inventario'] ?></td>
                        <td><?= $r['stock'] ?></td>
                        <td>
                            <a class="btn" href="?action=edit&id=<?= $r['id_inventario'] ?>">Editar</a>
                            <a class="btn btn-danger" href="?action=delete&id=<?= $r['id_inventario'] ?>" onclick="return confirm('¿Eliminar este inventario?')">Eliminar</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php
} elseif ($action === 'create') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $stock = intval($_POST['stock']);

        $mysqli->query("INSERT INTO inventario (stock) VALUES ($stock)");
        header('Location: inventario.php?action=list');
        exit;
    }
    ?>
    <div class="card">
        <h2>Crear Inventario</h2>
        <form method="post" class="form">
            <div class="form-row">
                <label>Stock</label>
                <input name="stock" type="number" min="0" required>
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
        $stock = intval($_POST['stock']);

        $mysqli->query("UPDATE inventario SET stock=$stock WHERE id_inventario=$id");
        header('Location: inventario.php?action=list');
        exit;
    }
    $r = $mysqli->query("SELECT * FROM inventario WHERE id_inventario=$id")->fetch_assoc();
    ?>
    <div class="card">
        <h2>Editar Inventario</h2>
        <form method="post" class="form">
            <div class="form-row">
                <label>Stock</label>
                <input name="stock" type="number" min="0" value="<?= $r['stock'] ?>" required>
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
    $mysqli->query("DELETE FROM inventario WHERE id_inventario=$id");
    header('Location: inventario.php?action=list');
    exit;
}

require_once __DIR__ . '/../includes/footer.php';
