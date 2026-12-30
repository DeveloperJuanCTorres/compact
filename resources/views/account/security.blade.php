@extends('account.layout')
@section('title', 'Seguridad | Compact Seguridad')
@section('account_content')
<section class="cma-card">
    <div class="cma-section-head"><div><h2>Cambiar contraseña</h2><p>Usa una contraseña de al menos 8 caracteres que no utilices en otros sitios.</p></div></div>
    <form class="cma-form" method="POST" action="{{ route('account.password.update') }}">
        @csrf
        @method('PUT')
        <div class="cma-form-grid">
            <div class="cma-field cma-full">
                <label for="current_password">Contraseña actual</label>
                <input id="current_password" name="current_password" type="password" required autocomplete="current-password" @error('current_password') aria-invalid="true" @enderror>
                @error('current_password')<small class="cma-error">{{ $message }}</small>@enderror
            </div>
            <div class="cma-field">
                <label for="password">Nueva contraseña</label>
                <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" @error('password') aria-invalid="true" @enderror>
                @error('password')<small class="cma-error">{{ $message }}</small>@enderror
            </div>
            <div class="cma-field">
                <label for="password_confirmation">Confirmar nueva contraseña</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password">
            </div>
        </div>
        <div class="cma-form-actions"><button class="cma-btn cma-btn-primary" type="submit"><i class="fas fa-lock" aria-hidden="true"></i> Actualizar contraseña</button></div>
    </form>
</section>
@endsection
