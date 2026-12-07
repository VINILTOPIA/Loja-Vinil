<?php
$condicoes = [
    ''         => 'Todas condições',
    'novo'     => 'Novo',
    'especial' => 'Especial',
    'seminovo' => 'Seminovo',
    'usado'    => 'Usado',
];
?>
<div class="filtros">
    <form method="get" action="<?= BASE_URL ?>index.php" role="search">
        <input type="hidden" name="action" value="<?= e($pagina) ?>">
        <?php if ($catAtual): ?><input type="hidden" name="categoria" value="<?= (int)$catAtual ?>"><?php endif; ?>
        <?php if (!empty($condicaoAtual)): ?><input type="hidden" name="condicao" value="<?= e($condicaoAtual) ?>"><?php endif; ?>
        <input type="search" name="q" value="<?= e($busca) ?>" placeholder="Buscar por título, artista ou ano" aria-label="Buscar">
        <button class="btn" type="submit">Buscar</button>
    </form>
    <nav class="chips" aria-label="Categorias">
        <a class="chip<?= !$catAtual ? ' ativo' : '' ?>" href="<?= rota($pagina, array_filter(['q' => $busca, 'condicao' => $condicaoAtual ?? ''])) ?>">Todos</a>
        <?php foreach ($categorias as $c): ?>
            <a class="chip<?= $catAtual == $c['id'] ? ' ativo' : '' ?>"
               href="<?= rota($pagina, array_filter(['categoria' => $c['id'], 'q' => $busca, 'condicao' => $condicaoAtual ?? ''])) ?>"><?= e($c['nome']) ?></a>
        <?php endforeach; ?>
    </nav>
</div>

<div class="chips" aria-label="Condição do disco" style="justify-content:flex-start;flex-wrap:wrap;margin-bottom:20px">
    <?php foreach ($condicoes as $chave => $rotulo):
        $ativa = (($condicaoAtual ?? '') === $chave);
        $params = array_filter([
            'categoria' => $catAtual,
            'q'         => $busca,
            'condicao'  => $chave !== '' ? $chave : null,
        ]);
    ?>
        <a class="chip<?= $ativa ? ' ativo' : '' ?>" href="<?= rota($pagina, $params) ?>"><?= e($rotulo) ?></a>
    <?php endforeach; ?>
</div>

<?php if (!$produtos): ?>
    <div class="vazio"><h3>Nada por aqui ainda</h3><p>Nenhum disco encontrado com esses filtros.</p></div>
<?php else: ?>
<section class="grade" aria-label="Discos">
    <?php foreach ($produtos as $p):
        if (!$p['variacoes']) continue;
        $v0 = $p['variacoes'][0];
        $estoqueTotal = array_sum(array_column($p['variacoes'], 'estoque'));
        $ano = !empty($p['ano_lancamento']) ? ' (' . (int)$p['ano_lancamento'] . ')' : '';
        $subtitulo = trim(($p['marca'] ? $p['marca'] . ' — ' : '') . $p['descricao'] . $ano);
        $urlDetalhe = rota('produto', ['id' => $p['id']]);
    ?>
    <article class="card">
        <a class="capa" href="<?= $urlDetalhe ?>" aria-label="Ver detalhes de <?= e($p['nome']) ?>">
            <?php if ($p['foto']): ?>
                <img src="<?= e($p['foto']) ?>" alt="Capa de <?= e($p['nome']) ?>" loading="lazy" referrerpolicy="no-referrer"
                     onerror="this.onerror=null;this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 200 200%22><rect width=%22200%22 height=%22200%22 fill=%22%2317130f%22/><circle cx=%22100%22 cy=%22100%22 r=%2278%22 fill=%22%232a221b%22 stroke=%22%23f0b44c%22 stroke-width=%222%22/><circle cx=%22100%22 cy=%22100%22 r=%2224%22 fill=%22%23d9480f%22/><circle cx=%22100%22 cy=%22100%22 r=%226%22 fill=%22%2317130f%22/></svg>'">
            <?php else: ?>
                <img src="data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 200 200%22><rect width=%22200%22 height=%22200%22 fill=%22%2317130f%22/><circle cx=%22100%22 cy=%22100%22 r=%2278%22 fill=%22%232a221b%22 stroke=%22%23f0b44c%22 stroke-width=%222%22/><circle cx=%22100%22 cy=%22100%22 r=%2224%22 fill=%22%23d9480f%22/><circle cx=%22100%22 cy=%22100%22 r=%226%22 fill=%22%2317130f%22/></svg>" alt="Disco de vinil">
            <?php endif; ?>
            <?php if ($estoqueTotal <= 0): ?><span class="selo esgotado">Esgotado</span>
            <?php elseif ($estoqueTotal <= 2): ?><span class="selo ultimas">Últimas unidades</span><?php endif; ?>
        </a>
        <div class="info">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:6px;flex-wrap:wrap">
                <span class="cat"><?= e($p['categoria']) ?></span>
                <span class="badge-ano"><?= e(condicao_label($v0['condicao_disco'] ?? 'novo')) ?></span>
            </div>
            <h3><a href="<?= $urlDetalhe ?>" style="text-decoration:none"><?= e($p['nome']) ?></a></h3>
            <p class="sub"><?= e(mb_strimwidth($subtitulo, 0, 90, '…')) ?></p>
            <div class="preco"><?= money($v0['preco']) ?></div>
            <div class="card-acoes">
                <a class="btn claro pequeno bloco" href="<?= $urlDetalhe ?>">
                    <?= $estoqueTotal > 0 ? 'Ver e Comprar' : 'Ver detalhes' ?>
                </a>
            </div>
        </div>
    </article>
    <?php endforeach; ?>
</section>
<?php endif; ?>
