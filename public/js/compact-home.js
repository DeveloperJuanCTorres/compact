(function ($) {
    'use strict';
    if (!$ || !$.fn.carousel) return;
    $(function () {
        var $hero = $('#compactHeroCarousel');
        if (!$hero.length || $hero.find('.carousel-item').length < 2) return;
        var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var paused = reduced;
        var $pause = $hero.find('[data-compact-pause]');
        $hero.carousel({interval: 6500, pause: 'hover', touch: true, wrap: true});
        function sync() {
            $pause.attr('aria-label', paused ? 'Reproducir carrusel' : 'Pausar carrusel');
            $pause.find('i').attr('class', paused ? 'fas fa-play' : 'fas fa-pause');
            $hero.carousel(paused ? 'pause' : 'cycle');
        }
        $pause.on('click', function () { paused = !paused; sync(); });
        $hero.on('mouseleave', function () { if (paused) $hero.carousel('pause'); });
        $hero.on('focusin', function () { $hero.carousel('pause'); });
        $hero.on('focusout', function (e) { if (!paused && !$hero[0].contains(e.relatedTarget)) $hero.carousel('cycle'); });
        $hero.find('.carousel-indicators li').on('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); $(this).trigger('click'); } });
        sync();
    });
})(window.jQuery);
