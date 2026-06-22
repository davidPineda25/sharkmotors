<?php
/**
 * views/users/edit.php
 * Formulario para editar un usuario existente.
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

$errors = [];
$form = [
    'name'   => $user['name'],
    'mail'   => $user['mail'],
    'rol'    => $user['rol'],
    'active' => (string) $user['active'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['name']   = trim($_POST['name'] ?? '');
    $form['mail']   = trim($_POST['mail'] ?? '');
    $form['rol']    = $_POST['rol'] ?? '';
    $form['active'] = isset($_POST['active']) ? '1' : '0';

    if ($form['name'] === '') {
        $errors['name'] = 'El nombre es obligatorio.';
    }
    
    if (!filter_var($form['mail'], FILTER_VALIDATE_EMAIL)) {
        $errors['mail'] = 'Correo electrónico inválido.';
    }
    
    if ($form['rol'] === '') {
        $errors['rol'] = 'El rol es obligatorio.';
    }

    if (empty($errors)) {
        $userModel->update($id, $form);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Usuario actualizado correctamente.'];
        header('Location: /SharkMotors/views/users/list.php');
        exit;
    }
}

$pageTitle    = 'Editar usuario';
$pageSubtitle = 'Actualiza los datos del usuario';

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="panel form-card">
  <div class="panel-header">
    <div>
      <h2 class="panel-title">Editar usuario</h2>
      <p class="panel-subtitle">Modifica los datos del usuario</p>
    </div>
    <a href="/SharkMotors/views/users/list.php" class="btn btn-secondary">Cancelar</a>
  </div>

  <form method="post" class="form-grid" novalidate>
    <div class="form-group">
      <label for="name" class="form-label">Nombre del usuario</label>
      <input
        type="text" id="name" name="name" placeholder="Ej. David Pineda"
        class="form-input <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
        value="<?= htmlspecialchars($form['name']) ?>">
      <?php if (isset($errors['name'])): ?><p class="form-error"><?= $errors['name'] ?></p><?php endif; ?>
    </div>

    <div class="form-group">
      <label for="mail" class="form-label">Correo electrónico</label>
      <input
        type="email" id="mail" name="mail" placeholder="Ej. usuario@motors.com"
        class="form-input <?= isset($errors['mail']) ? 'is-invalid' : '' ?>"
        value="<?= htmlspecialchars($form['mail']) ?>">
      <?php if (isset($errors['mail'])): ?><p class="form-error"><?= $errors['mail'] ?></p><?php endif; ?>
    </div>

    <div class="form-group">
      <label for="rol" class="form-label">Rol</label>
      <select id="rol" name="rol" class="form-select <?= isset($errors['rol']) ? 'is-invalid' : '' ?>">
        <option value="">Selecciona un rol</option>
        <option value="Administrador" <?= $form['rol'] === 'Administrador' ? 'selected' : '' ?>>Administrador</option>
        <option value="Supervisor" <?= $form['rol'] === 'Supervisor' ? 'selected' : '' ?>>Supervisor</option>
        <option value="Empleado" <?= $form['rol'] === 'Empleado' ? 'selected' : '' ?>>Empleado</option>
        <option value="Recepcionista" <?= $form['rol'] === 'Recepcionista' ? 'selected' : '' ?>>Recepcionista</option>
      </select>
      <?php if (isset($errors['rol'])): ?><p class="form-error"><?= $errors['rol'] ?></p><?php endif; ?>
    </div>

    <div class="form-group">
      <span class="form-label">Estado</span>
      <label class="toggle-switch">
        <input type="checkbox" name="active" value="1" <?= $form['active'] === '1' ? 'checked' : '' ?>>
        <span class="toggle-track"><span class="toggle-thumb"></span></span>
        <span class="toggle-text">Usuario activo</span>
      </label>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">
        <?= icon('check') ?>
        Guardar cambios
      </button>
      <a href="/SharkMotors/views/users/list.php" class="btn btn-ghost">Cancelar</a>
    </div>
  </form>
</div>

<?php include '../../includes/footer.php'; ?>