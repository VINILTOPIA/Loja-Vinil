<?php
require_once __DIR__ . '/../Model/AdminModel.php';

class AdminController {
    private AdminModel $model;
    public function __construct(private PDO $pdo) { $this->model = new AdminModel($pdo); }

    public function index(): void {
        exigir_staff();
        $balanco = $this->model->balancoFinanceiro();
        render('adm_view', [
            'resumo'        => $this->model->resumo(),
            'balanco'       => $balanco,
            'totais'        => $this->model->totais(),
            'vendas'        => $this->model->ultimasVendas(15),
            'baixo'         => $this->model->estoqueBaixo(),
            'movs'          => $this->model->movimentacoes(12),
            'top'           => $this->model->maisVendidos(5),
            'inventario'    => $this->model->inventarioCompleto(),
            'receitaMensal' => $this->model->receitaMensal(),
            'porCategoria'  => $this->model->estoquePorCategoria(),
            'porPagamento'  => $this->model->pagamentosPorTipo(),
            'pagina'        => 'admin',
            'titulo'        => 'Painel de controle',
        ]);
    }

    public function extratoPdf(): void {
        exigir_staff();
        $autoload = __DIR__ . '/../vendor/autoload.php';
        if (!is_file($autoload)) {
            flash('erro', 'Biblioteca Dompdf não encontrada em vendor/autoload.php. Execute "composer install" na raiz do projeto.');
            redirect('admin');
        }
        require_once $autoload;

        if (!class_exists('\Dompdf\Dompdf')) {
            flash('erro', 'Classe Dompdf\Dompdf indisponível. Verifique a instalação via Composer.');
            redirect('admin');
        }

        $resumo = $this->model->resumo();
        $balanco = $this->model->balancoFinanceiro();
        $totais = $this->model->totais();
        $vendas = $this->model->ultimasVendas(50);
        $entradas = $this->model->listarEntradasFornecedores(50);
        $inventario = $this->model->inventarioCompleto();
        $top = $this->model->maisVendidos(10);
        $receitaMensal = $this->model->receitaMensal();
        $porCategoria = $this->model->estoquePorCategoria();
        $porPagamento = $this->model->pagamentosPorTipo();
        $emitidoPor = $_SESSION['usuario_nome'] ?? 'Equipe Loja-Vinil';

        ob_start();
        require __DIR__ . '/../views/extrato_abnt_pdf_template.php';
        $html = ob_get_clean();

        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'extrato-balanco-loja-vinil-abnt-' . date('Y-m-d') . '.pdf';
        $dompdf->stream($filename, ['Attachment' => true]);
        exit;
    }

