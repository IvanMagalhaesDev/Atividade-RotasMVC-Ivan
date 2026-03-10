@extends('layouts.app')

@section('title', 'Produtos - Sistema Web')

@section('content')
    <div class="card">
        <h1>Detalhes do Produto</h1>
        <p>Área destinada à consulta de produtos do sistema.</p>

        <hr>

        {{-- Verificando se os parâmetros foram passados na URL --}}
        @if($nome && $preco)
            <div style="background-color: #e6f2ff; padding: 15px; border-radius: 5px;">
                <h3>Produto Encontrado:</h3>
                <ul>
                    <li><strong>Nome do Produto:</strong> {{ $nome }}</li>
                    <li><strong>Preço:</strong> R$ {{ number_format($preco, 2, ',', '.') }}</li>
                </ul>
            </div>
        @else
            <div style="background-color: #ffe6e6; padding: 15px; border-radius: 5px;">
                <h3>Aviso</h3>
                <p>Nenhum produto específico foi selecionado para exibição.</p>
                <p>Acesse a URL adicionando os parâmetros, por exemplo:
                        <strong>/app/produtos/Notebook/4500.50</strong></p>
            </div>
        @endif
    </div>
@endsection