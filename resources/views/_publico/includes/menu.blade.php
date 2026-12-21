
<!-- CABEÇALHO -->
<header class="menu-header">

    <nav class="navbar py-3">

        <div class="container">

            <!-- LOGÓTIPO -->
            <a href="{{ url('/') }}" class="navbar-brand d-flex align-items-center gap-3">

                <div class="menu-logo">
                    A+
                </div>

                <div>
                    <h5 class="fw-bold mb-0">
                        Atende+
                    </h5>

                    <small class="text-muted">
                        Plataforma Inteligente de Atendimento
                    </small>
                </div>

            </a>


            <!-- AUTENTICAÇÃO -->
            <div class="d-flex align-items-center gap-3">

                @guest

                    <!-- UTILIZADOR NÃO AUTENTICADO -->
                    <a href="{{ route('login') }}"
                       class="btn btn-outline-secondary px-4">
                        Entrar
                    </a>

                    <a href="{{ route('register') }}"
                       class="btn btn-primary px-4">
                        Registar
                    </a>

                @else

                    <!-- UTILIZADOR AUTENTICADO -->
                    <span class="usuario-nome">
                        <i class="bi bi-person-circle me-1"></i>
                        {{ auth()->user()->name }}
                    </span>

                    <a href="{{ route('dashboard.index') }}"
                       class="btn btn-primary px-4">
                        <i class="bi bi-speedometer2 me-1"></i>
                        Dashboard
                    </a>

                @endguest

            </div>

        </div>

    </nav>

</header>


<!-- CSS DO MENU -->
<style>

    .menu-header {
        background-color: #FFFFFF;
        border-bottom: 1px solid #E5E7EB;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.03);
        width: 100%;
    }

    .menu-header .navbar-brand {
        color: #1F2937;
        text-decoration: none;
    }

    .menu-header .navbar-brand:hover {
        color: #2563EB;
    }

    .menu-logo {
        width: 42px;
        height: 42px;
        background-color: #2563EB;
        color: #FFFFFF;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        font-weight: bold;
    }

    .menu-header .btn-primary {
        background-color: #2563EB;
        border-color: #2563EB;
    }

    .menu-header .btn-primary:hover {
        background-color: #1D4ED8;
        border-color: #1D4ED8;
    }

    .usuario-nome {
        color: #374151;
        font-size: 14px;
        font-weight: 600;
    }

    @media (max-width: 576px) {

        .menu-header .navbar-brand {
            gap: 8px !important;
        }

        .menu-header .navbar-brand h5 {
            font-size: 15px;
        }

        .menu-header .navbar-brand small {
            font-size: 9px;
        }

        .menu-logo {
            width: 36px;
            height: 36px;
            font-size: 16px;
        }

        .menu-header .btn {
            padding: 6px 10px !important;
            font-size: 12px;
        }

        .usuario-nome {
            font-size: 11px;
        }

    }

</style>
