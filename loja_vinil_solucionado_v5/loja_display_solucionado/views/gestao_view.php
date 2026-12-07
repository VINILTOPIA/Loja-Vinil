<?php require __DIR__ . '/partials/header.php'; ?>
<div class="topo-pagina">
    <h1>Gestão de discos</h1>
    <div class="acoes">
        <a class="btn claro" href="<?= rota('admin_categorias') ?>">Categorias</a>
        <a class="btn claro" href="<?= rota('admin_fornecedores') ?>">Fornecedores & Entradas</a>
        <a class="btn" href="<?= rota('admin_produto_novo') ?>">+ Novo disco</a>
    </div>
</div>
<div class="tabela-wrap painel">
<table>
    <thead><tr><th>Capa</th><th>Disco</th><th>Gênero</th><th>Fornecedor</th><th>Entradas</th><th>Preço base</th><th>Estoque</th><th>Status</th><th>Ações</th></tr></thead>
    <tbody>
    <?php foreach ($produtos as $p): $ativo = (bool)$p['ativo']; $temVenda = (int)$p['total_vendas'] > 0; ?>
    <tr class="<?= $ativo ? '' : 'inativo' ?>">
        <td>
            <?php if ($p['foto']): ?>
                <img class="mini" src="<?= e($p['foto']) ?>" alt="Capa de <?= e($p['nome']) ?>" referrerpolicy="no-referrer"
                     onerror="this.onerror=null;this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 60 60%22><rect width=%2260%22 height=%2260%22 fill=%22%2317130f%22/><circle cx=%2230%22 cy=%2230%22 r=%2222%22 fill=%22%232a221b%22 stroke=%22%23f0b44c%22 stroke-width=%221.5%22/><circle cx=%2230%22 cy=%2230%22 r=%227%22 fill=%22%23d9480f%22/></svg>'">
            <?php else: ?>
                <span class="sem-foto">—</span>
            <?php endif; ?>
        </td>
        <td>
            <strong><?= e($p['nome']) ?></strong><br>
            <small><?= e(mb_strimwidth((string)$p['descricao'], 0, 50, '…')) ?><?php if (!empty($p['condicoes'])): $conds = array_map('condicao_label', explode(',', $p['condicoes'])); echo ' · ' . e(implode(' / ', $conds)); endif; ?></small>
        </td>
        <td><?= e($p['categoria']) ?></td>
        <td><?= e($p['fornecedor'] ?? '—') ?></td>
        <td><?= (int)($p['total_entradas'] ?? 0) ?> un.</td>
        <td><?= $p['preco'] !== null ? money($p['preco']) : '—' ?></td>
        <td><?= (int)$p['estoque'] ?></td>
        <td><?= $ativo ? 'Ativo' : 'Inativo' ?></td>
        <td>
            <div class="acoes-linha">
                <a class="btn claro pequeno" href="<?= rota('admin_produto_editar', ['id' => $p['id']]) ?>">Editar</a>
                <form method="post" action="<?= rota('admin_produto_excluir') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                    <input type="hidden" name="ativo" value="<?= $ativo ? '0' : '1' ?>">
                    <button class="btn claro pequeno" type="submit"><?= $ativo ? 'Desativar' : 'Ativar' ?></button>
                </form>
                <?php if (!$temVenda): ?>
                <form method="post" action="<?= rota('admin_produto_deletar_definitivo') ?>"
                      onsubmit="return confirm('Excluir permanentemente o disco \"<?= e(addslashes($p['nome'])) ?>\" do banco de dados?');">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                    <button class="btn perigo pequeno" type="submit">Excluir</button>
                </form>
                <?php endif; ?>
            </div>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
