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
            'next' => (string)($_GET['next'] ?? ''),
        ]);
    }

    public function autenticar(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('login');
        if (!csrf_ok()) redirect('login');
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $senha = $_POST['senha'] ?? '';
        $next = (string)($_POST['next'] ?? '');
        $erro = 'Por favor, insira um e-mail válido e a senha.';

        if ($email && $senha !== '') {
            $u = $this->model->autenticar($email, $senha);
            if ($u) {
                session_regenerate_id(true);
                $_SESSION['usuario_id'] = (int)$u['id'];
                $_SESSION['usuario_nome'] = $u['nome'];
                $_SESSION['usuario_email'] = $u['email'];
                $_SESSION['usuario_perfil'] = $u['perfil'];

                if ($next === 'checkout' && !empty($_SESSION['carrinho'])) {
                    redirect('checkout');
                }
                redirect(in_array($u['perfil'], ['admin', 'vendedor'], true) ? 'admin' : 'home');
            }
            $erro = 'E-mail ou senha incorretos.';
        }
        render('login_view', ['erro' => $erro, 'email' => (string)($_POST['email'] ?? ''), 'next' => $next]);
    }

    public function cadastro(): void {
        if (logado()) redirect('home');
        render('cadastro_usuario_view', [
            'erro' => '',
            'old' => [],
            'next' => (string)($_GET['next'] ?? ''),
        ]);
    }

    public function registrar(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('cadastro');
        if (!csrf_ok()) redirect('cadastro');

        $nome = trim($_POST['nome'] ?? '');
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $cpf = trim($_POST['cpf'] ?? '') ?: null;
        $endereco = [
            'cep'         => trim($_POST['cep'] ?? '') ?: null,
            'logradouro'  => trim($_POST['logradouro'] ?? '') ?: null,
            'numero'      => trim($_POST['numero'] ?? '') ?: null,
            'complemento' => trim($_POST['complemento'] ?? '') ?: null,
            'bairro'      => trim($_POST['bairro'] ?? '') ?: null,
            'cidade'      => trim($_POST['cidade'] ?? '') ?: null,
            'uf'          => strtoupper(trim($_POST['uf'] ?? '')) ?: null,
        ];
        $senha = $_POST['senha'] ?? '';
        $confirmar = $_POST['confirmar_senha'] ?? '';
        $next = (string)($_POST['next'] ?? '');

        $erro = '';
        if ($nome === '' || mb_strlen($nome) < 2) {
            $erro = 'Informe seu nome completo.';
        } elseif (!$email) {
            $erro = 'Informe um endereço de e-mail válido.';
        } elseif (strlen($senha) < 6) {
            $erro = 'A senha deve ter pelo menos 6 caracteres.';
        } elseif ($senha !== $confirmar) {
            $erro = 'As senhas não coincidem.';
        } elseif ($this->model->buscarPorEmail($email)) {
            $erro = 'Este e-mail já está cadastrado.';
        }

        if ($erro !== '') {
            render('cadastro_usuario_view', ['erro' => $erro, 'old' => $_POST, 'next' => $next]);
            return;
        }

        try {
            $id = $this->model->criar($nome, $email, $senha, 'cliente', $cpf, $endereco);
        } catch (Throwable $t) {
            render('cadastro_usuario_view', [
                'erro' => 'Não foi possível concluir o cadastro: ' . $t->getMessage(),
                'old' => $_POST,
                'next' => $next,
            ]);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['usuario_id'] = $id;
        $_SESSION['usuario_nome'] = $nome;
        $_SESSION['usuario_email'] = $email;
        $_SESSION['usuario_perfil'] = 'cliente';

        flash('ok', 'Conta criada com sucesso! Bem-vindo(a) à Loja Display.');
        if ($next === 'checkout' && !empty($_SESSION['carrinho'])) {
            redirect('checkout');
        }
        redirect('home');
    }

    public function listarEquipe(): void {
        exigir_admin();
        render('usuarios_admin_view', [
            'equipe' => $this->model->listarEquipe(),
            'erro' => '',
            'old' => [],
            'pagina' => 'admin',
            'titulo' => 'Equipe (Admin e Vendedores)',
        ]);
    }

    public function salvarEquipe(): void {
        exigir_admin();
        if (!csrf_ok()) redirect('admin_usuarios');

        $nome = trim($_POST['nome'] ?? '');
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $senha = $_POST['senha'] ?? '';
        $perfil = $_POST['perfil'] ?? '';

        $erro = '';
        if ($nome === '') {
            $erro = 'Informe o nome do colaborador.';
        } elseif (!$email) {
            $erro = 'Informe um e-mail válido.';
        } elseif (!in_array($perfil, ['admin', 'vendedor'], true)) {
            $erro = 'Selecione o perfil (Administrador ou Vendedor).';
        } elseif (strlen($senha) < 6) {
            $erro = 'A senha deve ter no mínimo 6 caracteres.';
        } elseif ($this->model->buscarPorEmail($email)) {
            $erro = 'Já existe um usuário cadastrado com este e-mail.';
        }

        if ($erro !== '') {
            render('usuarios_admin_view', [
                'equipe' => $this->model->listarEquipe(),
                'erro' => $erro,
                'old' => $_POST,
                'pagina' => 'admin',
                'titulo' => 'Equipe (Admin e Vendedores)',
            ]);
            return;
        }

        $this->model->criar($nome, $email, $senha, $perfil);
        $rotulo = $perfil === 'admin' ? 'Administrador' : 'Vendedor';
        flash('ok', "{$rotulo} cadastrado com sucesso!");
        redirect('admin_usuarios');
    }

    public function alterarStatus(): void {
        exigir_admin();
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (csrf_ok() && $id && $id !== (int)$_SESSION['usuario_id']) {
            $ativo = ($_POST['ativo'] ?? '0') === '1';
            $this->model->alterarStatus($id, $ativo);
            flash('ok', $ativo ? 'Acesso reativado.' : 'Acesso desativado.');
        } elseif ($id === (int)$_SESSION['usuario_id']) {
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
