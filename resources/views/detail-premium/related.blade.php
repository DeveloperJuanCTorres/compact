@if(count($relatedProducts ?? []) > 0)
<section class="compact-home-products cpd-related" aria-labelledby="cpdRelatedTitle">
    <div class="chp-container">
        <header class="chp-header">
            <div>
                <h2 id="cpdRelatedTitle">También te puede interesar</h2>
            </div>
            <a class="chp-all" href="{{ route('store') }}">Ver catálogo <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
        </header>

        <div class="chp-grid cpd-related-grid">
            @foreach($relatedProducts as $relatedProduct)
                {{-- Si tiene variantes, primero debe elegirlas en su propio detalle. --}}
                <div class="cpd-related-card"
                     @if($relatedProduct->colors->count() || $relatedProduct->sizes->count() || (int) $relatedProduct->stock < 1)
                         data-cpd-choose-url="{{ route('product.detail', $relatedProduct) }}"
                         data-cpd-choose-label="{{ (int) $relatedProduct->stock > 0 ? 'Elegir opciones' : 'Ver detalle' }}"
                     @endif>
                    <x-product-card :product="$relatedProduct" />
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
