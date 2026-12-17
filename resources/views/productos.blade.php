@extends('layouts.website')

@section('title', 'Productos de belleza y cuidado personal | Beauty Bonita Aguascalientes')
@section('meta_description', 'Productos profesionales para el cuidado de uñas, cabello, pestañas y piel, disponibles en Beauty Bonita, tu salón de belleza en Aguascalientes.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/beauty/productos-page.css') }}">
    <link rel="stylesheet" href="{{ asset('css/beauty/productos.css') }}">
    <link rel="stylesheet" href="{{ asset('css/beauty/menu-productos.css') }}">
@endpush

@section('content')
    @include('beauty.partials.whatsapp-icon')
    @include('beauty.partials.header')
    @include('beauty.scrollGaleriaHero-module')

    @include('beauty.productos.menu-productos')
    @include('beauty.productos.categorias')

    @include('beauty.partials.footer')
@endsection
