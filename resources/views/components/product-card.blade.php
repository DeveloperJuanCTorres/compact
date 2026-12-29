
@props(['product'])

@php
    $images = is_array($product->images)
        ? $product->images
        : json_decode($product->images ?? '[]', true);

    $image = $images[0] ?? null;

    $detail = route('product.detail', $product);
@endphp

<article class="chp-card">

    {{-- Imagen del producto --}}
    <div class="chp-media">

        <a href="{{ $detail }}" class="chp-image-link">

            <img
                loading="lazy"
                decoding="async"
                src="{{ $image
                    ? asset('storage/'.$image)
                    : asset('img/defectocompact.jpg') }}"
                alt="{{ $product->name }}"
                width="320"
                height="320">

        </a>

    </div>

    {{-- Información del producto --}}
    <div class="chp-body">

        <span class="chp-category">
            {{ optional($product->taxonomy)->name ?? 'Equipamiento' }}
        </span>

        <h3>
            <a href="{{ $detail }}"
               title="{{ $product->name }}">
                {{ $product->name }}
            </a>
        </h3>

        {{-- Precio --}}
        <div class="chp-price">

            <span>S/</span>

            {{ number_format((float) $product->price, 2, '.', ',') }}

        </div>

        {{-- Acciones --}}
        <div class="chp-actions">

            <button
                type="button"
                class="chp-buy addcart"
                data-id="{{ $product->id }}"
                aria-label="Agregar {{ $product->name }} al carrito">

                <i class="fas fa-shopping-cart"
                   aria-hidden="true"></i>

                Agregar al carrito

            </button>

            <a class="chp-detail"
               href="{{ $detail }}"
               aria-label="Ver detalle de {{ $product->name }}"
               title="Ver detalle">

                <i class="fas fa-arrow-right"
                   aria-hidden="true"></i>

            </a>

        </div>

    </div>

</article>
