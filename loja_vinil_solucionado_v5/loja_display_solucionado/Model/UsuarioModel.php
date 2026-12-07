<?php
class UsuarioModel {
    public function __construct(private PDO $pdo) {}

    public function buscarAtivoPorEmail(string $email): ?array {
        $s = $this->pdo->prepare('SELECT * FROM usuario WHERE email = ? AND ativo = 1 LIMIT 1');
        $s->execute([$email]);
        return $s->fetch() ?: null;
    }

    public function atualizarSenhaSeNecessario(array $usuario, string $senhaDigitada): void {
        $hashAtual = (string)($usuario['senha'] ?? '');
        $info = password_get_info($hashAtual);
        if (empty($info['algo'])) {
            $novoHash = password_hash($senhaDigitada, PASSWORD_DEFAULT);
            $this->pdo->prepare('UPDATE usuario SET senha = ? WHERE id = ?')->execute([$novoHash, (int)$usuario['id']]);
        }
    }

    public function emailExiste(string $email): bool {
        $s = $this->pdo->prepare('SELECT COUNT(*) FROM usuario WHERE email = ?');
        $s->execute([$email]);
        return (int)$s->fetchColumn() > 0;
    }

    public function criarCliente(array $d): int {
        $s = $this->pdo->prepare('INSERT INTO usuario (nome, email, cpf, cep, logradouro, numero, complemento, bairro, cidade, uf, senha, perfil, ativo)
                                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)');
        $s->execute([
            $d['nome'], $d['email'], $d['cpf'], $d['cep'], $d['logradouro'],
            $d['numero'], $d['complemento'], $d['bairro'], $d['cidade'], $d['uf'],
            password_hash($d['senha'], PASSWORD_DEFAULT), 'cliente'
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function criarMembroEquipe(string $nome, string $email, string $senha, string $perfil): int {
        $s = $this->pdo->prepare('INSERT INTO usuario (nome, email, senha, perfil, ativo) VALUES (?, ?, ?, ?, 1)');
        $s->execute([$nome, $email, password_hash($senha, PASSWORD_DEFAULT), $perfil]);
        return (int)$this->pdo->lastInsertId();
    }

    public function listarTodos(): array {
        return $this->pdo->query('SELECT id, nome, email, cpf, cidade, uf, perfil, ativo FROM usuario ORDER BY ativo DESC, id ASC')->fetchAll();
    }

    public function alterarStatus(int $id, bool $ativo): void {
        $s = $this->pdo->prepare('UPDATE usuario SET ativo = ? WHERE id = ?');
        $s->execute([(int)$ativo, $id]);
    }
}
