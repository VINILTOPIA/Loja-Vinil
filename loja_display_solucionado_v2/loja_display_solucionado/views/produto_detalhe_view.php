<?php
require __DIR__ . '/partials/header.php';
$estoqueTotal = array_sum(array_column($produto['variacoes'], 'estoque'));
$v0 = $produto['variacoes'][0] ?? null;
?>
<div class="topo-pagina">
    <a class="btn claro" href="<?= rota('home') ?>">← Voltar aos discos</a>
</div>

<div class="produto-detalhe painel">
    <div class="detalhe-capa">
        <?php if ($produto['foto']): ?>
            <img src="<?= e($produto['foto']) ?>" alt="Capa de <?= e($produto['nome']) ?>" referrerpolicy="no-referrer"
                 onerror="this.onerror=null;this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 200 200%22><rect width=%22200%22 height=%22200%22 fill=%22%2317130f%22/><circle cx=%22100%22 cy=%22100%22 r=%2278%22 fill=%22%232a221b%22 stroke=%22%23f0b44c%22 stroke-width=%222%22/><circle cx=%22100%22 cy=%22100%22 r=%2224%22 fill=%22%23d9480f%22/><circle cx=%22100%22 cy=%22100%22 r=%226%22 fill=%22%2317130f%22/></svg>'">
        <?php else: ?>
            <div class="capa-vazia">Sem imagem</div>
        <?php endif; ?>
    </div>

    <div class="detalhe-info">
        <span class="cat"><?= e($produto['categoria']) ?><?= !empty($produto['ano_lancamento']) ? ' · Lançado em ' . (int)$produto['ano_lancamento'] : '' ?></span>
        <h1><?= e($produto['nome']) ?></h1>
        <p class="artista">
            <?= e($produto['descricao']) ?>
            <?= !empty($produto['marca']) ? ' · Selo ' . e($produto['marca']) : '' ?>
        </p>

        <?php if ($v0): ?>
            <div class="detalhe-preco" id="preco-exibido"><?= money($v0['preco']) ?></div>
            <p class="detalhe-parcelas">Em até 12x de <?= money($v0['preco'] / 12) ?> sem juros ou à vista no Pix</p>
        <?php endif; ?>

        <?php if (is_staff()): ?>
            <div class="alerta" style="border-color:var(--linha);color:var(--texto-2)">
                Visualização como <?= is_admin() ? 'Administrador' : 'Vendedor' ?> · Estoque atual: <strong><?= (int)$estoqueTotal ?> un.</strong>
                <?php if (is_admin()): ?>
                    <div style="margin-top:10px">
                        <a class="btn claro pequeno" href="<?= rota('admin_produto_editar', ['id' => $produto['id']]) ?>">Editar este disco</a>
                    </div>
                <?php endif; ?>
            </div>
        <?php elseif ($estoqueTotal <= 0): ?>
            <div class="alerta erro">Este disco está temporariamente esgotado.</div>
        <?php else: ?>
            <form method="post" action="<?= rota('carrinho_adicionar') ?>" class="form-compra">
                <?= csrf_field() ?>

                <?php if (count($produto['variacoes']) > 1): ?>
                    <div class="campo">
                        <label for="variacao_id">Edição / Versão</label>
                        <select id="variacao_id" name="variacao_id" required>
                            <?php foreach ($produto['variacoes'] as $v): ?>
                                <option value="<?= (int)$v['id'] ?>"
                                        data-preco="<?= e(money($v['preco'])) ?>"
                                        data-estoque="<?= (int)$v['estoque'] ?>"
                                        <?= (int)$v['estoque'] <= 0 ? 'disabled' : '' ?>>
                                    <?= e($v['descricao']) ?> — <?= money($v['preco']) ?> (<?= (int)$v['estoque'] ?> disp.)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php else: ?>
                    <input type="hidden" name="variacao_id" value="<?= (int)$v0['id'] ?>">
                    <p class="edicao-unica"><strong>Edição:</strong> <?= e($v0['descricao']) ?> · <span class="estoque-ok"><?= (int)$v0['estoque'] ?> unidades em estoque</span></p>
                <?php endif; ?>

                <div class="campo" style="max-width:140px">
                    <label for="quantidade">Quantidade</label>
                    <input type="number" id="quantidade" name="quantidade" value="1" min="1" max="<?= (int)$v0['estoque'] ?>" required>
                </div>

                <div class="botoes-compra">
                    <button class="btn" type="submit" name="comprar_agora" value="1">Comprar agora</button>
                    <button class="btn claro" type="submit" name="comprar_agora" value="0">Adicionar ao carrinho</button>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
