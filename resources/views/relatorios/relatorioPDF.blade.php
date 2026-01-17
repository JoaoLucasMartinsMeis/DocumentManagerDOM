<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relatório de Documentos</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #ddd; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .meta-info { font-size: 10px; color: #666; margin-top: 5px; }
        
        .filtros-box { background-color: #f8f9fa; border: 1px solid #ddd; padding: 10px; margin-bottom: 20px; border-radius: 4px; }
        .filtros-title { font-weight: bold; margin-bottom: 5px; font-size: 11px; }
        .filtro-tag { display: inline-block; background: #e9ecef; padding: 2px 6px; border-radius: 3px; margin-right: 5px; margin-bottom: 2px; font-size: 10px; border: 1px solid #ccc; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background-color: #343a40; color: #fff; text-align: left; padding: 8px; font-size: 11px; }
        td { border-bottom: 1px solid #ddd; padding: 8px; vertical-align: middle; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        
        .badge { padding: 2px 5px; border-radius: 3px; font-size: 10px; color: #fff; background-color: #6c757d; }
        .badge-cat { background-color: #17a2b8; }
        
        .footer { position: fixed; bottom: 0; left: 0; right: 0; font-size: 9px; text-align: right; color: #999; border-top: 1px solid #eee; padding-top: 5px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Relatório de Documentos</h1>
        <div class="meta-info">
            Gerado em: {{ $data_geracao }} | Por: {{ $usuario }}
        </div>
    </div>

    @if(count($filtros) > 0)
    <div class="filtros-box">
        <div class="filtros-title">Parâmetros utilizados na busca:</div>
        @foreach($filtros as $filtro)
            <span class="filtro-tag">{{ $filtro }}</span>
        @endforeach
    </div>
    @else
    <div class="filtros-box">
        <div class="filtros-title">Relatório Geral (Sem filtros específicos)</div>
    </div>
    @endif

    <table>
        <thead>
            <tr>
                <th width="30%">Documento</th>
                <th width="15%">Categoria</th>
                <th width="10%">Data Doc.</th>
                <th width="10%">Modificado</th>
                <th width="15%">Localização</th>
                <th width="10%">Ver. (Qtd)</th>
                <th width="10%">Tam.</th>
            </tr>
        </thead>
        <tbody>
            @foreach($documentos as $doc)
            <tr>
                <td>
                    <strong>{{ $doc->nome_documento }}</strong><br>
                    <span style="font-size: 9px; color: #666;">{{ $doc->extensao }}</span>
                </td>
                <td>
                    <span class="badge badge-cat">{{ $doc->categoria->nome ?? 'Sem Categoria' }}</span>
                </td>
                <td>{{ \Carbon\Carbon::parse($doc->data_documento)->format('d/m/Y') }}</td>
                <td>{{ $doc->updated_at->format('d/m/Y') }}</td>
                <td>{{ $doc->localizacao_fisica ?? '-' }}</td>
                <td style="text-align: center">{{ $doc->versoes->count() }}</td>
                <td>{{ number_format($doc->tamanho / 1024, 2) }} KB</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Página gerada automaticamente pelo sistema DOM Documents.
    </div>

</body>
</html>