<?php
// Conexão PDO única do sistema com auto-reparo de schema (migração automática segura).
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
    // Tenta criar o banco automaticamente caso ainda não exista (ambiente local XAMPP)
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

// Auto-instalação e migração automática: garante tabelas, colunas novas (cpf, ano_lancamento, etc.) e catálogo inicial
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

        // Migração automática caso o banco antigo (de celulares/acessórios) já exista no MySQL
        $colsUsuario = $pdo->query("SHOW COLUMNS FROM usuario")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('cpf', $colsUsuario, true)) {
            $pdo->exec("ALTER TABLE usuario ADD COLUMN cpf VARCHAR(14) DEFAULT NULL AFTER email");
        }
        $pdo->exec("ALTER TABLE usuario MODIFY COLUMN perfil ENUM('admin','vendedor','cliente') NOT NULL DEFAULT 'cliente'");

        $colsProduto = $pdo->query("SHOW COLUMNS FROM produto")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('ano_lancamento', $colsProduto, true)) {
            $pdo->exec("ALTER TABLE produto ADD COLUMN ano_lancamento SMALLINT(4) DEFAULT NULL AFTER marca");
        }
        $pdo->exec("ALTER TABLE produto MODIFY COLUMN tipo ENUM('vinil','vitrola','celular','acessorio') NOT NULL DEFAULT 'vinil'");

        $colsVenda = $pdo->query("SHOW COLUMNS FROM venda")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('cpf_comprador', $colsVenda, true)) {
            $pdo->exec("ALTER TABLE venda ADD COLUMN cpf_comprador VARCHAR(14) DEFAULT NULL AFTER usuario_id");
        }
        if (!in_array('forma_pagamento', $colsVenda, true)) {
            $pdo->exec("ALTER TABLE venda ADD COLUMN forma_pagamento ENUM('pix','boleto','cartao') NOT NULL DEFAULT 'pix'");
        }
        if (!in_array('parcelas', $colsVenda, true)) {
            $pdo->exec("ALTER TABLE venda ADD COLUMN parcelas TINYINT(4) NOT NULL DEFAULT 1");
        }
        if (!in_array('status_pedido', $colsVenda, true)) {
            $pdo->exec("ALTER TABLE venda ADD COLUMN status_pedido ENUM('novo','separacao','enviado','entregue','cancelado') NOT NULL DEFAULT 'novo'");
        }
        if (!in_array('status_pagamento', $colsVenda, true)) {
            $pdo->exec("ALTER TABLE venda ADD COLUMN status_pagamento ENUM('pago','pendente','reembolsado') NOT NULL DEFAULT 'pago'");
        }

        // Garante que existam usuários padrão de acesso (admin@vinil.com, vendedor@vinil.com, cliente@vinil.com)
        $chkAdmin = $pdo->prepare("SELECT COUNT(*) FROM usuario WHERE email = ?");
        $chkAdmin->execute(['admin@vinil.com']);
        if ((int)$chkAdmin->fetchColumn() === 0) {
            $insU = $pdo->prepare("INSERT INTO usuario (nome, email, cpf, senha, perfil, ativo) VALUES (?, ?, ?, ?, ?, 1)");
            $insU->execute(['Administrador', 'admin@vinil.com', null, '123456', 'admin']);
            $insU->execute(['Vendedor', 'vendedor@vinil.com', null, '123456', 'vendedor']);
            $insU->execute(['Cliente Demonstração', 'cliente@vinil.com', '529.982.247-25', '123456', 'cliente']);
        }

        // Se o banco ainda tiver categorias antigas (iPhone, Motorola, Samsung) e zero discos ativos, popula automaticamente os discos de vinil
        $qtdVinis = (int)$pdo->query("SELECT COUNT(*) FROM produto WHERE tipo = 'vinil' AND ativo = 1")->fetchColumn();
        if ($qtdVinis === 0) {
            // Desativa categorias antigas que não são de música
            $pdo->exec("UPDATE categoria SET ativo = 0 WHERE nome IN ('iPhone', 'Motorola', 'Samsung', 'Acessórios', 'Celulares')");
            $generos = ['Rock', 'Pop', 'Hip Hop', 'MPB', 'Eletrônica'];
            $catIds = [];
            foreach ($generos as $g) {
                $s = $pdo->prepare("SELECT id FROM categoria WHERE nome = ? LIMIT 1");
                $s->execute([$g]);
                $cid = $s->fetchColumn();
                if ($cid) {
                    $pdo->prepare("UPDATE categoria SET ativo = 1 WHERE id = ?")->execute([$cid]);
                    $catIds[$g] = (int)$cid;
                } else {
                    $pdo->prepare("INSERT INTO categoria (nome, ativo) VALUES (?, 1)")->execute([$g]);
                    $catIds[$g] = (int)$pdo->lastInsertId();
                }
            }

            $discosSeed = [
                ['Rock', 'The Dark Side of the Moon', 'Pink Floyd', 'Harvest', 1973, 'https://upload.wikimedia.org/wikipedia/pt/3/3b/Dark_Side_of_the_Moon.png', 'LP 180g Remasterizado', 149.90, 12],
                ['Rock', 'Back in Black', 'AC/DC', 'Atlantic', 1980, 'https://upload.wikimedia.org/wikipedia/commons/b/b9/Back_in_Black_by_ACDC_Portuguese_single.jpg', 'LP 180g', 129.90, 10],
                ['Rock', 'Appetite for Destruction', "Guns N' Roses", 'Geffen', 1987, 'https://upload.wikimedia.org/wikipedia/pt/0/06/Appetite_for_Destruction.jpg', 'LP Duplo 180g', 139.90, 8],
                ['Rock', 'Abbey Road', 'The Beatles', 'Apple Records', 1969, 'https://upload.wikimedia.org/wikipedia/pt/3/3d/Abbey_Road.jpg', 'LP 180g Stereo', 169.90, 9],
                ['Pop', 'Thriller', 'Michael Jackson', 'Epic', 1982, 'https://upload.wikimedia.org/wikipedia/pt/3/30/Michael_Jackson_-_Thriller.jpg', 'LP Duplo', 189.90, 14],
                ['Pop', 'Bad', 'Michael Jackson', 'Epic', 1987, 'https://upload.wikimedia.org/wikipedia/pt/5/51/Michael_Jackson_-_Bad.png', 'LP Padrão', 179.90, 7],
                ['Pop', '1989', 'Taylor Swift', 'Big Machine', 2014, 'https://upload.wikimedia.org/wikipedia/pt/c/c3/1989_de_Taylor_Swift.jpg', 'LP Duplo Crystal', 229.90, 6],
                ['Pop', 'Like a Virgin', 'Madonna', 'Sire', 1984, 'https://upload.wikimedia.org/wikipedia/pt/6/60/Capa_do_%C3%A1lbum_Like_a_Virgin.jpg', 'LP Padrão', 149.90, 8],
                ['Pop', 'After Hours', 'The Weeknd', 'XO/Republic', 2020, 'https://upload.wikimedia.org/wikipedia/pt/c/c1/The_Weeknd_-_After_Hours.png', 'LP Duplo', 219.90, 9],
                ['Pop', 'Future Nostalgia', 'Dua Lipa', 'Warner', 2020, 'https://upload.wikimedia.org/wikipedia/pt/c/c7/Dua_Lipa_-_Future_Nostalgia.png', 'LP Neon Pink', 199.90, 11],
                ['Hip Hop', 'Illmatic', 'Nas', 'Columbia', 1994, 'https://upload.wikimedia.org/wikipedia/pt/9/9c/Illmatic.jpg', 'LP Padrão', 119.90, 10],
                ['Hip Hop', "Get Rich or Die Tryin'", '50 Cent', 'Shady/Aftermath', 2003, 'https://upload.wikimedia.org/wikipedia/pt/7/73/Get_Rich_or_Die_Tryin%27.jpg', 'LP Duplo', 169.90, 7],
                ['Hip Hop', 'All Eyez on Me', '2Pac', 'Death Row', 1996, 'https://upload.wikimedia.org/wikipedia/pt/9/9c/2Pac_-_All_Eyez_on_Me.jpg', 'LP Quádruplo', 259.90, 5],
                ['Hip Hop', 'The Marshall Mathers LP', 'Eminem', 'Aftermath', 2000, 'https://upload.wikimedia.org/wikipedia/pt/a/ae/The_Marshall_Mathers_LP.jpg', 'LP Duplo', 189.90, 8],
                ['Hip Hop', 'The Chronic', 'Dr. Dre', 'Death Row', 1992, 'https://upload.wikimedia.org/wikipedia/pt/c/c7/The_Chronic.jpg', 'LP Duplo', 179.90, 6],
                ['Hip Hop', 'Graduation', 'Kanye West', 'Roc-A-Fella', 2007, 'https://upload.wikimedia.org/wikipedia/pt/7/7b/Graduation_%28%C3%A1lbum_de_Kanye_West%29.jpg', 'LP Colorido', 249.90, 4],
                ['MPB', 'Acabou Chorare', 'Novos Baianos', 'Som Livre', 1972, 'https://upload.wikimedia.org/wikipedia/pt/f/f6/AcabouChorare.jpg', 'LP Nacional', 99.90, 15],
                ['MPB', 'Refazenda', 'Gilberto Gil', 'Philips', 1975, 'https://upload.wikimedia.org/wikipedia/pt/4/4c/Gilberto_Gil_%281969%29.jpeg', 'LP Nacional', 149.90, 8],
                ['MPB', 'Clube da Esquina', 'Milton Nascimento & Lô Borges', 'Odeon', 1972, 'https://upload.wikimedia.org/wikipedia/pt/c/cb/Milton_Nascimento_-_Clube_da_Esquina.jpg', 'LP Duplo', 179.90, 10],
                ['MPB', 'Alucinação', 'Belchior', 'Philips', 1976, 'https://upload.wikimedia.org/wikipedia/pt/a/aa/Capa_de_Alucina%C3%A7%C3%A3o.jpg', 'LP Nacional', 149.90, 9],
                ['Eletrônica', 'Random Access Memories', 'Daft Punk', 'Columbia', 2013, 'https://upload.wikimedia.org/wikipedia/pt/a/a7/Random_Access_Memories.jpg', 'LP Duplo 180g', 239.90, 8],
                ['Eletrônica', 'Discovery', 'Daft Punk', 'Virgin', 2001, 'https://upload.wikimedia.org/wikipedia/pt/a/ae/Daft_Punk_-_Discovery.jpg', 'LP Duplo', 209.90, 7],
            ];

            $insP = $pdo->prepare("INSERT INTO produto (categoria_id, nome, descricao, tipo, marca, ano_lancamento, foto, ativo) VALUES (?, ?, ?, 'vinil', ?, ?, ?, 1)");
            $insV = $pdo->prepare("INSERT INTO variacao (produto_id, descricao, preco) VALUES (?, ?, ?)");
            $insE = $pdo->prepare("INSERT INTO estoque (variacao_id, quantidade, minimo) VALUES (?, ?, 2)");

            foreach ($discosSeed as $d) {
                $insP->execute([$catIds[$d[0]], $d[1], $d[2], $d[3], $d[4], $d[5]]);
                $pid = (int)$pdo->lastInsertId();
                $insV->execute([$pid, $d[6], $d[7]]);
                $vid = (int)$pdo->lastInsertId();
                $insE->execute([$vid, $d[8]]);
            }
        }
    } catch (Throwable $e) {
        error_log('Auto-migração Loja Display: ' . $e->getMessage());
    }
})($pdo);

return $pdo;
