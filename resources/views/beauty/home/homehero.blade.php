<section class="bb-homehero" id="homehero">
    <div class="bb-homehero__media">
        {{-- Usamos <img> para poder animar scale con GSAP --}}
        <img
            class="bb-homehero__bg"
            src="{{ asset('images/sucursal/16copia.webp') }}"
            alt="Beauty Bonita Hero"
            loading="eager"
        >
        <div class="bb-homehero__overlay"></div>
    </div>

    <div class="bb-homehero__content">
        <div class="bb-homehero__text">
            <div class="bb-homehero__kicker">SALÓN DE BELLEZA</div>
            <h1 class="bb-homehero__title">BEAUTY BONITA</h1>
            <div class="bb-homehero__sub">TU MEJOR VERSIÓN, HOY</div>
            <div class="bb-homehero__actions">
                <a href="{{ route('agendarcita.create') }}" class="bb-homehero__btn bb-homehero__btn--primary">
                    AGENDAR MI CITA
                </a>
                <a href="#servicios-home" class="bb-homehero__btn bb-homehero__btn--ghost">
                    VER SERVICIOS
                </a>
            </div>
            <p class="bb-homehero__badge">✨ 15% de descuento en tu primera cita</p>
        </div>
    </div>
</section>

<style>
.bb-homehero__actions {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
    justify-content: center;
    margin-top: 32px;
}

.bb-homehero__btn {
    display: inline-block;
    padding: 15px 38px;
    border-radius: 999px;
    font-family: 'Montserrat', 'Helvetica Neue', Arial, sans-serif;
    font-size: 0.82rem;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    text-decoration: none;
    transition: all 0.3s ease;
}

.bb-homehero__btn--primary {
    background-color: #C8A64A;
    color: #0f172a;
    border: 2px solid #C8A64A;
}

.bb-homehero__btn--primary:hover {
    background-color: #b8942e;
    border-color: #b8942e;
    color: #0f172a;
}

.bb-homehero__btn--ghost {
    background-color: transparent;
    color: #ffffff;
    border: 2px solid rgba(255,255,255,0.6);
}

.bb-homehero__btn--ghost:hover {
    background-color: rgba(255,255,255,0.15);
    border-color: #ffffff;
}

.bb-homehero__badge {
    display: inline-block;
    margin-top: 20px;
    padding: 8px 14px;
    border-radius: 999px;
    background: rgba(17, 20, 28, 0.55);
    backdrop-filter: blur(6px);
    font-family: 'Inter', system-ui, sans-serif;
    font-size: 0.72rem;
    color: #f1d58a;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    font-weight: 600;
}

@media (max-width: 480px) {
    .bb-homehero__actions {
        flex-direction: column;
        align-items: center;
        gap: 12px;
    }
    .bb-homehero__btn { width: 100%; max-width: 280px; text-align: center; }
}
</style>
