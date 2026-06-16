<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: views/login.php");
    exit();
}
$userName = $_SESSION['user'] ?? 'Usuario';
$userRol  = $_SESSION['rol']  ?? 'Administrador';
$initials = strtoupper(substr($userName, 0, 1));
if (strpos($userName, ' ') !== false) {
    $parts = explode(' ', $userName);
    $initials = strtoupper($parts[0][0] . $parts[1][0]);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — DB Motors</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
  <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>

<div class="shell">

  <!-- ── Sidebar ── -->
  <aside class="sidebar">
    <div class="sb-brand">
      <div class="sb-brand-icon"><i class="ti ti-engine"></i></div>
      <span>DB Motors</span>
    </div>

    <p class="sb-section">GENERAL</p>
    <a href="dashboard.php" class="nav-item active">
      <i class="ti ti-layout-dashboard"></i> Dashboard
    </a>
    <a href="views/workorders.php" class="nav-item">
      <i class="ti ti-clipboard-list"></i> Órdenes de trabajo
    </a>

    <p class="sb-section">INVENTARIO</p>
    <a href="views/spareparts.php" class="nav-item">
      <i class="ti ti-package"></i> Repuestos
    </a>
    <a href="views/suppliers.php" class="nav-item">
      <i class="ti ti-truck"></i> Proveedores
    </a>

    <p class="sb-section">PERSONAL</p>
    <a href="views/employees.php" class="nav-item">
      <i class="ti ti-users"></i> Empleados
    </a>
    <a href="views/users.php" class="nav-item">
      <i class="ti ti-shield-lock"></i> Usuarios
    </a>

    <div class="sb-spacer"></div>

    <div class="sb-user">
      <div class="avatar"><?php echo $initials; ?></div>
      <div class="sb-user-info">
        <p><?php echo htmlspecialchars($userName); ?></p>
        <span><?php echo htmlspecialchars($userRol); ?></span>
      </div>
    </div>
  </aside>

  <!-- ── Main ── -->
  <div class="main">

    <!-- Topbar -->
    <div class="topbar">
      <div class="topbar-left">
        <h2>Dashboard</h2>
        <p><?php echo ucfirst(strftime('%A, %d de %B de %Y')); ?></p>
      </div>
      <div class="topbar-right">
        <div class="icon-btn badge-dot" title="Notificaciones">
          <i class="ti ti-bell"></i>
        </div>
        <div class="icon-btn" title="Configuración">
          <i class="ti ti-settings"></i>
        </div>
        <a href="logout.php" class="icon-btn" title="Cerrar sesión">
          <i class="ti ti-logout"></i>
        </a>
      </div>
    </div>

    <!-- Content -->
    <div class="content">

      <!-- Métricas -->
      <div class="metrics">

        <div class="metric-card">
          <div class="metric-icon blue">
            <i class="ti ti-package"></i>
          </div>
          <p>Repuestos en stock</p>
          <h3><?php
            // Conectar a DB y traer total de repuestos
            // $total = $pdo->query("SELECT SUM(cantidad) FROM spareparts")->fetchColumn();
            echo 83;
          ?></h3>
          <div class="trend up">
            <i class="ti ti-arrow-up"></i> 5 esta semana
          </div>
        </div>

        <div class="metric-card">
          <div class="metric-icon green">
            <i class="ti ti-clipboard-check"></i>
          </div>
          <p>Órdenes activas</p>
          <h3><?php
            // $total = $pdo->query("SELECT COUNT(*) FROM workorders WHERE state != 'Terminado'")->fetchColumn();
            echo 12;
          ?></h3>
          <div class="trend up">
            <i class="ti ti-arrow-up"></i> 3 nuevas hoy
          </div>
        </div>

        <div class="metric-card">
          <div class="metric-icon red">
            <i class="ti ti-alert-triangle"></i>
          </div>
          <p>Stock crítico</p>
          <h3><?php
            // $total = $pdo->query("SELECT COUNT(*) FROM spareparts WHERE cantidad <= stock_minimum")->fetchColumn();
            echo 4;
          ?></h3>
          <div class="trend down">
            <i class="ti ti-arrow-down"></i> Requiere atención
          </div>
        </div>

        <div class="metric-card">
          <div class="metric-icon amber">
            <i class="ti ti-truck"></i>
          </div>
          <p>Proveedores</p>
          <h3><?php
            // $total = $pdo->query("SELECT COUNT(*) FROM suppliers WHERE active = 1")->fetchColumn();
            echo 5;
          ?></h3>
          <div class="trend warn">
            <i class="ti ti-minus"></i> 1 inactivo
          </div>
        </div>

      </div>

      <!-- Fila inferior -->
      <div class="row2">

        <!-- Órdenes recientes -->
        <div class="card">
          <div class="card-header">
            <h4><i class="ti ti-clipboard-list"></i> Órdenes recientes</h4>
            <a href="views/workorders.php" class="see-all">Ver todas</a>
          </div>
          <?php
          /* Reemplazar con consulta real:
          $orders = $pdo->query("
            SELECT w.*, e.name as empleado
            FROM workorders w
            LEFT JOIN employees e ON w.employee_id = e.id
            ORDER BY w.dateofentry DESC LIMIT 5
          ")->fetchAll();
          foreach ($orders as $o): */
          $orders = [
            ['plate'=>'ABC123','vehicle'=>'Toyota Corolla','namecustomer'=>'Roberto Peña','empleado'=>'Juan Herrera','state'=>'Terminado'],
            ['plate'=>'XYZ789','vehicle'=>'Chevrolet Spark','namecustomer'=>'Marcela Ríos','empleado'=>'Miguel Ruiz','state'=>'En proceso'],
            ['plate'=>'DEF456','vehicle'=>'Mazda CX5','namecustomer'=>'Jorge Salcedo','empleado'=>'Juan Herrera','state'=>'Pendiente'],
            ['plate'=>'GHI321','vehicle'=>'Renault Logan','namecustomer'=>'Patricia Lozano','empleado'=>'Felipe Moreno','state'=>'En proceso'],
            ['plate'=>'JKL654','vehicle'=>'Nissan Sentra','namecustomer'=>'Esteban Mora','empleado'=>'Miguel Ruiz','state'=>'Pendiente'],
          ];
          foreach ($orders as $o):
            $stateClass = match($o['state']) {
              'Terminado'  => 's-done',
              'En proceso' => 's-prog',
              default      => 's-pend',
            };
          ?>
          <div class="order-row">
            <span class="order-plate"><?php echo $o['plate']; ?></span>
            <div class="order-info">
              <p><?php echo $o['vehicle']; ?></p>
              <span><?php echo $o['namecustomer']; ?> · <?php echo $o['empleado']; ?></span>
            </div>
            <span class="status <?php echo $stateClass; ?>"><?php echo $o['state']; ?></span>
          </div>
          <?php endforeach; ?>
        </div>

        <!-- Stock repuestos -->
        <div class="card">
          <div class="card-header">
            <h4><i class="ti ti-package"></i> Stock de repuestos</h4>
            <a href="views/spareparts.php" class="see-all">Ver todo</a>
          </div>
          <?php
          /* Reemplazar con:
          $parts = $pdo->query("SELECT name, cantidad, stock_minimum FROM spareparts ORDER BY cantidad ASC LIMIT 5")->fetchAll();
          foreach ($parts as $p): */
          $parts = [
            ['name'=>'Filtro de aceite',    'cantidad'=>20,'max'=>25],
            ['name'=>'Pastillas de freno',  'cantidad'=>15,'max'=>25],
            ['name'=>'Bujía de encendido',  'cantidad'=>30,'max'=>30],
            ['name'=>'Correa distribución', 'cantidad'=>10,'max'=>30],
            ['name'=>'Amortiguador del.',   'cantidad'=>8, 'max'=>50],
          ];
          foreach ($parts as $p):
            $pct = round(($p['cantidad'] / $p['max']) * 100);
            $barClass = $pct > 50 ? 'bar-ok' : ($pct > 25 ? 'bar-warn' : 'bar-crit');
          ?>
          <div class="stock-row">
            <p><?php echo $p['name']; ?></p>
            <div class="stock-bar-wrap">
              <div class="stock-bar <?php echo $barClass; ?>" style="width:<?php echo $pct; ?>%"></div>
            </div>
            <span class="stock-qty"><?php echo $p['cantidad']; ?></span>
          </div>
          <?php endforeach; ?>
        </div>

      </div>
    </div>
  </div>
</div>

</body>
</html>