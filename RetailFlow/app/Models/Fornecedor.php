<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fornecedor extends Model
{
     protected $fillable = [
        'id_fornecedor',
        'codigo',
        'nome',
        'contato',
        'preco',
        'quantidade',
    ];

}
