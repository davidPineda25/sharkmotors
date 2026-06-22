<?php
/**
 * views/suppliers/delete.php
 * Confirma y ejecuta la eliminación de un proveedor.
 */

require_once '../../config/connection.php';
require_once '../../models/Supplier.php';

/** @var PDO $conn */

$supplierModel = new Supplier($conn);

$id       = (int) ($_GET['id'] ?? 0);
$supplier = $supplierModel->getById($id);

if (!$supplier) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Proveedor no encontrado.'];
    header('Location: /SharkMotors/views/suppliers/list.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $supplierModel->delete($id);
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Proveedor eliminado correctamente.'];
    header('Location: /SharkMotors/views/suppliers/list.php');
    exit;
}

$pageTitle    = 'Eliminar proveedor';
$pageSubtitle = 'Confirma la eliminación del proveedor';

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="panel form-card">
  <div class="panel-header">
    <div>
      <h2 class="panel-title">Eliminar proveedor</h2>
      <p class="panel-subtitle">Esta acción no se puede deshacer</p>
    </div>
    <a href="/SharkMotors/views/suppliers/list.php" class="btn btn-secondary">Cancelar</a>
  </div>

  <p>
    ¿Estás seguro de que deseas eliminar al proveedor
    <strong><?= htmlspecialchars($supplier['name']) ?></strong>?
  </p>

  <form method="post" class="form-actions">
    <button type="submit" class="btn btn-danger">
      <?= icon('trash') ?>
      Sí, eliminar
    </button>
    <a href="/SharkMotors/views/suppliers/list.php" class="btn btn-ghost">Cancelar</a>
  </form>
</div>

<?php include '../../includes/footer.php'; ?>