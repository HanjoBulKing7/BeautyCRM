{{-- resources/views/nosotros.blade.php --}}
@extends('layouts.website')

@section('title', 'Nosotros | Beauty Bonita, salón de belleza en Aguascalientes')
@section('meta_description', 'Conoce Beauty Bonita: nuestro estudio, nuestra forma de trabajar y por qué somos el salón de belleza de confianza en Aguascalientes.')

@section('content')

    @include('beauty.partials.whatsapp-icon')
    @include('beauty.partials.header')
    @include('beauty.nosotros.scrollNormal-module')
    @include('beauty.nosotros.principal')
    @include('beauty.partials.footer')
    

@endsection