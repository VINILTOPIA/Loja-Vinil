<?php
// Funções utilitárias usadas por controllers e views.

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function money($v): string { return 'R$ ' . number_format((float)$v, 2, ',', '.'); }

function rota(string $action, array $params = []): string {
    return BASE_URL . 'index.php?' . http_build_query(['action' => $action] + $params);
}

function redirect(string $action, array $params = []): void {
    header('Location: ' . rota($action, $params));
    exit;
}

function logado(): bool { return isset($_SESSION['usuario_id']); }

function perfil_usuario(): string {
    return (string)($_SESSION['usuario_perfil'] ?? '');
}

function is_admin(): bool {
    return in_array(perfil_usuario(), ['admin', 'administrador'], true);
}

function is_vendedor(): bool {
    return perfil_usuario() === 'vendedor';
}

function is_staff(): bool {
    return is_admin() || is_vendedor();
}

function is_cliente(): bool {
    return logado() && !is_staff();
}

function exigir_login(): void {
    if (!logado()) {
        flash('erro', 'Faça login para continuar.');
        redirect('login');
    }
}

function exigir_cliente(): void {
    exigir_login();
    if (is_staff()) {
        flash('erro', 'Esta área é exclusiva para contas de clientes.');
        redirect('admin');
    }
}

function exigir_admin(): void {
    exigir_login();
    if (!is_admin()) {
        flash('erro', 'Acesso restrito ao administrador.');
        redirect('home');
    }
}

function exigir_staff(): void {
    exigir_login();
    if (!is_staff()) {
        flash('erro', 'Acesso restrito à equipe da loja.');
        redirect('home');
    }
}

// --- CSRF ---
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_ok(): bool {
    return $_SERVER['REQUEST_METHOD'] === 'POST'
        && hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '');
}

// --- Mensagens rápidas (flash) ---
function flash(string $tipo, string $msg): void { $_SESSION['flash'] = ['tipo' => $tipo, 'msg' => $msg]; }
function pegar_flash(): ?array {
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

// --- Carrinho ---
function carrinho_qtd_total(): int {
    $total = 0;
    foreach ($_SESSION['carrinho'] ?? [] as $item) {
        $total += (int)($item['quantidade'] ?? 0);
    }
    return $total;
}

// --- Validação de CPF ---
function validar_cpf(string $cpf): bool {
    $cpf = preg_replace('/\D/', '', $cpf);
    if (strlen($cpf) !== 11 || preg_match('/^(\d)\1{10}$/', $cpf)) return false;
    for ($t = 9; $t < 11; $t++) {
        $d = 0;
        for ($c = 0; $c < $t; $c++) {
            $d += $cpf[$c] * (($t + 1) - $c);
        }
        $d = ((10 * $d) % 11) % 10;
        if ($cpf[$c] != $d) return false;
    }
    return true;
}

// --- Renderização de views ---
function render(string $view, array $dados = []): void {
    extract($dados);
    require __DIR__ . '/../views/' . $view . '.php';
}
