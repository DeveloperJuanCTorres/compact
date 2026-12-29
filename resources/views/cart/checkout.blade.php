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

<main class="compact-purchase">

    <section class="cp-hero">

        <div class="cp-container">

            <nav class="cp-breadcrumb">

                <a href="{{ url('/') }}">Inicio</a>

                <i class="fas fa-chevron-right"></i>

                <a href="{{ route('cart') }}">Carrito</a>

                <i class="fas fa-chevron-right"></i>

                <span>Finalizar compra</span>

            </nav>

            <h1>Finaliza tu <span>compra.</span></h1>

            <p>
                Completa tus datos para realizar tu pedido.
            </p>

        </div>

    </section>

    <div class="cp-container cp-main">

        @include('cart.partials.steps', ['step' => 2])

        @if(\Cart::count() > 0)

            <form id="checkoutForm"
                  method="POST"
                  action="{{ route('culqi.pagar') }}">

                @csrf

                <div class="cp-layout">

                    <div class="cp-checkout-content">

                        {{-- Datos del cliente --}}
                        <section class="cp-card">

                            <div class="cp-card-heading">

                                <div class="cp-heading-icon">
                                    <i class="fas fa-user"></i>
                                </div>

                                <div>
                                    <h2>Datos del cliente</h2>
                                    <p>Selecciona tu tipo de cliente.</p>
                                </div>

                            </div>

                            <div class="cp-customer-types">

                                <label class="cp-customer-option">

                                    <input type="radio"
                                           name="tipo_cliente"
                                           value="natural"
                                           id="tipo_natural"
                                           checked>

                                    <i class="far fa-user"></i>

                                    <span>
                                        <strong>Persona natural</strong>
                                        <small>Compra personal</small>
                                    </span>

                                </label>

                                <label class="cp-customer-option">

                                    <input type="radio"
                                           name="tipo_cliente"
                                           value="empresa"
                                           id="tipo_empresa">

                                    <i class="fas fa-building"></i>

                                    <span>
                                        <strong>Empresa</strong>
                                        <small>Compra corporativa</small>
                                    </span>

                                </label>

                            </div>

                            {{-- Persona natural --}}
                            <div id="campo_cliente" class="cp-form-grid">

                                <div class="cp-field">

                                    <label for="nombre">
                                        Nombres *
                                    </label>

                                    <input type="text"
                                           id="nombre"
                                           name="nombre"
                                           autocomplete="given-name"
                                           placeholder="Ingresa tus nombres"
                                           required>

                                </div>

                                <div class="cp-field">

                                    <label for="apellidos">
                                        Apellidos *
                                    </label>

                                    <input type="text"
                                           id="apellidos"
                                           name="apellidos"
                                           autocomplete="family-name"
                                           placeholder="Ingresa tus apellidos"
                                           required>

                                </div>

                            </div>

                            {{-- Empresa --}}
                            <div id="campo_empresa"
                                 class="cp-form-grid"
                                 hidden>

                                <div class="cp-field">

                                    <label for="ruc">RUC *</label>

                                    <input type="text"
                                           id="ruc"
                                           name="ruc"
                                           inputmode="numeric"
                                           maxlength="11"
                                           pattern="[0-9]{11}"
                                           placeholder="Número de RUC"
                                           disabled>

                                </div>

                                <div class="cp-field">

                                    <label for="company">
                                        Razón social *
                                    </label>

                                    <input type="text"
                                           id="company"
                                           name="company"
                                           autocomplete="organization"
                                           placeholder="Nombre de la empresa"
                                           disabled>

                                </div>

                            </div>

                            {{-- Información común --}}
                            <div class="cp-form-grid cp-form-spacing">

                                <div class="cp-field">

                                    <label for="email">
                                        Correo electrónico *
                                    </label>

                                    <input type="email"
                                           id="email"
                                           name="email"
                                           autocomplete="email"
                                           placeholder="correo@ejemplo.com"
                                           required>

                                </div>

                                <div class="cp-field">

                                    @include('general.phone')

                                </div>

                            </div>

                        </section>

                        {{-- Información de envío --}}
                        <section class="cp-card">

                            <div class="cp-card-heading">

                                <div class="cp-heading-icon">
                                    <i class="fas fa-truck"></i>
                                </div>

                                <div>
                                    <h2>Información de envío</h2>
                                    <p>Indícanos dónde recibirás tu pedido.</p>
                                </div>

                            </div>

                            <div class="cp-form-grid">

                                <div class="cp-field cp-field-full">

                                    <label for="direccion">
                                        Dirección *
                                    </label>

                                    <input type="text"
                                           id="direccion"
                                           name="direccion"
                                           autocomplete="street-address"
                                           placeholder="Calle, avenida, número..."
                                           required>

                                </div>

                                <div class="cp-field">

                                    <label for="departamento">
                                        Departamento *
                                    </label>

                                    <select id="departamento"
                                            class="form-control departamento"
                                            name="mauticform[departamento]"
                                            required>

                                        <option data-id="" value="">
                                            Seleccionar departamento
                                        </option>

                                    </select>

                                </div>

                                <div class="cp-field">

                                    <label for="provincia">
                                        Provincia *
                                    </label>

                                    <select id="provincia"
                                            class="form-control provincia"
                                            name="mauticform[provincia1]"
                                            required>

                                        <option data-id="" value="">
                                            Seleccionar provincia
                                        </option>

                                    </select>

                                </div>

                                <div class="cp-field">

                                    <label for="distrito">
                                        Distrito *
                                    </label>

                                    <select id="distrito"
                                            class="form-control distrito"
                                            name="mauticform[distrito1]"
                                            required>

                                        <option data-id="" value="">
                                            Seleccionar distrito
                                        </option>

                                    </select>

                                </div>

                            </div>

                        </section>

                        {{-- Método de pago --}}
                        <section class="cp-card">

                            <div class="cp-card-heading">

                                <div class="cp-heading-icon">
                                    <i class="fas fa-credit-card"></i>
                                </div>

                                <div>
                                    <h2>Método de pago</h2>
                                    <p>Selecciona tu medio de pago en Culqi.</p>
                                </div>

                            </div>

                            <div class="cp-payment-method">

                                <div class="cp-payment-icon">
                                    <i class="fas fa-credit-card"></i>
                                </div>

                                <div class="cp-payment-info">

                                    <strong>Pago en línea con Culqi</strong>

                                    <p>
                                        Serás dirigido a la ventana de pago
                                        para completar la operación.
                                    </p>

                                </div>

                                <i class="fas fa-check-circle cp-payment-check"></i>

                            </div>

                            <div class="cp-payment-brands">

                                <i class="fab fa-cc-visa"></i>
                                <i class="fab fa-cc-mastercard"></i>

                                <span>Culqi</span>

                            </div>

                        </section>

                        <a href="{{ route('cart') }}"
                           class="cp-back-link">

                            <i class="fas fa-arrow-left"></i>

                            Regresar al carrito

                        </a>

                    </div>

                    @include('cart.partials.summary', ['isCheckout' => true])

                </div>

            </form>

        @else

            <div class="cp-empty cp-card">

                <div class="cp-empty-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>

                <h2>No tienes productos para comprar</h2>

                <p>Agrega productos para continuar con tu pedido.</p>

                <a href="{{ route('store') }}"
                   class="cp-button cp-button-primary">

                    Ir a la tienda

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

@if(\Cart::count() > 0)

    <script src="https://checkout.culqi.com/js/v4"></script>

    @php
        $culqiConfig = [
            'publicKey' => env('CULQI_PUBLIC_KEY'),
            'settings' => [
                'title' => $business->name,
                'currency' => 'PEN',
                'amount' => (int) round(
                    (float) str_replace(',', '', \Cart::subtotal()) * 100
                ),
                'xculqirsaid' => env('CULQI_RSA_ID'),
                'rsapublickey' => env('CULQI_RSA_PUBLIC_KEY')
            ],
            'homeUrl' => url('/')
        ];
    @endphp

    <script>
        window.CompactCheckoutConfig = @json($culqiConfig);
    </script>

    <script src="{{ asset('js/compact-checkout.js') }}?v=1.0.0"></script>

@endif

@endpush