<?php
require __DIR__ . '/partials/header.php';
$val = fn(string $k, $padrao = '') => $old[$k] ?? $padrao;
?>
<div class="topo-pagina">
    <div>
        <h1>Fornecedores e Entradas de Estoque</h1>
        <p class="subtitulo-topo">Cadastre distribuidoras/gravadoras (com busca automática via CEP) e registre lotes recebidos no estoque</p>
    </div>
    <div class="acoes">
        <a class="btn claro" href="<?= rota('admin') ?>">← Voltar ao painel</a>
        <a class="btn claro" href="<?= rota('admin_gestao_produtos') ?>">Gerenciar discos</a>
    </div>
</div>

<?php if ($erro): ?><div class="alerta erro" role="alert"><?= e($erro) ?></div><?php endif; ?>

<section class="grade-2">
    <form class="painel" method="post" action="<?= rota('admin_fornecedor_entrada') ?>" data-entrada-form>
        <?= csrf_field() ?>
        <h2>Registrar entrada de mercadoria (Fornecedor)</h2>

        <div class="campo">
            <label for="ent_fornecedor">Fornecedor</label>
            <select id="ent_fornecedor" name="fornecedor_id" required>
                <option value="">Selecione o fornecedor…</option>
                <?php foreach ($fornecedores as $f): ?>
                    <?php if (!(int)$f['ativo']) continue; ?>
                    <option value="<?= (int)$f['id'] ?>" <?= (int)$val('fornecedor_id') === (int)$f['id'] ? 'selected' : '' ?>>
                        <?= e($f['nome']) ?><?= !empty($f['cnpj']) ? ' · ' . e($f['cnpj']) : '' ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="campo">
            <label for="ent_variacao">Disco e edição/condição</label>
            <select id="ent_variacao" name="variacao_id" required>
                <option value="">Selecione o disco / variação…</option>
                <?php foreach ($variacoes as $v): ?>
                    <option value="<?= (int)$v['id'] ?>" <?= (int)$val('variacao_id') === (int)$v['id'] ? 'selected' : '' ?>>
                        [<?= e(condicao_label($v['condicao_disco'] ?? 'novo')) ?>] <?= e($v['produto_nome']) ?> — <?= e($v['artista']) ?> (<?= e($v['variacao']) ?> · Atual: <?= (int)$v['estoque'] ?> un.)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="grade-2">
            <div class="campo">
                <label for="ent_qtd">Quantidade recebida</label>
                <input type="number" id="ent_qtd" name="quantidade" min="1" required value="<?= e($val('quantidade', '10')) ?>" data-ent-qtd>
            </div>
            <div class="campo">
                <label for="ent_custo">Custo unitário (R$)</label>
                <input type="text" id="ent_custo" name="custo_unitario" inputmode="decimal" placeholder="65,00" value="<?= e($val('custo_unitario', '0,00')) ?>" data-ent-custo>
            </div>
            <div class="campo">
                <label for="ent_nota">Nº Nota Fiscal / Lote <small>(opcional)</small></label>
                <input type="text" id="ent_nota" name="numero_nota" maxlength="40" placeholder="Ex.: NF-00912" value="<?= e($val('numero_nota')) ?>">
            </div>
            <div class="campo">
                <label for="ent_obs">Observação <small>(opcional)</small></label>
                <input type="text" id="ent_obs" name="observacao" maxlength="255" placeholder="Ex.: Prensagem 180g importada" value="<?= e($val('observacao')) ?>">
            </div>
        </div>

        <p class="resumo-linha">
            <span>Total estimado do lote:</span>
            <strong data-ent-total>R$ 0,00</strong>
        </p>

        <button class="btn" type="submit">Confirmar entrada no estoque</button>
    </form>

    <form class="painel" method="post" action="<?= rota('admin_fornecedor_salvar') ?>" data-viacep-form>
        <?= csrf_field() ?>
        <h2>Novo fornecedor</h2>
        <div class="grade-2">
            <div class="campo">
                <label for="forn_nome">Nome / Razão social</label>
                <input type="text" id="forn_nome" name="nome" maxlength="120" required placeholder="Ex.: Polysom Discos" value="<?= e($val('nome')) ?>">
            </div>
            <div class="campo">
                <label for="forn_cnpj">CNPJ <small>(opcional)</small></label>
                <input type="text" id="forn_cnpj" name="cnpj" maxlength="20" placeholder="00.000.000/0001-00" value="<?= e($val('cnpj')) ?>">
            </div>
            <div class="campo">
                <label for="forn_contato">Contato comercial</label>
                <input type="text" id="forn_contato" name="contato" maxlength="100" value="<?= e($val('contato')) ?>">
            </div>
            <div class="campo">
                <label for="forn_tel">Telefone / WhatsApp</label>
                <input type="text" id="forn_tel" name="telefone" maxlength="25" placeholder="(21) 99999-9999" value="<?= e($val('telefone')) ?>">
            </div>
            <div class="campo" style="grid-column:1 / -1">
                <label for="forn_email">E-mail</label>
                <input type="email" id="forn_email" name="email" maxlength="120" value="<?= e($val('email')) ?>">
            </div>

            <div class="campo">
                <label for="forn_cep">CEP (ViaCEP)</label>
                <div class="cep-grupo">
                    <input type="text" id="forn_cep" name="cep" maxlength="10" placeholder="00000-000" data-cep-input value="<?= e($val('cep')) ?>">
                    <button class="btn claro pequeno" type="button" data-buscar-cep>Buscar CEP</button>
                </div>
                <small class="cep-status" data-cep-status></small>
            </div>
            <div class="campo">
                <label for="forn_uf">UF</label>
                <input type="text" id="forn_uf" name="uf" maxlength="2" placeholder="RJ" data-cep-uf value="<?= e($val('uf')) ?>">
            </div>
            <div class="campo" style="grid-column:1 / -1">
                <label for="forn_logradouro">Logradouro / Rua</label>
                <input type="text" id="forn_logradouro" name="logradouro" maxlength="160" data-cep-logradouro value="<?= e($val('logradouro')) ?>">
            </div>
            <div class="campo">
                <label for="forn_numero">Número</label>
                <input type="text" id="forn_numero" name="numero" maxlength="20" value="<?= e($val('numero')) ?>">
            </div>
            <div class="campo">
                <label for="forn_bairro">Bairro</label>
                <input type="text" id="forn_bairro" name="bairro" maxlength="100" data-cep-bairro value="<?= e($val('bairro')) ?>">
            </div>
            <div class="campo" style="grid-column:1 / -1">
                <label for="forn_cidade">Cidade</label>
                <input type="text" id="forn_cidade" name="cidade" maxlength="100" data-cep-cidade value="<?= e($val('cidade')) ?>">
            </div>
        </div>
        <button class="btn" type="submit">Cadastrar fornecedor</button>
    </form>
