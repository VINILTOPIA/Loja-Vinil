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
    <h1>Meus pedidos</h1>
    <a class="btn claro" href="<?= rota('home') ?>">← Continuar comprando</a>
</div>

<?php if (!$pedidos): ?>
    <div class="vazio">
        <h3>Você ainda não fez nenhum pedido</h3>
        <p>Quando concluir uma compra, o histórico e o status aparecerão aqui.</p>
        <a class="btn" href="<?= rota('home') ?>">Explorar discos</a>
    </div>
<?php else: ?>
    <div class="pedidos-lista">
    <?php foreach ($pedidos as $ped):
        $fp = $ped['forma_pagamento'] ?? 'pix';
        $parc = (int)($ped['parcelas'] ?? 1);
        $fpTexto = $fp === 'cartao' ? "Cartão de crédito em {$parc}x" : ($fp === 'boleto' ? 'Boleto' : 'Pix');
        $stPed = $ped['status_pedido'] ?? 'novo';
        $stPag = $ped['status_pagamento'] ?? 'pago';
    ?>
        <article class="painel pedido-card">
            <div class="pedido-topo">
                <div>
                    <strong>Pedido #<?= (int)$ped['id'] ?></strong>
                    <span>· Data: <?= e($ped['data']) ?></span>
                    <span>· Pagamento: <?= e($fpTexto) ?></span>
                </div>
                <div class="pedido-status-grupo">
                    <span class="badge-status ped-<?= e($stPed) ?>"><?= e($rotulosPedido[$stPed] ?? $stPed) ?></span>
                    <span class="badge-status pag-<?= e($stPag) ?>"><?= e($rotulosPag[$stPag] ?? $stPag) ?></span>
                    <strong class="pedido-total"><?= money($ped['valor_total']) ?></strong>
                </div>
            </div>
            <?php if (!empty($ped['endereco_entrega'])): ?>
                <p class="pedido-endereco"><strong>Entrega:</strong> <?= e($ped['endereco_entrega']) ?><?= !empty($ped['cep_entrega']) ? ' (CEP ' . e($ped['cep_entrega']) . ')' : '' ?></p>
            <?php endif; ?>
            <ul class="pedido-itens">
                <?php foreach ($ped['itens'] as $it): ?>
                    <li>
                        <span><?= (int)$it['quantidade'] ?>x <strong><?= e($it['nome']) ?></strong> — [<?= e(condicao_label($it['condicao_disco'] ?? 'novo')) ?>] <?= e($it['variacao']) ?></span>
                        <span><?= money((float)$it['preco_unitario'] * (int)$it['quantidade']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </article>
    <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
