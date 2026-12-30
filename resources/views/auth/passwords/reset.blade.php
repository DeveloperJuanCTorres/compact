@extends('auth.compact-layout')

@section('title', 'Restablecer contraseña')

@section('auth_form')
    <div class="cau-form-heading">
        <div class="cau-heading-icon"><i class="fas fa-key" aria-hidden="true"></i></div>
        <h1 id="cau-title">Nueva contraseña</h1>
        <p>Establece una contraseña nueva para volver a acceder a tu cuenta.</p>
    </div>

    <form method="POST" action="{{ route('password.update') }}" class="cau-form">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="cau-field">
            <label for="email">Correo electrónico</label>
            <div class="cau-input-wrap">
                <i class="far fa-envelope" aria-hidden="true"></i>
                <input id="email" name="email" type="email" value="{{ old('email', $email ?? '') }}"
                    required autocomplete="email" class="@error('email') cau-invalid @enderror"
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            </div>
            @error('email')
                <p id="email-error" class="cau-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="cau-field">
            <label for="password">Nueva contraseña</label>
            <div class="cau-input-wrap cau-password">
                <i class="fas fa-lock" aria-hidden="true"></i>
                <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password"
                    class="@error('password') cau-invalid @enderror"
                    @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                <button type="button" class="cau-toggle" data-cau-toggle="password" aria-controls="password" aria-label="Mostrar contraseña" aria-pressed="false" hidden>
                    <i class="far fa-eye" aria-hidden="true"></i><span>Mostrar</span>
                </button>
            </div>
            @error('password')
                <p id="password-error" class="cau-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="cau-field">
            <label for="password_confirmation">Confirmar contraseña</label>
            <div class="cau-input-wrap cau-password">
                <i class="fas fa-lock" aria-hidden="true"></i>
                <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password">
                <button type="button" class="cau-toggle" data-cau-toggle="password_confirmation" aria-controls="password_confirmation" aria-label="Mostrar confirmación de contraseña" aria-pressed="false" hidden>
                    <i class="far fa-eye" aria-hidden="true"></i><span>Mostrar</span>
                </button>
            </div>
        </div>
        <button type="submit" class="cau-primary">Restablecer contraseña <i class="fas fa-arrow-right" aria-hidden="true"></i></button>
    </form>
@endsection
