<?php

namespace App\Models;

use App\Models\Categoria;
use App\Models\User;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    use HasFactory;
    protected $fillable = [
        'nome_documento',
        'data_documento',
        'localizacao_fisica',
        'arquivo_path',
        'mime_type',
        'tamanho',
        'categoria_id',
        'user_id',
    ];

    protected $casts = [
        'data_documento' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function criador()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function versoes()
    {
        return $this->hasMany(Versao::class)->orderBy('numero_versao', 'desc');
    }


    //MÉTODOS AUXILIARES:
    public function ultimaVersao()
    {
        return $this->versoes()->first();
    }

    public function proximaVersao()
    {
        $ultima = $this->versoes()->max('numero_versao');
        return $ultima ? $ultima + 1 : 1;
    }

    public function tamanhoFormatado()
    {
        $bytes = $this->tamanho;
        if ($bytes == 0)
            return '0 B';

        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;

        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }

    public function icone()
    {
        $mimeToIcon = [
            'application/pdf' => '📕',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => '📘',
            'image/png' => '🖼️',
            'image/jpeg' => '🖼️',
            'image/jpg' => '🖼️',
        ];

        return $mimeToIcon[$this->mime_type] ?? '📄';
    }

    public function podeVisualizar()
    {
        $visualizaveis = [
            'application/pdf',
            'image/png',
            'image/jpeg',
            'image/jpg',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document', // DOCX!
        ];

        return in_array($this->mime_type, $visualizaveis);
    }

    public function dataFormatada($campo = 'data_documento')
    {
        return $this->$campo
            ? $this->$campo->format('d/m/Y')
            : null;
    }


    public function getExtensaoAttribute()
    {
        $mimeToExt = [
            'application/pdf' => 'pdf',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
            'image/png' => 'png',
            'image/jpeg' => 'jpg',
            'image/jpg' => 'jpg',
        ];

        return $mimeToExt[$this->mime_type] ?? 'bin';
    }
}
