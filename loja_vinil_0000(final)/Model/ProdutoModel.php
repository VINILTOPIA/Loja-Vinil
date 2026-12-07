<?php
class ProdutoModel {
    public function __construct(private PDO $pdo) {}

    public function categorias(): array {
        return $this->pdo->query('SELECT id, nome FROM categoria WHERE ativo = 1 ORDER BY nome')->fetchAll();
    }

    public function fornecedoresAtivos(): array {
        return $this->pdo->query('SELECT id, nome, cidade, uf FROM fornecedor WHERE ativo = 1 ORDER BY nome')->fetchAll();
    }

    public function vitrine(?int $categoriaId = null, string $busca = ''): array {
        $sql = "SELECT p.*, c.nome AS categoria FROM produto p
                JOIN categoria c ON c.id = p.categoria_id
                WHERE p.ativo = 1 AND p.tipo = 'vinil'";
        $args = [];
        if ($categoriaId) { $sql .= ' AND p.categoria_id = ?'; $args[] = $categoriaId; }
        if ($busca !== '') {
            $sql .= ' AND (p.nome LIKE ? OR p.descricao LIKE ? OR p.marca LIKE ? OR CAST(p.ano_lancamento AS CHAR) LIKE ?)';
            $like = '%' . $busca . '%';
            array_push($args, $like, $like, $like, $like);
        }
        $sql .= ' ORDER BY p.nome';
        $s = $this->pdo->prepare($sql);
        $s->execute($args);
        return $this->anexarVariacoes($s->fetchAll());
    }

