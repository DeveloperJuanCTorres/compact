@php($slides = collect($banners)->values())
<section class="compact-hero" aria-label="Novedades COMPACT">
    <div id="compactHeroCarousel" class="carousel slide carousel-fade" data-interval="false" data-touch="true">
        <div class="carousel-inner">
            @forelse($slides as $index => $banner)
                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                    <div class="compact-hero-slide">
                        <div class="compact-hero-photo">
                            <img src="{{ asset('storage/'.$banner->image) }}" alt="" {{ $index === 0 ? 'fetchpriority=high' : 'loading=lazy' }}>
                        </div>
                        <div class="compact-hero-shell">
                            <div class="compact-hero-copy">
                                <span class="compact-hero-kicker"><i class="fas fa-shield-alt"></i> EQUIPAMIENTO INDUSTRIAL PROFESIONAL</span>
                                @if($index === 0)
                                    <h1>{{ $banner->title ?: 'Tu seguridad. Nuestra prioridad.' }}</h1>
                                @else
                                    <h2>{{ $banner->title ?: 'Soluciones para cada industria' }}</h2>
                                @endif
                                <p>{{ $banner->description ?: 'Equipos de protección personal, ferretería y herramientas para cada jornada de trabajo.' }}</p>
                                <div class="compact-hero-actions">
                                    <a class="compact-hero-primary" href="{{ url('/store') }}">Explorar productos <i class="fas fa-arrow-right"></i></a>
                                    <a class="compact-hero-secondary" href="{{ url('/contact') }}"><i class="fas fa-file-alt"></i> Solicitar cotización</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="carousel-item active"><div class="compact-hero-slide"><div class="compact-hero-shell"><div class="compact-hero-copy"><span class="compact-hero-kicker">COMPACT SEGURIDAD Y CONSTRUCCIÓN</span><h1>Tu seguridad. Nuestra prioridad.</h1><p>Encuentra equipos de protección personal, ferretería y herramientas.</p><div class="compact-hero-actions"><a class="compact-hero-primary" href="{{ url('/store') }}">Explorar productos <i class="fas fa-arrow-right"></i></a><a class="compact-hero-secondary" href="{{ url('/contact') }}">Solicitar cotización</a></div></div></div></div></div>
            @endforelse
        </div>
        @if($slides->count() > 1)
            <div class="compact-hero-controls">
                <button type="button" data-target="#compactHeroCarousel" data-slide="prev" aria-label="Banner anterior"><i class="fas fa-chevron-left"></i></button>
                <ol class="carousel-indicators">
                    @foreach($slides as $index => $banner)
                        <li data-target="#compactHeroCarousel" data-slide-to="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }}" role="button" tabindex="0" aria-label="Banner {{ $index + 1 }}"></li>
                    @endforeach
                </ol>
                <button type="button" data-target="#compactHeroCarousel" data-slide="next" aria-label="Banner siguiente"><i class="fas fa-chevron-right"></i></button>
                <button type="button" data-compact-pause aria-label="Pausar carrusel"><i class="fas fa-pause"></i></button>
            </div>
        @endif
    </div>
</section>
