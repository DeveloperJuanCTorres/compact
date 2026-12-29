<div id="compactCartOverlay"
     class="cco-overlay"
     aria-hidden="true">
</div>

<aside id="compactCartDrawer"
       class="cco-drawer"
       role="dialog"
       aria-modal="true"
       aria-labelledby="ccoTitle"
       aria-hidden="true"
       inert
       data-content-url="{{ route('cart.offcanvas') }}"
       data-update-url="{{ route('cart.update') }}"
       data-remove-url="{{ route('removeitem') }}">

    {{-- Cabecera --}}
    <header class="cco-header">

        <div class="cco-header-icon">
            <i class="fas fa-shopping-bag"></i>
        </div>

        <div class="cco-header-text">
            <span>TU COMPRA EN COMPACT</span>
            <h2 id="ccoTitle">Mi carrito</h2>
        </div>

        <button type="button"
                class="cco-close"
                data-cco-close
                aria-label="Cerrar carrito">

            <i class="fas fa-times"></i>

        </button>

    </header>

    {{-- Contenido dinámico --}}
    <div id="compactCartContent"
         class="cco-content">

        @include('general.cart-offcanvas-content')

    </div>

</aside>