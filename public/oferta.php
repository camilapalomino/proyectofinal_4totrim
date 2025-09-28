<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

$action = $_GET['action'] ?? 'list';


if ($action === 'list') {
    $res = $mysqli->query("SELECT o.*, u.nombre, u.apellido, p.nombre_producto 
                          FROM oferta o 
                          LEFT JOIN usuarios u ON o.id_usuario = u.id 
                          LEFT JOIN productos p ON o.id_producto = p.id_producto");
    ?>
    <div class="card">
        <h2>Ofertas <a class="btn btn-primary" href="?action=create">Nueva</a></h2>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>Fecha Publicación</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($r = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?= $r['id_oferta'] ?></td>
                        <td><?= e($r['nombre'] . ' ' . $r['apellido']) ?></td>
                        <td><?= e($r['nombre_producto']) ?></td>
                        <td><?= $r['cantidad'] ?></td>
                        <td>$<?= number_format($r['precio_unitario'], 2) ?></td>
                        <td><?= $r['fecha_publicacion'] ?></td>
                        <td><?= e($r['estado']) ?></td>
                        <td>
                            <a class="btn" href="?action=edit&id=<?= $r['id_oferta'] ?>">Editar</a>
                            <a class="btn btn-danger" href="?action=delete&id=<?= $r['id_oferta'] ?>" onclick="return confirm('¿Eliminar esta oferta?')">Eliminar</a>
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
        $id_producto = intval($_POST['id_producto']);
        $cantidad = intval($_POST['cantidad']);
        $precio_unitario = floatval($_POST['precio_unitario']);
        $fecha_publicacion = $mysqli->real_escape_string($_POST['fecha_publicacion']);
        $estado = $mysqli->real_escape_string($_POST['estado']);

        $mysqli->query("INSERT INTO oferta (id_usuario, id_producto, cantidad, precio_unitario, fecha_publicacion, estado) 
                        VALUES ($id_usuario, $id_producto, $cantidad, $precio_unitario, '$fecha_publicacion', '$estado')");
        header('Location: oferta.php?action=list');
        exit;
    }

    $usuarios = $mysqli->query("SELECT id, nombre, apellido FROM usuarios");
    $productos = $mysqli->query("SELECT id_producto, nombre_producto FROM productos");
    ?>
    <div class="card">
        <h2>Crear Oferta</h2>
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
                <label>Producto</label>
                <select name="id_producto" required>
                    <option value="">Seleccione producto</option>
                    <?php while ($p = $productos->fetch_assoc()): ?>
                        <option value="<?= $p['id_producto'] ?>"><?= e($p['nombre_producto']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-row">
                <label>Cantidad</label>
                <input name="cantidad" type="number" min="1" required>
            </div>
            <div class="form-row">
                <label>Precio Unitario</label>
                <input name="precio_unitario" type="number" step="0.01" min="0" required>
            </div>
            <div class="form-row">
                <label>Fecha de Publicación</label>
                <input name="fecha_publicacion" type="date" required>
            </div>
            <div class="form-row">
                <label>Estado</label>
                <select name="estado" required>
                    <option value="disponible">Disponible</option>
                    <option value="no disponible">No disponible</option>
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
        $id_usuario = intval($_POST['id_usuario']);
        $id_producto = intval($_POST['id_producto']);
        $cantidad = intval($_POST['cantidad']);
        $precio_unitario = floatval($_POST['precio_unitario']);
        $fecha_publicacion = $mysqli->real_escape_string($_POST['fecha_publicacion']);
        $estado = $mysqli->real_escape_string($_POST['estado']);

        $mysqli->query("UPDATE oferta SET 
            id_usuario=$id_usuario, 
            id_producto=$id_producto, 
            cantidad=$cantidad, 
            precio_unitario=$precio_unitario, 
            fecha_publicacion='$fecha_publicacion', 
            estado='$estado' WHERE id_oferta=$id");

        header('Location: oferta.php?action=list');
        exit;
    }

    $r = $mysqli->query("SELECT * FROM oferta WHERE id_oferta=$id")->fetch_assoc();
    $usuarios = $mysqli->query("SELECT id, nombre, apellido FROM usuarios");
    $productos = $mysqli->query("SELECT id_producto, nombre_producto FROM productos");
    ?>
    <div class="card">
        <h2>Editar Oferta</h2>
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
                <label>Producto</label>
                <select name="id_producto" required>
                    <option value="">Seleccione producto</option>
                    <?php while ($p = $productos->fetch_assoc()): ?>
                        <option value="<?= $p['id_producto'] ?>" <?= $p['id_producto'] == $r['id_producto'] ? 'selected' : '' ?>><?= e($p['nombre_producto']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-row">
                <label>Cantidad</label>
                <input name="cantidad" type="number" min="1" value="<?= $r['cantidad'] ?>" required>
            </div>
            <div class="form-row">
                <label>Precio Unitario</label>
                <input name="precio_unitario" type="number" step="0.01" min="0" value="<?= $r['precio_unitario'] ?>" required>
            </div>
            <div class="form-row">
                <label>Fecha de Publicación</label>
                <input name="fecha_publicacion" type="date" value="<?= $r['fecha_publicacion'] ?>" required>
            </div>
            <div class="form-row">
                <label>Estado</label>
                <select name="estado" required>
                    <option value="disponible" <?= $r['estado'] === 'disponible' ? 'selected' : '' ?>>Disponible</option>
                    <option value="no disponible" <?= $r['estado'] === 'no disponible' ? 'selected' : '' ?>>No disponible</option>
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
    $mysqli->query("DELETE FROM oferta WHERE id_oferta=$id");
    header('Location: oferta.php?action=list');
    exit;
}

require_once __DIR__ . '/../includes/footer.php';
