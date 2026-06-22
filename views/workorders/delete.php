<?php
/**
 * views/workorders/delete.php
 * Confirma y ejecuta la eliminación de una orden de trabajo.
 */

require_once '../../config/connection.php';
require_once '../../models/WorkOrder.php';

/** @var PDO $conn */

$workOrderModel = new WorkOrder($conn);

$id = (int) ($_GET['id'] ?? 0);

$workOrder = $workOrderModel->getById($id);

if (!$workOrder) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Orden de trabajo no encontrada.'
    ];

    header('Location: /SharkMotors/views/workorders/list.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $workOrderModel->delete($id);

    $_SESSION['flash'] = [
        'type' => 'success',
        'message' => 'Orden de trabajo eliminada correctamente.'
    ];

    header('Location: /SharkMotors/views/workorders/list.php');
    exit;
}

$pageTitle = 'Eliminar orden';
$pageSubtitle = 'Confirma la eliminación de la orden de trabajo';

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="panel form-card">

    <div class="panel-header">

        <div>
            <h2 class="panel-title">
                Eliminar orden de trabajo
            </h2>

            <p class="panel-subtitle">
                Esta acción no se puede deshacer
            </p>
        </div>

        <a href="/SharkMotors/views/workorders/list.php"
           class="btn btn-secondary">
            Cancelar
        </a>

    </div>

    <p>
        ¿Estás seguro de que deseas eliminar la orden de trabajo del cliente
        <strong>
            <?= htmlspecialchars($workOrder['namecustomer']) ?>
        </strong>
        con placa
        <strong>
            <?= htmlspecialchars($workOrder['plate']) ?>
        </strong>?
    </p>

    <form method="post" class="form-actions">

        <button type="submit" class="btn btn-danger">
            <?= icon('trash') ?>
            Sí, eliminar
        </button>

        <a href="/SharkMotors/views/workorders/list.php"
           class="btn btn-ghost">
            Cancelar
        </a>

    </form>

</div>

<?php include '../../includes/footer.php'; ?>