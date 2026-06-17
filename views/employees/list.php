<?php
/**
 * views/employees/list.php
 * Listado de empleados con datos reales de la tabla `employees`.
 */

require_once '../../config/connection.php';
require_once '../../models/Employee.php';

/** @var PDO $conn */

$employeeModel = new Employee($conn);
$employees     = $employeeModel->getAll();

$pageTitle    = 'Empleados';
$pageSubtitle = 'Gestiona el equipo de mecánicos, técnicos y personal del taller';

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
      <h2 class="panel-title">Listado de empleados</h2>
      <p class="panel-subtitle"><?= count($employees) ?> empleados registrados</p>
    </div>
    <a href="/SharkMotors/views/employees/create.php" class="btn btn-primary">
      <?= icon('plus') ?>
      Nuevo empleado
    </a>
  </div>

  <div class="table-wrapper">
    <table class="data-table">
      <thead>
        <tr>
          <th>Empleado</th>
          <th>Ocupación</th>
          <th>Celular</th>
          <th>Usuario asociado</th>
          <th>Estado</th>
          <th class="text-right">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($employees)): ?>
          <tr>
            <td colspan="6" class="empty-state">
              Aún no hay empleados registrados.
              <a href="/SharkMotors/views/employees/create.php">Agrega el primero</a>.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($employees as $emp): ?>
            <tr>
              <td>
                <div class="cell-employee">
                  <span class="avatar-circle"><?= htmlspecialchars(strtoupper(substr($emp['name'] ?? '?', 0, 1))) ?></span>
                  <span><?= htmlspecialchars($emp['name'] ?? '—') ?></span>
                </div>
              </td>
              <td><?= htmlspecialchars($emp['ocupation'] ?? '—') ?></td>
              <td><?= htmlspecialchars($emp['cellphone'] ?? '—') ?></td>
              <td><?= htmlspecialchars($emp['user_name'] ?? 'Sin usuario') ?></td>
              <td>
                <?php if ((int) $emp['active'] === 1): ?>
                  <span class="badge badge-success">Activo</span>
                <?php else: ?>
                  <span class="badge badge-muted">Inactivo</span>
                <?php endif; ?>
              </td>
              <td class="text-right">
                <div class="row-actions">
                  <a href="/SharkMotors/views/employees/edit.php?id=<?= (int) $emp['id'] ?>" class="icon-btn" title="Editar">
                    <?= icon('pencil') ?>
                  </a>
                  <a href="/SharkMotors/views/employees/delete.php?id=<?= (int) $emp['id'] ?>" class="icon-btn icon-btn-danger" title="Eliminar">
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