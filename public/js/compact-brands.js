/* =====================================================
   COMPACT | BRANDS PREMIUM
   ===================================================== */

(function ($) {

    'use strict';

    $(function () {

        const $section = $('.compact-brands');
        const $carousel = $section.find('.compact-brands-carousel');

        if (!$carousel.length || !$.fn.owlCarousel) {
            return;
        }

        if ($carousel.hasClass('owl-loaded')) {
            return;
        }

        const totalBrands = $carousel.children().length;

        const $controls = $section.find('.compact-brands-controls');
        const $prev = $section.find('.compact-brand-prev');
        const $next = $section.find('.compact-brand-next');
        const $pause = $section.find('.compact-brand-pause');

        const reducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

        let paused = reducedMotion;

        function updateControls(event) {

            const carousel = event.relatedTarget;

            if (!carousel) {
                return;
            }

            const visibleItems = carousel.settings.items;
            const canSlide = totalBrands > visibleItems;

            $controls.toggleClass('is-hidden', !canSlide);

            if (canSlide && !paused) {
                $carousel.trigger('play.owl.autoplay', [3500]);
            } else {
                $carousel.trigger('stop.owl.autoplay');
            }
        }

        $carousel.owlCarousel({

            loop: false,
            rewind: true,

            margin: 0,
            nav: false,
            dots: true,

            dotsContainer: '.compact-brands-dots',

            autoplay: !reducedMotion,
            autoplayTimeout: 3500,
            autoplayHoverPause: true,

            smartSpeed: reducedMotion ? 0 : 650,

            mouseDrag: true,
            touchDrag: true,
            pullDrag: true,

            slideBy: 1,

            responsive: {

                0: {
                    items: Math.min(2, totalBrands)
                },

                576: {
                    items: Math.min(3, totalBrands)
                },

                768: {
                    items: Math.min(4, totalBrands)
                },

                992: {
                    items: Math.min(5, totalBrands)
                },

                1200: {
                    items: Math.min(6, totalBrands)
                },

                1600: {
                    items: Math.min(7, totalBrands)
                }
            },

            onInitialized: updateControls,
            onResized: updateControls

        });

        /* Navegación anterior */

        $prev.on('click', function () {

            $carousel.trigger('prev.owl.carousel');

        });

        /* Navegación siguiente */

        $next.on('click', function () {

            $carousel.trigger('next.owl.carousel');

        });

        /* Pausar y reanudar */

        function updatePauseButton() {

            $pause
                .attr(
                    'aria-label',
                    paused ? 'Reproducir carrusel' : 'Pausar carrusel'
                )
                .find('i')
                .attr(
                    'class',
                    paused ? 'fas fa-play' : 'fas fa-pause'
                );

        }

        $pause.on('click', function () {

            paused = !paused;

            if (paused) {

                $carousel.trigger('stop.owl.autoplay');

            } else {

                $carousel.trigger('play.owl.autoplay', [3500]);

            }

            updatePauseButton();

        });

        updatePauseButton();

    });

})(jQuery);