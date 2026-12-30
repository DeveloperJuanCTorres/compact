@extends('account.layout')
@section('title', 'Mi perfil | Compact Seguridad')
@section('account_content')
<section class="cma-card">
    <div class="cma-section-head"><div><h2>Datos personales</h2><p>Actualiza tu información de contacto.</p></div></div>
    <form class="cma-form" method="POST" action="{{ route('account.profile.update') }}">
        @csrf
        @method('PATCH')
        <div class="cma-form-grid">
            <div class="cma-field cma-full">
                <label for="name">Nombre completo</label>
                <input id="name" name="name" type="text" required maxlength="255" autocomplete="name" value="{{ old('name', $accountUser->name) }}" @error('name') aria-invalid="true" @enderror>
                @error('name')<small class="cma-error">{{ $message }}</small>@enderror
            </div>
            <div class="cma-field">
                <label for="email">Correo electrónico</label>
                <input id="email" name="email" type="email" required maxlength="255" autocomplete="email" value="{{ old('email', $accountUser->email) }}" @error('email') aria-invalid="true" @enderror>
                @error('email')<small class="cma-error">{{ $message }}</small>@enderror
            </div>
            <div class="cma-field">
                <label for="phone">Teléfono (opcional)</label>
                <input id="phone" name="phone" type="tel" maxlength="50" autocomplete="tel" value="{{ old('phone', $accountUser->phone) }}" @error('phone') aria-invalid="true" @enderror>
                @error('phone')<small class="cma-error">{{ $message }}</small>@enderror
            </div>
            <div class="cma-field cma-full">
                <label for="current_password">Contraseña actual (solo si cambias tu correo)</label>
                <input id="current_password" name="current_password" type="password" autocomplete="current-password" @error('current_password') aria-invalid="true" @enderror>
                @error('current_password')<small class="cma-error">{{ $message }}</small>@enderror
            </div>
        </div>
        <div class="cma-form-actions"><button class="cma-btn cma-btn-primary" type="submit"><i class="fas fa-save" aria-hidden="true"></i> Guardar cambios</button></div>
    </form>
</section>
@endsection
