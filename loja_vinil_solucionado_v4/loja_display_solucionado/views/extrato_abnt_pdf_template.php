<?php
$forma = ['pix' => 'Pix', 'boleto' => 'Boleto', 'cartao' => 'Cartão'];
$statusLabels = [
    'novo' => 'Novo',
    'separacao' => 'Em separação',
    'enviado' => 'Enviado',
    'entregue' => 'Entregue',
    'cancelado' => 'Cancelado',
];
$composerInstalado = $composerInstalado ?? true;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório Gerencial ABNT — Loja-Vinil</title>
    <style>
        /* Normas ABNT: papel A4, margens superior e esquerda 3cm; inferior e direita 2cm */
        @page {
            size: A4 portrait;
            margin: 3cm 2cm 2cm 3cm;
        }
        * { box-sizing: border-box; }
        body {
            font-family: "Times New Roman", Times, Georgia, serif;
            font-size: 12pt;
            line-height: 1.5;
            color: #111111;
            margin: 0;
            padding: 0;
        }
        .aviso-composer {
            background: #fff3cd;
            border: 1.5px solid #d9480f;
            color: #1c1917;
            padding: 14px 18px;
            margin: 20px auto;
            max-width: 780px;
            font-family: Arial, sans-serif;
            font-size: 10pt;
        }
        .capa-abnt {
            text-align: center;
            page-break-after: always;
            padding-top: 1cm;
        }
        .instituicao {
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5pt;
            line-height: 1.4;
        }
        .autor-abnt {
            margin-top: 2.5cm;
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
        }
        .titulo-abnt {
            margin-top: 5.5cm;
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.4;
        }
        .subtitulo-abnt {
            font-size: 12pt;
            font-weight: normal;
            margin-top: 0.4cm;
        }
        .local-ano-abnt {
            margin-top: 7.5cm;
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.4;
        }
        .folha-rosto {
            page-break-after: always;
            padding-top: 0.5cm;
        }
        .natureza-trabalho {
            width: 8cm;
            margin-left: auto;
            margin-top: 3cm;
            text-align: justify;
            font-size: 10pt;
            line-height: 1.25;
        }
        .sumario-abnt {
            page-break-after: always;
        }
        .sumario-titulo {
            text-align: center;
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 1cm;
        }
        .sumario-linha {
            font-size: 12pt;
            margin-bottom: 6pt;
            border-bottom: 1px dotted #666;
        }
        h1.secao-primaria {
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 18pt;
            margin-bottom: 10pt;
            page-break-after: avoid;
        }
        h2.secao-secundaria {
            font-size: 12pt;
            font-weight: bold;
            margin-top: 14pt;
            margin-bottom: 8pt;
            page-break-after: avoid;
        }
        p.corpo {
            text-align: justify;
            text-indent: 1.25cm;
            margin: 0 0 8pt 0;
        }
        .tabela-titulo {
            font-size: 10pt;
            font-weight: bold;
            margin-top: 12pt;
            margin-bottom: 4pt;
            text-align: left;
            page-break-after: avoid;
        }
        table.abnt {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5pt;
            line-height: 1.2;
            margin-bottom: 4pt;
        }
        table.abnt thead th {
            border-top: 1.5pt solid #000000;
            border-bottom: 1pt solid #000000;
            padding: 5pt 4pt;
            text-align: left;
            font-weight: bold;
        }
        table.abnt tbody td {
            padding: 4pt 4pt;
            border-bottom: 0.4pt solid #cccccc;
            vertical-align: top;
        }
        table.abnt tbody tr:last-child td {
            border-bottom: 1.5pt solid #000000;
        }
        .num { text-align: right !important; white-space: nowrap; }
        .tabela-fonte {
            font-size: 9pt;
            margin-bottom: 14pt;
            text-align: left;
        }
        .barra-wrap {
            width: 100%;
            background: #eae6df;
            height: 9pt;
            border-radius: 2pt;
        }
        .barra-fill {
            background: #d9480f;
            height: 9pt;
            border-radius: 2pt;
        }
    </style>
</head>
<body>

<?php if (!$composerInstalado): ?>
<div class="aviso-composer">
    <strong>Aviso de Configuração do Composer:</strong> A pasta <code>vendor/</code> ainda não foi gerada neste servidor. Execute <code>composer install</code> na raiz do projeto para gerar o binário PDF diretamente pelo Dompdf, ou utilize <strong>Ctrl + P → Salvar como PDF</strong> nesta visualização já formatada em ABNT.
