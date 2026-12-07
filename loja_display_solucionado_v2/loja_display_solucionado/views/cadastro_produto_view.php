<?php
require __DIR__ . '/partials/header.php';
$editando = ($p['id'] ?? 0) > 0;
$fotoAtual = $p['foto'] ?? '';
?>
<div class="topo-pagina">
    <h1><?= $editando ? 'Editar disco' : 'Novo disco' ?></h1>
    <a class="btn claro" href="<?= rota('admin_gestao_produtos') ?>">← Voltar</a>
</div>

<?php if ($erros): ?>
    <div class="alerta erro" role="alert"><?= implode('<br>', array_map('e', $erros)) ?></div>
<?php endif; ?>

<form class="painel form-disco" method="post" action="<?= rota('admin_produto_salvar') ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)($p['id'] ?? 0) ?>">
    <input type="hidden" name="foto_atual" value="<?= e($fotoAtual) ?>">

    <div class="grid-form">
        <div class="campo">
            <label for="nome">Nome do álbum</label>
            <input id="nome" name="nome" value="<?= e($p['nome'] ?? '') ?>" required>
        </div>
        <div class="campo">
            <label for="categoria_id">Gênero musical</label>
            <select id="categoria_id" name="categoria_id" required>
                <option value="">Selecione...</option>
                <?php foreach ($categorias as $c): ?>
                    <option value="<?= (int)$c['id'] ?>" <?= (int)($p['categoria_id'] ?? 0) === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="grid-form">
        <div class="campo">
            <label for="descricao">Artista / Banda</label>
            <input id="descricao" name="descricao" value="<?= e($p['descricao'] ?? '') ?>" placeholder="Ex.: Pink Floyd, Novos Baianos">
        </div>
        <div class="campo">
            <label for="marca">Gravadora / Selo</label>
            <input id="marca" name="marca" value="<?= e($p['marca'] ?? '') ?>" placeholder="Ex.: Harvest, Odeon, Columbia">
        </div>
    </div>

    <div class="grid-form">
        <div class="campo">
            <label for="ano_lancamento">Ano de lançamento</label>
            <input id="ano_lancamento" type="number" name="ano_lancamento" min="1900" max="<?= (int)date('Y') + 1 ?>"
                   value="<?= e($p['ano_lancamento'] ?? '') ?>" placeholder="Ex.: 1973">
        </div>
        <?php if (!$editando): $v = $p['variacoes'][0]; ?>
            <div class="campo">
                <label for="variacao">Edição / Formato</label>
                <input id="variacao" name="variacao" value="<?= e($v['descricao']) ?>" placeholder="Ex.: LP 180g, LP Duplo">
            </div>
        <?php else: ?>
            <div class="campo"></div>
        <?php endif; ?>
    </div>

    <?php if (!$editando): $v = $p['variacoes'][0]; ?>
        <div class="grid-form tres">
            <div class="campo">
                <label for="preco">Preço (R$)</label>
                <input id="preco" type="number" step="0.01" min="0.01" name="preco" value="<?= e($v['preco']) ?>" required>
            </div>
            <div class="campo">
                <label for="quantidade">Estoque inicial</label>
                <input id="quantidade" type="number" min="0" name="quantidade" value="<?= (int)$v['estoque'] ?>">
            </div>
            <div class="campo">
                <label for="minimo">Estoque mínimo</label>
                <input id="minimo" type="number" min="0" name="minimo" value="<?= (int)$v['minimo'] ?>">
            </div>
        </div>
    <?php else: ?>
        <h2 style="margin:20px 0 10px">Preços e estoque por edição</h2>
        <?php foreach ($p['variacoes'] as $v): $vid = (int)$v['id']; ?>
            <div class="grid-form quatro">
                <div class="campo">
                    <label>Edição</label>
                    <input name="var[<?= $vid ?>][descricao]" value="<?= e($v['descricao']) ?>">
                </div>
                <div class="campo">
                    <label>Preço (R$)</label>
                    <input type="number" step="0.01" min="0.01" name="var[<?= $vid ?>][preco]" value="<?= e($v['preco']) ?>" required>
                </div>
                <div class="campo">
                    <label>Em estoque</label>
                    <input type="number" min="0" name="var[<?= $vid ?>][quantidade]" value="<?= (int)$v['estoque'] ?>">
                </div>
                <div class="campo">
                    <label>Mínimo</label>
                    <input type="number" min="0" name="var[<?= $vid ?>][minimo]" value="<?= (int)$v['minimo'] ?>">
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <div class="grid-form">
        <div class="campo">
            <label for="foto_url">URL da capa (https://...)</label>
            <input id="foto_url" name="foto_url" value="<?= str_starts_with($fotoAtual, 'http') ? e($fotoAtual) : '' ?>" placeholder="https://...">
        </div>
        <div class="campo">
            <label for="foto_arquivo">Ou enviar arquivo (JPG/PNG/WebP até 2 MB)</label>
            <input id="foto_arquivo" type="file" name="foto_arquivo" accept="image/jpeg,image/png,image/webp">
        </div>
    </div>

    <div class="acoes">
        <button class="btn" type="submit">Salvar disco</button>
        <a class="btn claro" href="<?= rota('admin_gestao_produtos') ?>">Cancelar</a>
    </div>
</form>
<?php require __DIR__ . '/partials/footer.php'; ?>
