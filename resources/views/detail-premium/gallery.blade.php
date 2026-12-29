<section class="cpd-gallery cpd-card" aria-label="Galería del producto">
    <div class="cpd-gallery-main">
        <div class="cpd-photo" id="cpdPhoto">
            <img id="cpdMainImage" src="{{ $cpdImages[0] }}" alt="{{ $product->name }}" decoding="async">
        </div>

        <button type="button" class="cpd-gallery-control cpd-prev" data-cpd-slide="-1" aria-label="Imagen anterior" {{ count($cpdImages) < 2 ? 'disabled' : '' }}>
            <i class="fas fa-chevron-left" aria-hidden="true"></i>
        </button>
        <button type="button" class="cpd-gallery-control cpd-next" data-cpd-slide="1" aria-label="Imagen siguiente" {{ count($cpdImages) < 2 ? 'disabled' : '' }}>
            <i class="fas fa-chevron-right" aria-hidden="true"></i>
        </button>
        <button type="button" class="cpd-enlarge" id="cpdOpenZoom" aria-label="Ampliar imagen">
            <i class="fas fa-expand" aria-hidden="true"></i>
        </button>
        <span class="cpd-image-counter" id="cpdImageCounter" aria-live="polite">1 / {{ count($cpdImages) }}</span>
    </div>

    <div class="cpd-thumbnails" id="cpdThumbnails">
        @foreach($cpdImages as $index => $image)
            <button type="button" class="cpd-thumb {{ $index === 0 ? 'is-active' : '' }}"
                    data-cpd-index="{{ $index }}" aria-label="Ver imagen {{ $index + 1 }}"
                    aria-pressed="{{ $index === 0 ? 'true' : 'false' }}">
                <img src="{{ $image }}" alt="" loading="lazy">
            </button>
        @endforeach
    </div>
    <p class="cpd-gallery-hint"><i class="fas fa-search-plus" aria-hidden="true"></i> Pulsa la imagen para ampliarla.</p>

    <dialog class="cpd-dialog" id="cpdZoomDialog" aria-labelledby="cpdZoomTitle">
        <div class="cpd-dialog-header">
            <h2 id="cpdZoomTitle">{{ $product->name }}</h2>
            <button type="button" data-cpd-dialog-close aria-label="Cerrar imagen"><i class="fas fa-times" aria-hidden="true"></i></button>
        </div>
        <div class="cpd-dialog-photo" id="cpdDialogPhoto">
            <img id="cpdZoomImage" src="{{ $cpdImages[0] }}" alt="{{ $product->name }}">
        </div>
        <div class="cpd-dialog-actions">
            <button type="button" data-cpd-slide="-1" aria-label="Imagen anterior"><i class="fas fa-chevron-left" aria-hidden="true"></i></button>
            <button type="button" id="cpdZoomToggle" aria-pressed="false"><i class="fas fa-search-plus" aria-hidden="true"></i> Zoom</button>
            <button type="button" data-cpd-slide="1" aria-label="Imagen siguiente"><i class="fas fa-chevron-right" aria-hidden="true"></i></button>
        </div>
    </dialog>
</section>
