<?php if (!$produtos): ?>
    <p class="vazio">Nenhum disco encontrado<?= $busca !== '' ? ' para "' . e($busca) . '"' : '' ?>.</p>
<?php else: ?>
<section class="vitrine" aria-label="Discos disponíveis">
    <?php foreach ($produtos as $p):
        $precos  = array_column($p['variacoes'], 'preco');
        $estoque = array_sum(array_column($p['variacoes'], 'estoque'));
        $v0      = $p['variacoes'][0] ?? null;
    ?>
    <article class="card">
        <a class="capa-link" href="<?= rota('produto', ['id' => $p['id']]) ?>">
            <div class="capa">
                <?php if ($p['foto']): ?>
                    <img src="<?= e($p['foto']) ?>" alt="Capa de <?= e($p['nome']) ?>" loading="lazy" referrerpolicy="no-referrer"
                         onerror="this.onerror=null;this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 200 200%22><rect width=%22200%22 height=%22200%22 fill=%22%2317130f%22/><circle cx=%22100%22 cy=%22100%22 r=%2278%22 fill=%22%232a221b%22 stroke=%22%23f0b44c%22 stroke-width=%222%22/><circle cx=%22100%22 cy=%22100%22 r=%2224%22 fill=%22%23d9480f%22/><circle cx=%22100%22 cy=%22100%22 r=%226%22 fill=%22%2317130f%22/></svg>'">
                <?php else: ?>
                    <div class="capa-vazia">Sem imagem</div>
                <?php endif; ?>
                <?php if ($estoque <= 0): ?><span class="selo esgotado">Esgotado</span>
                <?php elseif ($estoque <= 3): ?><span class="selo baixo">Últimas <?= (int)$estoque ?> un.</span>
                <?php endif; ?>
            </div>
        </a>
        <div class="corpo">
            <span class="cat">
                <?= e($p['categoria']) ?><?= !empty($p['ano_lancamento']) ? ' · ' . (int)$p['ano_lancamento'] : '' ?>
            </span>
            <h2><a href="<?= rota('produto', ['id' => $p['id']]) ?>"><?= e($p['nome']) ?></a></h2>
            <p class="artista"><?= e($p['descricao']) ?></p>

            <?php if ($precos): ?>
                <p class="preco"><?= count($precos) > 1 ? 'a partir de ' : '' ?><?= money(min($precos)) ?></p>
            <?php endif; ?>

            <div class="card-acoes">
                <a class="btn claro pequeno" href="<?= rota('produto', ['id' => $p['id']]) ?>">Ver disco</a>
                <?php if ($v0 && $estoque > 0 && !is_staff()): ?>
                    <form method="post" action="<?= rota('carrinho_adicionar') ?>" class="form-inline-card">
                        <?= csrf_field() ?>
                        <input type="hidden" name="variacao_id" value="<?= (int)$v0['id'] ?>">
                        <input type="hidden" name="quantidade" value="1">
                        <button class="btn pequeno" type="submit" name="comprar_agora" value="1">Comprar</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </article>
    <?php endforeach; ?>
</section>
<?php endif; ?>
