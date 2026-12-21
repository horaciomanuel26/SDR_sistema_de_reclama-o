<aside>
    <div class="marca">Atende<span>+</span></div>
    <a class="{{ request()->routeIs('dashboard') ? 'on' : '' }}" href="{{ route('dashboard.index') }}">Início</a>
    <a class="{{ request()->routeIs('users.*') ? 'on' : '' }}" href="{{ route('dashboard.users.index') }}">Utilizadores</a>
    <a class="{{ request()->routeIs('duvidas.*') ? 'on' : '' }}" href="{{ route('dashboard.duvidas.index') }}">Dúvidas</a>
    <a class="{{ request()->routeIs('atendimentos.*') ? 'on' : '' }}" href="{{ route('dashboard.atendimentos.index') }}">Atendimentos</a>
    <a class="{{ request()->routeIs('categorias.*') ? 'on' : '' }}" href="{{ route('dashboard.categorias.index') }}">Categorias</a>
</aside>