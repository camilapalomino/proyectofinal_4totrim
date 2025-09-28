<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

$action = $_GET['action'] ?? 'list';


if ($action === 'list') {
    $res = $mysqli->query("SELECT * FROM alerta");
    ?>
    <div class="card">
        <h2>Alertas <a class="btn btn-primary" href="?action=create">Nueva</a></h2>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Mensaje</th>
                    <th>Prioridad</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($r = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?= $r['id_alerta'] ?></td>
                        <td><?= e($r['titulo']) ?></td>
                        <td><?= e($r['mensaje']) ?></td>
                        <td><?= e($r['prioridad']) ?></td>
                        <td><?= $r['fecha'] ?></td>
                        <td>
                            <a class="btn" href="?action=edit&id=<?= $r['id_alerta'] ?>">Editar</a>
                            <a class="btn btn-danger" href="?action=delete&id=<?= $r['id_alerta'] ?>" onclick="return confirm('¿Eliminar esta alerta?')">Eliminar</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php
} elseif ($action === 'create') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $titulo = $mysqli->real_escape_string($_POST['titulo']);
        $mensaje = $mysqli->real_escape_string($_POST['mensaje']);
        $prioridad = $mysqli->real_escape_string($_POST['prioridad']);
        $fecha = $mysqli->real_escape_string($_POST['fecha']);

        $mysqli->query("INSERT INTO alerta (titulo, mensaje, prioridad, fecha) VALUES ('$titulo', '$mensaje', '$prioridad', '$fecha')");
        header('Location: alerta.php?action=list');
        exit;
    }
    ?>
    <div class="card">
        <h2>Crear Alerta</h2>
        <form method="post" class="form">
            <div class="form-row">
                <label>Título</label>
                <input name="titulo" type="text" maxlength="100" required>
            </div>
            <div class="form-row">
                <label>Mensaje</label>
                <textarea name="mensaje" maxlength="200" required></textarea>
            </div>
            <div class="form-row">
                <label>Prioridad</label>
                <select name="prioridad" required>
                    <option value="">Seleccione prioridad</option>
                    <option value="Alta">Alta</option>
                    <option value="Media">Media</option>
                    <option value="Baja">Baja</option>
                </select>
            </div>
            <div class="form-row">
                <label>Fecha</label>
                <input name="fecha" type="date" required>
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
        $titulo = $mysqli->real_escape_string($_POST['titulo']);
        $mensaje = $mysqli->real_escape_string($_POST['mensaje']);
        $prioridad = $mysqli->real_escape_string($_POST['prioridad']);
        $fecha = $mysqli->real_escape_string($_POST['fecha']);

        $mysqli->query("UPDATE alerta SET titulo='$titulo', mensaje='$mensaje', prioridad='$prioridad', fecha='$fecha' WHERE id_alerta=$id");
        header('Location: alerta.php?action=list');
        exit;
    }
    $r = $mysqli->query("SELECT * FROM alerta WHERE id_alerta=$id")->fetch_assoc();
    ?>
    <div class="card">
        <h2>Editar Alerta</h2>
        <form method="post" class="form">
            <div class="form-row">
                <label>Título</label>
                <input name="titulo" type="text" maxlength="100" value="<?= e($r['titulo']) ?>" required>
            </div>
            <div class="form-row">
                <label>Mensaje</label>
                <textarea name="mensaje" maxlength="200" required><?= e($r['mensaje']) ?></textarea>
            </div>
            <div class="form-row">
                <label>Prioridad</label>
                <select name="prioridad" required>
                    <option value="Alta" <?= $r['prioridad'] === 'Alta' ? 'selected' : '' ?>>Alta</option>
                    <option value="Media" <?= $r['prioridad'] === 'Media' ? 'selected' : '' ?>>Media</option>
                    <option value="Baja" <?= $r['prioridad'] === 'Baja' ? 'selected' : '' ?>>Baja</option>
                </select>
            </div>
            <div class="form-row">
                <label>Fecha</label>
                <input name="fecha" type="date" value="<?= $r['fecha'] ?>" required>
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
    $mysqli->query("DELETE FROM alerta WHERE id_alerta=$id");
    header('Location: alerta.php?action=list');
    exit;
}

require_once __DIR__ . '/../includes/footer.php';
