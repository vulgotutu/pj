<?php

namespace App\Http\Controllers;

use App\Models\projeto;
use Illuminate\Http\Request;

class ProjetoController extends Controller
{
    public function cadasTroInicial(){
        
        if( app()->environment('local') )
        {
            # criar o nosso cadastro inicial
            # acesso direto à classe estática Novidades
            login::create([
                'nome' => 'Arthur',
                'email' => 'maycon.aguerra@senacsp.edu.br',
                'senha' => '1234',
                'data_criacao' => date('Y-m-d h:i:s'),
            ]);

            # chamada do método desta classe
            $this->dadosTeste();
        }

    }

    public function dadosTeste(){

        # instancia a classe Faker()
        $faker = Faker::create();
        
        # realizar 10 cadastros por vez
        for ( $i=0; $i < 10; $i++ ){

            Novidades::create([
                'nome' =>  $faker->name();
                'email' => $faker->unique()->safeEmail(),
                'senha' => $faker->text();
                'data_criacao' => date('Y-m-d h:i:s'),
            ]);

        }

    }

    public function index()
    {
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $form)
{
    # validação dos dados
    $dadosValidados = $form->validate([
        'nome'  => 'required|string|max:100',
        'email' => 'required|email|max:64|unique:novidades,email',
    ], [
        'nome.required'   => 'O nome é obrigatório.',
        'email.unique'    => 'E-mail já cadastrado.',
    ]);

    # insere os dados no banco
    Novidades::create([
        'nome'  => $dadosValidados['nome'],
        'email' => $dadosValidados['email'],
    ]);

    return redirect()->route('novidades')
                     ->with('success', 'Cadastro realizado com sucesso!');
}


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(projeto $projeto)
    {

        projetos::where('sobre');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(projeto $projeto)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, projeto $projeto)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(projeto $projeto)
    {
        //
    }
}
