@extends('auth.compact-layout')

@section('title', 'Crear cuenta')

@section('auth_form')
    <div class="cau-form-heading">
        <div class="cau-heading-icon"><i class="fas fa-user-plus" aria-hidden="true"></i></div>
        <h1 id="cau-title">Crea tu cuenta</h1>
        <p>Regístrate para comprar en Compact Seguridad.</p>
    </div>

    @error('registration')
        <div class="cau-alert cau-alert-error" role="alert">{{ $message }}</div>
    @enderror

    <form method="POST" action="{{ route('register') }}" class="cau-form">
        @csrf

        <div class="cau-field">
            <label for="name">Nombres y apellidos</label>
            <div class="cau-input-wrap">
                <i class="far fa-user" aria-hidden="true"></i>
                <input id="name" name="name" type="text" placeholder="Tu nombre completo" value="{{ old('name') }}"
                    maxlength="255" required autocomplete="name"
                    class="@error('name') cau-invalid @enderror"
                    @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
            </div>
            @error('name')
                <p id="name-error" class="cau-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="cau-field">
            <label for="email">Correo electrónico</label>
            <div class="cau-input-wrap">
                <i class="far fa-envelope" aria-hidden="true"></i>
                <input id="email" name="email" type="email" placeholder="correo@ejemplo.com" value="{{ old('email') }}"
                    maxlength="255" required autocomplete="email"
                    class="@error('email') cau-invalid @enderror"
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            </div>
            @error('email')
                <p id="email-error" class="cau-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="cau-field">
            <label for="password">Contraseña</label>
            <div class="cau-input-wrap cau-password">
                <i class="fas fa-lock" aria-hidden="true"></i>
                <input id="password" name="password" type="password" placeholder="Crea una contraseña"
                    required minlength="8" autocomplete="new-password"
                    class="@error('password') cau-invalid @enderror"
                    aria-describedby="password-hint{{ $errors->has('password') ? ' password-error' : '' }}"
                    @error('password') aria-invalid="true" @enderror>
                <button type="button" class="cau-toggle" data-cau-toggle="password" aria-controls="password"
                    aria-pressed="false" aria-label="Mostrar contraseña" hidden>
                    <i class="far fa-eye" aria-hidden="true"></i><span>Mostrar</span>
                </button>
            </div>
            <p class="cau-hint" id="password-hint">Utiliza al menos 8 caracteres.</p>
            @error('password')
                <p id="password-error" class="cau-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="cau-field">
            <label for="password_confirmation">Confirmar contraseña</label>
            <div class="cau-input-wrap cau-password">
                <i class="fas fa-lock" aria-hidden="true"></i>
                <input id="password_confirmation" name="password_confirmation" type="password"
                    placeholder="Repite tu contraseña" required minlength="8" autocomplete="new-password">
                <button type="button" class="cau-toggle" data-cau-toggle="password_confirmation" aria-controls="password_confirmation"
                    aria-pressed="false" aria-label="Mostrar confirmación de contraseña" hidden>
                    <i class="far fa-eye" aria-hidden="true"></i><span>Mostrar</span>
                </button>
            </div>
        </div>

        <div class="cau-terms">
            <label class="cau-check" for="terms">
                <input type="checkbox" id="terms" name="terms" value="1" required {{ old('terms') ? 'checked' : '' }}
                    @error('terms') aria-invalid="true" aria-describedby="terms-error" @enderror>
                <span>Acepto los <a href="{{ route('terminos') }}" target="_blank" rel="noopener noreferrer">términos y condiciones</a>.</span>
            </label>
            @error('terms')
                <p id="terms-error" class="cau-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="cau-primary">
            Crear mi cuenta <i class="fas fa-arrow-right" aria-hidden="true"></i>
        </button>
    </form>

    <div class="cau-switch">
        <span>¿Ya tienes una cuenta?</span>
        <a href="{{ route('login') }}" class="cau-secondary">Iniciar sesión</a>
    </div>
@endsection
