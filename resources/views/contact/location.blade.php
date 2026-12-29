<aside class="cc-sidebar">

    {{-- Información comercial --}}
    <div class="cc-info-card">

        <span class="cc-eyebrow">
            <i class="fas fa-headset"></i>
            Atención personalizada
        </span>

        <h2>
            Estamos cerca <span>de ti.</span>
        </h2>

        <p>
            Encuentra el respaldo que necesitas para equipar
            tu empresa y proteger a tu equipo de trabajo.
        </p>

        <div class="cc-info-list">

            <div class="cc-info-item">

                <div class="cc-info-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>

                <div>
                    <small>Nuestra dirección</small>
                    <strong>{{ $business->address }}</strong>
                </div>

            </div>

            <a href="tel:{{ $business->phone }}"
               class="cc-info-item">

                <div class="cc-info-icon">
                    <i class="fas fa-phone-alt"></i>
                </div>

                <div>
                    <small>Teléfono comercial</small>
                    <strong>{{ $business->phone }}</strong>
                </div>

            </a>

            <a href="mailto:{{ $business->email }}"
               class="cc-info-item">

                <div class="cc-info-icon">
                    <i class="far fa-envelope"></i>
                </div>

                <div>
                    <small>Correo electrónico</small>
                    <strong>{{ $business->email }}</strong>
                </div>

            </a>

            <div class="cc-info-item">

                <div class="cc-info-icon">
                    <i class="fas fa-truck"></i>
                </div>

                <div>
                    <small>Cobertura comercial</small>
                    <strong>Envíos a todo el Perú</strong>
                </div>

            </div>

        </div>

    </div>

    {{-- Google Maps --}}
    <div class="cc-map-card" id="compact-location">

        <div class="cc-map-header">

            <div>
                <span class="cc-eyebrow">Encuéntranos</span>
                <h3>Nuestra ubicación</h3>
            </div>

            <div class="cc-map-icon">
                <i class="fas fa-map-marked-alt"></i>
            </div>

        </div>

        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d247.62973772995696!2d-79.84141211142473!3d-6.760611326662773!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x904cef9963844393%3A0xc89078e378873b22!2sCOMPACT%20SEGURIDAD%20Y%20CONSTRUCCI%C3%93N!5e0!3m2!1ses!2spe!4v1756663388479!5m2!1ses!2spe"
            title="Ubicación de Compact Seguridad"
            loading="lazy"
            allowfullscreen
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>

        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode('COMPACT SEGURIDAD Y CONSTRUCCIÓN Chiclayo Perú') }}"
           target="_blank"
           rel="noopener noreferrer"
           class="cc-map-link">

            <i class="fas fa-directions"></i>
            Cómo llegar

            <i class="fas fa-arrow-right"></i>

        </a>

    </div>

</aside>