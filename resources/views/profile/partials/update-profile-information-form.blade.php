<form id="send-verification" method="post" action="{{ route('verification.send') }}">
    @csrf
</form>

<form method="post" action="{{ route('profile.update') }}" class="form-section">
    @csrf
    @method('patch')

    <div class="form-group">
        <label for="name" class="form-label">Nome Completo</label>
        <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
        @if ($errors->has('name'))
            <div class="form-error">{{ $errors->first('name') }}</div>
        @endif
    </div>

    <div class="form-group">
        <label for="email" class="form-label">E-mail</label>
        <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required autocomplete="username" />
        @if ($errors->has('email'))
            <div class="form-error">{{ $errors->first('email') }}</div>
        @endif
    </div>

    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
        <div class="verification-section">
            <strong>Seu e-mail não foi verificado.</strong> 
            <button form="send-verification" class="underline" style="background: none; border: none; color: var(--color-primary); cursor: pointer; text-decoration: underline; padding: 0;">
                Clique aqui para reenviar o e-mail de verificação.
            </button>

            @if (session('status') === 'verification-link-sent')
                <div style="margin-top: 12px; padding: 8px 12px; background: #d4edda; border-radius: 6px; color: #155724; font-size: 13px;">
                    <i class="fas fa-check-circle me-2"></i>
                    Um novo link de verificação foi enviado para seu e-mail.
                </div>
            @endif
        </div>
    @endif

    <div class="form-actions">
        <button type="submit" class="btn-save">
            <i class="fas fa-save me-2"></i>Salvar Alterações
        </button>
    </div>
</form>
