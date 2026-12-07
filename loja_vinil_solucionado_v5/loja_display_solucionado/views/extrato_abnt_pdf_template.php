<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Extrato e Balanço Gerencial — Loja-Vinil (ABNT)</title>
<style>
  @page {
    margin: 3cm 2cm 2cm 3cm;
  }
  body {
    font-family: "DejaVu Sans", Arial, sans-serif;
    font-size: 10pt;
    line-height: 1.5;
    color: #111111;
    margin: 0;
    padding: 0;
  }
  .cabecalho-abnt {
    text-align: center;
    border-bottom: 1.5pt solid #111111;
    padding-bottom: 10pt;
    margin-bottom: 18pt;
  }
  .cabecalho-abnt .instituicao {
    font-size: 11pt;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 0.5pt;
  }
  .cabecalho-abnt .subtitulo {
    font-size: 9pt;
    color: #333333;
    margin-top: 2pt;
  }
  .titulo-documento {
    font-size: 12pt;
    font-weight: bold;
    text-align: center;
    text-transform: uppercase;
    margin: 14pt 0 6pt 0;
  }
  .meta-emissao {
    font-size: 8.5pt;
    color: #444444;
    text-align: right;
    margin-bottom: 14pt;
  }
  h2 {
    font-size: 10.5pt;
    font-weight: bold;
    text-transform: uppercase;
    margin: 16pt 0 8pt 0;
    border-bottom: 0.75pt solid #666666;
    padding-bottom: 3pt;
  }
  p {
    text-align: justify;
    margin: 0 0 10pt 0;
  }
  table.abnt-tabela {
    width: 100%;
    border-collapse: collapse;
    margin: 10pt 0 14pt 0;
    font-size: 8.5pt;
  }
  table.abnt-tabela th {
    background-color: #f0f0f0;
    color: #111111;
    font-weight: bold;
    border-top: 1pt solid #111111;
    border-bottom: 1pt solid #111111;
    padding: 5pt 6pt;
    text-align: left;
  }
  table.abnt-tabela td {
    border-bottom: 0.5pt solid #cccccc;
    padding: 4.5pt 6pt;
    vertical-align: top;
  }
  .num { text-align: right; }
  .centro { text-align: center; }
  .rodape-abnt {
    margin-top: 20pt;
    padding-top: 8pt;
    border-top: 0.75pt solid #888888;
    font-size: 8pt;
    color: #444444;
    text-align: center;
  }
