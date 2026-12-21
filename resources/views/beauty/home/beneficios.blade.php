{{-- Sección: Emoji Benefits — por qué elegirnos --}}
<section class="bb-benefits" id="beneficios">
    <div class="bb-benefits__container">

        <div class="gallery__most-requested">
            <span class="gallery__kicker">¿POR QUÉ BEAUTY BONITA?</span>
            <h2 class="gallery__big-title">Tu mejor versión,<br>en buenas manos</h2>
        </div>

        <div class="bb-benefits__grid">

            <div class="bb-benefits__item">
                <span class="bb-benefits__icon">✨</span>
                <h3 class="bb-benefits__name">Profesionales con experiencia</h3>
                <p class="bb-benefits__desc">Un equipo que se actualiza constantemente en las técnicas que están en tendencia.</p>
            </div>

            <div class="bb-benefits__item">
                <span class="bb-benefits__icon">💅</span>
                <h3 class="bb-benefits__name">Últimas tendencias</h3>
                <p class="bb-benefits__desc">Siempre actualizadas en cabello, uñas, cejas y faciales con las corrientes globales.</p>
            </div>

            <div class="bb-benefits__item">
                <span class="bb-benefits__icon">⏱</span>
                <h3 class="bb-benefits__name">Sin tiempos de espera</h3>
                <p class="bb-benefits__desc">Agenda en línea en segundos con tu horario apartado. Tu tiempo vale.</p>
            </div>

            <div class="bb-benefits__item">
                <span class="bb-benefits__icon">🛡️</span>
                <h3 class="bb-benefits__name">Atención personalizada</h3>
                <p class="bb-benefits__desc">Te escuchamos y cuidamos cada detalle para que salgas encantada.</p>
            </div>

            <div class="bb-benefits__item">
                <span class="bb-benefits__icon">🌿</span>
                <h3 class="bb-benefits__name">Productos de alta gama</h3>
                <p class="bb-benefits__desc">Marcas premium que cuidan tu cabello y piel desde adentro hacia afuera.</p>
            </div>

            <div class="bb-benefits__item">
                <span class="bb-benefits__icon">🎁</span>
                <h3 class="bb-benefits__name">15% en primera cita</h3>
                <p class="bb-benefits__desc">Tu primera experiencia incluye un descuento exclusivo aplicado automáticamente al reservar.</p>
            </div>

        </div>

        <div class="bb-benefits__cta-wrap">
            <a href="{{ route('agendarcita.create') }}" class="bb-benefits__cta">
                QUIERO MI CITA AHORA
            </a>
        </div>

    </div>
</section>

<style>
.bb-benefits {
    background-color: #ffffff;
    padding: 90px 20px;
    font-family: 'Inter', system-ui, sans-serif;
}

.bb-benefits__container {
    max-width: 1100px;
    margin: 0 auto;
}

.bb-benefits__grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 32px 40px;
    margin-top: 60px;
}

.bb-benefits__item {
    text-align: center;
    padding: 36px 24px;
    background: #fafafa;
    border-radius: 20px;
    border: 1px solid #f0ede8;
    transition: box-shadow 0.3s ease, transform 0.3s ease;
}

.bb-benefits__item:hover {
    box-shadow: 0 12px 40px rgba(200, 166, 74, 0.12);
    transform: translateY(-4px);
}

.bb-benefits__icon {
    display: block;
    font-size: 2.6rem;
    margin-bottom: 18px;
    line-height: 1;
}

.bb-benefits__name {
    font-family: 'Inter', system-ui, sans-serif;
    font-size: 0.78rem;
    font-weight: 700;
    color: #0f172a;
    text-transform: uppercase;
    letter-spacing: 0.18em;
    margin: 0 0 12px;
}

.bb-benefits__desc {
    font-size: 0.88rem;
    color: #64748b;
    line-height: 1.7;
    margin: 0;
}

.bb-benefits__cta-wrap {
    text-align: center;
    margin-top: 60px;
}

.bb-benefits__cta {
    display: inline-block;
    padding: 16px 44px;
    background-color: #C8A64A;
    color: #0f172a;
    text-transform: uppercase;
    letter-spacing: 0.2em;
    font-size: 0.78rem;
    font-weight: 700;
    text-decoration: none;
    border-radius: 999px;
    border: 2px solid #C8A64A;
    transition: all 0.3s ease;
    font-family: 'Inter', system-ui, sans-serif;
}

.bb-benefits__cta:hover {
    background-color: transparent;
    color: #C8A64A;
}

@media (max-width: 900px) {
    .bb-benefits__grid { grid-template-columns: repeat(2, 1fr); gap: 24px; }
}

@media (max-width: 560px) {
    .bb-benefits { padding: 60px 16px; }
    .bb-benefits__grid { grid-template-columns: 1fr; gap: 16px; }
    .bb-benefits__item { padding: 28px 20px; }
}
</style>
