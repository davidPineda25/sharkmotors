<?php

require_once '../../config/connection.php';
require_once '../../models/WorkOrder.php';

/** @var PDO $conn */
$workOrderModel = new WorkOrder($conn);

$id = (int)($_GET['id'] ?? 0);

$order = $workOrderModel->getById($id);

if (!$order) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Orden de trabajo no encontrada.'
    ];

    header('Location: /SharkMotors/views/workorders/list.php');
    exit;
}

$pageTitle = 'Detalle de orden';
$pageSubtitle = 'Consulta la información completa de la orden';

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="panel form-card">
    <link rel="stylesheet" href="../../assets/css/style.css">

    <div class="panel-header">

        <div>

            <h2 class="panel-title">
                Orden #<?= $order['id'] ?>
            </h2>

            <p class="panel-subtitle">
                Cliente: <?= htmlspecialchars($order['namecustomer']) ?>
            </p>

        </div>

        <div class="row-actions">

            <a href="/SharkMotors/views/workorders/edit.php?id=<?= $order['id'] ?>"
               class="btn btn-primary">
                <?= icon('pencil') ?>
                Editar
            </a>

            <a href="/SharkMotors/views/workorders/list.php"
               class="btn btn-secondary">
                Volver
            </a>

        </div>

    </div>

    <?php
    $badgeClass = 'badge-warning';

    if ($order['state'] === 'Finalizada') {
        $badgeClass = 'badge-success';
    }

    if ($order['state'] === 'En Proceso') {
        $badgeClass = 'badge-info';
    }
    ?>

    <div class="details-status">

        <span class="status-badge <?= $badgeClass ?>">
            <?= htmlspecialchars($order['state']) ?>
        </span>

    </div>

    <div class="details-grid">

        <div class="detail-card">

            <span class="detail-label">
                Cliente
            </span>

            <span class="detail-value">
                <?= htmlspecialchars($order['namecustomer']) ?>
            </span>

        </div>

        <div class="detail-card">

            <span class="detail-label">
                Vehículo
            </span>

            <span class="detail-value">
                <?= htmlspecialchars($order['vehicle']) ?>
            </span>

        </div>

        <div class="detail-card">

            <span class="detail-label">
                Placa
            </span>

            <span class="detail-value">
                <?= htmlspecialchars($order['plate']) ?>
            </span>

        </div>

        <div class="detail-card">

            <span class="detail-label">
                Fecha ingreso
            </span>

            <span class="detail-value">
                <?= date('d/m/Y', strtotime($order['dateofentry'])) ?>
            </span>

        </div>

        <div class="detail-card">

            <span class="detail-label">
                Técnico asignado
            </span>

            <span class="detail-value">
                <?= htmlspecialchars($order['employee_name'] ?? 'Sin asignar') ?>
            </span>

        </div>

        <div class="detail-card">

            <span class="detail-label">
                Usuario responsable
            </span>

            <span class="detail-value">
                <?= htmlspecialchars($order['user_name'] ?? 'Sin asignar') ?>
            </span>

        </div>

    </div>

    <div class="panel section-panel">

        <h3 class="section-title">
            Descripción del trabajo
        </h3>

        <div class="description-box">

            <?= nl2br(htmlspecialchars($order['description'])) ?>

        </div>

    </div>

</div>

<?php include '../../includes/footer.php'; ?>