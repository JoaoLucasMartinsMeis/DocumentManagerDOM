<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Models\Categoria;
use App\Models\Versao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\Process\Process;

class DocumentoController extends Controller
{

    public function index(Request $request)
    {
        $query = Documento::where('user_id', Auth::id())
            ->with(['categoria', 'versoes']);

        // ========== ORDENAÇÃO ==========
        if ($request->filled('ordenar')) {
            switch ($request->ordenar) {
                case 'created_at_desc':
                    $query->orderBy('created_at', 'desc');
                    break;
                case 'created_at_asc':
                    $query->orderBy('created_at', 'asc');
                    break;
                case 'data_documento_desc':
                    $query->orderBy('data_documento', 'desc');
                    break;
                case 'data_documento_asc':
                    $query->orderBy('data_documento', 'asc');
                    break;
                case 'nome_asc':
                    $query->orderBy('nome_documento', 'asc');
                    break;
                case 'nome_desc':
                    $query->orderBy('nome_documento', 'desc');
                    break;
                case 'tamanho_asc':
                    $query->orderBy('tamanho', 'asc');
                    break;
                case 'tamanho_desc':
                    $query->orderBy('tamanho', 'desc');
                    break;
            }
        } else {
            // Ordenação padrão: mais novos primeiro
            $query->orderBy('created_at', 'desc');
        }

        // ========== PAGINAÇÃO ==========
        $documentos = $query->paginate(10);
        $categorias = Categoria::where('user_id', Auth::id())
            ->orderBy('nome')
            ->get();

        return view('documentos.index', compact('documentos', 'categorias'));
    }



    public function create()
    {
        // Mostrar formulário para criar novo documento
        $categorias = Categoria::where('user_id', Auth::id())
            ->orderBy('nome')
            ->get();
        $documentos = Documento::where('user_id', Auth::id())->get();

        // BÔNUS: Se veio de "nova versão", já vem com documento pré-selecionado
        $documentoOriginal = null;
        if (request()->has('de_documento_id')) {
            $documentoOriginal = Documento::find(request('de_documento_id'));
        }

        return view('documentos.create', compact('categorias', 'documentos', 'documentoOriginal'));
    }



    public function store(Request $request)
    {
        // ========== VALIDAÇÃO DO FORMULÁRIO ==========
        $request->validate([
            'nome_documento' => 'required|string|max:50',
            'data_documento' => 'required|date|before_or_equal:today',
            'localizacao_fisica' => 'nullable|string|max:255',
            'categoria_id' => ['nullable', Rule::exists('categorias', 'id')->where('user_id', Auth::id())],
            'arquivo' => 'required|file|mimes:pdf,docx,png,jpg,jpeg|max:10240', // 10MB
        ]);

        // ========== PROCESSAR O ARQUIVO DO COMPUTADOR ==========
        $arquivo = $request->file('arquivo'); // Arquivo do formulário

        // Informações IMPORTANTES do arquivo:
        $mimeType = $arquivo->getMimeType();  // Ex: "application/pdf"
        $tamanho = $arquivo->getSize();       // Tamanho em bytes
        $nomeOriginal = $arquivo->getClientOriginalName(); // Nome original

        // GERAR NOME ÚNICO para evitar conflitos
        // Ex: "a1b2c3d4-e5f6-7890.pdf"
        $nomeUnico = Str::uuid() . '.' . $arquivo->getClientOriginalExtension();

        // ========== SALVAR NO STORAGE (COMO GOOGLE DRIVE) ==========
        // O arquivo é COPIADO do seu PC para a pasta da aplicação
        $caminho = $arquivo->storeAs('versoes', $nomeUnico, 'public');
        // Agora tem uma cópia em: storage/app/public/versoes/a1b2c3d4.pdf

        // ========== VERIFICAR SE É NOVA VERSÃO ==========
        if ($request->filled('de_documento_id')) {
            // CRIAR NOVA VERSÃO DE DOCUMENTO EXISTENTE
            $documentoOriginal = Documento::findOrFail($request->de_documento_id);

            // Verificar se pertence ao usuário
            if ($documentoOriginal->user_id !== Auth::id()) {
                abort(403, 'Acesso não autorizado');
            }

            // ========== SALVAR NO STORAGE ==========
            $caminho = $arquivo->storeAs('versoes', $nomeUnico, 'public');

            // Atualizar dados do documento
            $documentoOriginal->update([
                'nome_documento' => $request->nome_documento,
                'data_documento' => $request->data_documento,
                'localizacao_fisica' => $request->localizacao_fisica,
                'categoria_id' => $request->categoria_id,
                'arquivo_path' => $caminho,
                'mime_type' => $mimeType,
                'tamanho' => $tamanho,
            ]);

            // Criar nova versão
            $numeroVersao = $documentoOriginal->versoes()->max('numero_versao') + 1;
            Versao::create([
                'documento_id' => $documentoOriginal->id,
                'user_id' => Auth::id(),
                'arquivo_path' => $caminho,
                'numero_versao' => $numeroVersao,
                'mime_type' => $mimeType,
                'tamanho' => $tamanho,
            ]);

            return redirect()->route('documentos.index')
                ->with('success', 'Nova versão criada com sucesso!');
        }

        // ========== SALVAR NO BANCO DE DADOS (NOVO DOCUMENTO) ==========
        $documento = Documento::create([
            'nome_documento' => $request->nome_documento,
            'data_documento' => $request->data_documento,
            'localizacao_fisica' => $request->localizacao_fisica,
            'categoria_id' => $request->categoria_id,
            'arquivo_path' => $caminho,       // Caminho do arquivo salvo
            'mime_type' => $mimeType,         // Tipo MIME (PDF, DOCX, etc)
            'tamanho' => $tamanho,            // Tamanho em bytes
            'user_id' => Auth::id(),          // ID do usuário logado
        ]);

        // ========== CRIAR PRIMEIRA VERSÃO ==========
        Versao::create([
            'documento_id' => $documento->id,
            'user_id' => Auth::id(),
            'arquivo_path' => $caminho,
            'numero_versao' => 1,
            'mime_type' => $mimeType,
            'tamanho' => $tamanho,
        ]);

        // ========== REDIRECIONAR COM MENSAGEM ==========
        return redirect()->route('documentos.index')
            ->with('success', 'Documento cadastrado com sucesso!');
    }



