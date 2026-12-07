<?php require __DIR__ . '/partials/header.php'; ?>
<div class="topo-pagina">
    <h1>Equipe & Contas de Acesso</h1>
    <a class="btn claro" href="<?= rota('admin') ?>">← Voltar ao painel</a>
</div>

<div class="duas-colunas">
    <section class="painel">
        <h2>Cadastrar Administrador ou Vendedor</h2>
        <p class="sub" style="margin-bottom:14px">Apenas administradores podem criar novas contas de equipe.</p>

        <?php if ($erros): ?>
            <div class="alerta erro"><?= implode('<br>', array_map('e', $erros)) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= rota('admin_usuario_salvar') ?>">
            <?= csrf_field() ?>
            <div class="campo">
                <label for="nome">Nome completo</label>
                <input type="text" id="nome" name="nome" value="<?= e($old['nome'] ?? '') ?>" required>
            </div>
            <div class="campo">
                <label for="email">E-mail de acesso</label>
                <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" required>
            </div>
            <div class="campo">
                <label for="perfil">Cargo / Permissão</label>
                <select id="perfil" name="perfil" required>
                    <option value="vendedor" <?= ($old['perfil'] ?? '') === 'vendedor' ? 'selected' : '' ?>>Vendedor (Acesso ao painel e pedidos)</option>
                    <option value="admin" <?= ($old['perfil'] ?? '') === 'admin' ? 'selected' : '' ?>>Administrador (Acesso total ao sistema)</option>
                </select>
            </div>
            <div class="campo">
                <label for="senha">Senha inicial (mínimo 6 caracteres)</label>
                <input type="password" id="senha" name="senha" minlength="6" required>
            </div>
            <button class="btn" type="submit">Criar conta da equipe</button>
        </form>
    </section>

    <section class="painel">
        <h2>Usuários cadastrados</h2>
        <div class="tabela-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nome / E-mail</th>
                        <th>Perfil</th>
                        <th>Status</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($usuarios as $u): ?>
                    <tr class="<?= $u['ativo'] ? '' : 'inativo' ?>">
                        <td>
                            <strong><?= e($u['nome']) ?></strong>
                            <small style="display:block;color:var(--texto-2)"><?= e($u['email']) ?><?= !empty($u['cpf']) ? ' · CPF ' . e($u['cpf']) : '' ?></small>
                        </td>
                        <td>
                            <span class="badge <?= $u['perfil'] === 'admin' ? 'ok' : '' ?>">
                                <?= $u['perfil'] === 'admin' ? 'Admin' : ($u['perfil'] === 'vendedor' ? 'Vendedor' : 'Cliente') ?>
                            </span>
                        </td>
                        <td><?= $u['ativo'] ? 'Ativo' : 'Inativo' ?></td>
                        <td>
                            <?php if ((int)$u['id'] !== (int)$_SESSION['usuario_id']): ?>
                                <form method="post" action="<?= rota('admin_usuario_status') ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                                    <input type="hidden" name="ativo" value="<?= $u['ativo'] ? 0 : 1 ?>">
                                    <button class="btn claro pequeno" type="submit"><?= $u['ativo'] ? 'Desativar' : 'Reativar' ?></button>
                                </form>
                            <?php else: ?>
                                <small style="color:var(--texto-2)">Você</small>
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
