<?php
require __DIR__ . '/partials/header.php';
$val = fn(string $k, string $padrao = '') => $old[$k] ?? ($usuario[$k] ?? $padrao);
$formaAtual = $old['forma_pagamento'] ?? 'pix';
?>
<div class="topo-pagina">
    <h1>Finalizar compra</h1>
    <a class="btn claro" href="<?= rota('carrinho') ?>">← Voltar ao carrinho</a>
</div>

<?php if ($erro): ?><div class="alerta erro" role="alert"><?= e($erro) ?></div><?php endif; ?>

<form class="checkout-layout" method="post" action="<?= rota('finalizar_compra') ?>" data-viacep-form>
    <?= csrf_field() ?>

    <div class="painel checkout-dados">
        <h2>1. Dados e endereço de entrega</h2>
        <div class="grade-2">
            <div class="campo">
                <label for="cpf">CPF do comprador</label>
                <input type="text" id="cpf" name="cpf" placeholder="000.000.000-00" value="<?= e($val('cpf')) ?>">
            </div>
            <div class="campo">
                <label for="cep">CEP (preenche o endereço via ViaCEP)</label>
                <div class="cep-grupo">
                    <input type="text" id="cep" name="cep" required placeholder="00000-000" data-cep-input value="<?= e($val('cep')) ?>">
                    <button class="btn claro pequeno" type="button" data-buscar-cep>Buscar CEP</button>
                </div>
                <small class="cep-status" data-cep-status></small>
            </div>
            <div class="campo" style="grid-column:1 / -1">
                <label for="logradouro">Rua / Logradouro</label>
                <input type="text" id="logradouro" name="logradouro" required data-cep-logradouro value="<?= e($val('logradouro')) ?>">
            </div>
            <div class="campo">
                <label for="numero">Número</label>
                <input type="text" id="numero" name="numero" required data-cep-numero value="<?= e($val('numero')) ?>">
            </div>
            <div class="campo">
                <label for="bairro">Bairro</label>
                <input type="text" id="bairro" name="bairro" data-cep-bairro value="<?= e($val('bairro')) ?>">
            </div>
            <div class="campo">
                <label for="cidade">Cidade</label>
                <input type="text" id="cidade" name="cidade" required data-cep-cidade value="<?= e($val('cidade')) ?>">
            </div>
            <div class="campo">
                <label for="uf">UF</label>
                <input type="text" id="uf" name="uf" maxlength="2" required data-cep-uf value="<?= e($val('uf')) ?>">
            </div>
        </div>

        <h2 style="margin-top:24px">2. Forma de pagamento</h2>
        <div class="opcoes-pagamento">
            <label class="opcao-pgto">
                <input type="radio" name="forma_pagamento" value="pix" <?= $formaAtual === 'pix' ? 'checked' : '' ?> data-pgto-radio>
                <div>
                    <strong>Pix instantâneo</strong>
                    <small>Aprovação imediata e confirmação automática do pedido</small>
                </div>
            </label>
            <label class="opcao-pgto">
                <input type="radio" name="forma_pagamento" value="cartao" <?= $formaAtual === 'cartao' ? 'checked' : '' ?> data-pgto-radio>
                <div>
                    <strong>Cartão de crédito</strong>
                    <small>Parcele em até 12x</small>
                </div>
            </label>
        </div>

        <div class="box-pix" data-box-pix style="<?= $formaAtual === 'pix' ? '' : 'display:none' ?>">
            <p><strong>Chave Pix Loja-Vinil:</strong> pagamento@lojavinil.com.br</p>
            <p class="pix-copia">00020126580014BR.GOV.BCB.PIX0136lojavinil-pix-instantaneo-demo5204000053039865802BR5910LOJA VINIL6009SAO PAULO62070503***6304A1B2</p>
            <small>Ao clicar em "Confirmar pedido", o pagamento via Pix é registrado na loja.</small>
        </div>

        <div class="box-cartao" data-box-cartao style="<?= $formaAtual === 'cartao' ? '' : 'display:none' ?>">
            <div class="grade-2">
                <div class="campo" style="grid-column:1 / -1">
                    <label for="numero_cartao">Número do cartão</label>
                    <input type="text" id="numero_cartao" name="numero_cartao" maxlength="23" placeholder="0000 0000 0000 0000" value="<?= e($old['numero_cartao'] ?? '') ?>">
                </div>
                <div class="campo" style="grid-column:1 / -1">
                    <label for="nome_cartao">Nome impresso no cartão</label>
                    <input type="text" id="nome_cartao" name="nome_cartao" placeholder="COMO ESTÁ NO CARTÃO" value="<?= e($old['nome_cartao'] ?? '') ?>">
                </div>
                <div class="campo">
                    <label for="validade_cartao">Validade (MM/AA)</label>
                    <input type="text" id="validade_cartao" name="validade_cartao" maxlength="5" placeholder="12/28" value="<?= e($old['validade_cartao'] ?? '') ?>">
                </div>
                <div class="campo">
                    <label for="cvv_cartao">CVV</label>
                    <input type="text" id="cvv_cartao" name="cvv_cartao" maxlength="4" placeholder="123" value="<?= e($old['cvv_cartao'] ?? '') ?>">
                </div>
                <div class="campo" style="grid-column:1 / -1">
                    <label for="parcelas">Parcelamento</label>
                    <select id="parcelas" name="parcelas">
                        <?php for ($p = 1; $p <= 12; $p++): ?>
                            <option value="<?= $p ?>" <?= (int)($old['parcelas'] ?? 1) === $p ? 'selected' : '' ?>>
                                <?= $p ?>x de <?= money($total / $p) ?> <?= $p === 1 ? 'à vista' : 'sem juros' ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <aside class="painel resumo-pedido">
        <h2>Resumo do pedido</h2>
        <ul class="lista-resumo">
            <?php foreach ($itens as $it): ?>
                <li>
                    <span><?= (int)$it['quantidade'] ?>x <?= e($it['nome']) ?> <small>([<?= e(condicao_label($it['condicao_disco'] ?? 'novo')) ?>] <?= e($it['variacao']) ?>)</small></span>
                    <strong><?= money($it['subtotal']) ?></strong>
                </li>
            <?php endforeach; ?>
        </ul>
        <div class="resumo-linha total">
            <span>Total a pagar</span>
            <strong><?= money($total) ?></strong>
        </div>
        <button class="btn bloco" type="submit">Confirmar pedido</button>
    </aside>
</form>
<?php require __DIR__ . '/partials/footer.php'; ?>
