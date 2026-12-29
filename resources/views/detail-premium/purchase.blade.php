<section class="cpd-purchase cpd-card" data-cpd-purchase data-add-url="{{ route('add') }}" aria-labelledby="cpdProductTitle">
    <div class="cpd-product-meta">
        <span>{{ optional($product->taxonomy)->name ?? 'Equipamiento' }}</span>
        <span class="cpd-stock {{ $cpdStock > 0 ? 'is-available' : 'is-unavailable' }}">
            <i class="fas {{ $cpdStock > 0 ? 'fa-check-circle' : 'fa-info-circle' }}" aria-hidden="true"></i>
            {{ $cpdStock > 0 ? 'Disponible' : 'Sin stock' }}
        </span>
    </div>

    <h1 id="cpdProductTitle">{{ $product->name }}</h1>

    @if($product->brand)
        <div class="cpd-brand">
            <span>Marca:</span>
            @if($product->brand->image)
                <img src="{{ asset('storage/'.$product->brand->image) }}" alt="{{ $product->brand->name }}">
            @endif
            <strong>{{ $product->brand->name }}</strong>
        </div>
    @endif

    <div class="cpd-price"><span>S/</span> {{ number_format((float) $product->price, 2, '.', ',') }}</div>
    @if($cpdDescription !== '')
        <p class="cpd-description">{{ \Illuminate\Support\Str::limit($cpdDescription, 220) }}</p>
        @if(\Illuminate\Support\Str::length($cpdDescription) > 220)
            <a class="cpd-text-link" href="#cpdInformation">Ver descripción completa <i class="fas fa-arrow-down" aria-hidden="true"></i></a>
        @endif
    @endif

    @if($cpdColors->count())
        <fieldset class="cpd-options">
            <legend>Color <span id="cpdColorName">{{ optional($cpdColor)->name }}</span></legend>
            <div class="cpd-colors">
                @foreach($cpdColors as $color)
                    @php
                        $hex = is_string($color->hex ?? null) && preg_match('/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $color->hex)
                            ? $color->hex : '#d4d9de';
                    @endphp
                    <label class="cpd-color">
                        <input type="radio" name="color_id" value="{{ $color->id }}"
                               data-name="{{ $color->name }}" {{ (string) $color->id === $cpdColorId ? 'checked' : '' }}>
                        <span class="cpd-color-chip" style="--cpd-swatch:{{ $hex }}" aria-hidden="true"></span>
                        <span class="cpd-option-name">{{ $color->name }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>
    @endif

    @if($cpdSizes->count())
        <fieldset class="cpd-options">
            <legend>Talla <span id="cpdSizeName">{{ optional($cpdSizes->first())->talla }}</span></legend>
            <div class="cpd-sizes">
                @foreach($cpdSizes as $size)
                    <label class="cpd-size">
                        <input type="radio" name="size_id" value="{{ $size->id }}"
                               data-name="{{ $size->talla }}" {{ $loop->first ? 'checked' : '' }}>
                        <span>{{ $size->talla }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>
    @endif

    <div class="cpd-buy-area">
        <div class="cpd-quantity-field">
            <label for="qty">Cantidad</label>
            <div class="cpd-quantity">
                <button type="button" data-cpd-qty="-1" aria-label="Disminuir cantidad" disabled><i class="fas fa-minus" aria-hidden="true"></i></button>
                <input type="number" name="qty" id="qty" min="1" max="{{ max(1, $cpdStock) }}"
                       step="1" value="1" inputmode="numeric" {{ $cpdStock === 0 ? 'disabled' : '' }}>
                <button type="button" data-cpd-qty="1" aria-label="Aumentar cantidad" {{ $cpdStock < 2 ? 'disabled' : '' }}><i class="fas fa-plus" aria-hidden="true"></i></button>
            </div>
        </div>
        <button type="button" class="cpd-button cpd-primary addcart" data-id="{{ $product->id }}"
                {{ $cpdStock === 0 ? 'disabled' : '' }}>
            <i class="fas fa-shopping-cart" aria-hidden="true"></i> {{ $cpdStock > 0 ? 'Agregar al carrito' : 'Producto agotado' }}
        </button>
    </div>

    <a class="cpd-button cpd-outline cpd-quote" href="{{ route('contact') }}">
        <i class="far fa-file-alt" aria-hidden="true"></i> Solicitar cotización empresarial
        <i class="fas fa-arrow-right" aria-hidden="true"></i>
    </a>

    <div class="cpd-services">
        <div><i class="fas fa-truck" aria-hidden="true"></i><span>Envíos a todo el Perú</span></div>
        <div><i class="fas fa-headset" aria-hidden="true"></i><span>Asesoría especializada</span></div>
    </div>

    <div class="cpd-share">
        <span>Compartir</span>
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener noreferrer" aria-label="Compartir en Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
        <a href="https://wa.me/?text={{ urlencode($product->name.' '.url()->current()) }}" target="_blank" rel="noopener noreferrer" aria-label="Compartir en WhatsApp"><i class="fab fa-whatsapp" aria-hidden="true"></i></a>
        <button type="button" id="cpdShare" aria-label="Compartir o copiar enlace"><i class="fas fa-share-alt" aria-hidden="true"></i></button>
        <span class="cpd-share-status" id="cpdShareStatus" role="status"></span>
    </div>
</section>
