<?php
require_once 'session.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>EduRecursos - Inicio</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css" />
  <!-- PayPal SDK - Reemplaza YOUR_CLIENT_ID con tu Client ID de PayPal -->
  <script src="https://www.paypal.com/sdk/js?client-id=YOUR_CLIENT_ID&currency=PEN&intent=capture"></script>
</head>
<body>
  <header class="header">
    <div class="container header-inner">
      <a class="logo" href="index.php">
        <img src="img/logo.png" alt="EduRecursos logo" />
        <span>EduRecursos</span>
      </a>

      <button class="nav-toggle" id="navToggle" aria-label="Abrir menú">☰</button>

      <nav class="nav" id="mainNav">
        <ul>
          <li><a href="index.php">Inicio</a></li>
          <li><a href="recursos.php">Recursos</a></li>
          <li><a href="nosotros.html">Nosotros</a></li>
          <li><a href="plan-lector.html">Plan Lector</a></li>
          <li><a href="contacto.html">Contacto</a></li>
          <li><a href="logout.php">Cerrar Sesión</a></li>
        </ul>
      </nav>

      <div class="user-info">
        <span>Bienvenido, <?php echo getUserName(); ?></span>
      </div>

      <button class="cart-toggle" id="cartToggle" aria-label="Ver carrito">
        <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
          <path d="M7 18c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.15.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12L8.1 13h7.45c.75 0 1.41-.41 1.75-1.03L21.7 4H5.21l-.94-2H1zm16 16c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/>
        </svg>
        <span class="cart-count" id="cartCount">0</span>
      </button>
    </div>
  </header>

  <main>
    <!-- HERO -->
    <section id="inicio" class="hero">
      <div class="hero-text">
        <h1>Recursos educativos para todos los niveles</h1>
        <p class="lead">Materiales, sesiones y planes listos para usar en el aula. Fácil de adaptar y listos para descargar.</p>

        <div class="consulta-box">
          <h2>Solicita una <strong>consulta gratuita</strong> de 15 minutos</h2>
          <form id="contactForm">
            <div class="fields">
              <input type="text" name="nombre" id="nombre" placeholder="Tu nombre" required>
              <input type="email" name="email" id="email" placeholder="Correo electrónico" required>
            </div>
            <textarea name="mensaje" id="mensaje" placeholder="¿En qué podemos ayudarte?" rows="4"></textarea>

            <div class="form-actions">
              <button type="button" id="sendWhats">Enviar por WhatsApp</button>
              <button type="button" id="sendMail">Enviar por Correo</button>
            </div>
          </form>
          <small class="note">También puedes escribirnos al WhatsApp disponible en la esquina inferior derecha.</small>
        </div>
      </div>
    </section>

    <!-- SLIDER / RECURSOS DESTACADOS -->
    <section class="section section--alt">
      <div class="container">
        <h2 class="section-title">Recursos destacados</h2>
        <div class="slider" id="mainSlider">
          <button class="slider-btn prev" id="prevSlide" aria-label="Anterior">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
              <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/>
            </svg>
          </button>
          <div class="slides-wrapper">
            <div class="slides">
              <article class="slide active">
                <div class="slide-image-wrapper">
                  <img src="img/product1.jpg" alt="Sesiones de Aprendizajes">
                  <div class="slide-overlay"></div>
                </div>
                <div class="slide-text">
                  <span class="slide-badge">Nuevo</span>
                  <h3>Sesiones de Aprendizajes</h3>
                  <p>Sesiones completas listas para imprimir y utilizar de primer y segundo grado de primaria. Ofrecemos sesiones de aprendizaje ya elaboradas que facilitan la enseñanza y permiten un enfoque más efectivo en el aula. Estas sesiones están diseñadas para cubrir diferentes temas y niveles educativos.</p>
                  <a class="btn btn-slide" href="recursos.php">Ver recursos</a>
                </div>
              </article>

              <article class="slide">
                <div class="slide-image-wrapper">
                  <img src="img/product2.jpg" alt="Unidades de Aprendizaje">
                  <div class="slide-overlay"></div>
                </div>
                <div class="slide-text">
                  <span class="slide-badge">Popular</span>
                  <h3>Unidades de Aprendizaje</h3>
                  <p>Unidades de aprendizaje adaptables a tu gusto. Material completo y flexible que te permite personalizar según las necesidades de tus estudiantes. Incluye actividades, recursos y estrategias didácticas para implementar en el aula de manera efectiva.</p>
                  <a class="btn btn-slide" href="recursos.php">Ver unidades</a>
                </div>
              </article>

              <article class="slide">
                <div class="slide-image-wrapper">
                  <img src="img/product3.jpg" alt="Evaluaciones">
                  <div class="slide-overlay"></div>
                </div>
                <div class="slide-text">
                  <span class="slide-badge">Completo</span>
                  <h3>Evaluaciones</h3>
                  <p>Evaluaciones listas para usar que complementan nuestras sesiones de aprendizaje. Incluye instrumentos de evaluación, rúbricas y fichas de seguimiento para medir el progreso de los estudiantes de manera objetiva y formativa.</p>
                  <a class="btn btn-slide" href="recursos.php">Ver evaluaciones</a>
                </div>
              </article>
            </div>
          </div>
          <button class="slider-btn next" id="nextSlide" aria-label="Siguiente">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
              <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
            </svg>
          </button>
          <div class="slider-indicators" id="sliderIndicators"></div>
        </div>
      </div>
    </section>

    <!-- PRODUCTOS / RECURSOS (grid) -->
    <section class="section">
      <div class="container">
        <h2 class="section-title">Recursos y productos</h2>
        <div class="products-grid">
          <!-- Repeat product cards. Replace images in /img/ -->
          <article class="product-card">
            <img src="img/product1.jpg" alt="Producto 1">
            <div class="product-body">
              <h3>Sesiónes de Aprendizajes</h3>
              <p class="price">S/ 10.00 el pack</p>
              <p class="desc">Sesión completa lista para imprimir y utilizar de primer y segundo grado de primaria.</p>
              <div class="product-actions">
                <button class="btn small add-to-cart" data-id="sesiones_de_aprendizajes" data-product="Sesiónes de Aprendizajes" data-price="10.00" data-image="img/product1.jpg">Agregar al Carrito</button>
              </div>
            </div>
          </article>

          <article class="product-card">
            <img src="img/product2.jpg" alt="Producto 2">
            <div class="product-body">
              <h3>Unidades de Aprendizaje</h3>
              <p class="price">S/ 10.00</p>
              <p class="desc">Unidades de aprendizaje adaptables a tu gusto.</p>
              <div class="product-actions">
                <button class="btn small add-to-cart" data-id="unidades_de_aprendizaje" data-product="Unidades de Aprendizaje" data-price="10.00" data-image="img/product2.jpg">Agregar al Carrito</button>
              </div>
            </div>
          </article>

          <article class="product-card">
            <img src="img/product3.jpg" alt="Producto 3">
            <div class="product-body">
              <h3>Paquete: Sesiones + Evaluaciones</h3>
              <p class="price">S/ 10.00</p>
              <p class="desc">Plan lector con fichas de Aprendizaje listo para imprimir.</p>
              <div class="product-actions">
                <button class="btn small add-to-cart" data-id="paquete_sesiones_evaluaciones" data-product="Paquete: Sesiones + Evaluaciones" data-price="10.00" data-image="img/product3.jpg">Agregar al Carrito</button>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- TESTIMONIOS -->
    <section class="section section--light">
      <div class="container">
        <h2 class="section-title">Testimonios</h2>
        <div class="testimonials" id="testimonials">
          <article class="test-card active">
            <img src="img/test1.jpg" alt="Testimonio 1">
            <h3>Jan Jeffrey</h3>
            <p>Las sesiones me ayudaron a organizar mejor mis clases. ¡Muy recomendable!</p>
          </article>

          <article class="test-card">
            <img src="img/test2.jpg" alt="Testimonio 2">
            <h3>Juan Pérez</h3>
            <p>Material clear y práctico. Lo uso cada semana en mi aula.</p>
          </article>

          <article class="test-card">
            <img src="img/test3.jpg" alt="Testimonio 3">
            <h3>Ana Ruiz</h3>
            <p>Los estudiantes se enganchan con las actividades. Excelente trabajo.</p>
          </article>
        </div>
      </div>
    </section>
    <!-- CONTACTO -->
    <section id="contacto" class="section">
      <div class="container">
        <h2 class="section-title">Contáctanos</h2>
        <div class="contact-grid">
          <div class="contact-info">
            <h3>Información de contacto</h3>
            <p>¿Tienes alguna pregunta? No dudes en contactarnos.</p>
            <ul>
              <li><strong>Email:</strong> contacto@edurecursos.com</li>
              <li><strong>Teléfono:</strong> +51 910 126 697</li>
              <li><strong>Dirección:</strong> Lima, Perú</li>
            </ul>
          </div>
          <div class="contact-form">
            <h3>Envíanos un mensaje</h3>
            <form id="mainContactForm">
              <input type="text" name="nombre" placeholder="Tu nombre" required>
              <input type="email" name="email" placeholder="Correo electrónico" required>
              <textarea name="mensaje" placeholder="Tu mensaje" rows="5" required></textarea>
              <button type="submit" class="btn">Enviar Mensaje</button>
            </form>
          </div>
        </div>
      </div>
    </section>

    <!-- MÉTODOS DE PAGO -->
    <section class="section payment-methods-section">
      <div class="container">
        <h2 class="section-title">Métodos de Pago</h2>
        <div class="payment-methods-row">
          <button class="payment-method-btn payment-paypal-btn" id="footerPayPal">
            <svg viewBox="0 0 24 24" width="32" height="32" fill="currentColor">
              <path d="M7.076 21.337H2.47a.641.641 0 0 1-.633-.74L4.944.901C5.026.382 5.474 0 5.998 0h7.46c2.57 0 4.578.543 5.69 1.81 1.01 1.15 1.304 2.42 1.012 4.287-.023.143-.047.288-.077.437-.983 5.05-4.349 6.797-8.647 6.797h-2.19c-.524 0-.968.382-1.05.9l-1.12 7.203z"/>
            </svg>
            <span>PayPal</span>
          </button>
          
          <button class="payment-method-btn payment-yape-btn" id="footerYape">
            <img src="img/yape.png" alt="Yape" style="width:32px; height:32px; object-fit:contain;">
            <span>Yape</span>
          </button>
          
          <button class="payment-method-btn payment-plin-btn" id="footerPlin">
            <img src="img/plin.png" alt="Plin" style="width:32px; height:32px; object-fit:contain;">
            <span>Plin</span>
          </button>
        </div>
        <p class="payment-methods-note">Aceptamos múltiples métodos de pago para tu comodidad</p>
      </div>
    </section>
  </main>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="container footer-inner">
      <p>© <span id="year"></span> EduRecursos. Todos los derechos reservados.</p>
      <div class="socials">
        <a href="https://web.facebook.com/?locale=es_LA&_rdc=1&_rdr" aria-label="Facebook" target="_blank" rel="noopener">
          <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
          </svg>
        </a>
        <a href="#" aria-label="Instagram" target="_blank" rel="noopener">
          <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
          </svg>
        </a>
      </div>
    </div>
  </footer>

  <!-- CARRITO DE COMPRAS -->
  <div class="cart-sidebar" id="cartSidebar">
    <div class="cart-header">
      <h2>Carrito de Compras</h2>
      <button class="cart-close" id="cartClose" aria-label="Cerrar carrito">×</button>
    </div>
    <div class="cart-items" id="cartItems">
      <p class="cart-empty">Tu carrito está vacío</p>
    </div>
    <div class="cart-footer">
      <div class="cart-total">
        <strong>Total: <span id="cartTotal">S/ 0.00</span></strong>
      </div>
      
      <div class="payment-methods">
        <p class="payment-title">Métodos de pago</p>
        <div class="payment-buttons">
          <button class="payment-btn payment-paypal" id="payWithPayPal" disabled>
            <svg viewBox="0 0 24 24" width="28" height="28" fill="currentColor">
              <path d="M7.076 21.337H2.47a.641.641 0 0 1-.633-.74L4.944.901C5.026.382 5.474 0 5.998 0h7.46c2.57 0 4.578.543 5.69 1.81 1.01 1.15 1.304 2.42 1.012 4.287-.023.143-.047.288-.077.437-.983 5.05-4.349 6.797-8.647 6.797h-2.19c-.524 0-.968.382-1.05.9l-1.12 7.203z"/>
            </svg>
            <span>PayPal</span>
          </button>
          
          <button class="payment-btn payment-yape" id="payWithYape" disabled>
            <img src="img/yape.png" alt="Yape" style="width:28px; height:28px; object-fit:contain;">
            <span>Yape</span>
          </button>
          
          <button class="payment-btn payment-plin" id="payWithPlin" disabled>
            <img src="img/plin.png" alt="Plin" style="width:28px; height:28px; object-fit:contain;">
            <span>Plin</span>
          </button>
        </div>
      </div>
      
      <div class="payment-divider">
        <span>o</span>
      </div>
      
      <button class="btn btn-cart-checkout" id="cartCheckout" disabled>
        Comprar por WhatsApp
      </button>
    </div>
  </div>
  <div class="cart-overlay" id="cartOverlay"></div>

  <!-- MODAL YAPE -->
  <div class="payment-modal" id="yapeModal">
    <div class="payment-modal-content">
      <button class="payment-modal-close" id="closeYapeModal">×</button>
      <h2>Pagar con Yape</h2>
      <div class="payment-qr-container">
        <div class="payment-qr-code" id="yapeQRCode">
          <!-- QR Code se generará aquí -->
        </div>
        <p class="payment-instructions">
          Escanea el código QR con la app Yape para completar el pago
        </p>
        <div class="payment-info">
          <p><strong>Total a pagar:</strong> <span id="yapeTotal">S/ 0.00</span></p>
          <p><strong>Celular Yape:</strong> 910 126 697</p>
        </div>
        <div class="payment-actions">
          <button class="btn payment-open-app" id="openYapeApp">
            Abrir Yape
          </button>
          <button class="btn btn-secondary" id="yapeConfirmPayment">
            Ya pagué
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- MODAL PLIN -->
  <div class="payment-modal" id="plinModal">
    <div class="payment-modal-content">
      <button class="payment-modal-close" id="closePlinModal">×</button>
      <h2>Pagar con Plin</h2>
      <div class="payment-qr-container">
        <div class="payment-qr-code" id="plinQRCode">
          <!-- QR Code se generará aquí -->
        </div>
        <p class="payment-instructions">
          Escanea el código QR con la app Plin para completar el pago
        </p>
        <div class="payment-info">
          <p><strong>Total a pagar:</strong> <span id="plinTotal">S/ 0.00</span></p>
          <p><strong>Celular Plin:</strong> 910 126 697</p>
        </div>
        <div class="payment-actions">
          <button class="btn payment-open-app" id="openPlinApp">
            Abrir Plin
          </button>
          <button class="btn btn-secondary" id="plinConfirmPayment">
            Ya pagué
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- CHATBOT -->
  <div class="chatbot-container" id="chatbotContainer">
    <div class="chatbot-header">
      <div class="chatbot-header-info">
        <div class="chatbot-avatar">
          <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
          </svg>
        </div>
        <div>
          <h3>Asistente IA</h3>
          <p class="chatbot-status">Inteligencia Artificial</p>
        </div>
      </div>
      <button class="chatbot-minimize" id="chatbotMinimize" aria-label="Minimizar chat">−</button>
    </div>
    <div class="chatbot-messages" id="chatbotMessages">
      <div class="chatbot-message chatbot-message-bot">
        <div class="chatbot-avatar-small">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor">
            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
          </svg>
        </div>
        <div class="chatbot-message-content">
          <p>¡Hola! 👋 Soy el asistente con Inteligencia Artificial de EduRecursos. Puedo ayudarte con cualquier consulta sobre nuestros productos y servicios. ¿En qué puedo ayudarte hoy?</p>
        </div>
      </div>
    </div>
    <div class="chatbot-suggestions" id="chatbotSuggestions">
      <button class="chatbot-suggestion-btn" data-question="¿Qué productos ofrecen?">¿Qué productos ofrecen?</button>
      <button class="chatbot-suggestion-btn" data-question="¿Cómo puedo comprar?">¿Cómo puedo comprar?</button>
      <button class="chatbot-suggestion-btn" data-question="¿Cuáles son los precios?">¿Cuáles son los precios?</button>
    </div>
    <div class="chatbot-input-container">
      <input type="text" id="chatbotInput" placeholder="Escribe tu mensaje..." autocomplete="off">
      <button class="chatbot-send" id="chatbotSend" aria-label="Enviar mensaje">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor">
          <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
        </svg>
      </button>
    </div>
  </div>
  <button class="chatbot-toggle" id="chatbotToggle" aria-label="Abrir chat">
    <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
      <path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/>
    </svg>
    <span class="chatbot-badge" id="chatbotBadge">1</span>
  </button>

  <!-- WHATSAPP FLOAT BUTTON -->
  <a class="whatsapp-float" href="https://wa.me/51910126697" target="_blank" rel="noopener" aria-label="WhatsApp">
    <svg viewBox="0 0 24 24" width="24" height="24" fill="white" aria-hidden="true">
      <path d="M20.52 3.48A11.8 11.8 0 0012 .5 11.7 11.7 0 002.1 8.8c-.7 2.3-.3 4.8 1.1 7L.5 23.5l7.9-2.1c2.1 1.1 4.6 1.4 7 .4a11.8 11.8 0 006.1-10.3 11.9 11.9 0 00-1-6.1zM12 21c-1.6 0-3.1-.3-4.5-1l-.3-.2-4.5 1 1-4.1-.2-.3A9.5 9.5 0 012 8.8 9.8 9.8 0 0112 2a9.6 9.6 0 019 5.6 9.5 9.5 0 01-1.8 8.7 9.6 9.6 0 01-7.2 4.7z"></path>
    </svg>
  </a>

  <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
  <script src="script.js"></script>
</body>
</html>
