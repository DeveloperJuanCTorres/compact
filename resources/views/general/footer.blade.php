@php
    $cfPhone = preg_replace('/\D+/', '', $business->phone ?? '');
    $cfWhatsapp = strlen($cfPhone) === 9 ? '51'.$cfPhone : $cfPhone;
@endphp
<footer class="cf-footer" aria-label="Pie de página">
    <div class="cf-cta">
        <div class="cf-wrap cf-cta-inner">
            <div class="cf-cta-copy"><span class="cf-cta-icon"><i class="fas fa-headset" aria-hidden="true"></i></span><div><span class="cf-kicker">ESTAMOS PARA AYUDARTE</span><h2>¿Necesitas equipar tu próximo proyecto?</h2><p>Recibe atención comercial y cotizaciones personalizadas.</p></div></div>
            <a class="cf-action" href="{{ $cfWhatsapp ? 'https://wa.me/'.$cfWhatsapp.'?text='.rawurlencode('Hola, quisiera solicitar una cotización.') : url('/contact') }}" @if($cfWhatsapp) target="_blank" rel="noopener noreferrer" @endif><i class="fab fa-whatsapp"></i> Solicitar cotización <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
    <div class="cf-wrap cf-main">
        <div class="cf-grid">
            <div class="cf-brand cf-reveal">
                <a href="{{ url('/') }}"><img class="cf-logo" src="{{ asset('storage/'.$business->image) }}" alt="Compact Seguridad"></a>
                <p>Soluciones en seguridad industrial, equipos de protección personal, ferretería y herramientas para profesionales y empresas.</p>
                <div class="cf-socials">
                    <a href="{{ $business->link_facebook }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="{{ $business->link_tiktok }}" target="_blank" rel="noopener noreferrer" aria-label="TikTok" title="TikTok"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.6 2c.4 2.5 1.8 4 4.4 4.2v3.1a8 8 0 0 1-4.4-1.4v7.5a6.5 6.5 0 1 1-6.5-6.5h1v3.3a3.2 3.2 0 1 0 2.2 3V2z"/></svg></a>
                    <a href="{{ $business->link_instagram }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="{{ $business->link_youtube }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube" title="YouTube"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="cf-reveal"><h3>Explora Compact</h3><nav class="cf-links" aria-label="Navegación del pie de página"><a href="{{ url('/') }}">Inicio</a><a href="{{ url('/store') }}">Tienda online</a><a href="{{ url('/about') }}">Nosotros</a><a href="{{ route('ofertas') }}">Ofertas</a><a href="{{ url('/contact') }}">Contáctanos</a></nav></div>
            <div class="cf-reveal"><h3>Soluciones</h3><nav class="cf-links" aria-label="Soluciones comerciales">@foreach(['EPP','Seguridad vial','Ferretería','Herramientas','Limpieza'] as $term)<a href="{{ url('/store').'?'.http_build_query(['search'=>$term]) }}">{{ $term }}</a>@endforeach</nav></div>
            <div class="cf-reveal"><h3>Hablemos</h3><div class="cf-contact"><a href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode($business->address) }}" target="_blank" rel="noopener noreferrer"><i class="fas fa-map-marker-alt"></i><span>{{ $business->address }}</span></a><a href="mailto:{{ $business->email }}"><i class="fas fa-envelope"></i><span>{{ $business->email }}</span></a><a href="tel:{{ $cfPhone }}"><i class="fas fa-phone-alt"></i><span>{{ $business->phone }}</span></a><span><i class="fas fa-truck"></i> Envíos a todo el Perú</span></div></div>
            <div class="cf-reveal"><h3>Compra con confianza</h3><a class="cf-claims" href="{{ url('/libro-reclamaciones') }}"><img src="{{ asset('img/libro.png') }}" alt=""><span>Libro de reclamaciones<small>Acceder al libro virtual</small></span><i class="fas fa-arrow-right"></i></a><div class="cf-links cf-legal"><a href="{{ route('terminos') }}">Términos y condiciones</a><a href="{{ route('politicas') }}">Políticas de privacidad</a></div><p class="cf-ruc">{{ $business->name }}<br>RUC: {{ $business->ruc }}</p></div>
        </div>
        <div class="cf-bottom"><div>© {{ date('Y') }} {{ $business->name }}. Todos los derechos reservados.<br><small>Desarrollado por <a href="https://grupotyg.pe" target="_blank" rel="noopener noreferrer">Grupo TyG Ingenieros</a></small></div><div class="cf-bottom-right"><img src="{{ asset('img/payments.png') }}" alt="Métodos de pago"><button type="button" class="cf-top" aria-label="Volver al inicio"><i class="fas fa-arrow-up"></i></button></div></div>
    </div>
</footer>

<div class="floating_btn">
    <a target="_blank" rel="noopener noreferrer" href="https://wa.me/{{ $cfWhatsapp }}" aria-label="WhatsApp">
        <div class="contact_icon"><i class="fab fa-whatsapp" style="font-size:40px;color:#fff" aria-hidden="true"></i></div>
    </a>
</div>
<div class="iconos-destock">
    <a href="{{ route('ofertas') }}" class="btn-float" title="Ver ofertas"><i class="fas fa-percent"></i></a>
</div>
