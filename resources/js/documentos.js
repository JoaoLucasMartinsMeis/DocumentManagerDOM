
document.addEventListener('DOMContentLoaded', function () {
    console.log('Documentos.js carregado');

    // 1. Configuração do Drop Zone
    const dropZone = document.body;

    // Definir função ANTES de usar
    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    // Listeners NO WINDOW (mais confiável para drag-drop)
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        window.addEventListener(eventName, preventDefaults, false);
    });

    // 2. Mostrar overlay ao arrastar
    window.addEventListener('dragenter', function(e) {
        showDragOverlay();
    }, false);

    window.addEventListener('dragleave', function(e) {
        // Só esconde se sair completamente da janela
        if (e.clientX === 0 && e.clientY === 0) {
            hideDragOverlay();
        }
    }, false);

    // 3. Lógica do DROP
    window.addEventListener('drop', function (e) {
        console.log('Drop event detectado');
        hideDragOverlay();
        
        const dt = e.dataTransfer;
        const files = dt.files;

        console.log('Arquivos no drop:', files.length);

        if (files.length > 0) {
            const file = files[0];
            console.log('Arquivo detectado:', file.name, file.type, file.size);

            const inputArquivo = document.querySelector('input[name="arquivo"]');

            if (inputArquivo) {
                console.log('Estamos na página de create - preenchendo formulário');
                preencherFormularioCreate(file, inputArquivo);
            } else {
                console.log('Estamos na página de listagem - redirecionando para create');
                redirecionarParaCreate(file);
            }
        }
    }, false);

    // Funções Auxiliares
    function preencherFormularioCreate(file, fileInputElement) {
        console.log('Preenchendo formulário create com arquivo:', file.name);
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        fileInputElement.files = dataTransfer.files;

        const nomeInput = document.querySelector('input[name="nome_documento"]');
        if (nomeInput && !nomeInput.value) {
            nomeInput.value = file.name.replace(/\.[^/.]+$/, "");
            console.log('Nome preenchido:', nomeInput.value);
        }

        fileInputElement.style.borderColor = '#9370DB';
        setTimeout(() => fileInputElement.style.borderColor = '', 2000);
    }

    function redirecionarParaCreate(file) {
        console.log('Iniciando conversão para base64:', file.name);
        
        // Verificar tamanho do arquivo (máximo 10MB)
        if (file.size > 10 * 1024 * 1024) {
            alert('Arquivo muito grande! Máximo 10MB. Tamanho do arquivo: ' + (file.size / (1024 * 1024)).toFixed(2) + 'MB');
            return;
        }

        const reader = new FileReader();
        
        reader.onload = function(e) {
            try {
                const base64Data = e.target.result;
                console.log('Base64 gerado, tamanho:', base64Data.length);
                
                // Armazenar no sessionStorage
                sessionStorage.setItem('pendingUploadName', file.name);
                sessionStorage.setItem('pendingUploadType', file.type);
                sessionStorage.setItem('pendingUploadSize', file.size.toString());
                sessionStorage.setItem('pendingUploadFile', base64Data);
                
                console.log('Dados armazenados no sessionStorage. Redirecionando...');
                
                // Redirecionar para create
                window.location.href = '/documentos/create';
            } catch (err) {
                console.error('Erro ao armazenar arquivo:', err);
                alert('Erro ao processar o arquivo. Tente fazer o upload manualmente.');
            }
        };
        
        reader.onerror = function(err) {
            console.error('Erro ao ler arquivo:', err);
            alert('Erro ao ler o arquivo. Tente fazer o upload manualmente.');
        };
        
        reader.onprogress = function(event) {
            if (event.lengthComputable) {
                const percentComplete = (event.loaded / event.total) * 100;
                console.log('Leitura do arquivo:', percentComplete.toFixed(2) + '%');
            }
        };
        
        console.log('Iniciando leitura do arquivo como base64...');
        reader.readAsDataURL(file);
    }

    // 4. Overlay Visual
    function showDragOverlay() {
        let overlay = document.getElementById('drag-overlay');
        if (!overlay) {
            overlay = document.createElement('div');
            overlay.id = 'drag-overlay';
            overlay.innerHTML = `
                <div class="text-center text-white" style="pointer-events: none;">
                    <i class="fas fa-cloud-upload-alt fa-5x mb-3"></i>
                    <h2>Solte o arquivo aqui!</h2>
                </div>
            `;

            Object.assign(overlay.style, {
                position: 'fixed', top: 0, left: 0, width: '100%', height: '100%',
                backgroundColor: 'rgba(147, 112, 219, 0.9)',
                zIndex: 99999, display: 'flex', alignItems: 'center', justifyContent: 'center',
                pointerEvents: 'none',
                transition: 'opacity 0.2s', opacity: '0'
            });
            document.body.appendChild(overlay);

            requestAnimationFrame(() => { overlay.style.opacity = '1'; });
        } else {
            overlay.style.display = 'flex';
            requestAnimationFrame(() => { overlay.style.opacity = '1'; });
        }
    }

    function hideDragOverlay() {
        const overlay = document.getElementById('drag-overlay');
        if (overlay) {
            overlay.style.opacity = '0';
            setTimeout(() => {
                if (overlay.style.opacity === '0') overlay.style.display = 'none';
            }, 200);
        }
    }

    // 5. Verifica se veio de um redirecionamento (Dashboard -> Create)
    if (window.location.pathname.includes('/documentos/create')) {
        console.log('Página de create carregada. Verificando sessionStorage...');
        
        const pendingName = sessionStorage.getItem('pendingUploadName');
        const pendingFileBase64 = sessionStorage.getItem('pendingUploadFile');
        const pendingType = sessionStorage.getItem('pendingUploadType');

        console.log('pendingName:', pendingName);
        console.log('pendingFileBase64:', pendingFileBase64 ? 'Sim (' + pendingFileBase64.length + ' chars)' : 'Não');
        console.log('pendingType:', pendingType);

        // Se temos dados do redirecionamento
        if (pendingName && pendingFileBase64) {
            console.log('Restaurando arquivo do drag-and-drop:', pendingName);
            
            try {
                // Converter base64 para blob
                const base64Data = pendingFileBase64.split(',')[1];
                const mimeType = pendingType || 'application/octet-stream';
                
                console.log('Convertendo base64 para blob...');
                
                const byteCharacters = atob(base64Data);
                const byteNumbers = new Array(byteCharacters.length);
                
                for (let i = 0; i < byteCharacters.length; i++) {
                    byteNumbers[i] = byteCharacters.charCodeAt(i);
                }
                
                const byteArray = new Uint8Array(byteNumbers);
                const blob = new Blob([byteArray], { type: mimeType });
                
                console.log('Blob criado, tamanho:', blob.size);
                
                // Criar arquivo a partir do blob
                const file = new File([blob], pendingName, { 
                    type: mimeType,
                    lastModified: Date.now()
                });
                
                console.log('Arquivo criado:', file.name, file.size);
                
                // Preencher o nome do documento
                const nomeInput = document.querySelector('input[name="nome_documento"]');
                if (nomeInput && !nomeInput.value.trim()) {
                    nomeInput.value = pendingName.replace(/\.[^/.]+$/, "");
                    console.log('Campo nome preenchido:', nomeInput.value);
                }
                
                // Preencher o input de arquivo
                const inputArquivo = document.querySelector('input[name="arquivo"]');
                if (inputArquivo) {
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(file);
                    inputArquivo.files = dataTransfer.files;
                    
                    // Disparar evento change para atualizar a UI
                    inputArquivo.dispatchEvent(new Event('change', { bubbles: true }));
                    
                    inputArquivo.style.borderColor = '#9370DB';
                    setTimeout(() => inputArquivo.style.borderColor = '', 2000);
                    
                    console.log('Campo arquivo preenchido com:', file.name);
                }
            } catch (error) {
                console.error('Erro ao restaurar arquivo base64:', error);
            }
        } else {
            console.log('Nenhum arquivo pendente no sessionStorage');
        }
        
        // Limpar sessionStorage após usar
        sessionStorage.removeItem('pendingUploadName');
        sessionStorage.removeItem('pendingUploadFile');
        sessionStorage.removeItem('pendingUploadType');
        sessionStorage.removeItem('pendingUploadSize');
    }
});