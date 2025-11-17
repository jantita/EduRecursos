<?php
require_once 'session.php';
requireLogin();

// Simulación de estado de pago (en un caso real, esto vendría de la base de datos)
// Para probar, puedes cambiar el valor de $_SESSION['pago_realizado']
// $_SESSION['pago_realizado'] = true; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>EduRecursos - Recursos</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
  <style>
    .recursos-container {
      padding: 2rem 0;
    }
    .recurso-categoria {
      margin-bottom: 2rem;
    }
    .recurso-lista {
      list-style: none;
      padding: 0;
    }
    .recurso-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0.75rem;
      border: 1px solid #ddd;
      border-radius: 5px;
      margin-bottom: 0.5rem;
    }
    .recurso-item span {
      font-size: 1.1rem;
    }
    .recurso-item .btn {
      margin-left: 0.5rem;
    }
  </style>
</head>
<body>
  <header class="header">
    <div class="container header-inner">
      <a class="logo" href="index.php"><img src="img/logo.png" alt="logo"><span>EduRecursos</span></a>
      <button class="nav-toggle" id="navToggle2">☰</button>
      <nav class="nav" id="mainNav2">
        <ul>
          <li><a href="index.php">Inicio</a></li>
          <li><a href="recursos.php">Recursos</a></li>
          <li><a href="nosotros.html">Nosotros</a></li>
          <li><a href="plan-lector.html">Plan Lector</a></li>
          <li><a href="contacto.html">Contacto</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="container recursos-container">
    <h1 class="section-title">Recursos disponibles</h1>
    <p>Bienvenido, <?php echo getUserName() ?? 'usuario'; ?>. Aquí encontrarás el material disponible.</p>

    <div class="recurso-categoria">
      <h2>Documentos</h2>
      <ul class="recurso-lista">
        <?php
        $files = scandir('documentos/private_files');
        foreach ($files as $file) {
            if ($file !== '.' && $file !== '..') {
                echo '<li class="recurso-item">';
                echo '<span>' . htmlspecialchars($file) . '</span>';
                echo '<div>';
                echo '<a href="documentos/private_files/' . rawurlencode($file) . '" class="btn small" target="_blank">Visualizar</a>';
                echo '</div>';
                echo '</li>';
            }
        }
        ?>
      </ul>
    </div>
  </main>

  <footer class="footer"><div class="container footer-inner"><p>© <span id="year2"></span> EduRecursos.</p></div></footer>
  <a class="whatsapp-float" href="https://wa.me/51910126697" target="_blank" rel="noopener">Whats</a>
  <script src="script.js"></script>
</body>
</html>
