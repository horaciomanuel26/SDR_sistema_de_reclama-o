
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Central de Dúvidas</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Wix+Madefor+Display:wght@600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#B91C1C',
                        background: '#FAFAFA',
                        surface: '#FFFFFF',
                        textmain: '#1C1917',
                        muted: '#57534E',
                        borderlight: '#E7E5E4'
                    },
                    fontFamily: {
                        body: ['Instrument Sans', 'sans-serif'],
                        display: ['Wix Madefor Display', 'sans-serif']
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-background text-textmain font-body min-h-screen">

    <!-- CABEÇALHO -->
    <header class="bg-white border-b border-borderlight">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <a href="#" onclick="mostrarTela('inicio')" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-white font-bold text-xl">
                    ?
                </div>

                <div>
                    <h1 class="font-display font-bold text-lg">
                        Central de Dúvidas
                    </h1>

                    <p class="text-xs text-muted">
                        Sistema inteligente de atendimento
                    </p>
                </div>
            </a>

            <button onclick="mostrarTela('login')"
                class="border border-borderlight px-5 py-2 rounded-lg text-sm font-semibold hover:bg-gray-50">
                Entrar
            </button>

        </div>
    </header>


    <!-- CONTEÚDO PRINCIPAL -->
    <main class="max-w-7xl mx-auto px-6 py-16">

        <!-- TELA INICIAL -->
        <section id="tela-inicio" class="min-h-[65vh] flex items-center">

            <div class="grid md:grid-cols-2 gap-12 items-center w-full">

                <div>

                    <span class="inline-block bg-red-50 text-primary px-4 py-2 rounded-full text-sm font-semibold mb-6">
                        Atendimento inteligente
                    </span>

                    <h2 class="font-display text-4xl md:text-5xl font-bold leading-tight mb-6">
                        A sua dúvida merece
                        <span class="text-primary">atenção.</span>
                    </h2>

                    <p class="text-muted text-lg leading-relaxed mb-8">
                        Envie a sua dúvida ou reclamação.
                        O nosso sistema utiliza inteligência artificial
                        para interpretar e organizar as solicitações,
                        facilitando o atendimento.
                    </p>

                    <div class="flex flex-wrap gap-4">

                        <button onclick="mostrarTela('formulario')"
                            class="bg-primary text-white px-7 py-3 rounded-lg font-semibold hover:bg-red-800 transition">
                            Enviar uma dúvida
                        </button>

                        <button onclick="mostrarTela('login')"
                            class="border border-borderlight bg-white px-7 py-3 rounded-lg font-semibold hover:bg-gray-50 transition">
                            Aceder à minha conta
                        </button>

                    </div>

                    <p class="text-sm text-muted mt-8">
                        Simples, rápido e organizado.
                    </p>

                </div>


                <!-- CARTÃO INFORMATIVO -->
                <div class="bg-white border border-borderlight rounded-2xl p-8 shadow-sm">

                    <div class="w-14 h-14 bg-red-50 text-primary rounded-xl flex items-center justify-center text-2xl mb-6">
                        ?
                    </div>

                    <h3 class="font-display text-2xl font-bold mb-3">
                        Como funciona?
                    </h3>

                    <div class="space-y-6">

                        <div class="flex gap-4">
                            <span class="text-primary font-bold">01</span>
                            <div>
                                <h4 class="font-semibold">Envie a sua dúvida</h4>
                                <p class="text-sm text-muted">
                                    Escreva a sua questão ou reclamação.
                                </p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <span class="text-primary font-bold">02</span>
                            <div>
                                <h4 class="font-semibold">Análise inteligente</h4>
                                <p class="text-sm text-muted">
                                    A inteligência artificial interpreta e classifica a mensagem.
                                </p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <span class="text-primary font-bold">03</span>
                            <div>
                                <h4 class="font-semibold">Atendimento</h4>
                                <p class="text-sm text-muted">
                                    A equipa responsável recebe a solicitação organizada.
                                </p>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </section>


        <!-- TELA DE LOGIN -->
        <section id="tela-login" class="hidden min-h-[65vh] flex items-center justify-center">

            <div class="bg-white border border-borderlight rounded-2xl p-8 w-full max-w-md shadow-sm">

                <div class="text-center mb-8">

                    <div class="w-14 h-14 bg-red-50 text-primary rounded-xl flex items-center justify-center text-2xl mx-auto mb-4">
                        →
                    </div>

                    <h2 class="font-display text-2xl font-bold">
                        Bem-vindo de volta
                    </h2>

                    <p class="text-muted text-sm mt-2">
                        Entre na sua conta para continuar.
                    </p>

                </div>

                <form onsubmit="return demonstrarEnvio(event)" class="space-y-5">

                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Endereço de e-mail
                        </label>

                        <input type="email" required
                            placeholder="exemplo@email.com"
                            class="w-full border border-borderlight rounded-lg px-4 py-3 outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Palavra-passe
                        </label>

                        <input type="password" required
                            placeholder="Introduza a sua palavra-passe"
                            class="w-full border border-borderlight rounded-lg px-4 py-3 outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                    </div>

                    <div class="flex items-center justify-between text-sm">

                        <label class="flex items-center gap-2">
                            <input type="checkbox">
                            Manter sessão
                        </label>

                        <a href="#" class="text-primary font-semibold">
                            Recuperar palavra-passe
                        </a>

                    </div>

                    <button type="submit"
                        class="w-full bg-primary text-white py-3 rounded-lg font-semibold hover:bg-red-800 transition">
                        Entrar
                    </button>

                </form>

                <div class="text-center mt-6">
                    <button onclick="mostrarTela('inicio')"
                        class="text-sm text-muted hover:text-primary">
                        Voltar à página inicial
                    </button>
                </div>

            </div>
        </section>


        <!-- TELA DE FORMULÁRIO -->
        <section id="tela-formulario" class="hidden min-h-[65vh] flex items-center justify-center">

            <div class="bg-white border border-borderlight rounded-2xl p-8 w-full max-w-2xl shadow-sm">

                <div class="mb-8">

                    <span class="text-primary text-sm font-semibold">
                        NOVA SOLICITAÇÃO
                    </span>

                    <h2 class="font-display text-3xl font-bold mt-2">
                        Como podemos ajudar?
                    </h2>

                    <p class="text-muted mt-2">
                        Descreva a sua dúvida ou reclamação.
                        A nossa inteligência artificial ajudará a organizar a solicitação.
                    </p>

                </div>

                <form onsubmit="return demonstrarEnvio(event)" class="space-y-5">

                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Nome completo
                        </label>

                        <input type="text" required
                            placeholder="Introduza o seu nome"
                            class="w-full border border-borderlight rounded-lg px-4 py-3 outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Endereço de e-mail
                        </label>

                        <input type="email" required
                            placeholder="exemplo@email.com"
                            class="w-full border border-borderlight rounded-lg px-4 py-3 outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Tipo de solicitação
                        </label>

                        <select required
                            class="w-full border border-borderlight rounded-lg px-4 py-3 bg-white outline-none focus:border-primary focus:ring-1 focus:ring-primary">

                            <option value="">Selecione uma opção</option>
                            <option>Dúvida</option>
                            <option>Reclamação</option>
                            <option>Sugestão</option>
                            <option>Outro</option>

                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Descrição da dúvida
                        </label>

                        <textarea required rows="5"
                            placeholder="Explique detalhadamente a sua dúvida ou reclamação..."
                            class="w-full border border-borderlight rounded-lg px-4 py-3 outline-none resize-none focus:border-primary focus:ring-1 focus:ring-primary"></textarea>
                    </div>

                    <button type="submit"
                        class="w-full bg-primary text-white py-3 rounded-lg font-semibold hover:bg-red-800 transition">
                        Submeter solicitação
                    </button>

                </form>

                <div class="text-center mt-6">
                    <button onclick="mostrarTela('inicio')"
                        class="text-sm text-muted hover:text-primary">
                        Voltar à página inicial
                    </button>
                </div>

            </div>
        </section>

    </main>


    <!-- RODAPÉ -->
    <footer class="border-t border-borderlight bg-white py-6">

        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between gap-3 text-sm text-muted">

            <p>© 2026 Central de Dúvidas. Todos os direitos reservados.</p>

            <p>Atendimento inteligente e organizado.</p>

        </div>

    </footer>


    <!-- JAVASCRIPT -->
    <script>

        function mostrarTela(tela) {

            document.getElementById('tela-inicio').classList.add('hidden');
            document.getElementById('tela-login').classList.add('hidden');
            document.getElementById('tela-formulario').classList.add('hidden');

            document.getElementById('tela-' + tela).classList.remove('hidden');

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });

        }

        function demonstrarEnvio(event) {

            event.preventDefault();

            alert('Formulário preparado. A integração com o backend será feita posteriormente.');

            return false;

        }

    </script>

</body>
</html>
