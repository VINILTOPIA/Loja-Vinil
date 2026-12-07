DROP DATABASE IF EXISTS loja_display;
CREATE DATABASE loja_display CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE loja_display;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
/*!40101 SET NAMES utf8mb4 */;

CREATE TABLE `categoria` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `categoria` (`id`, `nome`, `ativo`) VALUES
(1, 'Rock', 1),
(2, 'Pop', 1),
(3, 'Hip Hop', 1),
(4, 'MPB', 1),
(5, 'Eletrônica', 1);

CREATE TABLE `fornecedor` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `fornecedor` (`id`, `nome`, `cnpj`, `contato`, `telefone`, `email`, `cep`, `logradouro`, `numero`, `bairro`, `cidade`, `uf`, `ativo`) VALUES
(1, 'Polysom Prensagens LTDA', '04.123.456/0001-89', 'Carlos Mendes', '(21) 2671-8800', 'comercial@polysom.com.br', '25250-000', 'Rodovia Washington Luiz', '1200', 'Jardim Primavera', 'Duque de Caxias', 'RJ', 1),
(2, 'Roc-A-Fella & Universal Importadora', '18.654.321/0001-42', 'Marina Costa', '(11) 3088-4410', 'distribuidora@vinilimport.com.br', '01310-100', 'Avenida Paulista', '1578', 'Bela Vista', 'São Paulo', 'SP', 1),
(3, 'Som Livre & Acervo Nacional', '33.987.654/0001-10', 'Roberto Alves', '(21) 3444-9012', 'acervo@somlivredist.com.br', '22775-003', 'Avenida das Américas', '700', 'Barra da Tijuca', 'Rio de Janeiro', 'RJ', 1);

