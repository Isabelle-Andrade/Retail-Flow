<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Armazenamento extends Model
{
    protected $fillable = [
        'id_armazenamento',
        'alerta',
        'id_produto',
        'tipo',
        'status_refrigeracao',
        'status_armazenamento',
    ];

    public function Produto()
    {
        return $this->belongsTo(Produto::class, 'id_produto');
    }

}
