<?php
/**
 * views/suppliers/list.php
 * Listado de proveedores con datos reales de la tabla `suppliers`.
 */

require_once '../../config/connection.php';
require_once '../../models/Supplier.php';

/** @var PDO $conn */

$supplierModel = new Supplier($conn);
$suppliers     = $supplierModel->getAll();

$pageTitle    = 'Proveedores';
$pageSubtitle = 'Gestiona los proveedores de repuestos del taller';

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
      <h2 class="panel-title">Listado de proveedores</h2>
      <p class="panel-subtitle"><?= count($suppliers) ?> proveedores registrados</p>
    </div>
    <a href="/SharkMotors/views/suppliers/create.php" class="btn btn-primary">
      <?= icon('plus') ?>
      Nuevo proveedor
    </a>
  </div>

  <div class="table-wrapper">
    <table class="data-table">
      <thead>
        <tr>
          <th>Proveedor</th>
          <th>Ciudad</th>
          <th>Celular</th>
          <th>Estado</th>
          <th class="text-right">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($suppliers)): ?>
          <tr>
            <td colspan="5" class="empty-state">
              Aún no hay proveedores registrados.
              <a href="/SharkMotors/views/suppliers/create.php">Agrega el primero</a>.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($suppliers as $sup): ?>
            <tr>
              <td>
                <div class="cell-employee">
                  <span class="avatar-circle"><?= htmlspecialchars(strtoupper(substr($sup['name'] ?? '?', 0, 1))) ?></span>
                  <span><?= htmlspecialchars($sup['name'] ?? '—') ?></span>
                </div>
              </td>
              <td><?= htmlspecialchars($sup['city'] ?? '—') ?></td>
              <td><?= htmlspecialchars($sup['cellphone'] ?? '—') ?></td>
              <td>
                <?php if ((int) $sup['active'] === 1): ?>
                  <span class="badge badge-success">Activo</span>
                <?php else: ?>
                  <span class="badge badge-muted">Inactivo</span>
                <?php endif; ?>
              </td>
              <td class="text-right">
                <div class="row-actions">
                  <a href="/SharkMotors/views/suppliers/edit.php?id=<?= (int) $sup['id'] ?>" class="icon-btn" title="Editar">
                    <?= icon('pencil') ?>
                  </a>
                  <a href="/SharkMotors/views/suppliers/delete.php?id=<?= (int) $sup['id'] ?>" class="icon-btn icon-btn-danger" title="Eliminar">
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