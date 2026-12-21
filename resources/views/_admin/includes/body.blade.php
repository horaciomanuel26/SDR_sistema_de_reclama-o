<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Painel Atende+</title>
    <style>
        :root {
            box-sizing: border-box;
            padding-top: env(safe-area-inset-top, 0px);
            padding-bottom: env(safe-area-inset-bottom, 0px);
            --azul: #2563EB;
            --azul-escuro: #1D4ED8;
            --azul-claro: #EFF6FF;
            --badge: #DBEAFE;
            --texto: #212529;
            --sec: #6c757d;
            --borda: #E5E7EB;
            color-scheme: light
        }

        * {
            box-sizing: border-box
        }

        html {
            scroll-padding-top: env(safe-area-inset-top, 0px);
            background: #fff
        }

        body {
            margin: 0;
            background: #fff;
            color: var(--texto);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.5;
            display: flex;
            min-height: 100vh
        }

        aside {
            width: 230px;
            flex-shrink: 0;
            border-right: 1px solid var(--borda);
            padding: 24px 16px;
            background: #fff
        }

        .marca {
            font-size: 22px;
            font-weight: 700;
            margin: 0 10px 28px
        }

        .marca span {
            color: var(--azul)
        }

        aside a {
            display: block;
            padding: 10px 14px;
            border-radius: 12px;
            color: var(--sec);
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            margin-bottom: 4px
        }

        aside a:hover {
            background: var(--azul-claro);
            color: var(--azul)
        }

        aside a.on {
            background: var(--azul-claro);
            color: var(--azul);
            font-weight: 600
        }

        main {
            flex: 1;
            min-width: 0;
            padding: 32px
        }

        .topo {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 28px
        }

        .badge {
            display: inline-block;
            background: var(--badge);
            color: var(--azul);
            border-radius: 50rem;
            padding: 6px 14px;
            font-size: 14px;
            margin-bottom: 14px
        }

        h1 {
            font-size: 2.2rem;
            font-weight: 700;
            margin: 0 0 6px;
            line-height: 1.2
        }

        h1 span {
            color: var(--azul)
        }

        .sub {
            color: var(--sec);
            margin: 0
        }

        .btn {
            background: var(--azul);
            color: #fff;
            border: 1px solid var(--azul);
            border-radius: 8px;
            padding: 10px 22px;
            font-size: 16px;
            cursor: pointer
        }

        .btn:hover {
            background: var(--azul-escuro);
            border-color: var(--azul-escuro)
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 20px;
            margin-bottom: 28px
        }

        .card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 .125rem .25rem rgba(0, 0, 0, .075);
            padding: 24px;
            transition: transform .2s ease, box-shadow .2s ease
        }

        .card:hover {
            transform: translateY(-3px)
        }

        .icone {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: var(--azul-claro);
            color: var(--azul);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px
        }

        .icone svg {
            width: 22px;
            height: 22px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round
        }

        .card small {
            color: var(--sec);
            font-size: 14px
        }

        .card strong {
            display: block;
            font-size: 28px;
            font-weight: 700;
            margin: 2px 0
        }

        .card em {
            font-style: normal;
            font-size: 13px;
            color: var(--sec)
        }

        .grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 20px
        }

        .eyebrow {
            color: var(--azul);
            font-weight: 700;
            font-size: 13px;
            letter-spacing: .03em;
            text-transform: uppercase
        }

        h3 {
            font-size: 1.25rem;
            font-weight: 700;
            margin: 4px 0 20px
        }

        .bars {
            display: flex;
            align-items: flex-end;
            gap: 12px;
            height: 190px
        }

        .bar {
            flex: 1;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            align-items: center;
            font-size: 13px;
            color: var(--sec)
        }

        .bar i {
            display: block;
            width: 100%;
            background: var(--azul);
            border-radius: 8px 8px 0 0;
            margin-bottom: 8px;
            opacity: .9
        }

        .bar:hover i {
            opacity: 1;
            background: var(--azul-escuro)
        }

        .scroll {
            overflow-x: auto
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 15px
        }

        th,
        td {
            text-align: left;
            padding: 11px 8px;
            border-bottom: 1px solid var(--borda);
            white-space: nowrap
        }

        th {
            color: var(--sec);
            font-weight: 600;
            font-size: 13px
        }

        tr:last-child td {
            border-bottom: 0
        }

        .tag {
            border-radius: 50rem;
            padding: 3px 12px;
            font-size: 13px;
            background: var(--badge);
            color: var(--azul)
        }

        @media(max-width:820px) {
            body {
                flex-direction: column
            }

            aside {
                width: 100%;
                border-right: 0;
                border-bottom: 1px solid var(--borda);
                display: flex;
                gap: 6px;
                overflow-x: auto;
                padding: 12px 16px;
                align-items: center
            }

            .marca {
                margin: 0 12px 0 0
            }

            aside a {
                white-space: nowrap;
                margin: 0
            }

            .grid {
                grid-template-columns: 1fr
            }

            main {
                padding: 20px 16px
            }

            h1 {
                font-size: 1.8rem
            }
        }
    </style>
</head>

<body>
    @include('_admin.includes.menu')
    <main>
        @yield('conteudo_d')
    </main>
    <script>
        var dados = [
            ["Jul", 45],
            ["Ago", 62],
            ["Set", 50],
            ["Out", 78],
            ["Nov", 90],
            ["Dez", 70]
        ];
        var max = Math.max.apply(null, dados.map(function(d) {
            return d[1]
        }));
        document.getElementById("bars").innerHTML = dados.map(function(d) {
            return '<div class="bar"><i style="height:' + (d[1] / max * 85) + '%"></i>' + d[0] + '</div>';
        }).join("");
    </script>
</body>