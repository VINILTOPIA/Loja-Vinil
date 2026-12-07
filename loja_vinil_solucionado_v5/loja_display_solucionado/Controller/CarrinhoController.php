<?php
require_once __DIR__ . '/../Model/ProdutoModel.php';
require_once __DIR__ . '/../Model/VendaModel.php';
require_once __DIR__ . '/../Model/UsuarioModel.php';

class CarrinhoController {
    private ProdutoModel $produtoModel;
    private VendaModel $vendaModel;
    private UsuarioModel $usuarioModel;

    public function __construct(private PDO $pdo) {
        $this->produtoModel = new ProdutoModel($pdo);
        $this->vendaModel = new VendaModel($pdo);
        $this->usuarioModel = new UsuarioModel($pdo);
    }

    private function montarItens(): array {
        $itens = [];
        $total = 0.0;
        foreach ($_SESSION['carrinho'] ?? [] as $vid => $item) {
            $v = $this->produtoModel->buscarVariacao((int)$vid);
            if (!$v || !$v['ativo']) {
                unset($_SESSION['carrinho'][$vid]);
                continue;
            }
            $qtd = min((int)$item['quantidade'], (int)$v['estoque']);
            if ($qtd <= 0) {
                unset($_SESSION['carrinho'][$vid]);
                continue;
            }
            $_SESSION['carrinho'][$vid]['quantidade'] = $qtd;
            $sub = (float)$v['preco'] * $qtd;
            $total += $sub;
            $itens[] = [
                'variacao_id'    => (int)$v['id'],
                'produto_id'     => (int)$v['produto_id'],
                'nome'           => $v['nome'],
                'descricao'      => $v['descricao'],
                'ano_lancamento' => $v['ano_lancamento'] ?? null,
                'variacao'       => $v['variacao'],
                'condicao_disco' => $v['condicao_disco'] ?? 'novo',
                'foto'           => $v['foto'],
                'preco'          => (float)$v['preco'],
                'estoque'        => (int)$v['estoque'],
                'quantidade'     => $qtd,
                'subtotal'       => $sub,
            ];
        }
        return [$itens, $total];
    }

    public function index(): void {
        [$itens, $total] = $this->montarItens();
        render('carrinho_view', [
            'itens' => $itens,
            'total' => $total,
            'pagina' => 'carrinho',
            'titulo' => 'Seu carrinho',
        ]);
    }

    public function adicionar(): void {
        if (!csrf_ok()) redirect('home');
        $vid = filter_input(INPUT_POST, 'variacao_id', FILTER_VALIDATE_INT);
        $qtd = max(1, (int)(filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT) ?: 1));
        $comprarAgora = ($_POST['comprar_agora'] ?? '0') === '1';

        $v = $vid ? $this->produtoModel->buscarVariacao($vid) : null;
        if (!$v || !$v['ativo'] || (int)$v['estoque'] <= 0) {
            flash('erro', 'Esta variação está esgotada ou indisponível.');
            redirect('home');
        }

        $atual = (int)($_SESSION['carrinho'][$vid]['quantidade'] ?? 0);
        $novaQtd = min((int)$v['estoque'], $atual + $qtd);
        $_SESSION['carrinho'][$vid] = ['quantidade' => $novaQtd];

        if ($comprarAgora) {
            if (!logado()) {
                flash('erro', 'Entre ou crie sua conta gratuita para concluir a compra.');
                redirect('login', ['next' => 'checkout']);
            }
            redirect('checkout');
        }

