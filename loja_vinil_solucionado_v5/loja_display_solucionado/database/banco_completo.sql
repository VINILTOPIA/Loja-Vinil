DROP DATABASE IF EXISTS loja_display;
CREATE DATABASE loja_display CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE loja_display;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE `categoria` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(60) NOT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `categoria` (`id`, `nome`, `ativo`) VALUES
(1, 'Rock Clássico', 1),
(2, 'MPB & Samba', 1),
(3, 'Jazz & Soul', 1),
(4, 'Eletrônica & Synth', 1);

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
  `descricao` text NOT NULL,
  `tipo` enum('vinil','vitrola','celular','acessorio') NOT NULL DEFAULT 'vinil',
  `marca` varchar(100) DEFAULT NULL,
  `ano_lancamento` smallint(4) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `fk_produto_categoria` (`categoria_id`),
  KEY `fk_produto_fornecedor` (`fornecedor_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `produto` (`id`, `categoria_id`, `fornecedor_id`, `nome`, `descricao`, `tipo`, `marca`, `ano_lancamento`, `foto`, `ativo`) VALUES
(1, 1, 2, 'The Dark Side of the Moon', 'Pink Floyd', 'vinil', 'Harvest', 1973, 'https://upload.wikimedia.org/wikipedia/en/3/3b/Dark_Side_of_the_Moon.png', 1),
(2, 1, 2, 'Abbey Road', 'The Beatles', 'vinil', 'Apple Records', 1969, 'https://upload.wikimedia.org/wikipedia/en/4/42/Beatles_-_Abbey_Road.jpg', 1),
(3, 3, 2, 'Kind of Blue', 'Miles Davis', 'vinil', 'Columbia', 1959, 'https://upload.wikimedia.org/wikipedia/en/9/9c/Miles_Davis_-_Kind_of_Blue.jpg', 1),
(4, 4, 2, 'Random Access Memories', 'Daft Punk', 'vinil', 'Columbia', 2013, 'https://upload.wikimedia.org/wikipedia/en/2/26/Daft_Punk_-_Random_Access_Memories.png', 1),
(5, 2, 1, 'Clube da Esquina', 'Milton Nascimento & Lô Borges', 'vinil', 'Odeon', 1972, 'https://upload.wikimedia.org/wikipedia/pt/2/2d/Clube_da_Esquina_%28%C3%A1lbum%29.jpg', 1);

CREATE TABLE `variacao` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `produto_id` int(11) NOT NULL,
  `descricao` varchar(100) NOT NULL,
  `condicao_disco` enum('novo','especial','seminovo','usado') NOT NULL DEFAULT 'novo',
  `preco` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_variacao_produto` (`produto_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `variacao` (`id`, `produto_id`, `descricao`, `condicao_disco`, `preco`) VALUES
(1, 1, 'LP 180g Remasterizado', 'novo', 149.90),
(2, 2, 'LP 180g', 'novo', 129.90),
(3, 3, 'LP Duplo', 'novo', 189.90),
(4, 4, 'LP Padrão', 'novo', 119.90),
(5, 5, 'LP Nacional', 'novo', 99.90),
(6, 1, 'LP 180g Edição Especial Gatefold', 'especial', 189.90),
(7, 1, 'LP 180g Seminovo (NM/VG+)', 'seminovo', 114.90),
(8, 1, 'LP 180g Usado (VG)', 'usado', 79.90),
(9, 2, 'LP 180g Edição Especial', 'especial', 159.90),
(10, 2, 'LP Seminovo', 'seminovo', 94.90),
(11, 2, 'LP Usado', 'usado', 64.90),
(12, 3, 'LP Duplo Edição Especial', 'especial', 229.90),
(13, 3, 'LP Duplo Seminovo', 'seminovo', 139.90),
(14, 3, 'LP Duplo Usado', 'usado', 99.90),
(15, 4, 'LP Padrão Seminovo', 'seminovo', 89.90),
(16, 4, 'LP Padrão Usado', 'usado', 59.90),
(17, 5, 'LP Nacional Edição Especial', 'especial', 134.90),
(18, 5, 'LP Nacional Seminovo', 'seminovo', 74.90),
(19, 5, 'LP Nacional Usado', 'usado', 49.90);

CREATE TABLE `estoque` (
  `variacao_id` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL DEFAULT 0,
  `minimo` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`variacao_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `estoque` (`variacao_id`, `quantidade`, `minimo`) VALUES
(1, 15, 3),
(2, 12, 3),
(3, 10, 2),
(4, 18, 4),
(5, 22, 4),
(6, 6, 2),
(7, 6, 2),
(8, 6, 2),
(9, 6, 2),
(10, 6, 2),
(11, 6, 2),
(12, 6, 2),
(13, 6, 2),
(14, 6, 2),
(15, 6, 2),
(16, 6, 2),
(17, 6, 2),
(18, 6, 2),
(19, 6, 2);

CREATE TABLE `entrada_estoque` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `entrada_estoque` (`id`, `fornecedor_id`, `variacao_id`, `numero_nota`, `quantidade`, `custo_unitario`, `valor_total`, `observacao`, `data_entrada`) VALUES
(501, 2, 1, 'NF-00412', 10, 78.00, 780.00, 'Lote inicial prensagem 180g importada', NOW() - INTERVAL 6 DAY),
(502, 1, 5, 'NF-00895', 12, 49.50, 594.00, 'Reposição catálogo MPB nacional', NOW() - INTERVAL 4 DAY);

CREATE TABLE `usuario` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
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

INSERT INTO `usuario` (`id`, `nome`, `email`, `cpf`, `cep`, `logradouro`, `numero`, `complemento`, `bairro`, `cidade`, `uf`, `senha`, `perfil`, `ativo`) VALUES
(1, 'Administrador', 'admin@vinil.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1),
(2, 'Vendedor', 'vendedor@vinil.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'vendedor', 1),
(3, 'Cliente Demonstração', 'cliente@vinil.com', '529.982.247-25', '20040-020', 'Rua da Assembleia', '100', NULL, 'Centro', 'Rio de Janeiro', 'RJ', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cliente', 1);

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
  KEY `fk_venda_usuario` (`usuario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `venda` (`id`, `usuario_id`, `cpf_comprador`, `cep_entrega`, `endereco_entrega`, `data`, `status`, `forma_pagamento`, `parcelas`, `status_pedido`, `status_pagamento`, `valor_total`) VALUES
(101, 3, '529.982.247-25', '20040-020', 'Rua da Assembleia, nº 100 - Centro - Rio de Janeiro/RJ', CURDATE() - INTERVAL 45 DAY, 'finalizada', 'pix', 1, 'entregue', 'pago', 149.90),
(102, 3, '529.982.247-25', '20040-020', 'Rua da Assembleia, nº 100 - Centro - Rio de Janeiro/RJ', CURDATE() - INTERVAL 22 DAY, 'finalizada', 'cartao', 3, 'enviado', 'pago', 319.80),
(103, 3, '529.982.247-25', '20040-020', 'Rua da Assembleia, nº 100 - Centro - Rio de Janeiro/RJ', CURDATE() - INTERVAL 3 DAY, 'finalizada', 'pix', 1, 'separacao', 'pago', 219.80);

CREATE TABLE `venda_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `venda_id` int(11) NOT NULL,
  `variacao_id` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL,
  `preco_unitario` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_item_venda` (`venda_id`),
  KEY `fk_item_variacao` (`variacao_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `venda_item` (`id`, `venda_id`, `variacao_id`, `quantidade`, `preco_unitario`) VALUES
(1, 101, 1, 1, 149.90),
(2, 102, 2, 1, 129.90),
(3, 102, 3, 1, 189.90),
(4, 103, 4, 1, 119.90),
(5, 103, 5, 1, 99.90);

CREATE TABLE `movimento_estoque` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `variacao_id` int(11) NOT NULL,
  `tipo` enum('entrada','saida') NOT NULL,
  `quantidade` int(11) NOT NULL,
  `origem` varchar(40) NOT NULL,
  `origem_id` int(11) DEFAULT NULL,
  `data` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_mov_variacao` (`variacao_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `movimento_estoque` (`id`, `variacao_id`, `tipo`, `quantidade`, `origem`, `origem_id`, `data`) VALUES
(1, 1, 'entrada', 15, 'carga_inicial', 1, NOW() - INTERVAL 50 DAY),
(2, 2, 'entrada', 12, 'carga_inicial', 2, NOW() - INTERVAL 50 DAY),
(3, 3, 'entrada', 10, 'carga_inicial', 3, NOW() - INTERVAL 50 DAY),
(4, 4, 'entrada', 18, 'carga_inicial', 4, NOW() - INTERVAL 50 DAY),
(5, 5, 'entrada', 22, 'carga_inicial', 5, NOW() - INTERVAL 50 DAY),
(6, 1, 'saida', 1, 'venda', 101, NOW() - INTERVAL 45 DAY),
(7, 2, 'saida', 1, 'venda', 102, NOW() - INTERVAL 22 DAY),
(8, 3, 'saida', 1, 'venda', 102, NOW() - INTERVAL 22 DAY),
(9, 4, 'saida', 1, 'venda', 103, NOW() - INTERVAL 3 DAY),
(10, 5, 'saida', 1, 'venda', 103, NOW() - INTERVAL 3 DAY),
(11, 1, 'entrada', 10, 'entrada', 501, NOW() - INTERVAL 6 DAY),
(12, 5, 'entrada', 12, 'entrada', 502, NOW() - INTERVAL 4 DAY);

ALTER TABLE `produto`
  ADD CONSTRAINT `fk_produto_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categoria` (`id`),
  ADD CONSTRAINT `fk_produto_fornecedor` FOREIGN KEY (`fornecedor_id`) REFERENCES `fornecedor` (`id`) ON DELETE SET NULL;

ALTER TABLE `variacao`
  ADD CONSTRAINT `fk_variacao_produto` FOREIGN KEY (`produto_id`) REFERENCES `produto` (`id`);

ALTER TABLE `estoque`
  ADD CONSTRAINT `fk_estoque_variacao` FOREIGN KEY (`variacao_id`) REFERENCES `variacao` (`id`);

ALTER TABLE `entrada_estoque`
  ADD CONSTRAINT `fk_entrada_fornecedor` FOREIGN KEY (`fornecedor_id`) REFERENCES `fornecedor` (`id`),
  ADD CONSTRAINT `fk_entrada_variacao` FOREIGN KEY (`variacao_id`) REFERENCES `variacao` (`id`);

ALTER TABLE `venda`
  ADD CONSTRAINT `fk_venda_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`);

ALTER TABLE `venda_item`
  ADD CONSTRAINT `fk_item_venda` FOREIGN KEY (`venda_id`) REFERENCES `venda` (`id`),
  ADD CONSTRAINT `fk_item_variacao` FOREIGN KEY (`variacao_id`) REFERENCES `variacao` (`id`);

ALTER TABLE `movimento_estoque`
  ADD CONSTRAINT `fk_mov_variacao` FOREIGN KEY (`variacao_id`) REFERENCES `variacao` (`id`);

COMMIT;
