<?php require __DIR__ . '/partials/header.php'; ?>
<div class="topo-pagina">
    <div>
        <h1>Categorias (Gêneros Musicais)</h1>
        <p class="subtitulo-topo">Cadastre novos gêneros para organizar os discos na vitrine e nos filtros</p>
    </div>
    <div class="acoes">
        <a class="btn claro" href="<?= rota('admin') ?>">← Voltar ao painel</a>
        <a class="btn" href="<?= rota('admin_produto_novo') ?>">+ Novo disco</a>
    </div>
</div>

<?php if ($erro): ?><div class="alerta erro" role="alert"><?= e($erro) ?></div><?php endif; ?>

<section class="grade-2">
    <form class="painel" method="post" action="<?= rota('admin_categoria_salvar') ?>">
        <?= csrf_field() ?>
        <h2>Nova categoria / gênero</h2>
        <div class="campo">
            <label for="nome_cat">Nome da categoria</label>
            <input type="text" id="nome_cat" name="nome" maxlength="60" required placeholder="Ex.: Bossa Nova, Jazz, Punk Rock, Samba">
        </div>
        <button class="btn" type="submit">Cadastrar categoria</button>
    </form>

    <div class="painel tabela-wrap">
        <h2>Categorias cadastradas</h2>
        <table>
            <thead>
                <tr><th>ID</th><th>Categoria</th><th>Discos</th><th>Status</th><th>Ação</th></tr>
            </thead>
            <tbody>
            <?php foreach ($categorias as $c): $ativo = (bool)$c['ativo']; ?>
                <tr class="<?= $ativo ? '' : 'inativo' ?>">
                    <td>#<?= (int)$c['id'] ?></td>
                    <td><strong><?= e($c['nome']) ?></strong></td>
                    <td><?= (int)$c['total_discos'] ?></td>
                    <td><?= $ativo ? 'Ativa' : 'Inativa' ?></td>
                    <td>
                        <form method="post" action="<?= rota('admin_categoria_status') ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                            <input type="hidden" name="ativo" value="<?= $ativo ? '0' : '1' ?>">
                            <button class="btn claro pequeno" type="submit"><?= $ativo ? 'Desativar' : 'Ativar' ?></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
