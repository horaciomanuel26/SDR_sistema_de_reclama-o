@extends('_admin.layout.body')
@section('title', 'Início')
@section('conteudo')
<div class="container-fluid">
    <div class="row">
        {{-- Cards de resumo --}}
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Usuários</h5>
                    <p class="card-text">Total de usuários: {{ $totalUsers ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Eventos</h5>
                    <p class="card-text">Total de eventos: {{ $totalEvents ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Tickets</h5>
                    <p class="card-text">Total de tickets vendidos: {{ $totalTickets ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Exemplo de tabela --}}
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    Últimos Eventos
                </div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nome do Evento</th>
                                <th>Data</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($events ?? [] as $event)
                            <tr>
                                <td>{{ $event->id }}</td>
                                <td>{{ $event->title }}</td>
                                <td>{{ $event->date }}</td>
                                <td>{{ $event->status }}</td>
                            </tr>
                            @endforeach
                            @if(empty($events))
                            <tr>
                                <td colspan="4" class="text-center">Nenhum evento encontrado</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection