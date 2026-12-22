/* Beauty Bonita — propuesta de rediseño (/nuevo-inicio)
   Scroll suave con Lenis sincronizado con GSAP ScrollTrigger (como el repo
   de Tu Web Perfecta), más los efectos de la versión en línea de TWP:
   inclinación 3D del hero, texto que se escribe solo, guía que recorre
   las tarjetas, revelado con desenfoque y texto que se llena al bajar. */
(function () {
    'use strict';

    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const isMobile = () => window.innerWidth <= 900;
    const $ = (s, c = document) => c.querySelector(s);
    const $$ = (s, c = document) => Array.from(c.querySelectorAll(s));
    const HEADER = 20;
    // Celulares y tabletas: scroll nativo del teléfono y solo efectos ligeros
    // (el scroll suave, la portada fijada con zoom y los desenfoques se sienten trabados ahí)
    const tactil = window.matchMedia('(max-width: 900px), (hover: none), (pointer: coarse)').matches;
    if (tactil) document.documentElement.classList.add('rd-tactil');

    /* ---------- Scroll suave ---------- */
    let lenis = null;
    if (!reduce && !tactil && window.Lenis) {
        lenis = new Lenis({ lerp: 0.085, wheelMultiplier: 1, smoothWheel: true });
        window.lenis = lenis;
        if (window.gsap && window.ScrollTrigger) {
            gsap.registerPlugin(ScrollTrigger);
            lenis.on('scroll', ScrollTrigger.update);
            gsap.ticker.add((t) => lenis.raf(t * 1000));
            gsap.ticker.lagSmoothing(0);
        } else {
            const raf = (t) => { lenis.raf(t); requestAnimationFrame(raf); };
            requestAnimationFrame(raf);
        }
    } else if (window.gsap && window.ScrollTrigger) {
        gsap.registerPlugin(ScrollTrigger);
        // La barra de direcciones del celular cambia la altura: no recalcular por eso
        ScrollTrigger.config({ ignoreMobileResize: true });
    }

    const irA = (hash, extra = 0) => {
        const el = hash === '#inicio' ? document.body : $(hash);
        if (!el) return;
        const off = -HEADER + 10 - extra;
        if (lenis) lenis.scrollTo(el, { offset: off, duration: 1.3 });
        else window.scrollTo({ top: el.getBoundingClientRect().top + window.scrollY + off, behavior: reduce ? 'auto' : 'smooth' });
    };

    const header = document.querySelector('.Normal-header');

    // Enlaces internos (#servicios, etc.) con scroll suave
    $$('[data-go]').forEach((a) => a.addEventListener('click', (e) => {
        const h = a.getAttribute('href');
        if (!h || h.charAt(0) !== '#') return;
        e.preventDefault();
        irA(h);
    }));

    /* ---------- Header y barra móvil ---------- */
    const bar = $('#rdMobileBar');
    const servicios = $('#servicios');
    const onScroll = () => {
        const y = window.scrollY;
        // La fila de categorías se pega debajo del menú (o arriba si el menú se escondió)
        if (header) {
            const visible = !header.classList.contains('is-hidden');
            document.documentElement.style.setProperty('--rd-top', (visible ? header.offsetHeight : 0) + 'px');
        }
        // La barra aparece al pasar el hero y se esconde mientras ves los servicios
        const r = servicios.getBoundingClientRect();
        const enServicios = r.top < window.innerHeight * 0.6 && r.bottom > window.innerHeight * 0.4;
        bar.classList.toggle('is-on', y > window.innerHeight * 1.2 && !enServicios);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    /* ---------- Pestañas de servicios ---------- */
    const tabs = $$('.rd-tab');
    tabs.forEach((tab) => tab.addEventListener('click', () => {
        tabs.forEach((t) => { t.classList.remove('is-active'); t.setAttribute('aria-selected', 'false'); });
        $$('.rd-panel').forEach((p) => { p.classList.remove('is-active'); p.hidden = true; });
        tab.classList.add('is-active');
        tab.setAttribute('aria-selected', 'true');
        const panel = $('#panel-' + tab.dataset.tab);
        panel.hidden = false;
        panel.classList.add('is-active');
        // Centra la pestaña en su fila sin mover la página
        const fila = tab.parentElement;
        fila.scrollTo({ left: tab.offsetLeft - (fila.clientWidth - tab.offsetWidth) / 2, behavior: reduce ? 'auto' : 'smooth' });
        // En celular, regresa al inicio de la lista elegida
        if (isMobile() && panel.getBoundingClientRect().top < 140) irA('#' + panel.id, $('.rd-tabs').offsetHeight + 6);
        if (window.ScrollTrigger) ScrollTrigger.refresh();
    }));
    // Flechas del teclado entre pestañas
    $('.rd-tabs')?.addEventListener('keydown', (e) => {
        if (!['ArrowRight', 'ArrowLeft'].includes(e.key)) return;
        const i = tabs.indexOf(document.activeElement);
        if (i < 0) return;
        const n = tabs[(i + (e.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length];
        n.focus(); n.click();
    });

    /* ---------- Texto que se escribe solo (tarjeta del hero) ---------- */
    const typing = $('#rdTyping');
    const nombres = (window.RD_SERVICIOS || []).filter(Boolean);
    if (typing && nombres.length && !reduce) {
        let i = 0;
        const escribir = (txt, k = 0) => {
            typing.textContent = txt.slice(0, k);
            if (k < txt.length) return setTimeout(() => escribir(txt, k + 1), 55);
            setTimeout(() => borrar(txt, txt.length), 1900);
        };
        const borrar = (txt, k) => {
            typing.textContent = txt.slice(0, k);
            if (k > 0) return setTimeout(() => borrar(txt, k - 1), 25);
            i = (i + 1) % nombres.length;
            setTimeout(() => escribir(nombres[i]), 250);
        };
        typing.textContent = '';
        setTimeout(() => escribir(nombres[0]), 900);
    }

    /* ---------- Inclinación 3D del hero con el mouse ---------- */
    const area = $('#rdTiltArea');
    const tilt = $('#rdTilt');
    if (area && tilt && !reduce && window.matchMedia('(hover: hover)').matches) {
        area.addEventListener('mouseenter', () => { tilt.style.transition = 'none'; });
        area.addEventListener('mousemove', (e) => {
            const r = area.getBoundingClientRect();
            const x = (e.clientX - r.left) / r.width - 0.5;
            const y = (e.clientY - r.top) / r.height - 0.5;
            tilt.style.transform = `rotateY(${x * 14}deg) rotateX(${-y * 12}deg)`;
        });
        area.addEventListener('mouseleave', () => {
            tilt.style.transition = 'transform .6s ease';
            tilt.style.transform = 'rotateY(0) rotateX(0)';
        });
    }

    /* ---------- Revelado con desenfoque ---------- */
    const reveals = $$('[data-reveal]');
    if (reduce || !('IntersectionObserver' in window)) {
        reveals.forEach((el) => el.classList.add('is-in'));
    } else {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((en) => {
                if (!en.isIntersecting) return;
                const el = en.target;
                // Escalonado entre hermanos
                const hermanos = Array.from(el.parentElement.children).filter((c) => c.hasAttribute('data-reveal'));
                el.style.transitionDelay = Math.min(hermanos.indexOf(el), 5) * 0.08 + 's';
                el.classList.add('is-in');
                io.unobserve(el);
            });
        }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
        reveals.forEach((el) => io.observe(el));
    }

    /* ---------- Guía que recorre las ventajas ---------- */
    const adv = $('#rdAdv');
    const roamer = $('#rdRoamer');
    if (adv && roamer) {
        const cards = $$('.rd-adv__card', adv);
        let idx = 0, timer = null;
        const mover = () => {
            const c = cards[idx];
            const a = adv.getBoundingClientRect();
            const r = c.getBoundingClientRect();
            cards.forEach((k) => k.classList.remove('is-lit'));
            c.classList.add('is-lit');
            roamer.style.left = (r.right - a.left - 18) + 'px';
            roamer.style.top = (r.top - a.top + 4) + 'px';
            idx = (idx + 1) % cards.length;
        };
        const io = new IntersectionObserver(([en]) => {
            if (en.isIntersecting && !timer) { setTimeout(mover, 500); timer = setInterval(mover, reduce ? 6000 : 3200); }
            else if (!en.isIntersecting && timer) { clearInterval(timer); timer = null; }
        }, { threshold: 0.3 });
        io.observe(adv);
        window.addEventListener('resize', () => { idx = (idx - 1 + cards.length) % cards.length; mover(); });
    }

    /* ---------- Efectos con GSAP ---------- */
    if (reduce || !window.gsap || !window.ScrollTrigger) return;

    // Hero: se desvanece y se aleja al bajar (como el hero de TWP)
    // (misma idea que la portada actual: se fija, la foto hace zoom y el texto crece y se va;
    //  aquí el velo es crema en vez de negro, para pasar suave a las secciones claras)
    if (!tactil) {
    const heroTl = gsap.timeline({
        scrollTrigger: { trigger: '.rd-hero', start: 'top top', end: '+=110%', scrub: true, pin: true, anticipatePin: 1 },
    });
    heroTl.to('#rdHeroBg', { scale: 1.22, ease: 'none' }, 0)
        .to('#rdHeroText', { scale: 1.12, ease: 'none' }, 0)
        .to('.rd-scrollcue', { opacity: 0, ease: 'none', duration: 0.35 }, 0)
        .to('#rdHeroText', { opacity: 0, ease: 'none', duration: 0.4 }, 0.5)
        .to('#rdHeroVeil', { opacity: 1, ease: 'none', duration: 0.45 }, 0.55);

    // Servicios entra con zoom suave desde el hero
    gsap.from('#servicios .rd-wrap', {
        scale: 1.06, opacity: 0.4, ease: 'none',
        scrollTrigger: { trigger: '#servicios', start: 'top 90%', end: 'top 35%', scrub: true },
    });
    } else {
        // En celular: sin fijar la portada; el texto solo se desvanece al bajar
        gsap.to('#rdHeroText, .rd-scrollcue', {
            opacity: 0, y: -40, ease: 'none',
            scrollTrigger: { trigger: '.rd-hero', start: 'top top', end: 'bottom 30%', scrub: true },
        });
    }

    // Texto que se llena palabra por palabra
    $$('[data-fill]').forEach((p) => {
        p.innerHTML = p.textContent.trim().split(/\s+/).map((w) => `<span class="w">${w}</span>`).join(' ');
        gsap.to($$('.w', p), {
            opacity: 1, stagger: 0.05, ease: 'none',
            scrollTrigger: { trigger: p, start: 'top 82%', end: 'bottom 50%', scrub: true },
        });
    });

    // Fotos que se descubren como cortina
    $$('.rd-clip').forEach((f) => {
        if (tactil) return; // en celular la foto aparece con el revelado normal
        gsap.fromTo(f, { clipPath: 'inset(18% 12% 18% 12% round 22px)' }, {
            clipPath: 'inset(0% 0% 0% 0% round 22px)', ease: 'none',
            scrollTrigger: { trigger: f, start: 'top 90%', end: 'top 40%', scrub: true },
        });
        gsap.fromTo(f.querySelector('img'), { scale: 1.25 }, {
            scale: 1, ease: 'none',
            scrollTrigger: { trigger: f, start: 'top bottom', end: 'bottom top', scrub: true },
        });
    });

    // Íconos que aparecen con rebote
    $$('.rd-icon').forEach((ic) => {
        if (ic.closest('.rd-panel')) return;
        gsap.from(ic, {
            scale: 0, rotate: -25, duration: 0.8, ease: 'back.out(2.2)',
            scrollTrigger: { trigger: ic, start: 'top 88%' },
        });
    });

    // Estrellas una por una
    const stars = $('.rd-score .rd-stars');
    if (stars) {
        stars.innerHTML = stars.textContent.split('').map((s) => `<span style="display:inline-block">${s}</span>`).join('');
        gsap.from(stars.children, {
            scale: 0, y: 10, stagger: 0.1, duration: 0.5, ease: 'back.out(3)',
            scrollTrigger: { trigger: stars, start: 'top 85%' },
        });
    }

    // Títulos: las palabras suben
    $$('.rd-section .rd-h2, .rd-gallery .rd-h2').forEach((h) => {
        gsap.from(h, {
            y: 50, opacity: 0, duration: 1.1, ease: 'power3.out',
            scrollTrigger: { trigger: h, start: 'top 88%' },
        });
    });

    // Galería: desplazamiento horizontal fijado (solo en pantallas grandes)
    ScrollTrigger.matchMedia({
        '(min-width: 641px)': function () {
            const track = $('#rdTrack');
            const dist = () => Math.max(0, track.scrollWidth - window.innerWidth);
            gsap.to(track, {
                x: () => -dist(), ease: 'none',
                scrollTrigger: {
                    trigger: '#rdGalleryPin', start: 'top top', end: () => '+=' + dist(),
                    pin: true, scrub: 1, invalidateOnRefresh: true, anticipatePin: 1,
                },
            });
        },
    });

    window.addEventListener('load', () => ScrollTrigger.refresh());
})();
