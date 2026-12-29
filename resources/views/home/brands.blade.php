@php
    $visibleBrands = collect($brands ?? [])
        ->filter(function ($brand) {
            return !empty($brand->image);
        });
@endphp

@if($visibleBrands->isNotEmpty())

<section class="compact-brands" aria-labelledby="compact-brands-title">

    <div class="compact-brands-container">

        {{-- Encabezado --}}
        <div class="compact-brands-header">

            <span class="compact-brands-eyebrow">
                <i class="fas fa-handshake"></i>
                Calidad que respalda tu trabajo
            </span>

            <h2 id="compact-brands-title">
                Trabajamos con marcas líderes
            </h2>

            <p>
                Marcas reconocidas que respaldan nuestro compromiso
                con la seguridad y la calidad.
            </p>

        </div>

        {{-- Carrusel de marcas --}}
        <div class="compact-brands-carousel owl-carousel">

            @foreach($visibleBrands as $brand)

                <div class="compact-brand-item">

                    <img
                        src="{{ asset('storage/' . $brand->image) }}"
                        alt="{{ $brand->name ?? 'Marca asociada' }}"
                        loading="lazy"
                        decoding="async"
                    >

                </div>

            @endforeach

        </div>

        {{-- Controles --}}
        <div class="compact-brands-controls">

            <button
                type="button"
                class="compact-brand-prev"
                aria-label="Marca anterior"
            >
                <i class="fas fa-chevron-left"></i>
            </button>

            <div class="compact-brands-dots"></div>

            <button
                type="button"
                class="compact-brand-next"
                aria-label="Marca siguiente"
            >
                <i class="fas fa-chevron-right"></i>
            </button>

            <button
                type="button"
                class="compact-brand-pause"
                aria-label="Pausar carrusel"
            >
                <i class="fas fa-pause"></i>
            </button>

        </div>

    </div>

</section>

@endif