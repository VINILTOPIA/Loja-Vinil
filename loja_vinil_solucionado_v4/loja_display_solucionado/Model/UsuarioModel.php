<?php
class UsuarioModel {
    public function __construct(private PDO $pdo) {}

    public function buscarPorEmail(string $email): ?array {
        $s = $this->pdo->prepare('SELECT * FROM usuario WHERE email = ? LIMIT 1');
        $s->execute([$email]);
        return $s->fetch() ?: null;
    }

    public function buscarAtivoPorEmail(string $email): ?array {
        $s = $this->pdo->prepare('SELECT * FROM usuario WHERE email = ? AND ativo = 1 LIMIT 1');
        $s->execute([$email]);
        return $s->fetch() ?: null;
    }

    public function atualizarSenha(int $id, string $senha): void {
        $this->pdo->prepare('UPDATE usuario SET senha = ? WHERE id = ?')
            ->execute([password_hash($senha, PASSWORD_DEFAULT), $id]);
    }

    public function criar(string $nome, string $email, string $senha, string $perfil = 'cliente', ?string $cpf = null, array $end = []): int {
        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $s = $this->pdo->prepare('INSERT INTO usuario (nome, email, cpf, cep, logradouro, numero, complemento, bairro, cidade, uf, senha, perfil, ativo)
                                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)');
        $s->execute([
            $nome,
            $email,
            $cpf,
            $end['cep'] ?? null,
            $end['logradouro'] ?? null,
            $end['numero'] ?? null,
            $end['complemento'] ?? null,
            $end['bairro'] ?? null,
            $end['cidade'] ?? null,
            $end['uf'] ?? null,
            $hash,
            $perfil,
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function listarEquipe(): array {
        return $this->pdo->query("SELECT id, nome, email, cpf, perfil, ativo FROM usuario WHERE perfil IN ('admin', 'vendedor') ORDER BY perfil, nome")->fetchAll();
    }

    public function alterarStatus(int $id, bool $ativo): void {
        $this->pdo->prepare('UPDATE usuario SET ativo = ? WHERE id = ?')->execute([(int)$ativo, $id]);
    }

    public function autenticar(string $email, string $senha): ?array {
        $u = $this->buscarAtivoPorEmail($email);
        if (!$u) return null;
        if (password_verify($senha, $u['senha'])) return $u;
        if (!str_starts_with($u['senha'], '$2y$') && hash_equals($u['senha'], $senha)) {
            $this->atualizarSenha((int)$u['id'], $senha);
            return $u;
        }
        return null;
    }
}
