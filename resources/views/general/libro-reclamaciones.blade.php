@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/compact-navbar.css') }}?v=1.0.0">
    <link rel="stylesheet" href="{{ asset('css/compact-footer.css') }}?v=2.0">
    <link rel="stylesheet" href="{{ asset('css/compact-layout.css') }}?v=1.0.0">
    <link rel="stylesheet" href="{{ asset('css/compact-claims.css') }}?v=1.0.0">
@endpush

@section('content')
    @include('general.navbar-premium')

    <main class="compact-claims" id="compactClaims">
        <section class="ccl-hero">
            <div class="ccl-container">
                <nav class="ccl-breadcrumb" aria-label="Ruta de navegación">
                    <a href="{{ url('/') }}">Inicio</a>
                    <i class="fas fa-chevron-right" aria-hidden="true"></i>
                    <span aria-current="page">Libro de reclamaciones</span>
                </nav>
                <div class="ccl-hero-content">
                    <div>
                        <h1>Libro de <span>reclamaciones.</span></h1>
                        <p>Presenta una queja o reclamo sobre nuestros productos, servicios o atención.</p>
                    </div>
                    <div class="ccl-hero-icon" aria-hidden="true">
                        <i class="fas fa-book-open"></i>
                    </div>
                </div>
            </div>
        </section>

        <div class="ccl-container ccl-main">
            <div class="ccl-layout">
                <form id="compactClaimForm" class="ccl-form" method="POST" action="{{ url('/reclamo') }}">
                    @csrf

                    <div class="ccl-form-intro">
                        <h2>Hoja de reclamación</h2>
                        <p>Los campos marcados con <span class="ccl-required">*</span> son obligatorios.</p>
                    </div>

                    {{-- Datos del consumidor: se conservan los identificadores originales. --}}
                    <section class="ccl-card" aria-labelledby="ccl-person-heading">
                        <header class="ccl-section-heading">
                            <div class="ccl-section-icon"><i class="far fa-user" aria-hidden="true"></i></div>
                            <div>
                                <h3 id="ccl-person-heading">1. Datos del consumidor</h3>
                                <p>Información de la persona que presenta la solicitud.</p>
                            </div>
                        </header>

                        <div class="ccl-grid">
                            <div class="ccl-field">
                                <label for="tipo_doc">Tipo de documento <span class="ccl-required">*</span></label>
                                <select id="tipo_doc" name="tipodoc" class="form-control" required>
                                    <option value="">Seleccionar</option>
                                    <option value="DNI">DNI</option>
                                    <option value="PASAPORTE">Pasaporte</option>
                                    <option value="CE">Carné de extranjería</option>
                                </select>
                            </div>
                            <div class="ccl-field">
                                <label for="numero_doc">Número de documento <span class="ccl-required">*</span></label>
                                <input id="numero_doc" name="numerodoc" type="text" class="form-control" maxlength="30" required>
                            </div>
                            <div class="ccl-field">
                                <label for="nombres">Nombres <span class="ccl-required">*</span></label>
                                <input id="nombres" name="nombres" type="text" class="form-control" autocomplete="given-name" required>
                            </div>
                            <div class="ccl-field">
                                <label for="apellido_pat">Apellido paterno <span class="ccl-required">*</span></label>
                                <input id="apellido_pat" name="apellidopat" type="text" class="form-control" required>
                            </div>
                            <div class="ccl-field">
                                <label for="apellido_mat">Apellido materno <small>(si corresponde)</small></label>
                                <input id="apellido_mat" name="apellidomat" type="text" class="form-control">
                            </div>
                            <div class="ccl-field">
                                <label for="fecha_nac">Fecha de nacimiento <small>(opcional)</small></label>
                                <input id="fecha_nac" name="fechanac" type="date" class="form-control" max="{{ now('America/Lima')->format('Y-m-d') }}" autocomplete="bday">
                            </div>
                            <div class="ccl-field">
                                <label for="email">Correo electrónico <span class="ccl-required">*</span></label>
                                <input id="email" name="email" type="email" class="form-control" placeholder="correo@ejemplo.com" autocomplete="email" required>
                            </div>
                            <div class="ccl-field">
                                @include('general.phone')
                            </div>
                            <div class="ccl-field ccl-full">
                                <label for="direccion">Dirección <span class="ccl-required">*</span></label>
                                <input id="direccion" name="direccion" type="text" class="form-control" autocomplete="street-address" required>
                            </div>
                            <div class="ccl-field">
                                <label for="departamento">Departamento <span class="ccl-required">*</span></label>
                                <select id="departamento" name="mauticform[departamento]" class="form-control departamento" required>
                                    <option data-id="" value="">Seleccionar departamento</option>
                                </select>
                            </div>
                            <div class="ccl-field">
                                <label for="provincia">Provincia <span class="ccl-required">*</span></label>
                                <select id="provincia" name="mauticform[provincia1]" class="form-control provincia" required>
                                    <option data-id="" value="">Seleccionar provincia</option>
                                </select>
                            </div>
                            <div class="ccl-field">
                                <label for="distrito">Distrito <span class="ccl-required">*</span></label>
                                <select id="distrito" name="mauticform[distrito1]" class="form-control distrito" required>
                                    <option data-id="" value="">Seleccionar distrito</option>
                                </select>
                            </div>
                            <div class="ccl-field ccl-full">
                                <label class="ccl-checkbox">
                                    <input type="checkbox" id="menor_edad" name="menor_edad" value="1">
                                    <span>El consumidor es menor de edad.</span>
                                </label>
                                <div class="ccl-grid ccl-representative" id="cclRepresentative" hidden>
                                    <div class="ccl-field">
                                        <label for="representante">Nombre del padre, madre o representante <span class="ccl-required">*</span></label>
                                        <input id="representante" name="representante" type="text" class="form-control" disabled>
                                    </div>
                                    <div class="ccl-field">
                                        <label for="representante_doc">Documento del representante <span class="ccl-required">*</span></label>
                                        <input id="representante_doc" name="representante_doc" type="text" class="form-control" disabled>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="ccl-card" aria-labelledby="ccl-item-heading">
                        <header class="ccl-section-heading">
                            <div class="ccl-section-icon"><i class="fas fa-box-open" aria-hidden="true"></i></div>
                            <div>
                                <h3 id="ccl-item-heading">2. Identificación del bien o servicio</h3>
                                <p>Describe el producto, servicio o situación relacionada.</p>
                            </div>
                        </header>

                        <fieldset class="ccl-choice-field">
                            <legend>Tipo de bien o servicio <span class="ccl-required">*</span></legend>
                            <div class="ccl-choices ccl-choices-three">
                                <label class="ccl-choice">
                                    <input type="radio" name="tipo_bien" value="producto" required>
                                    <i class="fas fa-box" aria-hidden="true"></i>
                                    <span>Producto</span>
                                </label>
                                <label class="ccl-choice">
                                    <input type="radio" name="tipo_bien" value="servicio">
                                    <i class="fas fa-cogs" aria-hidden="true"></i>
                                    <span>Servicio</span>
                                </label>
                                <label class="ccl-choice">
                                    <input type="radio" name="tipo_bien" value="no_aplica">
                                    <i class="far fa-comment-dots" aria-hidden="true"></i>
                                    <span>No corresponde</span>
                                </label>
                            </div>
                        </fieldset>

                        <div class="ccl-grid">
                            <div class="ccl-field">
                                <label for="orden_compra">Número de pedido o comprobante <small>(si lo tienes)</small></label>
                                <input id="orden_compra" name="ordencompra" type="text" class="form-control" placeholder="Número de referencia">
                            </div>
                            <div class="ccl-field">
                                <label for="monto">Monto reclamado (S/) <small>(si corresponde)</small></label>
                                <input id="monto" name="monto" type="number" class="form-control" min="0" step="0.01" inputmode="decimal" placeholder="0.00">
                            </div>
                            <div class="ccl-field ccl-full">
                                <label for="descripcion_bien">Descripción del bien, servicio o situación <span class="ccl-required">*</span></label>
                                <textarea id="descripcion_bien" name="descripcion_bien" class="form-control" rows="3" required placeholder="Identifica el producto, servicio o atención recibida."></textarea>
                            </div>
                        </div>
                    </section>

                    <section class="ccl-card" aria-labelledby="ccl-claim-heading">
                        <header class="ccl-section-heading">
                            <div class="ccl-section-icon"><i class="far fa-file-alt" aria-hidden="true"></i></div>
                            <div>
                                <h3 id="ccl-claim-heading">3. Detalle y pedido del consumidor</h3>
                                <p>Selecciona el tipo de solicitud y explica lo ocurrido.</p>
                            </div>
                        </header>

                        <fieldset class="ccl-choice-field">
                            <legend>Tipo de solicitud <span class="ccl-required">*</span></legend>
                            <div class="ccl-choices">
                                <label class="ccl-choice">
                                    <input type="radio" name="tipo_reclamo" value="reclamo" required>
                                    <i class="fas fa-file-alt" aria-hidden="true"></i>
                                    <span><strong>Reclamo</strong><small>Disconformidad con un producto o servicio.</small></span>
                                </label>
                                <label class="ccl-choice">
                                    <input type="radio" name="tipo_reclamo" value="queja">
                                    <i class="far fa-comment" aria-hidden="true"></i>
                                    <span><strong>Queja</strong><small>Malestar relacionado con la atención.</small></span>
                                </label>
                            </div>
                        </fieldset>

                        <div class="ccl-grid">
                            <div class="ccl-field ccl-full">
                                <label for="reclamo">Detalle de la queja o reclamo <span class="ccl-required">*</span></label>
                                <textarea id="reclamo" name="reclamo" class="form-control" rows="6" required placeholder="Explica lo ocurrido con el mayor detalle posible."></textarea>
                            </div>
                            <div class="ccl-field ccl-full">
                                <label for="pedido">Pedido concreto del consumidor <span class="ccl-required">*</span></label>
                                <textarea id="pedido" name="pedido" class="form-control" rows="4" required placeholder="Indica qué solución solicitas."></textarea>
                            </div>
                        </div>

                        <p class="ccl-privacy"><i class="fas fa-info-circle" aria-hidden="true"></i> No incluyas contraseñas ni datos completos de tarjetas bancarias.</p>
                    </section>

                    <div class="ccl-submit-panel">
                        <div id="cclStatus" class="ccl-status" role="status" tabindex="-1" hidden></div>
                        <div class="ccl-submit-row">
                            <p>La presentación de una queja o reclamo no tiene costo.</p>
                            <button type="submit" class="ccl-submit" id="cclSubmit" disabled>
                                Enviar solicitud <i class="far fa-paper-plane" aria-hidden="true"></i>
                            </button>
                            <button type="button" class="ccl-new" id="cclNewClaim" hidden>
                                Presentar otra solicitud
                            </button>
                        </div>
                        <noscript><p>Esta versión del formulario requiere JavaScript para realizar el envío.</p></noscript>
                    </div>
                </form>

                <aside class="ccl-sidebar" aria-label="Información del libro de reclamaciones">
                    <section class="ccl-provider">
                        <div class="ccl-side-icon"><i class="fas fa-building" aria-hidden="true"></i></div>
                        <h2>Datos del proveedor</h2>
                        <dl>
                            <dt>Proveedor</dt>
                            <dd>{{ $business->name }}</dd>
                            @if(!empty($business->ruc))
                                <dt>RUC</dt>
                                <dd>{{ $business->ruc }}</dd>
                            @endif
                            @if(!empty($business->address))
                                <dt>Dirección</dt>
                                <dd>{{ $business->address }}</dd>
                            @endif
                            @if(!empty($business->email))
                                <dt>Correo electrónico</dt>
                                <dd><a href="mailto:{{ $business->email }}">{{ $business->email }}</a></dd>
                            @endif
                        </dl>
                    </section>
                    <section class="ccl-help">
                        <div class="ccl-side-icon"><i class="far fa-clock" aria-hidden="true"></i></div>
                        <h2>Plazo de respuesta</h2>
                        <p><strong>15 días hábiles como máximo.</strong> Es el plazo de atención de quejas y reclamos, sin prórroga.</p>
                        <a href="https://consumidor.gob.pe/libro-de-reclamaciones/" target="_blank" rel="noopener noreferrer">
                            Información del Indecopi <i class="fas fa-external-link-alt" aria-hidden="true"></i>
                        </a>
                    </section>
                </aside>
            </div>
        </div>
    </main>

    @include('general.footer')
@endsection

@push('scripts')
    <script src="{{ asset('js/compact-navbar.js') }}?v=1.0.0"></script>
    <script src="{{ asset('js/compact-footer.js') }}?v=2.0"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/compact-claims.js') }}?v=1.0.0"></script>
@endpush
