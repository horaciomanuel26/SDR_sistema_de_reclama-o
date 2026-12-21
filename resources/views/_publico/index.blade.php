@extends('_publico.includes.body')

@section('title', 'Início')

@section('conteudo')

<main class="container py-5">

    <!-- TELA INICIAL -->
    <section id="tela-inicio" class="d-flex align-items-center min-vh-75">

        <div class="row align-items-center g-5 w-100">

            <!-- APRESENTAÇÃO -->
            <div class="col-lg-6">

                <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2 mb-4">
                    Atendimento inteligente com IA
                </span>

                <h1 class="display-5 fw-bold mb-4">
                    Atendimento mais
                    <span class="text-primary">simples e inteligente.</span>
                </h1>

                <p class="text-secondary fs-5 lh-lg mb-4">
                    O Atende+ é uma plataforma inteligente que facilita
                    o registo, a interpretação e a gestão de dúvidas,
                    reclamações e solicitações.

                    Com o apoio da inteligência artificial, cada mensagem
                    é analisada e organizada para tornar o atendimento
                    mais eficiente.
                </p>

                <div class="d-flex flex-wrap gap-3">

                    <button onclick="mostrarTela('formulario')"
                            class="btn btn-primary btn-lg px-4">
                        Enviar solicitação
                    </button>

                    <a href="{{ route('login') }}"
                       class="btn btn-outline-secondary btn-lg px-4">
                        Aceder à minha conta
                    </a>

                </div>

                <p class="small text-secondary mt-4">
                    <i class="bi bi-shield-check me-1"></i>
                    Comunicação organizada, análise inteligente e melhor atendimento.
                </p>

            </div>


            <!-- CARTÃO INFORMATIVO -->
            <div class="col-lg-6">

                <div class="card border-0 shadow-sm rounded-4 p-3">

                    <div class="card-body p-4">

                        <div class="info-icon mb-4">
                            <i class="bi bi-headset"></i>
                        </div>

                        <h3 class="fw-bold mb-2">
                            Como funciona o Atende+?
                        </h3>

                        <p class="text-secondary small mb-4">
                            Um processo simples para transformar mensagens
                            em solicitações organizadas.
                        </p>


                        <!-- PASSO 1 -->
                        <div class="d-flex gap-3 mb-4">

                            <span class="passo-numero">01</span>

                            <div>
                                <h6 class="fw-bold mb-1">
                                    Registo da solicitação
                                </h6>

                                <p class="text-secondary small mb-0">
                                    O cliente envia a sua dúvida,
                                    reclamação ou sugestão através
                                    da plataforma.
                                </p>
                            </div>

                        </div>


                        <!-- PASSO 2 -->
                        <div class="d-flex gap-3 mb-4">

                            <span class="passo-numero">02</span>

                            <div>
                                <h6 class="fw-bold mb-1">
                                    Interpretação com IA
                                </h6>

                                <p class="text-secondary small mb-0">
                                    A inteligência artificial analisa
                                    o conteúdo, identifica o assunto
                                    e classifica a solicitação.
                                </p>
                            </div>

                        </div>


                        <!-- PASSO 3 -->
                        <div class="d-flex gap-3">

                            <span class="passo-numero">03</span>

                            <div>
                                <h6 class="fw-bold mb-1">
                                    Gestão do atendimento
                                </h6>

                                <p class="text-secondary small mb-0">
                                    As solicitações ficam organizadas
                                    para análise, acompanhamento
                                    e resolução pela equipa responsável.
                                </p>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- TELA DE FORMULÁRIO -->
    <section id="tela-formulario"
             class="d-none justify-content-center align-items-center py-4">

        <div class="card border-0 shadow-sm rounded-4 w-100 formulario-card">

            <div class="card-body p-4 p-md-5">

                <div class="mb-4">

                    <span class="text-primary small fw-bold">
                        NOVA SOLICITAÇÃO
                    </span>

                    <h2 class="fw-bold mt-2">
                        Como podemos ajudar?
                    </h2>

                    <p class="text-secondary">
                        Partilhe a sua dúvida, reclamação ou sugestão.
                        A nossa inteligência artificial ajudará
                        a interpretar e organizar a sua mensagem.
                    </p>

                </div>


                <form onsubmit="return demonstrarEnvio(event)">

                    <!-- NOME -->
                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Nome completo
                        </label>

                        <input type="text"
                               class="form-control form-control-lg"
                               placeholder="Introduza o seu nome"
                               required>

                    </div>


                    <!-- EMAIL -->
                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Endereço de e-mail
                        </label>

                        <input type="email"
                               class="form-control form-control-lg"
                               placeholder="exemplo@email.com"
                               required>

                    </div>


                    <!-- TIPO -->
                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Tipo de solicitação
                        </label>

                        <select class="form-select form-select-lg" required>

                            <option value="">Selecione uma opção</option>
                            <option value="duvida">Dúvida</option>
                            <option value="reclamacao">Reclamação</option>
                            <option value="sugestao">Sugestão</option>
                            <option value="outro">Outro</option>

                        </select>

                    </div>


                    <!-- DESCRIÇÃO -->
                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Descrição da solicitação
                        </label>

                        <textarea class="form-control"
                                  rows="5"
                                  placeholder="Explique detalhadamente como podemos ajudar..."
                                  required></textarea>

                        <small class="text-secondary">
                            Descreva a situação com o máximo de detalhes possível.
                        </small>

                    </div>


                    <!-- BOTÃO -->
                    <button type="submit"
                            class="btn btn-primary btn-lg w-100">

                        <i class="bi bi-send me-2"></i>
                        Submeter solicitação

                    </button>

                </form>


                <div class="text-center mt-4">

                    <button onclick="mostrarTela('inicio')"
                            class="btn btn-link text-secondary text-decoration-none">

                        <i class="bi bi-arrow-left me-1"></i>
                        Voltar à página inicial

                    </button>

                </div>

            </div>

        </div>

    </section>


    <!-- VANTAGENS -->
    <section id="vantagens" class="py-5">

        <div class="text-center mb-5">

            <span class="text-primary fw-bold small">
                PORQUÊ ATENDE+?
            </span>

            <h2 class="fw-bold mt-2">
                Mais organização no atendimento
            </h2>

            <p class="text-secondary">
                Tecnologia para facilitar a comunicação e a gestão
                das solicitações.
            </p>

        </div>


        <div class="row g-4">

            <!-- VANTAGEM 1 -->
            <div class="col-md-4">

                <div class="card h-100 border-0 shadow-sm rounded-4 p-3">

                    <div class="card-body">

                        <div class="vantagem-icon mb-3">
                            <i class="bi bi-robot"></i>
                        </div>

                        <h5 class="fw-bold">
                            Inteligência artificial
                        </h5>

                        <p class="text-secondary small mb-0">
                            Interpretação e classificação automática
                            das mensagens para facilitar a identificação
                            de cada solicitação.
                        </p>

                    </div>

                </div>

            </div>


            <!-- VANTAGEM 2 -->
            <div class="col-md-4">

                <div class="card h-100 border-0 shadow-sm rounded-4 p-3">

                    <div class="card-body">

                        <div class="vantagem-icon mb-3">
                            <i class="bi bi-folder-check"></i>
                        </div>

                        <h5 class="fw-bold">
                            Gestão organizada
                        </h5>

                        <p class="text-secondary small mb-0">
                            Centralização das dúvidas, reclamações
                            e solicitações num único ambiente
                            de gestão.
                        </p>

                    </div>

                </div>

            </div>


            <!-- VANTAGEM 3 -->
            <div class="col-md-4">

                <div class="card h-100 border-0 shadow-sm rounded-4 p-3">

                    <div class="card-body">

                        <div class="vantagem-icon mb-3">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>

                        <h5 class="fw-bold">
                            Melhor acompanhamento
                        </h5>

                        <p class="text-secondary small mb-0">
                            Acompanhamento do estado das solicitações,
                            facilitando a análise e a tomada
                            de decisões.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>