    public function show(Documento $documento)
    {
        // Segurança: documento pertence ao usuário
        if ($documento->user_id !== Auth::id()) {
            abort(403, 'Acesso não autorizado');
        }

        // ==================== DECISÃO DE VISUALIZAÇÃO ====================

        // DOCX → Google Docs Viewer
        if ($documento->extensao === 'docx') {
            return $this->visualizarNoGoogleDocs($documento);
        }

        // PDF, PNG, JPG → visualização direta
        if ($documento->podeVisualizar()) {
            return $this->visualizarNoNavegador($documento);
        }

        // Caso contrário, apenas informações
        $documento->load([
            'categoria',
            'versoes' => fn($q) => $q->orderBy('numero_versao', 'desc')
        ]);

        return view('documentos.show', compact('documento'));
    }



    private function visualizarNoGoogleDocs(Documento $documento)
    {
        // URL pública do arquivo (OBRIGATÓRIO para o Google)
        $urlPublica = asset('storage/' . $documento->arquivo_path);

        return view('documentos.viewer-docs', [
            'url' => $urlPublica,
            'documento' => $documento
        ]);
    }



    private function visualizarNoNavegador(Documento $documento)
    {
        // Caminho físico do arquivo no servidor
        $caminhoAbsoluto = Storage::disk('public')->path($documento->arquivo_path);

        // Configurar cabeçalhos HTTP para visualização INLINE
        $headers = [
            'Content-Type' => $documento->mime_type, // OBRIGATÓRIO para navegador saber como abrir
            'Content-Disposition' => 'inline; filename="' .
                $documento->nome_documento . '.' . $documento->extensao . '"'
        ];

        // response()->file() mostra o arquivo NO NAVEGADOR
        return response()->file($caminhoAbsoluto, $headers);
    }



    public function edit(Documento $documento)
    {
        // Verificar permissão simples
        if ($documento->user_id !== Auth::id()) {
            abort(403, 'Acesso não autorizado');
        }

        $categorias = Categoria::where('user_id', Auth::id())
            ->orderBy('nome')
            ->get();
        return view('documentos.edit', compact('documento', 'categorias'));
    }



