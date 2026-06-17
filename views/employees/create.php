<?php
/**
 * views/employees/create.php
 * Formulario para registrar un nuevo empleado.
 */

require_once '../../config/connection.php';
require_once '../../models/Employee.php';

/** @var PDO $conn */

$employeeModel = new Employee($conn);
$users         = $conn->query('SELECT id, name FROM users ORDER BY name')->fetchAll();

$errors = [];
$form = [
    'name'      => '',
    'ocupation' => '',
    'cellphone' => '',
    'active'    => '1',
    'user_id'   => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['name']      = trim($_POST['name'] ?? '');
    $form['ocupation'] = trim($_POST['ocupation'] ?? '');
    $form['cellphone'] = trim($_POST['cellphone'] ?? '');
    $form['active']    = isset($_POST['active']) ? '1' : '0';
    $form['user_id']   = $_POST['user_id'] ?? '';

    if ($form['name'] === '') {
        $errors['name'] = 'El nombre es obligatorio.';
    }
    if ($form['ocupation'] === '') {
        $errors['ocupation'] = 'La ocupación es obligatoria.';
    }
    if ($form['cellphone'] !== '' && !preg_match('/^[0-9+\s-]{7,15}$/', $form['cellphone'])) {
        $errors['cellphone'] = 'Ingresa un número de celular válido.';
    }

    if (empty($errors)) {
        $employeeModel->create($form);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Empleado creado correctamente.'];
        header('Location: /SharkMotors/views/employees/list.php');
        exit;
    }
}

$pageTitle    = 'Nuevo empleado';
$pageSubtitle = 'Registra un nuevo integrante del equipo del taller';

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="panel form-card">
  <div class="panel-header">
    <div>
      <h2 class="panel-title">Nuevo empleado</h2>
      <p class="panel-subtitle">Completa los datos del empleado</p>
    </div>
    <a href="/SharkMotors/views/employees/list.php" class="btn btn-secondary">Cancelar</a>
  </div>

  <form method="post" class="form-grid" novalidate>
    <div class="form-group">
      <label for="name" class="form-label">Nombre completo</label>
      <input
        type="text" id="name" name="name" placeholder="Ej. Juan Pérez"
        class="form-input <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
        value="<?= htmlspecialchars($form['name']) ?>">
      <?php if (isset($errors['name'])): ?><p class="form-error"><?= $errors['name'] ?></p><?php endif; ?>
    </div>

    <div class="form-group">
      <label for="ocupation" class="form-label">Ocupación</label>
      <input
        type="text" id="ocupation" name="ocupation" placeholder="Ej. Mecánico"
        class="form-input <?= isset($errors['ocupation']) ? 'is-invalid' : '' ?>"
        value="<?= htmlspecialchars($form['ocupation']) ?>">
      <?php if (isset($errors['ocupation'])): ?><p class="form-error"><?= $errors['ocupation'] ?></p><?php endif; ?>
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
      <label for="user_id" class="form-label">Usuario asociado</label>
      <select id="user_id" name="user_id" class="form-select">
        <option value="">Sin usuario asociado</option>
        <?php foreach ($users as $u): ?>
          <option value="<?= (int) $u['id'] ?>" <?= (string) $form['user_id'] === (string) $u['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($u['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="form-group">
      <span class="form-label">Estado</span>
      <label class="toggle-switch">
        <input type="checkbox" name="active" value="1" <?= $form['active'] === '1' ? 'checked' : '' ?>>
        <span class="toggle-track"><span class="toggle-thumb"></span></span>
        <span class="toggle-text">Empleado activo</span>
      </label>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">
        <?= icon('plus') ?>
        Guardar empleado
      </button>
      <a href="/SharkMotors/views/employees/list.php" class="btn btn-ghost">Cancelar</a>
    </div>
  </form>
</div>

<?php include '../../includes/footer.php'; ?>