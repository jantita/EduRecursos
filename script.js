// script.js - EduRecursos interactions
document.addEventListener('DOMContentLoaded', () => {
  // Year in footer
  document.getElementById('year').textContent = new Date().getFullYear();

  // Nav toggle for mobile
  const navToggle = document.getElementById('navToggle');
  const mainNav = document.getElementById('mainNav');
  navToggle && navToggle.addEventListener('click', () => {
    mainNav.classList.toggle('open');
  });

  // Slider mejorado con animaciones
  const slides = Array.from(document.querySelectorAll('.slide'));
  const slidesContainer = document.querySelector('.slides');
  const sliderIndicators = document.getElementById('sliderIndicators');
  let current = 0;
  let isTransitioning = false;
  let autoPlayInterval;

  // Crear indicadores
  slides.forEach((_, index) => {
    const indicator = document.createElement('div');
    indicator.className = `slider-indicator ${index === 0 ? 'active' : ''}`;
    indicator.addEventListener('click', () => goToSlide(index));
    sliderIndicators?.appendChild(indicator);
  });

  const updateIndicators = (index) => {
    document.querySelectorAll('.slider-indicator').forEach((ind, idx) => {
      ind.classList.toggle('active', idx === index);
    });
  };

  const goToSlide = (index) => {
    if (isTransitioning || index === current) return;
    if (index < 0 || index >= slides.length) return;
    
    isTransitioning = true;
    const prevSlide = slides[current];
    current = index;
    const nextSlide = slides[current];

    // Remover active del slide anterior con fade out
    if (prevSlide) {
      prevSlide.classList.remove('active');
    }
    
    // Agregar active al nuevo slide con fade in
    setTimeout(() => {
      if (nextSlide) {
        nextSlide.classList.add('active');
        updateIndicators(current);
      }
      isTransitioning = false;
    }, 100);
  };

  const nextSlide = () => {
    const next = (current + 1) % slides.length;
    goToSlide(next);
  };

  const prevSlide = () => {
    const prev = (current - 1 + slides.length) % slides.length;
    goToSlide(prev);
  };

  // Event listeners
  document.getElementById('nextSlide')?.addEventListener('click', nextSlide);
  document.getElementById('prevSlide')?.addEventListener('click', prevSlide);

  // Auto-play (opcional - se puede desactivar)
  const startAutoPlay = () => {
    autoPlayInterval = setInterval(() => {
      nextSlide();
    }, 5000); // Cambia cada 5 segundos
  };

  const stopAutoPlay = () => {
    if (autoPlayInterval) {
      clearInterval(autoPlayInterval);
    }
  };

  // Pausar auto-play al hacer hover
  const slider = document.getElementById('mainSlider');
  slider?.addEventListener('mouseenter', stopAutoPlay);
  slider?.addEventListener('mouseleave', startAutoPlay);

  // Inicializar
  slides[0]?.classList.add('active');
  updateIndicators(0);
  startAutoPlay();

  // Touch/swipe support para móviles
  let touchStartX = 0;
  let touchEndX = 0;
  slider?.addEventListener('touchstart', (e) => {
    touchStartX = e.changedTouches[0].screenX;
  });
  slider?.addEventListener('touchend', (e) => {
    touchEndX = e.changedTouches[0].screenX;
    handleSwipe();
  });

  const handleSwipe = () => {
    if (touchEndX < touchStartX - 50) {
      nextSlide();
    }
    if (touchEndX > touchStartX + 50) {
      prevSlide();
    }
  };

  // Simple testimonials rotate
  const tests = Array.from(document.querySelectorAll('#testimonials .test-card'));
  let tc = 0;
  setInterval(()=>{
    tests.forEach((t,i)=> t.classList.toggle('active', i===tc));
    tc = (tc+1)%tests.length;
  }, 4000);

  // Form actions (WhatsApp / mailto)
  const sendWhats = document.getElementById('sendWhats');
  const sendMail = document.getElementById('sendMail');
  const nombre = document.getElementById('nombre');
  const email = document.getElementById('email');
  const mensaje = document.getElementById('mensaje');
  const phone = '51910126697'; // número proporcionado por el usuario

  sendWhats?.addEventListener('click', () => {
    const text = `Hola,%20mi%20nombre%20es%20${encodeURIComponent(nombre.value || '')}%20-%20Correo:%20${encodeURIComponent(email.value || '')}%20-%20Mensaje:%20${encodeURIComponent(mensaje.value || '')}`;
    const url = `https://wa.me/${phone}?text=${text}`;
    window.open(url, '_blank');
  });

  sendMail?.addEventListener('click', () => {
    const subject = encodeURIComponent('Consulta desde EduRecursos');
    const body = encodeURIComponent(`Nombre: ${nombre.value}%0AEmail: ${email.value}%0AMensaje: ${mensaje.value}`);
    const mailto = `mailto:?subject=${subject}&body=${body}`;
    window.location.href = mailto;
  });

  // Carrito de compras (Server-Side)
  let cart = [];
  const cartToggle = document.getElementById('cartToggle');
  const cartSidebar = document.getElementById('cartSidebar');
  const cartOverlay = document.getElementById('cartOverlay');
  const cartClose = document.getElementById('cartClose');
  const cartItems = document.getElementById('cartItems');
  const cartCount = document.getElementById('cartCount');
  const cartTotal = document.getElementById('cartTotal');
  const cartCheckout = document.getElementById('cartCheckout');
  const payWithPayPal = document.getElementById('payWithPayPal');
  const payWithYape = document.getElementById('payWithYape');
  const payWithPlin = document.getElementById('payWithPlin');

  // Abrir/cerrar carrito
  const openCart = () => {
    cartSidebar.classList.add('open');
    cartOverlay.classList.add('active');
    document.body.style.overflow = 'hidden';
  };

  const closeCart = () => {
    cartSidebar.classList.remove('open');
    cartOverlay.classList.remove('active');
    document.body.style.overflow = '';
  };

  cartToggle?.addEventListener('click', openCart);
  cartClose?.addEventListener('click', closeCart);
  cartOverlay?.addEventListener('click', closeCart);

  // --- Funciones para interactuar con la API del carrito ---

  const fetchCart = async () => {
    try {
      const response = await fetch('cart.php');
      cart = await response.json();
      updateCartUI();
    } catch (error) {
      console.error('Error fetching cart:', error);
    }
  };

  const sendCartUpdate = async (data) => {
    try {
      const response = await fetch('cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data),
      });
      cart = await response.json();
      updateCartUI();
      return cart;
    } catch (error) {
      console.error('Error updating cart:', error);
    }
  };

  // Actualizar UI del carrito
  const updateCartUI = () => {
    // Actualizar contador
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    cartCount.textContent = totalItems;
    cartCount.style.display = totalItems > 0 ? 'flex' : 'none';

    // Calcular total
    const total = cart.reduce((sum, item) => sum + (parseFloat(item.price) * item.quantity), 0);
    cartTotal.textContent = `S/ ${total.toFixed(2)}`;

    // Habilitar/deshabilitar botones de pago
    const hasItems = cart.length > 0;
    cartCheckout.disabled = !hasItems;
    payWithPayPal.disabled = !hasItems;
    payWithYape.disabled = !hasItems;
    payWithPlin.disabled = !hasItems;

    // Renderizar items
    if (cart.length === 0) {
      cartItems.innerHTML = '<p class="cart-empty">Tu carrito está vacío</p>';
    } else {
      cartItems.innerHTML = cart.map(item => `
        <div class="cart-item" data-id="${item.id}">
          <img src="${item.image}" alt="${item.name}" class="cart-item-image">
          <div class="cart-item-details">
            <h4 class="cart-item-name">${item.name}</h4>
            <p class="cart-item-price">S/ ${parseFloat(item.price).toFixed(2)}</p>
            <div class="cart-item-controls">
              <div class="cart-item-quantity">
                <button class="cart-qty-decrease" data-id="${item.id}">−</button>
                <span>${item.quantity}</span>
                <button class="cart-qty-increase" data-id="${item.id}">+</button>
              </div>
              <button class="cart-item-remove" data-id="${item.id}">Eliminar</button>
            </div>
          </div>
        </div>
      `).join('');

      // Agregar event listeners a los botones
      cartItems.querySelectorAll('.cart-qty-increase').forEach(btn => {
        btn.addEventListener('click', () => {
          const productId = btn.getAttribute('data-id');
          increaseQuantity(productId);
        });
      });

      cartItems.querySelectorAll('.cart-qty-decrease').forEach(btn => {
        btn.addEventListener('click', () => {
          const productId = btn.getAttribute('data-id');
          decreaseQuantity(productId);
        });
      });

      cartItems.querySelectorAll('.cart-item-remove').forEach(btn => {
        btn.addEventListener('click', () => {
          const productId = btn.getAttribute('data-id');
          removeFromCart(productId);
        });
      });
    }
  };

  // Agregar al carrito
  const addToCart = (product, price, image, productId) => {
    sendCartUpdate({
      action: 'add',
      product_id: productId, // Usar el ID del botón
      name: product,
      price: price,
      image: image
    }).then(() => openCart());
  };

  // Funciones para modificar el carrito
  const increaseQuantity = (productId) => {
    const item = cart.find(p => p.id === productId);
    if (item) {
      sendCartUpdate({ action: 'update', product_id: productId, quantity: item.quantity + 1 });
    }
  };

  const decreaseQuantity = (productId) => {
    const item = cart.find(p => p.id === productId);
    if (item) {
      const newQuantity = item.quantity - 1;
      if (newQuantity > 0) {
        sendCartUpdate({ action: 'update', product_id: productId, quantity: newQuantity });
      } else {
        removeFromCart(productId);
      }
    }
  };

  const removeFromCart = (productId) => {
    sendCartUpdate({ action: 'remove', product_id: productId });
  };

  // Agregar productos al carrito
  document.querySelectorAll('.add-to-cart').forEach(button => {
    button.addEventListener('click', () => {
      const product = button.getAttribute('data-product');
      const price = button.getAttribute('data-price');
      const image = button.getAttribute('data-image');
      const productId = button.getAttribute('data-id'); // Obtener el data-id
      addToCart(product, price, image, productId); // Pasarlo a la función
    });
  });

  // Función para generar mensaje del carrito
  const generateCartMessage = () => {
    let message = 'Hola, quiero comprar los siguientes productos:%0A%0A';
    let total = 0;

    cart.forEach((item, index) => {
      const itemTotal = parseFloat(item.price) * item.quantity;
      total += itemTotal;
      message += `${index + 1}. ${item.name} - Cantidad: ${item.quantity} - S/ ${itemTotal.toFixed(2)}%0A`;
    });

    message += `%0ATotal: S/ ${total.toFixed(2)}`;
    return { message, total };
  };

  // Modales de pago
  const yapeModal = document.getElementById('yapeModal');
  const plinModal = document.getElementById('plinModal');
  const closeYapeModal = document.getElementById('closeYapeModal');
  const closePlinModal = document.getElementById('closePlinModal');
  const openYapeApp = document.getElementById('openYapeApp');
  const openPlinApp = document.getElementById('openPlinApp');
  const yapeConfirmPayment = document.getElementById('yapeConfirmPayment');
  const plinConfirmPayment = document.getElementById('plinConfirmPayment');

  // Función para generar código QR
  const generateQRCode = (elementId, data) => {
    const element = document.getElementById(elementId);
    if (element && typeof QRCode !== 'undefined') {
      element.innerHTML = '';
      QRCode.toCanvas(element, data, {
        width: 250,
        margin: 2,
        color: {
          dark: '#000000',
          light: '#FFFFFF'
        }
      }, (error) => {
        if (error) console.error('Error generando QR:', error);
      });
    }
  };

  // Función para generar datos de pago Yape/Plin
  const generatePaymentData = () => {
    const { total } = generateCartMessage();
    const orderId = 'ORD-' + Date.now();
    const items = cart.map(item => `${item.name} x${item.quantity}`).join(', ');
    
    // Formato para Yape/Plin: número de teléfono + monto + concepto
    const phoneNumber = '910126697';
    const amount = total.toFixed(2);
    const concept = `EduRecursos - ${items}`;
    
    return {
      phoneNumber,
      amount,
      concept,
      orderId,
      total
    };
  };

  // PayPal - Integración real
  payWithPayPal?.addEventListener('click', () => {
    if (cart.length === 0) return;
    
    const { total } = generateCartMessage();
    
    // Verificar si PayPal SDK está cargado
    if (typeof paypal === 'undefined') {
      alert('PayPal no está disponible. Por favor, contacta al vendedor.');
      return;
    }

    // Crear contenedor para el botón de PayPal si no existe
    let paypalContainer = document.getElementById('paypal-button-container');
    if (!paypalContainer) {
      paypalContainer = document.createElement('div');
      paypalContainer.id = 'paypal-button-container';
      paypalContainer.style.position = 'fixed';
      paypalContainer.style.top = '50%';
      paypalContainer.style.left = '50%';
      paypalContainer.style.transform = 'translate(-50%, -50%)';
      paypalContainer.style.background = '#fff';
      paypalContainer.style.padding = '30px';
      paypalContainer.style.borderRadius = '12px';
      paypalContainer.style.zIndex = '300';
      paypalContainer.style.boxShadow = '0 10px 40px rgba(0,0,0,0.3)';
      document.body.appendChild(paypalContainer);
    }

    // Limpiar contenedor anterior
    paypalContainer.innerHTML = '<button id="closePayPal" style="position:absolute;top:10px;right:10px;background:none;border:0;font-size:24px;cursor:pointer">×</button><h3 style="margin:0 0 20px 0">Pagar con PayPal</h3>';
    
    const closePayPalBtn = document.getElementById('closePayPal');
    closePayPalBtn.addEventListener('click', () => {
      paypalContainer.remove();
    });

    // Renderizar botón de PayPal
    paypal.Buttons({
      createOrder: function(data, actions) {
        return actions.order.create({
          purchase_units: [{
            amount: {
              value: total.toFixed(2),
              currency_code: 'PEN'
            },
            description: 'Compra en EduRecursos'
          }]
        });
      },
      onApprove: function(data, actions) {
        return actions.order.capture().then(function(details) {
          alert('¡Pago completado! ID de transacción: ' + details.id);
          // Limpiar carrito después del pago (llamando a la API)
          sendCartUpdate({ action: 'clear' }).then(() => {
            closeCart();
            if (paypalContainer) {
              paypalContainer.remove();
            }
          });
        });
      },
      onError: function(err) {
        console.error('Error en PayPal:', err);
        alert('Hubo un error al procesar el pago. Por favor, intenta de nuevo.');
      }
    }).render('#paypal-button-container');
  });

  // Yape - Abrir modal con QR
  payWithYape?.addEventListener('click', () => {
    if (cart.length === 0) return;
    
    const { total, phoneNumber, amount, concept } = generatePaymentData();
    
    // Actualizar total en el modal
    document.getElementById('yapeTotal').textContent = `S/ ${total.toFixed(2)}`;
    
    // Mostrar imagen QR de Yape
    const qrContainer = document.getElementById('yapeQRCode');
    if (qrContainer) {
      qrContainer.innerHTML = `<img src="img/qryape.jpg" alt="QR Yape" style="width:100%; height:100%; object-fit:contain; border-radius:4px;">`;
    }
    
    // Mostrar modal
    yapeModal.classList.add('active');
    document.body.style.overflow = 'hidden';
  });

  // Plin - Abrir modal con QR
  payWithPlin?.addEventListener('click', () => {
    if (cart.length === 0) return;
    
    const { total, phoneNumber, amount, concept } = generatePaymentData();
    
    // Actualizar total en el modal
    document.getElementById('plinTotal').textContent = `S/ ${total.toFixed(2)}`;
    
    // Generar código QR con datos de pago
    // Formato simple para Plin: número de teléfono y monto
    const qrData = `${phoneNumber}|${amount}|${concept}`;
    generateQRCode('plinQRCode', qrData);
    
    // Mostrar modal
    plinModal.classList.add('active');
    document.body.style.overflow = 'hidden';
  });

  // Cerrar modales
  closeYapeModal?.addEventListener('click', () => {
    yapeModal.classList.remove('active');
    document.body.style.overflow = '';
  });

  closePlinModal?.addEventListener('click', () => {
    plinModal.classList.remove('active');
    document.body.style.overflow = '';
  });

  // Cerrar modales al hacer clic fuera
  yapeModal?.addEventListener('click', (e) => {
    if (e.target === yapeModal) {
      yapeModal.classList.remove('active');
      document.body.style.overflow = '';
    }
  });

  plinModal?.addEventListener('click', (e) => {
    if (e.target === plinModal) {
      plinModal.classList.remove('active');
      document.body.style.overflow = '';
    }
  });

  // Abrir apps Yape y Plin
  openYapeApp?.addEventListener('click', () => {
    const { phoneNumber, amount, concept } = generatePaymentData();
    // Intentar abrir app Yape
    const yapeUrl = `yape://pay?phone=${phoneNumber}&amount=${amount}&concept=${encodeURIComponent(concept)}`;
    window.location.href = yapeUrl;
    
    // Si no se abre la app, redirigir a Play Store/App Store
    setTimeout(() => {
      window.open('https://play.google.com/store/apps/details?id=com.bcp.yape', '_blank');
    }, 500);
  });

  openPlinApp?.addEventListener('click', () => {
    const { phoneNumber, amount, concept } = generatePaymentData();
    // Intentar abrir app Plin
    const plinUrl = `plin://pay?phone=${phoneNumber}&amount=${amount}&concept=${encodeURIComponent(concept)}`;
    window.location.href = plinUrl;
    
    // Si no se abre la app, redirigir a Play Store/App Store
    setTimeout(() => {
      window.open('https://play.google.com/store/apps/details?id=pe.interbank.plin', '_blank');
    }, 500);
  });

  // Confirmar pago Yape
  yapeConfirmPayment?.addEventListener('click', () => {
    const { message, total } = generateCartMessage();
    const paymentMessage = `${message}%0A%0AMétodo de pago: Yape%0A%0AHe realizado el pago. Por favor, confirma la recepción.`;
    const url = `https://wa.me/${phone}?text=${paymentMessage}`;
    window.open(url, '_blank');
    
    // Limpiar carrito
    sendCartUpdate({ action: 'clear' }).then(() => {
        closeCart();
        yapeModal.classList.remove('active');
        document.body.style.overflow = '';
        alert('Gracias por tu pago. Te contactaremos por WhatsApp para confirmar.');
    });
  });

  // Confirmar pago Plin
  plinConfirmPayment?.addEventListener('click', () => {
    const { message, total } = generateCartMessage();
    const paymentMessage = `${message}%0A%0AMétodo de pago: Plin%0A%0AHe realizado el pago. Por favor, confirma la recepción.`;
    const url = `https://wa.me/${phone}?text=${paymentMessage}`;
    window.open(url, '_blank');
    
    // Limpiar carrito
    sendCartUpdate({ action: 'clear' }).then(() => {
        closeCart();
        plinModal.classList.remove('active');
        document.body.style.overflow = '';
        alert('Gracias por tu pago. Te contactaremos por WhatsApp para confirmar.');
    });
  });

  // Checkout - Enviar por WhatsApp
  cartCheckout?.addEventListener('click', () => {
    if (cart.length === 0) return;

    const { message } = generateCartMessage();
    const url = `https://wa.me/${phone}?text=${message}`;
    window.open(url, '_blank');
  });

  // Inicializar carrito al cargar la página
  fetchCart();

  // ========== CHATBOT ==========
  const chatbotContainer = document.getElementById('chatbotContainer');
  const chatbotToggle = document.getElementById('chatbotToggle');
  const chatbotMinimize = document.getElementById('chatbotMinimize');
  const chatbotMessages = document.getElementById('chatbotMessages');
  const chatbotInput = document.getElementById('chatbotInput');
  const chatbotSend = document.getElementById('chatbotSend');
  const chatbotSuggestions = document.getElementById('chatbotSuggestions');
  const chatbotBadge = document.getElementById('chatbotBadge');

  // Base de conocimiento mejorada con IA
  const chatbotKnowledge = {
    productos: {
      keywords: ['producto', 'productos', 'ofrecen', 'venden', 'tienen', 'disponible', 'disponibles', 'recursos', 'material', 'materiales', 'catálogo', 'catalogo', 'qué hay', 'que hay', 'qué tienen'],
      synonyms: ['recurso educativo', 'material didáctico', 'contenido', 'oferta'],
      response: 'Ofrecemos diversos recursos educativos:\n\n📚 Sesiones de Aprendizajes - S/ 10.00\n📖 Unidades de Aprendizaje - S/ 10.00\n📦 Paquete: Sesiones + Evaluaciones - S/ 10.00\n\nTodos nuestros recursos están listos para imprimir y usar en el aula. ¿Te gustaría conocer más detalles de algún producto?'
    },
    comprar: {
      keywords: ['comprar', 'compra', 'pago', 'pagar', 'adquirir', 'cómo comprar', 'donde comprar', 'método de pago', 'forma de pago', 'realizar compra'],
      synonyms: ['ordenar', 'solicitar', 'obtener', 'conseguir'],
      response: 'Puedes comprar de varias formas:\n\n💳 PayPal\n💙 Yape\n🧡 Plin\n📱 WhatsApp\n\nSimplemente agrega los productos al carrito y selecciona tu método de pago preferido. También puedes contactarnos directamente por WhatsApp para más información.'
    },
    precios: {
      keywords: ['precio', 'precios', 'cuesta', 'cuanto', 'costo', 'tarifa', 'valor', 'pagar', 'pago'],
      synonyms: ['cuánto vale', 'cuanto vale', 'precio de', 'costo de', 'tarifa de'],
      response: 'Nuestros precios son muy accesibles:\n\n• Sesiones de Aprendizajes: S/ 10.00 el pack\n• Unidades de Aprendizaje: S/ 10.00\n• Paquete completo: S/ 10.00\n\nTodos los recursos incluyen material completo y listo para usar. ¿Te interesa algún producto en particular?'
    },
    contacto: {
      keywords: ['contacto', 'contactar', 'teléfono', 'telefono', 'email', 'correo', 'dirección', 'direccion', 'ubicación', 'ubicacion', 'localización'],
      synonyms: ['comunicarse', 'escribir', 'llamar', 'hablar', 'dirección física'],
      response: 'Puedes contactarnos de las siguientes formas:\n\n📧 Email: contacto@edurecursos.com\n📱 Teléfono: +51 910 126 697\n💬 WhatsApp: Disponible 24/7\n📍 Ubicación: Lima, Perú\n\nTambién puedes usar el formulario de contacto en nuestra página. ¡Estamos aquí para ayudarte!'
    },
    planLector: {
      keywords: ['plan lector', 'lectura', 'libros', 'fichas de lectura', 'fomento lectura'],
      synonyms: ['plan de lectura', 'programa lector', 'actividades lectura', 'promoción lectura'],
      response: 'Nuestro Plan Lector incluye:\n\n📚 Recomendaciones de libros por nivel\n📝 Actividades de lectura\n📋 Fichas de aprendizaje\n🎯 Estrategias para docentes\n\nTodo está diseñado para fomentar el hábito de lectura en los estudiantes. ¿Quieres más información?'
    },
    sesiones: {
      keywords: ['sesiones', 'sesión', 'clase', 'clases', 'aula', 'planificación', 'planificacion'],
      synonyms: ['sesión de clase', 'clase lista', 'material clase', 'plan de clase'],
      response: 'Nuestras sesiones de aprendizaje:\n\n✅ Listas para imprimir\n✅ Adaptables a tu contexto\n✅ Para primer y segundo grado\n✅ Incluyen actividades completas\n✅ Material didáctico incluido\n\nSon perfectas para ahorrar tiempo en la planificación. ¿Te gustaría ver un ejemplo?'
    },
    envio: {
      keywords: ['envío', 'envio', 'entrega', 'recibir', 'llegar', 'tiempo de entrega', 'cuando llega', 'descarga'],
      synonyms: ['cuándo llega', 'cuando llega', 'tiempo entrega', 'forma entrega', 'cómo recibir'],
      response: 'Los recursos son digitales, por lo que:\n\n⚡ Entrega inmediata después del pago\n📧 Se envían por email\n💾 Formato PDF descargable\n🖨️ Listos para imprimir\n\nUna vez confirmado el pago, recibirás el enlace de descarga al instante.'
    },
    saludo: {
      keywords: ['hola', 'hi', 'buenos días', 'buenas tardes', 'buenas noches', 'saludos', 'buen día'],
      synonyms: ['hey', 'qué tal', 'que tal', 'buen día', 'saludo'],
      response: '¡Hola! 👋\n\nSoy el asistente virtual de EduRecursos. Estoy aquí para ayudarte con cualquier pregunta sobre nuestros productos, precios, métodos de pago o cualquier otra consulta.\n\n¿En qué puedo ayudarte hoy?'
    },
    despedida: {
      keywords: ['gracias', 'adios', 'adiós', 'chau', 'hasta luego', 'nos vemos', 'bye'],
      synonyms: ['muchas gracias', 'gracias por todo', 'hasta pronto', 'nos vemos luego'],
      response: '¡De nada! 😊\n\nSi tienes más preguntas, no dudes en escribirme. También puedes contactarnos por WhatsApp para atención personalizada.\n\n¡Que tengas un excelente día!'
    },
    default: {
      response: 'Gracias por tu consulta. 😊\n\nPuedo ayudarte con información sobre:\n• Nuestros productos y recursos\n• Precios y métodos de pago\n• Plan lector\n• Contacto y ubicación\n\n¿Hay algo específico en lo que pueda ayudarte? También puedes contactarnos directamente por WhatsApp para atención personalizada.'
    }
  };

  // Sistema de IA mejorado con procesamiento de lenguaje natural
  const normalizeText = (text) => {
    return text
      .toLowerCase()
      .normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '') // Eliminar acentos
      .replace(/[^\w\s]/g, ' ') // Reemplazar caracteres especiales
      .replace(/\s+/g, ' ') // Múltiples espacios a uno
      .trim();
  };

  const calculateSimilarity = (text1, text2) => {
    const words1 = text1.split(' ');
    const words2 = text2.split(' ');
    const intersection = words1.filter(word => words2.includes(word));
    return intersection.length / Math.max(words1.length, words2.length);
  };

  const findBestMatch = (userMessage) => {
    const normalized = normalizeText(userMessage);
    const words = normalized.split(' ');
    
    let bestMatch = null;
    let bestScore = 0;
    let matchedCategory = null;

    // Buscar coincidencias exactas y por sinónimos
    for (const [category, data] of Object.entries(chatbotKnowledge)) {
      if (category === 'default') continue;
      
      let score = 0;
      
      // Coincidencias exactas de keywords
      for (const keyword of data.keywords) {
        if (normalized.includes(keyword)) {
          score += 2; // Peso mayor para keywords exactas
        }
      }
      
      // Coincidencias de sinónimos
      if (data.synonyms) {
        for (const synonym of data.synonyms) {
          if (normalized.includes(synonym)) {
            score += 1.5;
          }
        }
      }
      
      // Similitud por palabras
      const categoryText = [...data.keywords, ...(data.synonyms || [])].join(' ');
      const similarity = calculateSimilarity(normalized, categoryText);
      score += similarity * 0.5;
      
      if (score > bestScore) {
        bestScore = score;
        bestMatch = data.response;
        matchedCategory = category;
      }
    }

    // Si hay una coincidencia razonable, devolverla
    if (bestScore > 0.5) {
      return bestMatch;
    }

    // Análisis contextual avanzado
    const contextualMatch = analyzeContext(userMessage, normalized);
    if (contextualMatch) {
      return contextualMatch;
    }

    return chatbotKnowledge.default.response;
  };

  const analyzeContext = (originalMessage, normalized) => {
    // Detectar preguntas sobre características específicas
    if (normalized.includes('grado') || normalized.includes('nivel') || normalized.includes('edad')) {
      return 'Nuestros recursos están diseñados para diferentes niveles educativos:\n\n📚 Primer grado de primaria\n📚 Segundo grado de primaria\n📚 Material adaptable para otros niveles\n\n¿Para qué nivel estás buscando recursos?';
    }

    // Detectar interés en descuentos o promociones
    if (normalized.includes('descuento') || normalized.includes('promoción') || normalized.includes('promocion') || normalized.includes('oferta')) {
      return 'Actualmente ofrecemos precios accesibles en todos nuestros productos. Si compras múltiples recursos, puedes contactarnos por WhatsApp para consultar sobre paquetes especiales. 📱\n\n¿Te interesa algún paquete en particular?';
    }

    // Detectar preguntas sobre calidad o contenido
    if (normalized.includes('incluye') || normalized.includes('contiene') || normalized.includes('qué trae') || normalized.includes('que trae')) {
      return 'Nuestros recursos incluyen:\n\n✅ Material completo y estructurado\n✅ Actividades listas para usar\n✅ Guías para docentes\n✅ Formato PDF de alta calidad\n✅ Listos para imprimir\n\n¿Quieres saber más sobre algún producto específico?';
    }

    // Detectar preguntas sobre uso o implementación
    if (normalized.includes('cómo usar') || normalized.includes('como usar') || normalized.includes('implementar') || normalized.includes('aplicar')) {
      return 'Nuestros recursos son muy fáciles de usar:\n\n1️⃣ Descarga el PDF después del pago\n2️⃣ Revisa el material\n3️⃣ Imprime las actividades que necesites\n4️⃣ Adapta según tu contexto\n\nTodo está listo para usar directamente en el aula. ¿Tienes alguna pregunta específica sobre la implementación?';
    }

    return null;
  };

  // Función mejorada para encontrar la mejor respuesta con IA
  const findResponse = (userMessage) => {
    return findBestMatch(userMessage);
  };

  // Función para agregar mensaje al chat
  const addMessage = (text, isUser = false) => {
    const messageDiv = document.createElement('div');
    messageDiv.className = `chatbot-message ${isUser ? 'chatbot-message-user' : 'chatbot-message-bot'}`;
    
    const avatar = document.createElement('div');
    avatar.className = 'chatbot-avatar-small';
    if (!isUser) {
      avatar.innerHTML = '<svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/></svg>';
    }
    
    const content = document.createElement('div');
    content.className = 'chatbot-message-content';
    const p = document.createElement('p');
    // Convertir saltos de línea en <br>
    p.innerHTML = text.replace(/\n/g, '<br>');
    content.appendChild(p);
    
    messageDiv.appendChild(avatar);
    messageDiv.appendChild(content);
    
    chatbotMessages.appendChild(messageDiv);
    chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    
    // Ocultar sugerencias después del primer mensaje
    if (chatbotMessages.children.length > 1) {
      chatbotSuggestions.classList.add('hidden');
      chatbotBadge.style.display = 'none';
    }
  };

  // Función para mostrar indicador de "escribiendo"
  const showTypingIndicator = () => {
    const typingDiv = document.createElement('div');
    typingDiv.className = 'chatbot-message chatbot-message-bot chatbot-typing';
    typingDiv.id = 'typingIndicator';
    typingDiv.innerHTML = `
      <div class="chatbot-avatar-small">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor">
          <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
        </svg>
      </div>
      <div class="chatbot-message-content">
        <div class="typing-dots">
          <span></span><span></span><span></span>
        </div>
      </div>
    `;
    chatbotMessages.appendChild(typingDiv);
    chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
  };

  const removeTypingIndicator = () => {
    const typingIndicator = document.getElementById('typingIndicator');
    if (typingIndicator) {
      typingIndicator.remove();
    }
  };

  // Función para procesar mensaje del usuario con IA
  const processMessage = (userMessage) => {
    if (!userMessage.trim()) return;
    
    // Agregar mensaje del usuario
    addMessage(userMessage, true);
    
    // Mostrar indicador de "escribiendo" (IA procesando)
    showTypingIndicator();
    
    // Simular procesamiento de IA con delay variable según complejidad
    const complexity = userMessage.length > 50 ? 800 : 600;
    setTimeout(() => {
      removeTypingIndicator();
      const response = findResponse(userMessage);
      addMessage(response);
    }, complexity);
  };

  // Abrir/cerrar chatbot
  chatbotToggle?.addEventListener('click', () => {
    chatbotContainer.classList.add('active');
    chatbotInput.focus();
  });

  chatbotMinimize?.addEventListener('click', () => {
    chatbotContainer.classList.remove('active');
  });

  // Enviar mensaje
  chatbotSend?.addEventListener('click', () => {
    const message = chatbotInput.value.trim();
    if (message) {
      processMessage(message);
      chatbotInput.value = '';
    }
  });

  // Enviar con Enter
  chatbotInput?.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') {
      const message = chatbotInput.value.trim();
      if (message) {
        processMessage(message);
        chatbotInput.value = '';
      }
    }
  });

  // Botones de sugerencias
  document.querySelectorAll('.chatbot-suggestion-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const question = btn.getAttribute('data-question');
      processMessage(question);
    });
  });

  // Auto-abrir chatbot después de 3 segundos (opcional)
  setTimeout(() => {
    if (!chatbotContainer.classList.contains('active')) {
      chatbotBadge.style.display = 'flex';
    }
  }, 3000);

  // ========== MÉTODOS DE PAGO FOOTER ==========
  const footerPayPal = document.getElementById('footerPayPal');
  const footerYape = document.getElementById('footerYape');
  const footerPlin = document.getElementById('footerPlin');
  const phoneNumber = '910126697'; // Número para Yape y Plin (mismo que WhatsApp)

  // PayPal - Abrir modal o redirigir
  footerPayPal?.addEventListener('click', () => {
    // Intentar abrir el modal del carrito si existe, o redirigir a PayPal
    const paypalBtn = document.getElementById('payWithPayPal');
    if (paypalBtn && !paypalBtn.disabled) {
      paypalBtn.click();
    } else {
      // Si no hay carrito, abrir PayPal directamente
      window.open('https://www.paypal.com/pe/home', '_blank');
    }
  });

  // Yape - Abrir app o mostrar información
  footerYape?.addEventListener('click', () => {
    // Intentar abrir el modal de Yape del carrito
    const yapeBtn = document.getElementById('payWithYape');
    if (yapeBtn && !yapeBtn.disabled) {
      yapeBtn.click();
    } else {
      // Si no hay carrito, abrir modal directamente con la imagen QR
      const yapeModal = document.getElementById('yapeModal');
      const qrContainer = document.getElementById('yapeQRCode');
      if (yapeModal && qrContainer) {
        // Actualizar total (0 si no hay carrito)
        document.getElementById('yapeTotal').textContent = 'S/ 0.00';
        
        // Mostrar imagen QR de Yape
        qrContainer.innerHTML = `<img src="img/qryape.jpg" alt="QR Yape" style="width:100%; height:100%; object-fit:contain; border-radius:4px;">`;
        
        // Mostrar modal
        yapeModal.classList.add('active');
        document.body.style.overflow = 'hidden';
      } else {
        // Intentar abrir app Yape como fallback
        const yapeUrl = `yape://pay?phone=${phoneNumber}`;
        window.location.href = yapeUrl;
      }
    }
  });

  // Plin - Abrir app o mostrar información
  footerPlin?.addEventListener('click', () => {
    // Intentar abrir el modal de Plin del carrito
    const plinBtn = document.getElementById('payWithPlin');
    if (plinBtn && !plinBtn.disabled) {
      plinBtn.click();
    } else {
      // Intentar abrir app Plin
      const plinUrl = `plin://pay?phone=${phoneNumber}`;
      window.location.href = plinUrl;
      
      // Si no se abre la app, mostrar información
      setTimeout(() => {
        const message = `Plin: ${phoneNumber}\n\nEscanea el código QR o transfiere al número indicado.`;
        alert(message);
      }, 500);
    }
  });
});