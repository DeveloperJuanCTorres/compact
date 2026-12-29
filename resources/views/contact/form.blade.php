<div class="cc-form-card">

    <header class="cc-section-header">

        <span class="cc-eyebrow">
            <i class="far fa-paper-plane"></i>
            Contacto comercial
        </span>

        <h2>Envíanos un mensaje</h2>

        <p>
            Completa el siguiente formulario y nuestro equipo
            se pondrá en contacto contigo.
        </p>

    </header>

    <form id="contactForm"
          method="POST"
          action="{{ route('contact.send') }}"
          enctype="multipart/form-data">

        @csrf

        <div class="cc-form-grid">

            {{-- Nombre --}}
            <div class="cc-field">

                <label for="name">
                    Nombre completo <span>*</span>
                </label>

                <div class="cc-input-wrap">

                    <i class="far fa-user"></i>

                    <input type="text"
                           name="name"
                           id="name"
                           placeholder="Ingresa tu nombre"
                           autocomplete="name"
                           required>

                </div>

            </div>

            {{-- Correo --}}
            <div class="cc-field">

                <label for="email">
                    Correo electrónico <span>*</span>
                </label>

                <div class="cc-input-wrap">

                    <i class="far fa-envelope"></i>

                    <input type="email"
                           name="email"
                           id="email"
                           placeholder="correo@empresa.com"
                           autocomplete="email"
                           required>

                </div>

            </div>

            {{-- Asunto --}}
            <div class="cc-field cc-field-full">

                <label for="subject">
                    Asunto <span>*</span>
                </label>

                <div class="cc-input-wrap">

                    <i class="far fa-file-alt"></i>

                    <input type="text"
                           name="subject"
                           id="subject"
                           placeholder="Ej. Solicitud de cotización"
                           required>

                </div>

            </div>

            {{-- Mensaje --}}
            <div class="cc-field cc-field-full">

                <label for="mensaje">
                    ¿Cómo podemos ayudarte? <span>*</span>
                </label>

                <textarea name="mensaje"
                          id="mensaje"
                          rows="6"
                          placeholder="Cuéntanos qué productos necesitas o cómo podemos ayudarte con tu proyecto..."
                          required></textarea>

            </div>

            {{-- Archivo adjunto --}}
            <div class="cc-field cc-field-full">

                <label for="file">
                    Archivo adjunto
                    <small>(Opcional)</small>
                </label>

                <div class="cc-upload" id="ccDropzone">

                    <input type="file"
                           name="file"
                           id="file"
                           class="cc-file-input"
                           aria-describedby="cc-file-help">

                    <label for="file" class="cc-upload-label">

                        <div class="cc-upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>

                        <strong>
                            Haz clic para adjuntar un archivo
                        </strong>

                        <span id="cc-file-help">
                            O arrastra tu archivo hasta aquí
                        </span>

                    </label>

                </div>

                <div class="cc-file-preview"
                     id="file-preview"
                     hidden>

                    <i class="far fa-file-alt"></i>

                    <span id="ccFileName"></span>

                    <button type="button"
                            id="ccRemoveFile"
                            aria-label="Eliminar archivo adjunto">

                        <i class="fas fa-times"></i>

                    </button>

                </div>

            </div>

        </div>

        <div class="cc-form-footer">

            <p>
                <i class="fas fa-lock"></i>
                Tus datos serán utilizados para atender tu consulta.
            </p>

            <button type="submit"
                    class="cc-button"
                    id="ccSubmit">

                Enviar mensaje
                <i class="far fa-paper-plane"></i>

            </button>

        </div>

    </form>

</div>