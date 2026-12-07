<?php
class VendaModel {
    public function __construct(private PDO $pdo) {}

    public function criarPedido(int $usuarioId, string $cpf, string $formaPagamento, int $parcelas, array $itens): int {
        $this->pdo->beginTransaction();
        try {
            $total = 0.0;
            $itensValidados = [];

            foreach ($itens as $variacaoId => $qtd) {
                $s = $this->pdo->prepare('SELECT v.id, v.preco, p.nome, p.ativo, COALESCE(e.quantidade, 0) AS estoque
                                          FROM variacao v
                                          JOIN produto p ON p.id = v.produto_id
                                          LEFT JOIN estoque e ON e.variacao_id = v.id
                                          WHERE v.id = ? FOR UPDATE');
                $s->execute([(int)$variacaoId]);
                $v = $s->fetch();
                if (!$v || !$v['ativo']) {
                    throw new RuntimeException('Um dos discos selecionados não está mais disponível.');
                }
                if ((int)$v['estoque'] < (int)$qtd) {
                    throw new RuntimeException("Estoque insuficiente para {$v['nome']} (disponível: {$v['estoque']}).");
                }
                $subtotal = (float)$v['preco'] * (int)$qtd;
                $total += $subtotal;
                $itensValidados[] = [
                    'variacao_id' => (int)$v['id'],
                    'quantidade' => (int)$qtd,
                    'preco_unitario' => (float)$v['preco'],
                ];
            }

            // Atualiza CPF do cliente se informado
            if ($cpf !== '') {
                $this->pdo->prepare('UPDATE usuario SET cpf = ? WHERE id = ?')->execute([$cpf, $usuarioId]);
            }

            // Pix e Cartão aprovam imediatamente; Boleto fica pendente
            $statusPag = in_array($formaPagamento, ['pix', 'cartao'], true) ? 'pago' : 'pendente';

            $sVenda = $this->pdo->prepare("INSERT INTO venda (usuario_id, cpf_comprador, data, status, forma_pagamento, parcelas, status_pedido, status_pagamento, valor_total)
                                           VALUES (?, ?, CURDATE(), 'finalizada', ?, ?, 'novo', ?, ?)");
            $sVenda->execute([$usuarioId, $cpf, $formaPagamento, $parcelas, $statusPag, $total]);
            $vendaId = (int)$this->pdo->lastInsertId();

            $sItem = $this->pdo->prepare('INSERT INTO venda_item (venda_id, variacao_id, quantidade, preco_unitario) VALUES (?, ?, ?, ?)');
            $sEst = $this->pdo->prepare('UPDATE estoque SET quantidade = quantidade - ? WHERE variacao_id = ?');
            $sMov = $this->pdo->prepare("INSERT INTO movimento_estoque (variacao_id, tipo, quantidade, origem, origem_id) VALUES (?, 'saida', ?, 'venda', ?)");

            foreach ($itensValidados as $it) {
                $sItem->execute([$vendaId, $it['variacao_id'], $it['quantidade'], $it['preco_unitario']]);
                $sEst->execute([$it['quantidade'], $it['variacao_id']]);
                $sMov->execute([$it['variacao_id'], $it['quantidade'], $vendaId]);
            }

            $this->pdo->commit();
            return $vendaId;
        } catch (Throwable $t) {
            $this->pdo->rollBack();
            throw $t;
        }
    }

    public function listarPorUsuario(int $usuarioId): array {
        $s = $this->pdo->prepare('SELECT * FROM venda WHERE usuario_id = ? ORDER BY id DESC');
        $s->execute([$usuarioId]);
        $vendas = $s->fetchAll();
        foreach ($vendas as &$v) {
            $si = $this->pdo->prepare('SELECT vi.quantidade, vi.preco_unitario, p.nome, p.ano_lancamento, va.descricao AS variacao, p.foto
                                       FROM venda_item vi
                                       JOIN variacao va ON va.id = vi.variacao_id
                                       JOIN produto p ON p.id = va.produto_id
                                       WHERE vi.venda_id = ?');
            $si->execute([$v['id']]);
            $v['itens'] = $si->fetchAll();
        }
        return $vendas;
    }
}
