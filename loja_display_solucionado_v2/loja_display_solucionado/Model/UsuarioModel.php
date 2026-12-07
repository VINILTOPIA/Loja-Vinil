<?php
class UsuarioModel {
    public function __construct(private PDO $pdo) {}

    public function buscarAtivoPorEmail(string $email): ?array {
        $s = $this->pdo->prepare('SELECT * FROM usuario WHERE email = ? AND ativo = 1 LIMIT 1');
        $s->execute([$email]);
        return $s->fetch() ?: null;
    }

    public function emailExiste(string $email): bool {
        $s = $this->pdo->prepare('SELECT COUNT(*) FROM usuario WHERE email = ?');
        $s->execute([$email]);
        return (int)$s->fetchColumn() > 0;
    }

    public function criarCliente(string $nome, string $email, string $cpf, string $senhaPlain): int {
        $hash = password_hash($senhaPlain, PASSWORD_DEFAULT);
        $s = $this->pdo->prepare("INSERT INTO usuario (nome, email, cpf, senha, perfil, ativo) VALUES (?, ?, ?, ?, 'cliente', 1)");
        $s->execute([$nome, $email, $cpf, $hash]);
        return (int)$this->pdo->lastInsertId();
    }

    public function criarEquipe(string $nome, string $email, string $senhaPlain, string $perfil): int {
        $hash = password_hash($senhaPlain, PASSWORD_DEFAULT);
        $s = $this->pdo->prepare("INSERT INTO usuario (nome, email, senha, perfil, ativo) VALUES (?, ?, ?, ?, 1)");
        $s->execute([$nome, $email, $hash, $perfil]);
        return (int)$this->pdo->lastInsertId();
    }

    public function listarTodos(): array {
        return $this->pdo->query("SELECT id, nome, email, cpf, perfil, ativo, criado_em FROM usuario ORDER BY FIELD(perfil,'admin','vendedor','cliente'), nome")->fetchAll();
    }

    public function definirAtivo(int $id, bool $ativo): void {
        $s = $this->pdo->prepare("UPDATE usuario SET ativo = ? WHERE id = ?");
        $s->execute([(int)$ativo, $id]);
    }

    public function precisaRehash(string $hash): bool {
        return str_starts_with($hash, '$2') ? password_needs_rehash($hash, PASSWORD_DEFAULT) : true;
    }

    public function atualizarHash(int $id, string $senhaPlain): void {
        $s = $this->pdo->prepare('UPDATE usuario SET senha = ? WHERE id = ?');
        $s->execute([password_hash($senhaPlain, PASSWORD_DEFAULT), $id]);
    }
}
