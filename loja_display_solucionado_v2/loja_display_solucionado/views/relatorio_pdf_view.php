<?php
$forma = ['pix' => 'Pix', 'boleto' => 'Boleto', 'cartao' => 'Cartão'];
$statusLabels = [
    'novo' => 'Novo',
    'separacao' => 'Em separação',
    'enviado' => 'Enviado',
    'entregue' => 'Entregue',
    'cancelado' => 'Cancelado',
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Extrato Gerencial · Loja Display</title>
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>views/img/logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            color: #1c1917;
            background: #f4f1ea;
            line-height: 1.45;
            padding: 24px;
        }
        .barra-acoes {
            max-width: 1020px;
            margin: 0 auto 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            background: #17130f;
            color: #fff;
            padding: 14px 20px;
            border-radius: 12px;
        }
        .barra-acoes button, .barra-acoes a {
            background: #d9480f;
            color: #fff;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            font-size: .92rem;
        }
        .barra-acoes a.sec {
            background: transparent;
            border: 1px solid rgba(255,255,255,.35);
        }
        .folha {
            max-width: 1020px;
            margin: 0 auto;
            background: #fff;
            padding: 36px 40px;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(0,0,0,.08);
        }
        .cabecalho {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #17130f;
            padding-bottom: 18px;
            margin-bottom: 24px;
            gap: 16px;
        }
        .cabecalho h1 {
            font-family: 'Fraunces', Georgia, serif;
            font-size: 1.85rem;
            color: #17130f;
        }
        .cabecalho .sub { color: #5f5750; font-size: .9rem; margin-top: 4px; }
        .meta { text-align: right; font-size: .85rem; color: #5f5750; }
        h2 {
            font-family: 'Fraunces', Georgia, serif;
            font-size: 1.2rem;
            color: #17130f;
            margin: 26px 0 12px;
            padding-bottom: 6px;
            border-bottom: 1px solid #e5dfd5;
        }
        .kpis {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 16px;
        }
        .kpi {
            border: 1px solid #e5dfd5;
            border-left: 4px solid #d9480f;
            border-radius: 10px;
            padding: 12px 14px;
            background: #faf8f4;
        }
        .kpi small { display: block; font-size: .75rem; color: #5f5750; text-transform: uppercase; letter-spacing: .04em; }
        .kpi strong { font-family: 'Fraunces', Georgia, serif; font-size: 1.3rem; color: #17130f; }
        .graficos-pdf {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-top: 12px;
        }
        .card-graf {
            border: 1px solid #e5dfd5;
            border-radius: 10px;
            padding: 12px;
            background: #fff;
        }
        .card-graf h3 { font-size: .92rem; margin-bottom: 8px; color: #17130f; }
        .graf-wrap { position: relative; height: 210px; }
        table { width: 100%; border-collapse: collapse; font-size: .84rem; margin-top: 8px; }
        th, td { padding: 8px 10px; border-bottom: 1px solid #e5dfd5; text-align: left; }
        th { background: #f7f3ec; font-size: .74rem; text-transform: uppercase; letter-spacing: .05em; color: #5f5750; }
        td.num, th.num { text-align: right; }
        .rodape-doc {
            margin-top: 32px;
            padding-top: 14px;
            border-top: 1px solid #e5dfd5;
            font-size: .8rem;
            color: #5f5750;
            display: flex;
            justify-content: space-between;
        }
        @media print {
            body { background: #fff; padding: 0; }
            .barra-acoes { display: none !important; }
            .folha { box-shadow: none; padding: 0; max-width: 100%; border-radius: 0; }
            .card-graf, table, tr { break-inside: avoid; }
            h2 { break-after: avoid; }
        }
    </style>
</head>
<body>
    <div class="barra-acoes">
        <div>
            <strong>Extrato Gerencial Consolidado — Loja Display</strong>
            <div style="font-size:.82rem;opacity:.8">Pronto para salvar em PDF ou imprimir</div>
        </div>
        <div style="display:flex;gap:10px">
            <a class="sec" href="<?= rota('admin') ?>">← Voltar ao Painel</a>
            <button type="button" onclick="window.print()">🖨️ Salvar / Imprimir PDF</button>
        </div>
    </div>

    <div class="folha" data-graficos="<?= e(json_encode($graficos, JSON_UNESCAPED_UNICODE)) ?>">
        <div class="cabecalho">
            <div>
                <h1>Loja Display · Extrato Gerencial</h1>
                <p class="sub">Relatório Consolidado de Balanço Financeiro, Estoque, Movimentações e Indicadores</p>
            </div>
            <div class="meta">
                <div><strong>Emitido em:</strong> <?= date('d/m/Y \à\s H:i') ?></div>
                <div><strong>Responsável:</strong> <?= e($_SESSION['usuario_nome'] ?? 'Administrador') ?></div>
                <div><strong>CNPJ:</strong> 12.345.678/0001-90</div>
            </div>
        </div>

        <h2>1. Resumo Executivo & Balanço Financeiro</h2>
        <div class="kpis">
            <div class="kpi">
                <small>Receita Líquida Paga</small>
                <strong><?= money($resumo['receita']) ?></strong>
            </div>
            <div class="kpi" style="border-left-color:#1f6f6b">
                <small>Faturamento Mês Atual</small>
                <strong><?= money($balanco['receita_mes_atual']) ?></strong>
            </div>
            <div class="kpi" style="border-left-color:#e8a33d">
                <small>Ticket Médio</small>
                <strong><?= money($balanco['ticket_medio']) ?></strong>
            </div>
            <div class="kpi" style="border-left-color:#3b5b92">
                <small>Patrimônio em Estoque</small>
                <strong><?= money($balanco['valor_estoque']) ?></strong>
            </div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Discos Ativos</th>
                    <th>Unidades Totais</th>
                    <th>Vendas Pagas</th>
                    <th>Pagamentos Pendentes</th>
                    <th>Cancelados / Reembolsados</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong><?= (int)$totais['produtos'] ?> títulos</strong></td>
                    <td><strong><?= (int)$totais['unidades'] ?> un.</strong></td>
                    <td><strong><?= (int)$resumo['vendas'] ?> pedidos</strong></td>
                    <td><?= money($balanco['receita_pendente']) ?></td>
                    <td><?= money($balanco['receita_reembolsada']) ?></td>
                </tr>
            </tbody>
        </table>

        <h2>2. Indicadores Visuais e Gráficos</h2>
        <div class="graficos-pdf">
            <div class="card-graf">
                <h3>Receita Mensal (Últimos 6 meses)</h3>
                <div class="graf-wrap"><canvas id="pdf-receita"></canvas></div>
            </div>
            <div class="card-graf">
                <h3>Distribuição de Estoque por Gênero</h3>
                <div class="graf-wrap"><canvas id="pdf-estoque"></canvas></div>
            </div>
            <div class="card-graf">
                <h3>Meios de Pagamento Utilizados</h3>
                <div class="graf-wrap"><canvas id="pdf-tipos"></canvas></div>
            </div>
            <div class="card-graf">
                <h3>Discos Mais Vendidos (Unidades)</h3>
                <div class="graf-wrap"><canvas id="pdf-top"></canvas></div>
            </div>
        </div>

        <h2>3. Inventário Completo de Discos em Catálogo</h2>
        <table>
            <thead>
                <tr>
                    <th>Álbum / Título</th>
                    <th>Artista</th>
                    <th>Gênero</th>
                    <th>Ano</th>
                    <th>Status</th>
                    <th class="num">Preço Unit.</th>
                    <th class="num">Estoque</th>
                    <th class="num">Subtotal Estoque</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($produtos as $p): ?>
                <tr>
                    <td><strong><?= e($p['nome']) ?></strong></td>
                    <td><?= e($p['descricao']) ?></td>
                    <td><?= e($p['categoria']) ?></td>
                    <td><?= !empty($p['ano_lancamento']) ? (int)$p['ano_lancamento'] : '—' ?></td>
                    <td><?= $p['ativo'] ? 'Ativo' : 'Desativado' ?></td>
                    <td class="num"><?= $p['preco'] !== null ? money($p['preco']) : '—' ?></td>
                    <td class="num"><?= (int)$p['estoque'] ?> un.</td>
                    <td class="num"><?= money((float)$p['preco'] * (int)$p['estoque']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <h2>4. Histórico Recente de Pedidos</h2>
        <?php if (!$vendas): ?>
            <p style="font-size:.88rem;color:#5f5750">Nenhum pedido registrado.</p>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Pedido</th>
                    <th>Data</th>
                    <th>Cliente</th>
                    <th>CPF</th>
                    <th>Pagamento</th>
                    <th>Situação</th>
                    <th class="num">Valor Total</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($vendas as $v): ?>
                <tr>
                    <td>#<?= (int)$v['id'] ?></td>
                    <td><?= e(date('d/m/Y', strtotime($v['data']))) ?></td>
                    <td><?= e($v['cliente']) ?></td>
                    <td><?= e($v['cpf_comprador'] ?: '—') ?></td>
                    <td><?= e($forma[$v['forma_pagamento']] ?? '—') ?><?= $v['forma_pagamento'] === 'cartao' && $v['parcelas'] > 1 ? " ({$v['parcelas']}x)" : '' ?></td>
                    <td><?= e($statusLabels[$v['status_pedido']] ?? $v['status_pedido']) ?></td>
                    <td class="num"><strong><?= money($v['valor_total']) ?></strong></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>

        <h2>5. Movimentações de Estoque</h2>
        <?php if (!$movs): ?>
            <p style="font-size:.88rem;color:#5f5750">Nenhuma movimentação registrada.</p>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Data / Hora</th>
                    <th>Disco</th>
                    <th>Tipo</th>
                    <th>Origem</th>
                    <th class="num">Quantidade</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($movs as $m): ?>
                <tr>
                    <td><?= e(date('d/m/Y H:i', strtotime($m['data']))) ?></td>
                    <td><?= e($m['nome']) ?></td>
                    <td><?= $m['tipo'] === 'saida' ? 'Saída' : 'Entrada' ?></td>
                    <td><?= $m['origem'] === 'venda' ? 'Venda #' : 'Entrada #' ?><?= (int)$m['origem_id'] ?></td>
                    <td class="num"><?= $m['tipo'] === 'saida' ? '−' : '+' ?><?= (int)$m['quantidade'] ?> un.</td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>

        <div class="rodape-doc">
            <span>Loja Display — Sistema de Gestão de Discos de Vinil</span>
            <span>Documento gerado eletronicamente em <?= date('d/m/Y H:i') ?></span>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const caixa = document.querySelector('[data-graficos]');
        if (!caixa || typeof Chart === 'undefined') return;
        const d = JSON.parse(caixa.dataset.graficos);
        const paleta = ['#d9480f', '#1f6f6b', '#e8a33d', '#8c2f39', '#3b5b92', '#6b7a3a'];
        Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
        Chart.defaults.color = '#5f5750';
        Chart.defaults.maintainAspectRatio = false;
        Chart.defaults.animation = false;
        const brl = v => v.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });

        new Chart(document.getElementById('pdf-receita'), {
            type: 'line',
            data: { labels: d.receita.labels, datasets: [{ data: d.receita.valores, borderColor: '#d9480f', backgroundColor: 'rgba(217,72,15,.14)', fill: true, tension: .3 }] },
            options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { callback: v => brl(v) } } } }
        });

        new Chart(document.getElementById('pdf-estoque'), {
            type: 'bar',
            data: { labels: d.estoque.labels, datasets: [{ data: d.estoque.valores, backgroundColor: paleta, borderRadius: 4 }] },
            options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
        });

        new Chart(document.getElementById('pdf-tipos'), {
            type: 'doughnut',
            data: { labels: d.tipos.labels, datasets: [{ data: d.tipos.valores, backgroundColor: ['#d9480f', '#1f6f6b', '#e8a33d'], borderWidth: 0 }] },
            options: { cutout: '58%', plugins: { legend: { position: 'bottom' } } }
        });

        new Chart(document.getElementById('pdf-top'), {
            type: 'bar',
            data: { labels: d.top.labels, datasets: [{ data: d.top.valores, backgroundColor: '#1f6f6b', borderRadius: 4 }] },
            options: { indexAxis: 'y', plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { precision: 0 } } } }
        });

        setTimeout(() => { window.print(); }, 450);
    });
    </script>
</body>
</html>
