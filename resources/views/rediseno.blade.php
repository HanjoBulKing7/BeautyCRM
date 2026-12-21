{{-- Portada de Beauty Bonita (rediseño; la versión anterior sigue en home.blade.php).
     Inspirada en el lenguaje visual de Tu Web Perfecta, con la paleta de Beauty Bonita.
     Usa los mismos servicios, reseñas y la misma reserva (/agendar-cita?servicio=ID). --}}
@php
    use Illuminate\Support\Str;

    $img = fn ($n) => asset('images/rediseno/' . $n . '.webp');

    // Foto e ícono para cada categoría, según su nombre
    $visual = function ($nombre) {
        $n = Str::lower(Str::ascii($nombre));
        return match (true) {
            str_contains($n, 'una')                                   => ['unas', 'esmalte'],
            str_contains($n, 'ceja')                                  => ['cejas', 'destellos'],
            str_contains($n, 'pesta')                                 => ['pestanas', 'ojo'],
            str_contains($n, 'maquill')                               => ['pestanas-luz', 'brocha'],
            str_contains($n, 'corporal') || str_contains($n, 'facial') => ['facial-aparato', 'hoja'],
            str_contains($n, 'novia') || str_contains($n, 'xv')       => ['estilista', 'diamante'],
            str_contains($n, 'peinado')                               => ['peinado', 'peine'],
            str_contains($n, 'color') || str_contains($n, 'decolor')  => ['peinado', 'paleta'],
            str_contains($n, 'tratamiento')                           => ['lavado', 'gota'],
            str_contains($n, 'extens')                                => ['peinado', 'peine'],
            default                                                   => ['estilista', 'tijeras'],
        };
    };


    // Íconos de línea (trazo dorado) en lugar de emojis
    $paths = [
        'tijeras'   => '<circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M20 4 8.12 15.88M14.47 14.48 20 20M8.12 8.12 12 12"/>',
        'destellos' => '<path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z"/><path d="M19 3v4M17 5h4"/>',
        'ojo'       => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
        'brocha'    => '<path d="M9.06 11.9l8.07-8.06a2.85 2.85 0 1 1 4.03 4.03l-8.06 8.08"/><path d="M7.07 14.94c-1.66 0-3 1.35-3 3.02 0 1.33-2.5 1.52-2 2.02 1.08 1.1 2.49 2.02 4 2.02 2.2 0 4-1.8 4-4.04a3.01 3.01 0 0 0-3-3.02z"/>',
        'hoja'      => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>',
        'diamante'  => '<path d="M6 3h12l4 6-10 12L2 9z"/><path d="M2 9h20M12 21 8 9l4-6 4 6-4 12"/>',
        'peine'     => '<rect x="3" y="4" width="18" height="5" rx="1.5"/><path d="M5 9v10M8.5 9v8M12 9v10M15.5 9v8M19 9v10"/>',
        'paleta'    => '<circle cx="13.5" cy="6.5" r="1"/><circle cx="17.5" cy="10.5" r="1"/><circle cx="8.5" cy="7.5" r="1"/><circle cx="6.5" cy="12.5" r="1"/><path d="M12 2a10 10 0 0 0 0 20c.9 0 1.5-.7 1.5-1.5 0-.4-.2-.8-.4-1.1-.3-.3-.4-.6-.4-1 0-.8.7-1.5 1.5-1.5H16a6 6 0 0 0 6-6C22 6 17.5 2 12 2z"/>',
        'gota'      => '<path d="M12 22a7 7 0 0 0 7-7c0-2-1-3.9-3-5.5s-3.5-4-4-6.5c-.5 2.5-2 4.9-4 6.5S5 13 5 15a7 7 0 0 0 7 7z"/>',
        'esmalte'   => '<path d="M10 2h4v5h-4z"/><rect x="6" y="7" width="12" height="15" rx="2"/><path d="M6 13h12"/>',
        'persona'   => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
        'luna'      => '<path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9z"/>',
        'calendario'=> '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
        'tarjeta'   => '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/>',
        'regalo'    => '<rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/><path d="M7.5 8a2.5 2.5 0 0 1 0-5C11 3 12 8 12 8s1-5 4.5-5a2.5 2.5 0 0 1 0 5"/>',
        'pastel'    => '<path d="M20 21v-8a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8"/><path d="M4 16s.5-1 2-1 2.5 2 4 2 2.5-2 4-2 2.5 2 4 2 2-1 2-1"/><path d="M2 21h20M7 8v3M12 8v3M17 8v3"/>',
        'ubicacion' => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
        'reloj'     => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'telefono'  => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/>',
    ];
    $icon = fn ($n) => '<svg class="rd-svg" viewBox="0 0 24 24" aria-hidden="true">' . ($paths[$n] ?? $paths['destellos']) . '</svg>';

    $redes = config('services.redes', []);
    $wa = $redes['whatsapp'] ?? 'https://wa.me/524494049194';
    $totalServicios = $categorias->sum(fn ($c) => $c->servicios->count());
    $calif = number_format((float) ($reviews['average_rating'] ?? config('resenas.calificacion')), 1);
    $totalResenas = (int) ($reviews['total_ratings'] ?? config('resenas.total'));
    $urlResenas = $reviews['url'] ?? config('resenas.url');
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- ================= SEO ================= --}}
    @php
        $seoTitulo = 'Beauty Bonita | Salón de belleza en Aguascalientes';
        $seoDescripcion = 'Salón de belleza en Aguascalientes: uñas acrílicas y gelish, extensiones de pestañas, diseño de cejas, faciales, color, peinados y maquillaje. Agenda tu cita en línea en Beauty Bonita, sin pagar por adelantado.';
        $seoImagen = asset('images/vista-previa-social.jpg');
        $seoCanonica = url('/');
    @endphp
    <title>{{ $seoTitulo }}</title>
    <meta name="description" content="{{ $seoDescripcion }}">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <link rel="canonical" href="{{ $seoCanonica }}">
    <meta name="theme-color" content="#faf6ef">
    @if (config('services.google.site_verification'))
        <meta name="google-site-verification" content="{{ config('services.google.site_verification') }}">
    @endif

    {{-- Vista previa en WhatsApp / Facebook / X --}}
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

    {{-- Ficha del negocio para Google (schema.org), con el catálogo de servicios --}}
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BeautySalon',
        '@id' => url('/') . '#negocio',
        'name' => 'Beauty Bonita',
        'url' => url('/'),
        'logo' => asset('images/logo-email.png'),
        'image' => [asset('images/vista-previa-social.jpg'), asset('images/rediseno/hero-salon.webp'), asset('images/rediseno/recepcion.webp')],
        'description' => 'Salón de belleza en Aguascalientes: uñas, pestañas, cejas, faciales, color, peinados y maquillaje.',
        'telephone' => '+52 449 404 9194',
        'priceRange' => '$$',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Av. Independencia 1928, Trojes de Oriente II',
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
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => 'Servicios',
            'itemListElement' => $categorias->map(fn ($c) => [
                '@type' => 'OfferCatalog',
                'name' => $c->nombre,
                'itemListElement' => $c->servicios->map(fn ($s) => [
                    '@type' => 'Offer',
                    'price' => number_format((float) $s->precio, 2, '.', ''),
                    'priceCurrency' => 'MXN',
                    'url' => route('agendarcita.create', ['servicio' => $s->id_servicio]),
                    'itemOffered' => ['@type' => 'Service', 'name' => $s->nombre_servicio],
                ])->values()->all(),
            ])->values()->all(),
        ],
        'potentialAction' => [
            '@type' => 'ReserveAction',
            'target' => url('/agendar-cita'),
            'name' => 'Agendar cita',
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Montserrat:wght@600;700;800&family=Playfair+Display:ital,wght@1,500;1,600&display=swap" rel="stylesheet">
    <link rel="preload" as="image" href="{{ $img('hero-salon') }}" media="(min-width: 701px)">
    <link rel="preload" as="image" href="{{ $img('hero-salon-movil') }}" media="(max-width: 700px)">
    {{-- CSS del menú del sitio (el @push del parcial llega tarde en una vista sin layout) --}}
    <link rel="stylesheet" href="{{ asset('css/hero.css') }}">
    <link rel="stylesheet" href="{{ asset('css/rediseno.css') }}?v={{ filemtime(public_path('css/rediseno.css')) }}">
</head>
<body class="rd">

{{-- Menú: el mismo del sitio actual (lleva a las páginas que ya existen) --}}
@include('beauty.partials.header')

<main class="rd-main">

{{-- ===================== HERO (foto del salón, como la portada actual) ===================== --}}
<section class="rd-hero" id="inicio">
    <div class="rd-hero__media">
        <picture>
            <source media="(max-width: 700px)" srcset="{{ $img('hero-salon-movil') }}">
            <img class="rd-hero__bg" id="rdHeroBg" src="{{ $img('hero-salon') }}" alt="Tocador de mármol con letrero de neón en Beauty Bonita" width="2400" height="1350">
        </picture>
        <div class="rd-hero__shade"></div>
        <div class="rd-hero__veil" id="rdHeroVeil"></div>
    </div>

    <div class="rd-hero__content">
        <div class="rd-hero__text" id="rdHeroText">
            <span class="rd-hero__kicker">Salón</span>
            <h1 class="rd-hero__title">Beauty Bonita</h1>
            <span class="rd-hero__sub">de belleza</span>
            <div class="rd-hero__ctas">
                <a href="#servicios" class="rd-btn rd-btn--gold rd-shine" data-go>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>
                    Agendar cita
                </a>
            </div>
        </div>
    </div>

    <a href="#servicios" class="rd-scrollcue" data-go aria-label="Bajar a servicios"><span></span></a>
</section>

{{-- ===================== SERVICIOS (agenda directa) ===================== --}}
<section class="rd-section rd-light" id="servicios">
    <div class="rd-wrap">
        <div class="rd-head" data-reveal>
            <span class="rd-pill"><i class="rd-dot"></i> Nuestros servicios</span>
            <h2 class="rd-h2">Elige tu servicio y <span class="rd-grad rd-grad--light rd-serif">agenda al instante</span></h2>
            <p class="rd-sub">Toca una categoría, elige el servicio y te llevamos directo a escoger día, hora y especialista.</p>
        </div>

        <div class="rd-tabs" role="tablist" aria-label="Categorías de servicios" data-reveal>
            @foreach ($categorias as $i => $cat)
                @php [$foto, $ico] = $visual($cat->nombre); @endphp
                <button class="rd-tab {{ $i === 0 ? 'is-active' : '' }}" role="tab"
                        id="tab-{{ $cat->id_categoria }}" aria-controls="panel-{{ $cat->id_categoria }}"
                        aria-selected="{{ $i === 0 ? 'true' : 'false' }}" data-tab="{{ $cat->id_categoria }}">
                    {!! $icon($ico) !!} {{ $cat->nombre }}
                    <em>{{ $cat->servicios->count() }}</em>
                </button>
            @endforeach
        </div>

        @foreach ($categorias as $i => $cat)
            @php [$foto, $ico] = $visual($cat->nombre); @endphp
            <div class="rd-panel {{ $i === 0 ? 'is-active' : '' }}" role="tabpanel" id="panel-{{ $cat->id_categoria }}"
                 aria-labelledby="tab-{{ $cat->id_categoria }}" @if($i !== 0) hidden @endif>
                <aside class="rd-panel__media">
                    <img src="{{ $img($foto) }}" alt="{{ $cat->nombre }} en Beauty Bonita" loading="lazy" width="900" height="1200">
                    <div class="rd-panel__cap">
                        <span class="rd-icon">{!! $icon($ico) !!}</span>
                        <div><b>{{ $cat->nombre }}</b><small>{{ $cat->servicios->count() }} {{ Str::plural('servicio', $cat->servicios->count()) }}</small></div>
                    </div>
                </aside>
                <div class="rd-cards">
                    @foreach ($cat->servicios as $s)
                        <article class="rd-card">
                            <div class="rd-card__top">
                                <h3>{{ $s->nombre_servicio }}</h3>
                                <span class="rd-price">${{ number_format((float) $s->precio, 0) }}</span>
                            </div>
                            @if ($s->descripcion)
                                <p>{{ Str::limit(trim($s->descripcion), 120) }}</p>
                            @endif
                            <div class="rd-card__foot">
                                @if ($s->duracion_minutos)
                                    <span class="rd-time">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                        {{ $s->duracion_minutos >= 60 ? floor($s->duracion_minutos / 60) . ' h' . ($s->duracion_minutos % 60 ? ' ' . ($s->duracion_minutos % 60) . ' min' : '') : $s->duracion_minutos . ' min' }}
                                    </span>
                                @endif
                                <a class="rd-btn rd-btn--ink rd-btn--sm" href="{{ route('agendarcita.create', ['servicio' => $s->id_servicio]) }}">
                                    Agendar <span aria-hidden="true">→</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endforeach

        <p class="rd-note" data-reveal>¿No sabes qué elegir? <a href="{{ $wa }}" target="_blank" rel="noopener">Escríbenos por WhatsApp</a> y te recomendamos.</p>
    </div>
</section>

{{-- ===================== EXPERIENCIA (oscura) ===================== --}}
<section class="rd-section rd-blush" id="experiencia">
    <div class="rd-glow rd-glow--gold rd-glow--sm"></div>
    <div class="rd-wrap rd-exp">
        <div class="rd-exp__copy">
            <span class="rd-pill"><i class="rd-dot"></i> Beauty Bonita Studio</span>
            <h2 class="rd-h2">Un espacio creado para <span class="rd-grad rd-serif">consentirte</span></h2>
            <p class="rd-fill" data-fill>
                Mármol, luz cálida y detalles dorados. Cada cabina está pensada para que te relajes mientras
                nuestras especialistas trabajan con productos profesionales y técnicas actuales.
                Aquí no eres un turno más: eres nuestra invitada.
            </p>
            <ul class="rd-rows">
                <li data-reveal><span class="rd-icon">{!! $icon('hoja') !!}</span><div><b>Productos profesionales</b><small>Marcas de salón para cabello, uñas y piel</small></div></li>
                <li data-reveal><span class="rd-icon">{!! $icon('persona') !!}</span><div><b>Especialistas por servicio</b><small>Eliges con quién te atiendes al reservar</small></div></li>
                <li data-reveal><span class="rd-icon">{!! $icon('luna') !!}</span><div><b>Cabinas privadas</b><small>Faciales y tratamientos con calma</small></div></li>
            </ul>
            <a href="#servicios" class="rd-btn rd-btn--gold rd-shine" data-go>Reservar mi lugar</a>
        </div>
        <div class="rd-exp__media">
            <figure class="rd-clip rd-exp__a"><img src="{{ $img('recepcion') }}" alt="Recepción de Beauty Bonita" loading="lazy" width="1800" height="1200"></figure>
            <figure class="rd-clip rd-exp__b"><img src="{{ $img('unas') }}" alt="Manicura en tonos nude" loading="lazy" width="1200" height="1200"></figure>
            <div class="rd-badge-float">
                <span>★</span>
                <div><b>{{ $calif }} / 5</b><small>Calificación en Google</small></div>
            </div>
        </div>
    </div>
</section>

{{-- ===================== VENTAJAS (con guía que recorre las tarjetas) ===================== --}}
<section class="rd-section rd-light rd-light--alt" id="ventajas">
    <div class="rd-wrap">
        <div class="rd-head" data-reveal>
            <span class="rd-pill"><i class="rd-dot"></i> Por qué elegirnos</span>
            <h2 class="rd-h2">Reservar con nosotras <span class="rd-grad rd-grad--light rd-serif">es así de fácil</span></h2>
        </div>
        <div class="rd-adv" id="rdAdv">
            <div class="rd-roamer" id="rdRoamer" aria-hidden="true"><span>✦</span><i></i></div>
            <article class="rd-adv__card" data-reveal>
                <span class="rd-icon">{!! $icon('calendario') !!}</span><h3>Agenda 24/7</h3>
                <p>Reserva a cualquier hora desde tu celular. Ves solo los horarios realmente disponibles.</p>
            </article>
            <article class="rd-adv__card" data-reveal>
                <span class="rd-icon">{!! $icon('tarjeta') !!}</span><h3>Sin pago por adelantado</h3>
                <p>Inicias sesión con Google, apartas tu cita y pagas en el salón.</p>
            </article>
            <article class="rd-adv__card" data-reveal>
                <span class="rd-icon">{!! $icon('regalo') !!}</span><h3>15% en tu primera cita</h3>
                <p>Tu primera reserva en línea tiene descuento automático. Sin códigos.</p>
            </article>
            <article class="rd-adv__card" data-reveal>
                <span class="rd-icon">{!! $icon('pastel') !!}</span><h3>Regalo de cumpleaños</h3>
                <p>Registra tu fecha y en tu mes te enviamos un cupón especial por correo.</p>
            </article>
        </div>
    </div>
</section>

{{-- ===================== GALERÍA horizontal ===================== --}}
<section class="rd-gallery rd-white" id="galeria">
    <div class="rd-gallery__pin" id="rdGalleryPin">
        <div class="rd-wrap rd-gallery__head">
            <span class="rd-pill"><i class="rd-dot"></i> Galería</span>
            <h2 class="rd-h2">Conoce <span class="rd-grad rd-serif">el salón</span></h2>
        </div>
        <div class="rd-gallery__track" id="rdTrack">
            @foreach ([
                ['recepcion', 'Recepción'], ['peinado', 'Color y ondas'], ['cabina', 'Cabina facial'],
                ['unas', 'Uñas'], ['lavado', 'Área de lavado'], ['facial-aparato', 'Tratamientos'],
                ['estaciones', 'Estaciones'], ['equipo', 'Nuestro equipo'], ['sala', 'Sala de espera'], ['tocador', 'Tocador'],
            ] as [$f, $t])
                <figure class="rd-shot">
                    <img src="{{ $img($f) }}" alt="{{ $t }} — Beauty Bonita" loading="lazy">
                    <figcaption>{{ $t }}</figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>

{{-- ===================== RESEÑAS ===================== --}}
<section class="rd-section rd-light" id="resenas">
    <div class="rd-wrap">
        <div class="rd-head" data-reveal>
            <span class="rd-pill"><i class="rd-dot"></i> Reseñas de Google</span>
            <h2 class="rd-h2">Lo que dicen <span class="rd-grad rd-grad--light rd-serif">nuestras clientas</span></h2>
            <div class="rd-score">
                <b>{{ $calif }}</b>
                <span class="rd-stars" aria-label="{{ $calif }} de 5 estrellas">★★★★★</span>
                <small>{{ $totalResenas }} reseñas en Google</small>
            </div>
        </div>
        <div class="rd-reviews">
            @foreach (array_slice($reviews['reviews'] ?? [], 0, 4) as $r)
                <article class="rd-review" data-reveal>
                    <span class="rd-stars rd-stars--sm">{{ str_repeat('★', (int) ($r['rating'] ?? 5)) }}</span>
                    <p>“{{ $r['text'] }}”</p>
                    <footer>
                        <span class="rd-avatar">{{ Str::upper(Str::substr($r['author'], 0, 1)) }}</span>
                        <div><b>{{ $r['author'] }}</b><small>{{ $r['relativeTime'] }}</small></div>
                    </footer>
                </article>
            @endforeach
        </div>
        <div class="rd-center" data-reveal>
            <a href="{{ $urlResenas }}" target="_blank" rel="noopener" class="rd-btn rd-btn--outline">Ver todas en Google</a>
        </div>
    </div>
</section>

{{-- ===================== CTA + VISÍTANOS ===================== --}}
<section class="rd-section rd-sand rd-cta" id="visitanos">
    <div class="rd-glow rd-glow--gold"></div>
    <div class="rd-glow rd-glow--rose"></div>
    <div class="rd-wrap rd-visit">
        <div class="rd-visit__copy">
            <span class="rd-pill"><i class="rd-dot"></i> Te esperamos</span>
            <h2 class="rd-h2">¿Lista para tu <span class="rd-grad rd-serif">próxima cita?</span></h2>
            <p class="rd-sub rd-sub--left">Reserva en línea en menos de un minuto o escríbenos si tienes dudas.</p>
            <div class="rd-hero__ctas">
                <a href="#servicios" class="rd-btn rd-btn--gold rd-shine" data-go>Agendar cita</a>
                <a href="{{ $wa }}" target="_blank" rel="noopener" class="rd-btn rd-btn--outline">WhatsApp</a>
            </div>
            <ul class="rd-info">
                <li data-reveal><span class="rd-icon">{!! $icon('ubicacion') !!}</span><div><b>Av. Independencia 1928</b><small>Trojes de Oriente II, Aguascalientes</small></div></li>
                <li data-reveal><span class="rd-icon">{!! $icon('reloj') !!}</span><div><b>Lun–Sáb 9:00 – 19:00</b><small>Domingo con cita previa</small></div></li>
                <li data-reveal><span class="rd-icon">{!! $icon('telefono') !!}</span><div><b><a href="{{ $wa }}" target="_blank" rel="noopener">+52 449 404 9194</a></b><small>Llamadas y WhatsApp</small></div></li>
            </ul>
        </div>
        <div class="rd-visit__media">
            <figure class="rd-clip"><img src="{{ $img('arcos') }}" alt="Interior de Beauty Bonita" loading="lazy"></figure>
            <a class="rd-btn rd-btn--white rd-visit__map" href="https://maps.app.goo.gl/7eWofigTwTfLXbxX6" target="_blank" rel="noopener">Cómo llegar →</a>
        </div>
    </div>
</section>

</main>

{{-- ===================== FOOTER ===================== --}}
<footer class="rd-footer">
    <div class="rd-wrap rd-footer__grid">
        <div>
            <img src="{{ asset('iconos/logo negro.png') }}" alt="Beauty Bonita" width="150" height="50" loading="lazy">
            <p>Salón de belleza en Aguascalientes. Uñas, pestañas, cejas, faciales, color, peinados y maquillaje.</p>
        </div>
        <div>
            <h4>Explora</h4>
            <a href="{{ url('/servicio') }}">Servicios</a>
            <a href="{{ url('/productos') }}">Productos</a>
            <a href="{{ url('/galeria') }}">Galería</a>
            <a href="{{ url('/nosotros') }}">Nosotros</a>
        </div>
        <div>
            <h4>Tu cuenta</h4>
            <a href="{{ route('agendarcita.create') }}">Agendar cita</a>
            <a href="{{ url('/mis-reservas') }}">Mis citas</a>
        </div>
        <div>
            <h4>Síguenos</h4>
            @foreach (['instagram' => 'Instagram', 'facebook' => 'Facebook', 'tiktok' => 'TikTok', 'whatsapp' => 'WhatsApp'] as $k => $label)
                @if (!empty($redes[$k]))
                    <a href="{{ $redes[$k] }}" target="_blank" rel="noopener">{{ $label }}</a>
                @endif
            @endforeach
        </div>
    </div>
    <p class="rd-footer__copy">© {{ date('Y') }} Beauty Bonita · Diseño por Tu Web Perfecta</p>
</footer>

{{-- Barra fija en celular --}}
<a href="#servicios" class="rd-mobilebar rd-shine" id="rdMobileBar" data-go>
    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>
    Agendar cita
</a>

@stack('scripts')
<script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js" defer></script>
<script src="{{ asset('js/rediseno.js') }}?v={{ filemtime(public_path('js/rediseno.js')) }}" defer></script>
</body>
</html>