CREATE TABLE `produto` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `categoria_id` int(11) NOT NULL,
  `fornecedor_id` int(11) DEFAULT NULL,
  `nome` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `tipo` enum('vinil','vitrola') NOT NULL DEFAULT 'vinil',
  `marca` varchar(100) DEFAULT NULL,
  `ano_lancamento` smallint(4) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `fk_produto_categoria` (`categoria_id`),
  KEY `fk_produto_fornecedor` (`fornecedor_id`),
  CONSTRAINT `fk_produto_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categoria` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_produto_fornecedor` FOREIGN KEY (`fornecedor_id`) REFERENCES `fornecedor` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `produto` (`id`, `categoria_id`, `fornecedor_id`, `nome`, `descricao`, `tipo`, `marca`, `ano_lancamento`, `foto`, `ativo`) VALUES
(1, 1, 2, 'The Dark Side of the Moon', 'Pink Floyd', 'vinil', 'Harvest', 1973, 'https://upload.wikimedia.org/wikipedia/pt/3/3b/Dark_Side_of_the_Moon.png', 1),
(2, 1, 2, 'Back in Black', 'AC/DC', 'vinil', 'Atlantic', 1980, 'https://upload.wikimedia.org/wikipedia/commons/b/b9/Back_in_Black_by_ACDC_Portuguese_single.jpg', 1),
(3, 2, 2, 'Thriller', 'Michael Jackson', 'vinil', 'Epic', 1982, 'https://upload.wikimedia.org/wikipedia/pt/3/30/Michael_Jackson_-_Thriller.jpg', 1),
(4, 3, 2, 'Illmatic', 'Nas', 'vinil', 'Columbia', 1994, 'https://upload.wikimedia.org/wikipedia/pt/9/9c/Illmatic.jpg', 1),
(5, 4, 3, 'Acabou Chorare', 'Novos Baianos', 'vinil', 'Som Livre', 1972, 'https://upload.wikimedia.org/wikipedia/pt/f/f6/AcabouChorare.jpg', 1),
(10, 1, 2, 'Appetite for Destruction', 'Guns N\' Roses', 'vinil', 'Geffen', 1987, 'https://upload.wikimedia.org/wikipedia/pt/0/06/Appetite_for_Destruction.jpg', 1),
(11, 2, 2, 'Bad', 'Michael Jackson', 'vinil', 'Epic', 1987, 'https://upload.wikimedia.org/wikipedia/pt/5/51/Michael_Jackson_-_Bad.png', 1),
(12, 2, 2, '1989', 'Taylor Swift', 'vinil', 'Big Machine', 2014, 'https://upload.wikimedia.org/wikipedia/pt/c/c3/1989_de_Taylor_Swift.jpg', 1),
(13, 3, 2, 'Get Rich or Die Tryin\'', '50 Cent', 'vinil', 'Shady/Aftermath', 2003, 'https://upload.wikimedia.org/wikipedia/pt/7/73/Get_Rich_or_Die_Tryin%27.jpg', 1),
(14, 3, 2, 'All Eyez on Me', '2Pac', 'vinil', 'Death Row', 1996, 'https://upload.wikimedia.org/wikipedia/pt/9/9c/2Pac_-_All_Eyez_on_Me.jpg', 1),
(21, 3, 2, 'The Marshall Mathers LP', 'Eminem', 'vinil', 'Aftermath', 2000, 'https://upload.wikimedia.org/wikipedia/pt/a/ae/The_Marshall_Mathers_LP.jpg', 1),
(22, 3, 2, 'The Chronic', 'Dr. Dre', 'vinil', 'Death Row', 1992, 'https://upload.wikimedia.org/wikipedia/pt/c/c7/The_Chronic.jpg', 1),
(23, 3, 2, 'Graduation', 'Kanye West', 'vinil', 'Roc-A-Fella', 2007, 'https://upload.wikimedia.org/wikipedia/pt/7/7b/Graduation_%28%C3%A1lbum_de_Kanye_West%29.jpg', 1),
(24, 4, 1, 'Refazenda', 'Gilberto Gil', 'vinil', 'Philips', 1975, 'https://upload.wikimedia.org/wikipedia/pt/4/4c/Gilberto_Gil_%281969%29.jpeg', 1),
(25, 4, 1, 'Clube da Esquina', 'Milton Nascimento & Lô Borges', 'vinil', 'Odeon', 1972, 'https://upload.wikimedia.org/wikipedia/pt/c/cb/Milton_Nascimento_-_Clube_da_Esquina.jpg', 1),
(26, 4, 1, 'Alucinação', 'Belchior', 'vinil', 'Philips', 1976, 'https://upload.wikimedia.org/wikipedia/pt/a/aa/Capa_de_Alucina%C3%A7%C3%A3o.jpg', 1),
(27, 2, 2, 'Like a Virgin', 'Madonna', 'vinil', 'Sire', 1984, 'https://upload.wikimedia.org/wikipedia/pt/6/60/Capa_do_%C3%A1lbum_Like_a_Virgin.jpg', 1),
(28, 2, 2, 'After Hours', 'The Weeknd', 'vinil', 'XO/Republic', 2020, 'https://upload.wikimedia.org/wikipedia/pt/c/c1/The_Weeknd_-_After_Hours.png', 1),
(29, 2, 2, 'Purpose', 'Justin Bieber', 'vinil', 'Def Jam', 2015, 'https://upload.wikimedia.org/wikipedia/pt/a/ac/Capa_de_Purpose.png', 1),
(30, 2, 2, 'Future Nostalgia', 'Dua Lipa', 'vinil', 'Warner', 2020, 'https://upload.wikimedia.org/wikipedia/pt/c/c7/Dua_Lipa_-_Future_Nostalgia.png', 1),
(31, 2, 2, 'Confessions on a Dance Floor', 'Madonna', 'vinil', 'Warner', 2005, 'https://upload.wikimedia.org/wikipedia/pt/a/a8/Confessions_on_a_Dance_Floor_%282005%29_por_Madonna.jpg', 1),
(32, 5, 2, 'Random Access Memories', 'Daft Punk', 'vinil', 'Columbia', 2013, 'https://upload.wikimedia.org/wikipedia/pt/a/a7/Random_Access_Memories.jpg', 1),
(33, 5, 2, 'Discovery', 'Daft Punk', 'vinil', 'Virgin', 2001, 'https://upload.wikimedia.org/wikipedia/pt/a/ae/Daft_Punk_-_Discovery.jpg', 1);

CREATE TABLE `variacao` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `produto_id` int(11) NOT NULL,
  `descricao` varchar(100) NOT NULL,
  `preco` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_variacao_produto` (`produto_id`),
  CONSTRAINT `fk_variacao_produto` FOREIGN KEY (`produto_id`) REFERENCES `produto` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `variacao` (`produto_id`, `descricao`, `preco`)
SELECT p.id, 'Novo', 149.90 FROM produto p
UNION ALL
SELECT p.id, 'Especial', 189.90 FROM produto p
UNION ALL
SELECT p.id, 'Seminovo', 119.90 FROM produto p
UNION ALL
SELECT p.id, 'Usado', 89.90 FROM produto p;

CREATE TABLE `estoque` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `variacao_id` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL DEFAULT 0,
  `minimo` int(11) NOT NULL DEFAULT 2,
  PRIMARY KEY (`id`),
  UNIQUE KEY `variacao_id` (`variacao_id`),
  CONSTRAINT `fk_estoque_variacao` FOREIGN KEY (`variacao_id`) REFERENCES `variacao` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `estoque` (`variacao_id`, `quantidade`, `minimo`)
SELECT id, 6, 2 FROM variacao;

