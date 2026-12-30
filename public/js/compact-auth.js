/* Compact Seguridad — visibilidad de contraseña, sin modificar el envío de Laravel. */
(function () {
    'use strict';
    function init() {
        document.querySelectorAll('.compact-auth [data-cau-toggle]').forEach(function (button) {
            var field = document.getElementById(button.dataset.cauToggle);
            if (!field || field.type !== 'password') return;
            var text = button.querySelector('span');
            var icon = button.querySelector('i');
            button.hidden = false;
            button.addEventListener('click', function () {
                var visible = field.type === 'password';
                field.type = visible ? 'text' : 'password';
                button.setAttribute('aria-pressed', String(visible));
                button.setAttribute('aria-label', visible ? 'Ocultar contraseña' : 'Mostrar contraseña');
                if (text) text.textContent = visible ? 'Ocultar' : 'Mostrar';
                if (icon) {
                    icon.classList.toggle('fa-eye', !visible);
                    icon.classList.toggle('fa-eye-slash', visible);
                }
            });
        });
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
