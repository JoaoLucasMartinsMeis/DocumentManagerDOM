<div class="modal fade" id="versoesModal{{ $documento->id }}" tabindex="-1" role="dialog" data-bs-backdrop="true" data-bs-keyboard="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 860px; width: calc(100% - 40px);">
        <div class="modal-content rounded-lg border-0 shadow-lg" style="overflow: hidden;">
            <!-- Header -->
            <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #9370DB, #7B68EE);">
                <h5 class="modal-title fw-bold text-white mb-0">
                    <i class="fas fa-history me-2"></i>Histórico de Versões
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>

            <!-- Body -->
            <div class="modal-body p-0" style="background: #f8f9ff;">
                @if($documento->versoes->count() > 0)
                    <div style="background: white;">
                        @foreach($documento->versoes->sortByDesc('numero_versao') as $versao)
                            <div class="p-3" style="border-bottom: 1px solid #e8e8f0;">
                                <div class="row g-3 align-items-start">
                                    <!-- Versão -->
                                    <div class="col-6 col-md-2 {{ $versao->isAtual() ? 'fw-bold' : '' }}">
                                        <div style="color: #777; font-size: 0.75rem; font-weight: 700; text-transform: uppercase;">Versão</div>
                                        <div class="d-flex align-items-center gap-2 mt-1" style="flex-wrap: wrap;">
                                            <span class="badge" style="background-color: #9370DB; color: white; padding: 6px 12px; font-size: 0.75rem;">
                                                v{{ $versao->numero_versao }}
                                            </span>
                                            @if($versao->isAtual())
                                                <span class="badge" style="background-color: #28a745; color: white; padding: 4px 8px; font-size: 0.7rem;">
                                                    Atual
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Cadastrado Em -->
                                    <div class="col-6 col-md-3">
                                        <div style="color: #777; font-size: 0.75rem; font-weight: 700; text-transform: uppercase;">Cadastrado Em</div>
                                        <div class="mt-1">
                                            <div style="font-weight: 600; color: #333; font-size: 0.9rem;">{{ $versao->created_at->format('d/m/Y') }}</div>
                                            <div style="color: #999; font-size: 0.8rem;">{{ $versao->created_at->format('H:i:s') }}</div>
                                        </div>
                                    </div>

                                    <!-- Datado De -->
                                    <div class="col-6 col-md-3">
                                        <div style="color: #777; font-size: 0.75rem; font-weight: 700; text-transform: uppercase;">Datado De</div>
                                        <div class="mt-1" style="font-weight: 600; color: #333; font-size: 0.9rem; white-space: nowrap;">
                                            <i class="far fa-calendar me-1" style="color: #9370DB;"></i>
                                            {{ $documento->data_documento->format('d/m/Y') }}
                                        </div>
                                    </div>

                                    <!-- Tamanho -->
                                    <div class="col-6 col-md-2">
                                        <div style="color: #777; font-size: 0.75rem; font-weight: 700; text-transform: uppercase;">Tamanho</div>
                                        <div class="mt-1">
                                            <span class="badge" style="background-color: #e8e8f0; color: #666; padding: 6px 10px; font-size: 0.85rem;">
                                                {{ $versao->tamanhoFormatado() }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Ações -->
                                    <div class="col-12 col-md-2 text-md-end">
                                        <div style="color: #777; font-size: 0.75rem; font-weight: 700; text-transform: uppercase;">Ações</div>
                                        <div class="d-flex gap-2 justify-content-start justify-content-md-end mt-1" style="flex-wrap: wrap;">
                                            {{-- Botão Restaurar (Só aparece se não for a atual) --}}
                                            @if(!$versao->isAtual())
                                                <form action="{{ route('versoes.restaurar', $versao->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm" 
                                                        style="background-color: transparent; border: 1px solid #ffc107; color: #ffc107; padding: 6px 10px; font-size: 0.85rem;"
                                                        onclick="return confirm('Tem certeza que deseja restaurar esta versão?')"
                                                        title="Restaurar esta versão">
                                                        <i class="fas fa-undo-alt"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            <!-- Botão Download -->
                                            <a href="{{ route('versoes.download', $versao->id) }}" class="btn btn-sm"
                                                style="background-color: transparent; border: 1px solid #9370DB; color: #9370DB; padding: 6px 10px; font-size: 0.85rem;"
                                                title="Baixar versão">
                                                <i class="fas fa-download"></i>
                                            </a>

                                            {{-- Botão Excluir (Só aparece se não for a atual) --}}
                                            @if(!$versao->isAtual())
                                                <form action="{{ route('versoes.destroy', $versao->id) }}" method="POST" class="d-inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm"
                                                        style="background-color: transparent; border: 1px solid #dc3545; color: #dc3545; padding: 6px 10px; font-size: 0.85rem;"
                                                        onclick="return confirm('Excluir esta versão permanentemente?')"
                                                        title="Excluir">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5" style="padding: 60px 20px;">
                        <div class="mx-auto mb-3" style="width: 80px; height: 80px; background-color: #f0e8ff; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-code-branch fa-2x" style="color: #9370DB;"></i>
                        </div>
                        <h6 class="fw-bold" style="color: #333; margin-bottom: 8px;">Versão Única</h6>
                        <p style="color: #999; margin-bottom: 0;">Este documento ainda não possui histórico de alterações.</p>
                    </div>
                @endif
            </div>

            <!-- Footer -->
            <div class="modal-footer border-0 p-4" style="background: white;">
                <button type="button" class="btn btn-light text-gray-600" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Fechar
                </button>
                <a href="{{ route('documentos.create', ['de_documento_id' => $documento->id]) }}" 
                    class="btn text-white" style="background-color: #9370DB; border-color: #9370DB;">
                    <i class="fas fa-plus-circle me-2"></i>Nova Versão
                </a>
            </div>
        </div>
    </div>
</div>
