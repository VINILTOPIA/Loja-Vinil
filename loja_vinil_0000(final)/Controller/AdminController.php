<?php
require_once __DIR__ . '/../Model/AdminModel.php';

class AdminController {
    private AdminModel $model;
    public function __construct(private PDO $pdo) { $this->model = new AdminModel($pdo); }

    public function index(): void {
        exigir_staff();
        $top = $this->model->maisVendidos();
        render('adm_view', [
            'resumo'   => $this->model->resumo(),
            'balanco'  => $this->model->balancoFinanceiro(),
            'totais'   => $this->model->totais(),
            'vendas'   => $this->model->ultimasVendas(),
            'baixo'    => $this->model->estoqueBaixo(),
            'movs'     => $this->model->movimentacoes(),
            'entradas' => $this->model->listarEntradas(10),
            'top'      => $top,
            'graficos' => [
                'receita' => $this->model->receitaMensal(),
                'estoque' => $this->model->estoquePorCategoria(),
                'tipos'   => $this->model->pagamentosPorTipo(),
                'top'     => ['labels' => array_column($top, 'nome'),
                              'valores' => array_map('intval', array_column($top, 'qtd'))],
            ],
            'pagina' => 'admin',
            'titulo' => is_admin() ? 'Painel administrativo' : 'Painel do vendedor',
        ]);
    }

    /**
     * Gera o Extrato Gerencial em PDF formatado conforme normas ABNT (NBR 14724 / NBR 6024 / NBR 6027)
     * utilizando Dompdf instalado via Composer (vendor/autoload.php).
     */
    public function extratoPdf(): void {
        exigir_staff();

        $dados = [
            'resumo'        => $this->model->resumo(),
            'balanco'       => $this->model->balancoFinanceiro(),
            'totais'        => $this->model->totais(),
            'inventario'    => $this->model->inventarioCompleto(),
            'fornecedores'  => $this->model->listarFornecedores(),
            'entradas'      => $this->model->listarEntradas(100),
            'vendas'        => $this->model->ultimasVendas(100),
            'baixo'         => $this->model->estoqueBaixo(),
            'movs'          => $this->model->movimentacoes(100),
            'top'           => $this->model->maisVendidos(10),
            'catResumo'     => $this->model->estoquePorCategoria(),
            'pgtoResumo'    => $this->model->pagamentosPorTipo(),
            'receitaMensal' => $this->model->receitaMensal(),
            'emitidoPor'    => $_SESSION['usuario_nome'] ?? 'Administrador',
            'emitidoEm'     => date('d/m/Y \à\s H:i'),
            'anoAtual'      => date('Y'),
        ];

        $autoload = __DIR__ . '/../vendor/autoload.php';
        if (is_file($autoload)) {
            require_once $autoload;
        }

        if (class_exists(\Dompdf\Dompdf::class)) {
            ob_start();
            extract($dados);
            require __DIR__ . '/../views/extrato_abnt_pdf_template.php';
            $html = ob_get_clean();

            $options = new \Dompdf\Options();
            $options->set('isRemoteEnabled', true);
            $options->set('isHtml5ParserEnabled', true);
            $options->set('defaultFont', 'Times-Roman');

            $dompdf = new \Dompdf\Dompdf($options);
            $dompdf->loadHtml($html, 'UTF-8');
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $nomeArquivo = 'Extrato_Gerencial_ABNT_Loja-Vinil_' . date('Y-m-d') . '.pdf';
            $dompdf->stream($nomeArquivo, ['Attachment' => false]);
            exit;
        }

        $dados['composerInstalado'] = false;
        render('extrato_abnt_pdf_template', $dados);
    }

