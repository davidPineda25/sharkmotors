<?php
/**
 * views/workorders/edit.php
 * Formulario para editar una orden de trabajo existente.
 */

require_once '../../config/connection.php';
require_once '../../models/WorkOrder.php';

/** @var PDO $conn */

$workOrderModel = new WorkOrder($conn);

$id = (int) ($_GET['id'] ?? 0);

$workOrder = $workOrderModel->getById($id);

if (!$workOrder) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Orden de trabajo no encontrada.'
    ];

    header('Location: /SharkMotors/views/workorders/list.php');
    exit;
}

$employees = $conn->query(
    'SELECT id, name FROM employees WHERE active = 1 ORDER BY name'
)->fetchAll();

$users = $conn->query(
    'SELECT id, name FROM users WHERE active = 1 ORDER BY name'
)->fetchAll();

$errors = [];

$form = [
    'namecustomer' => $workOrder['namecustomer'],
    'vehicle'      => $workOrder['vehicle'],
    'plate'        => $workOrder['plate'],
    'description'  => $workOrder['description'],
    'state'        => $workOrder['state'],
    'employee_id'  => $workOrder['employee_id'],
    'user_id'      => $workOrder['user_id'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $form['namecustomer'] = trim($_POST['namecustomer'] ?? '');
    $form['vehicle']      = trim($_POST['vehicle'] ?? '');
    $form['plate']        = trim($_POST['plate'] ?? '');
    $form['description']  = trim($_POST['description'] ?? '');
    $form['state']        = $_POST['state'] ?? 'Pendiente';
    $form['employee_id']  = $_POST['employee_id'] ?? '';
    $form['user_id']      = $_POST['user_id'] ?? '';

    if ($form['namecustomer'] === '') {
        $errors['namecustomer'] = 'El cliente es obligatorio.';
    }

    if ($form['vehicle'] === '') {
        $errors['vehicle'] = 'El vehículo es obligatorio.';
    }

    if ($form['plate'] === '') {
        $errors['plate'] = 'La placa es obligatoria.';
    }

    if (empty($errors)) {

        $workOrderModel->update($id, $form);

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Orden de trabajo actualizada correctamente.'
        ];

        header('Location: /SharkMotors/views/workorders/list.php');
        exit;
    }
}

$pageTitle = 'Editar orden';
$pageSubtitle = 'Actualiza los datos de la orden de trabajo';

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="panel form-card">

  <div class="panel-header">
    <div>
      <h2 class="panel-title">Editar orden de trabajo</h2>
      <p class="panel-subtitle">
        Modifica los datos de la orden
      </p>
    </div>

    <a href="/SharkMotors/views/workorders/list.php"
       class="btn btn-secondary">
      Cancelar
    </a>
  </div>

  <form method="post" class="form-grid" novalidate>

    <div class="form-group">
      <label for="namecustomer" class="form-label">
        Cliente
      </label>

      <input
        type="text"
        id="namecustomer"
        name="namecustomer"
        placeholder="Ej. Juan Pérez"
        class="form-input <?= isset($errors['namecustomer']) ? 'is-invalid' : '' ?>"
        value="<?= htmlspecialchars($form['namecustomer']) ?>">

      <?php if (isset($errors['namecustomer'])): ?>
        <p class="form-error"><?= $errors['namecustomer'] ?></p>
      <?php endif; ?>
    </div>

    <div class="form-group">
      <label for="vehicle" class="form-label">
        Vehículo
      </label>

      <input
        type="text"
        id="vehicle"
        name="vehicle"
        placeholder="Ej. Kia Picanto"
        class="form-input <?= isset($errors['vehicle']) ? 'is-invalid' : '' ?>"
        value="<?= htmlspecialchars($form['vehicle']) ?>">

      <?php if (isset($errors['vehicle'])): ?>
        <p class="form-error"><?= $errors['vehicle'] ?></p>
      <?php endif; ?>
    </div>

    <div class="form-group">
      <label for="plate" class="form-label">
        Placa
      </label>

      <input
        type="text"
        id="plate"
        name="plate"
        placeholder="Ej. ABC123"
        class="form-input <?= isset($errors['plate']) ? 'is-invalid' : '' ?>"
        value="<?= htmlspecialchars($form['plate']) ?>">

      <?php if (isset($errors['plate'])): ?>
        <p class="form-error"><?= $errors['plate'] ?></p>
      <?php endif; ?>
    </div>

    <div class="form-group">
      <label for="state" class="form-label">
        Estado
      </label>

      <select
        id="state"
        name="state"
        class="form-select">

        <option value="Pendiente"
            <?= $form['state'] === 'Pendiente' ? 'selected' : '' ?>>
            Pendiente
        </option>

        <option value="En Proceso"
            <?= $form['state'] === 'En Proceso' ? 'selected' : '' ?>>
            En Proceso
        </option>

        <option value="Finalizada"
            <?= $form['state'] === 'Finalizada' ? 'selected' : '' ?>>
            Finalizada
        </option>

      </select>
    </div>

    <div class="form-group">
      <label for="employee_id" class="form-label">
        Técnico asignado
      </label>

      <select
        id="employee_id"
        name="employee_id"
        class="form-select">

        <option value="">
          Seleccionar técnico
        </option>

        <?php foreach ($employees as $employee): ?>

          <option
            value="<?= (int) $employee['id'] ?>"
            <?= (string)$form['employee_id'] === (string)$employee['id'] ? 'selected' : '' ?>>

            <?= htmlspecialchars($employee['name']) ?>

          </option>

        <?php endforeach; ?>

      </select>
    </div>

    <div class="form-group">
      <label for="user_id" class="form-label">
        Usuario responsable
      </label>

      <select
        id="user_id"
        name="user_id"
        class="form-select">

        <option value="">
          Seleccionar usuario
        </option>

        <?php foreach ($users as $user): ?>

          <option
            value="<?= (int) $user['id'] ?>"
            <?= (string)$form['user_id'] === (string)$user['id'] ? 'selected' : '' ?>>

            <?= htmlspecialchars($user['name']) ?>

          </option>

        <?php endforeach; ?>

      </select>
    </div>

    <div class="form-group" style="grid-column: 1 / -1;">
      <label for="description" class="form-label">
        Descripción
      </label>

      <textarea
        id="description"
        name="description"
        rows="5"
        class="form-input"
        placeholder="Describe el trabajo a realizar..."><?= htmlspecialchars($form['description']) ?></textarea>
    </div>

    <div class="form-actions">

      <button type="submit" class="btn btn-primary">
        <?= icon('check') ?>
        Guardar cambios
      </button>

      <a href="/SharkMotors/views/workorders/list.php"
         class="btn btn-ghost">
        Cancelar
      </a>

    </div>

  </form>

</div>

<?php include '../../includes/footer.php'; ?>