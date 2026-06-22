<?php
/**
 * views/users/delete.php
 * Confirma y ejecuta la eliminación de un usuario.
 */

require_once '../../config/connection.php';
require_once '../../models/User.php';

/** @var PDO $conn */

$userModel = new User($conn);

$id   = (int) ($_GET['id'] ?? 0);
$user = $userModel->getById($id);

if (!$user) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Usuario no encontrado.'];
    header('Location: /SharkMotors/views/users/list.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userModel->delete($id);
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Usuario eliminado correctamente.'];
    header('Location: /SharkMotors/views/users/list.php');
    exit;
}

$pageTitle    = 'Eliminar usuario';
$pageSubtitle = 'Confirma la eliminación del usuario';

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="panel form-card">
  <div class="panel-header">
    <div>
      <h2 class="panel-title">Eliminar usuario</h2>
      <p class="panel-subtitle">Esta acción no se puede deshacer</p>
    </div>
    <a href="/SharkMotors/views/users/list.php" class="btn btn-secondary">Cancelar</a>
  </div>

  <p>
    ¿Estás seguro de que deseas eliminar al usuario
    <strong><?= htmlspecialchars($user['name']) ?></strong>?
  </p>

  <form method="post" class="form-actions">
    <button type="submit" class="btn btn-danger">
      <?= icon('trash') ?>
      Sí, eliminar
    </button>
    <a href="/SharkMotors/views/users/list.php" class="btn btn-ghost">Cancelar</a>
  </form>
</div>

<?php include '../../includes/footer.php'; ?>