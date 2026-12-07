<?php
require __DIR__ . '/partials/header.php';
$rotulosPedido = [
    'novo'      => 'Novo pedido',
    'separacao' => 'Em separação',
    'enviado'   => 'Enviado',
    'entregue'  => 'Entregue',
    'cancelado' => 'Cancelado',
];
$rotulosPag = [
    'pago'       => 'Pago',
    'pendente'   => 'Pendente',
    'reembolsado'=> 'Reembolsado',
];
?>
<div class="topo-pagina">
    <div>
        <h1>Painel de controle & balanço</h1>
        <p class="subtitulo-topo">Métricas de vendas, estoque, balanço financeiro e emissão de extrato em PDF (ABNT)</p>
    </div>
    <div class="acoes">
        <a class="btn" href="<?= rota('admin_extrato_pdf') ?>">Baixar Extrato / Balanço PDF (ABNT)</a>
        <?php if (is_admin()): ?>
            <a class="btn claro" href="<?= rota('admin_gestao_produtos') ?>">Gerenciar discos</a>
            <a class="btn claro" href="<?= rota('admin_categorias') ?>">Categorias</a>
            <a class="btn claro" href="<?= rota('admin_fornecedores') ?>">Fornecedores & Entradas</a>
            <a class="btn claro" href="<?= rota('admin_usuarios') ?>">Equipe</a>
        <?php endif; ?>
    </div>
</div>

<section class="kpis">
    <div class="kpi"><small>Receita paga</small><strong><?= money($balanco['receita_paga']) ?></strong></div>
    <div class="kpi"><small>Receita mês atual</small><strong><?= money($balanco['receita_mes_atual']) ?></strong></div>
    <div class="kpi"><small>Ticket médio</small><strong><?= money($balanco['ticket_medio']) ?></strong></div>
    <div class="kpi"><small>Valor em estoque</small><strong><?= money($balanco['valor_estoque']) ?></strong></div>
    <div class="kpi"><small>Custo entradas fornec.</small><strong><?= money($balanco['custo_entradas']) ?></strong></div>
    <div class="kpi"><small>Discos / Unidades</small><strong><?= (int)$totais['produtos'] ?> / <?= (int)$totais['unidades'] ?></strong></div>
</section>

<section class="painel balanco-box">
    <h2>Balanço financeiro e operacional</h2>
    <div class="balanco-grid">
        <div class="balanco-item">
            <small>Pedidos pagos confirmados</small>
            <strong><?= (int)$balanco['vendas_pagas'] ?> pedido(s) · <?= money($balanco['receita_paga']) ?></strong>
        </div>
        <div class="balanco-item">
            <small>Pagamentos pendentes</small>
            <strong><?= money($balanco['receita_pendente']) ?></strong>
        </div>
        <div class="balanco-item">
            <small>Cancelados / Reembolsados</small>
            <strong><?= money($balanco['receita_reembolsada']) ?></strong>
        </div>
        <div class="balanco-item">
            <small>Margem bruta estimada (Estoque - Custo)</small>
            <strong><?= money($balanco['valor_estoque'] - $balanco['custo_entradas']) ?></strong>
        </div>
    </div>
</section>

<section class="graficos">
    <div class="painel grafico-card">
        <h2>Receita paga nos últimos 6 meses</h2>
        <div class="grafico-caixa"><canvas id="graficoReceita"
            data-labels="<?= e(json_encode($receitaMensal['labels'])) ?>"
            data-valores="<?= e(json_encode($receitaMensal['valores'])) ?>"></canvas></div>
    </div>
    <div class="painel grafico-card">
        <h2>Unidades em estoque por gênero</h2>
        <div class="grafico-caixa"><canvas id="graficoCategorias"
            data-labels="<?= e(json_encode($porCategoria['labels'])) ?>"
            data-valores="<?= e(json_encode($porCategoria['valores'])) ?>"></canvas></div>
    </div>
    <div class="painel grafico-card">
        <h2>Pedidos por forma de pagamento</h2>
        <div class="grafico-caixa"><canvas id="graficoPagamentos"
            data-labels="<?= e(json_encode($porPagamento['labels'])) ?>"
            data-valores="<?= e(json_encode($porPagamento['valores'])) ?>"></canvas></div>
    </div>
</section>

