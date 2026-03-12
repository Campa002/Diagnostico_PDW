

/* ─────────────────────────────────────────────────────────
   1. DATOS ESTÁTICOS — LÍNEA DE TIEMPO (preview)
───────────────────────────────────────────────────────── */
const eventos = [
  { anio: "24 Mar 1976", titulo: "Golpe de Estado",
    desc: "La Junta Militar conformada por Videla, Massera y Agosti derroca al gobierno constitucional. Comienza el Proceso de Reorganización Nacional." },
  { anio: "30 Abr 1977", titulo: "Primera Ronda de las Madres",
    desc: "Catorce madres comienzan a caminar en círculo en la Plaza de Mayo con pañuelos blancos, desafiando la prohibición de reunirse." },
  { anio: "Jun 1978", titulo: "Mundial de Fútbol Argentina 78",
    desc: "La dictadura usa el Mundial como propaganda. Mientras Argentina salía campeón, en la ESMA continuaban las torturas y los vuelos de la muerte." },
  { anio: "Abr 1982", titulo: "Guerra de Malvinas",
    desc: "La Junta invade las Islas Malvinas. La derrota ante el Reino Unido precipita el colapso del régimen. Mueren más de 600 soldados argentinos." },
  { anio: "10 Dic 1983", titulo: "Retorno de la Democracia",
    desc: "Raúl Alfonsín asume la presidencia. Se crea la CONADEP. En 1985 se realiza el histórico Juicio a las Juntas Militares." }
];

/* ─────────────────────────────────────────────────────────
   2. DATOS ESTÁTICOS — TESTIMONIOS (preview)
───────────────────────────────────────────────────────── */
const testimoniosPreview = [
  { fuente: "Testimonio de Adriana Calvo — sobreviviente",
    texto: "Nos hacían escuchar los gritos de los que eran torturados en la habitación de al lado. Nunca voy a olvidar esos sonidos." },
  { fuente: "Testimonio de Graciela Lois — familiar",
    texto: "Mi marido fue secuestrado una madrugada. Durante años busqué en todos los hospitales, en todas las morgues. Nunca supe qué fue de él." },
  { fuente: "Testimonio de Estela de Carlotto — Abuelas",
    texto: "Mi hija Laura fue secuestrada embarazada. A ese nieto lo busqué 36 años. En 2014 lo encontré. Pero hay más de 300 nietos que todavía no saben quiénes son." }
];

/* ─────────────────────────────────────────────────────────
   3. RENDERIZAR LÍNEA DE TIEMPO
───────────────────────────────────────────────────────── */
function renderTimeline() {
  const container = document.getElementById('timeline-container');
  if (!container) return;

  container.innerHTML = eventos.map((e, i) => `
    <div class="timeline-item" style="transition-delay:${i * 0.08}s">
      <div class="timeline-dot"></div>
      <p class="timeline-anio">${e.anio}</p>
      <h3 class="timeline-titulo">${e.titulo}</h3>
      <p class="timeline-desc">${e.desc}</p>
    </div>
  `).join('');
}

/* ─────────────────────────────────────────────────────────
   4. RENDERIZAR TESTIMONIOS
───────────────────────────────────────────────────────── */
function renderTestimonios() {
  const container = document.getElementById('testimonios-container');
  if (!container) return;

  container.innerHTML = testimoniosPreview.map(t => `
    <div class="testimonio-card">
      <p class="testimonio-texto">${t.texto}</p>
      <p class="testimonio-fuente">${t.fuente}</p>
    </div>
  `).join('');
}

/* ─────────────────────────────────────────────────────────
   5. FORMULARIO DEMO — agrega card visualmente sin BD
───────────────────────────────────────────────────────── */
function initFormDemo() {
  const btn = document.getElementById('btn-guardar-testimonio');
  if (!btn) return;

  btn.addEventListener('click', function () {
    const fuente = document.getElementById('fuente')?.value.trim();
    const texto  = document.getElementById('texto')?.value.trim();

    if (!fuente || !texto) {
      mostrarToast('⚠ Completá ambos campos.');
      return;
    }

    const grid = document.getElementById('testimonios-container');
    if (grid) {
      const card = document.createElement('div');
      card.className = 'testimonio-card';
      card.innerHTML = `
        <p class="testimonio-texto">${texto}</p>
        <p class="testimonio-fuente">${fuente}</p>
      `;
      grid.prepend(card);
    }

    document.getElementById('fuente').value = '';
    document.getElementById('texto').value  = '';
    mostrarToast('✓ Visible en pantalla. Para guardar en BD: php/admin_testimonios.php');
  });
}

