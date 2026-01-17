<form method="post" action="{{ route('password.update') }}" class="form-section">
    @csrf
    @method('put')

    <div class="form-group">
        <label for="update_password_current_password" class="form-label">Senha Atual</label>
        <input id="update_password_current_password" name="current_password" type="password" class="form-control" autocomplete="current-password" />
        @if ($errors->updatePassword->has('current_password'))
            <div class="form-error">{{ $errors->updatePassword->first('current_password') }}</div>
        @endif
    </div>

    <div class="form-group">
        <label for="update_password_password" class="form-label">Nova Senha</label>
        <input id="update_password_password" name="password" type="password" class="form-control" autocomplete="new-password" />
        @if ($errors->updatePassword->has('password'))
            <div class="form-error">{{ $errors->updatePassword->first('password') }}</div>
        @endif
    </div>

    <div class="form-group">
        <label for="update_password_password_confirmation" class="form-label">Confirmar Nova Senha</label>
        <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password" />
        @if ($errors->updatePassword->has('password_confirmation'))
            <div class="form-error">{{ $errors->updatePassword->first('password_confirmation') }}</div>
        @endif
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-save">
            <i class="fas fa-save me-2"></i>Alterar Senha
        </button>
    </div>
</form>
