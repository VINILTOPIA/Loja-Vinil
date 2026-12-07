<?php require __DIR__ . '/partials/header.php'; ?>
<div class="topo-pagina">
    <h1>Seu carrinho</h1>
    <a class="btn claro" href="<?= rota('home') ?>">Continuar comprando</a>
</div>

<?php if (!$itens): ?>
    <div class="vazio">
        <h3>Seu carrinho está vazio</h3>
        <p style="margin:8px 0 18px">Explore nosso catálogo de discos de vinil e adicione seus favoritos.</p>
        <a class="btn" href="<?= rota('home') ?>">Ver catálogo de discos</a>
    </div>
<?php else: ?>
    <div class="carrinho-layout">
        <section class="painel">
            <div class="tabela-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Disco</th>
                            <th class="num">Preço</th>
                            <th>Quantidade</th>
                            <th class="num">Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($itens as $it): ?>
                        <tr>
                            <td>
                                <div class="produto-linha">
                                    <?php if ($it['foto']): ?>
                                        <img class="miniatura" src="<?= e($it['foto']) ?>" alt="" referrerpolicy="no-referrer">
                                    <?php endif; ?>
                                    <div>
                                        <strong><a href="<?= rota('produto', ['id' => $it['produto_id']]) ?>" style="text-decoration:none"><?= e($it['nome']) ?></a></strong>
                                        <small><?= e($it['descricao']) ?><?= !empty($it['ano_lancamento']) ? ' (' . (int)$it['ano_lancamento'] . ')' : '' ?> · <?= e($it['variacao']) ?></small>
                                    </div>
                                </div>
                            </td>
                            <td class="num"><?= money($it['preco']) ?></td>
                            <td>
                                <form method="post" action="<?= rota('carrinho_atualizar') ?>" style="display:flex;gap:6px;align-items:center">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="variacao_id" value="<?= (int)$it['variacao_id'] ?>">
                                    <input type="number" name="quantidade" value="<?= (int)$it['quantidade'] ?>" min="1" max="<?= (int)$it['estoque'] ?>" style="width:74px;min-height:36px;padding:4px 8px">
                                    <button class="btn claro pequeno" type="submit">OK</button>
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
        </section>

        <aside class="painel resumo-carrinho">
            <h2>Resumo do pedido</h2>
            <div class="linha-resumo"><span>Subtotal</span><span><?= money($total) ?></span></div>
            <div class="linha-resumo"><span>Frete</span><span style="color:var(--ok);font-weight:600">Grátis</span></div>
            <div class="linha-resumo total"><span>Total</span><strong><?= money($total) ?></strong></div>
            <a class="btn bloco" href="<?= rota('checkout') ?>" style="margin-top:16px">Ir para o pagamento</a>
        </aside>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
