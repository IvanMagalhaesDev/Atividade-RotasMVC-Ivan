<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    // Atribuindo null para que o Laravel entenda que os parâmetros são opcionais
    public function index($nome = null, $preco = null)
    {
        // Passando as variáveis para a view. Se não vierem na URL, irão como null.
        return view('produtos', compact('nome', 'preco'));
    }
}