@php
    $total = round(
        (float) str_replace(',', '', \Cart::subtotal()),
        2
    );

    $subtotal = round($total / 1.18, 2);
    $igv = round($total - $subtotal, 2);
@endphp

<aside class="cp-summary cp-card">

    <div class="cp-card-heading">

        <div class="cp-heading-icon">
            <i class="fas fa-receipt"></i>
        </div>

        <div>
            <h2>Resumen del pedido</h2>

            <p>
                <span id="cpItemCount">{{ \Cart::count() }}</span>
                unidades seleccionadas
            </p>
        </div>

    </div>

    @if($isCheckout ?? false)

        <div class="cp-summary-products">

            @foreach(\Cart::content() as $item)

                <article class="cp-summary-product">

                    <div class="cp-summary-image">

                        <img src="{{ asset($item->options->image ?: 'img/defectocompact.jpg') }}"
                             alt="{{ $item->name }}">

                        <span>{{ $item->qty }}</span>

                    </div>

                    <div class="cp-summary-product-info">

                        <strong>{{ $item->name }}</strong>

                        @if($item->options->color_name)
                            <small>
                                Color: {{ $item->options->color_name }}
                            </small>
                        @endif

                        @if($item->options->size_name)
                            <small>
                                Talla: {{ $item->options->size_name }}
                            </small>
                        @endif

                    </div>

                    <strong class="cp-summary-price">
                        S/ {{ number_format($item->price * $item->qty, 2) }}
                    </strong>

                </article>

            @endforeach

        </div>

    @endif

    <div class="cp-summary-values">

        <div class="cp-summary-row">
            <span>Subtotal</span>

            <strong id="subtotal-general">
                S/ {{ number_format($subtotal, 2) }}
            </strong>
        </div>

        <div class="cp-summary-row">
            <span>IGV (18%)</span>

            <strong id="igv">
                S/ {{ number_format($igv, 2) }}
            </strong>
        </div>

    </div>

    <div class="cp-summary-total">

        <div>
            <span>Total a pagar</span>
            <small>Precios incluyen IGV</small>
        </div>

        <strong id="cart-total">
            S/ {{ number_format($total, 2) }}
        </strong>

    </div>

    @if($isCheckout ?? false)

        <label class="cp-terms">

            <input type="checkbox"
                   id="acceptTerms"
                   name="accept_terms"
                   value="1"
                   required>

            <span>
                He leído y acepto los
                <a href="{{ route('terminos') }}"
                   target="_blank"
                   rel="noopener noreferrer">
                    términos y condiciones.
                </a>
            </span>

        </label>

        <button type="submit"
                id="btnCulqi"
                class="cp-button cp-button-primary cp-button-full"
                disabled>

            <i class="fas fa-lock"></i>

            Realizar pedido

            <i class="fas fa-arrow-right"></i>

        </button>

    @else

        <a href="{{ route('checkout') }}"
           class="cp-button cp-button-primary cp-button-full">

            Finalizar compra

            <i class="fas fa-arrow-right"></i>

        </a>

    @endif

    <div class="cp-summary-security">

        <i class="fas fa-shield-alt"></i>

        <div>
            <strong>Compra en línea</strong>
            <small>Procesamiento de pagos mediante Culqi.</small>
        </div>

    </div>

</aside>