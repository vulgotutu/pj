<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CadastroController;
use App\Http\Controllers\ProjetoController;

Route::get('/', function () {
    return view('index');
})->name('index');

Route::get('/acessibilidade', fn() => view('acessibilidade'))->name('acessibilidade');
Route::get('/ajuda', fn() => view('ajuda'))->name('ajuda');
Route::get('/aprenda', fn() => view('aprenda'))->name('aprenda');
Route::get('/comunidade', fn() => view('comunidade'))->name('comunidade');
Route::get('/contato', fn() => view('contato'))->name('contato');
Route::get('/login', fn() => view('login'))->name('login');
Route::get('/sobre', fn() => view('sobre'))->name('sobre');

# Rota para cadastrar
Route::post('/cadastrar', [CadastroController::class, 'create'])->name('cadastrar');

# Página de confirmação / listagem de cadastros
Route::get('/cadastros', [CadastroController::class, 'index'])->name('cadastros');

# Rotas de projetos
Route::get('/sobre/cadastrar', fn() => view('projetos'))->name('projetos');
Route::post('/projetos', [ProjetoController::class, 'create']);
Route::get('/dev/faker', [ProjetoController::class, 'dadosTeste']);



Route::get('/user/{id?}', [CadastroController::class, 'edit'])->name('cadastros.editar');
Route::get('/user', [CadastroController::class, 'edita'])->name('cadastros.edita');