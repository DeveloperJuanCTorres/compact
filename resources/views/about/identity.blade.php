
<section class="cab-identity">

    <div class="cab-container">

        <header class="cab-section-header">

            <span class="cab-eyebrow">
                <i class="fas fa-shield-alt"></i>
                NUESTRA IDENTIDAD
            </span>

            <h2>
                Lo que nos <span>impulsa.</span>
            </h2>

            <p>
                Nuestro propósito, nuestra visión y los principios
                que orientan nuestro trabajo.
            </p>

        </header>

        <div class="cab-identity-grid">

            {{-- Misión --}}
            <article class="cab-identity-card">

                <span class="cab-card-number">01</span>

                <div class="cab-card-icon">
                    <i class="fas fa-bullseye"></i>
                </div>

                <span class="cab-card-label">
                    NUESTRO PROPÓSITO
                </span>

                <h3>Misión</h3>

                <div class="cab-card-line"></div>

                <div class="cab-card-description">
                    {!! Str::markdown($nosotros->mision ?? '', [
                        'html_input' => 'strip',
                        'allow_unsafe_links' => false
                    ]) !!}
                </div>

            </article>

            {{-- Visión --}}
            <article class="cab-identity-card">

                <span class="cab-card-number">02</span>

                <div class="cab-card-icon">
                    <i class="fas fa-eye"></i>
                </div>

                <span class="cab-card-label">
                    HACIA DÓNDE VAMOS
                </span>

                <h3>Visión</h3>

                <div class="cab-card-line"></div>

                <div class="cab-card-description">
                    {!! Str::markdown($nosotros->vision ?? '', [
                        'html_input' => 'strip',
                        'allow_unsafe_links' => false
                    ]) !!}
                </div>

            </article>

            {{-- Valores --}}
            <article class="cab-identity-card">

                <span class="cab-card-number">03</span>

                <div class="cab-card-icon">
                    <i class="fas fa-handshake"></i>
                </div>

                <span class="cab-card-label">
                    NUESTRA ESENCIA
                </span>

                <h3>Valores</h3>

                <div class="cab-card-line"></div>

                <div class="cab-card-description">
                    {!! Str::markdown($nosotros->valores ?? '', [
                        'html_input' => 'strip',
                        'allow_unsafe_links' => false
                    ]) !!}
                </div>

            </article>

        </div>

    </div>

</section>
