<?php $semNav = true; $titulo = 'Criar conta'; require __DIR__ . '/partials/header.php'; ?>
<div class="auth-box">
    <img class="logo" src="<?= BASE_URL ?>views/img/logo.png" alt="Loja Display" onerror="this.style.display='none'">
    <h1>Criar conta</h1>
    <p class="sub">Cadastre-se para comprar discos com Pix ou Cartão.</p>

    <?php if ($erro): ?><div class="alerta erro" role="alert"><?= e($erro) ?></div><?php endif; ?>

    <form method="post" action="<?= rota('registrar') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="next" value="<?= e($next ?? '') ?>">
        <div class="campo">
            <label for="nome">Nome completo</label>
            <input type="text" id="nome" name="nome" required value="<?= e($old['nome'] ?? '') ?>">
        </div>
        <div class="campo">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" required value="<?= e($old['email'] ?? '') ?>">
        </div>
        <div class="campo">
            <label for="cpf">CPF <small>(opcional agora, obrigatório na compra)</small></label>
            <input type="text" id="cpf" name="cpf" maxlength="14" placeholder="000.000.000-00" value="<?= e($old['cpf'] ?? '') ?>">
        </div>
        <div class="campo">
            <label for="senha">Senha <small>(mínimo 6 caracteres)</small></label>
            <input type="password" id="senha" name="senha" minlength="6" required>
        </div>
        <div class="campo">
            <label for="confirmar_senha">Confirmar senha</label>
            <input type="password" id="confirmar_senha" name="confirmar_senha" minlength="6" required>
        </div>
        <button class="btn bloco" type="submit">Criar minha conta</button>
    </form>

    <p class="rodape">Já possui conta? <a href="<?= rota('login', !empty($next) ? ['next' => $next] : []) ?>"><strong>Entrar</strong></a></p>
    <p class="rodape"><a href="<?= rota('home') ?>">← Voltar ao catálogo</a></p>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
