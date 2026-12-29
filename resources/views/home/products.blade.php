
<section class="compact-home-products"
         aria-labelledby="compact-products-title">

    <div class="chp-container">

        <header class="chp-header">

            <div>

                <span class="chp-eyebrow">
                    Equipamiento para profesionales
                </span>

                <h2 id="compact-products-title">
                    Productos destacados
                </h2>

                <p>
                    Encuentra el equipamiento que necesitas
                    para cada jornada de trabajo.
                </p>

            </div>

            <a class="chp-all" href="{{ url('/store') }}">

                Ver todos los productos

                <i class="fas fa-arrow-right"
                   aria-hidden="true"></i>

            </a>

        </header>

        <div class="chp-grid">

            @forelse($products as $product)

                <x-product-card :product="$product" />

            @empty

                <p class="chp-empty">
                    Pronto encontrarás nuevos productos destacados.
                </p>

            @endforelse

        </div>

    </div>

</section>
