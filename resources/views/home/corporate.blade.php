@php
    $corporatePhone = preg_replace('/\D+/', '', $business->phone ?? '');

    if (strlen($corporatePhone) === 9) {
        $corporatePhone = '51' . $corporatePhone;
    }

    $corporateMessage = rawurlencode(
        'Hola COMPACT, estoy interesado en solicitar una cotización corporativa.'
    );

    $corporateWhatsapp = $corporatePhone
        ? 'https://wa.me/' . $corporatePhone . '?text=' . $corporateMessage
        : url('/contact');
@endphp

<section class="compact-home-corporate">
    <div class="chc-container">

        <div class="chc-panel">

            <div class="chc-content">

                <div class="chc-eyebrow">
                    <i class="fas fa-building"></i>
                    COMPACT SOLUCIONES EMPRESARIALES
                </div>

                <h2 class="chc-title">
                    Equipamos a quienes
                    <span>construyen el futuro.</span>
                </h2>

                <p class="chc-description">
                    Soluciones en seguridad industrial, equipos de
                    protección personal, ferretería y herramientas
                    para empresas y grandes proyectos.
                </p>

                <div class="chc-features">

                    <div class="chc-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Cotizaciones personalizadas</span>
                    </div>

                    <div class="chc-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Compras por volumen</span>
                    </div>

                    <div class="chc-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Asesoría especializada</span>
                    </div>

                    <div class="chc-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Distribución nacional</span>
                    </div>

                </div>

                <div class="chc-actions">

                    <a href="{{ $corporateWhatsapp }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="chc-btn chc-btn-primary">

                        <i class="fab fa-whatsapp"></i>
                        Solicitar cotización
                        <i class="fas fa-arrow-right"></i>

                    </a>

                    <a href="{{ url('/store') }}"
                       class="chc-btn chc-btn-outline">

                        Explorar catálogo

                    </a>

                </div>

                <div class="chc-contact-note">
                    <i class="fas fa-headset"></i>
                    Atención comercial personalizada
                </div>

            </div>

            <div class="chc-visual">

                <img
                    src="{{ asset('img/industrial-team.webp') }}"
                    alt="Equipamiento y seguridad industrial para empresas"
                    loading="lazy"
                    width="900"
                    height="700"
                >

                <div class="chc-image-overlay"></div>

                <div class="chc-visual-card">

                    <div class="chc-visual-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>

                    <div>
                        <strong>Tu aliado estratégico</strong>
                        <span>Seguridad y equipamiento industrial</span>
                    </div>

                </div>

                <div class="chc-visual-label">
                    SOLUCIONES B2B
                </div>

            </div>

        </div>

    </div>
</section>