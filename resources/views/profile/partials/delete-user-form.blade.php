<div class="delete-section">
    <p style="color: var(--color-gray-600); font-size: 14px; margin-bottom: 16px;">
        Uma vez que sua conta é deletada, todos os seus recursos e dados serão permanentemente deletados. Esta ação não pode ser desfeita.
    </p>

    <button 
        onclick="document.getElementById('deleteModal').style.display='flex'" 
        class="btn-delete"
        type="button"
    >
        <i class="fas fa-trash me-2"></i>Deletar Conta
    </button>
</div>

<!-- Delete Modal -->
<div id="deleteModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); justify-content: center; align-items: center; z-index: 1050;">
    <div style="background: white; border-radius: 12px; padding: 32px; max-width: 500px; width: 90%;">
        <h3 style="font-size: 18px; font-weight: 700; color: var(--color-dark); margin-bottom: 12px;">
            <i class="fas fa-exclamation-triangle me-2" style="color: #dc3545;"></i>
            Deletar Conta Permanentemente?
        </h3>
        
        <p style="color: var(--color-gray-600); font-size: 14px; margin-bottom: 20px; line-height: 1.6;">
            Esta ação deletará permanentemente sua conta, todos os seus documentos e dados associados. Por favor, digite sua senha para confirmar.
        </p>

        <form method="post" action="{{ route('profile.destroy') }}">
            @csrf
            @method('delete')

            <div class="form-group">
                <label for="delete_password" class="form-label">Digite sua senha para confirmar</label>
                <input 
                    id="delete_password" 
                    name="password" 
                    type="password" 
                    class="form-control" 
                    placeholder="Sua senha"
                    required
                />
                @if ($errors->userDeletion->has('password'))
                    <div class="form-error">{{ $errors->userDeletion->first('password') }}</div>
                @endif
            </div>

            <div style="display: flex; gap: 12px; margin-top: 24px;">
                <button 
                    type="button" 
                    onclick="document.getElementById('deleteModal').style.display='none'" 
                    class="btn-cancel" 
                    style="flex: 1; padding: 12px 24px; border: 1px solid var(--color-gray-300); background: white; color: var(--color-gray-700); border-radius: 8px; font-weight: 600; cursor: pointer; transition: var(--transition);"
                >
                    Cancelar
                </button>
                <button 
                    type="submit" 
                    class="btn-delete" 
                    style="flex: 1;"
                >
                    <i class="fas fa-trash me-2"></i>Deletar Permanentemente
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    .delete-section {
        padding-top: 12px;
    }
</style>
