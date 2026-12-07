<?php require __DIR__ . '/partials/header.php'; ?>
<form class="painel auth" method="post" action="<?= rota('autenticar') ?>">
    <h1>Entrar</h1>
    <?php if ($erro): ?><div class="alerta erro" role="alert"><?= e($erro) ?></div><?php endif; ?>
    <?= csrf_field() ?>
    <?php if (!empty($next)): ?><input type="hidden" name="next" value="<?= e($next) ?>"><?php endif; ?>
    <div class="campo"><label for="email">E-mail</label>
        <input type="email" id="email" name="email" required autofocus value="<?= e($email) ?>"></div>
    <div class="campo"><label for="senha">Senha</label>
        <input type="password" id="senha" name="senha" required></div>
    <button class="btn bloco" type="submit">Entrar</button>
    <p class="auth-rodape">Ainda não tem conta? <a href="<?= rota('cadastro') ?>">Criar conta gratuita</a></p>
</form>
<?php require __DIR__ . '/partials/footer.php'; ?>
