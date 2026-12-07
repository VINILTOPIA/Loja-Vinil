CREATE DATABASE IF NOT EXISTS `loja_display` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `loja_display`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

DROP TABLE IF EXISTS `movimento_estoque`;
DROP TABLE IF EXISTS `venda_item`;
DROP TABLE IF EXISTS `venda`;
DROP TABLE IF EXISTS `estoque`;
DROP TABLE IF EXISTS `variacao`;
DROP TABLE IF EXISTS `produto`;
DROP TABLE IF EXISTS `categoria`;
DROP TABLE IF EXISTS `usuario`;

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

CREATE TABLE `usuario` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `cpf` varchar(14) DEFAULT NULL,
  `senha` varchar(255) NOT NULL,
  `perfil` enum('admin','vendedor','cliente') NOT NULL DEFAULT 'cliente',
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `usuario` (`id`, `nome`, `email`, `cpf`, `senha`, `perfil`, `ativo`) VALUES
(1, 'Administrador', 'admin@vinil.com', NULL, '123456', 'admin', 1),
(2, 'Vendedor', 'vendedor@vinil.com', NULL, '123456', 'vendedor', 1),
(3, 'Cliente Demonstração', 'cliente@vinil.com', '529.982.247-25', '123456', 'cliente', 1);

CREATE TABLE `produto` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `categoria_id` int(11) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `descricao` text DEFAULT NULL,
  `tipo` enum('vinil','vitrola','celular','acessorio') NOT NULL DEFAULT 'vinil',
  `marca` varchar(100) DEFAULT NULL,
  `ano_lancamento` smallint(4) DEFAULT NULL,
  `foto` varchar(500) DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `categoria_id` (`categoria_id`),
  CONSTRAINT `produto_ibfk_1` FOREIGN KEY (`categoria_id`) REFERENCES `categoria` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `produto` (`id`, `categoria_id`, `nome`, `descricao`, `tipo`, `marca`, `ano_lancamento`, `foto`, `ativo`) VALUES