</div>
<?php endif; ?>

<!-- CAPA -->
<div class="capa-abnt">
    <div class="instituicao">
        LOJA-VINIL — COMÉRCIO DE DISCOS DE VINIL LTDA<br>
        DEPARTAMENTO DE ADMINISTRAÇÃO E CONTROLE PATRIMONIAL
    </div>

    <div class="autor-abnt">
        <?= e($emitidoPor) ?>
    </div>

    <div class="titulo-abnt">
        EXTRATO GERENCIAL DE ESTOQUE, FORNECEDORES E BALANÇO FINANCEIRO
        <div class="subtitulo-abnt">Relatório Consolidado de Operações Fonográficas</div>
    </div>

    <div class="local-ano-abnt">
        RIO DE JANEIRO — RJ<br>
        <?= e($anoAtual) ?>
    </div>
</div>

<!-- FOLHA DE ROSTO -->
<div class="folha-rosto">
    <div style="text-align:center;font-weight:bold;text-transform:uppercase;">
        <?= e($emitidoPor) ?>
    </div>

    <div style="text-align:center;margin-top:4.5cm;font-size:14pt;font-weight:bold;text-transform:uppercase;">
        EXTRATO GERENCIAL DE ESTOQUE, FORNECEDORES E BALANÇO FINANCEIRO
    </div>

    <div class="natureza-trabalho">
        Relatório técnico-administrativo apresentado à Diretoria da Loja-Vinil como instrumento de auditoria de inventário fonográfico, entradas de mercadorias por fornecedor, fluxo de estoque e desempenho financeiro consolidado em <?= e($emitidoEm) ?>.
    </div>

    <div style="text-align:center;margin-top:7cm;font-weight:bold;text-transform:uppercase;">
        RIO DE JANEIRO — RJ<br>
        <?= e($anoAtual) ?>
    </div>
</div>

<!-- SUMÁRIO -->
<div class="sumario-abnt">
    <div class="sumario-titulo">SUMÁRIO</div>
    <div class="sumario-linha"><strong>1 INTRODUÇÃO E SÍNTESE OPERACIONAL</strong></div>
    <div class="sumario-linha"><strong>2 BALANÇO FINANCEIRO E INDICADORES DE DESEMPENHO</strong></div>
    <div class="sumario-linha" style="padding-left:0.8cm;">2.1 Evolução da Receita Mensal</div>
    <div class="sumario-linha" style="padding-left:0.8cm;">2.2 Distribuição de Estoque por Gênero Musical</div>
    <div class="sumario-linha"><strong>3 INVENTÁRIO COMPLETO DE DISCOS DE VINIL</strong></div>
    <div class="sumario-linha"><strong>4 FORNECEDORES E ENTRADAS DE MERCADORIAS</strong></div>
    <div class="sumario-linha" style="padding-left:0.8cm;">4.1 Fornecedores Homologados</div>
    <div class="sumario-linha" style="padding-left:0.8cm;">4.2 Registro de Entradas de Estoque por Fornecedor</div>
    <div class="sumario-linha"><strong>5 HISTÓRICO GERAL DE MOVIMENTAÇÕES DE ESTOQUE</strong></div>
    <div class="sumario-linha"><strong>6 REGISTRO CONSOLIDADO DE VENDAS</strong></div>
</div>

<!-- CORPO DO RELATÓRIO -->
<h1 class="secao-primaria">1 INTRODUÇÃO E SÍNTESE OPERACIONAL</h1>
<p class="corpo">
    O presente documento apresenta o extrato gerencial consolidado da <strong>Loja-Vinil</strong>, emitido em <?= e($emitidoEm) ?> sob responsabilidade de <?= e($emitidoPor) ?>. As informações aqui sistematizadas refletem integralmente a base de dados transacional do estabelecimento, contemplando o catálogo ativo de discos de vinil (LP), as entradas de mercadorias provenientes de fornecedores e o faturamento líquido.
