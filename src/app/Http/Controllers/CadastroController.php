<?php

namespace App\Http\Controllers;

use App\Models\Cadastros;
use Illuminate\Http\Request;

class CadastroController extends Controller
{
    /**
     * Exibe a lista de cadastros (página de confirmação).
     */
    public function index()
    {
        return view('cadastrar');
    }

    public function edita()
    {   
        $registros = Cadastros::all();

        return view('usuarios', ['dados' => $registros]);
    }

    /**
     * Cria um novo cadastro.
     */
    public function create(Request $form){
  
        $dadosValidados = $form->validate([
            'nome'  => 'required|string|max:85',
            'email' => 'required|email|max:64|unique:cadastros,email',
            'senha' => 'required|string|max:85'
        ], [
            'email.unique' => 'E-mail já cadastrado.',
        ]);


        Cadastros::create([
            'email' => $dadosValidados['email'],
            'nome'  => $dadosValidados['nome'],
            'senha' => bcrypt($dadosValidados['senha']),
        ]);

        
        return redirect()->route('cadastros')->with('success', 'Cadastro realizado com sucesso!');
    }

    public function edit( Cadastros $cadastros, $id= null)
    {
        # acessando diretamente o model
        # $item = \App\Models\Novidades::where('id_news','5')->first();

        # acessando usando a instância da classe
        # $item = $novidades -> where('id_news','5')->first();

        # Recebe o parâmetro id através da Rota
        # busca os dados no banco
        $item = Cadastros::where('id', $id )->first();

        # manter os dados da tabela
        $todos = Cadastros::all();

        # retona a view com os dados
        return view('usuarios',[ 'edita' => $item, 'dados' => $todos ]);
    }

}
