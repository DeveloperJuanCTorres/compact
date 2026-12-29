@php
    $cartItems = \Cart::content();

    $cartTotal = (float) str_replace(
        ',', '', \Cart::subtotal()
    );
@endphp

@if($cartItems->count() > 0)

    <div class="cco-information">

        <i class="fas fa-check-circle"></i>

        <span>
            Tienes <strong>{{ \Cart::count() }}</strong>
            unidades en tu carrito
        </span>

    </div>

    <div class="cco-items">

        @foreach($cartItems as $item)

            <article class="cco-item"
                     data-rowid="{{ $item->rowId }}">

                <div class="cco-item-image">

                    <img
                        src="{{ asset($item->options->image ?: 'img/defectocompact.jpg') }}"
                        alt="{{ $item->name }}"
                        loading="lazy">

                </div>

                <div class="cco-item-body">

                    <div class="cco-item-heading">

                        <h3>{{ $item->name }}</h3>

                        <button type="button"
                                class="cco-remove"
                                data-rowid="{{ $item->rowId }}"
                                aria-label="Eliminar {{ $item->name }}">

                            <i class="far fa-trash-alt"></i>

                        </button>

                    </div>

                    @if($item->options->color_name || $item->options->size_name)

                        <div class="cco-variants">

                            @if($item->options->color_name)
                                <span>
                                    Color: {{ $item->options->color_name }}
                                </span>
                            @endif

                            @if($item->options->size_name)
                                <span>
                                    Talla: {{ $item->options->size_name }}
                                </span>
                            @endif

                        </div>

                    @endif

                    <div class="cco-unit-price">

                        S/ {{ number_format($item->price, 2) }}
                        <span>/ unidad</span>

                    </div>

                    <div class="cco-item-bottom">

                        <div class="cco-quantity">

                            <button type="button"
                                    class="cco-qty-btn"
                                    data-action="minus"
                                    data-rowid="{{ $item->rowId }}"
                                    aria-label="Reducir cantidad"
                                    {{ $item->qty <= 1 ? 'disabled' : '' }}>

                                <i class="fas fa-minus"></i>

                            </button>

                            <input type="text"
                                   class="cco-qty-input"
                                   value="{{ $item->qty }}"
                                   aria-label="Cantidad"
                                   readonly>

                            <button type="button"
                                    class="cco-qty-btn"
                                    data-action="plus"
                                    data-rowid="{{ $item->rowId }}"
                                    aria-label="Aumentar cantidad">

                                <i class="fas fa-plus"></i>

                            </button>

                        </div>

                        <strong class="cco-item-total">

                            S/ {{ number_format($item->price * $item->qty, 2) }}

                        </strong>

                    </div>

                </div>

            </article>

        @endforeach

    </div>

    {{-- Resumen inferior --}}
    <footer class="cco-footer">

        <div class="cco-total">

            <div>
                <span>Total estimado</span>
                <small>Precios incluyen IGV</small>
            </div>

            <strong>
                S/ {{ number_format($cartTotal, 2) }}
            </strong>

        </div>

        <div class="cco-shipping-note">

            <i class="fas fa-truck"></i>

            <span>
                Consulta las condiciones de envío al finalizar tu compra.
            </span>

        </div>

        <a href="{{ route('checkout') }}"
           class="cco-checkout">

            <i class="fas fa-lock"></i>

            Finalizar compra

            <i class="fas fa-arrow-right"></i>

        </a>

        <a href="{{ route('cart') }}"
           class="cco-view-cart">

            Ver carrito completo

        </a>

        <button type="button"
                class="cco-continue"
                data-cco-close>

            <i class="fas fa-arrow-left"></i>

            Continuar comprando

        </button>

    </footer>

@else

    <div class="cco-empty">

        <div class="cco-empty-icon">
            <i class="fas fa-shopping-cart"></i>
        </div>

        <h3>Tu carrito está vacío</h3>

        <p>
            Encuentra el equipamiento que necesitas
            para tu próximo proyecto.
        </p>

        <a href="{{ route('store') }}"
           class="cco-checkout">

            Explorar productos

            <i class="fas fa-arrow-right"></i>

        </a>

        <button type="button"
                class="cco-continue"
                data-cco-close>

            Continuar navegando

        </button>

    </div>

@endif