(1, 1, 'The Dark Side of the Moon', 'Pink Floyd', 'vinil', 'Harvest', 1973, 'https://upload.wikimedia.org/wikipedia/pt/3/3b/Dark_Side_of_the_Moon.png', 1),
(2, 1, 'Back in Black', 'AC/DC', 'vinil', 'Atlantic', 1980, 'https://upload.wikimedia.org/wikipedia/commons/b/b9/Back_in_Black_by_ACDC_Portuguese_single.jpg', 1),
(3, 1, 'Appetite for Destruction', 'Guns N\' Roses', 'vinil', 'Geffen', 1987, 'https://upload.wikimedia.org/wikipedia/pt/0/06/Appetite_for_Destruction.jpg', 1),
(4, 2, 'Thriller', 'Michael Jackson', 'vinil', 'Epic', 1982, 'https://upload.wikimedia.org/wikipedia/pt/3/30/Michael_Jackson_-_Thriller.jpg', 1),
(5, 2, 'Bad', 'Michael Jackson', 'vinil', 'Epic', 1987, 'https://upload.wikimedia.org/wikipedia/pt/5/51/Michael_Jackson_-_Bad.png', 1),
(6, 2, '1989', 'Taylor Swift', 'vinil', 'Big Machine', 2014, 'https://upload.wikimedia.org/wikipedia/pt/c/c3/1989_de_Taylor_Swift.jpg', 1),
(7, 2, 'Like a Virgin', 'Madonna', 'vinil', 'Sire', 1984, 'https://upload.wikimedia.org/wikipedia/pt/6/60/Capa_do_%C3%A1lbum_Like_a_Virgin.jpg', 1),
(8, 2, 'After Hours', 'The Weeknd', 'vinil', 'XO/Republic', 2020, 'https://upload.wikimedia.org/wikipedia/pt/c/c1/The_Weeknd_-_After_Hours.png', 1),
(9, 2, 'Purpose', 'Justin Bieber', 'vinil', 'Def Jam', 2015, 'https://upload.wikimedia.org/wikipedia/pt/a/ac/Capa_de_Purpose.png', 1),
(10, 2, 'Future Nostalgia', 'Dua Lipa', 'vinil', 'Warner', 2020, 'https://upload.wikimedia.org/wikipedia/pt/c/c7/Dua_Lipa_-_Future_Nostalgia.png', 1),
(11, 2, 'Confessions on a Dance Floor', 'Madonna', 'vinil', 'Warner', 2005, 'https://upload.wikimedia.org/wikipedia/pt/a/a8/Confessions_on_a_Dance_Floor_%282005%29_por_Madonna.jpg', 1),
(12, 3, 'Illmatic', 'Nas', 'vinil', 'Columbia', 1994, 'https://upload.wikimedia.org/wikipedia/pt/9/9c/Illmatic.jpg', 1),
(13, 3, 'Get Rich or Die Tryin\'', '50 Cent', 'vinil', 'Shady/Aftermath', 2003, 'https://upload.wikimedia.org/wikipedia/pt/7/73/Get_Rich_or_Die_Tryin%27.jpg', 1),
(14, 3, 'All Eyez on Me', '2Pac', 'vinil', 'Death Row', 1996, 'https://upload.wikimedia.org/wikipedia/pt/9/9c/2Pac_-_All_Eyez_on_Me.jpg', 1),
(15, 3, 'The Marshall Mathers LP', 'Eminem', 'vinil', 'Aftermath', 2000, 'https://upload.wikimedia.org/wikipedia/pt/a/ae/The_Marshall_Mathers_LP.jpg', 1),
(16, 3, 'The Chronic', 'Dr. Dre', 'vinil', 'Death Row', 1992, 'https://upload.wikimedia.org/wikipedia/pt/c/c7/The_Chronic.jpg', 1),
(17, 3, 'Graduation', 'Kanye West', 'vinil', 'Roc-A-Fella', 2007, 'https://upload.wikimedia.org/wikipedia/pt/7/7b/Graduation_%28%C3%A1lbum_de_Kanye_West%29.jpg', 1),
(18, 4, 'Acabou Chorare', 'Novos Baianos', 'vinil', 'Som Livre', 1972, 'https://upload.wikimedia.org/wikipedia/pt/f/f6/AcabouChorare.jpg', 1),
(19, 4, 'Refazenda', 'Gilberto Gil', 'vinil', 'Philips', 1975, 'https://upload.wikimedia.org/wikipedia/pt/4/4c/Gilberto_Gil_%281969%29.jpeg', 1),
(20, 4, 'Clube da Esquina', 'Milton Nascimento & Lô Borges', 'vinil', 'Odeon', 1972, 'https://upload.wikimedia.org/wikipedia/pt/c/cb/Milton_Nascimento_-_Clube_da_Esquina.jpg', 1),
(21, 4, 'Alucinação', 'Belchior', 'vinil', 'Philips', 1976, 'https://upload.wikimedia.org/wikipedia/pt/a/aa/Capa_de_Alucina%C3%A7%C3%A3o.jpg', 1),
(22, 5, 'Random Access Memories', 'Daft Punk', 'vinil', 'Columbia', 2013, 'https://upload.wikimedia.org/wikipedia/pt/a/a7/Random_Access_Memories.jpg', 1),
(23, 5, 'Discovery', 'Daft Punk', 'vinil', 'Virgin', 2001, 'https://upload.wikimedia.org/wikipedia/pt/a/ae/Daft_Punk_-_Discovery.jpg', 1);

CREATE TABLE `variacao` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `produto_id` int(11) NOT NULL,
  `descricao` varchar(150) NOT NULL,
  `preco` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `produto_id` (`produto_id`),
  CONSTRAINT `variacao_ibfk_1` FOREIGN KEY (`produto_id`) REFERENCES `produto` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `variacao` (`id`, `produto_id`, `descricao`, `preco`) VALUES
(1, 1, 'LP 180g Remasterizado', 149.90),
(2, 2, 'LP 180g', 129.90),
(3, 3, 'LP Duplo 180g', 139.90),
(4, 4, 'LP Duplo', 189.90),
(5, 5, 'LP Padrão', 179.90),
(6, 6, 'LP Duplo Crystal', 229.90),
(7, 7, 'LP Padrão', 149.90),
(8, 8, 'LP Duplo', 219.90),
(9, 9, 'LP Duplo', 149.90),
(10, 10, 'LP Neon Pink', 199.90),
(11, 11, 'LP Duplo', 179.90),
(12, 12, 'LP Padrão', 119.90),
(13, 13, 'LP Duplo', 169.90),
(14, 14, 'LP Quádruplo', 259.90),
(15, 15, 'LP Duplo', 189.90),
(16, 16, 'LP Duplo', 179.90),
(17, 17, 'LP Colorido', 249.90),
(18, 18, 'LP Nacional', 99.90),
(19, 19, 'LP Nacional', 149.90),
(20, 20, 'LP Duplo', 179.90),
(21, 21, 'LP Nacional', 149.90),
(22, 22, 'LP Duplo 180g', 239.90),
(23, 23, 'LP Duplo', 209.90);

