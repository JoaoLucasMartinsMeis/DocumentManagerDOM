<div class="modal fade" id="viewerModalGlobal" tabindex="-1" role="dialog" data-bs-backdrop="true" data-bs-keyboard="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 50vw; max-height: 95vh;">
        <div class="modal-content rounded-lg border-0 shadow-lg" style="overflow: hidden; height: 90vh; display: flex; flex-direction: column;">
            <!-- Header -->
            <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #9370DB, #7B68EE); flex-shrink: 0;">
                <h5 class="modal-title fw-bold text-white mb-0" id="viewerModalTitle">
                    <i class="fas fa-file-pdf me-2"></i>Documento
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>

            <!-- Body -->
            <div class="modal-body p-0" style="background: #f5f5f5; overflow: auto; flex: 1; display: flex; align-items: center; justify-content: center;">
                <div id="documentViewerContainer" style="width: 100%; height: 100%; overflow: auto; display: flex; align-items: center; justify-content: center;">
                    <div id="loadingSpinner" style="text-align: center; display: none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Carregando...</span>
                        </div>
                        <p class="mt-2 text-muted">Convertendo documento...</p>
                    </div>
                    <iframe 
                        id="documentIframeGlobal"
                        style="width: 100%; height: 100%; border: none; object-fit: contain; display: none;">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</div>
