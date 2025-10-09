<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Controllers\CadastroController;

class Cadastros extends Model
{
    protected $fillable = [
        'nome',
        'email',    
        'senha',
    ];
}
