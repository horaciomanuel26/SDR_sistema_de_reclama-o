
@extends('_admin.includes.body')

@section('title', 'Dúvidas')

@section('conteudo_d')

<style>
    .dz {
        max-width: 1200px;
        margin: auto;
        padding: 28px 24px;
        color: #1c1917;
        font-size: 14px;
    }

    .dz * {
        box-sizing: border-box;
    }

    .dz-topo {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .dz h1 {
        font-size: 26px;
        font-weight: 700;
        margin: 0;
    }

    .dz-topo p {
        color: #78716c;
        margin: 5px 0 0;
    }

    .dz-estatisticas {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        margin-bottom: 22px;
    }

    .dz-stat {
        background: #fff;
        border: 1px solid #e7e5e4;
        border-radius: 13px;
        padding: 18px;
    }

    .dz-stat small {
        color: #78716c;
        display: block;
        margin-bottom: 8px;
    }

    .dz-stat strong {
        font-size: 25px;
        font-weight: 700;
    }

    .dz-cartao {
        background: #fff;
        border: 1px solid #e7e5e4;
        border-radius: 14px;
        overflow-x: auto;
    }

    .dz table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
        min-width: 850px;
    }

    .dz th {
        background: #fafaf9;
        color: #78716c;
        font-size: 12px;
        font-weight: 600;
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #e7e5e4;
        white-space: nowrap;
    }

    .dz td {
        padding: 15px;
        border-bottom: 1px solid #f0eeec;
        vertical-align: middle;
    }

    .dz tbody tr:hover {
        background: #fafaf9;
    }

    .dz-duvida {
        max-width: 280px;
        font-weight: 600;
        color: #292524;
        line-height: 1.5;
    }

    .dz-utilizador strong {
        display: block;
        color: #292524;
    }

    .dz-utilizador small {
        color: #78716c;
    }

    .dz-badge {
        display: inline-flex;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .dz-alta {
        background: #fee2e2;
        color: #991b1b;
    }

    .dz-media {
        background: #fef3c7;
        color: #92400e;
    }

    .dz-baixa {
        background: #dcfce7;
        color: #166534;
    }

    .dz-estado {
        background: #f5f5f4;
        color: #57534e;
    }

    .dz-respondida {
        background: #dcfce7;
        color: #166534;
    }

    .dz-atendimento {
        background: #dbeafe;
        color: #1e40af;
    }

    .dz-pendente {
        background: #fef3c7;
        color: #92400e;
    }

    .dz-acoes {
        display: flex;
        justify-content: flex-end;
        gap: 7px;
    }

    .dz-btn {
        width: 35px;
        height: 35px;
        border: 1px solid #e7e5e4;
        background: #fff;
        color: #57534e;
        border-radius: 9px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        text-decoration: none;
        cursor: pointer;
    }

    .dz-btn:hover {
        background: #f5f5f4;
        color: #b91c1c;
    }

    .dz-btn svg {
        width: 17px;
        height: 17px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
    }

    .dz-rodape {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px;
        color: #78716c;
        gap: 12px;
    }

    .dz-paginacao {
        display: flex;
        gap: 7px;
    }

    .dz-paginacao a {
        padding: 8px 12px;
        border: 1px solid #e7e5e4;
        border-radius: 8px;
        color: #44403c;
        text-decoration: none;
    }

    .dz-vazio {
        text-align: center;
        padding: 45px 15px !important;
        color: #78716c;
    }

    @media(max-width: 700px) {
        .dz {
            padding: 18px 10px;
        }

        .dz-estatisticas {
            grid-template-columns: 1fr;
        }

        .dz-rodape {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<div class="dz">

    <!-- CABEÇALHO -->
    <div class="dz-topo">
        <div>
            <h1>Dúvidas</h1>
            <p>Gestão e acompanhamento das dúvidas analisadas pela IA.</p>
        </div>
    </div>

    <!-- ESTATÍSTICAS -->
    <div class="dz-estatisticas">

        <div class="dz-stat">
            <small>Total de dúvidas</small>
            <strong>{{ $duvidas->total() }}</strong>
        </div>

        <div class="dz-stat">
            <small>Respondidas</small>
            <strong>
                {{ \App\Models\Duvida::where('estado', 'respondida')->count() }}
            </strong>
        </div>

        <div class="dz-stat">
            <small>Em atendimento</small>
            <strong>
                {{ \App\Models\Duvida::where('estado', 'em_atendimento')->count() }}
            </strong>
        </div>

    </div>

    <!-- TABELA -->
    <div class="dz-cartao">

        <table>
            <thead>
                <tr>
                    <th>Dúvida</th>
                    <th>Utilizador</th>
                    <th>Categoria</th>
                    <th>Prioridade</th>
                    <th>Estado</th>
                    <th>Data</th>
                    <th style="text-align:right">Ações</th>
                </tr>
            </thead>

            <tbody>

                @forelse($duvidas as $duvida)

                    @php
                        $prioridade = $duvida->prioridade ?? 'não definida';

                        $classePrioridade = match($prioridade) {
                            'alta' => 'dz-alta',
                            'media' => 'dz-media',
                            'baixa' => 'dz-baixa',
                            default => 'dz-estado'
                        };

                        $estado = $duvida->estado ?? 'recebida';

                        $classeEstado = match($estado) {
                            'respondida', 'encerrada' => 'dz-respondida',
                            'em_atendimento' => 'dz-atendimento',
                            'recebida', 'em_analise', 'erro_analise' => 'dz-pendente',
                            default => 'dz-estado'
                        };
                    @endphp

                    <tr>

                        <!-- DÚVIDA -->
                        <td>
                            <div class="dz-duvida">
                                {{ \Illuminate\Support\Str::limit($duvida->texto, 85) }}
                            </div>
                        </td>

                        <!-- UTILIZADOR -->
                        <td>
                            <div class="dz-utilizador">
                                <strong>
                                    {{ $duvida->usuario?->name ?? 'Utilizador removido' }}
                                </strong>
                                <small>
                                    {{ $duvida->usuario?->email ?? 'Sem email' }}
                                </small>
                            </div>
                        </td>

                        <!-- CATEGORIA -->
                        <td>
                            {{ $duvida->categoria?->nome ?? 'Não classificada' }}
                        </td>

                        <!-- PRIORIDADE -->
                        <td>
                            <span class="dz-badge {{ $classePrioridade }}">
                                {{ ucfirst($prioridade) }}
                            </span>
                        </td>

                        <!-- ESTADO -->
                        <td>
                            <span class="dz-badge {{ $classeEstado }}">
                                {{ ucfirst(str_replace('_', ' ', $estado)) }}
                            </span>
                        </td>

                        <!-- DATA -->
                        <td>
                            {{ $duvida->created_at?->format('d/m/Y H:i') ?? '—' }}
                        </td>

                        <!-- AÇÕES -->
                        <td>
                            <div class="dz-acoes">

                                <a href="{{ route('dashboard.duvidas.show', $duvida->id) }}"
                                   class="dz-btn"
                                   title="Ver detalhes">

                                    <svg viewBox="0 0 24 24">
                                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>

                                </a>

                                <form action="{{ route('dashboard.duvidas.destroy', $duvida->id) }}"
                                      method="POST"
                                      class="form-eliminar">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="dz-btn"
                                            title="Eliminar">

                                        <svg viewBox="0 0 24 24">
                                            <path d="M4 7h16M10 11v6M14 11v6M5 7l1 13h12l1-13M9 7V4h6v3"/>
                                        </svg>

                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="dz-vazio">
                            Ainda não existem dúvidas registadas.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

        <!-- RODAPÉ -->
        <div class="dz-rodape">

            <span>
                A mostrar {{ $duvidas->firstItem() ?? 0 }}
                a {{ $duvidas->lastItem() ?? 0 }}
                de {{ $duvidas->total() }} dúvidas
            </span>

            <div class="dz-paginacao">
                {{ $duvidas->links() }}
            </div>

        </div>

    </div>

</div>

<!-- SWEETALERT -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.querySelectorAll('.form-eliminar').forEach(form => {

        form.addEventListener('submit', function(e) {

            e.preventDefault();

            Swal.fire({
                title: 'Eliminar dúvida?',
                text: 'Esta ação não poderá ser desfeita.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#b91c1c',
                confirmButtonText: 'Sim, eliminar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            }).then(resultado => {

                if (resultado.isConfirmed) {
                    form.submit();
                }

            });

        });

    });

    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Sucesso!',
            text: @json(session('success')),
            confirmButtonColor: '#b91c1c'
        });
    @endif
</script>

@endsection
