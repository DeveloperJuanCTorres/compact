<section class="cc-channels">

    <div class="cc-container">

        <div class="cc-channels-grid">

            {{-- Teléfono --}}
            <a href="tel:{{ $business->phone }}"
               class="cc-channel-card">

                <div class="cc-channel-icon">
                    <i class="fas fa-phone-alt"></i>
                </div>

                <div class="cc-channel-info">
                    <small>Atención comercial</small>
                    <h3>Llámanos</h3>
                    <p>{{ $business->phone }}</p>
                </div>

                <i class="fas fa-arrow-right cc-channel-arrow"></i>

            </a>

            {{-- Correo --}}
            <a href="mailto:{{ $business->email }}"
               class="cc-channel-card">

                <div class="cc-channel-icon">
                    <i class="far fa-envelope"></i>
                </div>

                <div class="cc-channel-info">
                    <small>Consultas y cotizaciones</small>
                    <h3>Escríbenos</h3>
                    <p>{{ $business->email }}</p>
                </div>

                <i class="fas fa-arrow-right cc-channel-arrow"></i>

            </a>

            {{-- Ubicación --}}
            <a href="#compact-location"
               class="cc-channel-card">

                <div class="cc-channel-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>

                <div class="cc-channel-info">
                    <small>Encuéntranos</small>
                    <h3>Visítanos</h3>
                    <p>{{ $business->address }}</p>
                </div>

                <i class="fas fa-arrow-right cc-channel-arrow"></i>

            </a>

        </div>

    </div>

</section>