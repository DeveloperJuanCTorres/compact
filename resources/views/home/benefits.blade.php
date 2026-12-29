<section class="compact-benefits" aria-label="Beneficios de comprar en COMPACT">
    <div class="compact-benefits-shell">
        @foreach([
            ['truck', 'Envíos nacionales', 'Llegamos a todo el Perú'],
            ['shield-alt', 'Compra segura', 'Compra con confianza'],
            ['headset', 'Asesoría comercial', 'Atención personalizada'],
            ['boxes', 'Ventas corporativas', 'Cotiza tus pedidos']
        ] as $benefit)
            <div class="compact-benefit"><span class="compact-benefit-icon"><i class="fas fa-{{ $benefit[0] }}" aria-hidden="true"></i></span><div><strong>{{ $benefit[1] }}</strong><small>{{ $benefit[2] }}</small></div></div>
        @endforeach
    </div>
</section>
