<?php
require_once __DIR__ . '/../Model/ProdutoModel.php';

class ProdutoController {
    private ProdutoModel $model;
    public function __construct(private PDO $pdo) { $this->model = new ProdutoModel($pdo); }

    public function listarDiscos(): void {
        $cat = filter_input(INPUT_GET, 'categoria', FILTER_VALIDATE_INT) ?: null;
        $busca = trim($_GET['q'] ?? '');
        render('home_view', [
            'produtos' => $this->model->vitrine($cat, $busca),
            'categorias' => $this->model->categorias(),
            'catAtual' => $cat,
            'busca' => $busca,
            'pagina' => 'home',
            'titulo' => 'Discos de vinil',
        ]);
    }

    public function detalhe(): void {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $produto = $id ? $this->model->buscar($id) : null;
        if (!$produto || !$produto['ativo'] || $produto['tipo'] !== 'vinil') {
            flash('erro', 'Disco não encontrado ou indisponível.');
            redirect('home');
        }
        render('produto_detalhe_view', [
            'produto' => $produto,
            'pagina' => 'home',
            'titulo' => $produto['nome'],
        ]);
    }

    public function listarGestao(): void {
        exigir_admin();
        render('gestao_view', ['produtos' => $this->model->listarGestao(), 'pagina' => 'admin', 'titulo' => 'Gestão de produtos']);
    }

    public function novo(): void {
        exigir_admin();
        render('cadastro_produto_view', $this->dadosForm(null, '', []));
    }

    public function salvar(): void {
        exigir_admin();
        if (!csrf_ok()) redirect('admin_produto_novo');
        [$d, $erro] = $this->coletar(false);
        if ($erro) { render('cadastro_produto_view', $this->dadosForm(null, $erro, $_POST)); return; }
        $this->model->criar($d);
        flash('ok', 'Disco cadastrado com variações (Novo, Especial, Seminovo, Usado) e estoque inicial.');
        redirect('admin_gestao_produtos');
    }