</p>
<p class="corpo">
    No momento da emissão deste relatório, o acervo conta com <strong><?= (int)$totais['produtos'] ?> títulos ativos</strong> na vitrine, totalizando <strong><?= (int)$totais['unidades'] ?> unidades físicas</strong> disponíveis em estoque, avaliadas em <strong><?= money($balanco['valor_estoque']) ?></strong>. Foram contabilizadas <strong><?= (int)$resumo['vendas'] ?> vendas confirmadas</strong>, perfazendo uma receita líquida acumulada de <strong><?= money($resumo['receita']) ?></strong>.
</p>

<h1 class="secao-primaria">2 BALANÇO FINANCEIRO E INDICADORES DE DESEMPENHO</h1>
<p class="corpo">
    A Tabela 1 sintetiza os indicadores financeiros, o patrimônio imobilizado em acervo fonográfico e os investimentos registrados em compras junto a fornecedores.
</p>

<div class="tabela-titulo">Tabela 1 — Indicadores financeiros e patrimoniais consolidados</div>
<table class="abnt">
    <thead>
        <tr>
            <th>Indicador Gerencial</th>
            <th>Base de Apuração</th>
            <th class="num">Valor Apurado</th>
        </tr>
    </thead>
    <tbody>
        <tr><td>Receita Líquida Confirmada (Paga)</td><td>Pedidos finalizados e pagos</td><td class="num"><?= money($balanco['receita_paga']) ?></td></tr>
        <tr><td>Faturamento do Mês Corrente</td><td>Competência <?= date('m/Y') ?></td><td class="num"><?= money($balanco['receita_mes_atual']) ?></td></tr>
        <tr><td>Ticket Médio por Pedido</td><td>Receita paga / <?= (int)$balanco['vendas_pagas'] ?> pedidos</td><td class="num"><?= money($balanco['ticket_medio']) ?></td></tr>
        <tr><td>Patrimônio Imobilizado em Estoque</td><td><?= (int)$totais['unidades'] ?> discos ativos</td><td class="num"><?= money($balanco['valor_estoque']) ?></td></tr>
        <tr><td>Custo Total de Entradas (Fornecedores)</td><td>Lotes registrados em estoque</td><td class="num"><?= money($balanco['custo_entradas']) ?></td></tr>
        <tr><td>Receita Pendente de Liquidação</td><td>Pedidos aguardando compensação</td><td class="num"><?= money($balanco['receita_pendente']) ?></td></tr>
        <tr><td>Pedidos Cancelados / Reembolsados</td><td>Estornos registrados</td><td class="num"><?= money($balanco['receita_reembolsada']) ?></td></tr>
    </tbody>
</table>
<div class="tabela-fonte">Fonte: Sistema de Gestão Loja-Vinil (<?= e($anoAtual) ?>).</div>

<h2 class="secao-secundaria">2.1 Evolução da Receita Mensal</h2>
<div class="tabela-titulo">Tabela 2 — Faturamento nos últimos 6 meses</div>
<table class="abnt">
    <thead>
        <tr>
            <th>Competência</th>
            <th style="width:45%">Representação Proporcional</th>
            <th class="num">Receita (R$)</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $maxRec = max(1, ...($receitaMensal['valores'] ?: [1]));
    foreach ($receitaMensal['labels'] as $idx => $mesLbl):
        $val = (float)($receitaMensal['valores'][$idx] ?? 0);
        $pct = round(($val / $maxRec) * 100);
    ?>
        <tr>
            <td><?= e($mesLbl) ?></td>
            <td><div class="barra-wrap"><div class="barra-fill" style="width:<?= $pct ?>%"></div></div></td>
            <td class="num"><?= money($val) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<div class="tabela-fonte">Fonte: Sistema de Gestão Loja-Vinil (<?= e($anoAtual) ?>).</div>

<h2 class="secao-secundaria">2.2 Distribuição de Estoque por Gênero Musical</h2>
<div class="tabela-titulo">Tabela 3 — Quantidade de discos em estoque por categoria</div>
<table class="abnt">
    <thead>
        <tr>
            <th>Categoria / Gênero</th>
            <th style="width:45%">Distribuição Gráfica</th>
            <th class="num">Unidades</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $maxCat = max(1, ...($catResumo['valores'] ?: [1]));
    foreach ($catResumo['labels'] as $idx => $catLbl):
        $qtd = (int)($catResumo['valores'][$idx] ?? 0);
        $pct = round(($qtd / $maxCat) * 100);
    ?>
        <tr>
            <td><?= e($catLbl) ?></td>
            <td><div class="barra-wrap"><div class="barra-fill" style="width:<?= $pct ?>%;background:#1f6f6b"></div></div></td>
            <td class="num"><?= $qtd ?> un.</td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<div class="tabela-fonte">Fonte: Sistema de Gestão Loja-Vinil (<?= e($anoAtual) ?>).</div>

