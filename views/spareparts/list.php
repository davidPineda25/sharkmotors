<?php
/**
 * views/spareparts/list.php
 * Listado de repuestos con datos reales de la tabla `spareparts`.
 */

require_once '../../config/connection.php';
require_once '../../models/SparePart.php';

/** @var PDO $conn */

$sparePartModel = new SparePart($conn);
$spareParts     = $sparePartModel->getAll();

$pageTitle    = 'Repuestos';
$pageSubtitle = 'Gestiona el inventario de repuestos del taller';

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
      <h2 class="panel-title">Listado de repuestos</h2>
      <p class="panel-subtitle"><?= count($spareParts) ?> repuestos registrados</p>
    </div>
    <a href="/SharkMotors/views/spareparts/create.php" class="btn btn-primary">
      <?= icon('plus') ?>
      Nuevo repuesto
    </a>
  </div>

  <div class="table-wrapper">
    <table class="data-table">
      <thead>
        <tr>
          <th>Repuesto</th>
          <th>Referencia</th>
          <th>Marca</th>
          <th>Proveedor</th>
          <th>Stock</th>
          <th>Precio venta</th>
          <th class="text-right">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($spareParts)): ?>
          <tr>
            <td colspan="7" class="empty-state">
              Aún no hay repuestos registrados.
              <a href="/SharkMotors/views/spareparts/create.php">Agrega el primero</a>.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($spareParts as $part): ?>
            <?php
            $level = 'green';
            if ($part['amount'] <= $part['stock_minimum']) {
                $level = 'red';
            } elseif ($part['amount'] <= $part['stock_minimum'] * 2) {
                $level = 'orange';
            }
            ?>
            <tr>
              <td>
                <div class="cell-employee">
                  <span class="avatar-circle"><?= htmlspecialchars(strtoupper(substr($part['name'] ?? '?', 0, 1))) ?></span>
                  <span><?= htmlspecialchars($part['name'] ?? '—') ?></span>
                </div>
              </td>
              <td><?= htmlspecialchars($part['reference'] ?? '—') ?></td>
              <td><?= htmlspecialchars($part['brand'] ?? '—') ?></td>
              <td><?= htmlspecialchars($part['supplier_name'] ?? 'Sin proveedor') ?></td>
              <td>
                <div class="stock-item">
                  <div class="stock-item-top">
                    <span class="stock-qty"><?= (int) $part['amount'] ?></span>
                  </div>
                  <div class="stock-bar">
                    <div class="stock-bar-fill <?= $level ?>" style="width: <?= max(6, min(100, (int) $part['amount'])) ?>%;"></div>
                  </div>
                </div>
              </td>
              <td>$<?= number_format((float) $part['price_sale'], 0, ',', '.') ?></td>
              <td class="text-right">
                <div class="row-actions">
                  <a href="/SharkMotors/views/spareparts/edit.php?id=<?= (int) $part['id'] ?>" class="icon-btn" title="Editar">
                    <?= icon('pencil') ?>
                  </a>
                  <a href="/SharkMotors/views/spareparts/delete.php?id=<?= (int) $part['id'] ?>" class="icon-btn icon-btn-danger" title="Eliminar">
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