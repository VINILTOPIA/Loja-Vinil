<?php
require __DIR__ . '/partials/header.php';
$val = fn(string $k) => $old[$k] ?? '';
?>
<form class="painel auth auth-amplo" method="post" action="<?= rota('registrar') ?>" data-viacep-form>
    <h1>Criar conta</h1>
    <p class="subtitulo-topo">Cadastre-se para comprar discos com Pix ou cartão e acompanhar seus pedidos.</p>
    <?php if ($erro): ?><div class="alerta erro" role="alert"><?= e($erro) ?></div><?php endif; ?>
    <?= csrf_field() ?>

    <div class="grade-2">
        <div class="campo" style="grid-column:1 / -1">
            <label for="nome">Nome completo</label>
            <input type="text" id="nome" name="nome" maxlength="100" required value="<?= e($val('nome')) ?>">
        </div>
        <div class="campo">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" maxlength="120" required value="<?= e($val('email')) ?>">
        </div>
        <div class="campo">
            <label for="cpf">CPF <small>(opcional)</small></label>
            <input type="text" id="cpf" name="cpf" maxlength="20" placeholder="000.000.000-00" value="<?= e($val('cpf')) ?>">
        </div>
        <div class="campo">
            <label for="senha">Senha <small>(mín. 6 caracteres)</small></label>
            <input type="password" id="senha" name="senha" required minlength="6">
        </div>
        <div class="campo">
            <label for="senha_confirmacao">Confirmar senha</label>
            <input type="password" id="senha_confirmacao" name="senha_confirmacao" required minlength="6">
        </div>

        <div class="campo">
            <label for="cep">CEP <small>(ViaCEP)</small></label>
            <div class="cep-grupo">
                <input type="text" id="cep" name="cep" maxlength="10" placeholder="00000-000" data-cep-input value="<?= e($val('cep')) ?>">
                <button class="btn claro pequeno" type="button" data-buscar-cep>Buscar CEP</button>
            </div>
            <small class="cep-status" data-cep-status></small>
        </div>
        <div class="campo">
            <label for="uf">UF</label>
            <input type="text" id="uf" name="uf" maxlength="2" placeholder="RJ" data-cep-uf value="<?= e($val('uf')) ?>">
        </div>
        <div class="campo" style="grid-column:1 / -1">
            <label for="logradouro">Endereço / Logradouro</label>
            <input type="text" id="logradouro" name="logradouro" maxlength="160" data-cep-logradouro value="<?= e($val('logradouro')) ?>">
        </div>
        <div class="campo">
            <label for="numero">Número</label>
            <input type="text" id="numero" name="numero" maxlength="20" value="<?= e($val('numero')) ?>">
        </div>
        <div class="campo">
            <label for="complemento">Complemento</label>
            <input type="text" id="complemento" name="complemento" maxlength="80" value="<?= e($val('complemento')) ?>">
        </div>
        <div class="campo">
            <label for="bairro">Bairro</label>
            <input type="text" id="bairro" name="bairro" maxlength="100" data-cep-bairro value="<?= e($val('bairro')) ?>">
        </div>
        <div class="campo">
            <label for="cidade">Cidade</label>
            <input type="text" id="cidade" name="cidade" maxlength="100" data-cep-cidade value="<?= e($val('cidade')) ?>">
        </div>
    </div>

    <button class="btn bloco" type="submit">Cadastrar</button>
    <p class="auth-rodape">Já possui conta? <a href="<?= rota('login') ?>">Entrar</a></p>
</form>
<?php require __DIR__ . '/partials/footer.php'; ?>
