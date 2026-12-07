<?php require __DIR__ . '/partials/header.php'; ?>
<div class="topo-pagina">
    <h1>Gestão de discos</h1>
    <div class="acoes">
        <a class="btn claro" href="<?= rota('admin') ?>">← Voltar ao painel</a>
        <a class="btn" href="<?= rota('admin_produto_novo') ?>">+ Adicionar disco</a>
    </div>
</div>

<div class="painel"><div class="tabela-wrap"><table>
    <thead>
        <tr>
            <th>Disco</th>
            <th>Gênero</th>
            <th>Ano</th>
            <th class="num">Preço</th>
            <th class="num">Estoque</th>
            <th>Status</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($produtos as $p): ?>
        <tr class="<?= $p['ativo'] ? '' : 'inativo' ?>">
            <td>
                <div class="linha-produto">
                    <?php if ($p['foto']): ?>
                        <img src="<?= e($p['foto']) ?>" alt="" referrerpolicy="no-referrer"
                             onerror="this.onerror=null;this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 200 200%22><rect width=%22200%22 height=%22200%22 fill=%22%2317130f%22/><circle cx=%22100%22 cy=%22100%22 r=%2278%22 fill=%22%232a221b%22 stroke=%22%23f0b44c%22 stroke-width=%222%22/><circle cx=%22100%22 cy=%22100%22 r=%2224%22 fill=%22%23d9480f%22/><circle cx=%22100%22 cy=%22100%22 r=%226%22 fill=%22%2317130f%22/></svg>'">
                    <?php endif; ?>
                    <div>
                        <strong><?= e($p['nome']) ?></strong>
                        <small><?= e($p['descricao']) ?><?= $p['marca'] ? ' · ' . e($p['marca']) : '' ?></small>
                    </div>
                </div>
            </td>
            <td><?= e($p['categoria']) ?></td>
            <td><?= !empty($p['ano_lancamento']) ? (int)$p['ano_lancamento'] : '—' ?></td>
            <td class="num"><?= $p['preco'] !== null ? money($p['preco']) : '—' ?></td>
            <td class="num"><?= (int)$p['estoque'] ?></td>
            <td><span class="badge <?= $p['ativo'] ? 'ok' : '' ?>"><?= $p['ativo'] ? 'Ativo' : 'Desativado' ?></span></td>
            <td>
                <div class="acoes">
                    <a class="btn claro pequeno" href="<?= rota('admin_produto_editar', ['id' => $p['id']]) ?>">Editar</a>
                    <form method="post" action="<?= rota('admin_produto_excluir') ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                        <input type="hidden" name="ativo" value="<?= $p['ativo'] ? 0 : 1 ?>">
                        <button class="btn <?= $p['ativo'] ? 'claro' : '' ?> pequeno" type="submit">
                            <?= $p['ativo'] ? 'Desativar' : 'Reativar' ?>
                        </button>
                    </form>
                    <form method="post" action="<?= rota('admin_produto_deletar_definitivo') ?>"
                          onsubmit="return confirm('Tem certeza que deseja excluir o disco &quot;<?= e($p['nome']) ?>&quot; permanentemente?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                        <button class="btn perigo pequeno" type="submit">Excluir</button>
                    </form>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table></div></div>
<?php require __DIR__ . '/partials/footer.php'; ?>
