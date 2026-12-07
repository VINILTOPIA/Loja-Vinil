<?php
require_once __DIR__ . '/../Model/ProdutoModel.php';

class ProdutoController {
    private ProdutoModel $model;
    public function __construct(private PDO $pdo) { $this->model = new ProdutoModel($pdo); }

    public function listarDiscos(): void {
        $cat = filter_input(INPUT_GET, 'categoria', FILTER_VALIDATE_INT) ?: null;
        $busca = trim($_GET['busca'] ?? '');
        $dados = [
            'produtos' => $this->model->vitrine($cat, $busca),
            'categorias' => $this->model->categorias(),
            'catAtual' => $cat,
            'busca' => $busca,
        ];
        if (isset($_GET['parcial'])) {
            require __DIR__ . '/../views/partials/vitrine.php';
            return;
        }
        render('home_view', $dados + ['pagina' => 'home', 'titulo' => 'Discos de Vinil']);
    }

    public function detalhe(): void {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $produto = $id ? $this->model->buscar($id) : null;
        if (!$produto) {
            flash('erro', 'Disco não encontrado.');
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
        render('gestao_view', [
            'produtos' => $this->model->listarGestao(),
            'pagina' => 'admin',
            'titulo' => 'Gestão de discos',
        ]);
    }

    public function novo(): void {
        exigir_admin();
        $this->renderForm(['id' => 0, 'nome' => '', 'descricao' => '', 'marca' => '', 'ano_lancamento' => date('Y'), 'foto' => '',
                           'categoria_id' => 0, 'variacoes' => [['id' => 0, 'descricao' => 'LP Padrão', 'preco' => '', 'estoque' => 10, 'minimo' => 2]]], []);
    }

    public function editar(): void {
        exigir_admin();
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $p = $id ? $this->model->buscar($id) : null;
        if (!$p) redirect('admin_gestao_produtos');
        $this->renderForm($p, []);
    }

    public function salvar(): void {
        exigir_admin();
        if (!csrf_ok()) redirect('admin_gestao_produtos');
        $id = (int)($_POST['id'] ?? 0);
        $anoRaw = trim($_POST['ano_lancamento'] ?? '');
        $anoVal = ($anoRaw !== '' && ctype_digit($anoRaw)) ? (int)$anoRaw : null;

        $d = [
            'nome' => trim($_POST['nome'] ?? ''),
            'descricao' => trim($_POST['descricao'] ?? ''),
            'marca' => trim($_POST['marca'] ?? ''),
            'ano_lancamento' => $anoVal,
            'foto' => $this->tratarFoto($_POST['foto_atual'] ?? ''),
            'categoria_id' => (int)($_POST['categoria_id'] ?? 0),
        ];
        $erros = [];
        if ($d['nome'] === '') $erros[] = 'Informe o nome do álbum.';
        if ($d['categoria_id'] <= 0) $erros[] = 'Escolha o gênero musical.';
        if ($anoVal !== null && ($anoVal < 1900 || $anoVal > (int)date('Y') + 1)) {
            $erros[] = 'Informe um ano de lançamento válido (entre 1900 e ' . ((int)date('Y') + 1) . ').';
        }

        if ($id === 0) {
            $d['variacao'] = trim($_POST['variacao'] ?? 'LP Padrão') ?: 'LP Padrão';
            $d['preco'] = (float)str_replace(',', '.', $_POST['preco'] ?? 0);
            $d['quantidade'] = max(0, (int)($_POST['quantidade'] ?? 0));
            $d['minimo'] = max(0, (int)($_POST['minimo'] ?? 2));
            if ($d['preco'] <= 0) $erros[] = 'Informe um preço válido.';
            if ($erros) {
                $this->renderForm($d + ['id' => 0, 'variacoes' => [['id' => 0, 'descricao' => $d['variacao'],
                    'preco' => $d['preco'], 'estoque' => $d['quantidade'], 'minimo' => $d['minimo']]]], $erros);
                return;
            }
            $this->model->criar($d);
            flash('ok', 'Disco cadastrado no catálogo.');
        } else {
            $d['variacoes'] = [];
            foreach ($_POST['var'] ?? [] as $vid => $v) {
                $preco = (float)str_replace(',', '.', $v['preco'] ?? 0);
                if ($preco <= 0) $erros[] = 'Todo formato precisa ter preço maior que zero.';
                $d['variacoes'][(int)$vid] = [
                    'descricao' => trim($v['descricao'] ?? 'LP Padrão') ?: 'LP Padrão',
                    'preco' => $preco,
                    'quantidade' => max(0, (int)($v['quantidade'] ?? 0)),
                    'minimo' => max(0, (int)($v['minimo'] ?? 2)),
                ];
            }
            if ($erros) {
                $this->renderForm($d + ['id' => $id], $erros);
                return;
            }
            $this->model->atualizar($id, $d);
            flash('ok', 'Disco atualizado com sucesso.');
        }
        redirect('admin_gestao_produtos');
    }

    public function excluir(): void {
        exigir_admin();
        if (!csrf_ok()) redirect('admin_gestao_produtos');
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $ativo = (bool)($_POST['ativo'] ?? 0);
        if ($id) {
            $this->model->definirAtivo($id, $ativo);
            flash('ok', $ativo ? 'Disco reativado na vitrine.' : 'Disco ocultado da vitrine.');
        }
        redirect('admin_gestao_produtos');
    }

    public function deletarDefinitivo(): void {
        exigir_admin();
        if (!csrf_ok()) redirect('admin_gestao_produtos');
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $res = $this->model->excluirDefinitivo($id);
            flash($res['ok'] ? 'ok' : 'erro', $res['msg']);
        }
        redirect('admin_gestao_produtos');
    }

    private function renderForm(array $p, array $erros): void {
        render('cadastro_produto_view', [
            'p' => $p,
            'erros' => $erros,
            'categorias' => $this->model->categorias(),
            'pagina' => 'admin',
            'titulo' => ($p['id'] ?? 0) ? 'Editar disco' : 'Novo disco',
        ]);
    }

    private function tratarFoto(string $atual): string {
        $url = trim($_POST['foto_url'] ?? '');
        if (!empty($_FILES['foto_arquivo']['tmp_name'])) {
            $f = $_FILES['foto_arquivo'];
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
            $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
            if ($ext && $f['size'] <= 2 * 1024 * 1024) {
                $nome = 'disco_' . bin2hex(random_bytes(8)) . '.' . $ext;
                move_uploaded_file($f['tmp_name'], __DIR__ . '/../views/img/' . $nome);
                return $nome;
            }
        }
        return $url !== '' ? $url : $atual;
    }
}
