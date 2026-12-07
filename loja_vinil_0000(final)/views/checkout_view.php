<?php
require __DIR__ . '/partials/header.php';
$formaSel = $old['forma_pagamento'] ?? 'pix';
?>
<div class="topo-pagina">
    <h1>Finalizar compra</h1>
    <a class="btn claro" href="<?= rota('carrinho') ?>">← Voltar ao carrinho</a>
</div>

<?php if ($erro): ?><div class="alerta erro" role="alert"><?= e($erro) ?></div><?php endif; ?>

<div class="carrinho-layout">
    <form class="painel" method="post" action="<?= rota('finalizar_compra') ?>">
        <?= csrf_field() ?>
        <h2>1. Dados do comprador & Entrega (ViaCEP)</h2>
        <div class="grade-2">
            <div class="campo">
                <label>Cliente</label>
                <input type="text" value="<?= e($_SESSION['usuario_nome'] ?? '') ?>" disabled>
            </div>
            <div class="campo">
                <label for="cpf">CPF <small>(opcional)</small></label>
                <input type="text" id="cpf" name="cpf" maxlength="14" placeholder="000.000.000-00"
                       value="<?= e($old['cpf'] ?? ($usuario['cpf'] ?? '')) ?>">
            </div>
            <div class="campo">
                <label for="cep">CEP de entrega <small>(preenchimento automático ViaCEP)</small></label>
                <div style="display:flex;gap:8px">
                    <input type="text" id="cep" name="cep" maxlength="9" required placeholder="00000-000" data-viacep
                           value="<?= e($old['cep'] ?? ($usuario['cep'] ?? '')) ?>">
                    <button class="btn claro pequeno" type="button" data-btn-cep>Buscar CEP</button>
                </div>
                <small id="cep-status" style="color:var(--destaque)"></small>
            </div>
            <div class="campo">
                <label for="logradouro">Rua / Avenida</label>
                <input type="text" id="logradouro" name="logradouro" required
                       value="<?= e($old['logradouro'] ?? ($usuario['logradouro'] ?? '')) ?>">
            </div>
            <div class="campo">
                <label for="numero">Número</label>
                <input type="text" id="numero" name="numero" required
                       value="<?= e($old['numero'] ?? ($usuario['numero'] ?? '')) ?>">
            </div>
            <div class="campo">
                <label for="bairro">Bairro</label>
                <input type="text" id="bairro" name="bairro"
                       value="<?= e($old['bairro'] ?? ($usuario['bairro'] ?? '')) ?>">
            </div>
            <div class="campo">
                <label for="cidade">Cidade</label>
                <input type="text" id="cidade" name="cidade" required
                       value="<?= e($old['cidade'] ?? ($usuario['cidade'] ?? '')) ?>">
            </div>
            <div class="campo">
                <label for="uf">Estado (UF)</label>
                <input type="text" id="uf" name="uf" maxlength="2" required placeholder="RJ"
                       value="<?= e($old['uf'] ?? ($usuario['uf'] ?? '')) ?>">
            </div>
        </div>

        <h2 style="margin-top:12px">2. Forma de pagamento</h2>
        <div class="opcoes-pagamento">
            <label class="opcao-pgto">
                <input type="radio" name="forma_pagamento" value="pix" <?= $formaSel === 'pix' ? 'checked' : '' ?>>
                <div>
                    <strong>Pix (Aprovação imediata)</strong>
                    <small>Pague instantaneamente via QR Code ou Copia e Cola.</small>
                </div>
            </label>

            <label class="opcao-pgto">
                <input type="radio" name="forma_pagamento" value="cartao" <?= $formaSel === 'cartao' ? 'checked' : '' ?>>
                <div>
                    <strong>Cartão de Crédito</strong>
                    <small>Parcele em até 12x sem juros.</small>
                </div>
            </label>
        </div>

        <div id="box-pix" class="box-pgto" <?= $formaSel !== 'pix' ? 'style="display:none"' : '' ?>>
            <p><strong>Pagamento via Pix:</strong> Ao confirmar o pedido, o pagamento será validado instantaneamente e seu disco entrará em preparação.</p>
            <div class="pix-chave">Chave Pix CNPJ: <strong>12.345.678/0001-90</strong> · Loja-Vinil LTDA</div>
        </div>

        <div id="box-cartao" class="box-pgto" <?= $formaSel !== 'cartao' ? 'style="display:none"' : '' ?>>
            <div class="grade-2">
                <div class="campo">
                    <label for="numero_cartao">Número do cartão</label>
                    <input type="text" id="numero_cartao" name="numero_cartao" maxlength="19" placeholder="0000 0000 0000 0000" value="<?= e($old['numero_cartao'] ?? '') ?>">
                </div>
                <div class="campo">
                    <label for="nome_cartao">Nome impresso no cartão</label>
                    <input type="text" id="nome_cartao" name="nome_cartao" placeholder="COMO NO CARTÃO" value="<?= e($old['nome_cartao'] ?? '') ?>">
                </div>
                <div class="campo">
                    <label for="validade_cartao">Validade (MM/AA)</label>
                    <input type="text" id="validade_cartao" name="validade_cartao" maxlength="5" placeholder="12/30" value="<?= e($old['validade_cartao'] ?? '') ?>">
                </div>
                <div class="campo">
                    <label for="cvv_cartao">CVV</label>
                    <input type="text" id="cvv_cartao" name="cvv_cartao" maxlength="4" placeholder="123" value="<?= e($old['cvv_cartao'] ?? '') ?>">
                </div>
            </div>
            <div class="campo">
                <label for="parcelas">Parcelamento</label>
                <select id="parcelas" name="parcelas">
                    <?php for ($p = 1; $p <= 12; $p++): ?>
                        <option value="<?= $p ?>" <?= (int)($old['parcelas'] ?? 1) === $p ? 'selected' : '' ?>>
                            <?= $p ?>x de <?= money($total / $p) ?> sem juros
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>

        <button class="btn bloco" type="submit" style="margin-top:16px">Confirmar e pagar <?= money($total) ?></button>
    </form>

    <aside class="painel resumo-carrinho">
        <h2>Itens do pedido</h2>
        <?php foreach ($itens as $it): ?>
            <div class="linha-resumo">
                <span><?= (int)$it['quantidade'] ?>x <?= e($it['nome']) ?> <small>(<?= e($it['variacao']) ?>)</small></span>
                <span><?= money($it['subtotal']) ?></span>
            </div>
        <?php endforeach; ?>
        <div class="linha-resumo total"><span>Total a pagar</span><strong><?= money($total) ?></strong></div>
    </aside>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
