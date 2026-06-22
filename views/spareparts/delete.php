<?php
/**
 * views/spareparts/delete.php
 * Confirma y ejecuta la eliminación de un repuesto.
 */

require_once '../../config/connection.php';
require_once '../../models/SparePart.php';

/** @var PDO $conn */

$sparePartModel = new SparePart($conn);

$id   = (int) ($_GET['id'] ?? 0);
$part = $sparePartModel->getById($id);

if (!$part) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Repuesto no encontrado.'];
    header('Location: /SharkMotors/views/spareparts/list.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sparePartModel->delete($id);
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Repuesto eliminado correctamente.'];
    header('Location: /SharkMotors/views/spareparts/list.php');
    exit;
}

$pageTitle    = 'Eliminar repuesto';
$pageSubtitle = 'Confirma la eliminación del repuesto';

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="panel form-card">
  <div class="panel-header">
    <div>
      <h2 class="panel-title">Eliminar repuesto</h2>
      <p class="panel-subtitle">Esta acción no se puede deshacer</p>
    </div>
    <a href="/SharkMotors/views/spareparts/list.php" class="btn btn-secondary">Cancelar</a>
  </div>

  <p>
    ¿Estás seguro de que deseas eliminar el repuesto
    <strong><?= htmlspecialchars($part['name']) ?></strong>?
  </p>

  <form method="post" class="form-actions">
    <button type="submit" class="btn btn-danger">
      <?= icon('trash') ?>
      Sí, eliminar
    </button>
    <a href="/SharkMotors/views/spareparts/list.php" class="btn btn-ghost">Cancelar</a>
  </form>
</div>

<?php include '../../includes/footer.php'; ?>