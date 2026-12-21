
<!-- RODAPÉ -->
<footer class="menu-footer">

    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">

        <!-- DIREITOS -->
        <p class="small text-secondary mb-0">
            © {{ date('Y') }} <strong>Atende+</strong>.
            Todos os direitos reservados.
        </p>

        <!-- DESCRIÇÃO -->
        <p class="small text-secondary mb-0">
            Plataforma Inteligente de Atendimento.
        </p>

    </div>

</footer>


<!-- CSS DO FOOTER -->
<style>
    .menu-footer {
        background-color: #FFFFFF;
        border-top: 1px solid #E5E7EB;
        padding: 20px 0;
        width: 100%;
    }

    .menu-footer p {
        font-size: 13px;
        line-height: 1.5;
    }

    .menu-footer strong {
        color: #2563EB;
        font-weight: 600;
    }

    @media (max-width: 576px) {
        .menu-footer {
            padding: 16px 0;
            text-align: center;
        }

        .menu-footer p {
            font-size: 12px;
        }
    }
</style>