    public function editar(): void {
        exigir_admin();
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $produto = $id ? $this->model->buscar($id) : null;
        if (!$produto) { flash('erro', 'Produto não encontrado.'); redirect('admin_gestao_produtos'); }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!csrf_ok()) redirect('admin_produto_editar', ['id' => $id]);
            [$d, $erro] = $this->coletar(true, $produto);
            if ($erro) { render('cadastro_produto_view', $this->dadosForm($produto, $erro, $_POST)); return; }
            $this->model->atualizar($id, $d);
            flash('ok', 'Disco e variações atualizados com sucesso.');
            redirect('admin_gestao_produtos');
        }
        render('cadastro_produto_view', $this->dadosForm($produto, '', []));
    }

    public function excluir(): void {
        exigir_admin();
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (csrf_ok() && $id) {
            $ativo = ($_POST['ativo'] ?? '0') === '1';
            $this->model->definirAtivo($id, $ativo);
            flash('ok', $ativo ? 'Disco reativado na vitrine.' : 'Disco desativado da vitrine (histórico preservado).');
        }
        redirect('admin_gestao_produtos');
    }

    public function deletarDefinitivo(): void {
        exigir_admin();
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (csrf_ok() && $id) {
            $res = $this->model->excluirDefinitivo($id);
            flash($res['ok'] ? 'ok' : 'erro', $res['msg']);
        }
        redirect('admin_gestao_produtos');
    }

    private function dadosForm(?array $produto, string $erro, array $old): array {
        return [
            'produto'      => $produto,
            'erro'         => $erro,
            'old'          => $old,
            'categorias'   => $this->model->categorias(),
            'fornecedores' => $this->model->fornecedoresAtivos(),
            'pagina'       => 'admin',
            'titulo'       => $produto ? 'Editar disco' : 'Novo disco',
        ];
    }

    private function num($v): float {
        $v = trim((string)$v);
        if (str_contains($v, ',')) $v = str_replace(',', '.', str_replace('.', '', $v));
        return is_numeric($v) ? (float)$v : 0.0;
    }

    private function coletar(bool $edicao, ?array $produto = null): array {
        $nome = trim($_POST['nome'] ?? '');
        $foto = trim($_POST['foto'] ?? '');
        $cat = filter_input(INPUT_POST, 'categoria_id', FILTER_VALIDATE_INT);
        $forn = filter_input(INPUT_POST, 'fornecedor_id', FILTER_VALIDATE_INT) ?: null;
        $anoRaw = trim((string)($_POST['ano_lancamento'] ?? ''));
        $ano = $anoRaw !== '' ? filter_var($anoRaw, FILTER_VALIDATE_INT) : null;

        $d = [
            'nome'           => $nome,
            'descricao'      => trim($_POST['descricao'] ?? ''),
            'tipo'           => 'vinil',
            'marca'          => trim($_POST['marca'] ?? '') ?: null,
            'ano_lancamento' => $ano ?: null,
            'categoria_id'   => $cat,
            'fornecedor_id'  => $forn,
            'foto'           => $foto ?: null,
        ];
        if ($nome === '' || mb_strlen($nome) > 100) return [$d, 'Informe o título do disco (até 100 caracteres).'];
        if ($d['descricao'] === '') return [$d, 'Informe o artista ou banda do disco.'];
        if (!$cat) return [$d, 'Selecione um gênero/categoria.'];
        if ($anoRaw !== '' && ($ano === false || $ano < 1900 || $ano > (int)date('Y') + 1)) {
            return [$d, 'Informe um ano de lançamento válido (ex.: 1973).'];
        }
        if ($foto !== '' && (!filter_var($foto, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $foto)))
            return [$d, 'A capa precisa ser uma URL http(s) válida.'];

        if (!$edicao) {
            $condicoes = ['Novo', 'Especial', 'Seminovo', 'Usado'];
            $fatoresPadrao = ['Novo' => 1.00, 'Especial' => 1.25, 'Seminovo' => 0.80, 'Usado' => 0.60];
            $qtdPadrao = ['Novo' => 5, 'Especial' => 2, 'Seminovo' => 4, 'Usado' => 3];
            $precoBase = $this->num($_POST['preco'] ?? '');
            $min = max(0, (int)(filter_input(INPUT_POST, 'minimo', FILTER_VALIDATE_INT) ?: 2));

            $varsColetadas = [];
            foreach ($condicoes as $cond) {
                $chave = strtolower($cond);
                $inVar = $_POST['var_cond'][$chave] ?? [];
                $pRaw = trim((string)($inVar['preco'] ?? ''));
                $precoVar = $pRaw !== '' ? $this->num($pRaw) : round($precoBase * $fatoresPadrao[$cond], 2);
                $qtdRaw = $inVar['quantidade'] ?? null;
                $qtdVar = ($qtdRaw !== null && $qtdRaw !== '') ? filter_var($qtdRaw, FILTER_VALIDATE_INT) : $qtdPadrao[$cond];

                if ($precoVar <= 0) {
                    return [$d, "Informe um preço válido para a variação {$cond}."];
                }
                if ($qtdVar === false || $qtdVar < 0) {
                    return [$d, "Informe uma quantidade válida em estoque para a variação {$cond}."];
                }
                $varsColetadas[] = [
                    'descricao'  => $cond,
                    'preco'      => $precoVar,
                    'quantidade' => (int)$qtdVar,
                    'minimo'     => $min,
                ];
            }

            $d['variacoes_lista'] = $varsColetadas;
            $d['preco'] = $varsColetadas[0]['preco'];
            $d['quantidade'] = array_sum(array_column($varsColetadas, 'quantidade'));
            $d['minimo'] = $min;
            $d['variacao'] = 'Novo';
            return [$d, ''];
        }

        $d['variacoes'] = [];
        foreach ($produto['variacoes'] as $v) {
            $in = $_POST['variacoes'][$v['id']] ?? null;
            if (!is_array($in)) return [$d, 'Dados de variação ausentes.'];
            $preco = $this->num($in['preco'] ?? '');
            $qtd = filter_var($in['quantidade'] ?? '', FILTER_VALIDATE_INT);
            if ($preco <= 0 || $qtd === false || $qtd < 0) return [$d, 'Confira preço e estoque das variações.'];
            $d['variacoes'][$v['id']] = [
                'descricao'  => trim($in['descricao'] ?? $v['descricao']),
                'preco'      => $preco,
                'quantidade' => $qtd,
                'minimo'     => max(0, (int)($in['minimo'] ?? 0)),
            ];
        }
        return [$d, ''];
    }
}
