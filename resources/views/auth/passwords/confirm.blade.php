@extends('auth.compact-layout')

@section('title', 'Confirmar contraseña')

@section('auth_form')
    <div class="cau-form-heading">
        <div class="cau-heading-icon"><i class="fas fa-lock" aria-hidden="true"></i></div>
        <h1 id="cau-title">Confirma tu contraseña</h1>
        <p>Por seguridad, confirma tu contraseña para continuar.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="cau-form">
        @csrf
        <div class="cau-field">
            <label for="password">Contraseña</label>
            <div class="cau-input-wrap cau-password">
                <i class="fas fa-lock" aria-hidden="true"></i>
                <input id="password" name="password" type="password" required autocomplete="current-password"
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
        <button type="submit" class="cau-primary">Confirmar contraseña <i class="fas fa-arrow-right" aria-hidden="true"></i></button>
    </form>
    @if (Route::has('password.request'))
        <div class="cau-switch">
            <a href="{{ route('password.request') }}" class="cau-secondary">Recuperar contraseña</a>
        </div>
    @endif
@endsection
