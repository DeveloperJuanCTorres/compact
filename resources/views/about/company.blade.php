
<section class="cab-company" id="compact-company">

    <div class="cab-container cab-company-grid">

        {{-- Imagen corporativa --}}
        <div class="cab-company-visual">

            <div class="cab-company-image">

                <img
                    src="{{ $nosotros->image
                        ? asset('storage/'.$nosotros->image)
                        : asset('img/defectocompact.jpg') }}"
                    alt="Compact Seguridad y Construcción"
                    loading="lazy"
                    decoding="async">

            </div>

            @if(!empty($nosotros->experiencia))

                <div class="cab-experience">

                    <div class="cab-experience-icon">
                        <i class="fas fa-award"></i>
                    </div>

                    <div>
                        <strong>{{ $nosotros->experiencia }}</strong>
                        <span>Años de experiencia</span>
                    </div>

                </div>

            @endif

        </div>

        {{-- Información de la empresa --}}
        <div class="cab-company-content">

            <span class="cab-eyebrow">
                <i class="fas fa-building"></i>
                {{ $nosotros->subtitulo ?: 'Quiénes somos' }}
            </span>

            <h2>{{ $nosotros->titulo }}</h2>

            <div class="cab-description">
                {!! Str::markdown($nosotros->description ?? '', [
                    'html_input' => 'strip',
                    'allow_unsafe_links' => false
                ]) !!}
            </div>

            <div class="cab-company-contact">

                <div class="cab-phone-icon">
                    <i class="fas fa-headset"></i>
                </div>

                <div class="cab-phone-info">
                    <span>Estamos para ayudarte</span>

                    @if(!empty($nosotros->telefono))
                        <a href="tel:{{ $nosotros->telefono }}">
                            {{ $nosotros->telefono }}
                        </a>
                    @endif
                </div>

                <a href="{{ url('/contact') }}"
                   class="cab-contact-link">

                    Contactar
                    <i class="fas fa-arrow-right"></i>

                </a>

            </div>

        </div>

    </div>

</section>
