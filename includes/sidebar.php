<?php

$currentDir = basename(dirname($_SERVER['SCRIPT_NAME']));

function navClass(string $section, string $currentDir): string
{
    return $section === $currentDir ? 'nav-link active' : 'nav-link';
}

// if (!function_exists('icon')) {
//   /**
//    * Return a simple inline SVG or fallback for an icon name.
//    */
//   function icon(string $name): string
//   {
//     $map = [
//       'dashboard' => '<svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><rect x="1" y="1" width="6" height="6"/><rect x="9" y="1" width="6" height="6"/><rect x="1" y="9" width="6" height="6"/><rect x="9" y="9" width="6" height="6"/></svg>',
//       'clipboard' => '<svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><rect x="4" y="2" width="8" height="12" rx="1"/></svg>',
//       'box' => '<svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M2 5l6-3 6 3v6l-6 3-6-3V5z"/></svg>',
//       'truck' => '<svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><rect x="1" y="6" width="9" height="4"/><rect x="10" y="7" width="4" height="3"/></svg>',
//       'users' => '<svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><circle cx="5" cy="5" r="2"/><circle cx="11" cy="5" r="2"/><path d="M2 13c1.5-2 4.5-2 7 0"/></svg>',
//       'shield' => '<svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M8 1l5 2v4c0 4-3 7-5 8-2-1-5-4-5-8V3l5-2z"/></svg>',
//     ];

//     return $map[$name] ?? '<span class="icon">' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '</span>';
//   }
// }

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