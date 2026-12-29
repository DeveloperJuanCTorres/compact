document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('checkoutForm');
    const button = document.getElementById('btnCulqi');
    const config = window.CompactCheckoutConfig;

    if (!form || !button) return;

    document.body.classList.add('cp-checkout-active');

    let processing = false;
    let paymentUncertain = false;

    const submittedTokens = new Set();

    /* ====================================
       TIPO DE CLIENTE
    ==================================== */

    function mostrarCampos() {

        const tipo = form.querySelector(
            'input[name="tipo_cliente"]:checked'
        ).value;

        const natural = tipo === 'natural';

        const cliente = document.getElementById('campo_cliente');
        const empresa = document.getElementById('campo_empresa');

        cliente.hidden = !natural;
        empresa.hidden = natural;

        cliente.querySelectorAll('input').forEach(input => {

            input.disabled = !natural;
            input.required = natural;

        });

        empresa.querySelectorAll('input').forEach(input => {

            input.disabled = natural;
            input.required = !natural;

        });

    }

    form.querySelectorAll('input[name="tipo_cliente"]')
        .forEach(input => {

            input.addEventListener('change', mostrarCampos);

        });

    mostrarCampos();

    const phone = document.getElementById('telefono');

    if (phone) phone.required = true;

    /* ====================================
       CONFIGURACIÓN CULQI EXISTENTE
    ==================================== */

    if (!window.Culqi || !config?.publicKey) {

        button.disabled = true;

        button.textContent = 'Pago no disponible';

        console.error('No se pudo inicializar Culqi.');

        return;

    }

    Culqi.publicKey = config.publicKey;

    Culqi.settings(config.settings);

    Culqi.options({

        lang: 'es',

        installments: true,

        paymentMethods: {
            tarjeta: true,
            yape: true,
            bancaMovil: true,
            agente: true,
            billetera: true,
            cuotealo: true
        }

    });

    button.disabled = false;

    /* ====================================
       VALIDAR ANTES DE ABRIR CULQI
    ==================================== */

    form.addEventListener('submit', function (event) {

        event.preventDefault();

        if (processing || paymentUncertain) return;

        if (!form.reportValidity()) return;

        Culqi.open();

    });

    /* ====================================
       PROCESAR TOKEN DE PAGO
    ==================================== */

    window.culqi = async function () {

        if (!Culqi.token) {

            if (Culqi.error) {

                Swal.fire({
                    icon: 'error',
                    title: 'No se pudo continuar',
                    text: Culqi.error.user_message ||
                        'Verifica los datos de pago.',
                    confirmButtonColor: '#f5820b'
                });

            }

            return;
        }

        const paymentToken = Culqi.token.id;

        if (
            processing ||
            paymentUncertain ||
            !paymentToken ||
            submittedTokens.has(paymentToken)
        ) return;

        if (!form.reportValidity()) {

            Culqi.close();

            return;

        }

        processing = true;

        submittedTokens.add(paymentToken);

        button.disabled = true;

        const originalButton = button.innerHTML;

        button.innerHTML = `
            <i class="fas fa-spinner fa-spin"></i>
            Procesando...
        `;

        function value(id) {

            const element = document.getElementById(id);

            return element && !element.disabled
                ? element.value
                : '';

        }

        const payload = {

            _token: form.querySelector('[name="_token"]').value,

            token: paymentToken,

            tipo_cliente: form.querySelector(
                '[name="tipo_cliente"]:checked'
            ).value,

            nombre: value('nombre'),

            apellidos: value('apellidos'),

            empresa: value('company'),

            ruc: value('ruc'),

            telefono: value('telefono'),

            email: value('email'),

            direccion: value('direccion'),

            departamento: value('departamento'),

            provincia: value('provincia'),

            distrito: value('distrito'),

            acepta_terminos: 1

        };

        Culqi.close();

        Swal.fire({

            title: 'Procesando pago...',

            text: 'No cierres ni actualices esta página.',

            allowOutsideClick: false,

            allowEscapeKey: false,

            showConfirmButton: false,

            didOpen: () => Swal.showLoading()

        });

        try {

            const response = await fetch(form.action, {

                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': payload._token
                },

                body: JSON.stringify(payload)

            });

            const data = await response.json();

            Swal.close();

            if (
                !response.ok ||
                data.success === false ||
                data.status === false
            ) {

                throw new Error(
                    data.msg ||
                    data.message ||
                    'No se pudo confirmar el pago.'
                );

            }

            // Confirmación explícita del servidor.

            const confirmed =
                data.success === true ||
                data.status === true ||
                data.status === 'success';

            paymentUncertain = true;

            if (confirmed) {

                await Swal.fire({

                    icon: 'success',

                    title: '¡Pedido realizado!',

                    text: data.msg ||
                        'La operación fue confirmada por el servidor.',

                    confirmButtonText: 'Entendido',

                    confirmButtonColor: '#f5820b'

                });

                window.location.href = config.homeUrl;

            } else {

                // Compatibilidad con respuestas antiguas
                // que devuelven únicamente un mensaje.

                await Swal.fire({

                    icon: 'info',

                    title: 'Respuesta de la operación',

                    text: data.msg ||
                        'Consulta el estado de tu pedido antes de volver a pagar.',

                    confirmButtonText: 'Entendido',

                    confirmButtonColor: '#f5820b'

                });

            }

        } catch (error) {

            paymentUncertain = true;

            Swal.close();

            Swal.fire({

                icon: 'warning',

                title: 'No pudimos confirmar la operación',

                text: error.message +
                    ' Verifica el estado del pago antes de realizar otro intento.',

                confirmButtonColor: '#f5820b'

            });

        } finally {

            processing = false;

            button.innerHTML = originalButton;

            button.disabled = paymentUncertain;

        }

    };

});