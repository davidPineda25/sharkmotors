<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DB Motors — Iniciar sesión</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
  <link rel="stylesheet" href="../../assets/css/login.css">
</head>
<body>

  <div class="login-wrapper">

    <!-- Panel izquierdo -->
    <div class="login-left">
      <div class="brand">
        <div class="brand-icon">
          <i class="ti ti-engine"></i>
        </div>
        <h1>Shark Motors</h1>
        <p>Sistema de inventario mecánico</p>
      </div>

      <div class="feature-list">
        <div class="feature-item">
          <i class="ti ti-package"></i>
          <span><strong>Repuestos</strong> y stock en tiempo real</span>
        </div>
        <div class="feature-item">
          <i class="ti ti-clipboard-list"></i>
          <span><strong>Órdenes</strong> de trabajo centralizadas</span>
        </div>
        <div class="feature-item">
          <i class="ti ti-users"></i>
          <span><strong>Proveedores</strong> y empleados</span>
        </div>
      </div>
    </div>

    <!-- Panel derecho -->
    <div class="login-right">
      <div class="form-box">
        <h2>Bienvenido</h2>
        <p class="subtitle">Ingresa tus credenciales para continuar</p>

        <form action="../../index.php" method="POST">

          <!-- Correo -->
          <div class="field-group">
            <label for="mail">
              <i class="ti ti-mail"></i> Correo electrónico
            </label>
            <input
              type="email"
              id="mail"
              name="mail"
              placeholder="correo@dbmotors.com"
              required>
          </div>

          <!-- Contraseña -->
          <div class="field-group">
            <label for="password">
              <i class="ti ti-lock"></i> Contraseña
            </label>
            <div class="password-wrap">
              <input
                type="password"
                id="password"
                name="password"
                placeholder="••••••••"
                required>
              <button type="button" class="toggle-pw" onclick="togglePassword()" aria-label="Mostrar contraseña">
                <i class="ti ti-eye" id="eyeIcon"></i>
              </button>
            </div>
          </div>

          <!-- Selector de rol -->
          <p class="role-label">Acceder como</p>
          <div class="role-selector">
            <button type="button" class="role-btn active" onclick="setRole(this, 'Admin')">
              <i class="ti ti-shield-check"></i>
              <span>Admin</span>
            </button>
            <button type="button" class="role-btn" onclick="setRole(this, 'Mecánico')">
              <i class="ti ti-tool"></i>
              <span>Mecánico</span>
            </button>
            <button type="button" class="role-btn" onclick="setRole(this, 'Supervisor')">
              <i class="ti ti-eye"></i>
              <span>Supervisor</span>
            </button>
          </div>
          <input type="hidden" name="rol" id="rolInput" value="Admin">

          <button type="submit" class="btn-login">
            <i class="ti ti-login"></i> Ingresar
          </button>

        </form>

        <p class="footer-note">DB Motors © 2024 — Acceso restringido</p>
      </div>
    </div>

  </div>

  <script>
    function togglePassword() {
      const input = document.getElementById('password');
      const icon  = document.getElementById('eyeIcon');
      if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'ti ti-eye-off';
      } else {
        input.type = 'password';
        icon.className = 'ti ti-eye';
      }
    }

    function setRole(el, value) {
      document.querySelectorAll('.role-btn').forEach(b => b.classList.remove('active'));
      el.classList.add('active');
      document.getElementById('rolInput').value = value;
    }
  </script>

</body>
</html>