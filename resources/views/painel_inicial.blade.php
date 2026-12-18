<!DOCTYPE html><html lang="pt-BR"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Central de Dúvidas — Painel de Atendimento</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'success': '#15803D',
        'on-success': '#FFFFFF',
        'success-container': '#DCFCE7',
        'on-success-container': '#14532D',
        'warning': '#B45309',
        'on-warning': '#FFFFFF',
        'warning-container': '#FEF3C7',
        'on-warning-container': '#78350F',
        'error': '#B91C1C',
        'on-error': '#FFFFFF',
        'error-container': '#FEE2E2',
        'on-error-container': '#7F1D1D',
        'light-primary': '#B91C1C',
        'light-on-primary': '#FFFFFF',
        'light-primary-container': '#FEE2E2',
        'light-on-primary-container': '#7F1D1D',
        'light-secondary': '#A33C33',
        'light-on-secondary': '#FFFFFF',
        'light-secondary-container': '#FFEDEA',
        'light-on-secondary-container': '#690005',
        'light-background': '#FAFAFA',
        'light-on-background': '#1C1917',
        'light-surface': '#FFFFFF',
        'light-on-surface': '#1C1917',
        'light-surface-container-lowest': '#FFFFFF',
        'light-surface-container-low': '#FFF5F5',
        'light-surface-container': '#FFEDEA',
        'light-surface-container-high': '#FFE2DE',
        'light-surface-variant': '#F5F5F4',
        'light-on-surface-variant': '#57534E',
        'light-outline': '#78716C',
        'light-outline-variant': '#E7E5E4',
      },
      borderRadius: {
        'sm': '4px',
        'DEFAULT': '8px',
        'md': '12px',
        'lg': '16px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '32px',
        'page-margin': '24px',
      },
      fontFamily: {
        'display': ['"Wix Madefor Display"', 'sans-serif'],
        'headline': ['"Wix Madefor Display"', 'sans-serif'],
        'title': ['"Instrument Sans"', 'sans-serif'],
        'body': ['"Instrument Sans"', 'sans-serif'],
        'label': ['"Instrument Sans"', 'sans-serif'],
        'mono': ['"Spline Sans Mono"', 'monospace'],
      },
      fontSize: {
        'display-md': ['36px', { lineHeight: '42px', letterSpacing: '-0.5px', fontWeight: '700' }],
        'display-md-mobile': ['28px', { lineHeight: '34px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'headline-lg': ['24px', { lineHeight: '30px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'headline-md': ['18px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
        'title-md': ['15px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '600' }],
        'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
        'body-sm': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '400' }],
        'label-lg': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '600' }],
        'label-sm': ['11px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '600' }],
        'mono-sm': ['12px', { lineHeight: '16px', letterSpacing: '0px', fontWeight: '500' }],
      },
      transitionDuration: {
        'state-change': '120ms',
        'surface-enter': '200ms',
      },
      transitionDelay: {
        'state-change': '0ms',
        'surface-enter': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&amp;family=Spline+Sans+Mono:wght@400;500;600&amp;family=Wix+Madefor+Display:wght@600;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons {
      display: inline-block;
      width: 1em;
      height: 1em;
      line-height: 1 !important;
      box-sizing: content-box;
      overflow: hidden;
      white-space: nowrap;
      direction: ltr;
      vertical-align: middle;
    }
    [hidden] { display: none !important; }
  </style>
</head>
<body class="min-h-[1024px] bg-light-background text-light-on-background font-body antialiased" data-stitch-vh="min-h-[1024px]===min-h-screen">

  <div class="min-h-[1024px] flex flex-col" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <!-- Top Header -->
    <header class="bg-light-surface border-b border-light-outline-variant sticky top-0 z-20">
      <div class="max-w-7xl mx-auto px-page-margin py-gutter-md flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-md">
          <div class="w-10 h-10 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">support_agent</span>
          </div>
          <div class="min-w-0">
            <h1 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Central de Dúvidas</h1>
            <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Acompanhamento de solicitações e atendimento aos clientes</p>
          </div>
        </div>

        <div class="flex items-center gap-gutter-sm shrink-0">
          <!-- COMPONENT: button-with-icon -->
          <button id="btn-open-modal" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" type="button" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-light-primary text-light-on-primary hover:bg-light-secondary transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2 shrink-0">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span class="font-label text-label-lg whitespace-nowrap" data-design-text-token="label-lg">Nova dúvida</span>
          </button>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-page-margin py-gutter-lg flex flex-col gap-section">

      <!-- KPI Summary Row -->
      <section aria-label="Resumo de quantidades" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md items-stretch">
        <!-- Total Listadas -->
        <article data-component-id="card-outlined" data-component-type="card" data-component-variant="outlined" class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-sm h-full">
          <header class="flex items-center justify-between gap-gutter-sm">
            <h2 class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Total listadas</h2>
            <span class="w-8 h-8 rounded bg-light-surface-container-low text-light-primary flex items-center justify-center">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">list_alt</span>
            </span>
          </header>
          <div class="flex items-center justify-between gap-gutter-sm">
            <p id="kpi-total" class="font-display text-display-md text-light-on-surface tabular-nums" data-design-text-token="display-md">12</p>
            <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">dúvidas</span>
          </div>
        </article>

        <!-- Não Atendidas -->
        <div role="button" tabindex="0" data-filter-kpi="nao_atendida" data-component-id="card-interactive-2" data-component-type="card" data-component-variant="interactive" class="bg-light-surface border border-light-outline-variant hover:border-light-primary hover:bg-light-surface-container-low rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-sm cursor-pointer transition-colors duration-state-change ease-state-change h-full">
          <header class="flex items-center justify-between gap-gutter-sm">
            <h2 class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Não atendidas</h2>
            <span class="w-8 h-8 rounded bg-error-container text-on-error-container flex items-center justify-center">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">pending_actions</span>
            </span>
          </header>
          <div class="flex items-baseline justify-between gap-gutter-sm">
            <p id="kpi-nao-atendida" class="font-display text-display-md text-light-primary tabular-nums" data-design-text-token="display-md">4</p>
            <span id="kpi-nao-atendida-pct" class="font-mono text-mono-sm text-on-error-container bg-error-container px-gutter-sm py-0.5 rounded-full tabular-nums" data-design-text-token="mono-sm">33%</span>
          </div>
        </div>

        <!-- Agendadas -->
        <div role="button" tabindex="0" data-filter-kpi="agendada" data-component-id="card-interactive-2" data-component-type="card" data-component-variant="interactive" class="bg-light-surface border border-light-outline-variant hover:border-light-primary hover:bg-light-surface-container-low rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-sm cursor-pointer transition-colors duration-state-change ease-state-change h-full">
          <header class="flex items-center justify-between gap-gutter-sm">
            <h2 class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Agendadas</h2>
            <span class="w-8 h-8 rounded bg-warning-container text-on-warning-container flex items-center justify-center">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">event</span>
            </span>
          </header>
          <div class="flex items-baseline justify-between gap-gutter-sm">
            <p id="kpi-agendada" class="font-display text-display-md text-light-on-surface tabular-nums" data-design-text-token="display-md">3</p>
            <span id="kpi-agendada-pct" class="font-mono text-mono-sm text-on-warning-container bg-warning-container px-gutter-sm py-0.5 rounded-full tabular-nums" data-design-text-token="mono-sm">25%</span>
          </div>
        </div>

        <!-- Atendidas -->
        <div role="button" tabindex="0" data-filter-kpi="atendida" data-component-id="card-interactive-2" data-component-type="card" data-component-variant="interactive" class="bg-light-surface border border-light-outline-variant hover:border-light-primary hover:bg-light-surface-container-low rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-sm cursor-pointer transition-colors duration-state-change ease-state-change h-full">
          <header class="flex items-center justify-between gap-gutter-sm">
            <h2 class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Atendidas</h2>
            <span class="w-8 h-8 rounded bg-success-container text-on-success-container flex items-center justify-center">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
            </span>
          </header>
          <div class="flex items-baseline justify-between gap-gutter-sm">
            <p id="kpi-atendida" class="font-display text-display-md text-light-on-surface tabular-nums" data-design-text-token="display-md">5</p>
            <span id="kpi-atendida-pct" class="font-mono text-mono-sm text-on-success-container bg-success-container px-gutter-sm py-0.5 rounded-full tabular-nums" data-design-text-token="mono-sm">42%</span>
          </div>
        </div>
      </section>

      <!-- Gráficos de Quantidade -->
      <section aria-label="Gráficos de quantidade" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-md items-stretch">
        <!-- Gráfico 1: Quantidade por Status (Barras Horizontais) -->
        <article data-component-id="card-outlined" data-component-type="card" data-component-variant="outlined" class="lg:col-span-7 bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-lg h-full">
          <header class="flex items-center justify-between gap-gutter-sm">
            <div>
              <h2 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Quantidade por status</h2>
              <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Distribuição atual das dúvidas registradas</p>
            </div>
            <span class="font-mono text-mono-sm text-light-primary bg-light-surface-container-low px-gutter-sm py-gutter-xs rounded-full tabular-nums" id="chart-total-badge" data-design-text-token="mono-sm">Total: 12</span>
          </header>

          <div id="status-bar-chart" class="flex flex-col gap-gutter-md">
            <!-- Rendered by JS -->
          </div>
        </article>

        <!-- Gráfico 2: Quantidade por Assunto (Donut + Legenda) -->
        <article data-component-id="card-outlined" data-component-type="card" data-component-variant="outlined" class="lg:col-span-5 bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-lg h-full">
          <header class="flex items-center justify-between gap-gutter-sm">
            <div>
              <h2 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Dúvidas por assunto</h2>
              <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Principais motivos de contato</p>
            </div>
            <span class="material-symbols-outlined text-light-primary text-headline-md" aria-hidden="true">pie_chart</span>
          </header>

          <div class="flex flex-col sm:flex-row items-center gap-gutter-lg">
            <div class="relative w-36 h-36 shrink-0 flex items-center justify-center">
              <svg id="category-donut" viewBox="0 0 120 120" class="w-full h-full -rotate-90" aria-label="Gráfico de rosca por assunto">
                <!-- Rendered by JS -->
              </svg>
              <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                <span id="donut-center-total" class="font-display text-headline-lg text-light-on-surface tabular-nums" data-design-text-token="headline-lg">12</span>
                <span class="font-label text-label-sm text-light-on-surface-variant" data-design-text-token="label-sm">listadas</span>
              </div>
            </div>

            <ul id="category-legend" class="flex-1 w-full flex flex-col gap-gutter-sm">
              <!-- Rendered by JS -->
            </ul>
          </div>
        </article>
      </section>

      <!-- Lista de Dúvidas dos Clientes -->
      <section aria-label="Lista de dúvidas dos clientes" class="flex flex-col gap-gutter-md">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md">
          <!-- COMPONENT: tabs-horizontal -->
          <div data-component-id="tabs-horizontal" data-component-type="tabs" data-component-variant="horizontal">
            <div id="status-tablist" role="tablist" aria-label="Filtrar dúvidas por status" class="inline-flex flex-wrap items-center gap-gutter-xs p-gutter-xs bg-light-surface border border-light-outline-variant rounded">
              <button role="tab" data-status="todas" aria-selected="true" tabindex="0" class="tab-btn inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-light-primary text-light-on-primary transition-colors duration-state-change ease-state-change">
                <span class="font-label text-label-lg" data-design-text-token="label-lg">Todas</span>
                <span id="tab-count-todas" class="font-mono text-mono-sm px-1.5 rounded-full bg-light-surface text-light-primary tabular-nums" data-design-text-token="mono-sm">12</span>
              </button>
              <button role="tab" data-status="nao_atendida" aria-selected="false" tabindex="-1" class="tab-btn inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded text-light-on-surface-variant hover:text-light-on-surface hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change">
                <span class="font-label text-label-lg" data-design-text-token="label-lg">Não atendidas</span>
                <span id="tab-count-nao_atendida" class="font-mono text-mono-sm px-1.5 rounded-full bg-light-surface-variant text-light-on-surface-variant tabular-nums" data-design-text-token="mono-sm">4</span>
              </button>
              <button role="tab" data-status="agendada" aria-selected="false" tabindex="-1" class="tab-btn inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded text-light-on-surface-variant hover:text-light-on-surface hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change">
                <span class="font-label text-label-lg" data-design-text-token="label-lg">Agendadas</span>
                <span id="tab-count-agendada" class="font-mono text-mono-sm px-1.5 rounded-full bg-light-surface-variant text-light-on-surface-variant tabular-nums" data-design-text-token="mono-sm">3</span>
              </button>
              <button role="tab" data-status="atendida" aria-selected="false" tabindex="-1" class="tab-btn inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded text-light-on-surface-variant hover:text-light-on-surface hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change">
                <span class="font-label text-label-lg" data-design-text-token="label-lg">Atendidas</span>
                <span id="tab-count-atendida" class="font-mono text-mono-sm px-1.5 rounded-full bg-light-surface-variant text-light-on-surface-variant tabular-nums" data-design-text-token="mono-sm">5</span>
              </button>
            </div>
          </div>

          <!-- Search Input -->
          <div class="relative w-full md:w-80">
            <span class="material-symbols-outlined text-title-md text-light-outline absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
            <input id="search-input" type="search" placeholder="Buscar cliente, protocolo ou dúvida..." aria-label="Buscar cliente, protocolo ou dúvida" class="w-full pl-9 pr-gutter-md py-gutter-sm rounded bg-light-surface border border-light-outline-variant font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-1 focus:ring-light-primary">
          </div>
        </div>

        <!-- COMPONENT: table-standard -->
        <div data-component-id="table-standard" data-component-type="table" data-component-variant="standard" class="bg-light-surface border border-light-outline-variant rounded-md overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="border-b border-light-outline-variant bg-light-surface-variant">
                  <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-sm text-light-on-surface-variant uppercase">
                    <span data-design-text-token="label-sm">Protocolo</span>
                  </th>
                  <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-sm text-light-on-surface-variant uppercase">
                    <span data-design-text-token="label-sm">Cliente e dúvida</span>
                  </th>
                  <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-sm text-light-on-surface-variant uppercase">
                    <span data-design-text-token="label-sm">Assunto</span>
                  </th>
                  <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-sm text-light-on-surface-variant uppercase">
                    <span data-design-text-token="label-sm">Data</span>
                  </th>
                  <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-sm text-light-on-surface-variant uppercase">
                    <span data-design-text-token="label-sm">Status</span>
                  </th>
                  <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-sm text-light-on-surface-variant uppercase text-right">
                    <span data-design-text-token="label-sm">Ação rápida</span>
                  </th>
                </tr>
              </thead>
              <tbody id="doubts-table-body" class="divide-y divide-light-outline-variant">
                <!-- Rendered by JS -->
              </tbody>
            </table>
          </div>
          <div id="empty-state" hidden class="p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-display-md text-light-outline" aria-hidden="true">inbox</span>
            <p class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">Nenhuma dúvida encontrada</p>
            <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Tente limpar a busca ou selecionar outro filtro de status.</p>
          </div>
        </div>
      </section>
    </main>
  </div>

  <!-- Modal Nova Dúvida -->
  <div id="modal-backdrop" hidden class="fixed inset-0 z-30 bg-light-on-background/40 flex items-center justify-center p-gutter-md">
    <div role="dialog" aria-modal="true" aria-labelledby="modal-title" class="bg-light-surface border border-light-outline-variant rounded-md w-full max-w-lg p-gutter-lg flex flex-col gap-gutter-md">
      <header class="flex items-center justify-between gap-gutter-sm border-b border-light-outline-variant pb-gutter-sm">
        <h2 id="modal-title" class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Registrar nova dúvida</h2>
        <button id="btn-close-modal" data-component-id="button-icon" data-component-type="button" data-component-variant="icon" type="button" aria-label="Fechar janela" class="inline-flex items-center justify-center w-9 h-9 rounded bg-light-surface border border-light-outline-variant text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-primary transition-colors duration-state-change">
          <span class="material-symbols-outlined text-headline-md" aria-hidden="true">close</span>
        </button>
      </header>

      <form id="new-doubt-form" class="flex flex-col gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
          <label for="input-client" class="font-label text-label-lg text-light-on-surface" data-design-text-token="label-lg">Nome do cliente</label>
          <input id="input-client" type="text" required placeholder="Ex: Fernanda Oliveira" class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
          <div class="flex flex-col gap-gutter-xs">
            <label for="input-category" class="font-label text-label-lg text-light-on-surface" data-design-text-token="label-lg">Assunto</label>
            <select id="input-category" class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              <option value="Cobrança duplicada">Cobrança duplicada</option>
              <option value="Produto não recebido">Produto não recebido</option>
              <option value="Rastreio e entrega">Rastreio e entrega</option>
              <option value="Troca ou reembolso">Troca ou reembolso</option>
            </select>
          </div>
          <div class="flex flex-col gap-gutter-xs">
            <label for="input-status" class="font-label text-label-lg text-light-on-surface" data-design-text-token="label-lg">Status inicial</label>
            <select id="input-status" class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              <option value="nao_atendida">Não atendida</option>
              <option value="agendada">Agendada</option>
              <option value="atendida">Atendida</option>
            </select>
          </div>
        </div>

        <div class="flex flex-col gap-gutter-xs">
          <label for="input-question" class="font-label text-label-lg text-light-on-surface" data-design-text-token="label-lg">Descrição da dúvida</label>
          <textarea id="input-question" rows="3" required placeholder="Ex: Recebi cobrança duas vezes na fatura deste mês..." class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary"></textarea>
        </div>

        <footer class="flex items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
          <button id="btn-cancel-modal" type="button" class="px-gutter-md py-gutter-sm rounded bg-light-surface border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low font-label text-label-lg">
            <span data-design-text-token="label-lg">Cancelar</span>
          </button>
          <button data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit" class="px-gutter-md py-gutter-sm rounded bg-light-primary text-light-on-primary hover:bg-light-secondary font-label text-label-lg">
            <span data-design-text-token="label-lg">Adicionar dúvida</span>
          </button>
        </footer>
      </form>
    </div>
  </div>

  <script>
    (function () {
      const doubts = [
        { id: "#DV-1048", client: "Mariana Costa", question: "Recebi cobrança duas vezes no cartão pelo mesmo pedido", category: "Cobrança duplicada", date: "Hoje, 09:42", status: "nao_atendida" },
        { id: "#DV-1047", client: "Lucas Ferreira", question: "Não recebi o meu produto até agora e o prazo venceu ontem", category: "Produto não recebido", date: "Hoje, 09:15", status: "nao_atendida" },
        { id: "#DV-1046", client: "Camila Almeida", question: "Código de rastreio não atualiza há quatro dias", category: "Rastreio e entrega", date: "Hoje, 08:50", status: "agendada" },
        { id: "#DV-1045", client: "Rafael Souza", question: "Cobrança duplicada na assinatura mensal de dezembro", category: "Cobrança duplicada", date: "Ontem, 17:30", status: "nao_atendida" },
        { id: "#DV-1044", client: "Juliana Mendes", question: "Pedido consta como entregue, mas não chegou na portaria", category: "Produto não recebido", date: "Ontem, 16:10", status: "agendada" },
        { id: "#DV-1043", client: "Bruno Carvalho", question: "Quero trocar o tamanho da camisa antes do envio", category: "Troca ou reembolso", date: "Ontem, 14:22", status: "atendida" },
        { id: "#DV-1042", client: "Patrícia Lima", question: "Não recebi o meu produto até agora (pedido #4812)", category: "Produto não recebido", date: "Ontem, 11:05", status: "nao_atendida" },
        { id: "#DV-1041", client: "Diego Ribeiro", question: "Solicitei reembolso após cobrança em duplicidade no Pix", category: "Cobrança duplicada", date: "14/12, 16:40", status: "atendida" },
        { id: "#DV-1040", client: "Beatriz Santos", question: "Agendamento de nova tentativa de entrega para sexta-feira", category: "Rastreio e entrega", date: "14/12, 13:18", status: "agendada" },
        { id: "#DV-1039", client: "Thiago Martins", question: "Estorno da segunda parcela cobrada indevidamente", category: "Cobrança duplicada", date: "13/12, 18:02", status: "atendida" },
        { id: "#DV-1038", client: "Larissa Rocha", question: "Produto chegou com embalagem aberta e faltando item", category: "Troca ou reembolso", date: "13/12, 10:45", status: "atendida" },
        { id: "#DV-1037", client: "Eduardo Nunes", question: "Não recebi o meu produto até agora após pagamento aprovado", category: "Produto não recebido", date: "12/12, 15:20", status: "atendida" }
      ];

      let activeFilter = "todas";
      let searchQuery = "";

      const statusMeta = {
        atendida: { label: "Atendida", badgeClass: "bg-success-container text-on-success-container", dotClass: "bg-success", barClass: "bg-success" },
        nao_atendida: { label: "Não atendida", badgeClass: "bg-error-container text-on-error-container", dotClass: "bg-error", barClass: "bg-light-primary" },
        agendada: { label: "Agendada", badgeClass: "bg-warning-container text-on-warning-container", dotClass: "bg-warning", barClass: "bg-warning" }
      };

      const categoryColors = {
        "Cobrança duplicada": "#B91C1C",
        "Produto não recebido": "#E1322D",
        "Rastreio e entrega": "#B45309",
        "Troca ou reembolso": "#78716C"
      };

      function getCounts() {
        const total = doubts.length;
        const atendida = doubts.filter(d => d.status === "atendida").length;
        const nao_atendida = doubts.filter(d => d.status === "nao_atendida").length;
        const agendada = doubts.filter(d => d.status === "agendada").length;
        return { total, atendida, nao_atendida, agendada };
      }

      function renderKPIsAndCharts() {
        const counts = getCounts();
        const pct = (n) => counts.total ? Math.round((n / counts.total) * 100) : 0;

        document.getElementById("kpi-total").textContent = counts.total;
        document.getElementById("kpi-nao-atendida").textContent = counts.nao_atendida;
        document.getElementById("kpi-agendada").textContent = counts.agendada;
        document.getElementById("kpi-atendida").textContent = counts.atendida;

        document.getElementById("kpi-nao-atendida-pct").textContent = pct(counts.nao_atendida) + "%";
        document.getElementById("kpi-agendada-pct").textContent = pct(counts.agendada) + "%";
        document.getElementById("kpi-atendida-pct").textContent = pct(counts.atendida) + "%";

        document.getElementById("chart-total-badge").textContent = "Total: " + counts.total;
        document.getElementById("donut-center-total").textContent = counts.total;

        document.getElementById("tab-count-todas").textContent = counts.total;
        document.getElementById("tab-count-nao_atendida").textContent = counts.nao_atendida;
        document.getElementById("tab-count-agendada").textContent = counts.agendada;
        document.getElementById("tab-count-atendida").textContent = counts.atendida;

        // Status Bar Chart
        const barContainer = document.getElementById("status-bar-chart");
        const barRows = [
          { key: "atendida", label: "Atendidas", count: counts.atendida, barClass: "bg-success" },
          { key: "nao_atendida", label: "Não atendidas", count: counts.nao_atendida, barClass: "bg-light-primary" },
          { key: "agendada", label: "Agendadas", count: counts.agendada, barClass: "bg-warning" }
        ];

        barContainer.innerHTML = barRows.map(row => {
          const widthPct = pct(row.count);
          return `
            <div class="flex flex-col gap-gutter-xs">
              <div class="flex items-center justify-between gap-gutter-sm">
                <span class="font-body text-body-md text-light-on-surface" data-design-text-token="body-md">${row.label}</span>
                <span class="font-mono text-mono-sm text-light-on-surface tabular-nums" data-design-text-token="mono-sm">${row.count} (${widthPct}%)</span>
              </div>
              <div class="w-full h-3 rounded-full bg-light-surface-variant overflow-hidden">
                <div class="h-full rounded-full ${row.barClass}" style="width: ${widthPct}%"></div>
              </div>
            </div>
          `;
        }).join("");

        // Category Donut Chart
        const catCounts = {};
        Object.keys(categoryColors).forEach(k => catCounts[k] = 0);
        doubts.forEach(d => {
          catCounts[d.category] = (catCounts[d.category] || 0) + 1;
        });

        const radius = 44;
        const circumference = 2 * Math.PI * radius;
        let offset = 0;
        const svgEl = document.getElementById("category-donut");
        const legendEl = document.getElementById("category-legend");

        let circlesHtml = `<circle cx="60" cy="60" r="${radius}" fill="transparent" stroke="#F5F5F4" stroke-width="14"></circle>`;
        let legendHtml = "";

        Object.keys(catCounts).forEach(cat => {
          const val = catCounts[cat];
          const fraction = counts.total ? val / counts.total : 0;
          const dash = fraction * circumference;
          const color = categoryColors[cat] || "#B91C1C";
          if (val > 0) {
            circlesHtml += `<circle cx="60" cy="60" r="${radius}" fill="transparent" stroke="${color}" stroke-width="14" stroke-dasharray="${dash} ${circumference - dash}" stroke-dashoffset="${-offset}"></circle>`;
            offset += dash;
          }
          legendHtml += `
            <li class="flex items-center justify-between gap-gutter-sm">
              <div class="flex items-center gap-gutter-sm min-w-0">
                <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: ${color}"></span>
                <span class="font-body text-body-sm text-light-on-surface truncate" data-design-text-token="body-sm">${cat}</span>
              </div>
              <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums shrink-0" data-design-text-token="mono-sm">${val}</span>
            </li>
          `;
        });

        svgEl.innerHTML = circlesHtml;
        legendEl.innerHTML = legendHtml;
      }

      function renderTable() {
        const tbody = document.getElementById("doubts-table-body");
        const emptyState = document.getElementById("empty-state");
        const q = searchQuery.trim().toLowerCase();

        const filtered = doubts.filter(d => {
          const matchesStatus = activeFilter === "todas" || d.status === activeFilter;
          const matchesSearch = !q ||
            d.client.toLowerCase().includes(q) ||
            d.question.toLowerCase().includes(q) ||
            d.id.toLowerCase().includes(q) ||
            d.category.toLowerCase().includes(q);
          return matchesStatus && matchesSearch;
        });

        if (filtered.length === 0) {
          tbody.innerHTML = "";
          emptyState.hidden = false;
          return;
        }

        emptyState.hidden = true;
        tbody.innerHTML = filtered.map(d => {
          const meta = statusMeta[d.status];
          const nextAction = d.status === "nao_atendida"
            ? `<button type="button" data-action="atender" data-id="${d.id}" class="px-gutter-sm py-gutter-xs rounded bg-light-primary text-light-on-primary hover:bg-light-secondary font-label text-label-sm transition-colors duration-state-change">Atender</button>
               <button type="button" data-action="agendar" data-id="${d.id}" class="px-gutter-sm py-gutter-xs rounded bg-light-surface border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low font-label text-label-sm transition-colors duration-state-change">Agendar</button>`
            : d.status === "agendada"
              ? `<button type="button" data-action="atender" data-id="${d.id}" class="px-gutter-sm py-gutter-xs rounded bg-light-primary text-light-on-primary hover:bg-light-secondary font-label text-label-sm transition-colors duration-state-change">Concluir</button>`
              : `<button type="button" data-action="reabrir" data-id="${d.id}" class="px-gutter-sm py-gutter-xs rounded bg-light-surface border border-light-outline-variant text-light-on-surface-variant hover:bg-light-surface-container-low font-label text-label-sm transition-colors duration-state-change">Reabrir</button>`;

          return `
            <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
              <td class="px-gutter-md py-gutter-md font-mono text-mono-sm text-light-on-surface-variant tabular-nums whitespace-nowrap">
                <span data-design-text-token="mono-sm">${d.id}</span>
              </td>
              <td class="px-gutter-md py-gutter-md max-w-md">
                <p class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">${d.client}</p>
                <p class="font-body text-body-sm text-light-on-surface-variant text-pretty" data-design-text-token="body-sm">${d.question}</p>
              </td>
              <td class="px-gutter-md py-gutter-md whitespace-nowrap">
                <span class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">${d.category}</span>
              </td>
              <td class="px-gutter-md py-gutter-md whitespace-nowrap">
                <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums" data-design-text-token="body-sm">${d.date}</span>
              </td>
              <td class="px-gutter-md py-gutter-md whitespace-nowrap">
                <span
                  data-component-id="badge-${d.status}"
                  data-component-type="badge"
                  data-component-variant="${d.status}"
                  role="status"
                  class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded-full ${meta.badgeClass}"
                >
                  <span class="w-1.5 h-1.5 rounded-full ${meta.dotClass}" aria-hidden="true"></span>
                  <span class="font-label text-label-sm" data-design-text-token="label-sm">${meta.label}</span>
                </span>
              </td>
              <td class="px-gutter-md py-gutter-md text-right whitespace-nowrap">
                <div class="inline-flex items-center justify-end gap-gutter-xs">
                  ${nextAction}
                </div>
              </td>
            </tr>
          `;
        }).join("");
      }

      function setActiveTab(status) {
        activeFilter = status;
        const buttons = document.querySelectorAll("#status-tablist .tab-btn");
        buttons.forEach(btn => {
          const isSelected = btn.getAttribute("data-status") === status;
          btn.setAttribute("aria-selected", isSelected ? "true" : "false");
          btn.setAttribute("tabindex", isSelected ? "0" : "-1");
          if (isSelected) {
            btn.className = "tab-btn inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-light-primary text-light-on-primary transition-colors duration-state-change ease-state-change";
            const badge = btn.querySelector("span:last-child");
            badge.className = "font-mono text-mono-sm px-1.5 rounded-full bg-light-surface text-light-primary tabular-nums";
          } else {
            btn.className = "tab-btn inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded text-light-on-surface-variant hover:text-light-on-surface hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change";
            const badge = btn.querySelector("span:last-child");
            badge.className = "font-mono text-mono-sm px-1.5 rounded-full bg-light-surface-variant text-light-on-surface-variant tabular-nums";
          }
        });
        renderTable();
      }

      document.getElementById("status-tablist").addEventListener("click", (e) => {
        const btn = e.target.closest(".tab-btn");
        if (btn) setActiveTab(btn.getAttribute("data-status"));
      });

      document.querySelectorAll("[data-filter-kpi]").forEach(card => {
        card.addEventListener("click", () => {
          setActiveTab(card.getAttribute("data-filter-kpi"));
        });
      });

      document.getElementById("search-input").addEventListener("input", (e) => {
        searchQuery = e.target.value;
        renderTable();
      });

      document.getElementById("doubts-table-body").addEventListener("click", (e) => {
        const btn = e.target.closest("button[data-action]");
        if (!btn) return;
        const id = btn.getAttribute("data-id");
        const action = btn.getAttribute("data-action");
        const item = doubts.find(d => d.id === id);
        if (!item) return;
        if (action === "atender") item.status = "atendida";
        if (action === "agendar") item.status = "agendada";
        if (action === "reabrir") item.status = "nao_atendida";
        renderKPIsAndCharts();
        renderTable();
      });

      const modal = document.getElementById("modal-backdrop");
      document.getElementById("btn-open-modal").addEventListener("click", () => { modal.hidden = false; });
      document.getElementById("btn-close-modal").addEventListener("click", () => { modal.hidden = true; });
      document.getElementById("btn-cancel-modal").addEventListener("click", () => { modal.hidden = true; });

      document.getElementById("new-doubt-form").addEventListener("submit", (e) => {
        e.preventDefault();
        const client = document.getElementById("input-client").value.trim();
        const category = document.getElementById("input-category").value;
        const status = document.getElementById("input-status").value;
        const question = document.getElementById("input-question").value.trim();
        if (!client || !question) return;

        const nextNum = 1049 + doubts.length - 12;
        doubts.unshift({
          id: "#DV-" + nextNum,
          client,
          question,
          category,
          date: "Agora",
          status
        });

        e.target.reset();
        modal.hidden = true;
        renderKPIsAndCharts();
        renderTable();
      });

      renderKPIsAndCharts();
      renderTable();
    })();
  </script>


</body></html>