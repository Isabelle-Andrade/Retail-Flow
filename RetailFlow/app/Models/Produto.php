<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    protected $fillable = [
        'id_produto',
        'codigo',
        'nome',
        'fabricante',
        'id_fornecedor',
        'quantidade',
        'categoria',
        'data_validade',
        'tempo_armazenamento',
    ];

    public function Fornecedor()
    {
        return $this->belongsTo(Fornecedor::class, 'id_fornecedor');
    }
}
