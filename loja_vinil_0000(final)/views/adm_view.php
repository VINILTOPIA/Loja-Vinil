<?php
require __DIR__ . '/partials/header.php';
$forma = ['pix' => 'Pix', 'boleto' => 'Boleto', 'cartao' => 'Cartão'];
?>
<div class="topo-pagina">
    <h1><?= is_admin() ? 'Painel administrativo' : 'Painel do vendedor' ?></h1>
    <div class="acoes">
        <a class="btn claro" href="<?= rota('admin_extrato_pdf') ?>" target="_blank" rel="noopener">Gerar Extrato PDF (ABNT)</a>
        <a class="btn claro" href="<?= rota('admin_entradas') ?>">+ Entrada Fornecedor</a>
        <?php if (is_admin()): ?>
            <a class="btn claro" href="<?= rota('admin_categorias') ?>">+ Categorias</a>
            <a class="btn claro" href="<?= rota('admin_fornecedores') ?>">Fornecedores</a>
            <a class="btn claro" href="<?= rota('admin_usuarios') ?>">Equipe</a>
            <a class="btn claro" href="<?= rota('admin_gestao_produtos') ?>">Gerenciar discos</a>
            <a class="btn" href="<?= rota('admin_produto_novo') ?>">+ Adicionar disco</a>
        <?php endif; ?>
    </div>
</div>

<section class="resumo" aria-label="Resumo geral">
    <div><strong><?= (int)$totais['produtos'] ?></strong><span>Discos ativos na vitrine</span></div>
    <div><strong><?= (int)$totais['unidades'] ?></strong><span>Unidades em estoque</span></div>
    <div><strong><?= (int)$resumo['vendas'] ?></strong><span>Vendas confirmadas</span></div>
    <div><strong><?= money($resumo['receita']) ?></strong><span>Receita líquida paga</span></div>
</section>

<section class="painel" style="margin-bottom:20px">
    <div class="topo-pagina" style="margin-bottom:10px">
        <h2>Balanço Financeiro & Patrimônio</h2>
        <span style="font-size:.85rem;color:var(--texto-2)">Consolidado em tempo real</span>
    </div>
    <div class="balanco-grid">
        <div class="balanco-item">
            <small>Faturamento do mês atual</small>
            <strong><?= money($balanco['receita_mes_atual']) ?></strong>
        </div>
        <div class="balanco-item">
            <small>Ticket médio por pedido</small>
            <strong><?= money($balanco['ticket_medio']) ?></strong>
        </div>
        <div class="balanco-item">
            <small>Valor total imobilizado em estoque</small>
            <strong><?= money($balanco['valor_estoque']) ?></strong>
        </div>
        <div class="balanco-item">
            <small>Compras em fornecedores</small>
            <strong><?= money($balanco['custo_entradas']) ?></strong>
        </div>
        <div class="balanco-item">
            <small>Pagamentos pendentes</small>
            <strong style="color:var(--c3)"><?= money($balanco['receita_pendente']) ?></strong>
        </div>
    </div>
</section>

<section class="graficos" aria-label="Gráficos" data-graficos="<?= e(json_encode($graficos, JSON_UNESCAPED_UNICODE)) ?>">
    <div class="painel grafico grande">
        <h2>Receita dos últimos 6 meses</h2>
        <div class="grafico-caixa"><canvas id="g-receita" role="img" aria-label="Gráfico de receita mensal"></canvas></div>
    </div>
    <div class="painel grafico">
        <h2>Estoque por gênero</h2>
        <div class="grafico-caixa"><canvas id="g-estoque" role="img" aria-label="Gráfico de estoque por categoria"></canvas></div>
    </div>
    <div class="painel grafico">
        <h2>Vendas por pagamento</h2>
        <div class="grafico-caixa"><canvas id="g-tipos" role="img" aria-label="Gráfico de meios de pagamento"></canvas></div>
    </div>
    <div class="painel grafico grande">
        <h2>Mais vendidos (unidades)</h2>
        <?php if (!$top): ?><p class="sub">Sem dados de vendas ainda.</p><?php else: ?>
        <div class="grafico-caixa"><canvas id="g-top" role="img" aria-label="Gráfico dos discos mais vendidos"></canvas></div>
        <?php endif; ?>
    </div>
</section>