CREATE TABLE `estoque` (
  `variacao_id` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL DEFAULT 0,
  `minimo` int(11) NOT NULL DEFAULT 2,
  PRIMARY KEY (`variacao_id`),
  CONSTRAINT `estoque_ibfk_1` FOREIGN KEY (`variacao_id`) REFERENCES `variacao` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `estoque` (`variacao_id`, `quantidade`, `minimo`) VALUES
(1, 12, 2), (2, 10, 2), (3, 8, 2), (4, 14, 2), (5, 7, 2), (6, 6, 2),
(7, 8, 2), (8, 9, 2), (9, 8, 2), (10, 11, 2), (11, 8, 2), (12, 10, 2),
(13, 7, 2), (14, 5, 2), (15, 8, 2), (16, 6, 2), (17, 4, 2), (18, 15, 2),
(19, 8, 2), (20, 10, 2), (21, 9, 2), (22, 8, 2), (23, 7, 2);

CREATE TABLE `venda` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `cpf_comprador` varchar(14) DEFAULT NULL,
  `data` date NOT NULL,
  `status` enum('aberta','finalizada','cancelada') NOT NULL DEFAULT 'finalizada',
  `forma_pagamento` enum('pix','boleto','cartao') NOT NULL DEFAULT 'pix',
  `parcelas` tinyint(4) NOT NULL DEFAULT 1,
  `status_pedido` enum('novo','separacao','enviado','entregue','cancelado') NOT NULL DEFAULT 'novo',
  `status_pagamento` enum('pago','pendente','reembolsado') NOT NULL DEFAULT 'pago',
  `valor_total` decimal(10,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `venda_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `venda` (`id`, `usuario_id`, `cpf_comprador`, `data`, `status`, `forma_pagamento`, `parcelas`, `status_pedido`, `status_pagamento`, `valor_total`) VALUES
(101, 3, '529.982.247-25', DATE_SUB(CURDATE(), INTERVAL 4 DAY), 'finalizada', 'pix', 1, 'entregue', 'pago', 279.80),
(102, 3, '529.982.247-25', DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'finalizada', 'cartao', 3, 'enviado', 'pago', 429.80);

CREATE TABLE `venda_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `venda_id` int(11) NOT NULL,
  `variacao_id` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL,
  `preco_unitario` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `venda_id` (`venda_id`),
  KEY `variacao_id` (`variacao_id`),
  CONSTRAINT `venda_item_ibfk_1` FOREIGN KEY (`venda_id`) REFERENCES `venda` (`id`),
  CONSTRAINT `venda_item_ibfk_2` FOREIGN KEY (`variacao_id`) REFERENCES `variacao` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `venda_item` (`id`, `venda_id`, `variacao_id`, `quantidade`, `preco_unitario`) VALUES
(1, 101, 1, 1, 149.90),
(2, 101, 2, 1, 129.90),
(3, 102, 4, 1, 189.90),
(4, 102, 22, 1, 239.90);

CREATE TABLE `movimento_estoque` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `variacao_id` int(11) NOT NULL,
  `tipo` enum('entrada','saida','ajuste') NOT NULL,
  `quantidade` int(11) NOT NULL,
  `origem` enum('compra','venda','ajuste') NOT NULL,
  `origem_id` int(11) DEFAULT NULL,
  `data` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `variacao_id` (`variacao_id`),
  CONSTRAINT `movimento_estoque_ibfk_1` FOREIGN KEY (`variacao_id`) REFERENCES `variacao` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `movimento_estoque` (`id`, `variacao_id`, `tipo`, `quantidade`, `origem`, `origem_id`) VALUES
(1, 1, 'saida', 1, 'venda', 101),
(2, 2, 'saida', 1, 'venda', 101),
(3, 4, 'saida', 1, 'venda', 102),
(4, 22, 'saida', 1, 'venda', 102);
