
@extends('_admin.includes.body')

@section('title', 'Dúvidas')

@section('conteudo_d')

<style>
    .dz {
        max-width: 1100px;
        margin: 0 auto;
        padding: 28px 24px;
        color: #1c1917;
        font-size: 14px;
    }

    .dz *, .dz *::before, .dz *::after {
        box-sizing: border-box;
    }

    .dz-topo {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .dz h1 {
        font-size: 28px;
        font-weight: 700;
        letter-spacing: -.5px;
        margin: 0;
    }

    .dz-topo p {
        margin: 4px 0 0;
        color: #78716c;
    }

    .dz .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 38px;
        width: 38px;
        padding: 0;
        border-radius: 10px;
        border: 1px solid #e7e5e4;
        background: #fff;
        color: #dc2626;
        font: inherit;
        cursor: pointer;
    }

    .dz .btn:hover {
        background: #fef2f2;
        border-color: #fecaca;
    }

    .dz svg {
        width: 17px;
        height: 17px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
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
    }

    .dz th {
        text-align: left;
        background: #fafaf9;
        color: #78716c;
        font-size: 13px;
        font-weight: 600;
        padding: 13px 20px;
        border-bottom: 1px solid #e7e5e4;
        white-space: nowrap;
    }

    .dz td {
        padding: 14px 20px;
        border-bottom: 1px solid #f0eeec;
        color: #57534e;
        vertical-align: middle;
    }

    .dz tbody tr:hover {
        background: #fafaf9;
    }

    .dz .direita {
        text-align: right;
        white-space: nowrap;
    }

    .dz .duvida-texto {
        max-width: 380px;
        color: #1c1917;
        font-weight: 500;
        line-height: 1.5;
    }

    .dz .utilizador strong {
        display: block;
        color: #1c1917;
    }

    .dz .utilizador small {
        color: #78716c;
        font-size: 13px;
    }

    .dz .estado {
        display: inline-flex;
        align-items: center;
        padding: 5px 10px;
        border-radius: 20px;
        background: #f5f5f4;
        color: #57534e;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .dz .estado-pendente {
        background: #fef3c7;
        color: #92400e;
    }

    .dz .estado-resolvido {
        background: #dcfce7;
        color: #166534;
    }

    .dz .estado-em-andamento {
        background: #dbeafe;
        color: #1e40af;
    }

    .dz-rodape {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 14px 20px;
        color: #78716c;
        font-size: 13px;
    }

    .dz .paginacao {
        display: inline-flex;
        gap: 8px;
    }

    .dz .paginacao a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 36px;
        padding: 0 14px;
        border: 1px solid #e7e5e4;
        border-radius: 9px;
        color: #44403c;
        background: #fff;
        text-decoration: none;
        font-weight: 600;
    }

    .dz .paginacao a:hover {
        background: #fafaf9;
    }

    @media (max-width: 640px) {
        .dz {
            padding: 16px 10px;
        }

        .dz .opcional {
            display: none;
        }

        .dz th, .dz td {
            padding: 12px 10px;
        }

        .dz .duvida-texto {
            min-width: 180px;
        }
    }
</style>

<div class="dz">

    <!-- CABEÇALHO -->
    <div class="dz-topo">

        <div>
            <h1>Dúvidas</h1>

            <p>
                {{ $duvidas->total() }}
                {{ $duvidas->total() === 1 ? 'dúvida registada' : 'dúvidas registadas' }}
                na plataforma.
            </p>
        </div>

    </div>

    <!-- TABELA -->
    <div class="dz-cartao">

        <table>

            <thead>
                <tr>
                    <th>Dúvida</th>
                    <th>Utilizador</th>
                    <th>Estado</th>
                    <th class="opcional">Data de envio</th>
                    <th class="direita">Ações</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($duvidas as $duvida)

                    <tr>

                        <!-- TEXTO DA DÚVIDA -->
                        <td>
                            <div class="duvida-texto">
                                {{ \Illuminate\Support\Str::limit($duvida->texto, 100) }}
                            </div>
                        </td>

                        <!-- UTILIZADOR -->
                        <td>
                            <div class="utilizador">

                                <strong>
                                    {{ $duvida->usuario?->name ?? 'Utilizador removido' }}
                                </strong>

                                <small>
                                    {{ $duvida->usuario?->email ?? 'Sem email' }}
                                </small>

                            </div>
                        </td>

                        <!-- ESTADO -->
                        <td>

                            @php
                                $estado = strtolower(str_replace(
                                    [' ', '_'],
                                    '-',
                                    $duvida->estado ?? 'pendente'
                                ));

                                $classeEstado = match ($estado) {
                                    'pendente' => 'estado-pendente',
                                    'resolvido', 'concluido', 'concluído' => 'estado-resolvido',
                                    'em-andamento' => 'estado-em-andamento',
                                    default => '',
                                };
                            @endphp

                            <span class="estado {{ $classeEstado }}">
                                {{ ucfirst(str_replace('-', ' ', $estado)) }}
                            </span>

                        </td>

                        <!-- DATA -->
                        <td class="opcional">
                            {{ $duvida->created_at?->format('d/m/Y H:i') ?? '—' }}
                        </td>

                        <!-- AÇÕES -->
                        <td class="direita">

                            <form
                                action="{{ route('dashboard.duvidas.destroy', $duvida->id) }}"
                                method="POST"
                                class="form-eliminar"
                                data-texto="{{ $duvida->texto }}"
                            >

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn"
                                    title="Eliminar dúvida"
                                    aria-label="Eliminar dúvida"
                                >

                                    <svg viewBox="0 0 24 24">
                                        <path d="M4 7h16M10 11v6M14 11v6M5 7l1 13h12l1-13M9 7V4h6v3"/>
                                    </svg>

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" style="text-align:center; padding:35px;">
                            Ainda não existem dúvidas registadas.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        <!-- RODAPÉ -->
        <div class="dz-rodape">

            <span>
                A mostrar
                {{ $duvidas->firstItem() ?? 0 }}
                a
                {{ $duvidas->lastItem() ?? 0 }}
                de
                {{ $duvidas->total() }}
            </span>

            @if ($duvidas->hasPages())

                <div class="paginacao">

                    @if ($duvidas->onFirstPage())
                    @else
                        <a href="{{ $duvidas->previousPageUrl() }}">
                            Anterior
                        </a>
                    @endif

                    @if ($duvidas->hasMorePages())
                        <a href="{{ $duvidas->nextPageUrl() }}">
                            Seguinte
                        </a>
                    @endif

                </div>

            @endif

        </div>

    </div>

</div>

<!-- SWEETALERT -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

    // Confirmação antes de eliminar uma dúvida
    document.querySelectorAll('.form-eliminar').forEach(form => {

        form.addEventListener('submit', e => {

            e.preventDefault();

            Swal.fire({

                title: 'Eliminar dúvida?',

                text: 'Esta dúvida será eliminada permanentemente. Esta ação não pode ser desfeita.',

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

    // Mensagens de sucesso e erro
    @if ($errors->any())

        Swal.fire({
            icon: 'error',
            title: 'Verifique os dados',
            text: @json($errors->first()),
            confirmButtonColor: '#b91c1c'
        });

    @elseif (session('success'))

        Swal.fire({
            icon: 'success',
            title: 'Operação realizada!',
            text: @json(session('success')),
            confirmButtonColor: '#b91c1c'
        });

    @elseif (session('error'))

        Swal.fire({
            icon: 'error',
            title: 'Ocorreu um erro!',
            text: @json(session('error')),
            confirmButtonColor: '#b91c1c'
        });

    @endif

</script>

@endsection