    public function atualizarPedido(): void {
        exigir_staff();
        if (!csrf_ok()) redirect('admin');
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $statusPedido = $_POST['status_pedido'] ?? 'novo';
        $statusPagamento = $_POST['status_pagamento'] ?? 'pago';

        $validosPed = ['novo', 'separacao', 'enviado', 'entregue', 'cancelado'];
        $validosPag = ['pago', 'pendente', 'reembolsado'];

        if ($id && in_array($statusPedido, $validosPed, true) && in_array($statusPagamento, $validosPag, true)) {
            $this->model->atualizarStatusPedido($id, $statusPedido, $statusPagamento);
            flash('ok', "Status do pedido #{$id} atualizado.");
        }
        redirect('admin');
    }

    // --- Categorias (Gêneros Musicais) ---
    public function listarCategorias(): void {
        exigir_admin();
        render('categorias_admin_view', [
            'categorias' => $this->model->listarTodasCategorias(),
            'erro'       => '',
            'old'        => [],
            'pagina'     => 'admin',
            'titulo'     => 'Categorias de Discos',
        ]);
    }

    public function salvarCategoria(): void {
        exigir_admin();
        if (!csrf_ok()) redirect('admin_categorias');
        $nome = trim($_POST['nome'] ?? '');
        if ($nome === '' || mb_strlen($nome) > 100) {
            render('categorias_admin_view', [
                'categorias' => $this->model->listarTodasCategorias(),
                'erro'       => 'Informe o nome da categoria/gênero musical (até 100 caracteres).',
                'old'        => $_POST,
                'pagina'     => 'admin',
                'titulo'     => 'Categorias de Discos',
            ]);
            return;
        }
        if ($this->model->categoriaExiste($nome)) {
            render('categorias_admin_view', [
                'categorias' => $this->model->listarTodasCategorias(),
                'erro'       => 'Esta categoria já está cadastrada.',
                'old'        => $_POST,
                'pagina'     => 'admin',
                'titulo'     => 'Categorias de Discos',
            ]);
            return;
        }
        $this->model->criarCategoria($nome);
        flash('ok', "Categoria \"{$nome}\" criada com sucesso!");
        redirect('admin_categorias');
    }

    public function alterarStatusCategoria(): void {
        exigir_admin();
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (csrf_ok() && $id) {
            $ativo = ($_POST['ativo'] ?? '0') === '1';
            $this->model->alterarStatusCategoria($id, $ativo);
            flash('ok', $ativo ? 'Categoria reativada.' : 'Categoria desativada.');
        }
        redirect('admin_categorias');
    }

