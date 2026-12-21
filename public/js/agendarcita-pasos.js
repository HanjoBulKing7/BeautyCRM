/**
 * Reserva por pasos en celular: se muestra un paso a la vez y la página avanza sola
 * (servicio → fecha y hora → confirmar), sin tener que ir bajando por toda la página.
 * En pantallas grandes no cambia nada.
 */
(() => {
  const main = document.getElementById('agendarcita');
  const stepper = document.getElementById('bbStepper');
  if (!main || !stepper) return;

  const mq = window.matchMedia('(max-width: 900px)');
  const secciones = {
    1: document.querySelector('[data-step-section="1"]'),
    2: document.querySelector('[data-step-section="2"]'),
    3: document.querySelector('[data-step-section="3"]'),
  };
  const elegidos = document.getElementById('bbSelectedPanel');
  const listaElegidos = document.getElementById('bbSelectedList');
  const horas = document.getElementById('bbTimesPanel');
  const fechaInput = document.getElementById('bbDateInput');
  const horaInput = document.getElementById('bbHourInput');

  let paso = 1;

  const hayServicio = () => (listaElegidos?.querySelectorAll('.bb-selectedCard').length || 0) > 0;
  const hayFechaHora = () => !!(fechaInput?.value && horaInput?.value);
  const pasoMaximo = () => (hayServicio() ? (hayFechaHora() ? 3 : 2) : 1);

  function subirAlPaso() {
    const top = (stepper.parentElement.querySelector('form') || stepper).getBoundingClientRect().top + window.scrollY - 150;
    window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
  }

  function irA(n, { scroll = true } = {}) {
    paso = Math.min(Math.max(1, n), pasoMaximo());
    main.dataset.paso = String(paso);
    stepper.querySelectorAll('.bb-stepper__step').forEach((s) => {
      const k = Number(s.dataset.step);
      s.classList.toggle('is-active', k === paso);
      s.classList.toggle('is-done', k < paso);
      s.classList.toggle('is-reachable', k <= pasoMaximo());
    });
    pintarResumen();
    if (scroll && mq.matches) subirAlPaso();
  }

  // ── Botones "Atrás" y "Agregar otro servicio" ──
  function botonAtras(n, texto) {
    const b = document.createElement('button');
    b.type = 'button';
    b.className = 'bb-wiz-back';
    b.innerHTML = `<span aria-hidden="true">←</span> ${texto}`;
    b.addEventListener('click', () => irA(n));
    return b;
  }
    secciones[3]?.prepend(botonAtras(2, 'Cambiar fecha u hora'));

  if (elegidos) {
    const otro = document.createElement('button');
    otro.type = 'button';
    otro.className = 'bb-wiz-add';
    otro.textContent = '+ Agregar otro servicio';
    otro.addEventListener('click', () => irA(1));
    elegidos.appendChild(otro);
  }

  // ── Resumen de fecha y hora en el paso 3 ──
  const resumen = document.createElement('div');
  resumen.className = 'bb-wiz-resumen';
  secciones[3]?.querySelector('.bb-panel__titleRow')?.after(resumen);

  function pintarResumen() {
    if (!fechaInput?.value || !horaInput?.value) { resumen.innerHTML = ''; return; }
    const [y, m, d] = fechaInput.value.split('-').map(Number);
    let fecha = new Date(y, m - 1, d).toLocaleDateString('es-MX', { weekday: 'long', day: 'numeric', month: 'long' });
    fecha = fecha.charAt(0).toUpperCase() + fecha.slice(1);
    const servicios = [...(listaElegidos?.querySelectorAll('.bb-selected__name') || [])].map((n) => n.textContent.trim());
    resumen.innerHTML = `
      <div class="bb-wiz-resumen__fila"><span>Cuándo</span><strong>${fecha} · ${horaInput.value}</strong></div>
      <div class="bb-wiz-resumen__fila"><span>Servicio${servicios.length > 1 ? 's' : ''}</span><strong>${servicios.join(', ')}</strong></div>`;
  }

  // ── El stepper también sirve para regresar ──
  stepper.querySelectorAll('.bb-stepper__step').forEach((s) => {
    s.addEventListener('click', () => {
      const k = Number(s.dataset.step);
      if (k <= pasoMaximo()) irA(k);
    });
  });

  // ── Avance automático ──
  document.addEventListener('bb:servicio-agregado', () => {
    if (mq.matches) setTimeout(() => irA(2), 180);
  });
  document.addEventListener('bb:fecha-elegida', () => {
    if (!mq.matches || !horas) return;
    setTimeout(() => {
      const top = horas.getBoundingClientRect().top + window.scrollY - 150;
      window.scrollTo({ top, behavior: 'smooth' });
    }, 80);
  });
  document.addEventListener('bb:hora-elegida', () => {
    if (mq.matches) setTimeout(() => irA(3), 250);
    else pintarResumen();
  });
  document.addEventListener('bb:reserva-lista', (e) => {
    const { servicios, fecha, hora } = e.detail || {};
    irA(servicios ? (fecha && hora ? 3 : 2) : 1, { scroll: false });
  });

  // Si quitan todos los servicios, regresa al paso 1
  if (listaElegidos) {
    new MutationObserver(() => {
      if (!hayServicio() && paso !== 1) irA(1);
      else irA(paso, { scroll: false });
    }).observe(listaElegidos, { childList: true });
  }

  function aplicarModo() {
    main.classList.toggle('bb-wizard', mq.matches);
  }
  mq.addEventListener?.('change', aplicarModo);
  aplicarModo();
  irA(pasoMaximo(), { scroll: false });
})();
