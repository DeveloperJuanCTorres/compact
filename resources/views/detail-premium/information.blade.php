<section class="cpd-information cpd-card" id="cpdInformation">
    <h2>Descripción del producto</h2>
    @if($cpdDescription !== '')
        <p class="cpd-full-description">{{ $cpdDescription }}</p>
    @else
        <p>Consulta con nuestro equipo para conocer más detalles del producto.</p>
    @endif

    @if(!empty($product->information))
        <div class="cpd-technical">
            <h3>Información técnica</h3>
            <div class="cpd-rich-text">
                {!! \Illuminate\Support\Str::markdown($product->information, [
                    'html_input' => 'strip',
                    'allow_unsafe_links' => false,
                ]) !!}
            </div>
        </div>
    @endif

    @if(is_file(public_path('img/brochure.jpeg')))
        <a class="cpd-text-link cpd-document" href="{{ asset('img/brochure.jpeg') }}" target="_blank" rel="noopener noreferrer">
            <i class="far fa-file-image" aria-hidden="true"></i>
            Ver ficha técnica referencial
            <i class="fas fa-external-link-alt" aria-hidden="true"></i>
        </a>
    @endif
</section>
