<?php
class AdminModel {
    public function __construct(private PDO $pdo) {}

    public function resumo(): array {
        $r = $this->pdo->query("SELECT COUNT(*) AS vendas, COALESCE(SUM(valor_total),0) AS receita
                                FROM venda WHERE status = 'finalizada' AND status_pagamento = 'pago' AND status_pedido <> 'cancelado'")->fetch();
        $r['itens'] = (int)$this->pdo->query("SELECT COALESCE(SUM(vi.quantidade),0) FROM venda_item vi
                                              JOIN venda v ON v.id = vi.venda_id
                                              JOIN variacao va ON va.id = vi.variacao_id
                                              JOIN produto p ON p.id = va.produto_id
                                              WHERE v.status = 'finalizada' AND v.status_pagamento = 'pago' AND v.status_pedido <> 'cancelado' AND p.tipo = 'vinil'")->fetchColumn();
        return $r;
    }

    public function balancoFinanceiro(): array {
        $receitaPaga = (float)$this->pdo->query("SELECT COALESCE(SUM(valor_total),0) FROM venda WHERE status_pagamento = 'pago' AND status_pedido <> 'cancelado'")->fetchColumn();
        $receitaPendente = (float)$this->pdo->query("SELECT COALESCE(SUM(valor_total),0) FROM venda WHERE status_pagamento = 'pendente' AND status_pedido <> 'cancelado'")->fetchColumn();
        $receitaReembolsada = (float)$this->pdo->query("SELECT COALESCE(SUM(valor_total),0) FROM venda WHERE status_pagamento = 'reembolsado' OR status_pedido = 'cancelado'")->fetchColumn();
        $receitaMesAtual = (float)$this->pdo->query("SELECT COALESCE(SUM(valor_total),0) FROM venda WHERE status_pagamento = 'pago' AND status_pedido <> 'cancelado' AND DATE_FORMAT(data, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')")->fetchColumn();
        $vendasPagas = (int)$this->pdo->query("SELECT COUNT(*) FROM venda WHERE status_pagamento = 'pago' AND status_pedido <> 'cancelado'")->fetchColumn();
        $ticketMedio = $vendasPagas > 0 ? ($receitaPaga / $vendasPagas) : 0.0;
        $valorEstoque = (float)$this->pdo->query("SELECT COALESCE(SUM(e.quantidade * va.preco),0)
                                                  FROM estoque e
                                                  JOIN variacao va ON va.id = e.variacao_id
                                                  JOIN produto p ON p.id = va.produto_id
                                                  WHERE p.ativo = 1 AND p.tipo = 'vinil'")->fetchColumn();
        $custoEntradas = (float)$this->pdo->query("SELECT COALESCE(SUM(custo_total),0) FROM entrada_fornecedor")->fetchColumn();
        return [
            'receita_paga' => $receitaPaga,
            'receita_pendente' => $receitaPendente,
            'receita_reembolsada' => $receitaReembolsada,
            'receita_mes_atual' => $receitaMesAtual,
            'ticket_medio' => $ticketMedio,
            'valor_estoque' => $valorEstoque,
            'custo_entradas' => $custoEntradas,
            'vendas_pagas' => $vendasPagas,
        ];
    }

    public function inventarioCompleto(): array {
        return $this->pdo->query("SELECT p.id, p.nome, p.descricao AS artista, p.marca, p.ano_lancamento, p.ativo,
                                         c.nome AS categoria, f.nome AS fornecedor, va.descricao AS variacao, va.preco,
                                         COALESCE(e.quantidade, 0) AS estoque, COALESCE(e.minimo, 0) AS minimo,
                                         (COALESCE(e.quantidade, 0) * va.preco) AS valor_total_estoque
                                  FROM produto p
                                  JOIN categoria c ON c.id = p.categoria_id
                                  LEFT JOIN fornecedor f ON f.id = p.fornecedor_id
                                  JOIN variacao va ON va.produto_id = p.id
                                  LEFT JOIN estoque e ON e.variacao_id = va.id
                                  WHERE p.tipo = 'vinil'
                                  ORDER BY p.ativo DESC, c.nome, p.nome, FIELD(va.descricao, 'Novo', 'Especial', 'Seminovo', 'Usado'), va.id")->fetchAll();
    }

    public function ultimasVendas(int $n = 12): array {
        return $this->pdo->query("SELECT v.id, v.data, v.valor_total, v.forma_pagamento, v.parcelas,
                                         v.status_pedido, v.status_pagamento, v.cpf_comprador, v.cep_entrega, v.endereco_entrega, u.nome AS cliente
                                  FROM venda v JOIN usuario u ON u.id = v.usuario_id
                                  ORDER BY v.id DESC LIMIT " . (int)$n)->fetchAll();
    }

    public function atualizarStatusPedido(int $id, string $statusPedido, string $statusPagamento): void {
        $this->pdo->prepare('UPDATE venda SET status_pedido = ?, status_pagamento = ? WHERE id = ?')
            ->execute([$statusPedido, $statusPagamento, $id]);
    }

    public function estoqueBaixo(): array {
        return $this->pdo->query("SELECT p.nome, va.descricao AS variacao, e.quantidade, e.minimo
                                  FROM estoque e JOIN variacao va ON va.id = e.variacao_id
                                  JOIN produto p ON p.id = va.produto_id
                                  WHERE p.ativo = 1 AND p.tipo = 'vinil' AND e.quantidade <= e.minimo
                                  ORDER BY e.quantidade, p.nome LIMIT 10")->fetchAll();
    }

    public function movimentacoes(int $n = 10): array {
        return $this->pdo->query("SELECT m.data, m.tipo, m.quantidade, m.custo_unitario, m.origem, m.origem_id, m.observacao,
                                         p.nome, va.descricao AS variacao, f.nome AS fornecedor
                                  FROM movimento_estoque m
                                  JOIN variacao va ON va.id = m.variacao_id
                                  JOIN produto p ON p.id = va.produto_id
                                  LEFT JOIN fornecedor f ON f.id = m.fornecedor_id
                                  WHERE p.tipo = 'vinil'
                                  ORDER BY m.id DESC LIMIT " . (int)$n)->fetchAll();
    }

    public function maisVendidos(int $n = 5): array {
        return $this->pdo->query("SELECT p.nome, SUM(vi.quantidade) AS qtd, SUM(vi.quantidade * vi.preco_unitario) AS total
                                  FROM venda_item vi
                                  JOIN venda v ON v.id = vi.venda_id AND v.status_pedido <> 'cancelado'
                                  JOIN variacao va ON va.id = vi.variacao_id
                                  JOIN produto p ON p.id = va.produto_id AND p.tipo = 'vinil'
                                  GROUP BY p.id ORDER BY qtd DESC LIMIT " . (int)$n)->fetchAll();
    }

    public function receitaMensal(): array {
        $linhas = $this->pdo->query("SELECT DATE_FORMAT(data, '%Y-%m') AS mes, SUM(valor_total) AS total
                                     FROM venda WHERE status = 'finalizada' AND status_pagamento = 'pago' AND status_pedido <> 'cancelado'
                                     AND data >= DATE_SUB(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL 5 MONTH)
                                     GROUP BY mes")->fetchAll();
        $por = array_column($linhas, 'total', 'mes');
        $nomes = ['01'=>'Jan','02'=>'Fev','03'=>'Mar','04'=>'Abr','05'=>'Mai','06'=>'Jun','07'=>'Jul','08'=>'Ago','09'=>'Set','10'=>'Out','11'=>'Nov','12'=>'Dez'];
        $r = ['labels' => [], 'valores' => []];
        for ($i = 5; $i >= 0; $i--) {
            $t = strtotime("first day of -$i month");
            $r['labels'][] = $nomes[date('m', $t)] . '/' . date('y', $t);
            $r['valores'][] = round((float)($por[date('Y-m', $t)] ?? 0), 2);
        }
        return $r;
    }

    public function estoquePorCategoria(): array {
        $linhas = $this->pdo->query("SELECT c.nome, COALESCE(SUM(e.quantidade), 0) AS qtd
                                     FROM categoria c
                                     LEFT JOIN produto p ON p.categoria_id = c.id AND p.ativo = 1 AND p.tipo = 'vinil'
                                     LEFT JOIN variacao va ON va.produto_id = p.id
                                     LEFT JOIN estoque e ON e.variacao_id = va.id
                                     WHERE c.ativo = 1
                                     GROUP BY c.id ORDER BY qtd DESC")->fetchAll();
        return ['labels' => array_column($linhas, 'nome'), 'valores' => array_map('intval', array_column($linhas, 'qtd'))];
    }

    public function pagamentosPorTipo(): array {
        $linhas = $this->pdo->query("SELECT COALESCE(forma_pagamento, 'outro') AS fp, COUNT(*) AS n
                                     FROM venda WHERE status_pedido <> 'cancelado' GROUP BY fp")->fetchAll();
        $por = array_column($linhas, 'n', 'fp');
        return [
            'labels' => ['Pix', 'Cartão', 'Boleto'],
            'valores' => [(int)($por['pix'] ?? 0), (int)($por['cartao'] ?? 0), (int)($por['boleto'] ?? 0)]
        ];
    }

    public function totais(): array {
        return [
            'produtos' => (int)$this->pdo->query("SELECT COUNT(*) FROM produto WHERE ativo = 1 AND tipo = 'vinil'")->fetchColumn(),
            'unidades' => (int)$this->pdo->query("SELECT COALESCE(SUM(e.quantidade),0) FROM estoque e
                                                  JOIN variacao va ON va.id = e.variacao_id
                                                  JOIN produto p ON p.id = va.produto_id WHERE p.ativo = 1 AND p.tipo = 'vinil'")->fetchColumn(),
        ];
    }

    // --- Categorias ---
    public function listarTodasCategorias(): array {
        return $this->pdo->query("SELECT c.id, c.nome, c.ativo,
                                         (SELECT COUNT(*) FROM produto p WHERE p.categoria_id = c.id AND p.tipo = 'vinil') AS total_discos
                                  FROM categoria c ORDER BY c.ativo DESC, c.nome")->fetchAll();
    }

    public function categoriaExiste(string $nome): bool {
        $s = $this->pdo->prepare("SELECT COUNT(*) FROM categoria WHERE LOWER(nome) = LOWER(?)");
        $s->execute([$nome]);
        return (int)$s->fetchColumn() > 0;
    }

    public function criarCategoria(string $nome): int {
        $s = $this->pdo->prepare("INSERT INTO categoria (nome, ativo) VALUES (?, 1)");
        $s->execute([$nome]);
        return (int)$this->pdo->lastInsertId();
    }

    public function alterarStatusCategoria(int $id, bool $ativo): void {
        $this->pdo->prepare("UPDATE categoria SET ativo = ? WHERE id = ?")->execute([(int)$ativo, $id]);
    }

    // --- Fornecedores ---
    public function listarFornecedores(): array {
        return $this->pdo->query("SELECT f.*,
                                         (SELECT COUNT(*) FROM produto p WHERE p.fornecedor_id = f.id AND p.tipo = 'vinil') AS total_discos,
                                         (SELECT COALESCE(SUM(ef.quantidade), 0) FROM entrada_fornecedor ef WHERE ef.fornecedor_id = f.id) AS total_entradas_un,
                                         (SELECT COALESCE(SUM(ef.custo_total), 0) FROM entrada_fornecedor ef WHERE ef.fornecedor_id = f.id) AS total_custo_entradas
                                  FROM fornecedor f ORDER BY f.ativo DESC, f.nome")->fetchAll();
    }

    public function listarFornecedoresAtivos(): array {
        return $this->pdo->query("SELECT id, nome, cnpj, cidade, uf FROM fornecedor WHERE ativo = 1 ORDER BY nome")->fetchAll();
    }

    public function criarFornecedor(array $d): int {
        $s = $this->pdo->prepare("INSERT INTO fornecedor (nome, cnpj, contato, telefone, email, cep, logradouro, numero, bairro, cidade, uf, ativo)
                                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");
        $s->execute([
            $d['nome'], $d['cnpj'], $d['contato'], $d['telefone'], $d['email'],
            $d['cep'], $d['logradouro'], $d['numero'], $d['bairro'], $d['cidade'], $d['uf']
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function alterarStatusFornecedor(int $id, bool $ativo): void {
        $this->pdo->prepare("UPDATE fornecedor SET ativo = ? WHERE id = ?")->execute([(int)$ativo, $id]);
    }

    // --- Entradas de Fornecedores ---
    public function listarVariacoesParaEntrada(): array {
        return $this->pdo->query("SELECT va.id, va.descricao AS variacao, va.preco,
                                         p.id AS produto_id, p.nome AS disco, p.descricao AS artista,
                                         COALESCE(e.quantidade, 0) AS estoque
                                  FROM variacao va
                                  JOIN produto p ON p.id = va.produto_id
                                  LEFT JOIN estoque e ON e.variacao_id = va.id
                                  WHERE p.tipo = 'vinil'
                                  ORDER BY p.nome, FIELD(va.descricao, 'Novo', 'Especial', 'Seminovo', 'Usado'), va.id")->fetchAll();
    }

    public function listarEntradas(int $n = 50): array {
        return $this->pdo->query("SELECT ef.id, ef.fornecedor_id, ef.variacao_id, ef.numero_nota, ef.quantidade,
                                         ef.custo_unitario, ef.custo_total, ef.observacao, ef.data_entrada,
                                         f.nome AS fornecedor, f.cnpj AS fornecedor_cnpj,
                                         p.nome AS disco, p.descricao AS artista,
                                         va.descricao AS variacao, va.preco AS preco_venda
                                  FROM entrada_fornecedor ef
                                  JOIN fornecedor f ON f.id = ef.fornecedor_id
                                  JOIN variacao va ON va.id = ef.variacao_id
                                  JOIN produto p ON p.id = va.produto_id
                                  ORDER BY ef.id DESC LIMIT " . (int)$n)->fetchAll();
    }

    public function registrarEntradaFornecedor(
        int $fornecedorId,
        int $variacaoId,
        int $quantidade,
        float $custoUnitario,
        ?string $numeroNota,
        ?string $observacao
    ): int {
        $this->pdo->beginTransaction();
        try {
            $custoTotal = round($quantidade * $custoUnitario, 2);

            $insEnt = $this->pdo->prepare("INSERT INTO entrada_fornecedor
                (fornecedor_id, variacao_id, numero_nota, quantidade, custo_unitario, custo_total, observacao, data_entrada)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
            $insEnt->execute([$fornecedorId, $variacaoId, $numeroNota, $quantidade, $custoUnitario, $custoTotal, $observacao]);
            $entradaId = (int)$this->pdo->lastInsertId();

            // Atualiza ou cria saldo em estoque
            $this->pdo->prepare("INSERT INTO estoque (variacao_id, quantidade, minimo) VALUES (?, ?, 2)
                                 ON DUPLICATE KEY UPDATE quantidade = quantidade + VALUES(quantidade)")
                ->execute([$variacaoId, $quantidade]);

            // Vincula o fornecedor ao produto caso ainda não tenha fornecedor
            $this->pdo->prepare("UPDATE produto p
                                 JOIN variacao v ON v.produto_id = p.id
                                 SET p.fornecedor_id = COALESCE(p.fornecedor_id, ?)
                                 WHERE v.id = ?")
                ->execute([$fornecedorId, $variacaoId]);

            // Registra movimentação de estoque de entrada
            $this->pdo->prepare("INSERT INTO movimento_estoque
                (variacao_id, fornecedor_id, tipo, quantidade, custo_unitario, origem, origem_id, observacao, data)
                VALUES (?, ?, 'entrada', ?, ?, 'entrada', ?, ?, NOW())")
                ->execute([$variacaoId, $fornecedorId, $quantidade, $custoUnitario, $entradaId, $numeroNota ?: $observacao]);

            $this->pdo->commit();
            return $entradaId;
        } catch (Throwable $t) {
            $this->pdo->rollBack();
            throw $t;
        }
    }
}
