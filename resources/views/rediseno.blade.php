{{-- Propuesta de rediseño de la portada (página aparte: /nuevo-inicio).
     Inspirada en el lenguaje visual de Tu Web Perfecta, con la paleta de Beauty Bonita.
     Usa los mismos servicios, reseñas y la misma reserva (/agendar-cita?servicio=ID). --}}
@php
    use Illuminate\Support\Str;

    $img = fn ($n) => asset('images/rediseno/' . $n . '.webp');

    // Foto e ícono para cada categoría, según su nombre
    $visual = function ($nombre) {
        $n = Str::lower(Str::ascii($nombre));
        return match (true) {
            str_contains($n, 'una')                                   => ['unas', '💅'],
            str_contains($n, 'ceja')                                  => ['cejas', '✨'],
            str_contains($n, 'pesta')                                 => ['pestanas', '👁️'],
            str_contains($n, 'maquill')                               => ['pestanas-luz', '💄'],
            str_contains($n, 'corporal') || str_contains($n, 'facial') => ['facial-aparato', '🌿'],
            str_contains($n, 'novia') || str_contains($n, 'xv')       => ['estilista', '👰'],
            str_contains($n, 'peinado')                               => ['peinado', '💫'],
            str_contains($n, 'color') || str_contains($n, 'decolor')  => ['peinado', '🎨'],
            str_contains($n, 'tratamiento')                           => ['lavado', '💧'],
            str_contains($n, 'extens')                                => ['peinado', '🪮'],
            default                                                   => ['estilista', '✂️'],
        };
    };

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
    <title>Beauty Bonita | Salón de belleza en Aguascalientes</title>
    <meta name="description" content="Uñas, pestañas, cejas, faciales, peinados y maquillaje en Aguascalientes. Agenda tu cita en línea en Beauty Bonita.">
    {{-- Es una propuesta: que Google no la indexe todavía --}}
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#0e0c0a">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Montserrat:wght@600;700;800&family=Playfair+Display:ital,wght@1,500;1,600&display=swap" rel="stylesheet">
    <link rel="preload" as="image" href="{{ $img('facial-vapor') }}">
    <link rel="stylesheet" href="{{ asset('css/rediseno.css') }}?v=1">
</head>
<body class="rd">

{{-- ===================== HEADER ===================== --}}
<header class="rd-header" id="rdHeader">
    <div class="rd-wrap rd-header__in">
        <a href="{{ route('rediseno') }}" class="rd-brand" aria-label="Beauty Bonita - Inicio">
            <img src="{{ asset('iconos/logo blanco.png') }}" alt="Beauty Bonita" width="132" height="44">
        </a>

        <nav class="rd-nav" id="rdNav" aria-label="Principal">
            <a href="#servicios" data-go>Servicios</a>
            <a href="#experiencia" data-go>Experiencia</a>
            <a href="#galeria" data-go>Galería</a>
            <a href="#resenas" data-go>Reseñas</a>
            <a href="#visitanos" data-go>Visítanos</a>
            @auth
                <a href="{{ url('/mis-reservas') }}">Mis citas</a>
            @else
                <a href="{{ route('login.form') }}">Iniciar sesión</a>
            @endauth
        </nav>

        <a href="#servicios" class="rd-btn rd-btn--gold rd-btn--sm rd-shine rd-header__cta" data-go>Agendar cita</a>

        <button class="rd-burger" id="rdBurger" aria-label="Abrir menú" aria-expanded="false" aria-controls="rdNav">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

<main class="rd-main">

