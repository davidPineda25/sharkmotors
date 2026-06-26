<?php

$currentDir = basename(dirname($_SERVER['SCRIPT_NAME']));

function navClass(string $section, string $currentDir): string
{
    return $section === $currentDir ? 'nav-link active' : 'nav-link';
}

$initials = 'DM';
$displayName = 'Invitado';
$displayRole = 'Sin sesión';

if (!empty($_SESSION['user_name'])) {
    $displayName = $_SESSION['user_name'];
    $displayRole = $_SESSION['user_rol'] ?? 'Usuario';
    $parts = preg_split('/\s+/', trim($displayName));
    $initials = strtoupper(substr($parts[0] ?? 'D', 0, 1) . substr($parts[1] ?? '', 0, 1));
}
?>
<aside class="sidebar">
  <link rel="stylesheet" href="/SharkMotors/assets/css/style.css">
  <div class="sidebar-brand">
    <span class="brand-mark">SM</span>
    <span class="brand-name">Shark Motors</span>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-group">
      <p class="nav-group-title">General</p>
      <a href="/SharkMotors/views/dashboard/dashboard.php" class="<?= navClass('dashboard', $currentDir) ?>">
        <?= icon('dashboard') ?>
        <span>Dashboard</span>
      </a>
      <a href="/SharkMotors/views/workorders/list.php" class="<?= navClass('workorders', $currentDir) ?>">
        <?= icon('clipboard') ?>
        <span>Órdenes de trabajo</span>
      </a>
    </div>

    <div class="nav-group">
      <p class="nav-group-title">Inventario</p>
      <a href="/SharkMotors/views/spareparts/list.php" class="<?= navClass('spareparts', $currentDir) ?>">
        <?= icon('box') ?>
        <span>Repuestos</span>
      </a>
      <a href="/SharkMotors/views/suppliers/list.php" class="<?= navClass('suppliers', $currentDir) ?>">
        <?= icon('truck') ?>
        <span>Proveedores</span>
      </a>
    </div>

    <div class="nav-group">
      <p class="nav-group-title">Personal</p>
      <a href="/SharkMotors/views/employees/list.php" class="<?= navClass('employees', $currentDir) ?>">
        <?= icon('users') ?>
        <span>Empleados</span>
      </a>
      <a href="/SharkMotors/views/users/list.php" class="<?= navClass('users', $currentDir) ?>">
        <?= icon('shield') ?>
        <span>Usuarios</span>
      </a>
    </div>
  </nav>

  <div class="sidebar-user">
    <div class="user-avatar"><?= htmlspecialchars($initials) ?></div>
    <div>
      <p class="user-name"><?= htmlspecialchars($displayName) ?></p>
      <p class="user-role"><?= htmlspecialchars($displayRole) ?></p>
    </div>
  </div>
</aside>