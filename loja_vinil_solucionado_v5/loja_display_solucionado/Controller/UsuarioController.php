<?php
require_once __DIR__ . '/../Model/UsuarioModel.php';

class UsuarioController {
    private UsuarioModel $model;
    public function __construct(private PDO $pdo) { $this->model = new UsuarioModel($pdo); }

    public function login(): void {
        if (logado()) redirect(is_staff() ? 'admin' : 'home');
        render('login_view', [
            'erro'   => '',
            'email'  => '',
            'next'   => $_GET['next'] ?? '',
            'pagina' => 'login',
            'titulo' => 'Entrar',
        ]);
    }

    public function autenticar(): void {
        if (!csrf_ok()) redirect('login');
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';
        $next = $_POST['next'] ?? '';

        $u = $this->model->buscarAtivoPorEmail($email);
        if (!$u || !password_verify($senha, $u['senha'])) {
            render('login_view', [
                'erro'   => 'E-mail ou senha inválidos.',
                'email'  => $email,
                'next'   => $next,
                'pagina' => 'login',
                'titulo' => 'Entrar',
            ]);
            return;
        }
        $this->model->atualizarSenhaSeNecessario($u, $senha);

        session_regenerate_id(true);
        $_SESSION['usuario_id']     = (int)$u['id'];
        $_SESSION['usuario_nome']   = $u['nome'];
        $_SESSION['usuario_email']  = $u['email'];
        $_SESSION['usuario_perfil'] = $u['perfil'];

        flash('ok', 'Bem-vindo de volta, ' . $u['nome'] . '!');
        if ($next === 'checkout' && !empty($_SESSION['carrinho'])) {
            redirect('checkout');
        }
        redirect(in_array($u['perfil'], ['admin', 'administrador', 'vendedor'], true) ? 'admin' : 'home');
    }

    public function cadastro(): void {
        if (logado()) redirect('home');
        render('cadastro_usuario_view', [
            'erro'   => '',
            'old'    => [],
            'pagina' => 'cadastro',
            'titulo' => 'Criar conta',
        ]);
    }

    public function registrar(): void {
        if (!csrf_ok()) redirect('cadastro');
        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $cpf = trim($_POST['cpf'] ?? '');
        $cep = trim($_POST['cep'] ?? '');
        $logradouro = trim($_POST['logradouro'] ?? '');
        $numero = trim($_POST['numero'] ?? '');
        $complemento = trim($_POST['complemento'] ?? '');
        $bairro = trim($_POST['bairro'] ?? '');
        $cidade = trim($_POST['cidade'] ?? '');
        $uf = strtoupper(trim($_POST['uf'] ?? ''));
        $senha = $_POST['senha'] ?? '';
        $conf = $_POST['senha_confirmacao'] ?? '';

        $old = $_POST;
        if ($nome === '' || mb_strlen($nome) > 100) {
            render('cadastro_usuario_view', ['erro' => 'Informe seu nome completo.', 'old' => $old, 'pagina' => 'cadastro', 'titulo' => 'Criar conta']);
            return;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            render('cadastro_usuario_view', ['erro' => 'Informe um e-mail válido.', 'old' => $old, 'pagina' => 'cadastro', 'titulo' => 'Criar conta']);
            return;
        }
        if (mb_strlen($senha) < 6) {
            render('cadastro_usuario_view', ['erro' => 'A senha deve ter pelo menos 6 caracteres.', 'old' => $old, 'pagina' => 'cadastro', 'titulo' => 'Criar conta']);
            return;
        }
        if ($senha !== $conf) {
            render('cadastro_usuario_view', ['erro' => 'A confirmação de senha não confere.', 'old' => $old, 'pagina' => 'cadastro', 'titulo' => 'Criar conta']);
            return;
        }
        if ($this->model->emailExiste($email)) {
            render('cadastro_usuario_view', ['erro' => 'Este e-mail já está cadastrado.', 'old' => $old, 'pagina' => 'cadastro', 'titulo' => 'Criar conta']);
            return;
        }

        $id = $this->model->criarCliente([
            'nome'        => $nome,
            'email'       => $email,
            'cpf'         => $cpf ?: null,
            'cep'         => $cep ?: null,
            'logradouro'  => $logradouro ?: null,
            'numero'      => $numero ?: null,
            'complemento' => $complemento ?: null,
            'bairro'      => $bairro ?: null,
            'cidade'      => $cidade ?: null,
            'uf'          => $uf ?: null,
            'senha'       => $senha,
        ]);

        session_regenerate_id(true);
        $_SESSION['usuario_id']     = $id;
        $_SESSION['usuario_nome']   = $nome;
        $_SESSION['usuario_email']  = $email;
        $_SESSION['usuario_perfil'] = 'cliente';

        flash('ok', 'Conta criada com sucesso! Bem-vindo à Loja-Vinil.');
        redirect(!empty($_SESSION['carrinho']) ? 'checkout' : 'home');
    }

    public function logout(): void {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        session_start();
        flash('ok', 'Você saiu da sua conta.');
        redirect('home');
    }

    public function listarEquipe(): void {
        exigir_admin();
        render('usuarios_admin_view', [
            'usuarios' => $this->model->listarTodos(),
            'erro'     => '',
            'pagina'   => 'admin',
            'titulo'   => 'Equipe e usuários',
        ]);
    }

    public function salvarEquipe(): void {
        exigir_admin();
        if (!csrf_ok()) redirect('admin_usuarios');
        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';
        $perfil = $_POST['perfil'] ?? 'vendedor';
        if (!in_array($perfil, ['admin', 'vendedor', 'cliente'], true)) $perfil = 'vendedor';

        if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($senha) < 6) {
            render('usuarios_admin_view', [
                'usuarios' => $this->model->listarTodos(),
                'erro'     => 'Preencha nome, e-mail válido e senha (mín. 6 caracteres).',
                'pagina'   => 'admin',
                'titulo'   => 'Equipe e usuários',
            ]);
            return;
        }
        if ($this->model->emailExiste($email)) {
            render('usuarios_admin_view', [
                'usuarios' => $this->model->listarTodos(),
                'erro'     => 'Já existe um usuário cadastrado com esse e-mail.',
                'pagina'   => 'admin',
                'titulo'   => 'Equipe e usuários',
            ]);
            return;
        }

        $this->model->criarMembroEquipe($nome, $email, $senha, $perfil);
        flash('ok', "Usuário {$nome} ({$perfil}) criado com sucesso.");
        redirect('admin_usuarios');
    }

    public function alterarStatus(): void {
        exigir_admin();
        if (!csrf_ok()) redirect('admin_usuarios');
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $ativo = ($_POST['ativo'] ?? '0') === '1';
        if ($id && $id !== (int)($_SESSION['usuario_id'] ?? 0)) {
            $this->model->alterarStatus($id, $ativo);
            flash('ok', $ativo ? 'Usuário ativado.' : 'Usuário desativado.');
        } else {
            flash('erro', 'Não é possível desativar o seu próprio usuário ativo.');
        }
        redirect('admin_usuarios');
    }
}
