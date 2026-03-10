<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FornecedorController extends Controller
{
    // Recebendo os parâmetros da URL na mesma ordem em que foram definidos na rota
    public function index($nome, $status, $categoria)
    {
        // Criando um array com os dados recebidos
        $fornecedor = [
            'nome' => $nome,
            'status' => $status,
            'categoria' => $categoria
        ];

        // Enviando os dados para a view
        return view('fornecedores', compact('fornecedor'));
    }
}