/* ============================================================
   HOME — Efectos al hacer scroll (estilo "Tu Web Perfecta")
   - Textos que se van "pintando" palabra por palabra
   - Palabras clave que se subrayan en dorado
   - Imágenes que se descubren con una cortina
   - Íconos que aparecen con un pequeño rebote
   Usa el GSAP + ScrollTrigger que ya carga la portada.
   No toca el scroll ni el ancho de la página.
   ============================================================ */
(function () {
  'use strict';

  if (!window.gsap || !window.ScrollTrigger || !document.querySelector('.bb-homehero')) return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.querySelectorAll('.bb-mark').forEach(m => m.classList.add('is-on'));
    return;
  }

  gsap.registerPlugin(ScrollTrigger);

  /* ── 1. Texto que se pinta palabra por palabra ─────────────
     Parte el texto en palabras (respetando <strong>, <span>, <br>)
     y va subiendo su opacidad conforme bajas. */
  function partirEnPalabras(el) {
    const palabras = [];
    const recorrer = nodo => {
      [...nodo.childNodes].forEach(hijo => {
        if (hijo.nodeType === 3) {
          const frag = document.createDocumentFragment();
          hijo.textContent.split(/(\s+)/).forEach(trozo => {
            if (!trozo) return;
            if (/^\s+$/.test(trozo)) { frag.appendChild(document.createTextNode(trozo)); return; }
            const s = document.createElement('span');
            s.className = 'bb-word';
            s.textContent = trozo;
            frag.appendChild(s);
            palabras.push(s);
          });
          hijo.replaceWith(frag);
        } else if (hijo.nodeType === 1 && hijo.tagName !== 'BR') {
          recorrer(hijo);
        }
      });
    };
    recorrer(el);
    return palabras;
  }

  document.querySelectorAll('.bb-people__lead, .bb-promo-white__desc').forEach(p => {
    const palabras = partirEnPalabras(p);
    if (!palabras.length) return;
    gsap.fromTo(palabras, { opacity: 0.14 }, {
      opacity: 1,
      ease: 'none',
      stagger: 0.08,
      scrollTrigger: { trigger: p, start: 'top 85%', end: 'bottom 55%', scrub: 0.6 },
    });
  });

  /* ── 2. Subrayado dorado en palabras clave ──────────────── */
  const marcas = document.querySelectorAll(
    '.bb-people__lead strong, .bb-promo-white__desc strong, .bb-promo-white__accent, .bb-mark'
  );
  marcas.forEach(m => {
    m.classList.add('bb-mark');
    ScrollTrigger.create({
      trigger: m,
      start: 'top 72%',
      onEnter: () => m.classList.add('is-on'),
      onLeaveBack: () => m.classList.remove('is-on'),
    });
  });

  /* ── 3. Títulos: cada palabra sube y aparece ────────────── */
  document.querySelectorAll('.gallery__big-title, .bb-people__title, .bb-promo-white__title').forEach(t => {
    const palabras = partirEnPalabras(t);
    if (!palabras.length) return;
    gsap.set(palabras, { display: 'inline-block' });
    gsap.from(palabras, {
      yPercent: 60,
      opacity: 0,
      rotate: 3,
      duration: 0.8,
      ease: 'power3.out',
      stagger: 0.07,
      scrollTrigger: { trigger: t, start: 'top 85%', toggleActions: 'play none none reverse' },
    });
  });

  /* ── 4. Imágenes que se descubren con cortina ───────────── */
  const imagenes = document.querySelectorAll('.gallery-card img, .find-us__media img');
  imagenes.forEach(img => {
    gsap.fromTo(img,
      { clipPath: 'inset(100% 0% 0% 0%)', scale: 1.18 },
      {
        clipPath: 'inset(0% 0% 0% 0%)',
        scale: 1,
        duration: 1.3,
        ease: 'power4.out',
        scrollTrigger: { trigger: img, start: 'top 90%', toggleActions: 'play none none reverse' },
      });
  });

  /* ── 5. Íconos con rebote ───────────────────────────────── */
  // Métricas (estrella, corazón, medalla)
  const iconosMetricas = [...document.querySelectorAll('section svg.h-9')].map(svg => svg.parentElement);
  if (iconosMetricas.length) {
    gsap.from(iconosMetricas, {
      scale: 0, rotate: -25, opacity: 0,
      duration: 0.9, ease: 'back.out(2.2)', stagger: 0.15,
      scrollTrigger: { trigger: iconosMetricas[0], start: 'top 88%', toggleActions: 'play none none reverse' },
    });
  }

  // Palomitas de la promoción: se dibujan
  const palomitas = document.querySelectorAll('.bb-promo-white__list svg polyline');
  palomitas.forEach((linea, i) => {
    const largo = linea.getTotalLength ? linea.getTotalLength() : 24;
    gsap.fromTo(linea,
      { strokeDasharray: largo, strokeDashoffset: largo },
      {
        strokeDashoffset: 0, duration: 0.6, delay: i * 0.2, ease: 'power2.out',
        scrollTrigger: { trigger: linea.closest('ul'), start: 'top 80%', toggleActions: 'play none none reverse' },
      });
  });

  // Íconos de "Visítanos" (ubicación, teléfono, horario)
  const iconosVisita = document.querySelectorAll('.find-us-section svg');
  if (iconosVisita.length) {
    gsap.from(iconosVisita, {
      scale: 0, opacity: 0, duration: 0.7, ease: 'back.out(2.5)', stagger: 0.12,
      scrollTrigger: { trigger: iconosVisita[0], start: 'top 88%', toggleActions: 'play none none reverse' },
    });
  }

  // Estrellas de las reseñas: una por una
  document.querySelectorAll('.review-stars').forEach(cont => {
    const estrellas = partirEnPalabras(cont);
    if (!estrellas.length) {
      cont.innerHTML = cont.textContent.trim().split('').map(c => `<span class="bb-word">${c}</span>`).join('');
    }
  });
  document.querySelectorAll('.review-card').forEach(card => {
    const estrellas = card.querySelectorAll('.review-stars .bb-word');
    gsap.set(estrellas, { display: 'inline-block' });
    gsap.from(estrellas, {
      scale: 0, opacity: 0, duration: 0.5, ease: 'back.out(3)', stagger: 0.08,
      scrollTrigger: { trigger: card, start: 'top 88%', toggleActions: 'play none none reverse' },
    });
  });

  window.addEventListener('load', () => ScrollTrigger.refresh());
})();
