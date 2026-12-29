<nav class="cp-steps" aria-label="Progreso de compra">

    <a href="{{ route('cart') }}"
       class="cp-step {{ $step === 1 ? 'is-active' : 'is-completed' }}">

        <span class="cp-step-number">
            @if($step > 1)
                <i class="fas fa-check"></i>
            @else
                1
            @endif
        </span>

        <span class="cp-step-text">
            <strong>Carrito</strong>
            <small>Revisa tus productos</small>
        </span>

    </a>

    <div class="cp-step-line"></div>

    <div class="cp-step {{ $step === 2 ? 'is-active' : '' }}">

        <span class="cp-step-number">2</span>

        <span class="cp-step-text">
            <strong>Datos y pago</strong>
            <small>Finaliza tu compra</small>
        </span>

    </div>

    <div class="cp-step-line"></div>

    <div class="cp-step">

        <span class="cp-step-number">3</span>

        <span class="cp-step-text">
            <strong>Confirmación</strong>
            <small>Pedido realizado</small>
        </span>

    </div>

</nav>