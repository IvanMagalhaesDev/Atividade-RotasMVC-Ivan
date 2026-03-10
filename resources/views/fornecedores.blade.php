@extends('layouts.app')

@section('title', 'Fornecedores - Sistema Web')

@section('content')
    <div class="card">
        <h1>Detalhes do Fornecedor</h1>
        <p> Área destinada para consultar os dados dos fornecedores</p>
        <hr>

        <ul>
            {{-- Exibindo os dados --}}
            <li><strong>Nome do Fornecedor:</strong> {{ $fornecedor['nome'] }}</li>
            <li><strong>Categoria:</strong> {{ $fornecedor['categoria'] }}</li>

            <li>
                <strong>Status:</strong>

                {{-- Condicional com @if para o status --}}
                @if($fornecedor['status'] == 'ativo')
                    <span style="color: green; font-weight: bold;">Ativo</span>
                @elseif($fornecedor['status'] == 'inativo')
                    <span style="color: red; font-weight: bold;">Inativo</span>
                @else
                    <span style="color: gray;">{{ $fornecedor['status'] }}</span>
                @endif
            </li>
        </ul>

    </div>
@endsection