    public function update(Request $request, Documento $documento)
    {
        if ($documento->user_id !== Auth::id()) {
            abort(403, 'Acesso não autorizado');
        }

        // Validação apenas dos metadados
        $request->validate([
            'nome_documento' => 'required|string|max:50',
            'data_documento' => 'required|date|before_or_equal:today',
            'localizacao_fisica' => 'nullable|string|max:255',
            'categoria_id' => ['nullable', Rule::exists('categorias', 'id')->where('user_id', Auth::id())],
        ]);

        // Atualizar apenas informações do documento
        $documento->update([
            'nome_documento' => $request->nome_documento,
            'data_documento' => $request->data_documento,
            'localizacao_fisica' => $request->localizacao_fisica,
            'categoria_id' => $request->categoria_id,
        ]);

        return redirect()->route('documentos.index')
            ->with('success', 'Documento atualizado com sucesso!');
    }



    public function destroy(Documento $documento)
    {
        if ($documento->user_id !== Auth::id()) {
            abort(403, 'Acesso não autorizado');
        }

        // 1. Deletar arquivo físico do storage
        Storage::disk('public')->delete($documento->arquivo_path);

        // 2. Deletar TODAS as versões físicas
        foreach ($documento->versoes as $versao) {
            Storage::disk('public')->delete($versao->arquivo_path);
        }

        // 3. Deletar do banco (cascade vai deletar versões automaticamente)
        $documento->delete();

        return redirect()->route('documentos.index')
            ->with('success', 'Documento excluído com sucesso!');
    }



    public function novaVersao(Request $request, Documento $documento)
    {
        if ($documento->user_id !== Auth::id()) {
            abort(403, 'Acesso não autorizado');
        }

        // Validação do NOVO arquivo
        $request->validate([
            'arquivo' => 'required|file|mimes:pdf,docx,png,jpg,jpeg|max:10240',
        ]);

        // Processar NOVO arquivo
        $novoArquivo = $request->file('arquivo');
        $mimeType = $novoArquivo->getMimeType();
        $tamanho = $novoArquivo->getSize();

        // Calcular próximo número de versão
        $proximaVersao = $documento->proximaVersao();

        // Gerar nome único para a NOVA versão
        $nomeUnico = Str::uuid() . '.' . $novoArquivo->getClientOriginalExtension();
        $novoCaminho = $novoArquivo->storeAs('versoes', $nomeUnico, 'public');

        // ========== CRIAR NOVA VERSÃO NO HISTÓRICO ==========
        Versao::create([
            'documento_id' => $documento->id,
            'user_id' => Auth::id(),
            'arquivo_path' => $novoCaminho,
            'numero_versao' => $proximaVersao,
            'mime_type' => $mimeType,
            'tamanho' => $tamanho,
        ]);

        // ========== ATUALIZAR DOCUMENTO PRINCIPAL ==========
        // Agora o documento aponta para a NOVA versão
        $documento->update([
            'arquivo_path' => $novoCaminho,
            'mime_type' => $mimeType,
            'tamanho' => $tamanho,
        ]);

        return redirect()->route('documentos.show', $documento)
            ->with('success', 'Nova versão adicionada com sucesso!');
    }



    public function download(Documento $documento)
    {
        if ($documento->user_id !== Auth::id()) {
            abort(403, 'Acesso não autorizado');
        }

        $absolutePath = storage_path('app/public/' . $documento->arquivo_path);
        $downloadName = $documento->nome_documento . '.' . $documento->extensao;

        return response()->download($absolutePath, $downloadName);
    }



