
@extends('_admin.includes.body')

@section('title', 'Atendimentos')

@section('conteudo_d')

<style>
    .at {
        max-width: 1100px;
        margin: 0 auto;
        padding: 28px 24px;
        color: #1c1917;
        font-size: 14px;
    }

    .at *, .at *::before, .at *::after {
        box-sizing: border-box;
    }

    .at-topo {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .at h1 {
        font-size: 28px;
        font-weight: 700;
        letter-spacing: -.5px;
        margin: 0;
    }

    .at-topo p {
        margin: 4px 0 0;
        color: #78716c;
    }

    .at .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        padding: 0;
        border-radius: 10px;
        border: 1px solid #e7e5e4;
        background: #fff;
        color: #dc2626;
        cursor: pointer;
    }

    .at .btn:hover {
        background: #fef2f2;
        border-color: #fecaca;
    }

    .at svg {
        width: 17px;
        height: 17px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .at-cartao {
        background: #fff;
        border: 1px solid #e7e5e4;
        border-radius: 14px;
        overflow-x: auto;
    }

    .at table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .at th {
        text-align: left;
        background: #fafaf9;
        color: #78716c;
        font-size: 13px;
        font-weight: 600;
        padding: 13px 20px;
        border-bottom: 1px solid #e7e5e4;
        white-space: nowrap;
    }

    .at td {
        padding: 14px 20px;
        border-bottom: 1px solid #f0eeec;
        color: #57534e;
        vertical-align: middle;
    }

    .at tbody tr:hover {
        background: #fafaf9;
    }

    .at .direita {
        text-align: right;
        white-space: nowrap;
    }

    .at .duvida strong,
    .at .responsavel strong {
        display: block;
        color: #1c1917;
        font-weight: 600;
    }

    .at .duvida small,
    .at .responsavel small {
        display: block;
        color: #78716c;
        font-size: 12px;
        margin-top: 4px;
    }

    .at .resposta {
        max-width: 250px;
        line-height: 1.5;
    }

    .at .estado {
        display: inline-flex;
        align-items: center;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
        background: #f5f5f4;
        color: #57534e;
    }

    .at .estado-pendente {
        background: #fef3c7;
        color: #92400e;
    }

    .at .estado-em-andamento {
        background: #dbeafe;
        color: #1e40af;
    }

    .at .estado-concluido {
        background: #dcfce7;
        color: #166534;
    }

    .at-rodape {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 14px 20px;
        color: #78716c;
        font-size: 13px;
    }

    .at .paginacao {
        display: inline-flex;
        gap: 8px;
    }

    .at .paginacao a {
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

    .at .paginacao a:hover {
        background: #fafaf9;
    }

    @media (max-width: 640px) {
        .at {
            padding: 16px 10px;
        }

        .at .opcional {
            display: none;
        }

        .at th, .at td {
            padding: 12px 10px;
        }

        .at .resposta {
            min-width: 180px;
        }
    }
</style>

<div class="at">

    <!-- CABEÇALHO -->
    <div class="at-topo">
        <div>
            <h1>Atendimentos</h1>

            <p>
                {{ $atendimentos->total() }}
                {{ $atendimentos->total() === 1 ? 'atendimento registado' : 'atendimentos registados' }}
                na plataforma.
            </p>
        </div>
    </div>

    <!-- TABELA -->
    <div class="at-cartao">

        <table>

            <thead>
                <tr>
                    <th>Dúvida</th>
                    <th>Administrador</th>
                    <th>Resposta</th>
                    <th>Estado</th>
                    <th class="opcional">Data</th>
                    <th class="direita">Ações</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($atendimentos as $atendimento)

                    <tr>

                        <!-- DÚVIDA -->
                        <td>
                            <div class="duvida">

                                <strong>
                                    {{ \Illuminate\Support\Str::limit($atendimento->duvida?->texto ?? 'Dúvida removida', 65) }}
                                </strong>

                                <small>
                                    Dúvida #{{ $atendimento->duvida_id }}
                                </small>

                            </div>
                        </td>

                        <!-- ADMINISTRADOR -->
                        <td>
                            <div class="responsavel">

                                <strong>
                                    {{ $atendimento->admin?->name ?? 'Administrador removido' }}
                                </strong>

                                <small>
                                    {{ $atendimento->admin?->email ?? 'Sem email' }}
                                </small>

                            </div>
                        </td>

                        <!-- RESPOSTA -->
                        <td>
                            <div class="resposta">
                                {{ \Illuminate\Support\Str::limit($atendimento->resposta ?? 'Ainda sem resposta', 85) }}
                            </div>
                        </td>

                        <!-- ESTADO -->
                        <td>

                            @php
                                $estado = strtolower(str_replace(
                                    [' ', '_'],
                                    '-',
                                    $atendimento->estado ?? 'pendente'
                                ));

                                $classeEstado = match ($estado) {
                                    'pendente' => 'estado-pendente',
                                    'em-andamento' => 'estado-em-andamento',
                                    'concluido', 'concluído', 'resolvido' => 'estado-concluido',
                                    default => '',
                                };
                            @endphp

                            <span class="estado {{ $classeEstado }}">
                                {{ ucfirst(str_replace('-', ' ', $estado)) }}
                            </span>

                        </td>

                        <!-- DATA -->
                        <td class="opcional">
                            {{ $atendimento->created_at?->format('d/m/Y H:i') ?? '—' }}
                        </td>

                        <!-- ELIMINAR -->
                        <td class="direita">

                            <form
                                action="{{ route('dashboard.atendimentos.destroy', $atendimento->id) }}"
                                method="POST"
                                class="form-eliminar"
                            >

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn"
                                    title="Eliminar atendimento"
                                    aria-label="Eliminar atendimento"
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
                        <td colspan="6" style="text-align:center; padding:35px;">
                            Ainda não existem atendimentos registados.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        <!-- RODAPÉ -->
        <div class="at-rodape">

            <span>
                A mostrar
                {{ $atendimentos->firstItem() ?? 0 }}
                a
                {{ $atendimentos->lastItem() ?? 0 }}
                de
                {{ $atendimentos->total() }}
            </span>

            @if ($atendimentos->hasPages())

                <div class="paginacao">

                    @if (!$atendimentos->onFirstPage())
                        <a href="{{ $atendimentos->previousPageUrl() }}">
                            Anterior
                        </a>
                    @endif

                    @if ($atendimentos->hasMorePages())
                        <a href="{{ $atendimentos->nextPageUrl() }}">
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

    // Confirmação antes de eliminar
    document.querySelectorAll('.form-eliminar').forEach(form => {

        form.addEventListener('submit', e => {

            e.preventDefault();

            Swal.fire({

                title: 'Eliminar atendimento?',

                text: 'Este atendimento será eliminado permanentemente. Esta ação não pode ser desfeita.',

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
