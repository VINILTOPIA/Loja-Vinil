<?php require __DIR__ . '/partials/header.php'; ?>
<div class="topo-pagina">
    <h1>Fornecedores & Entradas de Estoque</h1>
    <div class="acoes">
        <a class="btn claro" href="<?= rota('admin_gestao_produtos') ?>">Gerenciar discos</a>
        <a class="btn claro" href="<?= rota('admin') ?>">← Voltar ao painel</a>
    </div>
</div>

<?php if ($erro): ?><div class="alerta erro" role="alert"><?= e($erro) ?></div><?php endif; ?>

<section class="painel" style="margin-bottom:20px;border-left:4px solid var(--destaque)">
    <h2>Registrar entrada de estoque (Recebimento de Fornecedor)</h2>
    <p class="sub" style="margin-bottom:14px">Lance a chegada de lotes de discos enviados por um fornecedor. A quantidade será somada automaticamente ao estoque do produto e registrada no extrato.</p>
    <form method="post" action="<?= rota('admin_fornecedor_entrada') ?>">
        <?= csrf_field() ?>
        <div class="grade-2">
            <div class="campo">
                <label for="ent_fornecedor_id">Fornecedor / Distribuidora</label>
                <select id="ent_fornecedor_id" name="fornecedor_id" required>
                    <option value="">Selecione o fornecedor…</option>
                    <?php foreach ($fornecedores as $f): if (!$f['ativo']) continue; ?>
                        <option value="<?= (int)$f['id'] ?>" <?= (int)($oldEntrada['fornecedor_id'] ?? 0) === (int)$f['id'] ? 'selected' : '' ?>>
                            <?= e($f['nome']) ?><?= !empty($f['uf']) ? ' (' . e($f['uf']) . ')' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="campo">
                <label for="ent_variacao_id">Disco & Edição recebida</label>
                <select id="ent_variacao_id" name="variacao_id" required>
                    <option value="">Selecione o disco…</option>
                    <?php foreach ($variacoes as $v): ?>
                        <option value="<?= (int)$v['id'] ?>" <?= (int)($oldEntrada['variacao_id'] ?? 0) === (int)$v['id'] ? 'selected' : '' ?>>
                            <?= e($v['produto_nome']) ?> — <?= e($v['artista']) ?> (<?= e($v['variacao']) ?> · Atual: <?= (int)$v['estoque'] ?> un.)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="campo">
                <label for="ent_quantidade">Quantidade recebida (unidades)</label>
                <input type="number" id="ent_quantidade" name="quantidade" min="1" required placeholder="Ex.: 10" value="<?= e($oldEntrada['quantidade'] ?? '') ?>">
            </div>
            <div class="campo">
                <label for="ent_custo">Custo unitário de compra (R$) <small>(opcional)</small></label>
                <input type="text" id="ent_custo" name="custo_unitario" inputmode="decimal" placeholder="Ex.: 65,00" value="<?= e($oldEntrada['custo_unitario'] ?? '') ?>">
            </div>
            <div class="campo">
                <label for="ent_nota">Número da Nota Fiscal / Lote <small>(opcional)</small></label>
                <input type="text" id="ent_nota" name="numero_nota" maxlength="40" placeholder="Ex.: NF-00921" value="<?= e($oldEntrada['numero_nota'] ?? '') ?>">
            </div>
            <div class="campo">
                <label for="ent_obs">Observação <small>(opcional)</small></label>
                <input type="text" id="ent_obs" name="observacao" maxlength="255" placeholder="Ex.: Reposição prensagem 180g" value="<?= e($oldEntrada['observacao'] ?? '') ?>">
            </div>
        </div>
        <button class="btn" type="submit">+ Lançar entrada no estoque</button>
    </form>
</section>

<section class="painel" style="margin-bottom:20px">
    <h2>Histórico de entradas de fornecedores</h2>
    <?php if (!$entradas): ?><p class="sub">Nenhuma entrada de fornecedor lançada ainda.</p><?php else: ?>
    <div class="tabela-wrap">
        <table>
            <thead>
                <tr>
                    <th>Entrada</th>
                    <th>Data</th>
                    <th>Fornecedor</th>
                    <th>Disco / Edição</th>
                    <th>Nota / Obs.</th>
                    <th class="num">Qtd. Entrada</th>
                    <th class="num">Custo Unit.</th>
                    <th class="num">Total Lote</th>
                    <th class="num">Estoque Atual</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($entradas as $ent): ?>
                <tr>
                    <td>#<?= (int)$ent['id'] ?></td>
                    <td><?= e(date('d/m/Y H:i', strtotime($ent['data_entrada']))) ?></td>
                    <td><strong><?= e($ent['fornecedor_nome']) ?></strong></td>
                    <td>
                        <strong><?= e($ent['produto_nome']) ?></strong>
                        <small style="display:block;color:var(--texto-2)"><?= e($ent['artista']) ?> · <?= e($ent['variacao']) ?></small>
                    </td>
                    <td>
                        <?= e($ent['numero_nota'] ?: '—') ?>
                        <?php if (!empty($ent['observacao'])): ?><small style="display:block;color:var(--texto-2)"><?= e($ent['observacao']) ?></small><?php endif; ?>
                    </td>
                    <td class="num" style="color:var(--ok);font-weight:700">+<?= (int)$ent['quantidade'] ?> un.</td>
                    <td class="num"><?= money($ent['custo_unitario']) ?></td>
                    <td class="num"><strong><?= money($ent['valor_total']) ?></strong></td>
                    <td class="num"><?= (int)$ent['estoque_atual'] ?> un.</td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</section>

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
            <thead>
                <tr>
                    <th>Fornecedor</th>
                    <th>Contato</th>
                    <th>Localização (ViaCEP)</th>
                    <th class="num">Discos Vinc.</th>
                    <th class="num">Unid. Fornecidas</th>
                    <th class="num">Total Comprado</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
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
                    <td class="num"><strong><?= (int)$f['total_unidades_fornecidas'] ?> un.</strong></td>
                    <td class="num"><?= money($f['valor_total_fornecido']) ?></td>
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
