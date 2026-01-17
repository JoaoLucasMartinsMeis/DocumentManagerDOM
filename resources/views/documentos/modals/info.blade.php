<div class="modal fade" id="infoModal{{ $documento->id }}" tabindex="-1" role="dialog" data-bs-backdrop="true" data-bs-keyboard="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-lg border-0 shadow-lg" style="overflow: hidden;">
            <!-- Header -->
            <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #9370DB, #7B68EE);">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-white p-2 rounded-full" style="color: #9370DB;">
                        <i class="fas fa-file-alt fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-white mb-0">Detalhes do Arquivo</h5>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>

            <!-- Body -->
            <div class="modal-body p-5" style="background: #f8f9ff; max-height: 70vh; overflow-y: auto;">
                <!-- Título do Documento -->
                <div class="mb-4 pb-3 border-bottom" style="border-color: #e8e8f0;">
                    <h6 class="mb-1" style="color: #9370DB; font-weight: 700; font-size: 0.85rem; text-transform: uppercase;">Arquivo</h6>
                    <h4 class="mb-2" style="color: #333; word-break: break-word;">{{ $documento->nome_documento }}</h4>
                    <span class="badge" style="background-color: #9370DB; color: white; padding: 6px 12px; font-size: 0.85rem;">
                        {{ strtoupper($documento->extensao) }}
                    </span>
                </div>

                <!-- Datas -->
                <div class="mb-4 pb-3 border-bottom" style="border-color: #e8e8f0;">
                    <h6 class="mb-3" style="color: #9370DB; font-weight: 700; font-size: 0.85rem; text-transform: uppercase;">Datas</h6>
                    <div class="mb-3">
                        <small class="d-block" style="color: #999; font-weight: 600; margin-bottom: 4px;">Data do Documento</small>
                        <p class="m-0" style="color: #333;">
                            <i class="far fa-calendar-alt me-2" style="color: #9370DB;"></i>
                            {{ $documento->dataFormatada('data_documento') }}
                        </p>
                    </div>
                    <div class="mb-3">
                        <small class="d-block" style="color: #999; font-weight: 600; margin-bottom: 4px;">Cadastrado em</small>
                        <p class="m-0" style="color: #333;">
                            <i class="far fa-calendar-alt me-2" style="color: #9370DB;"></i>
                            {{ $documento->created_at->format('d/m/Y \à\s H:i') }}
                        </p>
                    </div>
                    <div>
                        <small class="d-block" style="color: #999; font-weight: 600; margin-bottom: 4px;">Última Modificação</small>
                        <p class="m-0" style="color: #333;">
                            <i class="far fa-calendar-alt me-2" style="color: #9370DB;"></i>
                            {{ $documento->updated_at->format('d/m/Y \à\s H:i') }}
                        </p>
                    </div>
                </div>

                <!-- Informações Técnicas -->
                <div class="mb-4 pb-3 border-bottom" style="border-color: #e8e8f0;">
                    <h6 class="mb-3" style="color: #9370DB; font-weight: 700; font-size: 0.85rem; text-transform: uppercase;">Arquivo</h6>
                    <div class="mb-3">
                        <small class="d-block" style="color: #999; font-weight: 600; margin-bottom: 4px;">Tamanho</small>
                        <p class="m-0" style="color: #333;">{{ $documento->tamanhoFormatado() }}</p>
                    </div>
                    <div>
                        <small class="d-block" style="color: #999; font-weight: 600; margin-bottom: 4px;">Versões</small>
                        <p class="m-0" style="color: #333;">
                            <span class="badge" style="background-color: #9370DB; color: white; padding: 4px 10px;">{{ $documento->versoes->count() }}</span>
                        </p>
                    </div>
                </div>

                <!-- Categoria e Localização -->
                <div class="mb-4">
                    <h6 class="mb-3" style="color: #9370DB; font-weight: 700; font-size: 0.85rem; text-transform: uppercase;">Classificação</h6>
                    <div class="mb-3">
                        <small class="d-block" style="color: #999; font-weight: 600; margin-bottom: 4px;">Categoria</small>
                        @if($documento->categoria)
                            <span class="badge" style="background-color: #9370DB; color: white; padding: 6px 12px;">
                                {{ $documento->categoria->nome }}
                            </span>
                        @else
                            <small style="color: #999; font-style: italic;">Sem categoria atribuída</small>
                        @endif
                    </div>
                    <div>
                        <small class="d-block" style="color: #999; font-weight: 600; margin-bottom: 4px;">Localização Física</small>
                        <p class="m-0" style="color: #333; word-break: break-word;">
                            {{ $documento->localizacao_fisica ?? 'Não informado' }}
                        </p>
                    </div>
                </div>

                <!-- Publicado Por -->
                <div class="p-3 rounded-lg" style="background: white; border: 1px solid #e8e8f0;">
                    <h6 class="mb-3" style="color: #9370DB; font-weight: 700; font-size: 0.85rem; text-transform: uppercase;">Publicado por</h6>
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background: linear-gradient(135deg, #9370DB, #7B68EE); color: white; font-weight: bold; font-size: 0.9rem;">
                            {{ strtoupper(substr($documento->criador->name ?? 'U', 0, 1)) }}
                        </div>
                        <div style="flex: 1; min-width: 0;">
                            <p class="m-0" style="color: #333; font-weight: 600; word-break: break-word;">
                                {{ $documento->criador->name ?? 'Usuário' }}
                            </p>
                            <p class="m-0" style="color: #999; font-size: 0.85rem; word-break: break-word;">
                                {{ $documento->criador->email ?? '' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="modal-footer border-0 p-4" style="background: white;">
                <button type="button" class="btn btn-light text-gray-600" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Fechar
                </button>
                <a href="{{ route('documentos.edit', $documento) }}" class="btn text-white" style="background-color: #9370DB; border-color: #9370DB;">
                    <i class="fas fa-pen me-2"></i>Editar
                </a>
            </div>
        </div>
    </div>
</div>