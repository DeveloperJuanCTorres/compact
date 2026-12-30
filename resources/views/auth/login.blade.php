@extends('auth.compact-layout')

@section('title', 'Iniciar sesión')

@section('auth_form')
    <div class="cau-form-heading">
        <div class="cau-heading-icon"><i class="far fa-user" aria-hidden="true"></i></div>
        <h1 id="cau-title">Bienvenido de nuevo</h1>
        <p>Inicia sesión con tu cuenta de Compact Seguridad.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="cau-form">
        @csrf

        <div class="cau-field">
            <label for="email">Correo electrónico</label>
            <div class="cau-input-wrap">
                <i class="far fa-envelope" aria-hidden="true"></i>
                <input id="email" name="email" type="email" placeholder="correo@ejemplo.com"
                    value="{{ old('email') }}" required autocomplete="email"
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
                <input id="password" name="password" type="password" placeholder="Ingresa tu contraseña"
                    required autocomplete="current-password"
                    class="@error('password') cau-invalid @enderror"
                    @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                <button type="button" class="cau-toggle" data-cau-toggle="password" aria-controls="password"
                    aria-pressed="false" aria-label="Mostrar contraseña" hidden>
                    <i class="far fa-eye" aria-hidden="true"></i><span>Mostrar</span>
                </button>
            </div>
            @error('password')
                <p id="password-error" class="cau-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="cau-options">
            <label class="cau-check" for="remember">
                <input id="remember" name="remember" type="checkbox" value="1" {{ old('remember') ? 'checked' : '' }}>
                <span>Recordarme</span>
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="cau-text-link">¿Olvidaste tu contraseña?</a>
            @endif
        </div>

        <button type="submit" class="cau-primary">
            Iniciar sesión <i class="fas fa-arrow-right" aria-hidden="true"></i>
        </button>
    </form>

    @if (Route::has('register'))
        <div class="cau-switch">
            <span>¿Aún no tienes una cuenta?</span>
            <a href="{{ route('register') }}" class="cau-secondary">Crear mi cuenta</a>
        </div>
    @endif
@endsection
