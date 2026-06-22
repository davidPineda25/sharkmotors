<?php
/**
 * views/suppliers/edit.php
 * Formulario para editar un proveedor existente.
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

$errors = [];
$form = [
    'name'      => $supplier['name'],
    'cellphone' => $supplier['cellphone'],
    'city'      => $supplier['city'],
    'active'    => (string) $supplier['active'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['name']      = trim($_POST['name'] ?? '');
    $form['cellphone'] = trim($_POST['cellphone'] ?? '');
    $form['city']      = trim($_POST['city'] ?? '');
    $form['active']    = isset($_POST['active']) ? '1' : '0';

    if ($form['name'] === '') {
        $errors['name'] = 'El nombre es obligatorio.';
    }
    if ($form['city'] === '') {
        $errors['city'] = 'La ciudad es obligatoria.';
    }
    if ($form['cellphone'] !== '' && !preg_match('/^[0-9+\s-]{7,15}$/', $form['cellphone'])) {
        $errors['cellphone'] = 'Ingresa un número de celular válido.';
    }

    if (empty($errors)) {
        $supplierModel->update($id, $form);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Proveedor actualizado correctamente.'];
        header('Location: /SharkMotors/views/suppliers/list.php');
        exit;
    }
}

$pageTitle    = 'Editar proveedor';
$pageSubtitle = 'Actualiza los datos del proveedor';

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="panel form-card">
  <div class="panel-header">
    <div>
      <h2 class="panel-title">Editar proveedor</h2>
      <p class="panel-subtitle">Modifica los datos del proveedor</p>
    </div>
    <a href="/SharkMotors/views/suppliers/list.php" class="btn btn-secondary">Cancelar</a>
  </div>

  <form method="post" class="form-grid" novalidate>
    <div class="form-group">
      <label for="name" class="form-label">Nombre del proveedor</label>
      <input
        type="text" id="name" name="name" placeholder="Ej. Repuestos Bogotá"
        class="form-input <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
        value="<?= htmlspecialchars($form['name']) ?>">
      <?php if (isset($errors['name'])): ?><p class="form-error"><?= $errors['name'] ?></p><?php endif; ?>
    </div>

    <div class="form-group">
      <label for="city" class="form-label">Ciudad</label>
      <input
        type="text" id="city" name="city" placeholder="Ej. Bogotá"
        class="form-input <?= isset($errors['city']) ? 'is-invalid' : '' ?>"
        value="<?= htmlspecialchars($form['city']) ?>">
      <?php if (isset($errors['city'])): ?><p class="form-error"><?= $errors['city'] ?></p><?php endif; ?>
    </div>

    <div class="form-group">
      <label for="cellphone" class="form-label">Celular</label>
      <input
        type="text" id="cellphone" name="cellphone" placeholder="Ej. 3101234567"
        class="form-input <?= isset($errors['cellphone']) ? 'is-invalid' : '' ?>"
        value="<?= htmlspecialchars($form['cellphone']) ?>">
      <?php if (isset($errors['cellphone'])): ?><p class="form-error"><?= $errors['cellphone'] ?></p><?php endif; ?>
    </div>

    <div class="form-group">
      <span class="form-label">Estado</span>
      <label class="toggle-switch">
        <input type="checkbox" name="active" value="1" <?= $form['active'] === '1' ? 'checked' : '' ?>>
        <span class="toggle-track"><span class="toggle-thumb"></span></span>
        <span class="toggle-text">Proveedor activo</span>
      </label>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">
        <?= icon('check') ?>
        Guardar cambios
      </button>
      <a href="/SharkMotors/views/suppliers/list.php" class="btn btn-ghost">Cancelar</a>
    </div>
  </form>
</div>

<?php include '../../includes/footer.php'; ?>