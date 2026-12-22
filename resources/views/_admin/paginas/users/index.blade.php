@extends('_admin.includes.body')

@section('title', 'Utilizadores')

@section('conteudo_d')

{{-- Página autónoma: não precisa de Bootstrap, Tailwind nem de fontes de ícones --}}
<style>
    .uz { max-width:1100px; margin:0 auto; padding:28px 24px; color:#1c1917; font-size:14px; }
    .uz *, .uz *::before, .uz *::after { box-sizing:border-box; }

    .uz-topo { display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap; margin-bottom:22px; }
    .uz h1 { font-size:28px; font-weight:700; letter-spacing:-.5px; margin:0; }
    .uz-topo p { margin:4px 0 0; color:#78716c; }

    .uz .btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; height:42px; padding:0 18px; border-radius:10px; border:1px solid #e7e5e4; background:#fff; color:#44403c; font:inherit; font-weight:600; cursor:pointer; text-decoration:none; }
    .uz .btn-principal { background:#b91c1c; border-color:#b91c1c; color:#fff; }
    .uz .btn-principal:hover { background:#991b1b; }
    .uz .btn-icone { width:36px; height:36px; padding:0; }
    .uz .btn-perigo { color:#dc2626; }
    .uz .btn-perigo:hover { background:#fef2f2; border-color:#fecaca; }
    .uz svg { width:17px; height:17px; fill:none; stroke:currentColor; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; }

    .uz-cartao { background:#fff; border:1px solid #e7e5e4; border-radius:14px; overflow-x:auto; }
    .uz table { width:100%; border-collapse:collapse; margin:0; }
    .uz th { text-align:left; background:#fafaf9; color:#78716c; font-size:13px; font-weight:600; padding:13px 20px; border-bottom:1px solid #e7e5e4; }
    .uz td { padding:14px 20px; border-bottom:1px solid #f0eeec; color:#57534e; vertical-align:middle; }
    .uz tbody tr:hover { background:#fafaf9; }
    .uz .direita { text-align:right; white-space:nowrap; }
    .uz .pessoa { display:flex; align-items:center; gap:12px; }
    .uz .avatar { width:42px; height:42px; flex:0 0 42px; border-radius:50%; background:#fee2e2; color:#b91c1c; display:grid; place-items:center; font-weight:700; }
    .uz .pessoa strong { display:block; color:#1c1917; }
    .uz .pessoa small { color:#78716c; font-size:13px; }
    .uz .acoes { display:inline-flex; gap:8px; }
    .uz .acoes form { margin:0; }
    .uz-rodape { display:flex; justify-content:space-between; align-items:center; gap:12px; padding:14px 20px; color:#78716c; font-size:13px; }

    .uz dialog { width:min(440px, calc(100% - 32px)); max-height:90vh; margin:auto; padding:0; border:0; border-radius:16px; box-shadow:0 20px 60px rgba(0,0,0,.25); background:#fff; color:#1c1917; }
    .uz dialog::backdrop { background:rgba(28,25,23,.55); }
    .uz dialog header { display:flex; justify-content:space-between; align-items:center; padding:18px 24px; border-bottom:1px solid #f0eeec; }
    .uz dialog h2 { font-size:18px; font-weight:700; margin:0; }
    .uz .campos { padding:20px 24px; display:grid; gap:14px; }
    .uz label { display:grid; gap:6px; font-size:13px; font-weight:600; color:#44403c; margin:0; }
    .uz input:not([type=hidden]) { width:100%; height:44px; padding:0 13px; border:1px solid #d6d3d1; border-radius:10px; font:inherit; font-weight:400; background:#fff; }
    .uz input:focus { outline:3px solid rgba(185,28,28,.15); border-color:#b91c1c; }
    .uz dialog footer { display:flex; justify-content:flex-end; gap:10px; padding:16px 24px; border-top:1px solid #f0eeec; background:#fafaf9; }

    @media (max-width:640px) {
        .uz { padding:16px 10px; }
        .uz .opcional { display:none; }
        .uz th, .uz td { padding:12px 10px; }
        .uz .avatar { display:none; }
        .uz .pessoa small { word-break:break-all; }
    }
</style>

<div class="uz">

    <div class="uz-topo">
        <div>
            <h1>Utilizadores</h1>
            <p>{{ $usuarios->total() }} {{ $usuarios->total() === 1 ? 'conta registada' : 'contas registadas' }} na plataforma.</p>
        </div>
        <button type="button" class="btn btn-principal" onclick="document.getElementById('dlg-novo').showModal()">
            + Novo utilizador
        </button>
    </div>

    <div class="uz-cartao">
        <table>
            <thead>
                <tr>
                    <th>Utilizador</th>
                    <th class="opcional">ID</th>
                    <th class="opcional">Data de cadastro</th>
                    <th class="direita">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($usuarios as $usuario)
                    <tr>
                        <td>
                            <div class="pessoa">
                                <span class="avatar">{{ mb_strtoupper(mb_substr($usuario->name, 0, 1)) }}</span>
                                <div>
                                    <strong>{{ $usuario->name }}</strong>
                                    <small>{{ $usuario->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td class="opcional">#{{ $usuario->id }}</td>
                        <td class="opcional">{{ $usuario->created_at?->format('d/m/Y') ?? '—' }}</td>
                        <td class="direita">
                            <div class="acoes">
                                <button type="button" class="btn btn-icone" title="Editar" aria-label="Editar utilizador"
                                        onclick="document.getElementById('dlg-{{ $usuario->id }}').showModal()">
                                    <svg viewBox="0 0 24 24"><path d="M4 20h4L19 9a2.8 2.8 0 0 0-4-4L4 16v4z"/><path d="M13.5 6.5l4 4"/></svg>
                                </button>
                                <form action="{{ route('dashboard.users.destroy', $usuario->id) }}" method="POST"
                                      class="form-eliminar" data-nome="{{ $usuario->name }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-icone btn-perigo" title="Eliminar" aria-label="Eliminar utilizador">
                                        <svg viewBox="0 0 24 24"><path d="M4 7h16M10 11v6M14 11v6M5 7l1 13h12l1-13M9 7V4h6v3"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">Ainda não há utilizadores. Clique em “Novo utilizador” para criar o primeiro.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="uz-rodape">
            <span>A mostrar {{ $usuarios->firstItem() ?? 0 }} a {{ $usuarios->lastItem() ?? 0 }} de {{ $usuarios->total() }}</span>
            @if ($usuarios->hasPages())
                <span class="acoes">
                    @if (!$usuarios->onFirstPage())
                        <a class="btn" href="{{ $usuarios->previousPageUrl() }}">Anterior</a>
                    @endif
                    @if ($usuarios->hasMorePages())
                        <a class="btn" href="{{ $usuarios->nextPageUrl() }}">Seguinte</a>
                    @endif
                </span>
            @endif
        </div>
    </div>

    @foreach ($usuarios as $usuario)
        <dialog id="dlg-{{ $usuario->id }}">
            <form action="{{ route('dashboard.users.update', $usuario->id) }}" method="POST">
                @csrf
                @method('PUT')
                <header><h2>Editar utilizador</h2></header>
                <div class="campos">
                    <label>Nome completo <input type="text" name="name" value="{{ $usuario->name }}" required></label>
                    <label>Email <input type="email" name="email" value="{{ $usuario->email }}" required></label>
                    <label>Nova senha <input type="password" name="password" autocomplete="new-password" placeholder="Vazio mantém a atual"></label>
                </div>
                <footer>
                    <button type="button" class="btn" onclick="this.closest('dialog').close()">Cancelar</button>
                    <button type="submit" class="btn btn-principal">Guardar alterações</button>
                </footer>
            </form>
        </dialog>
    @endforeach

    <dialog id="dlg-novo">
        <form action="{{ route('dashboard.users.store') }}" method="POST">
            @csrf
            <header><h2>Novo utilizador</h2></header>
            <div class="campos">
                <label>Nome completo <input type="text" name="name" placeholder="Ex: João Manuel" required></label>
                <label>Email <input type="email" name="email" placeholder="Ex: joao@email.com" required></label>
                <label>Senha <input type="password" name="password" autocomplete="new-password" required></label>
                <label>Confirmar senha <input type="password" name="password_confirmation" autocomplete="new-password" required></label>
            </div>
            <footer>
                <button type="button" class="btn" onclick="this.closest('dialog').close()">Cancelar</button>
                <button type="submit" class="btn btn-principal">Cadastrar utilizador</button>
            </footer>
        </form>
    </dialog>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.form-eliminar').forEach(form => {
        form.addEventListener('submit', e => {
            e.preventDefault();
            Swal.fire({
                title: 'Eliminar utilizador?',
                text: `A conta de ${form.dataset.nome} será eliminada. Esta ação não pode ser desfeita.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#b91c1c',
                confirmButtonText: 'Sim, eliminar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            }).then(r => { if (r.isConfirmed) form.submit(); });
        });
    });

    @if ($errors->any())
        Swal.fire({ icon: 'error', title: 'Verifique os dados', text: @json($errors->first()), confirmButtonColor: '#b91c1c' });
    @elseif (session('success'))
        Swal.fire({ icon: 'success', title: 'Operação realizada!', text: @json(session('success')), confirmButtonColor: '#b91c1c' });
    @elseif (session('error'))
        Swal.fire({ icon: 'error', title: 'Ocorreu um erro!', text: @json(session('error')), confirmButtonColor: '#b91c1c' });
    @endif
</script>

@endsection