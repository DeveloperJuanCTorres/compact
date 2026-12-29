@extends('layouts.app')

@push('styles')

    <link rel="stylesheet"
          href="{{ asset('css/compact-navbar.css') }}?v=1.0.0">

    <link rel="stylesheet"
          href="{{ asset('css/compact-footer.css') }}?v=2.0">

    <link rel="stylesheet"
          href="{{ asset('css/compact-layout.css') }}?v=1.0.0">

    <link rel="stylesheet"
          href="{{ asset('css/compact-purchase.css') }}?v=1.0.0">

@endpush

@section('content')

@include('general.navbar-premium')

<main class="compact-purchase"
      id="compactCartPage"
      data-update-url="{{ route('cart.update') }}">

    <section class="cp-hero">

        <div class="cp-container">

            <nav class="cp-breadcrumb">

                <a href="{{ url('/') }}">Inicio</a>
                <i class="fas fa-chevron-right"></i>
                <span>Mi carrito</span>

            </nav>

            <h1>Mi carrito de <span>compras.</span></h1>

            <p>
                Revisa tus productos antes de finalizar tu pedido.
            </p>

        </div>

    </section>

    <div class="cp-container cp-main">

        @include('cart.partials.steps', ['step' => 1])

        @if(\Cart::count() > 0)

            <div class="cp-layout">

                <section class="cp-card cp-cart-products">

                    <div class="cp-card-heading">

                        <div class="cp-heading-icon">
                            <i class="fas fa-shopping-bag"></i>
                        </div>

                        <div>
                            <h2>Productos seleccionados</h2>
                            <p>Revisa las cantidades de tu pedido.</p>
                        </div>

                    </div>

                    <div class="cp-cart-table-heading">

                        <span>Producto</span>
                        <span>Precio</span>
                        <span>Cantidad</span>
                        <span>Subtotal</span>
                        <span></span>

                    </div>

                    @foreach(\Cart::content() as $item)

                        <article class="cp-cart-item"
                                 data-rowid="{{ $item->rowId }}">

                            <div class="cp-product">

                                <div class="cp-product-image">

                                    <img
                                        src="{{ asset($item->options->image ?: 'img/defectocompact.jpg') }}"
                                        alt="{{ $item->name }}"
                                        loading="lazy">

                                </div>

                                <div class="cp-product-info">

                                    <h3>{{ $item->name }}</h3>

                                    <div class="cp-variants">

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

                                </div>

                            </div>

                            <div class="cp-unit-price">

                                <small>Precio unitario</small>

                                S/ {{ number_format($item->price, 2) }}

                            </div>

                            <div class="cp-quantity">

                                <button type="button"
                                        data-cp-qty="minus"
                                        aria-label="Disminuir cantidad"
                                        {{ $item->qty <= 1 ? 'disabled' : '' }}>

                                    <i class="fas fa-minus"></i>

                                </button>

                                <input type="text"
                                       class="cp-qty-value"
                                       value="{{ $item->qty }}"
                                       readonly
                                       aria-label="Cantidad">

                                <button type="button"
                                        data-cp-qty="plus"
                                        aria-label="Aumentar cantidad">

                                    <i class="fas fa-plus"></i>

                                </button>

                            </div>

                            <strong class="cp-item-total">

                                S/ {{ number_format($item->price * $item->qty, 2) }}

                            </strong>

                            <form method="POST"
                                  action="{{ route('removeitem') }}"
                                  data-cp-remove>

                                @csrf

                                <input type="hidden"
                                       name="rowId"
                                       value="{{ $item->rowId }}">

                                <button type="submit"
                                        class="cp-remove"
                                        aria-label="Eliminar {{ $item->name }}">

                                    <i class="far fa-trash-alt"></i>

                                </button>

                            </form>

                        </article>

                    @endforeach

                    <div class="cp-cart-actions">

                        <a href="{{ route('store') }}"
                           class="cp-button cp-button-outline">

                            <i class="fas fa-arrow-left"></i>

                            Continuar comprando

                        </a>

                        <form action="{{ route('clear') }}"
                              method="POST"
                              data-cp-clear>

                            @csrf

                            <button type="submit"
                                    class="cp-clear">

                                <i class="far fa-trash-alt"></i>

                                Vaciar carrito

                            </button>

                        </form>

                    </div>

                </section>

                @include('cart.partials.summary', ['isCheckout' => false])

            </div>

        @else

            <div class="cp-empty cp-card">

                <div class="cp-empty-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>

                <h2>Tu carrito está vacío</h2>

                <p>
                    Encuentra el equipamiento que necesitas
                    para tu próximo proyecto.
                </p>

                <a href="{{ route('store') }}"
                   class="cp-button cp-button-primary">

                    Explorar productos

                    <i class="fas fa-arrow-right"></i>

                </a>

            </div>

        @endif

    </div>

</main>

@include('general.footer')

@endsection

@push('scripts')

    <script src="{{ asset('js/compact-navbar.js') }}?v=1.0.0"></script>

    <script src="{{ asset('js/compact-footer.js') }}?v=2.0"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="{{ asset('js/compact-cart.js') }}?v=1.0.0"></script>

@endpush