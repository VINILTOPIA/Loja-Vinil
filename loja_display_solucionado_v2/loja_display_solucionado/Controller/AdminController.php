<?php
require_once __DIR__ . '/../Model/AdminModel.php';
require_once __DIR__ . '/../Model/ProdutoModel.php';

class AdminController {
    private AdminModel $model;
    private ProdutoModel $produtoModel;

    public function __construct(private PDO $pdo) {
        $this->model = new AdminModel($pdo);
        $this->produtoModel = new ProdutoModel($pdo);
    }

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

    public function relatorioPdf(): void {
        exigir_staff();
        $top = $this->model->maisVendidos(10);
        render('relatorio_pdf_view', [
            'resumo'   => $this->model->resumo(),
            'balanco'  => $this->model->balancoFinanceiro(),
            'totais'   => $this->model->totais(),
            'produtos' => $this->produtoModel->listarGestao(),
            'vendas'   => $this->model->ultimasVendas(50),
            'baixo'    => $this->model->estoqueBaixo(),
            'movs'     => $this->model->movimentacoes(50),
            'top'      => $top,
            'graficos' => [
                'receita' => $this->model->receitaMensal(),
                'estoque' => $this->model->estoquePorCategoria(),
                'tipos'   => $this->model->pagamentosPorTipo(),
                'top'     => ['labels' => array_column($top, 'nome'),
                              'valores' => array_map('intval', array_column($top, 'qtd'))],
            ],
        ]);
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
}
