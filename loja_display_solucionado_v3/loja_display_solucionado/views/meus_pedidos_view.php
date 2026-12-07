<?php
require __DIR__ . '/partials/header.php';
$formas = ['pix' => 'Pix', 'cartao' => 'Cartão de Crédito', 'boleto' => 'Boleto'];
$statusLabels = [
    'novo' => 'Pedido recebido',
    'separacao' => 'Em separação',
    'enviado' => 'Enviado',
    'entregue' => 'Entregue',
    'cancelado' => 'Cancelado',
];
?>
<div class="topo-pagina">
    <h1>Meus pedidos</h1>
    <a class="btn claro" href="<?= rota('home') ?>">Explorar catálogo</a>
</div>

<?php if (!$pedidos): ?>
    <div class="vazio">
        <h3>Você ainda não fez nenhum pedido</h3>
        <p style="margin:8px 0 18px">Escolha um disco de vinil na vitrine para fazer sua primeira compra.</p>
        <a class="btn" href="<?= rota('home') ?>">Ver discos</a>
    </div>
<?php else: ?>
    <div style="display:grid;gap:16px">
    <?php foreach ($pedidos as $p): ?>
        <section class="painel">
            <div class="topo-pagina" style="margin-bottom:12px">
                <div>
                    <strong>Pedido #<?= (int)$p['id'] ?></strong> · <?= e(date('d/m/Y', strtotime($p['data']))) ?>
                    <div style="font-size:.85rem;color:var(--texto-2)">
                        Pagamento: <?= e($formas[$p['forma_pagamento']] ?? '—') ?>
                        <?= $p['forma_pagamento'] === 'cartao' && $p['parcelas'] > 1 ? " ({$p['parcelas']}x)" : '' ?>
                        <?= !empty($p['endereco_entrega']) ? ' · Entrega: ' . e($p['endereco_entrega']) : '' ?>
                    </div>
                </div>
                <div style="text-align:right">
                    <span class="status <?= $p['status_pedido'] === 'cancelado' ? 'off' : 'on' ?>">
                        <?= e($statusLabels[$p['status_pedido']] ?? $p['status_pedido']) ?>
                    </span>
                    <div style="font-family:var(--f-titulo);font-weight:700;font-size:1.15rem;margin-top:4px">
                        <?= money($p['valor_total']) ?>
                    </div>
                </div>
            </div>
            <div class="tabela-wrap">
                <table>
                    <tbody>
                    <?php foreach ($p['itens'] as $it): ?>
                        <tr>
                            <td>
                                <div class="produto-linha">
                                    <?php if ($it['foto']): ?><img class="miniatura" src="<?= e($it['foto']) ?>" alt="" referrerpolicy="no-referrer"><?php endif; ?>
                                    <div>
                                        <strong><?= e($it['nome']) ?></strong>
                                        <small><?= e($it['variacao']) ?><?= !empty($it['ano_lancamento']) ? ' · ' . (int)$it['ano_lancamento'] : '' ?></small>
                                    </div>
                                </div>
                            </td>
                            <td class="num"><?= (int)$it['quantidade'] ?> un.</td>
                            <td class="num"><?= money($it['preco_unitario'] * $it['quantidade']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
