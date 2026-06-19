<?php

require_once '../../config/connection.php';


/** @var PDO $conn */

$totalStock = (int) $conn->query('SELECT COALESCE(SUM(amount), 0) FROM spareparts')->fetchColumn();
$totalRefs  = (int) $conn->query('SELECT COUNT(*) FROM spareparts')->fetchColumn();

$activeOrders   = (int) $conn->query("SELECT COUNT(*) FROM workorders WHERE state <> 'Finalizada'")->fetchColumn();
$pendingOrders  = (int) $conn->query("SELECT COUNT(*) FROM workorders WHERE state = 'Pendiente'")->fetchColumn();

$criticalStock  = (int) $conn->query('SELECT COUNT(*) FROM spareparts WHERE amount <= stock_minimum')->fetchColumn();

$activeSuppliers   = (int) $conn->query('SELECT COUNT(*) FROM suppliers WHERE active = 1')->fetchColumn();
$inactiveSuppliers = (int) $conn->query('SELECT COUNT(*) FROM suppliers WHERE active = 0')->fetchColumn();



$recentOrders = $conn->query(
    "SELECT w.*, e.name AS employee_name
     FROM workorders w
     LEFT JOIN employees e ON e.id = w.employee_id
     ORDER BY w.dateofentry DESC
     LIMIT 5"
)->fetchAll();

$statusBadge = [
    'Finalizada'  => 'badge-success',
    'En Proceso'  => 'badge-info',
    'Pendiente'   => 'badge-warning',
];

/* ---- Stock de repuestos --------------------------------------------- */

$stockParts = $conn->query('SELECT * FROM spareparts ORDER BY amount ASC LIMIT 5')->fetchAll();
$maxAmount  = max(1, (int) $conn->query('SELECT COALESCE(MAX(amount), 1) FROM spareparts')->fetchColumn());

$pageTitle    = 'Dashboard';
include '../../includes/icons.php';

include '../../includes/header.php'; 
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Shark Motors</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

    <!-- <link rel="stylesheet" href="../../assets/css/dashboard.css"> -->
    <?php
    include '../../includes/navbar.php';
    // include '../../includes/sidebar.php';

    ?>

  <div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon teal"><?= icon('box') ?></div>
    <p class="stat-label">Repuestos en stock</p>
    <p class="stat-value"><?= $totalStock ?></p>
    <div class="stat-delta neutral"><?= $totalRefs ?> referencias en catálogo</div>
  </div>

  <div class="stat-card">
    <div class="stat-icon purple"><?= icon('clipboard') ?></div>
    <p class="stat-label">Órdenes activas</p>
    <p class="stat-value"><?= $activeOrders ?></p>
    <div class="stat-delta up"><?= icon('arrow-up') ?> <?= $pendingOrders ?> pendientes por iniciar</div>
  </div>

  <div class="stat-card">
    <div class="stat-icon red"><?= icon('alert') ?></div>
    <p class="stat-label">Stock crítico</p>
    <p class="stat-value"><?= $criticalStock ?></p>
    <div class="stat-delta <?= $criticalStock > 0 ? 'down' : 'neutral' ?>">
      <?= $criticalStock > 0 ? 'Requiere atención' : 'Todo en orden' ?>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon orange"><?= icon('truck') ?></div>
    <p class="stat-label">Proveedores</p>
    <p class="stat-value"><?= $activeSuppliers ?></p>
    <div class="stat-delta neutral"><?= $inactiveSuppliers ?> inactivo<?= $inactiveSuppliers === 1 ? '' : 's' ?></div>
  </div>
</div>

<div class="content-grid">
  <div class="panel">
    <div class="panel-header">
      <h2 class="panel-title">Órdenes recientes</h2>
      <a href="/SharkMotors/views/workorders/list.php" class="panel-link">Ver todas</a>
    </div>

    <div class="order-list">
      <?php if (empty($recentOrders)): ?>
        <p class="empty-state">Aún no hay órdenes de trabajo registradas.</p>
      <?php else: ?>
        <?php foreach ($recentOrders as $order): ?>
          <div class="order-item">
            <div class="order-avatar"><?= htmlspecialchars($order['plate'] ?? '—') ?></div>
            <div class="order-info">
              <p class="order-name"><?= htmlspecialchars($order['vehicle'] ?? 'Vehículo') ?></p>
              <p class="order-meta">
                <?= htmlspecialchars($order['namecustomer'] ?? 'Cliente') ?>
                · <?= htmlspecialchars($order['employee_name'] ?? 'Sin asignar') ?>
              </p>
            </div>
            <span class="badge <?= $statusBadge[$order['state']] ?? 'badge-muted' ?>">
              <?= htmlspecialchars($order['state'] ?? 'Sin estado') ?>
            </span>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>

  <div class="panel">
    <div class="panel-header">
      <h2 class="panel-title">Stock de repuestos</h2>
      <a href="/SharkMotors/views/spareparts/list.php" class="panel-link">Ver todo</a>
    </div>

    <div class="stock-list">
      <?php foreach ($stockParts as $part): ?>
        <?php
        $level = 'green';
        if ($part['amount'] <= $part['stock_minimum']) {
            $level = 'red';
        } elseif ($part['amount'] <= $part['stock_minimum'] * 2) {
            $level = 'orange';
        }
        $width = max(6, round(($part['amount'] / $maxAmount) * 100));
        ?>
        <div class="stock-item">
          <div class="stock-item-top">
            <span class="stock-name"><?= htmlspecialchars($part['name']) ?></span>
            <span class="stock-qty"><?= (int) $part['amount'] ?></span>
          </div>
          <div class="stock-bar">
            <div class="stock-bar-fill <?= $level ?>" style="width: <?= $width ?>%;"></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
</head>


<?php 
include '../../includes/footer.php'; 

?>