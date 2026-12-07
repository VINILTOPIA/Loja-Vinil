<?php require __DIR__ . '/partials/header.php'; ?>
<div class="topo-pagina">
    <div>
        <h1>Equipe e usuários</h1>
        <p class="subtitulo-topo">Cadastre administradores ou vendedores e gerencie o acesso ao sistema</p>
    </div>
    <a class="btn claro" href="<?= rota('admin') ?>">← Voltar ao painel</a>
</div>

<?php if ($erro): ?><div class="alerta erro" role="alert"><?= e($erro) ?></div><?php endif; ?>

<section class="grade-2">
    <form class="painel" method="post" action="<?= rota('admin_usuario_salvar') ?>">
        <?= csrf_field() ?>
        <h2>Novo membro / usuário</h2>
        <div class="campo">
            <label for="u_nome">Nome completo</label>
            <input type="text" id="u_nome" name="nome" required>
        </div>
        <div class="campo">
            <label for="u_email">E-mail</label>
            <input type="email" id="u_email" name="email" required>
        </div>
        <div class="campo">
            <label for="u_senha">Senha inicial (mín. 6 caracteres)</label>
            <input type="password" id="u_senha" name="senha" required minlength="6">
        </div>
        <div class="campo">
            <label for="u_perfil">Perfil de acesso</label>
            <select id="u_perfil" name="perfil">
                <option value="vendedor">Vendedor (Painel e Pedidos)</option>
                <option value="admin">Administrador (Acesso total)</option>
                <option value="cliente">Cliente</option>
            </select>
        </div>
        <button class="btn" type="submit">Criar usuário</button>
    </form>

    <div class="painel tabela-wrap">
        <h2>Usuários cadastrados</h2>
        <table>
            <thead>
                <tr><th>Nome</th><th>E-mail</th><th>Perfil</th><th>Status</th><th>Ação</th></tr>
            </thead>
            <tbody>
            <?php foreach ($usuarios as $u): $ativo = (bool)$u['ativo']; $eu = (int)$u['id'] === (int)($_SESSION['usuario_id'] ?? 0); ?>
                <tr class="<?= $ativo ? '' : 'inativo' ?>">
                    <td><strong><?= e($u['nome']) ?></strong></td>
                    <td><?= e($u['email']) ?></td>
                    <td><?= e($u['perfil']) ?></td>
                    <td><?= $ativo ? 'Ativo' : 'Inativo' ?></td>
                    <td>
                        <?php if (!$eu): ?>
                        <form method="post" action="<?= rota('admin_usuario_status') ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                            <input type="hidden" name="ativo" value="<?= $ativo ? '0' : '1' ?>">
                            <button class="btn claro pequeno" type="submit"><?= $ativo ? 'Desativar' : 'Ativar' ?></button>
                        </form>
                        <?php else: ?><small>Você</small><?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
