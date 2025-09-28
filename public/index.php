<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

// Conteos rápidos
$usuarios = $mysqli->query("SELECT COUNT(*) as c FROM usuarios")->fetch_assoc()['c'];
$productos = $mysqli->query("SELECT COUNT(*) as c FROM productos")->fetch_assoc()['c'];
$proveedores = $mysqli->query("SELECT COUNT(*) as c FROM proveedores")->fetch_assoc()['c'];
$plazas = $mysqli->query("SELECT COUNT(*) as c FROM plaza_comercializacion")->fetch_assoc()['c'];
$transacciones = $mysqli->query("SELECT COUNT(*) as c FROM transaccion")->fetch_assoc()['c'];
$ofertas = $mysqli->query("SELECT COUNT(*) as c FROM oferta")->fetch_assoc()['c'];
$alertas = $mysqli->query("SELECT COUNT(*) as c FROM alerta")->fetch_assoc()['c'];
$inventario = $mysqli->query("SELECT COUNT(*) as c FROM inventario")->fetch_assoc()['c'];

// Ventas por producto
$sqlVentas = "
  SELECT p.nombre_producto, SUM(t.cantidad) as total_vendido
  FROM transaccion t
  JOIN productos p ON p.id_producto = t.id_producto
  GROUP BY p.id_producto
  ORDER BY total_vendido DESC
  LIMIT 10
";
$resVentas = $mysqli->query($sqlVentas);
$labelsVentas = [];
$dataVentas = [];
while($row = $resVentas->fetch_assoc()){
  $labelsVentas[] = $row['nombre_producto'];
  $dataVentas[] = $row['total_vendido'];
}

// Stock disponible por producto
$sqlStock = "
  SELECT p.nombre_producto, i.stock
  FROM inventario i
  JOIN productos p ON p.id_producto = i.id_producto
  ORDER BY i.stock DESC
  LIMIT 10
";
$resStock = $mysqli->query($sqlStock);
$labelsStock = [];
$dataStock = [];
while($row = $resStock->fetch_assoc()){
  $labelsStock[] = $row['nombre_producto'];
  $dataStock[] = $row['stock'];
}
?>

<div class="dashboard">
  <h1>Agrolink - Dashboard</h1>

  <!-- Tarjetas resumen -->
  <div class="grid">
  <div class="card"><h3>Usuarios</h3><p><?= $usuarios ?></p><a href="usuarios.php" class="btn">Ver</a></div>
  <div class="card"><h3>Productos</h3><p><?= $productos ?></p><a href="productos.php" class="btn">Ver</a></div>
  <div class="card"><h3>Proveedores</h3><p><?= $proveedores ?></p><a href="proveedores.php" class="btn">Ver</a></div>
  <div class="card"><h3>Plazas</h3><p><?= $plazas ?></p><a href="plaza.php" class="btn">Ver</a></div>
  <div class="card"><h3>Transacciones</h3><p><?= $transacciones ?></p><a href="transaccion.php" class="btn">Ver</a></div>
  <div class="card"><h3>Ofertas</h3><p><?= $ofertas ?></p><a href="oferta.php" class="btn">Ver</a></div>
  <div class="card"><h3>Alertas</h3><p><?= $alertas ?></p><a href="alerta.php" class="btn">Ver</a></div>
  <div class="card"><h3>Inventario</h3><p><?= $inventario ?></p><a href="inventario.php" class="btn">Ver</a></div>
  </div>

  <!-- Gráficas -->
  <div class="charts">
    <div class="chart-card">
      <h3>Ventas por Producto</h3>
      <canvas id="chartVentas"></canvas>
    </div>

    <div class="chart-card">
      <h3>Stock Disponible</h3>
      <canvas id="chartStock"></canvas>
    </div>
  </div>
</div>

<script>
// Datos PHP -> JS
const labelsVentas = <?= json_encode($labelsVentas) ?>;
const dataVentas = <?= json_encode($dataVentas) ?>;

const labelsStock = <?= json_encode($labelsStock) ?>;
const dataStock = <?= json_encode($dataStock) ?>;

// Chart Ventas
new Chart(document.getElementById('chartVentas'), {
  type: 'bar',
  data: {
    labels: labelsVentas,
    datasets: [{
      label: 'Unidades Vendidas',
      data: dataVentas,
      backgroundColor: '#4d774e'
    }]
  }
});

// Chart Stock
new Chart(document.getElementById('chartStock'), {
  type: 'doughnut',
  data: {
    labels: labelsStock,
    datasets: [{
      label: 'Stock Disponible',
      data: dataStock,
      backgroundColor: ['#4d774e', '#6b4f4f', '#3e3e3e', '#a3b18a', '#ccd5ae']
    }]
  }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
