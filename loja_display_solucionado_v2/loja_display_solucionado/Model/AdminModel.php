<?php
class AdminModel {
    public function __construct(private PDO $pdo) {}

    public function resumo(): array {
        return $this->pdo->query("SELECT COUNT(*) AS vendas, COALESCE(SUM(valor_total), 0) AS receita
                                  FROM venda WHERE status_pagamento = 'pago'")->fetch();
    }

    public function balancoFinanceiro(): array {
        $mesAtual = (float)$this->pdo->query("SELECT COALESCE(SUM(valor_total), 0) FROM venda
                                              WHERE status_pagamento = 'pago' AND DATE_FORMAT(data,'%Y-%m') = DATE_FORMAT(CURDATE(),'%Y-%m')")->fetchColumn();
        $pendente = (float)$this->pdo->query("SELECT COALESCE(SUM(valor_total), 0) FROM venda WHERE status_pagamento = 'pendente'")->fetchColumn();
        $reembolsado = (float)$this->pdo->query("SELECT COALESCE(SUM(valor_total), 0) FROM venda WHERE status_pagamento = 'reembolsado' OR status_pedido = 'cancelado'")->fetchColumn();
        $ticketMedio = (float)$this->pdo->query("SELECT COALESCE(AVG(valor_total), 0) FROM venda WHERE status_pagamento = 'pago'")->fetchColumn();
        $valorEstoque = (float)$this->pdo->query("SELECT COALESCE(SUM(e.quantidade * v.preco), 0)
                                                  FROM estoque e
                                                  JOIN variacao v ON v.id = e.variacao_id
                                                  JOIN produto p ON p.id = v.produto_id
                                                  WHERE p.ativo = 1 AND p.tipo = 'vinil'")->fetchColumn();

        return [
            'receita_mes_atual'   => $mesAtual,
            'receita_pendente'    => $pendente,
            'receita_reembolsada' => $reembolsado,
            'ticket_medio'        => $ticketMedio,
            'valor_estoque'       => $valorEstoque,
        ];
    }

    public function totais(): array {
        return [
            'produtos' => (int)$this->pdo->query("SELECT COUNT(*) FROM produto WHERE ativo = 1 AND tipo = 'vinil'")->fetchColumn(),
            'unidades' => (int)$this->pdo->query("SELECT COALESCE(SUM(e.quantidade), 0) FROM estoque e JOIN variacao v ON v.id = e.variacao_id JOIN produto p ON p.id = v.produto_id WHERE p.ativo = 1 AND p.tipo = 'vinil'")->fetchColumn(),
        ];
    }

    public function estoqueBaixo(): array {
        return $this->pdo->query("SELECT p.nome, v.descricao AS variacao, e.quantidade, e.minimo
                                  FROM estoque e JOIN variacao v ON v.id = e.variacao_id
                                  JOIN produto p ON p.id = v.produto_id
                                  WHERE p.ativo = 1 AND p.tipo = 'vinil' AND e.quantidade <= e.minimo
                                  ORDER BY e.quantidade ASC")->fetchAll();
    }

    public function ultimasVendas(int $lim = 12): array {
        $s = $this->pdo->prepare("SELECT v.id, v.data, v.valor_total, v.cpf_comprador, v.forma_pagamento, v.parcelas,
                                         v.status_pedido, v.status_pagamento, u.nome AS cliente
                                  FROM venda v JOIN usuario u ON u.id = v.usuario_id
                                  ORDER BY v.id DESC LIMIT ?");
        $s->bindValue(1, $lim, PDO::PARAM_INT);
        $s->execute();
        return $s->fetchAll();
    }

    public function atualizarStatusPedido(int $id, string $statusPedido, string $statusPagamento): void {
        $s = $this->pdo->prepare("UPDATE venda SET status_pedido = ?, status_pagamento = ? WHERE id = ?");
        $s->execute([$statusPedido, $statusPagamento, $id]);
    }

    public function movimentacoes(int $lim = 12): array {
        $s = $this->pdo->prepare("SELECT m.tipo, m.quantidade, m.origem, m.origem_id, m.data, p.nome
                                  FROM movimento_estoque m JOIN variacao v ON v.id = m.variacao_id
                                  JOIN produto p ON p.id = v.produto_id
                                  WHERE p.tipo = 'vinil'
                                  ORDER BY m.id DESC LIMIT ?");
        $s->bindValue(1, $lim, PDO::PARAM_INT);
        $s->execute();
        return $s->fetchAll();
    }

    public function receitaMensal(): array {
        $rows = $this->pdo->query("SELECT DATE_FORMAT(data,'%Y-%m') AS ym, SUM(valor_total) AS total
                                   FROM venda WHERE status_pagamento = 'pago' AND data >= DATE_SUB(CURDATE(), INTERVAL 5 MONTH)
                                   GROUP BY ym")->fetchAll(PDO::FETCH_KEY_PAIR);
        $nomes = [1=>'Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'];
        $labels = $valores = [];
        for ($i = 5; $i >= 0; $i--) {
            $t = strtotime("first day of -$i month");
            $labels[]  = $nomes[(int)date('n', $t)] . '/' . date('y', $t);
            $valores[] = (float)($rows[date('Y-m', $t)] ?? 0);
        }
        return ['labels' => $labels, 'valores' => $valores];
    }

    public function estoquePorCategoria(): array {
        $rows = $this->pdo->query("SELECT c.nome, COALESCE(SUM(e.quantidade), 0) AS total
                                   FROM categoria c
                                   LEFT JOIN produto p ON p.categoria_id = c.id AND p.ativo = 1 AND p.tipo = 'vinil'
                                   LEFT JOIN variacao v ON v.produto_id = p.id
                                   LEFT JOIN estoque e ON e.variacao_id = v.id
                                   WHERE c.ativo = 1 GROUP BY c.id ORDER BY total DESC")->fetchAll();
        return ['labels' => array_column($rows, 'nome'),
                'valores' => array_map('intval', array_column($rows, 'total'))];
    }

    public function pagamentosPorTipo(): array {
        $rotulos = ['pix' => 'Pix', 'cartao' => 'Cartão', 'boleto' => 'Boleto'];
        $rows = $this->pdo->query("SELECT forma_pagamento, COUNT(*) AS qtd FROM venda GROUP BY forma_pagamento ORDER BY qtd DESC")->fetchAll();
        return ['labels' => array_map(fn($r) => $rotulos[$r['forma_pagamento']] ?? $r['forma_pagamento'], $rows),
                'valores' => array_map('intval', array_column($rows, 'qtd'))];
    }

    public function maisVendidos(int $lim = 5): array {
        $s = $this->pdo->prepare("SELECT p.nome, SUM(vi.quantidade) AS qtd
                                  FROM venda_item vi JOIN variacao v ON v.id = vi.variacao_id
                                  JOIN produto p ON p.id = v.produto_id
                                  WHERE p.tipo = 'vinil'
                                  GROUP BY p.id ORDER BY qtd DESC LIMIT ?");
        $s->bindValue(1, $lim, PDO::PARAM_INT);
        $s->execute();
        return $s->fetchAll();
    }
}
