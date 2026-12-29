<header class="compact-header">
    <div class="compact-info">
        <div class="compact-shell compact-info-inner">
            <span><i class="fas fa-truck"></i> Envíos a todo el Perú</span>
            <div><a href="mailto:{{ $business->email }}"><i class="far fa-envelope"></i> {{ $business->email }}</a><a href="tel:{{ $business->phone }}"><i class="fas fa-phone-alt"></i> {{ $business->phone }}</a></div>
        </div>
    </div>
    <div class="compact-shell compact-main">
        <button class="compact-menu-toggle" type="button" data-toggle="collapse" data-target="#compactNavigation" aria-controls="compactNavigation" aria-expanded="false" aria-label="Abrir menú"><i class="fas fa-bars"></i></button>
        <a class="compact-logo" href="{{ url('/') }}"><img src="{{ asset('storage/'.$business->image) }}" alt="COMPACT Seguridad y Construcción"></a>

        <form class="compact-search"
            action="{{ url('/store') }}"
            method="GET"
            role="search"
            id="compactSearchForm"
            data-search-url="{{ url('/buscar') }}"
            data-product-url="{{ url('/product') }}"
            data-storage-url="{{ asset('storage') }}">

            <input type="search"
                id="buscar"
                name="search"
                placeholder="Busca EPP, herramientas, ferretería..."
                aria-label="Buscar productos"
                aria-controls="compactSearchDropdown"
                aria-expanded="false"
                autocomplete="off"
                value="{{ request('search') }}">

            <button type="submit" aria-label="Buscar">
                <i class="fas fa-search"></i>
            </button>

            <!-- Compact Search Premium -->
            <div id="compactSearchDropdown"
                class="compact-search-dropdown"
                hidden>

                <!-- Cabecera de resultados -->
                <div class="compact-search-heading">
                    <div class="compact-search-heading-title">
                        <i class="fas fa-search"></i>
                        <span>Resultados de búsqueda</span>
                    </div>

                    <span id="compactSearchCount"
                        class="compact-search-count"
                        aria-live="polite">
                    </span>
                </div>

                <!-- Lista con scroll independiente -->
                <ul id="resultados"
                    class="compact-search-list"
                    aria-label="Productos encontrados">
                </ul>

                <!-- Pie del buscador -->
                <div id="compactSearchFooter"
                    class="compact-search-footer"
                    hidden>

                    <a id="compactSearchViewAll"
                        href="{{ url('/store') }}">

                        <span>Ver todos los resultados</span>

                        <i class="fas fa-arrow-right"></i>
                    </a>

                </div>

            </div>
        </form>

        <div class="compact-actions">
            @auth
            <div class="dropdown"><button class="compact-action" type="button" data-toggle="dropdown" aria-expanded="false"><i class="far fa-user"></i><span><small>Mi cuenta</small><strong>{{ \Illuminate\Support\Str::limit(auth()->user()->name, 18) }}</strong></span></button>
                <div class="dropdown-menu dropdown-menu-right">
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="dropdown-item" type="submit">Cerrar sesión</button></form>
                </div>
            </div>
            @else
            <a class="compact-action" href="{{ url('login') }}" aria-label="Iniciar sesión"><i class="far fa-user"></i><span><small>Bienvenido</small><strong>Mi cuenta</strong></span></a>
            @endauth
            <a class="compact-action compact-cart"
                href="{{ route('cart') }}"
                data-cco-open
                aria-label="Abrir carrito"
                aria-controls="compactCartDrawer"
                aria-expanded="false">

                <i class="fas fa-shopping-cart"></i>

                <span>
                    <small>Mi compra</small>
                    <strong>Carrito</strong>
                </span>

                <b id="cartCount1">
                    {{ \Cart::count() }}
                </b>

                <b id="cartCount" class="d-none">
                    {{ \Cart::count() }}
                </b>

            </a>
        </div>
    </div>
    <div class="compact-nav-wrap">
        <nav id="compactNavigation" class="compact-shell compact-navigation collapse" aria-label="Navegación principal">
            <div class="dropdown compact-categories"><button type="button" data-toggle="dropdown" aria-expanded="false"><i class="fas fa-th-large"></i> Todas las categorías <i class="fas fa-chevron-down"></i></button>
                <div class="dropdown-menu">
                    @foreach($categories ?? [] as $category)
                    <a class="dropdown-item" href="{{ route('store', ['categories' => $category->id]) }}">{{ $category->name }}</a>
                    @endforeach
                    <a class="dropdown-item compact-all" href="{{ url('/store') }}">Ver todas las categorías <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="compact-links">
                <a class="{{ request()->is('/') ? 'is-active' : '' }}" href="{{ url('/') }}">Inicio</a>
                <a class="{{ request()->is('store*') ? 'is-active' : '' }}" href="{{ url('/store') }}">Tienda</a>
                <a class="{{ request()->is('about*') ? 'is-active' : '' }}" href="{{ url('/about') }}">Nosotros</a>
                <a class="{{ request()->is('contact*') ? 'is-active' : '' }}" href="{{ url('/contact') }}">Contacto</a>
                <a class="compact-offers {{ request()->routeIs('ofertas') ? 'is-active' : '' }}" href="{{ route('ofertas') }}">
                    <i class="fas fa-tag"></i>
                    Ofertas
                </a>
            </div>
            <div class="compact-nav-actions"><a href="{{ route('catalogo.index') }}" target="_blank" rel="noopener"><i class="fas fa-download"></i> Catálogo</a><a class="compact-quote" href="{{ url('/contact') }}"><i class="far fa-file-alt"></i> Cotizar</a></div>
        </nav>
    </div>
</header>

@include('general.cart-offcanvas')

@once

    @push('styles')

        <link rel="stylesheet"
              href="{{ asset('css/compact-cart-offcanvas.css') }}?v=1.0.0">

    @endpush

    @push('scripts')

        <script src="{{ asset('js/compact-cart-offcanvas.js') }}?v=1.0.0"></script>

    @endpush

@endonce