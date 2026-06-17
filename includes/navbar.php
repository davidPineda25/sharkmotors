<?php

if (!isset($pageSubtitle)) {
    $dias = [
        'Sunday' => 'Domingo', 'Monday' => 'Lunes', 'Tuesday' => 'Martes',
        'Wednesday' => 'Miércoles', 'Thursday' => 'Jueves', 'Friday' => 'Viernes', 'Saturday' => 'Sábado',
    ];
    $meses = [
        1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril', 5 => 'mayo', 6 => 'junio',
        7 => 'julio', 8 => 'agosto', 9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre',
    ];
    $pageSubtitle = $dias[date('l')] . ', ' . (int) date('j') . ' de ' . $meses[(int) date('n')] . ' de ' . date('Y');
}
?>
<header class="topbar">
  <link rel="stylesheet" href="/SharkMotors/assets/css/style.css">
  <div>
    <h1 class="page-title"><?= htmlspecialchars($pageTitle ?? 'DB Motors') ?></h1>
    <p class="page-subtitle"><?= htmlspecialchars($pageSubtitle) ?></p>
  </div>

  <div class="topbar-actions">
    <button type="button" class="icon-btn" title="Notificaciones"><?= icon('bell') ?></button>
    <a href="/SharkMotors/views/settings/settings.php" class="icon-btn" title="Configuración"><?= icon('settings') ?></a>
    <a href="/SharkMotors/logout.php" class="icon-btn icon-btn-danger" title="Cerrar sesión"><?= icon('logout') ?></a>
  </div>
</header>

<div class="page-content">