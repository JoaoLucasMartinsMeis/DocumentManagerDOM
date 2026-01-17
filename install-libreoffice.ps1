# Script para instalar LibreOffice via Chocolatey
# EXECUTE ESTE ARQUIVO COMO ADMINISTRADOR (Clique direito -> Run as Administrator)

Write-Host "Instalando LibreOffice..." -ForegroundColor Green

# Instalar LibreOffice
choco install libreoffice-still -y

# Verificar instalação
$soffice = "C:\Program Files\LibreOffice\program\soffice.exe"
if (Test-Path $soffice) {
    Write-Host "✓ LibreOffice instalado com sucesso!" -ForegroundColor Green
    Write-Host "Caminho: $soffice" -ForegroundColor Green
} else {
    Write-Host "✗ Erro ao instalar LibreOffice" -ForegroundColor Red
    Write-Host "Tente instalar manualmente de: https://www.libreoffice.org/download/" -ForegroundColor Yellow
}

Pause
