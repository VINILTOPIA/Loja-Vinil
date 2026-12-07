<?php
require __DIR__ . '/partials/header.php';
$edit = $produto !== null;
$val = fn(string $k, $padrao = '') => $old[$k] ?? ($edit ? ($produto[$k] ?? $padrao) : $padrao);
$opcoesCondicao = [
    'novo'     => 'Novo',
    'especial' => 'Especial',
    'seminovo' => 'Seminovo',
    'usado'    => 'Usado',
];
?>
<div class="topo-pagina">
    <h1><?= $edit ? 'Editar disco' : 'Novo disco' ?></h1>
    <div class="acoes">
        <a class="btn claro" href="<?= rota('admin_categorias') ?>">+ Nova categoria</a>
        <a class="btn claro" href="<?= rota('admin_fornecedores') ?>">Fornecedores & Entradas</a>
        <a class="btn claro" href="<?= rota('admin_gestao_produtos') ?>">Voltar à lista</a>
    </div>
</div>
<?php if ($erro): ?><div class="alerta erro" role="alert"><?= e($erro) ?></div><?php endif; ?>

<form class="painel" method="post" style="max-width:920px"
      action="<?= $edit ? rota('admin_produto_editar', ['id' => $produto['id']]) : rota('admin_produto_salvar') ?>">
    <?= csrf_field() ?>
    <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$produto['id'] ?>"><?php endif; ?>

    <div class="grade-2">
        <div class="campo">
            <label for="nome">Título do álbum</label>
            <input type="text" id="nome" name="nome" maxlength="100" required placeholder="Ex.: The Dark Side of the Moon" value="<?= e($val('nome')) ?>">
        </div>
        <div class="campo">
            <label for="descricao">Artista / Banda</label>
            <input type="text" id="descricao" name="descricao" required placeholder="Ex.: Pink Floyd" value="<?= e($val('descricao')) ?>">
        </div>
        <div class="campo">
            <label for="categoria_id">Gênero musical</label>
            <select id="categoria_id" name="categoria_id" required>
                <option value="">Selecione…</option>
                <?php foreach ($categorias as $c): ?>
                    <option value="<?= (int)$c['id'] ?>" <?= (int)$val('categoria_id') === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="campo">
            <label for="fornecedor_id">Fornecedor / Distribuidora <small>(opcional)</small></label>
            <select id="fornecedor_id" name="fornecedor_id">
                <option value="">Nenhum / Acervo próprio</option>
                <?php foreach ($fornecedores as $f): ?>
                    <option value="<?= (int)$f['id'] ?>" <?= (int)$val('fornecedor_id') === (int)$f['id'] ? 'selected' : '' ?>>
                        <?= e($f['nome']) ?><?= !empty($f['uf']) ? ' (' . e($f['uf']) . ')' : '' ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="campo">
            <label for="ano_lancamento">Ano / Data de lançamento <small>(opcional)</small></label>
            <input type="number" id="ano_lancamento" name="ano_lancamento" min="1900" max="<?= (int)date('Y') + 1 ?>" placeholder="Ex.: 1973" value="<?= e($val('ano_lancamento')) ?>">
        </div>
        <div class="campo">
            <label for="marca">Gravadora / Selo <small>(opcional)</small></label>
            <input type="text" id="marca" name="marca" maxlength="100" placeholder="Ex.: Harvest" value="<?= e($val('marca')) ?>">
        </div>
        <div class="campo" style="grid-column:1 / -1">
            <label for="foto">URL da capa do disco <small>(opcional)</small></label>
            <input type="url" id="foto" name="foto" maxlength="255" placeholder="https://…" value="<?= e($val('foto')) ?>">
        </div>
    </div>

    <?php if (!$edit): ?>
        <h2 class="subtitulo-form">Condição, edição, preço e estoque inicial</h2>
        <div class="grade-2">
            <div class="campo">
                <label for="condicao_disco">Condição do disco</label>
                <select id="condicao_disco" name="condicao_disco" required>
                    <?php foreach ($opcoesCondicao as $k => $lbl): ?>
                        <option value="<?= $k ?>" <?= ($old['condicao_disco'] ?? 'novo') === $k ? 'selected' : '' ?>><?= e($lbl) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="campo"><label for="variacao">Edição / Detalhe</label>
                <input type="text" id="variacao" name="variacao" placeholder="Ex.: LP 180g" value="<?= e($old['variacao'] ?? 'LP 180g') ?>"></div>
            <div class="campo"><label for="preco">Preço de venda (R$)</label>
                <input type="text" id="preco" name="preco" inputmode="decimal" required placeholder="149,90" value="<?= e($old['preco'] ?? '') ?>"></div>
            <div class="campo"><label for="quantidade">Quantidade inicial em estoque</label>
                <input type="number" id="quantidade" name="quantidade" min="0" required value="<?= e($old['quantidade'] ?? '5') ?>"></div>
            <div class="campo"><label for="minimo">Estoque mínimo <small>(alerta no painel)</small></label>
                <input type="number" id="minimo" name="minimo" min="0" value="<?= e($old['minimo'] ?? '2') ?>"></div>
        </div>
    <?php else: ?>
        <h2 class="subtitulo-form">Variações (Novo, Especial, Seminovo, Usado), preço e estoque</h2>
        <?php foreach ($produto['variacoes'] as $v):
            $in = $old['variacoes'][$v['id']] ?? $v;
            $idv = (int)$v['id'];
            $condAtual = $in['condicao_disco'] ?? ($v['condicao_disco'] ?? 'novo');
        ?>
            <div class="grade-4" style="grid-template-columns:repeat(auto-fit,minmax(130px,1fr))">
                <div class="campo">
                    <label for="vc<?= $idv ?>">Condição</label>
                    <select id="vc<?= $idv ?>" name="variacoes[<?= $idv ?>][condicao_disco]">
                        <?php foreach ($opcoesCondicao as $k => $lbl): ?>
                            <option value="<?= $k ?>" <?= $condAtual === $k ? 'selected' : '' ?>><?= e($lbl) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="campo"><label for="vd<?= $idv ?>">Edição</label>
                    <input type="text" id="vd<?= $idv ?>" name="variacoes[<?= $idv ?>][descricao]" value="<?= e($in['descricao']) ?>"></div>
                <div class="campo"><label for="vp<?= $idv ?>">Preço (R$)</label>
                    <input type="text" id="vp<?= $idv ?>" name="variacoes[<?= $idv ?>][preco]" inputmode="decimal" value="<?= e(isset($old['variacoes']) ? $in['preco'] : number_format($v['preco'], 2, ',', '')) ?>"></div>
                <div class="campo"><label for="vq<?= $idv ?>">Estoque</label>
                    <input type="number" id="vq<?= $idv ?>" name="variacoes[<?= $idv ?>][quantidade]" min="0" value="<?= e($in['quantidade'] ?? $v['estoque']) ?>"></div>
                <div class="campo"><label for="vm<?= $idv ?>">Mínimo</label>
                    <input type="number" id="vm<?= $idv ?>" name="variacoes[<?= $idv ?>][minimo]" min="0" value="<?= e($in['minimo'] ?? 0) ?>"></div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <button class="btn" type="submit"><?= $edit ? 'Salvar alterações' : 'Cadastrar disco' ?></button>
</form>
<?php require __DIR__ . '/partials/footer.php'; ?>
