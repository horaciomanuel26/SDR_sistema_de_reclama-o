
@extends('_admin.includes.body')

@section('title', 'Dashboard')

@section('conteudo_d')
    <main>
        <div class="topo">
            <div>
                <span class="badge">Painel de gestão</span>
                <h1>Visão geral do <span>atendimento.</span></h1>
                <p class="sub">Resumo das dúvidas recebidas e analisadas pela IA.</p>
            </div>

            <a class="btn" href="{{ route('dashboard.duvidas.index') }}" style="text-decoration:none">
                Ver dúvidas
            </a>
        </div>

        <section class="cards">

            <div class="card">
                <div class="icone">
                    <svg viewBox="0 0 24 24">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                    </svg>
                </div>
                <small>Total de dúvidas</small>
                <strong>{{ $total }}</strong>
                <em>+{{ $estaSemana }} esta semana</em>
            </div>

            <div class="card">
                <div class="icone">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3" />
                        <line x1="12" y1="17" x2="12.01" y2="17" />
                    </svg>
                </div>
                <small>Por atender</small>
                <strong>{{ $novas }}</strong>
                <em>Estado: recebida</em>
            </div>

            <div class="card">
                <div class="icone">
                    <svg viewBox="0 0 24 24">
                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                        <line x1="12" y1="9" x2="12" y2="13" />
                        <line x1="12" y1="17" x2="12.01" y2="17" />
                    </svg>
                </div>
                <small>Prioridade alta (IA)</small>
                <strong>{{ $prioridadeAlta }}</strong>
                <em>Classificadas pela IA</em>
            </div>

            <div class="card">
                <div class="icone">
                    <svg viewBox="0 0 24 24">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                </div>
                <small>Resolvidas</small>
                <strong>{{ $resolvidas }}</strong>
                <em>{{ $taxaResolucao }}% de resolução</em>
            </div>

        </section>

        <section class="grid">

            <div class="card">
                <span class="eyebrow">Evolução</span>
                <h3>Dúvidas por mês</h3>
                <div class="bars" id="bars"></div>
            </div>

            <div class="card">
                <span class="eyebrow">Atividade</span>
                <h3>Dúvidas recentes</h3>

                <div class="scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>Cliente</th>
                                <th>Categoria</th>
                                <th>Prioridade</th>
                                <th>Estado</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($recentes as $duvida)
                                <tr>
                                    <td>
                                        {{ $duvida->usuario?->name ?? '—' }}
                                    </td>

                                    <td>
                                        {{ $duvida->categoria?->nome ?? 'Não classificada' }}
                                    </td>

                                    <td>
                                        {{ $duvida->prioridade
                                            ? ucfirst($duvida->prioridade)
                                            : 'Pendente' }}
                                    </td>

                                    <td>
                                        <span class="tag">
                                            {{ ucfirst(str_replace('_', ' ', $duvida->estado)) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">Ainda sem dúvidas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </section>
    </main>
@endsection

@push('scripts')
    <script>
        const dados = @json($meses);

        const barras = document.getElementById('bars');

        if (barras) {
            const max = Math.max(...dados.map(d => d[1]), 1);

            barras.innerHTML = dados.map(function (d) {
                const altura = d[1] > 0 ? (d[1] / max * 85) : 0;

                return `
                    <div class="bar">
                        <i style="height: ${altura}%"></i>
                        ${d[0]}
                    </div>
                `;
            }).join('');
        }
    </script>
@endpush
