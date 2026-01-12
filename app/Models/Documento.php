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
        'categoria_id',
        'user_id',
    ];

    protected $casts = [
        'data_documento' => 'date',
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
        return $this->hasMany(Versao::class);
    }


}

