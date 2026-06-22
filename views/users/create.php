<?php

require_once '../../config/connection.php';
require_once '../../models/User.php';

/** @var PDO $conn */
$userModel = new User($conn);

$errors = [];

$form = [
    'name' => '',
    'mail' => '',
    'password' => '',
    'rol' => 'Administrador',
    'active' => '1'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $form['name'] = trim($_POST['name'] ?? '');
    $form['mail'] = trim($_POST['mail'] ?? '');
    $form['password'] = $_POST['password'] ?? '';
    $form['rol'] = $_POST['rol'] ?? '';
    $form['active'] = isset($_POST['active']) ? '1' : '0';

    if ($form['name'] === '') {
        $errors['name'] = 'El nombre es obligatorio.';
    }

    if (!filter_var($form['mail'], FILTER_VALIDATE_EMAIL)) {
        $errors['mail'] = 'Correo inválido.';
    }

    if (strlen($form['password']) < 6) {
        $errors['password'] = 'Mínimo 6 caracteres.';
    }

    if (empty($errors)) {

        $userModel->create($form);

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Usuario creado correctamente.'
        ];

        header('Location: /SharkMotors/views/users/list.php');
        exit;
    }
}

$pageTitle = 'Nuevo usuario';
$pageSubtitle = 'Registrar nuevo usuario';

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="panel form-card">

    <div class="panel-header">
        <div>
            <h2 class="panel-title">Nuevo usuario</h2>
            <p class="panel-subtitle">
                Completa los datos del usuario
            </p>
        </div>

        <a href="/SharkMotors/views/users/list.php"
           class="btn btn-secondary">
            Cancelar
        </a>
    </div>

    <form method="post" class="form-grid">

        <div class="form-group">
            <label class="form-label">Nombre</label>

            <input
                type="text"
                name="name"
                class="form-input"
                value="<?= htmlspecialchars($form['name']) ?>">
        </div>

        <div class="form-group">
            <label class="form-label">Correo</label>

            <input
                type="email"
                name="mail"
                class="form-input"
                value="<?= htmlspecialchars($form['mail']) ?>">
        </div>

        <div class="form-group">
            <label class="form-label">Contraseña</label>

            <input
                type="password"
                name="password"
                class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Rol</label>

            <select name="rol" class="form-select">
                <option>Administrador</option>
                <option>Recepcionista</option>
                <option>Mecánico</option>
            </select>
        </div>

        <div class="form-group">
            <span class="form-label">Estado</span>

            <label class="toggle-switch">
                <input
                    type="checkbox"
                    name="active"
                    value="1"
                    checked>

                <span class="toggle-track">
                    <span class="toggle-thumb"></span>
                </span>

                <span class="toggle-text">
                    Usuario activo
                </span>
            </label>
        </div>

        <div class="form-actions">

            <button type="submit" class="btn btn-primary">
                <?= icon('plus') ?>
                Guardar usuario
            </button>

            <a href="/SharkMotors/views/users/list.php"
               class="btn btn-ghost">
                Cancelar
            </a>

        </div>

    </form>

</div>

<?php include '../../includes/footer.php'; ?>