    public function relatorios(Request $request)
    {
        // 1. Aplica os filtros e obtém a Query Builder
        // Passamos 'true' no segundo parametro para indicar que queremos a lista de filtros legível
        [$query, $filtrosLegiveis] = $this->aplicarFiltros($request);

        // 2. Verifica se é exportação
        if ($request->has('exportar_pdf')) {
            $documentos = $query->get(); // Pega todos para o PDF
            return $this->gerarPdfRelatorio($documentos, $filtrosLegiveis);
        }

        // 3. Se não for exportação, pagina para visualizar na tela
        $documentos = $query->paginate(20)->withQueryString();
        $categorias = Categoria::where('user_id', Auth::id())
            ->orderBy('nome')
            ->get();

        return view('relatorios.relatorios', compact('documentos', 'categorias', 'filtrosLegiveis'));
    }

   
    private function aplicarFiltros(Request $request): array
    {
        $query = Documento::where('user_id', Auth::id())
            ->with(['categoria', 'versoes']); // Eager Loading

        $filtrosTexto = []; // Array para guardar os textos dos filtros aplicados

        // --- 1. Filtro por Nome ---
        if ($request->filled('nome')) {
            $query->where('nome_documento', 'like', '%' . $request->nome . '%');
            $filtrosTexto[] = "Nome contém: '{$request->nome}'";
        }

        // --- 2. Filtro por Categoria ---
        if ($request->filled('categoria_id')) {
            $query->where('categoria_id', $request->categoria_id);
            $catNome = Categoria::where('user_id', Auth::id())
                ->where('id', $request->categoria_id)
                ->value('nome') ?? 'N/A';
            $filtrosTexto[] = "Categoria: {$catNome}";
        }

        // --- 3. Filtro por Localização Física ---
        if ($request->filled('localizacao')) {
            $query->where('localizacao_fisica', 'like', '%' . $request->localizacao . '%');
            $filtrosTexto[] = "Localização: {$request->localizacao}";
        }

        // --- 4. Filtro por Tipo (Extensão/Mime) ---
        if ($request->filled('tipo')) {
            $tiposMap = [
                'pdf' => ['application/pdf'],
                'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/msword'],
                'img' => ['image/jpeg', 'image/png', 'image/jpg'],
            ];

            if (isset($tiposMap[$request->tipo])) {
                $query->whereIn('mime_type', $tiposMap[$request->tipo]);
                $filtrosTexto[] = "Tipo de arquivo: " . strtoupper($request->tipo);
            }
        }

        // --- 5. Datas: Período do Documento ---
        if ($request->filled('data_doc_inicio')) {
            $query->whereDate('data_documento', '>=', $request->data_doc_inicio);
            $filtrosTexto[] = "Data Doc. Início: " . date('d/m/Y', strtotime($request->data_doc_inicio));
        }
        if ($request->filled('data_doc_fim')) {
            $query->whereDate('data_documento', '<=', $request->data_doc_fim);
            $filtrosTexto[] = "Data Doc. Fim: " . date('d/m/Y', strtotime($request->data_doc_fim));
        }

        // --- 6. Datas: Período de Modificação ---
        if ($request->filled('modificado_inicio')) {
            $query->whereDate('updated_at', '>=', $request->modificado_inicio);
            $filtrosTexto[] = "Modificado após: " . date('d/m/Y', strtotime($request->modificado_inicio));
        }
        if ($request->filled('modificado_fim')) {
            $query->whereDate('updated_at', '<=', $request->modificado_fim);
            $filtrosTexto[] = "Modificado antes de: " . date('d/m/Y', strtotime($request->modificado_fim));
        }

        // --- 7. Tamanho (Range em KB) ---
        // O banco guarda em Bytes. O usuário digita KB.
        if ($request->filled('tamanho_min')) {
            $bytes = $request->tamanho_min * 1024;
            $query->where('tamanho', '>=', $bytes);
            $filtrosTexto[] = "Tamanho Mín: {$request->tamanho_min} KB";
        }
        if ($request->filled('tamanho_max')) {
            $bytes = $request->tamanho_max * 1024;
            $query->where('tamanho', '<=', $bytes);
            $filtrosTexto[] = "Tamanho Máx: {$request->tamanho_max} KB";
        }

        // Ordenação Padrão
        $query->orderBy('data_documento', 'desc');