<section class="painel" style="margin-bottom:20px">
    <div class="topo-pagina" style="margin-bottom:10px">
        <h2>Últimas entradas de fornecedores</h2>
        <a class="btn claro pequeno" href="<?= rota('admin_entradas') ?>">Registrar nova entrada</a>
    </div>
    <?php if (empty($entradas)): ?><p class="sub">Nenhuma entrada de fornecedor registrada ainda.</p><?php else: ?>
    <div class="tabela-wrap"><table>
        <thead><tr><th>Entrada</th><th>Fornecedor</th><th>Disco / Variação</th><th>Nota / Obs.</th><th class="num">Qtd.</th><th class="num">Custo Total</th></tr></thead>
        <tbody>
        <?php foreach ($entradas as $ent): ?>
            <tr>
                <td>#<?= (int)$ent['id'] ?><br><small style="color:var(--texto-2)"><?= e(date('d/m/Y', strtotime($ent['data_entrada']))) ?></small></td>
                <td><strong><?= e($ent['fornecedor']) ?></strong></td>
                <td><?= e($ent['disco']) ?> <small>(<?= e($ent['variacao']) ?>)</small></td>
                <td><?= e($ent['numero_nota'] ?: ($ent['observacao'] ?: '—')) ?></td>
                <td class="num" style="color:var(--ok);font-weight:700">+<?= (int)$ent['quantidade'] ?></td>
                <td class="num"><?= money($ent['custo_total']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
</section>

<section class="painel" style="margin-bottom:20px">
    <h2>Pedidos recentes (Gestão de entrega)</h2>
    <?php if (!$vendas): ?><p class="sub">Nenhuma venda registrada ainda.</p><?php else: ?>
    <div class="tabela-wrap"><table>
        <thead><tr><th>Pedido</th><th>Cliente / Entrega</th><th>Data</th><th>Pagamento</th><th>Situação</th><th class="num">Total</th></tr></thead>
        <tbody>
        <?php foreach ($vendas as $v): ?>
            <tr>
                <td>#<?= (int)$v['id'] ?></td>
                <td>
                    <strong><?= e($v['cliente']) ?></strong>
                    <?php if (!empty($v['cpf_comprador'])): ?><small style="display:block;color:var(--texto-2)">CPF: <?= e($v['cpf_comprador']) ?></small><?php endif; ?>
                    <?php if (!empty($v['endereco_entrega'])): ?><small style="display:block;color:var(--texto-2)"><?= e($v['endereco_entrega']) ?> <?= !empty($v['cep_entrega']) ? '(' . e($v['cep_entrega']) . ')' : '' ?></small><?php endif; ?>
                </td>
                <td><?= e(date('d/m/Y', strtotime($v['data']))) ?></td>
                <td>
                    <?= e($forma[$v['forma_pagamento']] ?? '—') ?>
                    <?= $v['forma_pagamento'] === 'cartao' && $v['parcelas'] > 1 ? " ({$v['parcelas']}x)" : '' ?>
                </td>
                <td>
                    <form method="post" action="<?= rota('admin_pedido_status') ?>" style="display:flex;gap:6px;align-items:center;flex-wrap:wrap">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$v['id'] ?>">
                        <select name="status_pedido" style="min-height:34px;padding:4px 8px;width:auto">
                            <?php foreach (['novo'=>'Novo','separacao'=>'Separação','enviado'=>'Enviado','entregue'=>'Entregue','cancelado'=>'Cancelado'] as $k => $lbl): ?>
                                <option value="<?= $k ?>" <?= $v['status_pedido'] === $k ? 'selected' : '' ?>><?= $lbl ?></option>
                            <?php endforeach; ?>
                        </select>
                        <select name="status_pagamento" style="min-height:34px;padding:4px 8px;width:auto">
                            <?php foreach (['pago'=>'Pago','pendente'=>'Pendente','reembolsado'=>'Reembolsado'] as $k => $lbl): ?>
                                <option value="<?= $k ?>" <?= $v['status_pagamento'] === $k ? 'selected' : '' ?>><?= $lbl ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn claro pequeno" type="submit">Salvar</button>
                    </form>
                </td>
                <td class="num"><strong><?= money($v['valor_total']) ?></strong></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
</section>

<div class="duas-colunas">
    <section class="painel">
        <h2>Estoque baixo</h2>
        <?php if (!$baixo): ?><p class="sub">Todos os discos estão acima do estoque mínimo.</p><?php else: ?>
        <div class="tabela-wrap"><table>
            <thead><tr><th>Disco / Variação</th><th class="num">Em estoque</th><th class="num">Mínimo</th></tr></thead>
            <tbody>
            <?php foreach ($baixo as $b): ?>
                <tr>
                    <td><?= e($b['nome']) ?><?= $b['variacao'] !== 'Padrão' ? ' <small>(' . e($b['variacao']) . ')</small>' : '' ?></td>
                    <td class="num" style="color:var(--erro);font-weight:700"><?= (int)$b['quantidade'] ?></td>
                    <td class="num"><?= (int)$b['minimo'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?php endif; ?>
    </section>

    <section class="painel">
        <h2>Movimentações de estoque</h2>
        <?php if (!$movs): ?><p class="sub">Nenhuma movimentação ainda.</p><?php else: ?>
        <div class="tabela-wrap"><table>
            <thead><tr><th>Data</th><th>Disco / Variação</th><th>Fornecedor / Origem</th><th class="num">Qtd.</th></tr></thead>
            <tbody>
            <?php foreach ($movs as $m): ?>
                <tr>
                    <td><?= e(date('d/m H:i', strtotime($m['data']))) ?></td>
                    <td><?= e($m['nome']) ?> <small>(<?= e($m['variacao']) ?>)</small></td>
                    <td>
                        <?php if ($m['origem'] === 'entrada'): ?>
                            Entrada #<?= (int)$m['origem_id'] ?><?= !empty($m['fornecedor']) ? ' · ' . e($m['fornecedor']) : '' ?>
                        <?php else: ?>
                            Venda #<?= (int)$m['origem_id'] ?>
                        <?php endif; ?>
                    </td>
                    <td class="num"><?= $m['tipo'] === 'saida' ? '−' : '+' ?><?= (int)$m['quantidade'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?php endif; ?>
    </section>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<?php require __DIR__ . '/partials/footer.php'; ?>