</main>

@endsection


<!-- CSS ESPECÍFICO DA PÁGINA -->
@push('styles')

<style>

    .min-vh-75 {
        min-height: 65vh;
    }

    .info-icon,
    .vantagem-icon {
        width: 55px;
        height: 55px;
        background-color: #EFF6FF;
        color: #2563EB;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
    }

    .vantagem-icon {
        width: 48px;
        height: 48px;
        font-size: 22px;
    }

    .passo-numero {
        color: #2563EB;
        font-size: 19px;
        font-weight: bold;
        min-width: 30px;
    }

    .formulario-card {
        max-width: 680px;
    }

    .form-control,
    .form-select {
        border-color: #E5E7EB;
        padding: 12px 14px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #2563EB;
        box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.12);
    }

    .btn-primary {
        background-color: #2563EB;
        border-color: #2563EB;
    }

    .btn-primary:hover {
        background-color: #1D4ED8;
        border-color: #1D4ED8;
    }

    .card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card:hover {
        transform: translateY(-3px);
    }

    @media (max-width: 576px) {

        .min-vh-75 {
            min-height: auto;
        }

        .display-5 {
            font-size: 2.2rem;
        }

        #vantagens {
            padding-top: 30px !important;
        }

    }

</style>

@endpush


<!-- JAVASCRIPT ESPECÍFICO DA PÁGINA -->
@push('scripts')

<script>

    // ALTERNAR ENTRE AS TELAS
    function mostrarTela(tela) {

        const inicio = document.getElementById('tela-inicio');
        const formulario = document.getElementById('tela-formulario');
        const vantagens = document.getElementById('vantagens');

        inicio.classList.add('d-none');
        formulario.classList.add('d-none');
        vantagens.classList.add('d-none');

        if (tela === 'inicio') {

            inicio.classList.remove('d-none');
            vantagens.classList.remove('d-none');

        } else if (tela === 'formulario') {

            formulario.classList.remove('d-none');
            formulario.classList.add('d-flex');

        }

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });

    }


    // DEMONSTRAÇÃO DO ENVIO
    function demonstrarEnvio(event) {

        event.preventDefault();

        alert('Solicitação recebida! Esta é apenas uma demonstração.');

        return false;

    }

</script>

@endpush
