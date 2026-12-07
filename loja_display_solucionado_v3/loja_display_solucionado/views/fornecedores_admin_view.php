<?php require __DIR__ . '/partials/header.php'; ?>
<div class="topo-pagina">
    <h1>Fornecedores & Gravadoras</h1>
    <a class="btn claro" href="<?= rota('admin') ?>">← Voltar ao painel</a>
</div>

<?php if ($erro): ?><div class="alerta erro" role="alert"><?= e($erro) ?></div><?php endif; ?>

<section class="painel" style="margin-bottom:20px">
    <h2>Cadastrar novo fornecedor</h2>
    <p class="sub" style="margin-bottom:14px">Informe o CEP para preencher automaticamente o endereço via API ViaCEP.</p>
    <form method="post" action="<?= rota('admin_fornecedor_salvar') ?>">
        <?= csrf_field() ?>
        <div class="grade-2">
            <div class="campo">
                <label for="nome">Razão Social / Nome do Fornecedor</label>
                <input type="text" id="nome" name="nome" maxlength="120" required placeholder="Ex.: Polysom Prensagens LTDA" value="<?= e($old['nome'] ?? '') ?>">
            </div>
            <div class="campo">
                <label for="cnpj">CNPJ <small>(opcional)</small></label>
                <input type="text" id="cnpj" name="cnpj" maxlength="20" placeholder="00.000.000/0001-00" value="<?= e($old['cnpj'] ?? '') ?>">
            </div>
            <div class="campo">
                <label for="contato">Pessoa de contato <small>(opcional)</small></label>
                <input type="text" id="contato" name="contato" maxlength="100" placeholder="Ex.: Carlos Mendes" value="<?= e($old['contato'] ?? '') ?>">
            </div>
            <div class="campo">
                <label for="telefone">Telefone / WhatsApp <small>(opcional)</small></label>
                <input type="text" id="telefone" name="telefone" maxlength="25" placeholder="(21) 99999-0000" value="<?= e($old['telefone'] ?? '') ?>">
            </div>
            <div class="campo">
                <label for="email">E-mail comercial <small>(opcional)</small></label>
                <input type="email" id="email" name="email" maxlength="120" placeholder="contato@fornecedor.com.br" value="<?= e($old['email'] ?? '') ?>">
            </div>
            <div class="campo">
                <label for="cep">CEP <small>(busca automática ViaCEP)</small></label>
                <div style="display:flex;gap:8px">
                    <input type="text" id="cep" name="cep" maxlength="9" placeholder="00000-000" data-viacep value="<?= e($old['cep'] ?? '') ?>">
                    <button class="btn claro pequeno" type="button" data-btn-cep>Buscar CEP</button>
                </div>
                <small id="cep-status" style="color:var(--destaque)"></small>
            </div>
            <div class="campo">
                <label for="logradouro">Logradouro / Rua</label>
                <input type="text" id="logradouro" name="logradouro" maxlength="160" value="<?= e($old['logradouro'] ?? '') ?>">
            </div>
            <div class="campo">
                <label for="numero">Número</label>
                <input type="text" id="numero" name="numero" maxlength="20" value="<?= e($old['numero'] ?? '') ?>">
            </div>
            <div class="campo">
                <label for="bairro">Bairro</label>
                <input type="text" id="bairro" name="bairro" maxlength="100" value="<?= e($old['bairro'] ?? '') ?>">
            </div>
            <div class="grade-2">
                <div class="campo">
                    <label for="cidade">Cidade</label>
                    <input type="text" id="cidade" name="cidade" maxlength="100" value="<?= e($old['cidade'] ?? '') ?>">
                </div>
                <div class="campo">
                    <label for="uf">UF</label>
                    <input type="text" id="uf" name="uf" maxlength="2" placeholder="RJ" value="<?= e($old['uf'] ?? '') ?>">
                </div>
            </div>
        </div>
        <button class="btn" type="submit">+ Cadastrar fornecedor</button>
    </form>
</section>

<section class="painel">
    <h2>Fornecedores cadastrados</h2>
    <?php if (!$fornecedores): ?><p class="sub">Nenhum fornecedor cadastrado ainda.</p><?php else: ?>
    <div class="tabela-wrap">
        <table>
            <thead><tr><th>Fornecedor</th><th>Contato</th><th>Localização (ViaCEP)</th><th class="num">Discos</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($fornecedores as $f): ?>
                <tr>
                    <td>
                        <strong><?= e($f['nome']) ?></strong>
                        <?php if (!empty($f['cnpj'])): ?><small style="display:block;color:var(--texto-2)">CNPJ: <?= e($f['cnpj']) ?></small><?php endif; ?>
                    </td>
                    <td>
                        <?= e($f['contato'] ?: '—') ?>
                        <small style="display:block;color:var(--texto-2)"><?= e($f['telefone'] ?: '') ?> <?= !empty($f['email']) ? '· ' . e($f['email']) : '' ?></small>
                    </td>
                    <td>
                        <?= e(($f['logradouro'] ?: '') . (!empty($f['numero']) ? ', ' . $f['numero'] : '')) ?>
                        <small style="display:block;color:var(--texto-2)">
                            <?= e(($f['cidade'] ?: '—') . (!empty($f['uf']) ? '/' . $f['uf'] : '')) ?>
                            <?= !empty($f['cep']) ? ' · CEP ' . e($f['cep']) : '' ?>
                        </small>
                    </td>
                    <td class="num"><?= (int)$f['total_discos'] ?></td>
                    <td><span class="status <?= $f['ativo'] ? 'on' : 'off' ?>"><?= $f['ativo'] ? 'Ativo' : 'Inativo' ?></span></td>
                    <td class="num">
                        <form method="post" action="<?= rota('admin_fornecedor_status') ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int)$f['id'] ?>">
                            <input type="hidden" name="ativo" value="<?= $f['ativo'] ? '0' : '1' ?>">
                            <button class="btn <?= $f['ativo'] ? 'perigo' : 'claro' ?> pequeno" type="submit">
                                <?= $f['ativo'] ? 'Desativar' : 'Ativar' ?>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
