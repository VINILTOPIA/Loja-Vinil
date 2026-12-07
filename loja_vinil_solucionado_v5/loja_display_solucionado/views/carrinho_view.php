<?php require __DIR__ . '/partials/header.php'; ?>
<div class="topo-pagina">
    <h1>Seu carrinho</h1>
    <a class="btn claro" href="<?= rota('home') ?>">← Continuar comprando</a>
</div>

<?php if (!$itens): ?>
    <div class="vazio">
        <h3>Seu carrinho está vazio</h3>
        <p>Explore os discos de vinil disponíveis e adicione seus favoritos.</p>
        <a class="btn" href="<?= rota('home') ?>">Ver discos</a>
    </div>
<?php else: ?>
<div class="carrinho-layout">
    <div class="painel tabela-wrap">
        <table>
            <thead>
                <tr>
                    <th>Disco</th>
                    <th>Preço</th>
                    <th>Quantidade</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($itens as $it): ?>
                <tr>
                    <td>
                        <div class="item-carrinho">
                            <?php if ($it['foto']): ?>
                                <img class="mini" src="<?= e($it['foto']) ?>" alt="Capa de <?= e($it['nome']) ?>" referrerpolicy="no-referrer"
                                     onerror="this.onerror=null;this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 60 60%22><rect width=%2260%22 height=%2260%22 fill=%22%2317130f%22/><circle cx=%2230%22 cy=%2230%22 r=%2222%22 fill=%22%232a221b%22 stroke=%22%23f0b44c%22 stroke-width=%221.5%22/><circle cx=%2230%22 cy=%2230%22 r=%227%22 fill=%22%23d9480f%22/></svg>'">
                            <?php endif; ?>
                            <div>
                                <strong><?= e($it['nome']) ?></strong><br>
                                <small>[<?= e(condicao_label($it['condicao_disco'] ?? 'novo')) ?>] <?= e($it['descricao']) ?> · <?= e($it['variacao']) ?></small>
                            </div>
                        </div>
                    </td>
                    <td><?= money($it['preco']) ?></td>
                    <td>
                        <form method="post" action="<?= rota('carrinho_atualizar') ?>" class="form-qtd">
                            <?= csrf_field() ?>
                            <input type="hidden" name="variacao_id" value="<?= (int)$it['variacao_id'] ?>">
                            <input type="number" name="quantidade" value="<?= (int)$it['quantidade'] ?>" min="1" max="<?= (int)$it['estoque'] ?>" aria-label="Quantidade">
                            <button class="btn claro pequeno" type="submit">Atualizar</button>
                        </form>
                    </td>
                    <td><strong><?= money($it['subtotal']) ?></strong></td>
                    <td>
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

    <aside class="painel resumo-pedido">
        <h2>Resumo do pedido</h2>
        <div class="resumo-linha">
            <span>Itens</span>
            <strong><?= array_sum(array_column($itens, 'quantidade')) ?></strong>
        </div>
        <div class="resumo-linha">
            <span>Frete</span>
            <span>Calculado no checkout</span>
        </div>
        <div class="resumo-linha total">
            <span>Total</span>
            <strong><?= money($total) ?></strong>
        </div>
        <a class="btn bloco" href="<?= rota('checkout') ?>">Finalizar compra (Pix / Cartão)</a>
    </aside>
</div>
<?php endif; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
