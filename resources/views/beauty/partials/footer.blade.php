@push('styles')
        <link rel="stylesheet" href="{{ asset('css/footer.css') }}">

@endpush
    <section class="Normal-footer-section">
        <footer class="Normal-footer">
            <div class="container">
                <div class="Normal-footer-row">
                    <div class="Normal-footer-column Normal-footer-column-logo">
                        <div class="Normal-footer-logo">
                            <a href="{{ url('/') }}">
                            <img src="{{ asset('iconos/logo.png') }}" alt="Beauty Bonita Logo">
                            </a>
                        </div>
                        <div class="Normal-footer-copy">
                            Descubre tu belleza única & transforma <br>tu estilo con nuestros servicios profesionales!
                        </div>
                        @php
                            $redes = config('services.redes', []);
                            $iconosRedes = [
                                'instagram' => '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>',
                                'facebook'  => '<svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M14 8h3V4h-3c-2.8 0-4 1.7-4 4.3V10H7v4h3v8h4v-8h3l1-4h-4V8.5c0-.4.2-.5.5-.5z"/></svg>',
                                'tiktok'    => '<svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M16.5 3c.4 2.2 1.8 3.7 4 4v3.3c-1.5 0-2.9-.4-4-1.2V16a5.5 5.5 0 1 1-5.5-5.5c.3 0 .6 0 .9.1v3.4a2.2 2.2 0 1 0 1.3 2V3h3.3z"/></svg>',
                                'whatsapp'  => '<svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.3 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.3-.7-2.8-1.1-4.5-3.9-4.7-4.1-.1-.2-1.1-1.5-1.1-2.9s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.4 0 .5l-.3.5-.4.4c-.1.1-.3.3-.1.6.2.3.7 1.2 1.6 2 1.1 1 2 1.3 2.3 1.4.3.1.4.1.6-.1l.8-1c.2-.3.4-.2.6-.1l1.9.9c.3.1.5.2.5.3.1.1.1.6-.1 1.2z"/></svg>',
                            ];
                            $nombresRedes = ['instagram' => 'Instagram', 'facebook' => 'Facebook', 'tiktok' => 'TikTok', 'whatsapp' => 'WhatsApp'];
                        @endphp
                        @if ($redes)
                            <div class="bb-redes" style="display:flex;gap:12px;margin:14px 0 10px;">
                                @foreach ($redes as $red => $url)
                                    <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="Beauty Bonita en {{ $nombresRedes[$red] ?? $red }}"
                                       style="display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:50%;border:1px solid rgba(200,162,74,.5);color:#C8A24A;">
                                        {!! $iconosRedes[$red] ?? '' !!}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                        <div class="Normal-footer-copy-rights">© {{ date('Y') }} Beauty Bonita. Todos los derechos reservados.</div>
                    </div>
                    <div class="Normal-footer-column Normal-footer-column-link">
                        <h4 class="Normal-footer-heading">Nuestros Servicios</h4>
                        <ul class="Normal-footer-links-list">
                            <li class="Normal-footer-links-item">
                                <a href="{{ url('/servicio#servicios-categorias') }}">Maquillaje Profesional</a>
                            </li>
                            <li class="Normal-footer-links-item">
                                <a href="{{ url('/servicio#servicios-categorias') }}">Corte y Peinado</a>
                            </li>
                            <li class="Normal-footer-links-item">
                                <a href="{{ url('/servicio#servicios-categorias') }}">Coloración</a>
                            </li>
                            <li class="Normal-footer-links-item">
                                <a href="{{ url('/servicio#servicios-categorias') }}">Tratamientos Capilares</a>
                            </li>
                            <li class="Normal-footer-links-item">
                                <a href="{{ url('/servicio#servicios-categorias') }}">Manicure y Pedicure</a>
                            </li>
                        </ul>
                    </div>
                    <div class="Normal-footer-column Normal-footer-column-link">
                        <h4 class="Normal-footer-heading">Contacto</h4>
                        <ul class="Normal-footer-links-list">
                            <li class="Normal-footer-links-item">
                                <a href="{{ url('/agendar-cita') }}">Reservar Cita</a>
                            </li>
                            <li class="Normal-footer-links-item">
                                <a href="{{ url('/agendar-cita#bbCalendar') }}">Horarios</a>
                            </li>
                            <li class="Normal-footer-links-item">
                                <a href="{{ url('/#find-us') }}">Ubicación</a>
                            </li>
                            <li class="Normal-footer-links-item">
                                <a href="{{ url('/#servicios-home') }}">Promociones</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </footer>
    </section>