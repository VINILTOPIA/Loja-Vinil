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

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS `entrada_estoque` (
              `id` int(11) NOT NULL AUTO_INCREMENT,
              `fornecedor_id` int(11) NOT NULL,
              `variacao_id` int(11) NOT NULL,
              `numero_nota` varchar(40) DEFAULT NULL,
              `quantidade` int(11) NOT NULL,
              `custo_unitario` decimal(10,2) NOT NULL DEFAULT 0.00,
              `valor_total` decimal(10,2) NOT NULL DEFAULT 0.00,
              `observacao` varchar(255) DEFAULT NULL,
              `data_entrada` datetime NOT NULL DEFAULT current_timestamp(),
              PRIMARY KEY (`id`),
              KEY `fk_entrada_fornecedor` (`fornecedor_id`),
              KEY `fk_entrada_variacao` (`variacao_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
        ");

        $colsVariacao = $pdo->query("SHOW COLUMNS FROM variacao")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('condicao_disco', $colsVariacao, true)) {
            $pdo->exec("ALTER TABLE variacao ADD COLUMN condicao_disco ENUM('novo','especial','seminovo','usado') NOT NULL DEFAULT 'novo' AFTER descricao");
        }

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

        $colsProduto = $pdo->query("SHOW COLUMNS FROM produto")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('ano_lancamento', $colsProduto, true)) {
            $pdo->exec("ALTER TABLE produto ADD COLUMN ano_lancamento SMALLINT(4) DEFAULT NULL AFTER marca");
        }
        if (!in_array('fornecedor_id', $colsProduto, true)) {
            $pdo->exec("ALTER TABLE produto ADD COLUMN fornecedor_id INT(11) DEFAULT NULL AFTER categoria_id");
        }
        $pdo->exec("ALTER TABLE produto MODIFY COLUMN tipo ENUM('vinil','vitrola','celular','acessorio') NOT NULL DEFAULT 'vinil'");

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

        if ((int)$pdo->query("SELECT COUNT(*) FROM fornecedor")->fetchColumn() === 0) {
            $insF = $pdo->prepare("INSERT INTO fornecedor (nome, cnpj, contato, telefone, email, cep, logradouro, numero, bairro, cidade, uf, ativo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");
            $insF->execute(['Polysom Prensagens LTDA', '04.123.456/0001-89', 'Carlos Mendes', '(21) 2671-8800', 'comercial@polysom.com.br', '25250-000', 'Rodovia Washington Luiz', '1200', 'Jardim Primavera', 'Duque de Caxias', 'RJ']);
            $insF->execute(['Roc-A-Fella & Universal Importadora', '18.654.321/0001-42', 'Marina Costa', '(11) 3088-4410', 'distribuidora@vinilimport.com.br', '01310-100', 'Avenida Paulista', '1578', 'Bela Vista', 'São Paulo', 'SP']);
            $insF->execute(['Som Livre & Acervo Nacional', '33.987.654/0001-10', 'Roberto Alves', '(21) 3444-9012', 'acervo@somlivredist.com.br', '22775-003', 'Avenida das Américas', '700', 'Barra da Tijuca', 'Rio de Janeiro', 'RJ']);
        }

        $variacoesExtras = [
            [1, 'LP 180g Edição Especial Gatefold', 'especial', 189.90],
            [1, 'LP 180g Seminovo (NM/VG+)', 'seminovo', 114.90],
            [1, 'LP 180g Usado (VG)', 'usado', 79.90],
            [2, 'LP 180g Edição Especial', 'especial', 159.90],
            [2, 'LP Seminovo', 'seminovo', 94.90],
            [2, 'LP Usado', 'usado', 64.90],
            [3, 'LP Duplo Edição Especial', 'especial', 229.90],
            [3, 'LP Duplo Seminovo', 'seminovo', 139.90],
            [3, 'LP Duplo Usado', 'usado', 99.90],
            [4, 'LP Padrão Seminovo', 'seminovo', 89.90],
            [4, 'LP Padrão Usado', 'usado', 59.90],
            [5, 'LP Nacional Edição Especial', 'especial', 134.90],
            [5, 'LP Nacional Seminovo', 'seminovo', 74.90],
            [5, 'LP Nacional Usado', 'usado', 49.90],
        ];
        $chkVar = $pdo->prepare("SELECT id FROM variacao WHERE produto_id = ? AND descricao = ? LIMIT 1");
        $chkProd = $pdo->prepare("SELECT COUNT(*) FROM produto WHERE id = ?");
        $insVar = $pdo->prepare("INSERT INTO variacao (produto_id, descricao, condicao_disco, preco) VALUES (?, ?, ?, ?)");
        foreach ($variacoesExtras as [$pid, $desc, $cond, $prc]) {
            $chkProd->execute([$pid]);
            if ((int)$chkProd->fetchColumn() > 0) {
                $chkVar->execute([$pid, $desc]);
                if (!$chkVar->fetchColumn()) {
                    $insVar->execute([$pid, $desc, $cond, $prc]);
                }
            }
        }
        $pdo->exec("INSERT IGNORE INTO estoque (variacao_id, quantidade, minimo) SELECT id, 6, 2 FROM variacao");

        if ((int)$pdo->query("SELECT COUNT(*) FROM entrada_estoque")->fetchColumn() === 0) {
            $v1 = (int)$pdo->query("SELECT id FROM variacao WHERE id = 1")->fetchColumn();
            $v5 = (int)$pdo->query("SELECT id FROM variacao WHERE id = 5")->fetchColumn();
            $f1 = (int)$pdo->query("SELECT id FROM fornecedor WHERE id = 1")->fetchColumn();
            $f2 = (int)$pdo->query("SELECT id FROM fornecedor WHERE id = 2")->fetchColumn();
            if ($v1 && $f2) {
                $pdo->prepare("INSERT INTO entrada_estoque (id, fornecedor_id, variacao_id, numero_nota, quantidade, custo_unitario, valor_total, observacao, data_entrada) VALUES (501, ?, ?, 'NF-00412', 10, 78.00, 780.00, 'Lote inicial prensagem 180g importada', NOW() - INTERVAL 6 DAY)")->execute([$f2, $v1]);
                $pdo->prepare("INSERT INTO movimento_estoque (variacao_id, tipo, quantidade, origem, origem_id, data) VALUES (?, 'entrada', 10, 'entrada', 501, NOW() - INTERVAL 6 DAY)")->execute([$v1]);
            }
            if ($v5 && $f1) {
                $pdo->prepare("INSERT INTO entrada_estoque (id, fornecedor_id, variacao_id, numero_nota, quantidade, custo_unitario, valor_total, observacao, data_entrada) VALUES (502, ?, ?, 'NF-00895', 12, 49.50, 594.00, 'Reposição catálogo MPB nacional', NOW() - INTERVAL 4 DAY)")->execute([$f1, $v5]);
                $pdo->prepare("INSERT INTO movimento_estoque (variacao_id, tipo, quantidade, origem, origem_id, data) VALUES (?, 'entrada', 12, 'entrada', 502, NOW() - INTERVAL 4 DAY)")->execute([$v5]);
            }
        }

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