</style>
</head>
<body>
  <div class="cabecalho-abnt">
    <div class="instituicao">LOJA-VINIL — ACERVO E COMÉRCIO DE DISCOS DE VINIL</div>
    <div class="subtitulo">Relatório Contábil-Gerencial, Balanço Financeiro e Posição de Estoque</div>
  </div>

  <div class="titulo-documento">EXTRATO DE MOVIMENTAÇÃO, VENDAS E BALANÇO PATRIMONIAL DE ESTOQUE</div>
  <div class="meta-emissao">
    Emitido em: <?= e(date('d/m/Y \à\s H:i')) ?> · Responsável: <?= e($emitidoPor) ?>
  </div>

  <h2>1. Síntese do Balanço Financeiro</h2>
  <p>
    O presente extrato consolida os indicadores financeiros e operacionais apurados até <?= e(date('d/m/Y')) ?>,
    contemplando receitas confirmadas, valores pendentes, custos de aquisição junto a fornecedores e avaliação do acervo físico em estoque.
  </p>

  <table class="abnt-tabela">
    <thead>
      <tr>
        <th>Indicador Financeiro / Operacional</th>
        <th class="num">Valor / Quantidade</th>
      </tr>
    </thead>
    <tbody>
      <tr><td>Receita Total Paga (Pedidos Confirmados)</td><td class="num"><strong><?= e(money($balanco['receita_paga'])) ?></strong></td></tr>
      <tr><td>Receita Paga no Mês Corrente</td><td class="num"><?= e(money($balanco['receita_mes_atual'])) ?></td></tr>
      <tr><td>Receita Pendente de Liquidação</td><td class="num"><?= e(money($balanco['receita_pendente'])) ?></td></tr>
      <tr><td>Valores Cancelados ou Reembolsados</td><td class="num"><?= e(money($balanco['receita_reembolsada'])) ?></td></tr>
      <tr><td>Ticket Médio por Pedido Pago</td><td class="num"><?= e(money($balanco['ticket_medio'])) ?></td></tr>
      <tr><td>Valor de Venda Estimado do Estoque Atual</td><td class="num"><?= e(money($balanco['valor_estoque'])) ?></td></tr>
      <tr><td>Custo Total Registrado em Entradas de Fornecedores</td><td class="num"><?= e(money($balanco['custo_entradas'])) ?></td></tr>
      <tr><td>Títulos Ativos / Unidades Totais em Estoque</td><td class="num"><?= (int)$totais['produtos'] ?> títulos / <?= (int)$totais['unidades'] ?> un.</td></tr>
    </tbody>
  </table>

  <h2>2. Demonstrativo de Pedidos e Vendas</h2>
  <table class="abnt-tabela">
    <thead>
      <tr>
        <th class="centro">ID</th>
        <th>Data</th>
        <th>Cliente</th>
        <th>Forma Pgto.</th>
        <th>Status Pedido / Pgto.</th>
        <th class="num">Valor Total</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($vendas as $v):
        $fp = $v['forma_pagamento'] ?? 'pix';
        $parc = (int)($v['parcelas'] ?? 1);
        $fpTxt = $fp === 'cartao' ? "Cartão ({$parc}x)" : ($fp === 'boleto' ? 'Boleto' : 'Pix');
      ?>
      <tr>
        <td class="centro">#<?= (int)$v['id'] ?></td>
        <td><?= e($v['data']) ?></td>
        <td><?= e($v['cliente']) ?></td>
        <td><?= e($fpTxt) ?></td>
        <td><?= e(strtoupper((string)($v['status_pedido'] ?? 'novo'))) ?> / <?= e(strtoupper((string)($v['status_pagamento'] ?? 'pago'))) ?></td>
        <td class="num"><?= e(money($v['valor_total'])) ?></td>
      </tr>
      <?php endforeach; ?>
      <?php if (!$vendas): ?>
      <tr><td colspan="6" class="centro">Nenhum pedido registrado no período.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <h2>3. Entradas de Mercadoria por Fornecedor</h2>
  <table class="abnt-tabela">
    <thead>
      <tr>
        <th>Nota / Data</th>
        <th>Fornecedor</th>
        <th>Disco / Condição / Variação</th>
        <th class="num">Qtd.</th>
        <th class="num">Custo Unit.</th>
        <th class="num">Total</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($entradas as $ent): ?>
      <tr>
        <td><?= e($ent['numero_nota'] ?? 'S/N') ?><br><small><?= e(substr((string)$ent['data_entrada'], 0, 10)) ?></small></td>
        <td><?= e($ent['fornecedor_nome']) ?></td>
        <td><?= e($ent['produto_nome']) ?> [<?= e(condicao_label($ent['condicao_disco'] ?? 'novo')) ?> - <?= e($ent['variacao']) ?>]</td>
        <td class="num"><?= (int)$ent['quantidade'] ?></td>
        <td class="num"><?= e(money($ent['custo_unitario'])) ?></td>
        <td class="num"><?= e(money($ent['valor_total'])) ?></td>
      </tr>
      <?php endforeach; ?>
      <?php if (!$entradas): ?>
      <tr><td colspan="6" class="centro">Nenhuma entrada de fornecedor registrada.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <h2>4. Inventário de Discos em Estoque</h2>
  <table class="abnt-tabela">
    <thead>
      <tr>
        <th>Álbum / Artista</th>
        <th>Gênero</th>
        <th>Condição / Variação</th>
        <th class="num">Preço</th>
        <th class="num">Estoque</th>
        <th class="num">Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($inventario as $item): ?>
      <tr>
        <td><?= e($item['nome']) ?> — <small><?= e($item['artista']) ?></small></td>
        <td><?= e($item['categoria']) ?></td>
        <td><?= e(condicao_label($item['condicao_disco'] ?? 'novo')) ?> — <?= e($item['variacao']) ?></td>
        <td class="num"><?= e(money($item['preco'])) ?></td>
        <td class="num"><?= (int)$item['estoque'] ?></td>
        <td class="num"><?= e(money($item['valor_total_estoque'])) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="rodape-abnt">
    Documento gerado automaticamente pelo sistema Loja-Vinil em conformidade com diretrizes de formatação ABNT (NBR 14724 / NBR 6022).
  </div>
</body>
</html>
