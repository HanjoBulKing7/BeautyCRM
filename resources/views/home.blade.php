{{-- resources/views/nosotros.blade.php --}}
@extends('layouts.website')

@section('title', 'Beauty Bonita | Salón de belleza en Aguascalientes')
@section('meta_description', 'Salón de belleza en Aguascalientes: uñas acrílicas y gelish, extensiones de pestañas, diseño de cejas, faciales, peinados y maquillaje profesional. Agenda tu cita en línea en Beauty Bonita.')

@push('styles')
<style>
  /* Efectos al hacer scroll (home-scroll-fx.js) */
  .bb-word { will-change: opacity, transform; }
  .bb-mark {
    background-image: linear-gradient(transparent 62%, rgba(200, 162, 74, .38) 62%);
    background-repeat: no-repeat;
    background-size: 0% 100%;
    transition: background-size 1.1s cubic-bezier(.65, 0, .35, 1);
    padding: 0 2px;
  }
  .bb-mark.is-on { background-size: 100% 100%; }
  .gallery-card img, .find-us__media img { will-change: clip-path, transform; }
  /* La tarjeta del mapa entra de lado: que no ensanche la página en celular */
  .find-us-section { overflow-x: clip; }
</style>
  <link rel="stylesheet" href="{{ asset('css/beauty/people.css') }}">
  <link rel="stylesheet" href="{{ asset('css/beauty/homehero.css') }}">
  <link rel="stylesheet" href="{{ asset('css/beauty/imagenes.css') }}">
  <link rel="stylesheet" href="{{ asset('css/beauty/resenas.css') }}">
  <link rel="stylesheet" href="https://unpkg.com/lenis@1.1.18/dist/lenis.css">
@endpush

@section('content')
  @include('beauty.partials.whatsapp-icon')
  @include('beauty.partials.header')

  @include('beauty.home.homehero')
  @include('beauty.home.people')
  @include('beauty.home.app-metrics')
  @include('beauty.home.primera-cita')
  @include('beauty.home.servicioshome')
  @include('beauty.home.resenas')
  @include('beauty.home.donde-encontrarnos')

  @include('beauty.partials.footer')
@endsection

@push('scripts')
  {{-- Lenis (smooth scroll) --}}
  <script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js"></script>

  {{-- GSAP + plugins --}}
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>

  {{-- 1. Inicializa Lenis + anima todas las secciones del home --}}
  <script src="{{ asset('js/home-animations.js') }}"></script>
  <script src="{{ asset('js/home-scroll-fx.js') }}?v=20261220f"></script>

  {{-- 2. Hero pin/zoom --}}
  <script src="{{ asset('js/beauty/homehero.js') }}"></script>

  {{-- 3. People section reveals --}}
  <script src="{{ asset('js/beauty/people.js') }}"></script>

  {{-- 4. Gallery carousel dots (mobile) --}}
  <script src="{{ asset('js/beauty/imagenes.js') }}"></script>
@endpush
