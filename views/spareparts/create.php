<?php
/**
 * views/spareparts/create.php
 * Formulario para registrar un nuevo repuesto.
 */

require_once '../../config/connection.php';
require_once '../../models/SparePart.php';

/** @var PDO $conn */

$sparePartModel = new SparePart($conn);
$suppliers      = $conn->query('SELECT id, name FROM suppliers ORDER BY name')->fetchAll();

$errors = [];
$form = [
    'name'           => '',
    'reference'      => '',
    'brand'          => '',
    'amount'         => '',
    'stock_minimum'  => '',
    'price_purchase' => '',
    'price_sale'     => '',
    'supplier_id'    => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['name']           = trim($_POST['name'] ?? '');
    $form['reference']      = trim($_POST['reference'] ?? '');
    $form['brand']          = trim($_POST['brand'] ?? '');
    $form['amount']         = trim($_POST['amount'] ?? '');
    $form['stock_minimum']  = trim($_POST['stock_minimum'] ?? '');
    $form['price_purchase'] = trim($_POST['price_purchase'] ?? '');
    $form['price_sale']     = trim($_POST['price_sale'] ?? '');
    $form['supplier_id']    = $_POST['supplier_id'] ?? '';

    if ($form['name'] === '') {
        $errors['name'] = 'El nombre es obligatorio.';
    }
    if ($form['amount'] === '' || !ctype_digit($form['amount'])) {
        $errors['amount'] = 'Ingresa una cantidad válida.';
    }
    if ($form['stock_minimum'] === '' || !ctype_digit($form['stock_minimum'])) {
        $errors['stock_minimum'] = 'Ingresa un stock mínimo válido.';
    }
    if ($form['price_purchase'] === '' || !is_numeric($form['price_purchase'])) {
        $errors['price_purchase'] = 'Ingresa un precio de compra válido.';
    }
    if ($form['price_sale'] === '' || !is_numeric($form['price_sale'])) {
        $errors['price_sale'] = 'Ingresa un precio de venta válido.';
    }

    if (empty($errors)) {
        $sparePartModel->create($form);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Repuesto creado correctamente.'];
        header('Location: /SharkMotors/views/spareparts/list.php');
        exit;
    }
}

$pageTitle    = 'Nuevo repuesto';
$pageSubtitle = 'Registra un nuevo repuesto en el inventario';

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="panel form-card">
  <div class="panel-header">
    <div>
      <h2 class="panel-title">Nuevo repuesto</h2>
      <p class="panel-subtitle">Completa los datos del repuesto</p>
    </div>
    <a href="/SharkMotors/views/spareparts/list.php" class="btn btn-secondary">Cancelar</a>
  </div>

  <form method="post" class="form-grid" novalidate>
    <div class="form-group">
      <label for="name" class="form-label">Nombre del repuesto</label>
      <input
        type="text" id="name" name="name" placeholder="Ej. Filtro de Aceite"
        class="form-input <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
        value="<?= htmlspecialchars($form['name']) ?>">
      <?php if (isset($errors['name'])): ?><p class="form-error"><?= $errors['name'] ?></p><?php endif; ?>
    </div>

    <div class="form-group">
      <label for="reference" class="form-label">Referencia</label>
      <input
        type="text" id="reference" name="reference" placeholder="Ej. FA-001"
        class="form-input"
        value="<?= htmlspecialchars($form['reference']) ?>">
    </div>

    <div class="form-group">
      <label for="brand" class="form-label">Marca</label>
      <input
        type="text" id="brand" name="brand" placeholder="Ej. Bosch"
        class="form-input"
        value="<?= htmlspecialchars($form['brand']) ?>">
    </div>

    <div class="form-group">
      <label for="supplier_id" class="form-label">Proveedor</label>
      <select id="supplier_id" name="supplier_id" class="form-select">
        <option value="">Sin proveedor asociado</option>
        <?php foreach ($suppliers as $sup): ?>
          <option value="<?= (int) $sup['id'] ?>" <?= (string) $form['supplier_id'] === (string) $sup['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($sup['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="form-group">
      <label for="amount" class="form-label">Cantidad en stock</label>
      <input
        type="number" id="amount" name="amount" placeholder="Ej. 50" min="0"
        class="form-input <?= isset($errors['amount']) ? 'is-invalid' : '' ?>"
        value="<?= htmlspecialchars($form['amount']) ?>">
      <?php if (isset($errors['amount'])): ?><p class="form-error"><?= $errors['amount'] ?></p><?php endif; ?>
    </div>

    <div class="form-group">
      <label for="stock_minimum" class="form-label">Stock mínimo</label>
      <input
        type="number" id="stock_minimum" name="stock_minimum" placeholder="Ej. 10" min="0"
        class="form-input <?= isset($errors['stock_minimum']) ? 'is-invalid' : '' ?>"
        value="<?= htmlspecialchars($form['stock_minimum']) ?>">
      <?php if (isset($errors['stock_minimum'])): ?><p class="form-error"><?= $errors['stock_minimum'] ?></p><?php endif; ?>
    </div>

    <div class="form-group">
      <label for="price_purchase" class="form-label">Precio de compra</label>
      <input
        type="number" id="price_purchase" name="price_purchase" placeholder="Ej. 15000" min="0" step="0.01"
        class="form-input <?= isset($errors['price_purchase']) ? 'is-invalid' : '' ?>"
        value="<?= htmlspecialchars($form['price_purchase']) ?>">
      <?php if (isset($errors['price_purchase'])): ?><p class="form-error"><?= $errors['price_purchase'] ?></p><?php endif; ?>
    </div>

    <div class="form-group">
      <label for="price_sale" class="form-label">Precio de venta</label>
      <input
        type="number" id="price_sale" name="price_sale" placeholder="Ej. 25000" min="0" step="0.01"
        class="form-input <?= isset($errors['price_sale']) ? 'is-invalid' : '' ?>"
        value="<?= htmlspecialchars($form['price_sale']) ?>">
      <?php if (isset($errors['price_sale'])): ?><p class="form-error"><?= $errors['price_sale'] ?></p><?php endif; ?>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">
        <?= icon('plus') ?>
        Guardar repuesto
      </button>
      <a href="/SharkMotors/views/spareparts/list.php" class="btn btn-ghost">Cancelar</a>
    </div>
  </form>
</div>

<?php include '../../includes/footer.php'; ?>