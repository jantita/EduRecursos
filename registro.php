<?php
require_once 'session.php';

// Si ya está logueado, redirigir al inicio
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';
if (isset($_GET['error'])) {
    $error = htmlspecialchars($_GET['error']);
}
if (isset($_GET['success'])) {
    $success = htmlspecialchars($_GET['success']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Registrarse - EduRecursos</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css" />
  <style>
    .auth-container {
      min-height: calc(100vh - 200px);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 20px;
    }
    .auth-box {
      background: var(--card);
      border-radius: var(--radius);
      padding: 40px;
      max-width: 450px;
      width: 100%;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    .auth-box h1 {
      margin: 0 0 10px 0;
      color: var(--accent);
      font-size: 28px;
    }
    .auth-box p {
      color: var(--muted);
      margin-bottom: 24px;
    }
    .auth-form input {
      width: 100%;
      padding: 12px;
      margin-bottom: 16px;
      border-radius: 6px;
      border: 1px solid #dcdcdc;
      font-size: 14px;
      font-family: inherit;
    }
    .auth-form input:focus {
      outline: none;
      border-color: var(--accent);
    }
    .auth-form button {
      width: 100%;
      padding: 12px;
      background: var(--accent);
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.3s;
    }
    .auth-form button:hover {
      background: #b85a1a;
    }
    .auth-links {
      text-align: center;
      margin-top: 20px;
      padding-top: 20px;
      border-top: 1px solid #e0e0e0;
    }
    .auth-links a {
      color: var(--accent);
      text-decoration: none;
      font-weight: 600;
    }
    .auth-links a:hover {
      text-decoration: underline;
    }
    .error-message {
      background: #fee;
      color: #c33;
      padding: 12px;
      border-radius: 6px;
      margin-bottom: 20px;
      border: 1px solid #fcc;
    }
    .success-message {
      background: #efe;
      color: #3c3;
      padding: 12px;
      border-radius: 6px;
      margin-bottom: 20px;
      border: 1px solid #cfc;
    }
  </style>
</head>
<body>
  <header class="header">
    <div class="container header-inner">
      <a class="logo" href="index.php">
        <img src="img/logo.png" alt="EduRecursos logo" />
        <span>EduRecursos</span>
      </a>
      <nav class="nav">
        <ul>
          <li><a href="index.php">Inicio</a></li>
          <li><a href="login.php">Iniciar Sesión</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main>
    <div class="auth-container">
      <div class="auth-box">
        <h1>Crear Cuenta</h1>
        <p>Regístrate para acceder a todos nuestros recursos educativos</p>
        
        <?php if ($error): ?>
          <div class="error-message">
            <?php echo $error; ?>
          </div>
        <?php endif; ?>

        <?php if ($success): ?>
          <div class="success-message">
            <?php echo $success; ?>
          </div>
        <?php endif; ?>

        <form class="auth-form" action="procesar_registro.php" method="POST">
          <input 
            type="text" 
            name="nombre" 
            placeholder="Nombre completo" 
            required 
            autocomplete="name"
          >
          <input 
            type="email" 
            name="email" 
            placeholder="Correo electrónico" 
            required 
            autocomplete="email"
          >
          <input 
            type="password" 
            name="password" 
            placeholder="Contraseña (mínimo 6 caracteres)" 
            required 
            autocomplete="new-password"
            minlength="6"
          >
          <input 
            type="password" 
            name="confirm_password" 
            placeholder="Confirmar contraseña" 
            required 
            autocomplete="new-password"
            minlength="6"
          >
          <button type="submit">Registrarse</button>
        </form>

        <div class="auth-links">
          <p>¿Ya tienes una cuenta? <a href="login.php">Inicia sesión aquí</a></p>
          <p><a href="index.php">Volver al inicio</a></p>
        </div>
      </div>
    </div>
  </main>

  <footer class="footer">
    <div class="container footer-inner">
      <p>© <span id="year"></span> EduRecursos. Todos los derechos reservados.</p>
    </div>
  </footer>

  <script>
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>
</body>
</html>