</section>

<section class="painel tabela-wrap">
    <h2>Histórico de entradas de mercadoria por fornecedor</h2>
    <table>
        <thead>
            <tr>
                <th>ID / Data</th><th>Fornecedor</th><th>Nota</th><th>Disco / Condição / Variação</th>
                <th>Qtd.</th><th>Custo un.</th><th>Total</th><th>Estoque atual</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($entradas as $ent): ?>
            <tr>
                <td>#<?= (int)$ent['id'] ?><br><small><?= e($ent['data_entrada']) ?></small></td>
                <td><strong><?= e($ent['fornecedor_nome']) ?></strong></td>
                <td><?= e($ent['numero_nota'] ?? '—') ?></td>
                <td>
                    <strong><?= e($ent['produto_nome']) ?></strong>
                    <br><small><?= e(condicao_label($ent['condicao_disco'] ?? 'novo')) ?> · <?= e($ent['artista']) ?> · <?= e($ent['variacao']) ?></small>
                </td>
                <td><strong>+<?= (int)$ent['quantidade'] ?></strong></td>
                <td><?= money($ent['custo_unitario']) ?></td>
                <td><?= money($ent['valor_total']) ?></td>
                <td><?= (int)$ent['estoque_atual'] ?> un.</td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$entradas): ?>
            <tr><td colspan="8">Nenhuma entrada de mercadoria registrada ainda.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>

<section class="painel tabela-wrap">
    <h2>Fornecedores cadastrados</h2>
    <table>
        <thead>
            <tr>
                <th>Fornecedor</th><th>CNPJ / Contato</th><th>Cidade / UF</th>
                <th>Unid. fornecidas</th><th>Valor total</th><th>Status</th><th>Ação</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($fornecedores as $f): $ativo = (bool)$f['ativo']; ?>
            <tr class="<?= $ativo ? '' : 'inativo' ?>">
                <td>
                    <strong><?= e($f['nome']) ?></strong>
                    <?php if (!empty($f['logradouro'])): ?>
                        <br><small><?= e($f['logradouro']) ?><?= !empty($f['numero']) ? ', ' . e($f['numero']) : '' ?><?= !empty($f['bairro']) ? ' — ' . e($f['bairro']) : '' ?></small>
                    <?php endif; ?>
                </td>
                <td>
                    <?= e($f['cnpj'] ?? '—') ?>
                    <?php if (!empty($f['contato']) || !empty($f['telefone'])): ?>
                        <br><small><?= e($f['contato'] ?? '') ?> <?= e($f['telefone'] ?? '') ?></small>
                    <?php endif; ?>
                </td>
                <td><?= e(($f['cidade'] ?? '—') . (!empty($f['uf']) ? '/' . $f['uf'] : '')) ?></td>
                <td><?= (int)($f['total_unidades_fornecidas'] ?? 0) ?> un.</td>
                <td><?= money($f['valor_total_fornecido'] ?? 0) ?></td>
                <td><?= $ativo ? 'Ativo' : 'Inativo' ?></td>
                <td>
                    <form method="post" action="<?= rota('admin_fornecedor_status') ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$f['id'] ?>">
                        <input type="hidden" name="ativo" value="<?= $ativo ? '0' : '1' ?>">
                        <button class="btn claro pequeno" type="submit"><?= $ativo ? 'Desativar' : 'Ativar' ?></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$fornecedores): ?>
            <tr><td colspan="7">Nenhum fornecedor cadastrado.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