/* ─────────────────────────────────────────────────────────
   6. CONTROL DE MÚSICA
───────────────────────────────────────────────────────── */
let musicaActiva = false;

function initMusica() {
  const audio     = document.getElementById('audio-fondo');
  const btnMusica = document.getElementById('btn-musica');
  const ondas     = document.getElementById('ondas');
  if (!btnMusica) return;

  btnMusica.addEventListener('click', function () {
    musicaActiva = !musicaActiva;

    if (musicaActiva) {
      if (audio) audio.play().catch(() => {});
      btnMusica.textContent = '⏸';
      ondas?.classList.add('playing');
      mostrarToast('♪ Reproduciendo música de fondo.');
    } else {
      if (audio) audio.pause();
      btnMusica.textContent = '▶';
      ondas?.classList.remove('playing');
      mostrarToast('⏸ Música pausada.');
    }
  });
}

/* ─────────────────────────────────────────────────────────
   7. FORMULARIO DE CONTACTO
───────────────────────────────────────────────────────── */
function initFormContacto() {
  const btn = document.getElementById('btn-contacto');
  if (!btn) return;

  btn.addEventListener('click', function (e) {
    e.preventDefault(); // Evitar comportamiento por defecto

    const nombre = document.getElementById('nombre-contacto')?.value.trim();
    const email  = document.getElementById('email-contacto')?.value.trim();
    const msg    = document.getElementById('msg-contacto')?.value.trim();

    if (!nombre || !email || !msg) {
      mostrarToast('⚠ Completá todos los campos.');
      return;
    }

    // Preparar los datos para enviar vía POST
    const formData = new FormData();
    formData.append('nombre', nombre);
    formData.append('email', email);
    formData.append('mensaje', msg);

    // Deshabilitar el botón mientras se envía
    btn.disabled = true;
    btn.textContent = 'Enviando...';

    // Enviar a guardar_contacto.php usando fetch
    fetch('php/guardar_contacto.php', {
      method: 'POST',
      body: formData
    })
    .then(response => {
      console.log('Estado de respuesta:', response.status);
      return response.text(); // Primero como texto para ver qué llega
    })
    .then(text => {
      console.log('Respuesta del servidor:', text);
      try {
        const data = JSON.parse(text);
        if (data.success) {
          mostrarToast('✓ ' + data.message);
          // Limpiar campos
          document.getElementById('nombre-contacto').value = '';
          document.getElementById('email-contacto').value  = '';
          document.getElementById('msg-contacto').value    = '';
        } else {
          mostrarToast('⚠ ' + data.message);
        }
      } catch (error) {
        console.error('Error parseando JSON:', error);
        console.error('Texto recibido:', text);
        mostrarToast('⚠ Error en la respuesta del servidor.');
      }
    })
    .catch(error => {
      console.error('Error en fetch:', error);
      mostrarToast('⚠ Error al conectar con el servidor.');
    })
    .finally(() => {
      // Reestablecer el botón
      btn.disabled = false;
      btn.textContent = 'Enviar Mensaje';
    });
  });
}

/* ─────────────────────────────────────────────────────────
   8. TOAST
───────────────────────────────────────────────────────── */
let toastTimer;
function mostrarToast(msg) {
  const toast = document.getElementById('toast');
  if (!toast) return;
  toast.textContent = msg;
  toast.classList.add('show');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => toast.classList.remove('show'), 3400);
}

/* ─────────────────────────────────────────────────────────
   9. INTERSECTION OBSERVER — anima .timeline-item al scroll
───────────────────────────────────────────────────────── */
function initObserver() {
  const items = document.querySelectorAll('.timeline-item');
  if (!items.length) return;

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) e.target.classList.add('visible');
    });
  }, { threshold: 0.15 });

  items.forEach(item => observer.observe(item));
}

/* ─────────────────────────────────────────────────────────
   10. INICIALIZACIÓN
───────────────────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', function () {
  renderTimeline();
  renderTestimonios();
  initFormDemo();
  initMusica();
  initFormContacto();
  setTimeout(initObserver, 100);
});