{{-- resources/views/home.blade.php --}}
@extends('layouts.website')

@section('title', 'Beauty Bonita | Salón de belleza en Aguascalientes')
@section('meta_description', 'Salón de belleza en Aguascalientes: uñas acrílicas y gelish, extensiones de pestañas, diseño de cejas, faciales, peinados y maquillaje profesional. Agenda tu cita en línea en Beauty Bonita.')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/beauty/people.css') }}">
  <link rel="stylesheet" href="{{ asset('css/beauty/homehero.css') }}">
  <link rel="stylesheet" href="{{ asset('css/beauty/imagenes.css') }}">
  <link rel="stylesheet" href="{{ asset('css/beauty/resenas.css') }}">
  <link rel="stylesheet" href="https://unpkg.com/lenis@1.1.18/dist/lenis.css">
@endpush

@section('content')
  @include('beauty.partials.whatsapp-icon')

  {{-- 1. BARRA DE ANUNCIOS: lo primero que ve el cliente --}}
  @include('beauty.partials.announcement-bar')

  {{-- 2. HEADER / LOGO --}}
  @include('beauty.partials.header')

  {{-- 3. HERO: foto principal + CTA inmediato --}}
  @include('beauty.home.homehero')

  {{-- 4. RESEÑAS TEMPRANAS: reducir fricción cuanto antes --}}
  @include('beauty.home.resenas')

  {{-- 5. EMOJI BENEFITS: por qué elegirnos (rápido y visual) --}}
  @include('beauty.home.beneficios')

  {{-- 6. OFERTA CON URGENCIA: primera cita 15% + timer --}}
  @include('beauty.home.primera-cita')

  {{-- 7. SERVICIOS: qué ofrecemos --}}
  @include('beauty.home.servicioshome')

  {{-- 8. FAQ: romper objeciones antes de que se vayan --}}
  @include('beauty.home.faq')

  {{-- 9. NOSOTROS: descripción + navegación (punto de dolor) --}}
  @include('beauty.home.people')

  {{-- 10. MÉTRICAS: social proof numérico --}}
  @include('beauty.home.app-metrics')

  {{-- 11. DÓNDE ENCONTRARNOS --}}
  @include('beauty.home.donde-encontrarnos')

  @include('beauty.partials.footer')

  {{-- BOTÓN STICKY: siempre visible para que no tengan que scrollear --}}
  <div class="bb-sticky-cta" id="bbStickyCta">
    <a href="{{ route('agendarcita.create') }}" class="bb-sticky-cta__btn">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
        <line x1="16" y1="2" x2="16" y2="6"/>
        <line x1="8" y1="2" x2="8" y2="6"/>
        <line x1="3" y1="10" x2="21" y2="10"/>
      </svg>
      AGENDAR CITA
    </a>
  </div>
@endsection

@push('scripts')
  {{-- Lenis (smooth scroll) --}}
  <script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js"></script>

  {{-- GSAP + plugins --}}
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>

  {{-- 1. Inicializa Lenis + anima todas las secciones del home --}}
  <script src="{{ asset('js/home-animations.js') }}"></script>

  {{-- 2. Hero pin/zoom --}}
  <script src="{{ asset('js/beauty/homehero.js') }}"></script>

  {{-- 3. People section reveals --}}
  <script src="{{ asset('js/beauty/people.js') }}"></script>

  {{-- 4. Gallery carousel dots (mobile) --}}
  <script src="{{ asset('js/beauty/imagenes.js') }}"></script>

  <script>
  // Botón fijo: aparece después de pasar la portada
  (function () {
    var sticky = document.getElementById('bbStickyCta');
    if (!sticky) return;
    var hero = document.getElementById('homehero');

    function update() {
      if (!hero) { sticky.classList.add('is-visible'); return; }
      var bottom = hero.getBoundingClientRect().bottom;
      if (bottom < 0) {
        sticky.classList.add('is-visible');
      } else {
        sticky.classList.remove('is-visible');
      }
    }

    window.addEventListener('scroll', update, { passive: true });
    update();
  })();
  </script>
@endpush

<style>
/* Botón Sticky */
.bb-sticky-cta {
  position: fixed;
  bottom: 24px;
  right: 24px;
  z-index: 900;
  opacity: 0;
  transform: translateY(20px);
  pointer-events: none;
  transition: opacity 0.4s ease, transform 0.4s ease;
}

.bb-sticky-cta.is-visible {
  opacity: 1;
  transform: translateY(0);
  pointer-events: auto;
}

.bb-sticky-cta__btn {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 14px 28px;
  background-color: #C8A64A;
  color: #0f172a;
  text-decoration: none;
  border-radius: 999px;
  font-family: 'Inter', system-ui, sans-serif;
  font-size: 0.72rem;
  font-weight: 800;
  letter-spacing: 0.18em;
  text-transform: uppercase;
  box-shadow: 0 8px 28px rgba(200, 166, 74, 0.35);
  transition: background 0.3s, transform 0.2s;
}

.bb-sticky-cta__btn:hover {
  background-color: #b8942e;
  transform: scale(1.04);
}

.bb-sticky-cta__btn svg {
  width: 18px;
  height: 18px;
  flex-shrink: 0;
}

/* WhatsApp arriba del botón fijo para que no se encimen */
.bb-wa-float { bottom: 96px !important; }
@media (max-width: 560px) {
  .bb-wa-float { right: 16px !important; bottom: 84px !important; }
  .bb-wa-float__label { display: none !important; }
  .bb-sticky-cta {
    bottom: 16px;
    right: 16px;
    left: 16px;
  }
  .bb-sticky-cta__btn {
    width: 100%;
    justify-content: center;
  }
}
</style>