{{-- ===================== HERO ===================== --}}
<section class="rd-hero" id="inicio">
    <div class="rd-glow rd-glow--gold"></div>
    <div class="rd-glow rd-glow--rose"></div>
    <div class="rd-glow rd-glow--white"></div>

    <div class="rd-wrap rd-hero__grid" id="rdHeroInner">
        <div class="rd-hero__copy">
            <span class="rd-pill rd-pill--dark"><i class="rd-dot"></i> Agenda abierta · Trojes de Oriente, Ags.</span>
            <h1 class="rd-hero__title">
                Tu belleza,<br>en manos de
                <span class="rd-grad rd-serif">verdaderas expertas</span>
            </h1>
            <p class="rd-hero__lead">
                Uñas, pestañas, cejas, faciales, color y peinados en un espacio pensado para ti.
                Elige tu servicio y reserva en minutos, <strong>sin pagar por adelantado</strong>.
            </p>
            <div class="rd-hero__ctas">
                <a href="#servicios" class="rd-btn rd-btn--gold rd-shine" data-go>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>
                    Agendar cita
                </a>
                <a href="#experiencia" class="rd-btn rd-btn--glass" data-go>Conocer el salón</a>
            </div>
            <ul class="rd-hero__trust">
                <li><b>{{ $calif }}</b><span>★ en Google</span></li>
                <li><b>{{ $totalServicios }}</b><span>servicios</span></li>
                <li><b>24/7</b><span>agenda en línea</span></li>
            </ul>
        </div>

        <div class="rd-hero__visual" id="rdTiltArea">
            <div class="rd-tilt" id="rdTilt">
                <figure class="rd-hero__photo">
                    <img src="{{ $img('facial-vapor') }}" alt="Facial con vapor en cabina de Beauty Bonita" width="1120" height="1400">
                </figure>

                {{-- Tarjeta de "reserva en vivo" (equivalente a la zona de construcción de TWP) --}}
                <div class="rd-booking">
                    <div class="rd-booking__top"><i></i><i></i><i></i><span>beautybonita.com.mx/agendar-cita</span></div>
                    <p class="rd-booking__label">Reservando</p>
                    <p class="rd-booking__service"><span class="rd-typing" id="rdTyping">Facial hidratante</span></p>
                    <div class="rd-booking__bar"><span></span></div>
                    <p class="rd-booking__ok">✓ Confirmación por correo</p>
                </div>

                <div class="rd-float rd-float--1"><span class="rd-float__ico">★</span><div><b>{{ $calif }} en Google</b><small>{{ $totalResenas }} reseñas reales</small></div></div>
                <div class="rd-float rd-float--2"><span class="rd-float__ico">💳</span><div><b>Sin anticipo</b><small>Pagas en el salón</small></div></div>
                <div class="rd-float rd-float--3"><span class="rd-float__ico">🎁</span><div><b>15% primera cita</b><small>Reservando en línea</small></div></div>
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
                    <span aria-hidden="true">{{ $ico }}</span> {{ $cat->nombre }}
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
                        <span class="rd-icon">{{ $ico }}</span>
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
<section class="rd-section rd-dark" id="experiencia">
    <div class="rd-glow rd-glow--gold rd-glow--sm"></div>
    <div class="rd-wrap rd-exp">
        <div class="rd-exp__copy">
            <span class="rd-pill rd-pill--dark"><i class="rd-dot"></i> Beauty Bonita Studio</span>
            <h2 class="rd-h2 rd-h2--light">Un espacio creado para <span class="rd-grad rd-serif">consentirte</span></h2>
            <p class="rd-fill" data-fill>
                Mármol, luz cálida y detalles dorados. Cada cabina está pensada para que te relajes mientras
                nuestras especialistas trabajan con productos profesionales y técnicas actuales.
                Aquí no eres un turno más: eres nuestra invitada.
            </p>
            <ul class="rd-rows">
                <li data-reveal><span class="rd-icon rd-icon--dark">🌿</span><div><b>Productos profesionales</b><small>Marcas de salón para cabello, uñas y piel</small></div></li>
                <li data-reveal><span class="rd-icon rd-icon--dark">👩‍🎨</span><div><b>Especialistas por servicio</b><small>Eliges con quién te atiendes al reservar</small></div></li>
                <li data-reveal><span class="rd-icon rd-icon--dark">🕯️</span><div><b>Cabinas privadas</b><small>Faciales y tratamientos con calma</small></div></li>
            </ul>
            <a href="#servicios" class="rd-btn rd-btn--gold rd-shine" data-go>Reservar mi lugar</a>
        </div>
        <div class="rd-exp__media">
            <figure class="rd-clip rd-exp__a"><img src="{{ $img('recepcion') }}" alt="Recepción de Beauty Bonita" loading="lazy" width="1800" height="1200"></figure>
            <figure class="rd-clip rd-exp__b"><img src="{{ $img('pestanas-luz') }}" alt="Aplicación de pestañas" loading="lazy" width="1400" height="1750"></figure>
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
                <span class="rd-icon">🗓️</span><h3>Agenda 24/7</h3>
                <p>Reserva a cualquier hora desde tu celular. Ves solo los horarios realmente disponibles.</p>
            </article>
            <article class="rd-adv__card" data-reveal>
                <span class="rd-icon">💳</span><h3>Sin pago por adelantado</h3>
                <p>Inicias sesión con Google, apartas tu cita y pagas en el salón.</p>
            </article>
            <article class="rd-adv__card" data-reveal>
                <span class="rd-icon">🎁</span><h3>15% en tu primera cita</h3>
                <p>Tu primera reserva en línea tiene descuento automático. Sin códigos.</p>
            </article>
            <article class="rd-adv__card" data-reveal>
                <span class="rd-icon">🎂</span><h3>Regalo de cumpleaños</h3>
                <p>Registra tu fecha y en tu mes te enviamos un cupón especial por correo.</p>
            </article>
        </div>
    </div>
