{{-- Barra de anuncios: lo primero que ve el cliente --}}
<div class="bb-announce" id="bbAnnounce">
    <div class="bb-announce__track-wrap">
        <p class="bb-announce__track">
            <span>✦ PRIMERA CITA — 15% DE DESCUENTO AUTOMÁTICO AL RESERVAR EN LÍNEA</span>
            <span>✦ OFERTA SOLO PARA NUEVAS CLIENTAS</span>
            <span>✦ PRIMERA CITA — 15% DE DESCUENTO AUTOMÁTICO AL RESERVAR EN LÍNEA</span>
            <span>✦ OFERTA SOLO PARA NUEVAS CLIENTAS</span>
            <span>✦ PRIMERA CITA — 15% DE DESCUENTO AUTOMÁTICO AL RESERVAR EN LÍNEA</span>
            <span>✦ OFERTA SOLO PARA NUEVAS CLIENTAS</span>
        </p>
    </div>
    <a href="{{ route('agendarcita.create') }}" class="bb-announce__cta">Agendar ahora →</a>
    <button class="bb-announce__close" id="bbAnnounceClose" aria-label="Cerrar">×</button>
</div>

<style>
.bb-announce {
    background-color: #C8A64A;
    color: #0f172a;
    font-family: 'Inter', system-ui, sans-serif;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    position: relative;
    z-index: 1100;
    display: flex;
    align-items: center;
    padding: 9px 16px;
    gap: 12px;
    overflow: hidden;
}

.bb-announce.is-hidden { display: none; }

.bb-announce__track-wrap {
    flex: 1;
    overflow: hidden;
    min-width: 0;
}

.bb-announce__track {
    margin: 0;
    white-space: nowrap;
    display: inline-flex;
    gap: 48px;
    animation: bb-marquee 30s linear infinite;
}

.bb-announce__track span { flex-shrink: 0; }

@keyframes bb-marquee {
    0%   { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}

.bb-announce__cta {
    color: #0f172a;
    text-decoration: none;
    border: 1.5px solid #0f172a;
    padding: 3px 14px;
    border-radius: 999px;
    font-size: 0.68rem;
    letter-spacing: 0.15em;
    white-space: nowrap;
    flex-shrink: 0;
    transition: background 0.2s, color 0.2s;
}

.bb-announce__cta:hover {
    background: #0f172a;
    color: #C8A64A;
}

.bb-announce__close {
    background: none;
    border: none;
    color: #0f172a;
    font-size: 1.1rem;
    cursor: pointer;
    line-height: 1;
    flex-shrink: 0;
    padding: 0;
    opacity: 0.6;
    transition: opacity 0.2s;
}

.bb-announce__close:hover { opacity: 1; }

@media (max-width: 600px) {
    .bb-announce__cta { display: none; }
}
</style>

<script>
(function () {
    var btn = document.getElementById('bbAnnounceClose');
    var bar = document.getElementById('bbAnnounce');
    if (btn && bar) btn.addEventListener('click', function () { bar.classList.add('is-hidden'); acomodar(); });

    // El encabezado fijo baja lo que mide la barra mientras se ve, para no tapar el logo
    function acomodar() {
        var header = document.querySelector('.Normal-header');
        if (!header || !bar) return;
        var visible = bar.classList.contains('is-hidden') ? 0 : bar.offsetHeight;
        header.style.marginTop = Math.max(0, visible - window.scrollY) + 'px';
    }
    window.addEventListener('scroll', acomodar, { passive: true });
    window.addEventListener('resize', acomodar);
    document.addEventListener('DOMContentLoaded', acomodar);
    acomodar();
})();
</script>
