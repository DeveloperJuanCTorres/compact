@extends('auth.compact-layout')

@section('title', 'Recuperar contraseña')

@section('auth_form')
    <div class="cau-form-heading">
        <div class="cau-heading-icon"><i class="fas fa-key" aria-hidden="true"></i></div>
        <h1 id="cau-title">Recupera tu contraseña</h1>
        <p>Ingresa el correo asociado a tu cuenta para solicitar un enlace de recuperación.</p>
    </div>

    <form method="POST" action="{{ route('password.email') }}" class="cau-form">
        @csrf
        <div class="cau-field">
            <label for="email">Correo electrónico</label>
            <div class="cau-input-wrap">
                <i class="far fa-envelope" aria-hidden="true"></i>
                <input id="email" name="email" type="email" placeholder="correo@ejemplo.com" value="{{ old('email') }}"
                    required autocomplete="email" class="@error('email') cau-invalid @enderror"
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            </div>
            @error('email')
                <p id="email-error" class="cau-error" role="alert">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit" class="cau-primary">Enviar enlace <i class="fas fa-arrow-right" aria-hidden="true"></i></button>
    </form>

    <div class="cau-switch">
        <a href="{{ route('login') }}" class="cau-secondary"><i class="fas fa-arrow-left" aria-hidden="true"></i> Volver a iniciar sesión</a>
    </div>
@endsection