CREATE TABLE `usuario` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `cpf` varchar(20) DEFAULT NULL,
  `cep` varchar(10) DEFAULT NULL,
  `logradouro` varchar(160) DEFAULT NULL,
  `numero` varchar(20) DEFAULT NULL,
  `complemento` varchar(80) DEFAULT NULL,
  `bairro` varchar(100) DEFAULT NULL,
  `cidade` varchar(100) DEFAULT NULL,
  `uf` char(2) DEFAULT NULL,
  `senha` varchar(255) NOT NULL,
  `perfil` enum('admin','vendedor','cliente') NOT NULL DEFAULT 'cliente',
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `usuario` (`id`, `nome`, `email`, `cpf`, `cep`, `logradouro`, `numero`, `bairro`, `cidade`, `uf`, `senha`, `perfil`, `ativo`) VALUES
(1, 'Administrador', 'admin@vinil.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '123456', 'admin', 1),
(2, 'Vendedor', 'vendedor@vinil.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '123456', 'vendedor', 1),
(3, 'Cliente Demonstração', 'cliente@vinil.com', '529.982.247-25', '20040-002', 'Avenida Rio Branco', '156', 'Centro', 'Rio de Janeiro', 'RJ', '123456', 'cliente', 1);

CREATE TABLE `entrada_fornecedor` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `venda` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `cpf_comprador` varchar(20) DEFAULT NULL,
  `cep_entrega` varchar(10) DEFAULT NULL,
  `endereco_entrega` varchar(255) DEFAULT NULL,
  `data` date NOT NULL,
  `status` enum('aberta','finalizada') NOT NULL DEFAULT 'finalizada',
  `forma_pagamento` enum('pix','boleto','cartao') NOT NULL DEFAULT 'pix',
  `parcelas` tinyint(4) NOT NULL DEFAULT 1,
  `status_pedido` enum('novo','separacao','enviado','entregue','cancelado') NOT NULL DEFAULT 'novo',
  `status_pagamento` enum('pago','pendente','reembolsado') NOT NULL DEFAULT 'pago',
  `valor_total` decimal(10,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `venda_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `venda_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `venda_id` int(11) NOT NULL,
  `variacao_id` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL,
  `preco_unitario` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `venda_id` (`venda_id`),
  KEY `variacao_id` (`variacao_id`),
  CONSTRAINT `venda_item_ibfk_1` FOREIGN KEY (`venda_id`) REFERENCES `venda` (`id`) ON DELETE CASCADE,
  CONSTRAINT `venda_item_ibfk_2` FOREIGN KEY (`variacao_id`) REFERENCES `variacao` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `movimento_estoque` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `variacao_id` int(11) NOT NULL,
  `fornecedor_id` int(11) DEFAULT NULL,
  `tipo` enum('entrada','saida') NOT NULL,
  `quantidade` int(11) NOT NULL,
  `custo_unitario` decimal(10,2) DEFAULT NULL,
  `origem` enum('entrada','venda') NOT NULL,
  `origem_id` int(11) NOT NULL,
  `observacao` varchar(255) DEFAULT NULL,
  `data` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `variacao_id` (`variacao_id`),
  CONSTRAINT `movimento_estoque_ibfk_1` FOREIGN KEY (`variacao_id`) REFERENCES `variacao` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `entrada_fornecedor` (`id`, `fornecedor_id`, `variacao_id`, `numero_nota`, `quantidade`, `custo_unitario`, `custo_total`, `observacao`, `data_entrada`)
SELECT 1, 2, id, 'NF-00104', 10, 82.00, 820.00, 'Lote inicial de discos Novos', NOW()
FROM variacao WHERE produto_id = 1 AND descricao = 'Novo' LIMIT 1;

INSERT INTO `movimento_estoque` (`variacao_id`, `fornecedor_id`, `tipo`, `quantidade`, `custo_unitario`, `origem`, `origem_id`, `observacao`, `data`)
SELECT id, 2, 'entrada', 10, 82.00, 'entrada', 1, 'NF-00104', NOW()
FROM variacao WHERE produto_id = 1 AND descricao = 'Novo' LIMIT 1;

INSERT INTO `venda` (`id`, `usuario_id`, `cpf_comprador`, `cep_entrega`, `endereco_entrega`, `data`, `status`, `forma_pagamento`, `parcelas`, `status_pedido`, `status_pagamento`, `valor_total`) VALUES
(101, 3, '529.982.247-25', '20040-002', 'Avenida Rio Branco, nº 156 - Centro - Rio de Janeiro/RJ', CURDATE() - INTERVAL 3 DAY, 'finalizada', 'pix', 1, 'entregue', 'pago', 269.80),
(102, 3, '529.982.247-25', '20040-002', 'Avenida Rio Branco, nº 156 - Centro - Rio de Janeiro/RJ', CURDATE() - INTERVAL 1 DAY, 'finalizada', 'cartao', 3, 'enviado', 'pago', 339.80);

INSERT INTO `venda_item` (`venda_id`, `variacao_id`, `quantidade`, `preco_unitario`)
SELECT 101, id, 1, 149.90 FROM variacao WHERE produto_id = 1 AND descricao = 'Novo' LIMIT 1;
INSERT INTO `venda_item` (`venda_id`, `variacao_id`, `quantidade`, `preco_unitario`)
SELECT 101, id, 1, 119.90 FROM variacao WHERE produto_id = 5 AND descricao = 'Seminovo' LIMIT 1;
INSERT INTO `venda_item` (`venda_id`, `variacao_id`, `quantidade`, `preco_unitario`)
SELECT 102, id, 1, 189.90 FROM variacao WHERE produto_id = 3 AND descricao = 'Especial' LIMIT 1;
INSERT INTO `venda_item` (`venda_id`, `variacao_id`, `quantidade`, `preco_unitario`)
SELECT 102, id, 1, 149.90 FROM variacao WHERE produto_id = 2 AND descricao = 'Novo' LIMIT 1;

COMMIT;
