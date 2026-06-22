<?php

require_once '../../config/connection.php';
require_once '../../models/WorkOrder.php';

/** @var PDO $conn */

$workOrderModel = new WorkOrder($conn);
$workOrders = $workOrderModel->getAll();

$pageTitle = 'Órdenes de trabajo';
$pageSubtitle = 'Gestiona las órdenes del taller';

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="panel table-card">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Órdenes de trabajo</h2>
            <p class="panel-subtitle"><?= count($workOrders) ?> órdenes registradas</p>
        </div>

        <a href="create.php" class="btn btn-primary">
            <?= icon('plus') ?>
            Nueva Orden
        </a>
    </div>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
            <tr>
                <th>Cliente</th>
                <th>Vehículo</th>
                <th>Placa</th>
                <th>Estado</th>
                <th>Técnico</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
            </thead>

            <tbody>

            <?php foreach ($workOrders as $order): ?>

                <?php

                $badge = 'badge-warning';

                if ($order['state'] === 'En Proceso') {
                    $badge = 'badge-primary';
                }

                if ($order['state'] === 'Finalizada') {
                    $badge = 'badge-success';
                }

                ?>

                <tr>

                    <td><?= htmlspecialchars($order['namecustomer']) ?></td>

                    <td><?= htmlspecialchars($order['vehicle']) ?></td>

                    <td><?= htmlspecialchars($order['plate']) ?></td>

                    <td>
                        <span class="badge <?= $badge ?>">
                            <?= htmlspecialchars($order['state']) ?>
                        </span>
                    </td>

                    <td>
                        <?= htmlspecialchars($order['employee_name'] ?? 'Sin asignar') ?>
                    </td>

                    <td>
                        <?= date('d/m/Y', strtotime($order['dateofentry'])) ?>
                    </td>

                    <td>

                        <div class="row-actions">

                            <a href="details.php?id=<?= $order['id'] ?>" class="icon-btn">
                                <?= icon('eye') ?>
                            </a>

                            <a href="edit.php?id=<?= $order['id'] ?>" class="icon-btn">
                                <?= icon('pencil') ?>
                            </a>

                            <a href="delete.php?id=<?= $order['id'] ?>" class="icon-btn icon-btn-danger">
                                <?= icon('trash') ?>
                            </a>

                        </div>

                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>
        </table>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>