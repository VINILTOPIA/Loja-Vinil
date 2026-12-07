<?php
class VendaModel {
    public function __construct(private PDO $pdo) {}

    public function criarPedido(int $usuarioId, string $cpf, string $formaPagamento, int $parcelas, array $itensCarrinho): int {
        $this->pdo->beginTransaction();
        try {
            $total = 0.0;
            $linhas = [];

            foreach ($itensCarrinho as $variacaoId => $qtd) {
                $s = $this->pdo->prepare("SELECT v.id, v.preco, p.nome, COALESCE(e.quantidade, 0) AS estoque
                                          FROM variacao v
                                          JOIN produto p ON p.id = v.produto_id
                                          LEFT JOIN estoque e ON e.variacao_id = v.id
                                          WHERE v.id = ? AND p.ativo = 1 AND p.tipo = 'vinil' FOR UPDATE");
                $s->execute([$variacaoId]);
                $v = $s->fetch();
                if (!$v || (int)$v['estoque'] < $qtd) {
                    throw new RuntimeException('Estoque insuficiente para "' . ($v['nome'] ?? 'disco') . '".');
                }
                $sub = (float)$v['preco'] * $qtd;
                $total += $sub;
                $linhas[] = [
                    'variacao_id' => (int)$v['id'],
                    'quantidade'  => $qtd,
                    'preco'       => (float)$v['preco'],
                ];
            }

            $sVenda = $this->pdo->prepare("INSERT INTO venda
                (usuario_id, cpf_comprador, data, status, forma_pagamento, parcelas, status_pedido, status_pagamento, valor_total)
                VALUES (?, ?, CURDATE(), 'finalizada', ?, ?, 'novo', 'pago', ?)");
            $sVenda->execute([$usuarioId, $cpf, $formaPagamento, $parcelas, $total]);
            $vendaId = (int)$this->pdo->lastInsertId();

            $sItem = $this->pdo->prepare("INSERT INTO venda_item (venda_id, variacao_id, quantidade, preco_unitario) VALUES (?, ?, ?, ?)");
            $sEst  = $this->pdo->prepare("UPDATE estoque SET quantidade = quantidade - ? WHERE variacao_id = ?");
            $sMov  = $this->pdo->prepare("INSERT INTO movimento_estoque (variacao_id, tipo, quantidade, origem, origem_id) VALUES (?, 'saida', ?, 'venda', ?)");

            foreach ($linhas as $l) {
                $sItem->execute([$vendaId, $l['variacao_id'], $l['quantidade'], $l['preco']]);
                $sEst->execute([$l['quantidade'], $l['variacao_id']]);
                $sMov->execute([$l['variacao_id'], $l['quantidade'], $vendaId]);
            }

            $this->pdo->prepare("UPDATE usuario SET cpf = ? WHERE id = ? AND (cpf IS NULL OR cpf = '')")
                ->execute([$cpf, $usuarioId]);

            $this->pdo->commit();
            return $vendaId;
        } catch (Throwable $t) {
            $this->pdo->rollBack();
            throw $t;
        }
    }

    public function listarPorUsuario(int $usuarioId): array {
        $s = $this->pdo->prepare("SELECT * FROM venda WHERE usuario_id = ? ORDER BY id DESC");
        $s->execute([$usuarioId]);
        $pedidos = $s->fetchAll();
        if (!$pedidos) return [];

        $ids = array_column($pedidos, 'id');
        $in = implode(',', array_fill(0, count($ids), '?'));
        $si = $this->pdo->prepare("SELECT vi.venda_id, vi.quantidade, vi.preco_unitario, p.nome, p.foto, v.descricao AS variacao
                                   FROM venda_item vi
                                   JOIN variacao v ON v.id = vi.variacao_id
                                   JOIN produto p ON p.id = v.produto_id
                                   WHERE vi.venda_id IN ($in)");
        $si->execute($ids);
        $porVenda = [];
        foreach ($si->fetchAll() as $it) {
            $porVenda[$it['venda_id']][] = $it;
        }
        foreach ($pedidos as &$ped) {
            $ped['itens'] = $porVenda[$ped['id']] ?? [];
        }
        return $pedidos;
    }
}
