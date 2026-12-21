{{-- resources/views/layouts/website.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    {{-- ==========================================
         SEO: cada página puede definir title, meta_description, og_image y robots
       ========================================== --}}
    @php
        $seoTitulo = trim($__env->yieldContent('title', 'Beauty Bonita | Salón de belleza en Aguascalientes'));
        $seoDescripcion = trim($__env->yieldContent('meta_description', 'Salón de belleza en Aguascalientes: uñas acrílicas y gelish, extensiones de pestañas, diseño de cejas, faciales, peinados y maquillaje profesional. Agenda tu cita en línea en Beauty Bonita.'));
        $seoImagen = trim($__env->yieldContent('og_image', asset('images/vista-previa-social.jpg')));
        $seoRobots = trim($__env->yieldContent('robots', 'index, follow, max-image-preview:large'));
        $seoCanonica = url()->current();
    @endphp
    <title>{{ $seoTitulo }}</title>
    <meta name="description" content="{{ $seoDescripcion }}">
    <meta name="robots" content="{{ $seoRobots }}">
    <link rel="canonical" href="{{ $seoCanonica }}">
    <meta name="theme-color" content="#eee7df">
    @if (config('services.google.site_verification'))
        <meta name="google-site-verification" content="{{ config('services.google.site_verification') }}">
    @endif

    {{-- Open Graph / WhatsApp / Facebook --}}
    <meta property="og:locale" content="es_MX">
    <meta property="og:site_name" content="Beauty Bonita">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $seoTitulo }}">
    <meta property="og:description" content="{{ $seoDescripcion }}">
    <meta property="og:url" content="{{ $seoCanonica }}">
    <meta property="og:image" content="{{ $seoImagen }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitulo }}">
    <meta name="twitter:description" content="{{ $seoDescripcion }}">
    <meta name="twitter:image" content="{{ $seoImagen }}">

    {{-- Ficha del negocio para Google (datos estructurados schema.org) --}}
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BeautySalon',
        '@id' => url('/') . '#negocio',
        'name' => 'Beauty Bonita',
        'url' => url('/'),
        'logo' => asset('images/logo-email.png'),
        'image' => [asset('images/vista-previa-social.jpg'), asset('images/sucursal/c8.webp')],
        'description' => 'Salón de belleza en Aguascalientes: uñas, pestañas, cejas, faciales, peinados y maquillaje.',
        'telephone' => '+52 449 404 9194',
        'priceRange' => '$$',
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => 'Aguascalientes',
            'addressRegion' => 'Ags.',
            'addressCountry' => 'MX',
        ],
        'geo' => ['@type' => 'GeoCoordinates', 'latitude' => 21.928188, 'longitude' => -102.301033],
        'hasMap' => 'https://maps.app.goo.gl/7eWofigTwTfLXbxX6',
        'sameAs' => array_values(array_filter(array_merge(
            array_values(\Illuminate\Support\Arr::except(config('services.redes', []), ['whatsapp'])),
            ['https://maps.app.goo.gl/7eWofigTwTfLXbxX6']
        ))),
        'areaServed' => 'Aguascalientes',
        'openingHoursSpecification' => [[
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
            'opens' => '09:00',
            'closes' => '19:00',
        ]],
        'potentialAction' => [
            '@type' => 'ReserveAction',
            'target' => url('/agendar-cita'),
            'name' => 'Agendar cita',
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
    @stack('seo')

    {{-- ==========================================
         Archivos CSS, Favicon y Fuentes
       ========================================== --}}
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v=2">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    
    {{-- Tipografía centralizada --}}
    <link rel="stylesheet" href="{{ asset('css/typography.css') }}">

    {{-- Las animaciones que entran de lado no deben ensanchar la página en celular --}}
    <style>html, body { overflow-x: clip; max-width: 100%; }</style>

    {{-- Aquí se cargarán los estilos de los módulos --}}
    @stack('styles')
</head>
<body class="font-sans bg-[#eee7df]">
    
    {{-- Contenido principal --}}
    @yield('content')
    
    {{-- Aquí se cargarán los scripts de los módulos --}}
    @stack('scripts')
    
</body>
</html>