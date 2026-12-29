/* ==========================================
   COMPACT CONTACT PREMIUM
   Grupo TyG Ingenieros
   Version 1.0.0
========================================== */

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('contactForm');
    const fileInput = document.getElementById('file');
    const filePreview = document.getElementById('file-preview');
    const fileName = document.getElementById('ccFileName');
    const removeFile = document.getElementById('ccRemoveFile');
    const dropzone = document.getElementById('ccDropzone');
    const submitButton = document.getElementById('ccSubmit');

    if (!form) return;

    let sending = false;

    /* ======================================
       ARCHIVO ADJUNTO
    ====================================== */

    function updateFilePreview() {

        const file = fileInput.files[0];

        if (file) {

            fileName.textContent = file.name;
            filePreview.hidden = false;

        } else {

            fileName.textContent = '';
            filePreview.hidden = true;

        }

    }

    fileInput.addEventListener('change', updateFilePreview);

    removeFile.addEventListener('click', function () {

        fileInput.value = '';
        updateFilePreview();

    });

    /* ======================================
       DRAG AND DROP
    ====================================== */

    ['dragenter', 'dragover'].forEach(function (eventName) {

        dropzone.addEventListener(eventName, function (event) {

            event.preventDefault();
            event.stopPropagation();

            dropzone.classList.add('is-dragover');

        });

    });

    ['dragleave', 'drop'].forEach(function (eventName) {

        dropzone.addEventListener(eventName, function (event) {

            event.preventDefault();
            event.stopPropagation();

            dropzone.classList.remove('is-dragover');

        });

    });

    dropzone.addEventListener('drop', function (event) {

        const files = event.dataTransfer.files;

        if (!files.length) return;

        try {

            const transfer = new DataTransfer();

            transfer.items.add(files[0]);

            fileInput.files = transfer.files;

            updateFilePreview();

        } catch (error) {

            Swal.fire({
                icon: 'info',
                title: 'Selecciona tu archivo',
                text: 'Utiliza el selector de archivos de tu dispositivo.'
            });

        }

    });

    /* ======================================
       NOTIFICACIONES
    ====================================== */

    function showToast(icon, message) {

        Swal.fire({

            toast: true,
            position: 'top-end',
            icon: icon,
            titleText: message,
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,

            didOpen: function (toast) {

                toast.addEventListener(
                    'mouseenter',
                    Swal.stopTimer
                );

                toast.addEventListener(
                    'mouseleave',
                    Swal.resumeTimer
                );

            }

        });

    }

    /* ======================================
       ENVÍO DEL FORMULARIO
    ====================================== */

    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        if (sending) return;

        if (!form.checkValidity()) {

            form.reportValidity();
            return;

        }

        sending = true;

        const originalButton = submitButton.innerHTML;
        const formData = new FormData(form);

        submitButton.disabled = true;

        submitButton.innerHTML = `
            <i class="fas fa-spinner fa-spin"></i>
            Enviando mensaje...
        `;

        Swal.fire({

            title: 'Enviando mensaje',
            text: 'Por favor, espera un momento.',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,

            didOpen: function () {
                Swal.showLoading();
            }

        });

        try {

            const response = await fetch(form.action, {

                method: 'POST',

                body: formData,

                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN':
                        form.querySelector('[name="_token"]').value
                }

            });

            const contentType =
                response.headers.get('content-type') || '';

            if (!contentType.includes('application/json')) {

                throw new Error(
                    'El servidor devolvió una respuesta inesperada.'
                );

            }

            const data = await response.json();

            Swal.close();

            /* Errores de validación Laravel */

            if (response.status === 422) {

                const errors = Object.values(
                    data.errors || {}
                ).flat();

                Swal.fire({

                    icon: 'warning',
                    title: 'Revisa tu información',

                    text: errors.join('\n') ||
                          data.message ||
                          'Verifica los campos del formulario.',

                    confirmButtonColor: '#f5820b'

                });

                return;

            }

            /* Sesión vencida */

            if (response.status === 419) {

                Swal.fire({

                    icon: 'warning',
                    title: 'Sesión expirada',
                    text: 'Actualiza la página antes de volver a enviar el formulario.',
                    confirmButtonColor: '#f5820b'

                });

                return;

            }

            /* Error del servidor */

            if (!response.ok) {

                throw new Error(
                    data.msg ||
                    data.message ||
                    'No se pudo enviar el mensaje.'
                );

            }

            /* Envío correcto */

            if (data.status === true || data.status === 1) {

                Swal.fire({

                    icon: 'success',
                    title: '¡Mensaje enviado!',

                    text: data.msg ||
                          'Gracias por comunicarte con Compact Seguridad.',

                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#f5820b'

                });

                form.reset();

                updateFilePreview();

            } else {

                showToast(

                    'error',

                    data.msg ||
                    'No se pudo enviar el mensaje. Inténtalo nuevamente.'

                );

            }

        } catch (error) {

            Swal.close();

            showToast(
                'error',
                'Hubo un problema al enviar tu mensaje. Inténtalo nuevamente.'
            );

            console.error('[COMPACT CONTACT]', error);

        } finally {

            sending = false;

            submitButton.disabled = false;

            submitButton.innerHTML = originalButton;

        }

    });

});