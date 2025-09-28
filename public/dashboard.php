<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

$counts = [];
$tables = ['usuarios', 'productos', 'proveedores', 'transaccion', 'oferta', 'alerta', 'inventario', 'plaza_comercializacion'];
foreach ($tables as $t) {
    $res = $mysqli->query("SELECT COUNT(*) as c FROM $t");
    $counts[$t] = ($res && $r = $res->fetch_assoc()) ? (int)$r['c'] : 0;
}
?>
<h2>Dashboard</h2>
<div class="grid">
    <div class="card">
        <h3>Resumen</h3>
        <ul>
            <?php foreach ($counts as $k => $v): ?>
                <li><?php echo ucfirst(str_replace('_', ' ', $k)); ?>: <strong><?php echo $v; ?></strong></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <div class="card">
        <h3>Ultimas transacciones</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $q = $mysqli->query("SELECT t.id_transaccion,u.nombre,p.nombre_producto,t.cantidad,t.fecha_transaccion FROM transaccion t LEFT JOIN usuarios u ON t.id_usuario=u.id LEFT JOIN productos p ON t.id_producto=p.id_producto ORDER BY t.fecha_transaccion DESC LIMIT 8");
                while ($row = $q->fetch_assoc()):
                ?>
                    <tr>
                        <td><?php echo $row['id_transaccion']; ?></td>
                        <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($row['nombre_producto']); ?></td>
                        <td><?php echo $row['cantidad']; ?></td>
                        <td><?php echo $row['fecha_transaccion']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>


<?php require_once __DIR__ . '/../includes/footer.php'; ?>