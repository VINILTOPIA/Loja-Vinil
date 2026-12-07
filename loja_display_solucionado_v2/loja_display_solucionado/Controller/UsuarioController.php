<?php
require_once __DIR__ . '/../Model/UsuarioModel.php';

class UsuarioController {
    private UsuarioModel $model;
    public function __construct(private PDO $pdo) { $this->model = new UsuarioModel($pdo); }

    public function login(): void {
        if (logado()) redirect(is_staff() ? 'admin' : 'home');
        render('login_view', [
            'erro' => '',
            'email' => '',
            'next' => $_GET['next'] ?? '',
            'titulo' => 'Entrar',
        ]);
    }

    public function autenticar(): void {
        if (!csrf_ok()) redirect('login');
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';
        $next  = $_POST['next'] ?? '';
        $u = $this->model->buscarAtivoPorEmail($email);

        if (!$u || !password_verify($senha, $u['senha'])) {
            render('login_view', [
                'erro' => 'E-mail ou senha inválidos.',
                'email' => $email,
                'next' => $next,
                'titulo' => 'Entrar',
            ]);
            return;
        }

        if ($this->model->precisaRehash($u['senha'])) {
            $this->model->atualizarHash($u['id'], $senha);
        }
        session_regenerate_id(true);
        $_SESSION['usuario_id']     = $u['id'];
        $_SESSION['usuario_nome']   = $u['nome'];
        $_SESSION['usuario_email']  = $u['email'];
        $_SESSION['usuario_perfil'] = $u['perfil'];

        // Se for staff, limpa qualquer carrinho residual de visitante e vai direto para o painel
        if (is_staff()) {
            unset($_SESSION['carrinho']);
            redirect('admin');
        }

        if ($next === 'checkout' && !empty($_SESSION['carrinho'])) {
            redirect('checkout');
        }
        redirect('home');
    }

    public function cadastro(): void {
        if (logado()) redirect('home');
        render('cadastro_usuario_view', [
            'erros' => [],
            'old' => [],
            'next' => $_GET['next'] ?? '',
            'titulo' => 'Criar conta',
        ]);
    }

    public function registrar(): void {
        if (!csrf_ok()) redirect('cadastro');
        $nome  = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $cpfRaw = trim($_POST['cpf'] ?? '');
        $cpfLimpo = preg_replace('/\D/', '', $cpfRaw);
        $senha = $_POST['senha'] ?? '';
        $conf  = $_POST['confirmar_senha'] ?? '';
        $next  = $_POST['next'] ?? '';

        $erros = [];
        if (strlen($nome) < 3) $erros[] = 'Informe seu nome completo.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erros[] = 'Informe um e-mail válido.';
        if (!validar_cpf($cpfLimpo)) $erros[] = 'Informe um CPF válido (11 dígitos).';
        if (strlen($senha) < 6) $erros[] = 'A senha deve ter pelo menos 6 caracteres.';
        if ($senha !== $conf) $erros[] = 'A confirmação de senha não confere.';
        if ($this->model->emailExiste($email)) $erros[] = 'Este e-mail já está cadastrado.';

        if ($erros) {
            render('cadastro_usuario_view', [
                'erros' => $erros,
                'old' => ['nome' => $nome, 'email' => $email, 'cpf' => $cpfRaw],
                'next' => $next,
                'titulo' => 'Criar conta',
            ]);
            return;
        }

        $cpfFormatado = preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $cpfLimpo);
        $id = $this->model->criarCliente($nome, $email, $cpfFormatado, $senha);

        session_regenerate_id(true);
        $_SESSION['usuario_id']     = $id;
        $_SESSION['usuario_nome']   = $nome;
        $_SESSION['usuario_email']  = $email;
        $_SESSION['usuario_perfil'] = 'cliente';

        flash('ok', "Bem-vindo(a), {$nome}! Sua conta foi criada com sucesso.");
        if ($next === 'checkout' && !empty($_SESSION['carrinho'])) {
            redirect('checkout');
        }
        redirect('home');
    }

    public function listarEquipe(): void {
        exigir_admin();
        render('usuarios_admin_view', [
            'usuarios' => $this->model->listarTodos(),
            'erros' => [],
            'old' => [],
            'pagina' => 'admin',
            'titulo' => 'Equipe e contas',
        ]);
    }

    public function salvarEquipe(): void {
        exigir_admin();
        if (!csrf_ok()) redirect('admin_usuarios');
        $nome   = trim($_POST['nome'] ?? '');
        $email  = trim($_POST['email'] ?? '');
        $senha  = $_POST['senha'] ?? '';
        $perfil = $_POST['perfil'] ?? 'vendedor';

        $erros = [];
        if (strlen($nome) < 3) $erros[] = 'Informe o nome completo.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erros[] = 'Informe um e-mail válido.';
        if (strlen($senha) < 6) $erros[] = 'A senha deve ter pelo menos 6 caracteres.';
        if (!in_array($perfil, ['admin', 'vendedor'], true)) $erros[] = 'Selecione o cargo (Administrador ou Vendedor).';
        if ($this->model->emailExiste($email)) $erros[] = 'Este e-mail já está em uso.';

        if ($erros) {
            render('usuarios_admin_view', [
                'usuarios' => $this->model->listarTodos(),
                'erros' => $erros,
                'old' => ['nome' => $nome, 'email' => $email, 'perfil' => $perfil],
                'pagina' => 'admin',
                'titulo' => 'Equipe e contas',
            ]);
            return;
        }

        $this->model->criarEquipe($nome, $email, $senha, $perfil);
        flash('ok', "Conta de {$perfil} criada com sucesso!");
        redirect('admin_usuarios');
    }

    public function alterarStatus(): void {
        exigir_admin();
        if (!csrf_ok()) redirect('admin_usuarios');
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $ativo = (bool)($_POST['ativo'] ?? 0);
        if ($id && $id !== (int)$_SESSION['usuario_id']) {
            $this->model->definirAtivo($id, $ativo);
            flash('ok', $ativo ? 'Conta reativada.' : 'Conta desativada.');
        } else {
            flash('erro', 'Você não pode desativar sua própria conta.');
        }
        redirect('admin_usuarios');
    }

    public function logout(): void {
        $_SESSION = [];
        session_destroy();
        redirect('home');
    }
}
