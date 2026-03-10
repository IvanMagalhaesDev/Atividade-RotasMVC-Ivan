@extends('layouts.app')

@section('title', 'Clientes - Sistema Web')

@section('content')
    <div class="card">
        <h1>Lista de Clientes</h1>
        <p>Confira abaixo a nossa base de clientes cadastrados no sistema.</p>

        <hr>

        {{-- Condicional para checar se o array está vazio --}}
        @if(empty($clientes))
            <p><strong>Aviso:</strong>Aviso: Nenhum cliente cadastrado no momento.</p>
        @else
            <ul>
                {{-- Laço de repetição para exibir os registros --}}
                @foreach($clientes as $cliente)
                    <li>
                        <strong>Nome:</strong> {{ $cliente['nome'] }} |
                        <strong>Cidade:</strong> {{ $cliente['cidade'] }} |
                        <strong>Status:</strong>

                        {{-- Exemplo de condicional simples para formatar o status --}}
                        @if($cliente['status'] == 'Ativo')
                            <span style="color: green;">{{ $cliente['status'] }}</span>
                        @else
                            <span style="color: red;">{{ $cliente['status'] }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection