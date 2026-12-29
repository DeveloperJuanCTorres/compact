@php
$compactMedia = [
['name'=>'Facebook','icon'=>'fab fa-facebook-f','color'=>'#1877f2','url'=>'https://www.facebook.com/reel/759818153445432/','embed'=>'https://www.facebook.com/plugins/video.php?height=476&href=https%3A%2F%2Fwww.facebook.com%2Freel%2F759818153445432%2F&show_text=false&width=267&t=0'],
['name'=>'Instagram','icon'=>'fab fa-instagram','color'=>'#d94683','url'=>'https://www.instagram.com/reel/DRPePW-jssI/','embed'=>'https://www.instagram.com/reel/DRPePW-jssI/embed/'],
['name'=>'TikTok','icon'=>'fas fa-music','color'=>'#25f4ee','url'=>'https://www.tiktok.com/@compact.epp/video/7572997634160397576','embed'=>'https://www.tiktok.com/player/v1/7572997634160397576']
];
@endphp
<section class="cm-media" aria-labelledby="cm-title">
    <div class="cm-shell">
        <header class="cm-heading cm-reveal">
            <div><span class="cm-kicker"><span class="cm-dot"></span> COMPACT MEDIA CENTER</span>
                <h2 id="cm-title">Conocimiento que <em>protege.</em></h2>
                <p>Consejos, demostraciones y novedades para profesionales que trabajan seguros.</p>
            </div>
            <span class="cm-index"><i class="fas fa-play-circle"></i> CONTENIDO MULTIMEDIA</span>
        </header>
        <div class="cm-grid">
            @foreach($compactMedia as $item)
            <article class="cm-card cm-reveal" style="--cm-accent: {{ $item['color'] }}; --cm-delay: {{ $loop->index * 100 }}ms">
                <header class="cm-card-head"><span class="cm-social-icon"><i class="{{ $item['icon'] }}"></i></span>
                    <div><strong>{{ $item['name'] }}</strong><small>Compact EPP</small></div><span class="cm-reel">REEL / 0{{ $loop->iteration }}</span>
                </header>
                <div class="cm-player"><iframe src="{{ $item['embed'] }}" title="Video de Compact en {{ $item['name'] }}" loading="lazy" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe></div>
                <footer class="cm-card-foot"><span><i class="fas fa-play-circle"></i> Contenido social</span><a href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="Abrir publicación en {{ $item['name'] }}">Ver original <i class="fas fa-external-link-alt"></i></a></footer>
            </article>
            @endforeach
        </div>
        @if(!empty($video))
        <article class="cm-education cm-reveal">
            <div class="cm-education-copy"><span class="cm-kicker"><i class="fab fa-youtube"></i> COMPACT ACADEMY</span>
                <h3>Aprende hoy.<br><em>Trabaja seguro mañana.</em></h3>
                <p>Descubre recomendaciones y buenas prácticas sobre equipos de protección personal y seguridad industrial.</p>@if(!empty($business->redes_link))<a class="cm-cta" href="{{ $business->redes_link }}" target="_blank" rel="noopener noreferrer">Síguenos en nuestras redes <i class="fas fa-arrow-right"></i></a>@endif
            </div>
            <div class="cm-wide"><iframe src="{{ $video }}" title="Video educativo de seguridad industrial" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe></div>
        </article>
        @endif
    </div>
</section>