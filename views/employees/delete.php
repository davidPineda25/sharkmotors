<?php

require_once '../../config/connection.php';
require_once '../../models/Employee.php';

/** @var PDO $conn */

$employeeModel = new Employee($conn);
$id            = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$employee      = $employeeModel->getById($id);

if (!$employee) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'No se encontró el empleado solicitado.'];
    header('Location: /SharkMotors/views/employees/list.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employeeModel->delete($id);
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Empleado eliminado correctamente.'];
    header('Location: /SharkMotors/views/employees/list.php');
    exit;
}

$pageTitle    = 'Eliminar empleado';
$pageSubtitle = 'Esta acción no se puede deshacer';

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="panel confirm-card">
  <div class="confirm-icon"><?= icon('trash') ?></div>
  <h2 class="confirm-title">¿Eliminar este empleado?</h2>
  <p class="confirm-text">
    Estás por eliminar a <strong><?= htmlspecialchars($employee['name']) ?></strong>
    (<?= htmlspecialchars($employee['ocupation'] ?? 'sin ocupación registrada') ?>).
    Si tiene órdenes de trabajo asociadas, estas quedarán sin empleado asignado.
  </p>

  <form method="post" class="confirm-actions">
    <a href="/SharkMotors/views/employees/list.php" class="btn btn-secondary">Cancelar</a>
    <button type="submit" class="btn btn-danger">
      <?= icon('trash') ?>
      Sí, eliminar empleado
    </button>
  </form>
</div>

<?php include '../../includes/footer.php'; ?>