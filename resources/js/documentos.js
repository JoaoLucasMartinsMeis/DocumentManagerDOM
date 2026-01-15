// Documentos - Funcionalidades específicas
document.addEventListener('DOMContentLoaded', function () {
    // Drag and drop para upload
    const dropZone = document.getElementById('drop-zone');
    if (dropZone) {
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, unhighlight, false);
        });

        function highlight(e) {
            dropZone.classList.add('highlight');
        }

        function unhighlight(e) {
            dropZone.classList.remove('highlight');
        }

        dropZone.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            handleFiles(files);
        }

        function handleFiles(files) {
            if (files.length > 0) {
                const file = files[0];

                const reader = new FileReader();
                reader.onload = function (e) {
                    sessionStorage.setItem('uploadedFile', e.target.result);
                    sessionStorage.setItem('uploadedFileName', file.name);
                    sessionStorage.setItem('uploadedFileType', file.type);
                };
                reader.readAsDataURL(file);

                window.location.href = '/documentos/create';
            }
        }

    }

    // Ordenação dinâmica
    const ordenarBtn = document.getElementById('btn-ordenar');
    const ordenarOpcoes = document.getElementById('ordenar-opcoes');

    if (ordenarBtn && ordenarOpcoes) {
        ordenarBtn.addEventListener('click', function (e) {
            ordenarOpcoes.classList.toggle('show');
        });

        // Fecha o dropdown ao clicar fora
        document.addEventListener('click', function (e) {
            if (!ordenarBtn.contains(e.target) && !ordenarOpcoes.contains(e.target)) {
                ordenarOpcoes.classList.remove('show');
            }
        });
    }

    // Filtro por categoria
    const filtroCategoria = document.getElementById('filtro-categoria');
    if (filtroCategoria) {
        filtroCategoria.addEventListener('change', function () {
            this.form.submit();
        });
    }

    // Modal de versões
    const modaisVersoes = document.querySelectorAll('.modal-versoes');
    modaisVersoes.forEach(modal => {
        modal.addEventListener('show.bs.modal', function () {
            const documentoId = this.getAttribute('data-documento-id');
            // Aqui poderia carregar versões via AJAX
        });
    });
});