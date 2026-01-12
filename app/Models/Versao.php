<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Versao extends Model
{
    protected $fillable = [
        'documento_id',
        'user_id',
        'arquivo_path',
        'numero_versao',
    ];

    public function documento()
    {
        return $this->belongsTo(Documento::class);
    }

    public function modificador()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
