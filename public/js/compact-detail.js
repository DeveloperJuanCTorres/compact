(function () {
    'use strict';

    function init() {
        const root = document.getElementById('compactProductDetail');
        const config = window.CompactDetailGallery;
        if (!root || !config) return;

        const main = root.querySelector('#cpdMainImage');
        const thumbs = root.querySelector('#cpdThumbnails');
        const counter = root.querySelector('#cpdImageCounter');
        const dialog = root.querySelector('#cpdZoomDialog');
        const zoomImage = root.querySelector('#cpdZoomImage');
        const zoomPhoto = root.querySelector('#cpdDialogPhoto');
        const zoomToggle = root.querySelector('#cpdZoomToggle');
        let images = normalize(config.initial);
        let current = 0;

        function normalize(list) {
            const valid = Array.isArray(list)
                ? list.filter(url => typeof url === 'string' && url.trim())
                : [];
            return valid.length ? valid : [config.fallback];
        }

        function setImage(img, url) {
            img.onerror = function () {
                img.onerror = null;
                if (url !== config.fallback) img.src = config.fallback;
            };
            img.src = url;
        }

        function resetZoom() {
            zoomPhoto.classList.remove('is-zoomed');
            zoomPhoto.scrollTop = 0;
            zoomPhoto.scrollLeft = 0;
            zoomToggle.setAttribute('aria-pressed', 'false');
        }

        function renderThumbnails() {
            thumbs.replaceChildren();
            images.forEach((url, index) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'cpd-thumb';
                button.dataset.cpdIndex = String(index);
                button.setAttribute('aria-label', 'Ver imagen ' + (index + 1));
                const img = document.createElement('img');
                img.alt = '';
                img.loading = 'lazy';
                setImage(img, url);
                button.appendChild(img);
                thumbs.appendChild(button);
            });
        }

        function showImage(index) {
            current = (index + images.length) % images.length;
            setImage(main, images[current]);
            if (dialog.open) setImage(zoomImage, images[current]);
            resetZoom();
            counter.textContent = (current + 1) + ' / ' + images.length;
            thumbs.querySelectorAll('[data-cpd-index]').forEach(button => {
                const selected = Number(button.dataset.cpdIndex) === current;
                button.classList.toggle('is-active', selected);
                button.setAttribute('aria-pressed', String(selected));
            });
            root.querySelectorAll('[data-cpd-slide]').forEach(button => {
                button.disabled = images.length < 2;
            });
        }

        function switchGallery(colorId) {
            const colorImages = config.colors && config.colors[String(colorId)];
            images = normalize(Array.isArray(colorImages) && colorImages.length
                ? colorImages : config.general);
            renderThumbnails();
            showImage(0);
            thumbs.scrollLeft = 0;
        }

        root.addEventListener('click', event => {
            const thumb = event.target.closest('[data-cpd-index]');
            const slide = event.target.closest('[data-cpd-slide]');
            if (thumb) showImage(Number(thumb.dataset.cpdIndex));
            if (slide && !slide.disabled) showImage(current + Number(slide.dataset.cpdSlide));
        });

        root.querySelectorAll('input[name="color_id"]').forEach(input => {
            input.addEventListener('change', () => {
                const label = root.querySelector('#cpdColorName');
                if (label) label.textContent = input.dataset.name;
                switchGallery(input.value);
            });
        });

        root.querySelectorAll('input[name="size_id"]').forEach(input => {
            input.addEventListener('change', () => {
                const label = root.querySelector('#cpdSizeName');
                if (label) label.textContent = input.dataset.name;
            });
        });

        function openZoom() {
            if (typeof dialog.showModal !== 'function') {
                window.open(main.src, '_blank', 'noopener,noreferrer');
                return;
            }
            if (dialog.open) return;
            setImage(zoomImage, images[current]);
            resetZoom();
            dialog.showModal();
        }

        root.querySelector('#cpdOpenZoom').addEventListener('click', openZoom);
        root.querySelector('#cpdPhoto').addEventListener('click', openZoom);
        dialog.querySelector('[data-cpd-dialog-close]').addEventListener('click', () => dialog.close());
        dialog.addEventListener('click', event => {
            if (event.target === dialog) dialog.close();
        });
        dialog.addEventListener('close', () => {
            resetZoom();
            root.querySelector('#cpdOpenZoom').focus();
        });
        dialog.addEventListener('keydown', event => {
            if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
                event.preventDefault();
                showImage(current + (event.key === 'ArrowLeft' ? -1 : 1));
            }
        });
        zoomToggle.addEventListener('click', () => {
            const zoomed = zoomPhoto.classList.toggle('is-zoomed');
            zoomToggle.setAttribute('aria-pressed', String(zoomed));
            if (!zoomed) resetZoom();
        });

        const qty = root.querySelector('#qty');
        const purchase = root.querySelector('[data-cpd-purchase]');
        const qtyButtons = purchase.querySelectorAll('[data-cpd-qty]');

        function syncQuantity() {
            const max = Math.max(1, Number(qty.max) || 1);
            let amount = Number(qty.value);
            if (!Number.isInteger(amount)) amount = 1;
            amount = Math.min(max, Math.max(1, amount));
            qty.value = String(amount);
            qtyButtons.forEach(button => {
                button.disabled = qty.disabled || (
                    Number(button.dataset.cpdQty) < 0 ? amount <= 1 : amount >= max
                );
            });
        }
        qtyButtons.forEach(button => {
            button.addEventListener('click', () => {
                if (qty.disabled) return;
                qty.value = String((Number(qty.value) || 1) + Number(button.dataset.cpdQty));
                syncQuantity();
            });
        });
        qty.addEventListener('change', syncQuantity);
        syncQuantity();

        root.querySelector('#cpdShare').addEventListener('click', async () => {
            const status = root.querySelector('#cpdShareStatus');
            const url = window.location.href;
            try {
                if (navigator.share) {
                    await navigator.share({ title: config.name, url });
                    status.textContent = 'Enlace compartido.';
                } else if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(url);
                    status.textContent = 'Enlace copiado.';
                } else {
                    window.prompt('Copia este enlace:', url);
                }
            } catch (error) {
                if (error.name !== 'AbortError') window.prompt('Copia este enlace:', url);
            }
        });

        root.querySelectorAll('[data-cpd-choose-url]').forEach(card => {
            const button = card.querySelector('.addcart');
            if (!button) return;
            const label = card.dataset.cpdChooseLabel;
            button.textContent = label;
            button.setAttribute('aria-label', label);
        });

        renderThumbnails();
        showImage(0);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
