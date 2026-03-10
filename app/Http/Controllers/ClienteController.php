<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = [
            ['nome' => 'Rafael Maciel', 'cidade' => 'Boa Viagem', 'status' => 'Ativo'],
            ['nome' => 'Erlano Benevides', 'cidade' => 'Boa Viagem', 'status' => 'Ativo'],
            ['nome' => 'Marcos Barros', 'cidade' => 'Madalena', 'status' => 'Inativo'],
            ['nome' => 'Davi Nascimento', 'cidade' => 'Madalena', 'status' => 'Ativo']
        ];

        // Teste com array vazio
        // $clientes = [];

        // Retorna a view 'clientes.blade.php' passando o array de clientes
        return view('clientes', compact('clientes'));
    }
}