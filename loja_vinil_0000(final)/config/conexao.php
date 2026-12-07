<?php
// Conexão PDO única do sistema com auto-reparo, migração e saneamento exclusivo para loja de discos de vinil.
$host = 'localhost';
$dbname = 'loja_display';
$username = 'root';
$password = '';

if (is_file(__DIR__ . '/local.php')) {
    require __DIR__ . '/local.php';
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    try {
        $pdoRoot = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        $pdoRoot->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $e2) {
        error_log($e->getMessage());
        die('Erro de conexão com o banco de dados. Confira config/local.php ou importe database/banco_completo.sql.');
    }
}

(function (PDO $pdo) {
    try {
        $temCategoria = (bool)$pdo->query("SHOW TABLES LIKE 'categoria'")->fetchColumn();
        if (!$temCategoria) {
            $sqlFile = __DIR__ . '/../database/banco_infinityfree.sql';
            if (is_file($sqlFile)) {
                $sql = file_get_contents($sqlFile);
                $sql = preg_replace('/^--.*$/m', '', $sql);
                $sql = preg_replace('/\/\*!.*?\*\//s', '', $sql);
                foreach (array_filter(array_map('trim', explode(';', $sql))) as $stmt) {
                    if ($stmt !== '' && stripos($stmt, 'START TRANSACTION') !== 0 && stripos($stmt, 'COMMIT') !== 0 && stripos($stmt, 'SET ') !== 0) {
                        $pdo->exec($stmt);
                    }
                }
            }
            return;
        }

        // Tabela de fornecedores
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS `fornecedor` (
              `id` int(11) NOT NULL AUTO_INCREMENT,
              `nome` varchar(120) NOT NULL,
              `cnpj` varchar(20) DEFAULT NULL,
              `contato` varchar(100) DEFAULT NULL,
              `telefone` varchar(25) DEFAULT NULL,
              `email` varchar(120) DEFAULT NULL,
              `cep` varchar(10) DEFAULT NULL,
              `logradouro` varchar(160) DEFAULT NULL,
              `numero` varchar(20) DEFAULT NULL,
              `bairro` varchar(100) DEFAULT NULL,
              `cidade` varchar(100) DEFAULT NULL,
              `uf` char(2) DEFAULT NULL,
              `ativo` tinyint(1) NOT NULL DEFAULT 1,
              PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
        ");

        // Tabela de entradas de fornecedores (nota/lote, valor de custo, observação)
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS `entrada_fornecedor` (
              `id` int(11) NOT NULL AUTO_INCREMENT,
              `fornecedor_id` int(11) NOT NULL,
              `variacao_id` int(11) NOT NULL,
              `numero_nota` varchar(60) DEFAULT NULL,
              `quantidade` int(11) NOT NULL,
              `custo_unitario` decimal(10,2) NOT NULL DEFAULT 0.00,
              `custo_total` decimal(10,2) NOT NULL DEFAULT 0.00,
              `observacao` varchar(255) DEFAULT NULL,
              `data_entrada` datetime NOT NULL DEFAULT current_timestamp(),
              PRIMARY KEY (`id`),
              KEY `fk_entrada_forn` (`fornecedor_id`),
              KEY `fk_entrada_var` (`variacao_id`),
              CONSTRAINT `fk_entrada_forn` FOREIGN KEY (`fornecedor_id`) REFERENCES `fornecedor` (`id`) ON UPDATE CASCADE,
              CONSTRAINT `fk_entrada_var` FOREIGN KEY (`variacao_id`) REFERENCES `variacao` (`id`) ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
        ");

        // Colunas em usuario
        $colsUsuario = $pdo->query("SHOW COLUMNS FROM usuario")->fetchAll(PDO::FETCH_COLUMN);
        foreach ([
            'cpf' => "ALTER TABLE usuario ADD COLUMN cpf VARCHAR(20) DEFAULT NULL AFTER email",
            'cep' => "ALTER TABLE usuario ADD COLUMN cep VARCHAR(10) DEFAULT NULL AFTER cpf",
            'logradouro' => "ALTER TABLE usuario ADD COLUMN logradouro VARCHAR(160) DEFAULT NULL AFTER cep",
            'numero' => "ALTER TABLE usuario ADD COLUMN numero VARCHAR(20) DEFAULT NULL AFTER logradouro",
            'complemento' => "ALTER TABLE usuario ADD COLUMN complemento VARCHAR(80) DEFAULT NULL AFTER numero",
            'bairro' => "ALTER TABLE usuario ADD COLUMN bairro VARCHAR(100) DEFAULT NULL AFTER complemento",
            'cidade' => "ALTER TABLE usuario ADD COLUMN cidade VARCHAR(100) DEFAULT NULL AFTER bairro",
            'uf' => "ALTER TABLE usuario ADD COLUMN uf CHAR(2) DEFAULT NULL AFTER cidade",
        ] as $col => $ddl) {
            if (!in_array($col, $colsUsuario, true)) {
                $pdo->exec($ddl);
            }
        }
        $pdo->exec("ALTER TABLE usuario MODIFY COLUMN perfil ENUM('admin','vendedor','cliente') NOT NULL DEFAULT 'cliente'");

        // Colunas em produto
        $colsProduto = $pdo->query("SHOW COLUMNS FROM produto")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('ano_lancamento', $colsProduto, true)) {
            $pdo->exec("ALTER TABLE produto ADD COLUMN ano_lancamento SMALLINT(4) DEFAULT NULL AFTER marca");
        }
        if (!in_array('fornecedor_id', $colsProduto, true)) {
            $pdo->exec("ALTER TABLE produto ADD COLUMN fornecedor_id INT(11) DEFAULT NULL AFTER categoria_id");
        }
        $pdo->exec("ALTER TABLE produto MODIFY COLUMN tipo ENUM('vinil','vitrola','celular','acessorio') NOT NULL DEFAULT 'vinil'");

        // Colunas em movimento_estoque (fornecedor_id, custo_unitario, observacao)
        $colsMov = $pdo->query("SHOW COLUMNS FROM movimento_estoque")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('fornecedor_id', $colsMov, true)) {
            $pdo->exec("ALTER TABLE movimento_estoque ADD COLUMN fornecedor_id INT(11) DEFAULT NULL AFTER variacao_id");
        }
        if (!in_array('custo_unitario', $colsMov, true)) {
            $pdo->exec("ALTER TABLE movimento_estoque ADD COLUMN custo_unitario DECIMAL(10,2) DEFAULT NULL AFTER quantidade");
        }
        if (!in_array('observacao', $colsMov, true)) {
            $pdo->exec("ALTER TABLE movimento_estoque ADD COLUMN observacao VARCHAR(255) DEFAULT NULL AFTER origem_id");
        }

        // Colunas em venda
        $colsVenda = $pdo->query("SHOW COLUMNS FROM venda")->fetchAll(PDO::FETCH_COLUMN);
        foreach ([
            'cpf_comprador' => "ALTER TABLE venda ADD COLUMN cpf_comprador VARCHAR(20) DEFAULT NULL AFTER usuario_id",
            'cep_entrega' => "ALTER TABLE venda ADD COLUMN cep_entrega VARCHAR(10) DEFAULT NULL AFTER cpf_comprador",
            'endereco_entrega' => "ALTER TABLE venda ADD COLUMN endereco_entrega VARCHAR(255) DEFAULT NULL AFTER cep_entrega",
            'forma_pagamento' => "ALTER TABLE venda ADD COLUMN forma_pagamento ENUM('pix','boleto','cartao') NOT NULL DEFAULT 'pix'",
            'parcelas' => "ALTER TABLE venda ADD COLUMN parcelas TINYINT(4) NOT NULL DEFAULT 1",
            'status_pedido' => "ALTER TABLE venda ADD COLUMN status_pedido ENUM('novo','separacao','enviado','entregue','cancelado') NOT NULL DEFAULT 'novo'",
            'status_pagamento' => "ALTER TABLE venda ADD COLUMN status_pagamento ENUM('pago','pendente','reembolsado') NOT NULL DEFAULT 'pago'",
        ] as $col => $ddl) {
            if (!in_array($col, $colsVenda, true)) {
                $pdo->exec($ddl);
            }
        }

        // Seed inicial de fornecedores
        if ((int)$pdo->query("SELECT COUNT(*) FROM fornecedor")->fetchColumn() === 0) {
            $insF = $pdo->prepare("INSERT INTO fornecedor (nome, cnpj, contato, telefone, email, cep, logradouro, numero, bairro, cidade, uf, ativo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");
            $insF->execute(['Polysom Prensagens LTDA', '04.123.456/0001-89', 'Carlos Mendes', '(21) 2671-8800', 'comercial@polysom.com.br', '25250-000', 'Rodovia Washington Luiz', '1200', 'Jardim Primavera', 'Duque de Caxias', 'RJ']);
            $insF->execute(['Roc-A-Fella & Universal Importadora', '18.654.321/0001-42', 'Marina Costa', '(11) 3088-4410', 'distribuidora@vinilimport.com.br', '01310-100', 'Avenida Paulista', '1578', 'Bela Vista', 'São Paulo', 'SP']);
            $insF->execute(['Som Livre & Acervo Nacional', '33.987.654/0001-10', 'Roberto Alves', '(21) 3444-9012', 'acervo@somlivredist.com.br', '22775-003', 'Avenida das Américas', '700', 'Barra da Tijuca', 'Rio de Janeiro', 'RJ']);
        }

        // Remove qualquer item legado não-vinil
        $naoVinilIds = $pdo->query("
            SELECT DISTINCT p.id
            FROM produto p
            LEFT JOIN categoria c ON c.id = p.categoria_id
            WHERE p.tipo <> 'vinil'
               OR c.nome IN ('iPhone', 'Motorola', 'Samsung', 'Acessórios', 'Celulares', 'Smartphones')
               OR p.nome LIKE '%iPhone%'
               OR p.nome LIKE '%Galaxy%'
               OR p.nome LIKE '%Moto G%'
               OR p.nome LIKE '%Motorola%'
               OR p.nome LIKE '%Samsung%'
               OR p.nome LIKE '%Xiaomi%'
               OR p.nome LIKE '%Carregador%'
               OR p.nome LIKE '%Capinha%'
               OR p.nome LIKE '%Fone%'
        ")->fetchAll(PDO::FETCH_COLUMN);

        if (!empty($naoVinilIds)) {
            $inP = implode(',', array_map('intval', $naoVinilIds));
            $varIds = $pdo->query("SELECT id FROM variacao WHERE produto_id IN ($inP)")->fetchAll(PDO::FETCH_COLUMN);
            if (!empty($varIds)) {
                $inV = implode(',', array_map('intval', $varIds));
                $vendaIds = $pdo->query("SELECT DISTINCT venda_id FROM venda_item WHERE variacao_id IN ($inV)")->fetchAll(PDO::FETCH_COLUMN);
                $pdo->exec("DELETE FROM entrada_fornecedor WHERE variacao_id IN ($inV)");
                $pdo->exec("DELETE FROM movimento_estoque WHERE variacao_id IN ($inV)");
                $pdo->exec("DELETE FROM venda_item WHERE variacao_id IN ($inV)");
                $pdo->exec("DELETE FROM estoque WHERE variacao_id IN ($inV)");
                $pdo->exec("DELETE FROM variacao WHERE id IN ($inV)");
                if (!empty($vendaIds)) {
                    $inS = implode(',', array_map('intval', $vendaIds));
                    $pdo->exec("DELETE FROM venda WHERE id IN ($inS) AND id NOT IN (SELECT DISTINCT venda_id FROM venda_item)");
                }
            }
            $pdo->exec("DELETE FROM produto WHERE id IN ($inP)");
        }

        $pdo->exec("DELETE FROM categoria WHERE nome IN ('iPhone', 'Motorola', 'Samsung', 'Acessórios', 'Celulares', 'Smartphones') AND id NOT IN (SELECT DISTINCT categoria_id FROM produto)");

        // Garante que todo produto de vinil tenha as 4 variações padrão (Novo, Especial, Seminovo, Usado)
        $condicoesPadrao = [
            ['Novo', 1.00, 5],
            ['Especial', 1.25, 2],
            ['Seminovo', 0.80, 4],
            ['Usado', 0.60, 3],
        ];
        $produtosVinil = $pdo->query("SELECT id FROM produto WHERE tipo = 'vinil'")->fetchAll(PDO::FETCH_COLUMN);
        foreach ($produtosVinil as $pid) {
            $pid = (int)$pid;
            $varsAtuais = $pdo->prepare("SELECT id, descricao, preco FROM variacao WHERE produto_id = ? ORDER BY id");
            $varsAtuais->execute([$pid]);
            $listaV = $varsAtuais->fetchAll();

            $precoBase = !empty($listaV) ? (float)$listaV[0]['preco'] : 149.90;
            $descricoesExistentes = array_map(fn($x) => mb_strtolower(trim($x['descricao'])), $listaV);

            // Se a única variação tiver nome genérico antigo (ex.: LP Padrão / LP 180g / LP Duplo), renomeia a primeira para Novo e cria Especial, Seminovo e Usado
            if (count($listaV) === 1 && !in_array(mb_strtolower($listaV[0]['descricao']), ['novo', 'especial', 'seminovo', 'usado'], true)) {
                $v0Id = (int)$listaV[0]['id'];
                $pdo->prepare("UPDATE variacao SET descricao = 'Novo', preco = ? WHERE id = ?")->execute([round($precoBase, 2), $v0Id]);
                $descricoesExistentes = ['novo'];
            }

            foreach ($condicoesPadrao as [$rotulo, $fator, $qtdPadrao]) {
                if (!in_array(mb_strtolower($rotulo), $descricoesExistentes, true)) {
                    $precoCalc = round($precoBase * $fator, 2);
                    $insV = $pdo->prepare("INSERT INTO variacao (produto_id, descricao, preco) VALUES (?, ?, ?)");
                    $insV->execute([$pid, $rotulo, $precoCalc]);
                    $novoVid = (int)$pdo->lastInsertId();
                    $pdo->prepare("INSERT INTO estoque (variacao_id, quantidade, minimo) VALUES (?, ?, 2) ON DUPLICATE KEY UPDATE quantidade = quantidade")->execute([$novoVid, $qtdPadrao]);
                }
            }

            // Garante registro em estoque para todas as variações do produto
            $todasV = $pdo->prepare("SELECT id FROM variacao WHERE produto_id = ?");
            $todasV->execute([$pid]);
            foreach ($todasV->fetchAll(PDO::FETCH_COLUMN) as $vid) {
                $pdo->prepare("INSERT IGNORE INTO estoque (variacao_id, quantidade, minimo) VALUES (?, 4, 2)")->execute([(int)$vid]);
            }
        }

        // Seed inicial de entradas de fornecedores se vazio
        if ((int)$pdo->query("SELECT COUNT(*) FROM entrada_fornecedor")->fetchColumn() === 0) {
            $primeiraVar = $pdo->query("SELECT v.id, v.preco, p.fornecedor_id FROM variacao v JOIN produto p ON p.id = v.produto_id WHERE p.tipo = 'vinil' AND v.descricao = 'Novo' LIMIT 1")->fetch();
            if ($primeiraVar) {
                $fid = (int)($primeiraVar['fornecedor_id'] ?: 1);
                $vid = (int)$primeiraVar['id'];
                $custoUnit = round((float)$primeiraVar['preco'] * 0.55, 2);
                $qtdEnt = 10;
                $custoTot = round($custoUnit * $qtdEnt, 2);
                $pdo->prepare("INSERT INTO entrada_fornecedor (fornecedor_id, variacao_id, numero_nota, quantidade, custo_unitario, custo_total, observacao, data_entrada) VALUES (?, ?, 'NF-00104', ?, ?, ?, 'Lote inicial de prensagens', NOW())")
                    ->execute([$fid, $vid, $qtdEnt, $custoUnit, $custoTot]);
                $pdo->prepare("INSERT INTO movimento_estoque (variacao_id, fornecedor_id, tipo, quantidade, custo_unitario, origem, origem_id, observacao, data) VALUES (?, ?, 'entrada', ?, ?, 'entrada', LAST_INSERT_ID(), 'NF-00104', NOW())")
                    ->execute([$vid, $fid, $qtdEnt, $custoUnit]);
            }
        }

        // Usuários padrão
        $chkAdmin = $pdo->prepare("SELECT COUNT(*) FROM usuario WHERE email = ?");
        $chkAdmin->execute(['admin@vinil.com']);
        if ((int)$chkAdmin->fetchColumn() === 0) {
            $insU = $pdo->prepare("INSERT INTO usuario (nome, email, cpf, senha, perfil, ativo) VALUES (?, ?, ?, ?, ?, 1)");
            $insU->execute(['Administrador', 'admin@vinil.com', null, '123456', 'admin']);
            $insU->execute(['Vendedor', 'vendedor@vinil.com', null, '123456', 'vendedor']);
            $insU->execute(['Cliente Demonstração', 'cliente@vinil.com', '529.982.247-25', '123456', 'cliente']);
        }
    } catch (Throwable $e) {
        error_log('Auto-migração Loja-Vinil: ' . $e->getMessage());
    }
})($pdo);

return $pdo;
