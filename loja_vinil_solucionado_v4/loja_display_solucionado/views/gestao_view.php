<?php require __DIR__ . '/partials/header.php'; ?>
<div class="topo-pagina">
    <h1>Gestão de discos</h1>
    <div class="acoes">
        <a class="btn claro" href="<?= rota('admin') ?>">← Painel e Gráficos</a>
        <a class="btn claro" href="<?= rota('admin_categorias') ?>">+ Categorias</a>
        <a class="btn claro" href="<?= rota('admin_fornecedores') ?>">Fornecedores & Entradas</a>
        <a class="btn" href="<?= rota('admin_produto_novo') ?>">+ Adicionar novo disco</a>
    </div>
</div>
<section class="painel">
    <div class="tabela-wrap">
    <table>
        <thead><tr><th>Disco</th><th>Gênero</th><th>Fornecedor</th><th class="num">Preço</th><th class="num">Entradas</th><th class="num">Estoque</th><th>Status</th><th>Ações</th></tr></thead>
        <tbody>
        <?php foreach ($produtos as $p): ?>
            <tr>
                <td>
                    <div class="produto-linha">
                        <?php if ($p['foto']): ?><img class="miniatura" src="<?= e($p['foto']) ?>" alt="" loading="lazy" referrerpolicy="no-referrer"><?php endif; ?>
                        <div>
                            <strong><?= e($p['nome']) ?></strong>
                            <small><?= e(mb_strimwidth((string)$p['descricao'], 0, 50, '…')) ?><?= !empty($p['ano_lancamento']) ? ' · ' . (int)$p['ano_lancamento'] : '' ?></small>
                        </div>
                    </div>
                </td>
                <td><?= e($p['categoria']) ?></td>
                <td><?= e($p['fornecedor'] ?: '—') ?></td>
                <td class="num"><?= $p['preco'] !== null ? money($p['preco']) : '—' ?></td>
                <td class="num" style="color:var(--ok);font-weight:600">+<?= (int)$p['total_entradas'] ?></td>
                <td class="num"><strong><?= (int)$p['estoque'] ?></strong></td>
                <td><span class="status <?= $p['ativo'] ? 'on' : 'off' ?>"><?= $p['ativo'] ? 'Ativo' : 'Desativado' ?></span></td>
                <td>
                    <div class="acoes">
                        <a class="btn claro pequeno" href="<?= rota('admin_produto_editar', ['id' => $p['id']]) ?>">Editar</a>
                        <form method="post" action="<?= rota('admin_produto_excluir') ?>"
                              <?= $p['ativo'] ? 'data-confirmar="Desativar este disco da vitrine? Ele ficará oculto para clientes mas manterá o histórico."' : '' ?>>
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                            <input type="hidden" name="ativo" value="<?= $p['ativo'] ? '0' : '1' ?>">
                            <button class="btn claro pequeno" type="submit"><?= $p['ativo'] ? 'Desativar' : 'Reativar' ?></button>
                        </form>
                        <form method="post" action="<?= rota('admin_produto_deletar_definitivo') ?>"
                              data-confirmar="ATENÇÃO: Deseja retirar este disco PERMANENTEMENTE do catálogo? (Se já tiver vendas, será apenas desativado).">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                            <button class="btn perigo pequeno" type="submit">Excluir</button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
