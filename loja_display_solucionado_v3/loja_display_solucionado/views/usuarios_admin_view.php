<?php require __DIR__ . '/partials/header.php'; ?>
<div class="topo-pagina">
    <h1>Equipe (Admin e Vendedores)</h1>
    <a class="btn claro" href="<?= rota('admin') ?>">← Voltar ao painel</a>
</div>

<?php if ($erro): ?><div class="alerta erro" role="alert"><?= e($erro) ?></div><?php endif; ?>

<div class="duas-colunas">
    <section class="painel">
        <h2>Cadastrar Admin ou Vendedor</h2>
        <form method="post" action="<?= rota('admin_usuario_salvar') ?>">
            <?= csrf_field() ?>
            <div class="campo">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" required value="<?= e($old['nome'] ?? '') ?>">
            </div>
            <div class="campo">
                <label for="email">E-mail de acesso</label>
                <input type="email" id="email" name="email" required value="<?= e($old['email'] ?? '') ?>">
            </div>
            <div class="campo">
                <label for="perfil">Perfil de acesso</label>
                <select id="perfil" name="perfil" required>
                    <option value="vendedor" <?= ($old['perfil'] ?? '') === 'vendedor' ? 'selected' : '' ?>>Vendedor (acompanha pedidos e painel)</option>
                    <option value="admin" <?= ($old['perfil'] ?? '') === 'admin' ? 'selected' : '' ?>>Administrador (acesso total)</option>
                </select>
            </div>
            <div class="campo">
                <label for="senha">Senha inicial <small>(mínimo 6 caracteres)</small></label>
                <input type="password" id="senha" name="senha" minlength="6" required>
            </div>
            <button class="btn" type="submit">Cadastrar colaborador</button>
        </form>
    </section>

    <section class="painel">
        <h2>Membros cadastrados</h2>
        <div class="tabela-wrap">
            <table>
                <thead><tr><th>Nome</th><th>E-mail</th><th>Perfil</th><th>Status</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($equipe as $m): ?>
                    <tr>
                        <td><strong><?= e($m['nome']) ?></strong></td>
                        <td><?= e($m['email']) ?></td>
                        <td><?= $m['perfil'] === 'admin' ? 'Administrador' : 'Vendedor' ?></td>
                        <td><span class="status <?= $m['ativo'] ? 'on' : 'off' ?>"><?= $m['ativo'] ? 'Ativo' : 'Inativo' ?></span></td>
                        <td class="num">
                            <?php if ((int)$m['id'] !== (int)$_SESSION['usuario_id']): ?>
                                <form method="post" action="<?= rota('admin_usuario_status') ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                                    <input type="hidden" name="ativo" value="<?= $m['ativo'] ? '0' : '1' ?>">
                                    <button class="btn <?= $m['ativo'] ? 'perigo' : 'claro' ?> pequeno" type="submit">
                                        <?= $m['ativo'] ? 'Desativar' : 'Ativar' ?>
                                    </button>
                                </form>
                            <?php else: ?>
                                <small>(Você)</small>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
