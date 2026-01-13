<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Models\Categoria;
use App\Models\Versao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DocumentoController extends Controller
{
    // ====================
    // 1. LISTAR DOCUMENTOS
    // ====================
    public function index(Request $request)
    {
        // A: Pegar apenas documentos DO USUÁRIO ATUAL
        // (Não precisa bloquear outros, cada um vê só os seus)
        $query = Documento::where('user_id', Auth::id())
            ->with(['categoria']) // Trazer categoria junto
            ->orderBy('created_at', 'desc'); // Mais novos primeiro

        // ========== FILTROS (OBRIGATÓRIOS PARA RELATÓRIOS) ==========

        // FILTRO 1: Por nome do documento
        if ($request->filled('nome')) {
            // Busca parcial: "con" encontra "contrato", "documento"
            $query->where('nome_documento', 'like', '%' . $request->nome . '%');
        }

        // FILTRO 2: Por DATA DO DOCUMENTO (data_documento)
        // Ex: Documentos DE 2020, mas adicionados hoje
        if ($request->filled('data_doc_inicio')) {
            $query->whereDate('data_documento', '>=', $request->data_doc_inicio);
        }
        if ($request->filled('data_doc_fim')) {
            $query->whereDate('data_documento', '<=', $request->data_doc_fim);
        }

        // FILTRO 3: Por DATA DE CADASTRO NO SISTEMA (created_at)
        // Ex: Documentos cadastrados NA ÚLTIMA SEMANA
        if ($request->filled('data_sis_inicio')) {
            $query->whereDate('created_at', '>=', $request->data_sis_inicio);
        }
        if ($request->filled('data_sis_fim')) {
            $query->whereDate('created_at', '<=', $request->data_sis_fim);
        }

        // FILTRO 4: Por categoria
        if ($request->filled('categoria_id')) {
            $query->where('categoria_id', $request->categoria_id);
        }

        // FILTRO 5: Por tipo de arquivo (baseado no MIME Type)
        if ($request->filled('tipo')) {
            $tipos = [
                'pdf' => 'application/pdf',
                'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'png' => 'image/png',
                'jpg' => 'image/jpeg', // jpeg e jpg são iguais
            ];

            if (isset($tipos[$request->tipo])) {
                $query->where('mime_type', $tipos[$request->tipo]);
            }
        }

        // ========== PAGINAÇÃO ==========
        // Mostra 10 documentos por página
        $documentos = $query->paginate(10);

        // Traz todas categorias para o filtro
        $categorias = Categoria::all();

        // Retorna a view com os documentos filtrados
        return view('documentos.index', compact('documentos', 'categorias'));
    }

    // ====================
    // 2. FORMULÁRIO DE NOVO DOCUMENTO
    // ====================
    public function create()
    {
        // Mostrar formulário para criar novo documento
        $categorias = Categoria::all();

        // BÔNUS: Se veio de "nova versão", já vem com documento pré-selecionado
        $documentoOriginal = null;
        if (request()->has('de_documento_id')) {
            $documentoOriginal = Documento::find(request('de_documento_id'));
        }

        return view('documentos.create', compact('categorias', 'documentoOriginal'));
    }

    // ====================
    // 3. SALVAR NOVO DOCUMENTO (UPLOAD)
    // ====================
    public function store(Request $request)
    {
        // ========== VALIDAÇÃO DO FORMULÁRIO ==========
        $request->validate([
            'nome_documento' => 'required|string|max:255',
            'data_documento' => 'required|date',
            'localizacao_fisica' => 'nullable|string|max:255',
            'categoria_id' => 'nullable|exists:categorias,id',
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
        $caminho = $arquivo->storeAs('documentos', $nomeUnico, 'public');
        // Agora tem uma cópia em: storage/app/public/documentos/a1b2c3d4.pdf

        // ========== SALVAR NO BANCO DE DADOS ==========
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
            'observacoes' => 'Versão inicial',
        ]);

        // ========== REDIRECIONAR COM MENSAGEM ==========
        return redirect()->route('documentos.index')
            ->with('success', 'Documento cadastrado com sucesso!');
    }

    // ====================
    // 4. VISUALIZAR DOCUMENTO
    // ====================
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

    // ====================
    // 5. VISUALIZAR DOCX
    // ====================
    private function visualizarNoGoogleDocs(Documento $documento)
    {
        // URL pública do arquivo (OBRIGATÓRIO para o Google)
        $urlPublica = asset('storage/' . $documento->arquivo_path);

        return view('documentos.viewer-docs', [
            'url' => $urlPublica,
            'documento' => $documento
        ]);
    }

    // ====================
    // 6. VISUALIZAÇÃO DIRETA NO NAVEGADOR
    // ====================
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

    // ====================
    // 7. FORMULÁRIO DE EDIÇÃO (APENAS METADADOS)
    // ====================
    public function edit(Documento $documento)
    {
        // Verificar permissão simples
        if ($documento->user_id !== Auth::id()) {
            abort(403, 'Acesso não autorizado');
        }

        $categorias = Categoria::all();
        return view('documentos.edit', compact('documento', 'categorias'));
    }

    // ====================
    // 8. ATUALIZAR METADADOS (NÃO CRIA NOVA VERSÃO)
    // ====================
    public function update(Request $request, Documento $documento)
    {
        if ($documento->user_id !== Auth::id()) {
            abort(403, 'Acesso não autorizado');
        }

        // Validação apenas dos metadados
        $request->validate([
            'nome_documento' => 'required|string|max:255',
            'data_documento' => 'required|date',
            'localizacao_fisica' => 'nullable|string|max:255',
            'categoria_id' => 'nullable|exists:categorias,id',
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

    // ====================
    // 9. EXCLUIR DOCUMENTO
    // ====================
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

    // ====================
    // 10. NOVA VERSÃO (ALTERNATIVA À EDIÇÃO DIRETA)
    // ====================
    public function novaVersao(Request $request, Documento $documento)
    {
        if ($documento->user_id !== Auth::id()) {
            abort(403, 'Acesso não autorizado');
        }

        // Validação do NOVO arquivo
        $request->validate([
            'arquivo' => 'required|file|mimes:pdf,docx,png,jpg,jpeg|max:10240',
            'observacoes' => 'nullable|string|max:500',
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
            'observacoes' => $request->observacoes ?? "Versão {$proximaVersao}",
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

    // ====================
    // 11. DOWNLOAD
    // ====================
    public function download(Documento $documento)
    {
        if ($documento->user_id !== Auth::id()) {
            abort(403, 'Acesso não autorizado');
        }

        // Força o download do arquivo
        return Storage::disk('public')->download(
            $documento->arquivo_path, // Caminho do arquivo
            $documento->nome_documento . '.' . $documento->extensao // Nome do download
        );
    }

    // ====================
    // 12. RELATÓRIOS
    // ====================
    public function relatorios(Request $request)
    {
        // Query base - documentos do usuário
        $query = Documento::where('user_id', Auth::id())
            ->with(['categoria'])
            ->orderBy('created_at', 'desc');

        // ========== FILTROS PARA RELATÓRIO ==========

        // PERÍODO OBRIGATÓRIO: Data do documento
        if ($request->filled('data_inicio') && $request->filled('data_fim')) {
            $query->whereBetween('data_documento', [
                $request->data_inicio,
                $request->data_fim
            ]);
        }

        // PERÍODO OPCIONAL: Data de cadastro
        if ($request->filled('cadastro_inicio') && $request->filled('cadastro_fim')) {
            $query->whereBetween('created_at', [
                $request->cadastro_inicio,
                $request->cadastro_fim
            ]);
        }

        // ========== EXPORTAÇÃO (DIFERENCIAL) ==========
        if ($request->has('exportar') && $request->exportar == 'csv') {
            return $this->exportarRelatorioCSV($query->get());
        }

        if ($request->has('exportar') && $request->exportar == 'pdf') {
            return $this->exportarRelatorioPDF($query->get());
        }

        // ========== VISUALIZAÇÃO NA TELA ==========
        $documentos = $query->paginate(20);

        return view('documentos.relatorios', compact('documentos'));
    }

    // ====================
    // 13. EXPORTAR CSV
    // ====================
    private function exportarRelatorioCSV($documentos)
    {
        $filename = "relatorio_documentos_" . date('Y-m-d') . ".csv";

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($documentos) {
            $file = fopen('php://output', 'w');

            // Cabeçalho CSV
            fputcsv($file, [
                'Nome do Documento',
                'Data do Documento',
                'Data de Cadastro',
                'Categoria',
                'Tipo',
                'Tamanho',
                'Localização Física'
            ]);

            // Dados
            foreach ($documentos as $doc) {
                fputcsv($file, [
                    $doc->nome_documento,
                    $doc->data_documento->format('d/m/Y'),
                    $doc->created_at->format('d/m/Y H:i'),
                    $doc->categoria->nome ?? 'Sem categoria',
                    strtoupper($doc->extensao),
                    $doc->tamanhoFormatado(),
                    $doc->localizacao_fisica ?? 'Não informado'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ====================
    // 14. EXPORTAR PDF
    // ====================
    private function exportarRelatorioPDF($documentos)
    {
        // Para PDF, instale: composer require barryvdh/laravel-dompdf
        // Depois: return PDF::loadView(...)->download();

        // Por enquanto, retorna mensagem
        return back()->with('info', 'Exportação PDF em desenvolvimento. Use CSV por enquanto.');
    }
}