</section>

{{-- ===================== GALERÍA horizontal ===================== --}}
<section class="rd-gallery rd-dark" id="galeria">
    <div class="rd-gallery__pin" id="rdGalleryPin">
        <div class="rd-wrap rd-gallery__head">
            <span class="rd-pill rd-pill--dark"><i class="rd-dot"></i> Galería</span>
            <h2 class="rd-h2 rd-h2--light">Conoce <span class="rd-grad rd-serif">el salón</span></h2>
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
<section class="rd-section rd-dark rd-cta" id="visitanos">
    <div class="rd-glow rd-glow--gold"></div>
    <div class="rd-glow rd-glow--rose"></div>
    <div class="rd-wrap rd-visit">
        <div class="rd-visit__copy">
            <span class="rd-pill rd-pill--dark"><i class="rd-dot"></i> Te esperamos</span>
            <h2 class="rd-h2 rd-h2--light">¿Lista para tu <span class="rd-grad rd-serif">próxima cita?</span></h2>
            <p class="rd-lead-light">Reserva en línea en menos de un minuto o escríbenos si tienes dudas.</p>
            <div class="rd-hero__ctas">
                <a href="#servicios" class="rd-btn rd-btn--gold rd-shine" data-go>Agendar cita</a>
                <a href="{{ $wa }}" target="_blank" rel="noopener" class="rd-btn rd-btn--glass">WhatsApp</a>
            </div>
            <ul class="rd-info">
                <li data-reveal><span class="rd-icon rd-icon--dark">📍</span><div><b>Av. Independencia 1928</b><small>Trojes de Oriente II, Aguascalientes</small></div></li>
                <li data-reveal><span class="rd-icon rd-icon--dark">🕘</span><div><b>Lun–Sáb 9:00 – 19:00</b><small>Domingo con cita previa</small></div></li>
                <li data-reveal><span class="rd-icon rd-icon--dark">📞</span><div><b><a href="{{ $wa }}" target="_blank" rel="noopener">+52 449 404 9194</a></b><small>Llamadas y WhatsApp</small></div></li>
            </ul>
        </div>
        <div class="rd-visit__media">
            <figure class="rd-clip"><img src="{{ $img('arcos') }}" alt="Interior de Beauty Bonita" loading="lazy"></figure>
            <a class="rd-btn rd-btn--glass rd-visit__map" href="https://maps.app.goo.gl/7eWofigTwTfLXbxX6" target="_blank" rel="noopener">Cómo llegar →</a>
        </div>
    </div>
</section>

</main>

{{-- ===================== FOOTER ===================== --}}
<footer class="rd-footer">
    <div class="rd-wrap rd-footer__grid">
        <div>
            <img src="{{ asset('iconos/logo blanco.png') }}" alt="Beauty Bonita" width="150" height="50" loading="lazy">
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

<script>
    window.RD_SERVICIOS = @json($categorias->flatMap(fn ($c) => $c->servicios->pluck('nombre_servicio'))->shuffle()->take(8)->values());
</script>
<script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js" defer></script>
<script src="{{ asset('js/rediseno.js') }}?v=1" defer></script>
</body>
</html>
