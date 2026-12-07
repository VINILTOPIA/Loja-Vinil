<?php require __DIR__ . '/partials/header.php'; ?>
<div class="topo-pagina">
    <h1>Categorias de Discos (Gêneros)</h1>
    <a class="btn claro" href="<?= rota('admin') ?>">← Voltar ao painel</a>
</div>

<?php if ($erro): ?><div class="alerta erro" role="alert"><?= e($erro) ?></div><?php endif; ?>

<div class="duas-colunas">
    <section class="painel">
        <h2>Criar nova categoria</h2>
        <p class="sub" style="margin-bottom:14px">Adicione novos gêneros musicais para organizar os discos na vitrine.</p>
        <form method="post" action="<?= rota('admin_categoria_salvar') ?>">
            <?= csrf_field() ?>
            <div class="campo">
                <label for="nome">Nome da categoria / gênero</label>
                <input type="text" id="nome" name="nome" maxlength="100" required placeholder="Ex.: Jazz, Blues, Reggae, Samba" value="<?= e($old['nome'] ?? '') ?>">
            </div>
            <button class="btn" type="submit">+ Criar categoria</button>
        </form>
    </section>

    <section class="painel">
        <h2>Categorias cadastradas</h2>
        <div class="tabela-wrap">
            <table>
                <thead><tr><th>Gênero</th><th class="num">Discos</th><th>Status</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($categorias as $c): ?>
                    <tr>
                        <td><strong><?= e($c['nome']) ?></strong></td>
                        <td class="num"><?= (int)$c['total_discos'] ?></td>
                        <td><span class="status <?= $c['ativo'] ? 'on' : 'off' ?>"><?= $c['ativo'] ? 'Ativa' : 'Inativa' ?></span></td>
                        <td class="num">
                            <form method="post" action="<?= rota('admin_categoria_status') ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                <input type="hidden" name="ativo" value="<?= $c['ativo'] ? '0' : '1' ?>">
                                <button class="btn <?= $c['ativo'] ? 'perigo' : 'claro' ?> pequeno" type="submit">
                                    <?= $c['ativo'] ? 'Desativar' : 'Ativar' ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