<section class="grade-2">
    <div class="painel tabela-wrap">
        <h2>Mais vendidos</h2>
        <table>
            <thead><tr><th>Disco</th><th>Unid.</th><th>Total</th></tr></thead>
            <tbody>
            <?php foreach ($top as $t): ?>
                <tr><td><?= e($t['nome']) ?></td><td><?= (int)$t['qtd'] ?></td><td><?= money($t['total']) ?></td></tr>
            <?php endforeach; ?>
            <?php if (!$top): ?><tr><td colspan="3">Nenhuma venda registrada ainda.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="painel tabela-wrap">
        <h2>Estoque baixo / esgotado</h2>
        <table>
            <thead><tr><th>Disco</th><th>Condição / Variação</th><th>Qtd</th></tr></thead>
            <tbody>
            <?php foreach ($baixo as $b): ?>
                <tr>
                    <td><?= e($b['nome']) ?></td>
                    <td><?= e(condicao_label($b['condicao_disco'] ?? 'novo')) ?> · <?= e($b['variacao']) ?></td>
                    <td><?= (int)$b['quantidade'] ?> / mín. <?= (int)$b['minimo'] ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$baixo): ?><tr><td colspan="3">Todo o estoque está acima do mínimo.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="painel tabela-wrap">
    <h2>Pedidos recentes e acompanhamento</h2>
    <table>
        <thead>
            <tr>
                <th>Pedido</th><th>Data</th><th>Cliente</th><th>Entrega (CEP / Endereço)</th>
                <th>Pagamento</th><th>Valor</th><th>Status</th><th>Ação</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($vendas as $v):
            $fp = $v['forma_pagamento'] ?? 'pix';
            $parc = (int)($v['parcelas'] ?? 1);
            $fpLabel = $fp === 'cartao' ? "Cartão ({$parc}x)" : ($fp === 'boleto' ? 'Boleto' : 'Pix');
            $stPed = $v['status_pedido'] ?? 'novo';
            $stPag = $v['status_pagamento'] ?? 'pago';
        ?>
            <tr>
                <td>#<?= (int)$v['id'] ?></td>
                <td><?= e($v['data']) ?></td>
                <td>
                    <strong><?= e($v['cliente']) ?></strong>
                    <?php if (!empty($v['cpf_comprador'])): ?><br><small>CPF: <?= e($v['cpf_comprador']) ?></small><?php endif; ?>
                </td>
                <td>
                    <small>
                        <?= !empty($v['cep_entrega']) ? 'CEP ' . e($v['cep_entrega']) . ' — ' : '' ?>
                        <?= e($v['endereco_entrega'] ?? 'Retirada / Não informado') ?>
                    </small>
                </td>
                <td><?= e($fpLabel) ?></td>
                <td><strong><?= money($v['valor_total']) ?></strong></td>
                <td>
                    <span class="badge-status ped-<?= e($stPed) ?>"><?= e($rotulosPedido[$stPed] ?? $stPed) ?></span>
                    <span class="badge-status pag-<?= e($stPag) ?>"><?= e($rotulosPag[$stPag] ?? $stPag) ?></span>
                </td>
                <td>
                    <form method="post" action="<?= rota('admin_pedido_status') ?>" class="form-inline-status">
                        <?= csrf_field() ?>
                        <input type="hidden" name="venda_id" value="<?= (int)$v['id'] ?>">
                        <select name="status_pedido" aria-label="Status do pedido">
                            <?php foreach ($rotulosPedido as $k => $lbl): ?>
                                <option value="<?= $k ?>" <?= $stPed === $k ? 'selected' : '' ?>><?= e($lbl) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <select name="status_pagamento" aria-label="Status do pagamento">
                            <?php foreach ($rotulosPag as $k => $lbl): ?>
                                <option value="<?= $k ?>" <?= $stPag === $k ? 'selected' : '' ?>><?= e($lbl) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn claro pequeno" type="submit">Salvar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$vendas): ?><tr><td colspan="8">Nenhum pedido realizado ainda.</td></tr><?php endif; ?>
        </tbody>
    </table>
</section>

<section class="painel tabela-wrap">
    <h2>Inventário completo de discos e variações (Novo, Especial, Seminovo, Usado)</h2>
    <table>
        <thead>
            <tr>
                <th>Disco / Artista</th><th>Gênero</th><th>Fornecedor</th><th>Condição / Variação</th>
                <th>Preço</th><th>Entradas</th><th>Estoque</th><th>Valor em estoque</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($inventario as $inv): ?>
            <tr>
                <td>
                    <strong><?= e($inv['nome']) ?></strong>
                    <br><small><?= e($inv['artista']) ?><?= !empty($inv['ano_lancamento']) ? ' (' . (int)$inv['ano_lancamento'] . ')' : '' ?></small>
                </td>
                <td><?= e($inv['categoria']) ?></td>
                <td><?= e($inv['fornecedor'] ?? '—') ?></td>
                <td><strong><?= e(condicao_label($inv['condicao_disco'] ?? 'novo')) ?></strong> · <?= e($inv['variacao']) ?></td>
                <td><?= money($inv['preco']) ?></td>
                <td><?= (int)$inv['total_entradas_qtd'] ?> un.</td>
                <td><?= (int)$inv['estoque'] ?> un.</td>
                <td><?= money($inv['valor_total_estoque']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

<section class="painel tabela-wrap">
    <h2>Movimentações de estoque</h2>
    <table>
        <thead><tr><th>Data</th><th>Disco / Condição</th><th>Tipo</th><th>Qtd</th><th>Origem / Fornecedor</th></tr></thead>
        <tbody>
        <?php foreach ($movs as $m): ?>
            <tr>
                <td><?= e($m['data']) ?></td>
                <td><?= e($m['nome']) ?> <small>([<?= e(condicao_label($m['condicao_disco'] ?? 'novo')) ?>] <?= e($m['variacao']) ?>)</small></td>
                <td><?= $m['tipo'] === 'entrada' ? 'Entrada' : 'Saída' ?></td>
                <td><?= (int)$m['quantidade'] ?></td>
                <td>
                    <?= e($m['origem']) ?>
                    <?php if (!empty($m['fornecedor_nome'])): ?>
                        — <strong><?= e($m['fornecedor_nome']) ?></strong>
                        <?= !empty($m['numero_nota']) ? '(' . e($m['numero_nota']) . ')' : '' ?>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$movs): ?><tr><td colspan="5">Sem movimentações registradas.</td></tr><?php endif; ?>
        </tbody>
    </table>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
