<?php
require __DIR__ . '/partials/header.php';
$formaAtual = $old['forma_pagamento'] ?? 'pix';
?>
<div class="topo-pagina">
    <h1>Finalizar compra</h1>
    <a class="btn claro" href="<?= rota('carrinho') ?>">← Voltar ao carrinho</a>
</div>

<?php if ($erro): ?>
    <div class="alerta erro" role="alert"><?= e($erro) ?></div>
<?php endif; ?>

<form method="post" action="<?= rota('finalizar_compra') ?>" class="carrinho-layout">
    <?= csrf_field() ?>

    <div class="painel">
        <h2>1. Identificação do comprador</h2>
        <p class="sub" style="margin-bottom:16px">Informe o CPF do titular para emissão do comprovante fiscal do pedido.</p>

        <div class="grid-form">
            <div class="campo">
                <label>Nome do cliente</label>
                <input type="text" value="<?= e($_SESSION['usuario_nome'] ?? '') ?>" disabled>
            </div>
            <div class="campo">
                <label for="cpf">CPF (obrigatório)</label>
                <input type="text" id="cpf" name="cpf" value="<?= e($cpfSalvo) ?>" placeholder="000.000.000-00" maxlength="14" data-mask="cpf" required>
            </div>
        </div>

        <hr class="divisoria">
        <h2>2. Forma de pagamento</h2>
        <div class="opcoes-pagamento">
            <label class="opcao-pgto">
                <input type="radio" name="forma_pagamento" value="pix" <?= $formaAtual === 'pix' ? 'checked' : '' ?>>
                <div>
                    <strong>Pix (Aprovação instantânea)</strong>
                    <small>Pague usando QR Code ou chave Pix Copia e Cola.</small>
                </div>
            </label>

            <label class="opcao-pgto">
                <input type="radio" name="forma_pagamento" value="cartao" <?= $formaAtual === 'cartao' ? 'checked' : '' ?>>
                <div>
                    <strong>Cartão de Crédito</strong>
                    <small>Parcele em até 12x sem juros.</small>
                </div>
            </label>
        </div>

        <div id="box-pix" class="pagamento-detalhe <?= $formaAtual === 'pix' ? '' : 'oculto' ?>">
            <div class="pix-box">
                <div class="pix-qr" aria-hidden="true">PIX</div>
                <div>
                    <strong>Chave Pix CNPJ: 12.345.678/0001-90</strong>
                    <p class="sub" style="font-size:.9rem;margin-top:4px">Ao clicar em "Confirmar pedido", seu pagamento Pix será validado automaticamente e os discos serão separados para envio.</p>
                </div>
            </div>
        </div>

        <div id="box-cartao" class="pagamento-detalhe <?= $formaAtual === 'cartao' ? '' : 'oculto' ?>">
            <div class="grid-form">
                <div class="campo">
                    <label for="numero_cartao">Número do cartão</label>
                    <input type="text" id="numero_cartao" name="numero_cartao" value="<?= e($old['numero_cartao'] ?? '') ?>" placeholder="0000 0000 0000 0000" maxlength="19" data-mask="cartao">
                </div>
                <div class="campo">
                    <label for="nome_cartao">Nome impresso no cartão</label>
                    <input type="text" id="nome_cartao" name="nome_cartao" value="<?= e($old['nome_cartao'] ?? '') ?>" placeholder="COMO ESTÁ NO CARTÃO">
                </div>
            </div>
            <div class="grid-form">
                <div class="campo">
                    <label for="validade_cartao">Validade (MM/AA)</label>
                    <input type="text" id="validade_cartao" name="validade_cartao" value="<?= e($old['validade_cartao'] ?? '') ?>" placeholder="12/30" maxlength="5" data-mask="validade">
                </div>
                <div class="campo">
                    <label for="cvv_cartao">Código de segurança (CVV)</label>
                    <input type="text" id="cvv_cartao" name="cvv_cartao" value="<?= e($old['cvv_cartao'] ?? '') ?>" placeholder="123" maxlength="4">
                </div>
            </div>
            <div class="campo">
                <label for="parcelas">Parcelamento</label>
                <select id="parcelas" name="parcelas">
                    <?php for ($p = 1; $p <= 12; $p++): ?>
                        <option value="<?= $p ?>" <?= ((int)($old['parcelas'] ?? 1)) === $p ? 'selected' : '' ?>>
                            <?= $p ?>x de <?= money($total / $p) ?> sem juros
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>
    </div>

    <aside class="painel resumo-pedido">
        <h2>Resumo da compra</h2>
        <?php foreach ($itens as $it): ?>
            <div class="linha-resumo" style="font-size:.92rem">
                <span><?= (int)$it['quantidade'] ?>x <?= e($it['nome']) ?></span>
                <strong><?= money($it['subtotal']) ?></strong>
            </div>
        <?php endforeach; ?>
        <hr class="divisoria">
        <div class="linha-resumo">
            <span>Frete</span>
            <strong style="color:var(--ok)">Grátis</strong>
        </div>
        <div class="linha-resumo total">
            <span>Total a pagar</span>
            <strong><?= money($total) ?></strong>
        </div>
        <button class="btn bloco" type="submit" style="margin-top:16px">Confirmar pedido e pagar</button>
    </aside>
</form>
<?php require __DIR__ . '/partials/footer.php'; ?>