        flash('ok', 'Disco (' . condicao_label($v['condicao_disco'] ?? 'novo') . ') adicionado ao carrinho!');
        redirect('carrinho');
    }

    public function atualizar(): void {
        if (!csrf_ok()) redirect('carrinho');
        $vid = filter_input(INPUT_POST, 'variacao_id', FILTER_VALIDATE_INT);
        $qtd = filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT);
        if ($vid && isset($_SESSION['carrinho'][$vid])) {
            if ($qtd === false || $qtd <= 0) {
                unset($_SESSION['carrinho'][$vid]);
            } else {
                $v = $this->produtoModel->buscarVariacao($vid);
                $_SESSION['carrinho'][$vid]['quantidade'] = min((int)($v['estoque'] ?? 1), $qtd);
            }
        }
        redirect('carrinho');
    }

    public function remover(): void {
        if (!csrf_ok()) redirect('carrinho');
        $vid = filter_input(INPUT_POST, 'variacao_id', FILTER_VALIDATE_INT);
        if ($vid) unset($_SESSION['carrinho'][$vid]);
        flash('ok', 'Item removido do carrinho.');
        redirect('carrinho');
    }

    public function checkout(): void {
        if (!logado()) {
            flash('erro', 'Entre ou cadastre-se gratuitamente para finalizar seu pedido.');
            redirect('login', ['next' => 'checkout']);
        }
        [$itens, $total] = $this->montarItens();
        if (!$itens) {
            flash('erro', 'Seu carrinho está vazio.');
            redirect('home');
        }
        $u = $this->usuarioModel->buscarAtivoPorEmail($_SESSION['usuario_email'] ?? '');
        render('checkout_view', [
            'itens' => $itens,
            'total' => $total,
            'usuario' => $u ?: [],
            'erro' => '',
            'old' => [],
            'pagina' => 'carrinho',
            'titulo' => 'Finalizar compra',
        ]);
    }

    public function finalizar(): void {
        if (!logado()) redirect('login', ['next' => 'checkout']);
        if (!csrf_ok()) redirect('checkout');

        [$itens, $total] = $this->montarItens();
        if (!$itens) {
            flash('erro', 'Seu carrinho está vazio.');
            redirect('home');
        }

        $u = $this->usuarioModel->buscarAtivoPorEmail($_SESSION['usuario_email'] ?? '') ?: [];

        $cpfInformado = trim($_POST['cpf'] ?? '');
        $cep = trim($_POST['cep'] ?? '');
        $logradouro = trim($_POST['logradouro'] ?? '');
        $numero = trim($_POST['numero'] ?? '');
        $bairro = trim($_POST['bairro'] ?? '');
        $cidade = trim($_POST['cidade'] ?? '');
        $uf = strtoupper(trim($_POST['uf'] ?? ''));

        $forma = $_POST['forma_pagamento'] ?? '';
        $parcelas = max(1, min(12, (int)($_POST['parcelas'] ?? 1)));
        $numeroCartao = preg_replace('/\D/', '', $_POST['numero_cartao'] ?? '');
        $nomeCartao = trim($_POST['nome_cartao'] ?? '');
        $validadeCartao = trim($_POST['validade_cartao'] ?? '');
        $cvvCartao = preg_replace('/\D/', '', $_POST['cvv_cartao'] ?? '');

        $erro = '';
        if ($cep === '' || $logradouro === '' || $numero === '' || $cidade === '') {
            $erro = 'Preencha o CEP e o endereço completo para entrega.';
        } elseif (!in_array($forma, ['pix', 'cartao'], true)) {
            $erro = 'Selecione a forma de pagamento (Pix ou Cartão de Crédito).';
        } elseif ($forma === 'cartao') {
            if (strlen($numeroCartao) < 13 || strlen($numeroCartao) > 19 || $nomeCartao === '' || strlen($validadeCartao) < 4 || strlen($cvvCartao) < 3) {
                $erro = 'Preencha corretamente os dados do cartão de crédito.';
            }
        } else {
            $parcelas = 1;
        }

        if ($erro !== '') {
            render('checkout_view', [
                'itens' => $itens,
                'total' => $total,
                'usuario' => $u,
                'erro' => $erro,
                'old' => $_POST,
                'pagina' => 'carrinho',
                'titulo' => 'Finalizar compra',
            ]);
            return;
        }

        $enderecoCompleto = trim("{$logradouro}, nº {$numero}" . ($bairro ? " - {$bairro}" : '') . " - {$cidade}/{$uf}");

        $mapaItens = [];
        foreach ($itens as $it) {
            $mapaItens[$it['variacao_id']] = $it['quantidade'];
        }

        try {
            $pedidoId = $this->vendaModel->criarPedido(
                (int)$_SESSION['usuario_id'],
                $cpfInformado,
                $cep,
                $enderecoCompleto,
                $forma,
                $parcelas,
                $mapaItens
            );
            unset($_SESSION['carrinho']);
            $msgPgto = $forma === 'pix'
                ? 'Pagamento via Pix confirmado!'
                : "Pagamento aprovado no Cartão em {$parcelas}x!";
            flash('ok', "Pedido #{$pedidoId} realizado com sucesso! {$msgPgto}");
            redirect(is_staff() ? 'admin' : 'meus_pedidos');
        } catch (Throwable $t) {
            render('checkout_view', [
                'itens' => $itens,
                'total' => $total,
                'usuario' => $u,
                'erro' => $t->getMessage(),
                'old' => $_POST,
                'pagina' => 'carrinho',
                'titulo' => 'Finalizar compra',
            ]);
        }
    }

    public function meusPedidos(): void {
        exigir_login();
        if (is_staff()) {
            redirect('admin');
        }
        $pedidos = $this->vendaModel->listarPorUsuario((int)$_SESSION['usuario_id']);
        render('meus_pedidos_view', [
            'pedidos' => $pedidos,
            'pagina' => 'pedidos',
            'titulo' => 'Meus pedidos',
        ]);
    }
}
