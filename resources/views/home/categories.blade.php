<section class="compact-home-categories" aria-labelledby="compact-categories-title">
    <div class="compact-cat-container">
        <div class="compact-cat-heading">
            <div>
                <span class="compact-cat-eyebrow">SOLUCIONES PARA CADA INDUSTRIA</span>
                <h2 id="compact-categories-title">Encuentra lo que necesitas</h2>
                <p>Explora nuestro catálogo de seguridad, herramientas y equipamiento profesional.</p>
            </div>
            <a class="compact-cat-all" href="{{ url('/store') }}">Ver todas las categorías <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
        </div>
        <div class="compact-cat-carousel">
            <div class="compact-cat-track" tabindex="0" aria-label="Subcategorías de productos">
                @forelse($subcategories as $subcategory)
                    <a class="compact-cat-card" href="{{ route('store', ['subcategories' => $subcategory->id]) }}">
                        <div class="compact-cat-image">
                            <img loading="lazy" src="{{ $subcategory->image ? asset('storage/'.$subcategory->image) : asset('img/iconodefecto1.png') }}" alt="">
                        </div>
                        <div class="compact-cat-body">
                            <h3>{{ $subcategory->name }}</h3>
                            <span>Explorar productos <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
                        </div>
                    </a>
                @empty
                    <p>Próximamente encontrarás nuestras categorías aquí.</p>
                @endforelse
            </div>
            <div class="compact-cat-controls" hidden>
                <button type="button" data-cat-prev aria-label="Categorías anteriores"><i class="fas fa-chevron-left" aria-hidden="true"></i></button>
                <button type="button" data-cat-next aria-label="Categorías siguientes"><i class="fas fa-chevron-right" aria-hidden="true"></i></button>
            </div>
        </div>
    </div>
</section>
