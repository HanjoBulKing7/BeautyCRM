{{-- Sección: FAQ / Preguntas Frecuentes --}}
<section class="bb-faq" id="faq">
    <div class="bb-faq__container">

        <div class="gallery__most-requested">
            <span class="gallery__kicker">RESOLVEMOS TUS DUDAS</span>
            <h2 class="gallery__big-title">Preguntas<br>frecuentes</h2>
        </div>

        <div class="bb-faq__list">

            <div class="bb-faq__item">
                <button class="bb-faq__q" aria-expanded="false">
                    ¿Cómo agendo mi cita?
                    <span class="bb-faq__icon" aria-hidden="true">+</span>
                </button>
                <div class="bb-faq__a">
                    <p>Es muy sencillo: toca "Agendar cita", elige tu servicio, la fecha y el horario disponible, y confirma con tu cuenta de Google. Te llega la confirmación por correo al instante.</p>
                </div>
            </div>

            <div class="bb-faq__item">
                <button class="bb-faq__q" aria-expanded="false">
                    ¿Cuánto tiempo tarda cada servicio?
                    <span class="bb-faq__icon" aria-hidden="true">+</span>
                </button>
                <div class="bb-faq__a">
                    <p>Depende del servicio. Al elegirlo en la página de citas verás la duración exacta y el precio antes de confirmar.</p>
                </div>
            </div>

            <div class="bb-faq__item">
                <button class="bb-faq__q" aria-expanded="false">
                    ¿Cómo funciona el 15% de descuento en primera cita?
                    <span class="bb-faq__icon" aria-hidden="true">+</span>
                </button>
                <div class="bb-faq__a">
                    <p>El descuento se aplica <strong>automáticamente</strong> al completar tu primera reserva en línea. No necesitas ningún código ni hacer nada especial. Solo aplica para nuevas clientas que reserven por primera vez a través de nuestra página web.</p>
                </div>
            </div>

            <div class="bb-faq__item">
                <button class="bb-faq__q" aria-expanded="false">
                    ¿Puedo cancelar o reagendar mi cita?
                    <span class="bb-faq__icon" aria-hidden="true">+</span>
                </button>
                <div class="bb-faq__a">
                    <p>Sí. Puedes cancelar desde <a href="{{ url('/mis-reservas') }}">Mis reservas</a> o escribirnos por WhatsApp al <a href="https://wa.me/524494049194">+52 449 404 9194</a> para cambiarla de día. Te agradecemos avisar con anticipación para liberar el horario.</p>
                </div>
            </div>

            <div class="bb-faq__item">
                <button class="bb-faq__q" aria-expanded="false">
                    ¿Tengo que pagar algo para reservar?
                    <span class="bb-faq__icon" aria-hidden="true">+</span>
                </button>
                <div class="bb-faq__a">
                    <p>No. Reservas gratis en línea con tu cuenta de Google y pagas en el salón el día de tu cita.</p>
                </div>
            </div>

            <div class="bb-faq__item">
                <button class="bb-faq__q" aria-expanded="false">
                    ¿En dónde están ubicadas?
                    <span class="bb-faq__icon" aria-hidden="true">+</span>
                </button>
                <div class="bb-faq__a">
                    <p>Estamos en <strong>Aguascalientes, Ags., México</strong>. Atendemos Lunes a Sábado de 9:00 a 19:00 hrs. Los domingos únicamente con cita previa. <a href="https://maps.app.goo.gl/7eWofigTwTfLXbxX6" target="_blank">Ver en Google Maps →</a></p>
                </div>
            </div>

        </div>

        <div class="bb-faq__footer">
            <p>¿Otra pregunta?</p>
            <a href="https://wa.me/524494049194" target="_blank" rel="noopener" class="bb-faq__wa-btn">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347zm-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884zm8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                Escríbenos por WhatsApp
            </a>
        </div>

    </div>
</section>

<style>
.bb-faq {
    padding: 90px 20px;
    background-color: #fafafa;
    font-family: 'Inter', system-ui, sans-serif;
}

.bb-faq__container {
    max-width: 760px;
    margin: 0 auto;
}

.bb-faq__list {
    border-top: 1px solid #e8e2d8;
    margin-top: 60px;
}

.bb-faq__item {
    border-bottom: 1px solid #e8e2d8;
}

.bb-faq__q {
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: none;
    border: none;
    padding: 22px 0;
    text-align: left;
    font-family: 'Inter', system-ui, sans-serif;
    font-size: 0.92rem;
    font-weight: 600;
    color: #0f172a;
    cursor: pointer;
    gap: 16px;
    transition: color 0.2s;
    letter-spacing: 0.01em;
}

.bb-faq__q:hover { color: #8e6708; }
.bb-faq__q[aria-expanded="true"] { color: #8e6708; }

.bb-faq__icon {
    font-size: 1.5rem;
    font-weight: 300;
    flex-shrink: 0;
    line-height: 1;
    transition: transform 0.3s ease;
    color: #C8A64A;
}

.bb-faq__q[aria-expanded="true"] .bb-faq__icon {
    transform: rotate(45deg);
}

.bb-faq__a {
    display: none;
    padding: 0 0 22px;
}

.bb-faq__a.is-open { display: block; }

.bb-faq__a p {
    font-size: 0.88rem;
    color: #64748b;
    line-height: 1.8;
    margin: 0;
}

.bb-faq__a strong { color: #0f172a; }

.bb-faq__a a {
    color: #8e6708;
    text-decoration: underline;
}

.bb-faq__footer {
    margin-top: 60px;
    text-align: center;
}

.bb-faq__footer p {
    font-size: 0.88rem;
    color: #64748b;
    margin: 0 0 16px;
    text-transform: uppercase;
    letter-spacing: 0.15em;
    font-weight: 600;
}

.bb-faq__wa-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 14px 32px;
    background-color: #25d366;
    color: #fff;
    text-decoration: none;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    transition: background 0.3s;
}

.bb-faq__wa-btn svg { width: 20px; height: 20px; flex-shrink: 0; }
.bb-faq__wa-btn:hover { background-color: #1ebe5d; }

@media (max-width: 560px) {
    .bb-faq { padding: 60px 16px; }
    .bb-faq__q { font-size: 0.85rem; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.bb-faq__q').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var answer = this.nextElementSibling;
            var isOpen = this.getAttribute('aria-expanded') === 'true';
            document.querySelectorAll('.bb-faq__q').forEach(function (b) {
                b.setAttribute('aria-expanded', 'false');
                b.nextElementSibling.classList.remove('is-open');
            });
            if (!isOpen) {
                this.setAttribute('aria-expanded', 'true');
                answer.classList.add('is-open');
            }
        });
    });
});
</script>
