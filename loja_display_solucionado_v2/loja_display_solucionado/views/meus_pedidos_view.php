<?php
require __DIR__ . '/partials/header.php';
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
    <div class="painel" style="text-align:center;padding:44px 20px">
        <p class="sub" style="margin-bottom:18px">Você ainda não realizou nenhuma compra na Loja Display.</p>
        <a class="btn" href="<?= rota('home') ?>">Ver discos disponíveis</a>
    </div>
<?php else: ?>
    <div class="lista-pedidos">
        <?php foreach ($pedidos as $ped): ?>
            <article class="painel pedido-card">
                <div class="pedido-topo">
                    <div>
                        <strong>Pedido #<?= (int)$ped['id'] ?></strong> · <?= e(date('d/m/Y', strtotime($ped['data']))) ?>
                        <div style="font-size:.85rem;color:var(--texto-2);margin-top:2px">
                            Pagamento: <?= $ped['forma_pagamento'] === 'pix' ? 'Pix' : 'Cartão (' . (int)$ped['parcelas'] . 'x)' ?>
                            <?= !empty($ped['cpf_comprador']) ? ' · CPF: ' . e($ped['cpf_comprador']) : '' ?>
                        </div>
                    </div>
                    <div style="text-align:right">
                        <span class="badge ok"><?= e($statusLabels[$ped['status_pedido']] ?? 'Confirmado') ?></span>
                        <div style="font-family:var(--fonte-titulo);font-size:1.15rem;font-weight:700;margin-top:4px"><?= money($ped['valor_total']) ?></div>
                    </div>
                </div>
                <hr class="divisoria">
                <?php foreach ($ped['itens'] as $it): ?>
                    <div class="linha-produto" style="padding:6px 0">
                        <?php if ($it['foto']): ?>
                            <img src="<?= e($it['foto']) ?>" alt="" referrerpolicy="no-referrer"
                                 onerror="this.onerror=null;this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 200 200%22><rect width=%22200%22 height=%22200%22 fill=%22%2317130f%22/><circle cx=%22100%22 cy=%22100%22 r=%2278%22 fill=%22%232a221b%22 stroke=%22%23f0b44c%22 stroke-width=%222%22/><circle cx=%22100%22 cy=%22100%22 r=%2224%22 fill=%22%23d9480f%22/><circle cx=%22100%22 cy=%22100%22 r=%226%22 fill=%22%2317130f%22/></svg>'">
                        <?php endif; ?>
                        <div style="flex:1">
                            <strong><?= e($it['nome']) ?></strong>
                            <small><?= e($it['variacao']) ?></small>
                        </div>
                        <span><?= (int)$it['quantidade'] ?> un.</span>
                        <strong><?= money($it['preco_unitario'] * $it['quantidade']) ?></strong>
                    </div>
                <?php endforeach; ?>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
