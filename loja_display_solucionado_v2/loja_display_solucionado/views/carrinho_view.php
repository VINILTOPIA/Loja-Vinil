<?php require __DIR__ . '/partials/header.php'; ?>
<div class="topo-pagina">
    <h1>Seu carrinho</h1>
    <a class="btn claro" href="<?= rota('home') ?>">Continuar comprando</a>
</div>

<?php if (!$itens): ?>
    <div class="painel" style="text-align:center;padding:44px 20px">
        <p class="sub" style="margin-bottom:18px">Seu carrinho está vazio no momento.</p>
        <a class="btn" href="<?= rota('home') ?>">Explorar discos de vinil</a>
    </div>
<?php else: ?>
    <div class="carrinho-layout">
        <div class="painel">
            <div class="tabela-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Disco</th>
                            <th>Preço</th>
                            <th>Qtd.</th>
                            <th class="num">Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($itens as $it): ?>
                        <tr>
                            <td>
                                <div class="linha-produto">
                                    <?php if ($it['foto']): ?>
                                        <img src="<?= e($it['foto']) ?>" alt="" referrerpolicy="no-referrer"
                                             onerror="this.onerror=null;this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 200 200%22><rect width=%22200%22 height=%22200%22 fill=%22%2317130f%22/><circle cx=%22100%22 cy=%22100%22 r=%2278%22 fill=%22%232a221b%22 stroke=%22%23f0b44c%22 stroke-width=%222%22/><circle cx=%22100%22 cy=%22100%22 r=%2224%22 fill=%22%23d9480f%22/><circle cx=%22100%22 cy=%22100%22 r=%226%22 fill=%22%2317130f%22/></svg>'">
                                    <?php endif; ?>
                                    <div>
                                        <strong><?= e($it['nome']) ?></strong>
                                        <small><?= e($it['descricao']) ?> · <?= e($it['variacao']) ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><?= money($it['preco']) ?></td>
                            <td>
                                <form method="post" action="<?= rota('carrinho_atualizar') ?>" class="qtd-form">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="variacao_id" value="<?= (int)$it['variacao_id'] ?>">
                                    <input type="number" name="quantidade" value="<?= (int)$it['quantidade'] ?>" min="1" max="<?= (int)$it['estoque'] ?>" aria-label="Quantidade">
                                    <button class="btn claro pequeno" type="submit">Atualizar</button>
                                </form>
                            </td>
                            <td class="num"><strong><?= money($it['subtotal']) ?></strong></td>
                            <td class="num">
                                <form method="post" action="<?= rota('carrinho_remover') ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="variacao_id" value="<?= (int)$it['variacao_id'] ?>">
                                    <button class="btn perigo pequeno" type="submit">Remover</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <aside class="painel resumo-pedido">
            <h2>Resumo do pedido</h2>
            <div class="linha-resumo">
                <span>Subtotal (<?= array_sum(array_column($itens, 'quantidade')) ?> itens)</span>
                <strong><?= money($total) ?></strong>
            </div>
            <div class="linha-resumo">
                <span>Frete</span>
                <strong style="color:var(--ok)">Grátis</strong>
            </div>
            <hr class="divisoria">
            <div class="linha-resumo total">
                <span>Total</span>
                <strong><?= money($total) ?></strong>
            </div>
            <p class="sub" style="font-size:.86rem;margin:10px 0 18px">Pague via Pix com aprovação imediata ou Cartão de Crédito em até 12x.</p>
            <a class="btn bloco" href="<?= rota('checkout') ?>">Finalizar compra</a>
        </aside>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
