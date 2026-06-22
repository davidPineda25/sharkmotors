<?php

require_once '../../config/connection.php';
require_once '../../models/User.php';

/** @var PDO $conn */

$userModel = new User($conn);
$users     = $userModel->getAll();

$pageTitle    = 'Usuarios';
$pageSubtitle = 'Gestiona los usuarios del sistema';

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<?php if (!empty($_SESSION['flash'])): ?>
  <div class="alert alert-<?= htmlspecialchars($_SESSION['flash']['type']) ?>">
    <?= icon($_SESSION['flash']['type'] === 'success' ? 'check-circle' : 'x-circle') ?>
    <span><?= htmlspecialchars($_SESSION['flash']['message']) ?></span>
  </div>
  <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

<div class="panel table-card">
  <div class="panel-header">
    <div>
      <h2 class="panel-title">Listado de usuarios</h2>
      <p class="panel-subtitle"><?= count($users) ?> usuarios registrados</p>
    </div>
    <a href="/SharkMotors/views/users/create.php" class="btn btn-primary">
      <?= icon('plus') ?>
      Nuevo usuario
    </a>
  </div>

  <div class="table-wrapper">
    <table class="data-table">
      <thead>
        <tr>
          <th>Usuario</th>
          <th>Correo</th>
          <th>Rol</th>
          <th>Estado</th>
          <th class="text-right">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($users)): ?>
          <tr>
            <td colspan="5" class="empty-state">
              Aún no hay usuarios registrados.
              <a href="/SharkMotors/views/users/create.php">Agrega el primero</a>.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($users as $user): ?>
            <tr>
              <td>
                <div class="cell-employee">
                  <span class="avatar-circle"><?= htmlspecialchars(strtoupper(substr($user['name'] ?? '?', 0, 1))) ?></span>
                  <span><?= htmlspecialchars($user['name'] ?? '—') ?></span>
                </div>
              </td>
              <td><?= htmlspecialchars($user['mail'] ?? '—') ?></td>
              <td>
                <?php 
                $rol = $user['rol'] ?? '—';
                $badgeClass = match($rol) {
                    'Administrador' => 'badge-danger',
                    'Supervisor'    => 'badge-warning',
                    'Empleado'      => 'badge-secondary',
                    'Recepcionista' => 'badge-info',
                    default         => 'badge-muted'
                };
                ?>
                <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($rol) ?></span>
              </td>
              <td>
                <?php if ((int) $user['active'] === 1): ?>
                  <span class="badge badge-success">Activo</span>
                <?php else: ?>
                  <span class="badge badge-muted">Inactivo</span>
                <?php endif; ?>
              </td>
              <td class="text-right">
                <div class="row-actions">
                  <a href="/SharkMotors/views/users/edit.php?id=<?= (int) $user['id'] ?>" class="icon-btn" title="Editar">
                    <?= icon('pencil') ?>
                  </a>
                  <a href="/SharkMotors/views/users/delete.php?id=<?= (int) $user['id'] ?>" class="icon-btn icon-btn-danger" title="Eliminar">
                    <?= icon('trash') ?>
                  </a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include '../../includes/footer.php'; ?>