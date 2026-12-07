<?php $semNav = true; $titulo = 'Criar conta'; require __DIR__ . '/partials/header.php'; ?>
<div class="auth-box" style="max-width:440px">
    <img class="logo" src="<?= BASE_URL ?>views/img/logo.png" alt="Loja Display" onerror="this.style.display='none'">
    <h1>Criar sua conta</h1>
    <p class="sub">Cadastre-se para comprar discos de vinil e acompanhar seus pedidos.</p>

    <?php if ($erros): ?>
        <div class="alerta erro" role="alert"><?= implode('<br>', array_map('e', $erros)) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= rota('registrar') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="next" value="<?= e($next ?? '') ?>">

        <div class="campo">
            <label for="nome">Nome completo</label>
            <input type="text" id="nome" name="nome" value="<?= e($old['nome'] ?? '') ?>" required autofocus autocomplete="name">
        </div>
        <div class="campo">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" required autocomplete="email">
        </div>
        <div class="campo">
            <label for="cpf">CPF</label>
            <input type="text" id="cpf" name="cpf" value="<?= e($old['cpf'] ?? '') ?>" placeholder="000.000.000-00" maxlength="14" data-mask="cpf" required>
        </div>
        <div class="campo">
            <label for="senha">Senha (mínimo 6 caracteres)</label>
            <input type="password" id="senha" name="senha" minlength="6" required autocomplete="new-password">
        </div>
        <div class="campo">
            <label for="confirmar_senha">Confirmar senha</label>
            <input type="password" id="confirmar_senha" name="confirmar_senha" minlength="6" required autocomplete="new-password">
        </div>

        <button class="btn bloco" type="submit">Criar conta e entrar</button>
    </form>

    <p class="rodape">Já possui conta? <a href="<?= rota('login', !empty($next) ? ['next' => $next] : []) ?>"><strong>Entrar</strong></a></p>
    <p class="rodape"><a href="<?= rota('home') ?>">← Voltar ao catálogo</a></p>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
