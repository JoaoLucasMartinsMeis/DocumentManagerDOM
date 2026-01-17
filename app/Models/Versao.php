<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Versao extends Model
{
    use HasFactory;

    protected $table = 'versoes';

    protected $fillable = [
        'documento_id',
        'user_id',
        'arquivo_path',
        'numero_versao',
        'mime_type',
        'tamanho',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function documento()
    {
        return $this->belongsTo(Documento::class);
    }

    public function modificador()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    //MÉTODOS AUXILIARES:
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

    public function isAtual()
    {
        return $this->documento->arquivo_path === $this->arquivo_path;
    }

}