(function () {
    'use strict';

    function init() {
        const form = document.getElementById('compactClaimForm');
        if (!form) return;

        const submit = document.getElementById('cclSubmit');
        const newClaim = document.getElementById('cclNewClaim');
        const status = document.getElementById('cclStatus');
        const minor = document.getElementById('menor_edad');
        const representative = document.getElementById('cclRepresentative');
        const typeDoc = document.getElementById('tipo_doc');
        const numberDoc = document.getElementById('numero_doc');
        const phone = form.querySelector('#telefono');
        let sending = false;
        let completed = false;

        const value = id => {
            const field = form.querySelector('#' + id);
            return field ? String(field.value || '').trim() : '';
        };
        const checked = name => form.querySelector('input[name="' + name + '"]:checked')?.value || '';

        function showStatus(kind, message) {
            status.className = 'ccl-status' + (kind ? ' is-' + kind : '');
            status.textContent = message;
            status.hidden = false;
            status.focus();
        }

        function syncDocument() {
            if (typeDoc.value === 'DNI') {
                numberDoc.setAttribute('inputmode', 'numeric');
                numberDoc.setAttribute('pattern', '[0-9]{8}');
                numberDoc.setAttribute('title', 'Ingresa los 8 dígitos del DNI.');
                numberDoc.maxLength = 8;
            } else {
                numberDoc.setAttribute('inputmode', 'text');
                numberDoc.removeAttribute('pattern');
                numberDoc.removeAttribute('title');
                numberDoc.maxLength = 30;
            }
        }

        function syncRepresentative() {
            representative.hidden = !minor.checked;
            representative.querySelectorAll('input').forEach(input => {
                input.disabled = !minor.checked;
                input.required = minor.checked;
            });
        }

        function syncBirthDate() {
            const date = value('fecha_nac');
            if (!date) return;
            // Compare YYYY-MM-DD in Peru, including the birthday.
            const parts = new Intl.DateTimeFormat('en-CA', {
                timeZone: 'America/Lima', year: 'numeric', month: '2-digit', day: '2-digit'
            }).formatToParts(new Date());
            const today = Object.fromEntries(parts.map(p => [p.type, p.value]));
            const cutoff = String(Number(today.year) - 18) + '-' + today.month + '-' + today.day;
            if (date > cutoff) {
                minor.checked = true;
                syncRepresentative();
            }
        }

        typeDoc.addEventListener('change', syncDocument);
        minor.addEventListener('change', syncRepresentative);
        form.querySelector('#fecha_nac').addEventListener('change', syncBirthDate);
        if (phone) phone.required = true;
        syncDocument();
        syncRepresentative();

        if (!phone) {
            showStatus('error', 'No se pudo inicializar el teléfono de contacto. Comunícate con el administrador.');
            return;
        }
        submit.disabled = false;

        function payload() {
            return {
                _token: form.querySelector('[name="_token"]').value,
                fechanac: value('fecha_nac'),
                tipodoc: value('tipo_doc'),
                numerodoc: value('numero_doc'),
                nombres: value('nombres'),
                apellidopat: value('apellido_pat'),
                apellidomat: value('apellido_mat'),
                email: value('email'),
                telefono: value('telefono'),
                departamento: value('departamento'),
                provincia: value('provincia'),
                distrito: value('distrito'),
                direccion: value('direccion'),
                ordencompra: value('orden_compra'),
                monto: value('monto'),
                reclamo: value('reclamo'),
                pedido: value('pedido'),
                // New fields: must be validated and stored by correoReclamo.
                tipo_reclamo: checked('tipo_reclamo'),
                tipo_bien: checked('tipo_bien'),
                descripcion_bien: value('descripcion_bien'),
                menor_edad: minor.checked ? '1' : '0',
                representante: minor.checked ? value('representante') : '',
                representante_doc: minor.checked ? value('representante_doc') : ''
            };
        }

        form.addEventListener('submit', async event => {
            event.preventDefault();
            if (sending || completed) return;
            syncBirthDate();
            if (!form.reportValidity()) return;
            const data = payload();

            // Disallow whitespace-only entries, without stripping legitimate punctuation.
            const required = [
                ['nombres', 'nombres'], ['apellido_pat', 'apellidopat'],
                ['numero_doc', 'numerodoc'], ['email', 'email'],
                ['telefono', 'telefono'], ['direccion', 'direccion'],
                ['descripcion_bien', 'descripcion_bien'], ['reclamo', 'reclamo'],
                ['pedido', 'pedido']
            ];
            if (minor.checked) required.push(['representante','representante'], ['representante_doc','representante_doc']);
            for (const [id, key] of required) {
                if (!data[key]) {
                    const field = form.querySelector('#' + id);
                    field.focus();
                    showStatus('error', 'Completa los campos obligatorios antes de enviar.');
                    field.focus();
                    return;
                }
            }

            sending = true;
            submit.disabled = true;
            const original = submit.innerHTML;
            submit.innerHTML = '<i class="fas fa-spinner fa-spin" aria-hidden="true"></i> Enviando...';
            status.hidden = true;
            form.setAttribute('aria-busy', 'true');

            try {
                const body = new URLSearchParams(data);
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': data._token
                    },
                    body
                });

                let result;
                try {
                    result = await response.json();
                } catch (_) {
                    throw new Error('No se pudo confirmar si el servidor recibió la solicitud. Verifica su estado antes de volver a enviarla.');
                }

                if (response.status === 422) {
                    const errors = Object.values(result.errors || {}).flat().filter(v => typeof v === 'string');
                    showStatus('error', errors.length ? errors.join('\n') : 'Revisa los datos ingresados.');
                    return;
                }

                if (response.status === 419) {
                    showStatus('error', 'La sesión ha vencido. Guarda tus datos antes de actualizar la página.');
                    return;
                }

                if (!response.ok) {
                    throw new Error('No se pudo confirmar la recepción. Verifica el estado de tu solicitud antes de reenviarla.');
                }

                const success = result.status === true || result.status === 1 ||
                    result.status === '1' || result.status === 'true';

                if (!success) {
                    showStatus('error', typeof result.msg === 'string' ? result.msg : 'El servidor no confirmó el envío.');
                    return;
                }

                completed = true;
                // Keep the form visible, unedited and without inventing a receipt or ticket number.
                form.querySelectorAll('input:not([type="hidden"]), select, textarea').forEach(field => {
                    field.disabled = true;
                });
                showStatus('success', 'Solicitud enviada. ' + (
                    typeof result.msg === 'string' ? result.msg : 'El servidor confirmó el envío.'
                ));
                newClaim.hidden = false;
                submit.hidden = true;

            } catch (error) {
                showStatus('error', error.message === 'Failed to fetch'
                    ? 'No se pudo confirmar si la solicitud fue recibida. Verifica su estado antes de reenviar.'
                    : error.message);
            } finally {
                sending = false;
                form.removeAttribute('aria-busy');
                submit.innerHTML = original;
                submit.disabled = completed;
            }
        });

        newClaim.addEventListener('click', () => {
            // Fresh page resets dependent ubigeo and international phone widgets.
            window.location.reload();
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
