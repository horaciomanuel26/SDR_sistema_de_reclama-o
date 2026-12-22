
@extends('_admin.includes.body')

@section('title', 'Categorias')

@section('conteudo_d')

<style>
    .ct {
        max-width: 1100px;
        margin: 0 auto;
        padding: 28px 24px;
        color: #1c1917;
        font-size: 14px;
    }

    .ct *, .ct *::before, .ct *::after {
        box-sizing: border-box;
    }

    .ct-topo {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .ct h1 {
        font-size: 28px;
        font-weight: 700;
        letter-spacing: -.5px;
        margin: 0;
    }

    .ct-topo p {
        margin: 4px 0 0;
        color: #78716c;
    }

    .ct .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 40px;
        padding: 0 15px;
        border-radius: 10px;
        border: 1px solid #e7e5e4;
        background: #fff;
        color: #44403c;
        font: inherit;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
    }

    .ct .btn-principal {
        background: #b91c1c;
        border-color: #b91c1c;
        color: #fff;
    }

    .ct .btn-principal:hover {
        background: #991b1b;
    }

    .ct .btn-icone {
        width: 36px;
        height: 36px;
        padding: 0;
    }

    .ct .btn-perigo {
        color: #dc2626;
    }

    .ct .btn-perigo:hover {
        background: #fef2f2;
        border-color: #fecaca;
    }

    .ct svg {
        width: 17px;
        height: 17px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .ct-cartao {
        background: #fff;
        border: 1px solid #e7e5e4;
        border-radius: 14px;
        overflow-x: auto;
    }

    .ct table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .ct th {
        text-align: left;
        background: #fafaf9;
        color: #78716c;
        font-size: 13px;
        font-weight: 600;
        padding: 13px 20px;
        border-bottom: 1px solid #e7e5e4;
        white-space: nowrap;
    }

    .ct td {
        padding: 14px 20px;
        border-bottom: 1px solid #f0eeec;
        color: #57534e;
        vertical-align: middle;
    }

    .ct tbody tr:hover {
        background: #fafaf9;
    }

    .ct .direita {
        text-align: right;
        white-space: nowrap;
    }

    .ct .categoria strong {
        display: block;
        color: #1c1917;
        font-weight: 600;
    }

    .ct .categoria small {
        display: block;
        color: #78716c;
        font-size: 12px;
        margin-top: 4px;
    }

    .ct .estado {
        display: inline-flex;
        align-items: center;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .ct .estado-ativa {
        background: #dcfce7;
        color: #166534;
    }

    .ct .estado-inativa {
        background: #fee2e2;
        color: #991b1b;
    }

    .ct .quantidade {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 30px;
        height: 28px;
        padding: 0 8px;
        border-radius: 8px;
        background: #f5f5f4;
        color: #44403c;
        font-weight: 600;
    }

    .ct .acoes {
        display: inline-flex;
        gap: 8px;
    }

    .ct .acoes form {
        margin: 0;
    }

    .ct-rodape {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 14px 20px;
        color: #78716c;
        font-size: 13px;
    }

    .ct .paginacao {
        display: inline-flex;
        gap: 8px;
    }

    .ct .paginacao a {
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

    .ct dialog {
        width: min(480px, calc(100% - 32px));
        max-height: 90vh;
        margin: auto;
        padding: 0;
        border: 0;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0,0,0,.25);
        background: #fff;
        color: #1c1917;
    }

    .ct dialog::backdrop {
        background: rgba(28,25,23,.55);
    }

    .ct dialog header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 18px 24px;
        border-bottom: 1px solid #f0eeec;
    }

    .ct dialog h2 {
        font-size: 18px;
        font-weight: 700;
        margin: 0;
    }

    .ct .campos {
        padding: 20px 24px;
        display: grid;
        gap: 15px;
    }

    .ct label {
        display: grid;
        gap: 7px;
        font-size: 13px;
        font-weight: 600;
        color: #44403c;
        margin: 0;
    }

    .ct input:not([type=hidden]),
    .ct textarea,
    .ct select {
        width: 100%;
        min-height: 44px;
        padding: 10px 13px;
        border: 1px solid #d6d3d1;
        border-radius: 10px;
        font: inherit;
        font-weight: 400;
        background: #fff;
        color: #1c1917;
    }

    .ct textarea {
        min-height: 100px;
        resize: vertical;
    }

    .ct input:focus,
    .ct textarea:focus,
    .ct select:focus {
        outline: 3px solid rgba(185,28,28,.15);
        border-color: #b91c1c;
    }

    .ct dialog footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 16px 24px;
        border-top: 1px solid #f0eeec;
        background: #fafaf9;
    }

    @media (max-width: 640px) {
        .ct {
            padding: 16px 10px;
        }

        .ct .opcional {
            display: none;
        }

        .ct th, .ct td {
            padding: 12px 10px;
        }
    }
</style>

