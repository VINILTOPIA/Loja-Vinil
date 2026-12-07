<?php
class ProdutoModel {
    public function __construct(private PDO $pdo) {}

    public function categorias(): array {
        return $this->pdo->query('SELECT id, nome FROM categoria WHERE ativo = 1 ORDER BY nome')->fetchAll();
    }

    public function fornecedoresAtivos(): array {
        return $this->pdo->query('SELECT id, nome, cidade, uf FROM fornecedor WHERE ativo = 1 ORDER BY nome')->fetchAll();
    }

    public function vitrine(?int $categoriaId = null, string $busca = '', string $condicao = ''): array {
        $sql = "SELECT p.*, c.nome AS categoria FROM produto p
                JOIN categoria c ON c.id = p.categoria_id
                WHERE p.ativo = 1 AND p.tipo = 'vinil'";
        $args = [];
        if ($categoriaId) {
            $sql .= ' AND p.categoria_id = ?';
            $args[] = $categoriaId;
        }
        if ($condicao !== '' && in_array($condicao, ['novo', 'especial', 'seminovo', 'usado'], true)) {
            $sql .= ' AND EXISTS (SELECT 1 FROM variacao v_c WHERE v_c.produto_id = p.id AND v_c.condicao_disco = ?)';
            $args[] = $condicao;
        }
        if ($busca !== '') {
            $sql .= ' AND (p.nome LIKE ? OR p.descricao LIKE ? OR p.marca LIKE ? OR CAST(p.ano_lancamento AS CHAR) LIKE ?)';
            $like = '%' . $busca . '%';
            array_push($args, $like, $like, $like, $like);
        }
        $sql .= ' ORDER BY p.nome';
        $s = $this->pdo->prepare($sql);
        $s->execute($args);
        return $this->anexarVariacoes($s->fetchAll(), $condicao);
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
        $s = $this->pdo->prepare("SELECT v.id, v.produto_id, v.descricao AS variacao, v.condicao_disco, v.preco,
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

    private function anexarVariacoes(array $produtos, string $condicaoFiltro = ''): array {
        if (!$produtos) return [];
        $ids = array_column($produtos, 'id');
        $in = implode(',', array_fill(0, count($ids), '?'));
        $s = $this->pdo->prepare("SELECT v.id, v.produto_id, v.descricao, v.condicao_disco, v.preco,
                                         COALESCE(e.quantidade, 0) AS estoque, COALESCE(e.minimo, 0) AS minimo
                                  FROM variacao v LEFT JOIN estoque e ON e.variacao_id = v.id
                                  WHERE v.produto_id IN ($in) ORDER BY FIELD(v.condicao_disco, 'novo', 'especial', 'seminovo', 'usado'), v.id");
        $s->execute($ids);
        $por = [];
        foreach ($s->fetchAll() as $v) {
            if ($condicaoFiltro !== '' && $v['condicao_disco'] !== $condicaoFiltro) {
                continue;
            }
            $por[$v['produto_id']][] = $v;
        }
        foreach ($produtos as &$p) $p['variacoes'] = $por[$p['id']] ?? [];
        return $produtos;
    }

    public function listarGestao(): array {
        return $this->pdo->query("SELECT p.id, p.nome, p.descricao, p.marca, p.ano_lancamento, p.tipo, p.foto, p.ativo,
                                         c.nome AS categoria, f.nome AS fornecedor,
                                         MIN(v.preco) AS preco, COALESCE(SUM(e.quantidade), 0) AS estoque,
                                         GROUP_CONCAT(DISTINCT v.condicao_disco ORDER BY FIELD(v.condicao_disco, 'novo', 'especial', 'seminovo', 'usado') SEPARATOR ',') AS condicoes,
                                         COALESCE((SELECT SUM(ee.quantidade) FROM entrada_estoque ee JOIN variacao v3 ON v3.id = ee.variacao_id WHERE v3.produto_id = p.id), 0) AS total_entradas,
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
            $this->pdo->prepare('INSERT INTO variacao (produto_id, descricao, condicao_disco, preco) VALUES (?, ?, ?, ?)')
                ->execute([$pid, $d['variacao'], $d['condicao_disco'] ?? 'novo', $d['preco']]);
            $vid = (int)$this->pdo->lastInsertId();
            $this->pdo->prepare('INSERT INTO estoque (variacao_id, quantidade, minimo) VALUES (?, ?, ?)')
                ->execute([$vid, $d['quantidade'], $d['minimo']]);

            if (!empty($d['fornecedor_id']) && (int)$d['quantidade'] > 0) {
                $sEnt = $this->pdo->prepare('INSERT INTO entrada_estoque (fornecedor_id, variacao_id, numero_nota, quantidade, custo_unitario, valor_total, observacao)
                                             VALUES (?, ?, ?, ?, 0.00, 0.00, ?)');
                $sEnt->execute([(int)$d['fornecedor_id'], $vid, 'CAD-INICIAL', (int)$d['quantidade'], 'Estoque inicial no cadastro do disco']);
                $entId = (int)$this->pdo->lastInsertId();
                $this->pdo->prepare("INSERT INTO movimento_estoque (variacao_id, tipo, quantidade, origem, origem_id) VALUES (?, 'entrada', ?, 'entrada', ?)")
                    ->execute([$vid, (int)$d['quantidade'], $entId]);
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
                $this->pdo->prepare('UPDATE variacao SET descricao=?, condicao_disco=?, preco=? WHERE id=? AND produto_id=?')
                    ->execute([$v['descricao'], $v['condicao_disco'] ?? 'novo', $v['preco'], $vid, $id]);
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
                $this->pdo->prepare("DELETE FROM entrada_estoque WHERE variacao_id IN ($in)")->execute($ids);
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
