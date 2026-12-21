{{-- Botón flotante "Agendar cita": lleva directo a elegir servicio en la página de reservas --}}
<a href="{{ url('/agendar-cita') }}" class="bb-book-float" aria-label="Agendar cita en línea">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="3" y="4.5" width="18" height="16" rx="2.5"/>
        <path d="M16 2.5v4M8 2.5v4M3 10h18"/>
        <path d="M9.5 15l1.8 1.8L15 13"/>
    </svg>
    <span>Agendar cita</span>
</a>

<style>
.bb-book-float {
    position: fixed;
    right: 28px;
    bottom: 28px;
    z-index: 9999;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 15px 24px;
    border-radius: 999px;
    background: linear-gradient(135deg, #d8b45c 0%, #c8a24a 55%, #a9852f 100%);
    color: #fff;
    font-weight: 800;
    font-size: 13px;
    letter-spacing: .12em;
    text-transform: uppercase;
    text-decoration: none;
    box-shadow: 0 14px 30px rgba(169, 133, 47, .35);
    transition: transform .25s ease, box-shadow .25s ease;
    animation: bbBookIn .6s .8s both cubic-bezier(.2, .9, .3, 1.2);
}
.bb-book-float:hover { transform: translateY(-3px); box-shadow: 0 20px 40px rgba(169, 133, 47, .45); color: #fff; }
.bb-book-float::after {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: inherit;
    border: 2px solid #c8a24a;
    animation: bbBookPulse 2.6s 2s infinite;
    pointer-events: none;
}
@keyframes bbBookIn { from { opacity: 0; transform: translateY(24px) scale(.9); } to { opacity: 1; transform: none; } }
@keyframes bbBookPulse { 0% { opacity: .7; transform: scale(1); } 70%, 100% { opacity: 0; transform: scale(1.25, 1.5); } }
@media (max-width: 640px) {
    .bb-book-float { left: 16px; right: 16px; bottom: 14px; justify-content: center; padding: 16px; }
    footer { padding-bottom: 84px; }
}
@media (prefers-reduced-motion: reduce) {
    .bb-book-float, .bb-book-float::after { animation: none; }
}
</style>