<div class="ct">

    <!-- CABEÇALHO -->
    <div class="ct-topo">

        <div>
            <h1>Categorias</h1>

            <p>
                {{ $categorias->total() }}
                {{ $categorias->total() === 1 ? 'categoria registada' : 'categorias registadas' }}
                na plataforma.
            </p>
        </div>

        <button
            type="button"
            class="btn btn-principal"
            onclick="document.getElementById('dlg-novo').showModal()"
        >
            + Nova categoria
        </button>

    </div>

    <!-- TABELA -->
    <div class="ct-cartao">

        <table>

            <thead>
                <tr>
                    <th>Categoria</th>
                    <th>Descrição</th>
                    <th>Estado</th>
                    <th class="opcional">Análises IA</th>
                    <th class="opcional">Data de criação</th>
                    <th class="direita">Ações</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($categorias as $categoria)

                    <tr>

                        <td>
                            <div class="categoria">

                                <strong>{{ $categoria->nome }}</strong>

                                <small>
                                    Categoria #{{ $categoria->id }}
                                </small>

                            </div>
                        </td>

                        <td>
                            {{ \Illuminate\Support\Str::limit($categoria->descricao ?? 'Sem descrição', 75) }}
                        </td>

                        <td>

                            @if ($categoria->estado)

                                <span class="estado estado-ativa">
                                    Ativa
                                </span>

                            @else

                                <span class="estado estado-inativa">
                                    Inativa
                                </span>

                            @endif

                        </td>

                        <td class="opcional">
                            <span class="quantidade">
                                {{ $categoria->analises_ia_count }}
                            </span>
                        </td>

                        <td class="opcional">
                            {{ $categoria->created_at?->format('d/m/Y') ?? '—' }}
                        </td>

                        <td class="direita">

                            <div class="acoes">

                                <!-- EDITAR -->
                                <button
                                    type="button"
                                    class="btn btn-icone"
                                    title="Editar"
                                    aria-label="Editar categoria"
                                    onclick="document.getElementById('dlg-editar-{{ $categoria->id }}').showModal()"
                                >
                                    <svg viewBox="0 0 24 24">
                                        <path d="M4 20h4L19 9a2.8 2.8 0 0 0-4-4L4 16v4z"/>
                                        <path d="M13.5 6.5l4 4"/>
                                    </svg>
                                </button>

                                <!-- ELIMINAR -->
                                <form
                                    action="{{ route('dashboard.categorias.destroy', $categoria->id) }}"
                                    method="POST"
                                    class="form-eliminar"
                                    data-nome="{{ $categoria->nome }}"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-icone btn-perigo"
                                        title="Eliminar"
                                        aria-label="Eliminar categoria"
                                    >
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
                        <td colspan="6" style="text-align:center; padding:35px;">
                            Ainda não existem categorias registadas.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        <!-- RODAPÉ -->
        <div class="ct-rodape">

            <span>
                A mostrar
                {{ $categorias->firstItem() ?? 0 }}
                a
                {{ $categorias->lastItem() ?? 0 }}
                de
                {{ $categorias->total() }}
            </span>

            @if ($categorias->hasPages())

                <div class="paginacao">

                    @if (!$categorias->onFirstPage())
                        <a href="{{ $categorias->previousPageUrl() }}">
                            Anterior
                        </a>
                    @endif

                    @if ($categorias->hasMorePages())
                        <a href="{{ $categorias->nextPageUrl() }}">
                            Seguinte
                        </a>
                    @endif

                </div>

            @endif

        </div>

    </div>

    <!-- MODAIS DE EDIÇÃO -->
    @foreach ($categorias as $categoria)

        <dialog id="dlg-editar-{{ $categoria->id }}">

            <form
                action="{{ route('dashboard.categorias.update', $categoria->id) }}"
                method="POST"
            >

                @csrf
                @method('PUT')

                <header>
                    <h2>Editar categoria</h2>
                </header>

                <div class="campos">

                    <label>
                        Nome da categoria

                        <input
                            type="text"
                            name="nome"
                            value="{{ $categoria->nome }}"
                            maxlength="255"
                            required
                        >
                    </label>

                    <label>
                        Descrição

                        <textarea
                            name="descricao"
                            maxlength="1000"
                            placeholder="Descreva esta categoria..."
                        >{{ $categoria->descricao }}</textarea>
                    </label>

                    <label>
                        Estado

                        <select name="estado" required>

                            <option value="1" @selected($categoria->estado)>
                                Ativa
                            </option>

                            <option value="0" @selected(!$categoria->estado)>
                                Inativa
                            </option>

                        </select>
                    </label>

                </div>

                <footer>

                    <button
                        type="button"
                        class="btn"
                        onclick="this.closest('dialog').close()"
                    >
                        Cancelar
                    </button>

                    <button type="submit" class="btn btn-principal">
                        Guardar alterações
                    </button>

                </footer>

            </form>

        </dialog>

    @endforeach

    <!-- MODAL DE CADASTRO -->
    <dialog id="dlg-novo">

        <form
            action="{{ route('dashboard.categorias.store') }}"
            method="POST"
        >

            @csrf

            <header>
                <h2>Nova categoria</h2>
            </header>

            <div class="campos">

                <label>
                    Nome da categoria

                    <input
                        type="text"
                        name="nome"
                        placeholder="Ex: Tecnologia"
                        maxlength="255"
                        required
                    >
                </label>

                <label>
                    Descrição

                    <textarea
                        name="descricao"
                        maxlength="1000"
                        placeholder="Descreva esta categoria..."
                    ></textarea>
                </label>

                <label>
                    Estado

                    <select name="estado" required>
                        <option value="1" selected>Ativa</option>
                        <option value="0">Inativa</option>
                    </select>
                </label>

            </div>

            <footer>

                <button
                    type="button"
                    class="btn"
                    onclick="this.closest('dialog').close()"
                >
                    Cancelar
                </button>

                <button type="submit" class="btn btn-principal">
                    Cadastrar categoria
                </button>

            </footer>

        </form>

    </dialog>

</div>

<!-- SWEETALERT -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

    // Confirmação antes de eliminar
    document.querySelectorAll('.form-eliminar').forEach(form => {

        form.addEventListener('submit', e => {

            e.preventDefault();

            Swal.fire({

                title: 'Eliminar categoria?',

                text: `A categoria "${form.dataset.nome}" será eliminada permanentemente.`,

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