<h1 class="secao-primaria">3 INVENTÁRIO COMPLETO DE DISCOS DE VINIL</h1>
<p class="corpo">
    A relação detalhada de todos os títulos cadastrados no acervo, com identificação de artista, gênero, fornecedor principal, total de entradas recebidas, preço unitário e saldo físico em estoque, encontra-se discriminada na Tabela 4.
</p>

<div class="tabela-titulo">Tabela 4 — Inventário físico e financeiro do acervo de vinis</div>
<table class="abnt">
    <thead>
        <tr>
            <th>Álbum / Artista</th>
            <th>Gênero</th>
            <th>Fornecedor</th>
            <th>Edição</th>
            <th class="num">Preço Unit.</th>
            <th class="num">Entradas</th>
            <th class="num">Estoque</th>
            <th class="num">Subtotal</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($inventario as $item): ?>
        <tr>
            <td><strong><?= e($item['nome']) ?></strong><br><small><?= e($item['artista']) ?><?= !empty($item['ano_lancamento']) ? ' (' . (int)$item['ano_lancamento'] . ')' : '' ?></small></td>
            <td><?= e($item['categoria']) ?></td>
            <td><?= e($item['fornecedor'] ?: '—') ?></td>
            <td><?= e($item['variacao']) ?></td>
            <td class="num"><?= money($item['preco']) ?></td>
            <td class="num">+<?= (int)$item['total_entradas_qtd'] ?></td>
            <td class="num"><?= (int)$item['estoque'] ?></td>
            <td class="num"><?= money($item['valor_total_estoque']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<div class="tabela-fonte">Fonte: Sistema de Gestão Loja-Vinil (<?= e($anoAtual) ?>).</div>

<h1 class="secao-primaria">4 FORNECEDORES E ENTRADAS DE MERCADORIAS</h1>
<h2 class="secao-secundaria">4.1 Fornecedores Homologados</h2>
<div class="tabela-titulo">Tabela 5 — Fornecedores cadastrados e volume acumulado fornecido</div>
<table class="abnt">
    <thead>
        <tr>
            <th>Fornecedor / Razão Social</th>
            <th>CNPJ</th>
            <th>Cidade / UF (CEP)</th>
            <th class="num">Títulos</th>
            <th class="num">Unid. Fornecidas</th>
            <th class="num">Total Comprado</th>
        </tr>
    </thead>
    <tbody>
    <?php if (!$fornecedores): ?>
        <tr><td colspan="6">Nenhum fornecedor cadastrado.</td></tr>
    <?php else: foreach ($fornecedores as $f): ?>
        <tr>
            <td><strong><?= e($f['nome']) ?></strong></td>
            <td><?= e($f['cnpj'] ?: '—') ?></td>
            <td><?= e(($f['cidade'] ?: '—') . (!empty($f['uf']) ? '/' . $f['uf'] : '')) ?> <?= !empty($f['cep']) ? '(' . e($f['cep']) . ')' : '' ?></td>
            <td class="num"><?= (int)$f['total_discos'] ?></td>
            <td class="num"><?= (int)$f['total_unidades_fornecidas'] ?> un.</td>
            <td class="num"><?= money($f['valor_total_fornecido']) ?></td>
        </tr>
    <?php endforeach; endif; ?>
    </tbody>
</table>
<div class="tabela-fonte">Fonte: Sistema de Gestão Loja-Vinil (<?= e($anoAtual) ?>).</div>

<h2 class="secao-secundaria">4.2 Registro de Entradas de Estoque por Fornecedor</h2>
<div class="tabela-titulo">Tabela 6 — Lotes e notas de entrada de discos recebidos</div>
<table class="abnt">
    <thead>
        <tr>
            <th>Entrada</th>
            <th>Data</th>
            <th>Fornecedor</th>
            <th>Disco / Edição</th>
            <th>Nota Fiscal</th>
            <th class="num">Qtd.</th>
            <th class="num">Custo Unit.</th>
            <th class="num">Total Lote</th>
        </tr>
    </thead>
    <tbody>
    <?php if (!$entradas): ?>
        <tr><td colspan="8">Nenhuma entrada de fornecedor registrada.</td></tr>
    <?php else: foreach ($entradas as $ent): ?>
        <tr>
            <td>#<?= (int)$ent['id'] ?></td>
            <td><?= e(date('d/m/Y', strtotime($ent['data_entrada']))) ?></td>
            <td><strong><?= e($ent['fornecedor_nome']) ?></strong></td>
            <td><?= e($ent['produto_nome']) ?> (<?= e($ent['variacao']) ?>)</td>
            <td><?= e($ent['numero_nota'] ?: '—') ?></td>
            <td class="num">+<?= (int)$ent['quantidade'] ?></td>
            <td class="num"><?= money($ent['custo_unitario']) ?></td>
            <td class="num"><?= money($ent['valor_total']) ?></td>
        </tr>
    <?php endforeach; endif; ?>
    </tbody>
</table>
<div class="tabela-fonte">Fonte: Sistema de Gestão Loja-Vinil (<?= e($anoAtual) ?>).</div>

<h1 class="secao-primaria">5 HISTÓRICO GERAL DE MOVIMENTAÇÕES DE ESTOQUE</h1>
<div class="tabela-titulo">Tabela 7 — Registro cronológico de entradas e saídas de estoque</div>
<table class="abnt">
    <thead>
        <tr>
            <th>Data / Hora</th>
            <th>Disco</th>
            <th>Edição</th>
            <th>Origem / Fornecedor</th>
            <th class="num">Quantidade</th>
        </tr>
    </thead>
    <tbody>
    <?php if (!$movs): ?>
        <tr><td colspan="5">Nenhuma movimentação registrada no período.</td></tr>
    <?php else: foreach ($movs as $m): ?>
        <tr>
            <td><?= e(date('d/m/Y H:i', strtotime($m['data']))) ?></td>
            <td><?= e($m['nome']) ?></td>
            <td><?= e($m['variacao']) ?></td>
            <td>
                <?php if ($m['origem'] === 'venda'): ?>
                    Venda #<?= (int)$m['origem_id'] ?>
                <?php else: ?>
                    Entrada #<?= (int)$m['origem_id'] ?><?= !empty($m['fornecedor_nome']) ? ' (' . e($m['fornecedor_nome']) . ')' : '' ?>
                <?php endif; ?>
            </td>
            <td class="num"><?= $m['tipo'] === 'saida' ? '−' : '+' ?><?= (int)$m['quantidade'] ?> un.</td>
        </tr>
    <?php endforeach; endif; ?>
    </tbody>
</table>
<div class="tabela-fonte">Fonte: Sistema de Gestão Loja-Vinil (<?= e($anoAtual) ?>).</div>

<h1 class="secao-primaria">6 REGISTRO CONSOLIDADO DE VENDAS</h1>
<div class="tabela-titulo">Tabela 8 — Relação de pedidos realizados</div>
<table class="abnt">
    <thead>
        <tr>
            <th>Pedido</th>
            <th>Data</th>
            <th>Cliente</th>
            <th>Pagamento</th>
            <th>Situação</th>
            <th class="num">Valor Total</th>
        </tr>
    </thead>
    <tbody>
    <?php if (!$vendas): ?>
        <tr><td colspan="6">Nenhuma venda registrada.</td></tr>
    <?php else: foreach ($vendas as $v): ?>
        <tr>
            <td>#<?= (int)$v['id'] ?></td>
            <td><?= e(date('d/m/Y', strtotime($v['data']))) ?></td>
            <td><?= e($v['cliente']) ?></td>
            <td><?= e($forma[$v['forma_pagamento']] ?? '—') ?><?= $v['forma_pagamento'] === 'cartao' && $v['parcelas'] > 1 ? " ({$v['parcelas']}x)" : '' ?></td>
            <td><?= e($statusLabels[$v['status_pedido']] ?? $v['status_pedido']) ?></td>
            <td class="num"><?= money($v['valor_total']) ?></td>
        </tr>
    <?php endforeach; endif; ?>
    </tbody>
</table>
<div class="tabela-fonte">Fonte: Sistema de Gestão Loja-Vinil (<?= e($anoAtual) ?>).</div>

</body>
</html>