        return [$query, $filtrosTexto];
    }

    private function gerarPdfRelatorio($documentos, $filtrosTexto)
    {
        $data = [
            'documentos' => $documentos,
            'filtros' => $filtrosTexto,
            'data_geracao' => Carbon::now()->format('d/m/Y H:i'),
            'usuario' => Auth::user()->name,
        ];

        $pdf = Pdf::loadView('relatorios.relatorioPDF', $data);

        // Define papel paisagem para caber mais colunas se necessário
        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('relatorio_avancado_' . date('Y-m-d_His') . '.pdf');
    }

    public function visualizarArquivo(Documento $documento)
    {
        // Verifica se o documento pertence ao usuário logado
        if ($documento->user_id !== auth()->id()) {
            abort(403, 'Acesso não autorizado');
        }

        // Obtém a versão mais recente do documento
        $versaoAtual = $documento->ultimaVersao();

        // Se existir versão, usa o arquivo da versão; senão, usa o arquivo do documento original
        if ($versaoAtual) {
            $caminho = storage_path('app/public/' . $versaoAtual->arquivo_path);
            $mimeType = $versaoAtual->mime_type;
        } else {
            $caminho = storage_path('app/public/' . $documento->arquivo_path);
            $mimeType = $documento->mime_type;
        }

        // Verifica se o arquivo existe
        if (!file_exists($caminho)) {
            abort(404, 'Arquivo não encontrado: ' . $caminho);
        }

        // Para documentos Office (DOC/DOCX/XLSX/PPTX), converte para PDF e exibe no navegador
        if ($this->isOfficeDocumentMime($mimeType)) {
            $pdfConvertido = $this->tryConvertOfficeToPdfCached($caminho);
            if ($pdfConvertido && file_exists($pdfConvertido)) {
                $caminho = $pdfConvertido;
                $mimeType = 'application/pdf';
            }
        }

        // Serve o arquivo DIRETAMENTE do servidor para o navegador
        return response()->file($caminho, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline' // Mostra no navegador, não força download
        ]);
    }

    private function isOfficeDocumentMime(?string $mimeType): bool
    {
        if (!$mimeType) {
            return false;
        }

        return in_array($mimeType, [
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'application/vnd.ms-powerpoint',
        ], true);
    }

    private function tryConvertOfficeToPdfCached(string $inputPath): ?string
    {
        try {
            $mtime = @filemtime($inputPath) ?: time();
            $hash = sha1($inputPath . '|' . $mtime);

            $outDir = storage_path('app/temp/previews/' . $hash);
            if (!is_dir($outDir)) {
                mkdir($outDir, 0755, true);
            }

            $expectedPdf = $outDir . DIRECTORY_SEPARATOR . pathinfo($inputPath, PATHINFO_FILENAME) . '.pdf';
            if (file_exists($expectedPdf)) {
                return $expectedPdf;
            }

            $profileDir = storage_path('app/temp/lo-profile/' . $hash);
            if (!is_dir($profileDir)) {
                mkdir($profileDir, 0755, true);
            }

            $soffice = $this->libreOfficeSofficePath();
            $userInstallation = '-env:UserInstallation=' . $this->windowsPathToFileUri($profileDir);

            $process = new Process([
                $soffice,
                '--headless',
                '--nologo',
                '--nolockcheck',
                '--norestore',
                '--invisible',
                '--convert-to',
                'pdf',
                '--outdir',
                $outDir,
                $userInstallation,
                $inputPath,
            ]);
            $process->setTimeout(30);
            $process->run();

            if (!$process->isSuccessful()) {
                Log::warning('LibreOffice falhou ao converter para PDF', [
                    'input' => $inputPath,
                    'outDir' => $outDir,
                    'exitCode' => $process->getExitCode(),
                    'error' => $process->getErrorOutput(),
                    'output' => $process->getOutput(),
                ]);
            }

            if (file_exists($expectedPdf)) {
                return $expectedPdf;
            }

            $candidatos = glob($outDir . DIRECTORY_SEPARATOR . '*.pdf') ?: [];
            return $candidatos[0] ?? null;
        } catch (\Throwable $e) {
            Log::error('Erro ao converter Office para PDF', [
                'input' => $inputPath,
                'exception' => $e->getMessage(),
            ]);
            return null;
        }
    }

    private function libreOfficeSofficePath(): string
    {
        $caminhoPadrao = 'C:\\Program Files\\LibreOffice\\program\\soffice.exe';
        if (file_exists($caminhoPadrao)) {
            return $caminhoPadrao;
        }

        // fallback para quando estiver no PATH
        return 'soffice';
    }

    private function windowsPathToFileUri(string $path): string
    {
        $normalized = str_replace('\\', '/', $path);
        // Garantir formato file:///C:/...
        if (preg_match('/^[A-Za-z]:\//', $normalized) === 1) {
            $normalized = '/' . $normalized;
        }
        // Espaços precisam ser %20 no argumento -env
        $normalized = str_replace(' ', '%20', $normalized);
        return 'file://' . $normalized;
    }
}