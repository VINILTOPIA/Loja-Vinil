<?php $semNav = true; $titulo = 'Entrar'; require __DIR__ . '/partials/header.php'; ?>
<div class="auth-box">
    <img class="logo" src="<?= BASE_URL ?>views/img/logo.png" alt="Loja Display" onerror="this.style.display='none'">
    <h1>Entrar na Loja Display</h1>
    <p class="sub">Acesse sua conta de cliente ou painel da equipe.</p>

    <?php if ($erro): ?><div class="alerta erro" role="alert"><?= e($erro) ?></div><?php endif; ?>

    <form method="post" action="<?= rota('autenticar') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="next" value="<?= e($next ?? '') ?>">
        <div class="campo">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" required autofocus autocomplete="email">
        </div>
        <div class="campo">
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" required autocomplete="current-password">
        </div>
        <button class="btn bloco" type="submit">Entrar</button>
    </form>

    <div class="acesso-rapido">
        <strong>Contas de demonstração (senha: <code>123456</code>)</strong>
        <div class="acesso-btns">
            <button type="button" class="btn claro pequeno" data-fill-email="admin@vinil.com" data-fill-pass="123456">Admin</button>
            <button type="button" class="btn claro pequeno" data-fill-email="vendedor@vinil.com" data-fill-pass="123456">Vendedor</button>
            <button type="button" class="btn claro pequeno" data-fill-email="cliente@vinil.com" data-fill-pass="123456">Cliente</button>
        </div>
    </div>

    <p class="rodape">Ainda não tem conta? <a href="<?= rota('cadastro', !empty($next) ? ['next' => $next] : []) ?>"><strong>Cadastre-se gratuitamente</strong></a></p>
    <p class="rodape"><a href="<?= rota('home') ?>">← Voltar ao catálogo de discos</a></p>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
