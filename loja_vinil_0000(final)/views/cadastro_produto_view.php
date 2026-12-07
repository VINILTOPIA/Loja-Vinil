<?php
require __DIR__ . '/partials/header.php';
$edit = $produto !== null;
$val = fn(string $k, $padrao = '') => $old[$k] ?? ($edit ? ($produto[$k] ?? $padrao) : $padrao);
$condicoesInfo = [
    'novo'     => ['label' => 'Novo',     'fator' => 1.00, 'qtd' => 5],
    'especial' => ['label' => 'Especial', 'fator' => 1.25, 'qtd' => 2],
    'seminovo' => ['label' => 'Seminovo', 'fator' => 0.80, 'qtd' => 4],
    'usado'    => ['label' => 'Usado',    'fator' => 0.60, 'qtd' => 3],
];
?>
<div class="topo-pagina">
    <h1><?= $edit ? 'Editar disco' : 'Novo disco' ?></h1>
    <div class="acoes">
        <a class="btn claro" href="<?= rota('admin_entradas') ?>">+ Entrada Fornecedor</a>
        <a class="btn claro" href="<?= rota('admin_categorias') ?>">+ Nova categoria</a>
        <a class="btn claro" href="<?= rota('admin_gestao_produtos') ?>">Voltar à lista</a>
    </div>
</div>
<?php if ($erro): ?><div class="alerta erro" role="alert"><?= e($erro) ?></div><?php endif; ?>

<form class="painel" method="post" style="max-width:900px"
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
        <h2 class="subtitulo-form">Preço base e variações (Novo, Especial, Seminovo e Usado)</h2>
        <div class="grade-2">
            <div class="campo">
                <label for="preco">Preço base — Variação Novo (R$)</label>
                <input type="text" id="preco" name="preco" inputmode="decimal" required placeholder="149,90" value="<?= e($old['preco'] ?? '149,90') ?>">
            </div>
            <div class="campo">
                <label for="minimo">Estoque mínimo padrão <small>(alerta no painel)</small></label>
                <input type="number" id="minimo" name="minimo" min="0" value="<?= e($old['minimo'] ?? '2') ?>">
            </div>
        </div>

        <div class="tabela-wrap" style="margin-bottom:18px">
            <table>
                <thead>
                    <tr>
                        <th>Variação</th>
                        <th>Preço da variação (R$)</th>
                        <th>Estoque inicial</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($condicoesInfo as $chave => $info):
                    $inV = $old['var_cond'][$chave] ?? [];
                    $precoPadraoFmt = number_format(149.90 * $info['fator'], 2, ',', '');
                ?>
                    <tr>
                        <td><strong><?= e($info['label']) ?></strong></td>
                        <td>
                            <input type="text" name="var_cond[<?= $chave ?>][preco]" inputmode="decimal"
                                   value="<?= e($inV['preco'] ?? $precoPadraoFmt) ?>" aria-label="Preço <?= e($info['label']) ?>">
                        </td>
                        <td>
                            <input type="number" name="var_cond[<?= $chave ?>][quantidade]" min="0"
                                   value="<?= e($inV['quantidade'] ?? $info['qtd']) ?>" aria-label="Estoque <?= e($info['label']) ?>">
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <h2 class="subtitulo-form">Variações (Novo, Especial, Seminovo e Usado), preço e estoque</h2>
        <?php foreach ($produto['variacoes'] as $v):
            $in = $old['variacoes'][$v['id']] ?? $v;
            $idv = (int)$v['id']; ?>
            <div class="grade-4">
                <div class="campo"><label for="vd<?= $idv ?>">Variação</label>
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