    // --- Fornecedores ---
    public function listarFornecedores(): void {
        exigir_admin();
        render('fornecedores_admin_view', [
            'fornecedores' => $this->model->listarFornecedores(),
            'erro'         => '',
            'old'          => [],
            'pagina'       => 'admin',
            'titulo'       => 'Fornecedores & Gravadoras',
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

        if ($d['nome'] === '' || mb_strlen($d['nome']) > 120) {
            render('fornecedores_admin_view', [
                'fornecedores' => $this->model->listarFornecedores(),
                'erro'         => 'Informe a razão social ou nome do fornecedor.',
                'old'          => $_POST,
                'pagina'       => 'admin',
                'titulo'       => 'Fornecedores & Gravadoras',
            ]);
            return;
        }

        $this->model->criarFornecedor($d);
        flash('ok', "Fornecedor \"{$d['nome']}\" cadastrado com sucesso!");
        redirect('admin_fornecedores');
    }

    public function alterarStatusFornecedor(): void {
        exigir_admin();
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (csrf_ok() && $id) {
            $ativo = ($_POST['ativo'] ?? '0') === '1';
            $this->model->alterarStatusFornecedor($id, $ativo);
            flash('ok', $ativo ? 'Fornecedor reativado.' : 'Fornecedor desativado.');
        }
        redirect('admin_fornecedores');
    }

    // --- Entradas de Fornecedores (Estoque de Produtos e Variações) ---
    public function listarEntradas(): void {
        exigir_staff();
        render('entradas_fornecedor_view', [
            'entradas'     => $this->model->listarEntradas(50),
            'fornecedores' => $this->model->listarFornecedoresAtivos(),
            'variacoes'    => $this->model->listarVariacoesParaEntrada(),
            'erro'         => '',
            'old'          => [],
            'pagina'       => 'admin',
            'titulo'       => 'Entrada de Fornecedores',
        ]);
    }

    public function salvarEntradaFornecedor(): void {
        exigir_staff();
        if (!csrf_ok()) redirect('admin_entradas');

        $fornecedorId = filter_input(INPUT_POST, 'fornecedor_id', FILTER_VALIDATE_INT);
        $variacaoId = filter_input(INPUT_POST, 'variacao_id', FILTER_VALIDATE_INT);
        $quantidade = filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT);
        $custoRaw = trim((string)($_POST['custo_unitario'] ?? '0'));
        if (str_contains($custoRaw, ',')) {
            $custoRaw = str_replace(',', '.', str_replace('.', '', $custoRaw));
        }
        $custoUnit = is_numeric($custoRaw) ? (float)$custoRaw : 0.0;
        $numeroNota = trim($_POST['numero_nota'] ?? '') ?: null;
        $observacao = trim($_POST['observacao'] ?? '') ?: null;

        $erro = '';
        if (!$fornecedorId) {
            $erro = 'Selecione o fornecedor da entrada.';
        } elseif (!$variacaoId) {
            $erro = 'Selecione o disco e a variação (Novo, Especial, Seminovo ou Usado).';
        } elseif (!$quantidade || $quantidade <= 0) {
            $erro = 'Informe uma quantidade de entrada maior que zero.';
        } elseif ($custoUnit < 0) {
            $erro = 'Informe um custo unitário válido.';
        }

        if ($erro !== '') {
            render('entradas_fornecedor_view', [
                'entradas'     => $this->model->listarEntradas(50),
                'fornecedores' => $this->model->listarFornecedoresAtivos(),
                'variacoes'    => $this->model->listarVariacoesParaEntrada(),
                'erro'         => $erro,
                'old'          => $_POST,
                'pagina'       => 'admin',
                'titulo'       => 'Entrada de Fornecedores',
            ]);
            return;
        }

        try {
            $entradaId = $this->model->registrarEntradaFornecedor(
                $fornecedorId,
                $variacaoId,
                $quantidade,
                $custoUnit,
                $numeroNota,
                $observacao
            );
            flash('ok', "Entrada #{$entradaId} registrada com sucesso! Estoque atualizado em +{$quantidade} un.");
            redirect('admin_entradas');
        } catch (Throwable $t) {
            render('entradas_fornecedor_view', [
                'entradas'     => $this->model->listarEntradas(50),
                'fornecedores' => $this->model->listarFornecedoresAtivos(),
                'variacoes'    => $this->model->listarVariacoesParaEntrada(),
                'erro'         => 'Erro ao registrar entrada: ' . $t->getMessage(),
                'old'          => $_POST,
                'pagina'       => 'admin',
                'titulo'       => 'Entrada de Fornecedores',
            ]);
        }
    }

    // --- Endpoint Proxy ViaCEP ---
    public function consultarCep(): void {
        header('Content-Type: application/json; charset=utf-8');
        $cep = preg_replace('/\D/', '', (string)($_GET['cep'] ?? ''));
        if (strlen($cep) !== 8) {
            http_response_code(400);
            echo json_encode(['erro' => true, 'mensagem' => 'CEP inválido.']);
            exit;
        }

        $url = "https://viacep.com.br/ws/{$cep}/json/";
        $resp = false;

        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 6,
                CURLOPT_SSL_VERIFYPEER => false,
            ]);
            $resp = curl_exec($ch);
            curl_close($ch);
        } else {
            $ctx = stream_context_create(['http' => ['timeout' => 6]]);
            $resp = @file_get_contents($url, false, $ctx);
        }

        if ($resp === false) {
            http_response_code(502);
            echo json_encode(['erro' => true, 'mensagem' => 'Não foi possível conectar ao ViaCEP.']);
            exit;
        }

        echo $resp;
        exit;
    }
}
