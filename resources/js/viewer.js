document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('viewerModalGlobal');
    if (modal) {
        modal.addEventListener('show.bs.modal', function(e) {
            const button = e.relatedTarget;
            const fileUrl = button.getAttribute('data-file-url');
            const fileName = button.getAttribute('data-file-name');
            const fileType = button.getAttribute('data-file-type');
            
            const iframe = document.getElementById('documentIframeGlobal');
            const titleElement = document.getElementById('viewerModalTitle');
            
            console.log('Modal aberto:', { fileUrl, fileName, fileType });
            
            // Atualizar o título com ícone apropriado
            let icon = 'fa-file-pdf';
            if (fileType && (fileType.includes('word') || fileType.includes('document'))) {
                icon = 'fa-file-word';
            } else if (fileType && (fileType.includes('sheet') || fileType.includes('excel'))) {
                icon = 'fa-file-excel';
            } else if (fileType && (fileType.includes('powerpoint') || fileType.includes('presentation'))) {
                icon = 'fa-file-powerpoint';
            } else if (fileType && fileType.includes('image')) {
                icon = 'fa-image';
            }
            
            titleElement.innerHTML = `<i class="fas ${icon} me-2"></i>${fileName}`;
            
            // Carregar o arquivo no iframe
            iframe.style.display = 'block';
            iframe.src = fileUrl;
            
            console.log('Iframe carregado com URL:', fileUrl);
        });
    } else {
        console.error('Modal viewerModalGlobal não encontrado!');
    }
});
