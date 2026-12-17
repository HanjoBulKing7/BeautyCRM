{{-- resources/views/home.blade.php --}}
@extends('layouts.website')

@section('title', 'Galería de trabajos: uñas, pestañas y peinados | Beauty Bonita')
@section('meta_description', 'Mira fotos reales de nuestros trabajos de uñas, pestañas, cejas, peinados y maquillaje en Beauty Bonita, salón de belleza en Aguascalientes.')
@push('styles')
  <link rel="stylesheet" href="{{ asset('css/galeria-pages.css') }}">
  <link rel="stylesheet" href="{{ asset('css/beauty/homehero.css') }}">
@endpush

@section('content')
    @include('beauty.partials.whatsapp-icon')
    @include('beauty.partials.header')
    @include('beauty.home.homehero')
    @include('beauty.galeria.scrollHorizontal-module')
    @include('beauty.galeria.Galeria')
    @include('beauty.galeria.galeria-grid')

    @include('beauty.partials.footer')
    

@endsection
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

  <script src="{{ asset('js/beauty/homehero.js') }}"></script>
  <script src="{{ asset('js/galeria-pages.js') }}" defer></script>
@endpush
