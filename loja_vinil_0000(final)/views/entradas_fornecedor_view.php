<?php require __DIR__ . '/partials/header.php'; ?>
<div class="topo-pagina">
    <h1>Entrada de Fornecedores</h1>
    <div class="acoes">
        <a class="btn claro" href="<?= rota('admin') ?>">← Voltar ao painel</a>
        <a class="btn claro" href="<?= rota('admin_fornecedores') ?>">Gerenciar fornecedores</a>
    </div>
</div>

<?php if ($erro): ?><div class="alerta erro" role="alert"><?= e($erro) ?></div><?php endif; ?>

<section class="painel" style="margin-bottom:20px">
    <h2>Registrar entrada de mercadoria</h2>
    <p class="sub" style="margin-bottom:14px">Adiciona unidades ao estoque da variação selecionada (Novo, Especial, Seminovo ou Usado) e registra o fornecedor e custo.</p>
    <form method="post" action="<?= rota('admin_entrada_salvar') ?>">
        <?= csrf_field() ?>
        <div class="grade-2">
            <div class="campo">
                <label for="fornecedor_id">Fornecedor / Gravadora</label>
                <select id="fornecedor_id" name="fornecedor_id" required>
                    <option value="">Selecione o fornecedor…</option>
                    <?php foreach ($fornecedores as $f): ?>
                        <option value="<?= (int)$f['id'] ?>" <?= (int)($old['fornecedor_id'] ?? 0) === (int)$f['id'] ? 'selected' : '' ?>>
                            <?= e($f['nome']) ?><?= !empty($f['cidade']) ? ' — ' . e($f['cidade']) . '/' . e($f['uf']) : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="campo">
                <label for="variacao_id">Disco & Variação (Condição)</label>
                <select id="variacao_id" name="variacao_id" required>
                    <option value="">Selecione o disco e variação…</option>
                    <?php foreach ($variacoes as $va): ?>
                        <option value="<?= (int)$va['id'] ?>" <?= (int)($old['variacao_id'] ?? 0) === (int)$va['id'] ? 'selected' : '' ?>>
                            <?= e($va['disco']) ?> — <?= e($va['artista']) ?> [<?= e($va['variacao']) ?>] (Estoque atual: <?= (int)$va['estoque'] ?> un.)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="campo">
                <label for="quantidade">Quantidade de entrada (unidades)</label>
                <input type="number" id="quantidade" name="quantidade" min="1" required value="<?= e($old['quantidade'] ?? '5') ?>">
            </div>
            <div class="campo">
                <label for="custo_unitario">Custo unitário do fornecedor (R$)</label>
                <input type="text" id="custo_unitario" name="custo_unitario" inputmode="decimal" required placeholder="85,00" value="<?= e($old['custo_unitario'] ?? '') ?>">
            </div>
            <div class="campo">
                <label for="numero_nota">Número da Nota / Lote <small>(opcional)</small></label>
                <input type="text" id="numero_nota" name="numero_nota" maxlength="60" placeholder="Ex.: NF-00105" value="<?= e($old['numero_nota'] ?? '') ?>">
            </div>
            <div class="campo">
                <label for="observacao">Observação <small>(opcional)</small></label>
                <input type="text" id="observacao" name="observacao" maxlength="255" placeholder="Ex.: Prensagem 180g importada" value="<?= e($old['observacao'] ?? '') ?>">
            </div>
        </div>
        <button class="btn" type="submit">+ Confirmar entrada no estoque</button>
    </form>
</section>

<section class="painel">
    <h2>Histórico de entradas de fornecedores</h2>
    <?php if (!$entradas): ?><p class="sub">Nenhuma entrada registrada ainda.</p><?php else: ?>
    <div class="tabela-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID / Data</th>
                    <th>Fornecedor</th>
                    <th>Disco</th>
                    <th>Variação</th>
                    <th>Nota / Obs.</th>
                    <th class="num">Qtd.</th>
                    <th class="num">Custo Unit.</th>
                    <th class="num">Custo Total</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($entradas as $ent): ?>
                <tr>
                    <td>#<?= (int)$ent['id'] ?><br><small style="color:var(--texto-2)"><?= e(date('d/m/Y H:i', strtotime($ent['data_entrada']))) ?></small></td>
                    <td>
                        <strong><?= e($ent['fornecedor']) ?></strong>
                        <?php if (!empty($ent['fornecedor_cnpj'])): ?><small style="display:block;color:var(--texto-2)"><?= e($ent['fornecedor_cnpj']) ?></small><?php endif; ?>
                    </td>
                    <td><strong><?= e($ent['disco']) ?></strong><small style="display:block;color:var(--texto-2)"><?= e($ent['artista']) ?></small></td>
                    <td><span class="status on"><?= e($ent['variacao']) ?></span></td>
                    <td><?= e($ent['numero_nota'] ?: ($ent['observacao'] ?: '—')) ?></td>
                    <td class="num" style="color:var(--ok);font-weight:700">+<?= (int)$ent['quantidade'] ?></td>
                    <td class="num"><?= money($ent['custo_unitario']) ?></td>
                    <td class="num"><strong><?= money($ent['custo_total']) ?></strong></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