    public function consultarCep(): void {
        header('Content-Type: application/json; charset=UTF-8');
        $cep = preg_replace('/\D/', '', $_GET['cep'] ?? '');
        if (strlen($cep) !== 8) {
            echo json_encode(['erro' => 'CEP inválido. Informe 8 dígitos.']);
            return;
        }
        $url = "https://viacep.com.br/ws/{$cep}/json/";
        $raw = null;
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 6,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_USERAGENT => 'LojaVinil-ViaCEP/1.0',
            ]);
            $res = curl_exec($ch);
            if ($res !== false) $raw = $res;
            curl_close($ch);
        }
        if ($raw === null) {
            $ctx = stream_context_create(['http' => ['timeout' => 6, 'header' => "User-Agent: LojaVinil-ViaCEP/1.0\r\n"]]);
            $raw = @file_get_contents($url, false, $ctx) ?: '';
        }
        $data = json_decode($raw, true);
        if (!is_array($data) || !empty($data['erro'])) {
            echo json_encode(['erro' => 'CEP não encontrado na base ViaCEP.']);
            return;
        }
        echo json_encode([
            'cep'        => $data['cep'] ?? $cep,
            'logradouro' => $data['logradouro'] ?? '',
            'bairro'     => $data['bairro'] ?? '',
            'cidade'     => $data['localidade'] ?? '',
            'uf'         => $data['uf'] ?? '',
        ]);
    }

    public function atualizarPedido(): void {
        exigir_staff();
        if (!csrf_ok()) redirect('admin');
        $id = filter_input(INPUT_POST, 'venda_id', FILTER_VALIDATE_INT);
        $statusPedido = $_POST['status_pedido'] ?? 'novo';
        $statusPagamento = $_POST['status_pagamento'] ?? 'pago';

        $validosPedido = ['novo', 'separacao', 'enviado', 'entregue', 'cancelado'];
        $validosPag = ['pago', 'pendente', 'reembolsado'];

        if ($id && in_array($statusPedido, $validosPedido, true) && in_array($statusPagamento, $validosPag, true)) {
            $this->model->atualizarStatusPedido($id, $statusPedido, $statusPagamento);
            flash('ok', "Status do pedido #{$id} atualizado.");
        }
        redirect('admin');
    }

    public function listarCategorias(): void {
        exigir_admin();
        render('categorias_admin_view', [
            'categorias' => $this->model->listarTodasCategorias(),
            'erro'       => '',
            'pagina'     => 'admin',
            'titulo'     => 'Categorias (Gêneros)',
        ]);
    }

    public function salvarCategoria(): void {
        exigir_admin();
        if (!csrf_ok()) redirect('admin_categorias');
        $nome = trim($_POST['nome'] ?? '');
        if ($nome === '' || mb_strlen($nome) > 60) {
            render('categorias_admin_view', [
                'categorias' => $this->model->listarTodasCategorias(),
                'erro'       => 'Informe o nome da categoria/gênero (até 60 caracteres).',
                'pagina'     => 'admin',
                'titulo'     => 'Categorias (Gêneros)',
            ]);
            return;
        }
        if ($this->model->categoriaExiste($nome)) {
            render('categorias_admin_view', [
                'categorias' => $this->model->listarTodasCategorias(),
                'erro'       => 'Já existe uma categoria com esse nome.',
                'pagina'     => 'admin',
                'titulo'     => 'Categorias (Gêneros)',
            ]);
            return;
        }
        $this->model->criarCategoria($nome);
        flash('ok', "Categoria \"{$nome}\" cadastrada e disponível na loja.");
        redirect('admin_categorias');
    }

    public function alterarStatusCategoria(): void {
        exigir_admin();
        if (!csrf_ok()) redirect('admin_categorias');
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $ativo = ($_POST['ativo'] ?? '0') === '1';
        if ($id) {
            $this->model->alterarStatusCategoria($id, $ativo);
            flash('ok', $ativo ? 'Categoria ativada.' : 'Categoria desativada.');
        }
        redirect('admin_categorias');
    }

    public function listarFornecedores(): void {
        exigir_admin();
        render('fornecedores_admin_view', [
            'fornecedores' => $this->model->listarFornecedores(),
            'variacoes'    => $this->model->listarVariacoesDiscos(),
            'entradas'     => $this->model->listarEntradasFornecedores(30),
            'erro'         => '',
            'old'          => [],
            'pagina'       => 'admin',
            'titulo'       => 'Fornecedores e Entradas',
        ]);
    }

    public function salvarFornecedor(): void {
        exigir_admin();
        if (!csrf_ok()) redirect('admin_fornecedores');
        $d = [
            'nome'       => trim($_POST['nome'] ?? ''),
            'cnpj'       => trim($_POST['cnpj'] ?? '') ?: null,
            'contato'    => trim($_POST['contato'] ?? '') ?: null,
            'telefone'   => trim($_POST['telefone'] ?? '') ?: null,
            'email'      => trim($_POST['email'] ?? '') ?: null,
            'cep'        => trim($_POST['cep'] ?? '') ?: null,
            'logradouro' => trim($_POST['logradouro'] ?? '') ?: null,
            'numero'     => trim($_POST['numero'] ?? '') ?: null,
            'bairro'     => trim($_POST['bairro'] ?? '') ?: null,
            'cidade'     => trim($_POST['cidade'] ?? '') ?: null,
            'uf'         => strtoupper(trim($_POST['uf'] ?? '')) ?: null,
        ];
        if ($d['nome'] === '') {
            render('fornecedores_admin_view', [
                'fornecedores' => $this->model->listarFornecedores(),
                'variacoes'    => $this->model->listarVariacoesDiscos(),
                'entradas'     => $this->model->listarEntradasFornecedores(30),
                'erro'         => 'Informe o nome ou razão social do fornecedor.',
                'old'          => $_POST,
                'pagina'       => 'admin',
                'titulo'       => 'Fornecedores e Entradas',
            ]);
            return;
        }
        $this->model->criarFornecedor($d);
        flash('ok', "Fornecedor \"{$d['nome']}\" cadastrado.");
        redirect('admin_fornecedores');
    }

    public function registrarEntradaFornecedor(): void {
        exigir_admin();
        if (!csrf_ok()) redirect('admin_fornecedores');

        $fornecedorId = filter_input(INPUT_POST, 'fornecedor_id', FILTER_VALIDATE_INT);
        $variacaoId = filter_input(INPUT_POST, 'variacao_id', FILTER_VALIDATE_INT);
        $qtd = filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT);
        $custoRaw = trim((string)($_POST['custo_unitario'] ?? '0'));
        if (str_contains($custoRaw, ',')) {
            $custoRaw = str_replace(',', '.', str_replace('.', '', $custoRaw));
        }
        $custo = is_numeric($custoRaw) ? max(0.0, (float)$custoRaw) : 0.0;
        $nota = trim($_POST['numero_nota'] ?? '') ?: null;
        $obs = trim($_POST['observacao'] ?? '') ?: null;

        if (!$fornecedorId || !$variacaoId || !$qtd || $qtd <= 0) {
            render('fornecedores_admin_view', [
                'fornecedores' => $this->model->listarFornecedores(),
                'variacoes'    => $this->model->listarVariacoesDiscos(),
                'entradas'     => $this->model->listarEntradasFornecedores(30),
                'erro'         => 'Selecione o fornecedor, o disco/variação e informe uma quantidade maior que zero.',
                'old'          => $_POST,
                'pagina'       => 'admin',
                'titulo'       => 'Fornecedores e Entradas',
            ]);
            return;
        }

        $this->model->registrarEntradaEstoque([
            'fornecedor_id'  => $fornecedorId,
            'variacao_id'    => $variacaoId,
            'quantidade'     => $qtd,
            'custo_unitario' => $custo,
            'numero_nota'    => $nota,
            'observacao'     => $obs,
        ]);

        flash('ok', "Entrada de {$qtd} unidade(s) registrada e adicionada ao estoque com sucesso.");
        redirect('admin_fornecedores');
    }

    public function alterarStatusFornecedor(): void {
        exigir_admin();
        if (!csrf_ok()) redirect('admin_fornecedores');
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $ativo = ($_POST['ativo'] ?? '0') === '1';
        if ($id) {
            $this->model->alterarStatusFornecedor($id, $ativo);
            flash('ok', $ativo ? 'Fornecedor ativado.' : 'Fornecedor desativado.');
        }
        redirect('admin_fornecedores');
    }
}