    public function buscar(int $id): ?array {
        $s = $this->pdo->prepare("SELECT p.*, c.nome AS categoria, f.nome AS fornecedor
                                  FROM produto p
                                  JOIN categoria c ON c.id = p.categoria_id
                                  LEFT JOIN fornecedor f ON f.id = p.fornecedor_id
                                  WHERE p.id = ? AND p.tipo = 'vinil'");
        $s->execute([$id]);
        $p = $s->fetch();
        return $p ? $this->anexarVariacoes([$p])[0] : null;
    }

    public function buscarVariacao(int $variacaoId): ?array {
        $s = $this->pdo->prepare("SELECT v.id, v.produto_id, v.descricao AS variacao, v.preco,
                                         p.nome, p.descricao, p.ano_lancamento, p.foto, p.ativo, c.nome AS categoria,
                                         COALESCE(e.quantidade, 0) AS estoque
                                  FROM variacao v
                                  JOIN produto p ON p.id = v.produto_id AND p.tipo = 'vinil'
                                  JOIN categoria c ON c.id = p.categoria_id
                                  LEFT JOIN estoque e ON e.variacao_id = v.id
                                  WHERE v.id = ? LIMIT 1");
        $s->execute([$variacaoId]);
        return $s->fetch() ?: null;
    }

    private function anexarVariacoes(array $produtos): array {
        if (!$produtos) return [];
        $ids = array_column($produtos, 'id');
        $in = implode(',', array_fill(0, count($ids), '?'));
        $s = $this->pdo->prepare("SELECT v.id, v.produto_id, v.descricao, v.preco,
                                         COALESCE(e.quantidade, 0) AS estoque, COALESCE(e.minimo, 0) AS minimo
                                  FROM variacao v LEFT JOIN estoque e ON e.variacao_id = v.id
                                  WHERE v.produto_id IN ($in)
                                  ORDER BY FIELD(v.descricao, 'Novo', 'Especial', 'Seminovo', 'Usado'), v.id");
        $s->execute($ids);
        $por = [];
        foreach ($s->fetchAll() as $v) $por[$v['produto_id']][] = $v;
        foreach ($produtos as &$p) $p['variacoes'] = $por[$p['id']] ?? [];
        return $produtos;
    }

    public function listarGestao(): array {
        return $this->pdo->query("SELECT p.id, p.nome, p.descricao, p.marca, p.ano_lancamento, p.tipo, p.foto, p.ativo,
                                         c.nome AS categoria, f.nome AS fornecedor,
                                         MIN(v.preco) AS preco, MAX(v.preco) AS preco_max,
                                         COALESCE(SUM(e.quantidade), 0) AS estoque,
                                         (SELECT COUNT(*) FROM venda_item vi JOIN variacao v2 ON v2.id = vi.variacao_id WHERE v2.produto_id = p.id) AS total_vendas
                                  FROM produto p
                                  JOIN categoria c ON c.id = p.categoria_id
                                  LEFT JOIN fornecedor f ON f.id = p.fornecedor_id
                                  LEFT JOIN variacao v ON v.produto_id = p.id
                                  LEFT JOIN estoque e ON e.variacao_id = v.id
                                  WHERE p.tipo = 'vinil'
                                  GROUP BY p.id ORDER BY p.ativo DESC, p.nome")->fetchAll();
    }

    public function criar(array $d): int {
        $this->pdo->beginTransaction();
        try {
            $this->pdo->prepare('INSERT INTO produto (categoria_id, fornecedor_id, nome, descricao, tipo, marca, ano_lancamento, foto, ativo)
                                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)')
                ->execute([$d['categoria_id'], $d['fornecedor_id'], $d['nome'], $d['descricao'], 'vinil', $d['marca'], $d['ano_lancamento'], $d['foto']]);
            $pid = (int)$this->pdo->lastInsertId();

            $variacoes = $d['variacoes_lista'] ?? [
                ['descricao' => 'Novo', 'preco' => $d['preco'], 'quantidade' => $d['quantidade'], 'minimo' => $d['minimo']],
            ];

            foreach ($variacoes as $v) {
                $this->pdo->prepare('INSERT INTO variacao (produto_id, descricao, preco) VALUES (?, ?, ?)')
                    ->execute([$pid, $v['descricao'], $v['preco']]);
                $vid = (int)$this->pdo->lastInsertId();
                $this->pdo->prepare('INSERT INTO estoque (variacao_id, quantidade, minimo) VALUES (?, ?, ?)')
                    ->execute([$vid, (int)$v['quantidade'], (int)$v['minimo']]);

                if ((int)$v['quantidade'] > 0 && !empty($d['fornecedor_id'])) {
                    $custoEst = round((float)$v['preco'] * 0.55, 2);
                    $custoTot = round($custoEst * (int)$v['quantidade'], 2);
                    $this->pdo->prepare("INSERT INTO entrada_fornecedor (fornecedor_id, variacao_id, numero_nota, quantidade, custo_unitario, custo_total, observacao, data_entrada)
                                         VALUES (?, ?, NULL, ?, ?, ?, 'Cadastro inicial do disco', NOW())")
                        ->execute([(int)$d['fornecedor_id'], $vid, (int)$v['quantidade'], $custoEst, $custoTot]);
                    $entId = (int)$this->pdo->lastInsertId();
                    $this->pdo->prepare("INSERT INTO movimento_estoque (variacao_id, fornecedor_id, tipo, quantidade, custo_unitario, origem, origem_id, observacao, data)
                                         VALUES (?, ?, 'entrada', ?, ?, 'entrada', ?, 'Cadastro inicial', NOW())")
                        ->execute([$vid, (int)$d['fornecedor_id'], (int)$v['quantidade'], $custoEst, $entId]);
                }
            }

            $this->pdo->commit();
            return $pid;
        } catch (Throwable $t) {
            $this->pdo->rollBack();
            throw $t;
        }
    }

    public function atualizar(int $id, array $d): void {
        $this->pdo->beginTransaction();
        try {
            $this->pdo->prepare('UPDATE produto SET categoria_id=?, fornecedor_id=?, nome=?, descricao=?, marca=?, ano_lancamento=?, foto=? WHERE id=?')
                ->execute([$d['categoria_id'], $d['fornecedor_id'], $d['nome'], $d['descricao'], $d['marca'], $d['ano_lancamento'], $d['foto'], $id]);
            foreach ($d['variacoes'] as $vid => $v) {
                $this->pdo->prepare('UPDATE variacao SET descricao=?, preco=? WHERE id=? AND produto_id=?')
                    ->execute([$v['descricao'], $v['preco'], $vid, $id]);
                $this->pdo->prepare('INSERT INTO estoque (variacao_id, quantidade, minimo) VALUES (?, ?, ?)
                                     ON DUPLICATE KEY UPDATE quantidade = VALUES(quantidade), minimo = VALUES(minimo)')
                    ->execute([$vid, $v['quantidade'], $v['minimo']]);
            }
            $this->pdo->commit();
        } catch (Throwable $t) {
            $this->pdo->rollBack();
            throw $t;
        }
    }

    public function definirAtivo(int $id, bool $ativo): void {
        $this->pdo->prepare('UPDATE produto SET ativo = ? WHERE id = ?')->execute([(int)$ativo, $id]);
    }

    public function excluirDefinitivo(int $id): array {
        $s = $this->pdo->prepare("SELECT COUNT(*) FROM venda_item vi JOIN variacao v ON v.id = vi.variacao_id WHERE v.produto_id = ?");
        $s->execute([$id]);
        if ((int)$s->fetchColumn() > 0) {
            $this->definirAtivo($id, false);
            return [
                'ok' => false,
                'msg' => 'Este disco já possui vendas registradas e não pode ser apagado definitivamente. Ele foi desativado da vitrine para preservar o histórico.'
            ];
        }

        $this->pdo->beginTransaction();
        try {
            $vIds = $this->pdo->prepare("SELECT id FROM variacao WHERE produto_id = ?");
            $vIds->execute([$id]);
            $ids = $vIds->fetchAll(PDO::FETCH_COLUMN);
            if ($ids) {
                $in = implode(',', array_fill(0, count($ids), '?'));
                $this->pdo->prepare("DELETE FROM entrada_fornecedor WHERE variacao_id IN ($in)")->execute($ids);
                $this->pdo->prepare("DELETE FROM movimento_estoque WHERE variacao_id IN ($in)")->execute($ids);
                $this->pdo->prepare("DELETE FROM estoque WHERE variacao_id IN ($in)")->execute($ids);
                $this->pdo->prepare("DELETE FROM variacao WHERE produto_id = ?")->execute([$id]);
            }
            $this->pdo->prepare("DELETE FROM produto WHERE id = ?")->execute([$id]);
            $this->pdo->commit();
            return ['ok' => true, 'msg' => 'Disco excluído permanentemente do sistema.'];
        } catch (Throwable $t) {
            $this->pdo->rollBack();
            return ['ok' => false, 'msg' => 'Erro ao excluir disco: ' . $t->getMessage()];
        }
    }
}
