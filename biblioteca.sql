-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 17/11/2025 às 01:56
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `biblioteca`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `avaliacoes`
--

CREATE TABLE `avaliacoes` (
  `id_avaliacao` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_livro` int(11) NOT NULL,
  `nota` int(11) DEFAULT NULL CHECK (`nota` between 1 and 5),
  `comentario` text DEFAULT NULL,
  `data_avaliacao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `avaliacoes`
--

INSERT INTO `avaliacoes` (`id_avaliacao`, `id_usuario`, `id_livro`, `nota`, `comentario`, `data_avaliacao`) VALUES
(1, 3, 1, NULL, 'l', '2025-11-16 19:53:36'),
(2, 3, 1, NULL, 'Ótimo livro', '2025-11-16 19:53:55');

-- --------------------------------------------------------

--
-- Estrutura para tabela `feedbacks`
--

CREATE TABLE `feedbacks` (
  `id_feedback` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_livro` int(11) NOT NULL,
  `mensagem` text DEFAULT NULL,
  `data_envio` datetime DEFAULT current_timestamp(),
  `nota` tinyint(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `historico`
--

CREATE TABLE `historico` (
  `id_log` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `acao` varchar(255) NOT NULL,
  `data_acao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `livros`
--

CREATE TABLE `livros` (
  `id_livro` int(11) NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `autor` varchar(100) DEFAULT NULL,
  `genero` varchar(50) DEFAULT NULL,
  `descricao` text DEFAULT NULL,
  `ano_publicacao` year(4) DEFAULT NULL,
  `disponivel` tinyint(1) DEFAULT 1,
  `imagem_capa` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `livros`
--

INSERT INTO `livros` (`id_livro`, `titulo`, `autor`, `genero`, `descricao`, `ano_publicacao`, `disponivel`, `imagem_capa`) VALUES
(1, 'Memórias Póstumas de Brás Cubas', 'Machado de Assis', 'Romance', 'Um clássico da literatura brasileira, narrado por um defunto autor, com crítica irônica à sociedade do século XIX.', '0000', 1, 'https://cdn.discordapp.com/attachments/1261878212380856421/1439342286130515998/91GAAzBixYL.png?ex=691a2b76&is=6918d9f6&hm=6f6787b97e4f471b8e6e052fdf539256ae458a6bb871b7682f48b139f80ebdd5&'),
(2, 'Dom Casmurro', 'Machado de Assis', 'Romance', 'Bentinho e Capitu vivem uma história de amor e ciúmes que marcou gerações.', '0000', 1, 'https://cdn.discordapp.com/attachments/1261878212380856421/1439341610000318524/images.png?ex=691a2ad5&is=6918d955&hm=02ba0cb688661b3de1a2ac4a2e289112769d6e708f2f50c55419133b8bc33f5a&'),
(3, 'O Cortiço', 'Aluísio Azevedo', 'Realismo', 'Um retrato vivo da sociedade brasileira do final do século XIX, mostrando as desigualdades e tensões sociais.', '0000', 1, 'https://cdn.discordapp.com/attachments/1261878212380856421/1439340485180264721/71xpLxVJnsL.png?ex=691a29c9&is=6918d849&hm=5a2da4bbba6b3653c28088326c60555b8e9ea133880241f59752b981706ddc7c&'),
(4, 'O Pequeno Príncipe', 'Antoine de Saint-Exupéry', 'Fábula', 'Uma história poética sobre amizade, amor e o sentido da vida, contada por um pequeno príncipe vindo de outro planeta.', '1943', 1, 'https://cdn.discordapp.com/attachments/1261878212380856421/1439341365795360808/livro-o-pequeno-principe-.png?ex=691a2a9b&is=6918d91b&hm=d19ff14194df3ce298ff847495f5a40fad6c934d0d1fad1f892a31c2bb313bdc&'),
(5, 'Blade Runner', 'Philip K. Dick', 'Ficção', 'Do Androids Dream of Electric Sheep? é um romance de ficção científica de 1968, escrito por Philip K. Dick. Narra a crise moral de Rick Deckard, um caçador de recompensas que persegue androides, conhecidos como replicantes, numa San Francisco pós-nuclear, parcialmente deserta.', '1968', 1, 'https://cdn.discordapp.com/attachments/765336697017729077/1439611378611781684/image.png?ex=691b2613&is=6919d493&hm=c91cbf857991faf8ea48b199a4e8df62a64aa811011b1510ada2e6c0420015be&'),
(6, 'Ayrton senna', 'Christopher Hilton', 'Biografia', '\"Ayrton Senna: Uma Lenda a Toda Velocidade\" é uma biografia interativa escrita por Christopher Hilton, que combina a história da carreira do piloto de Fórmula 1 com anexos colecionáveis e fotografias inéditas. O livro contém 13 envelopes com réplicas de itens como cartas, agendas de corrida, adesivos autografados e o certificado de batismo, oferecendo aos leitores uma experiência imersiva na vida de Senna, tanto nas pistas quanto fora delas. ', '2009', 1, 'https://cdn.discordapp.com/attachments/1439611819558830274/1439632817704276000/image.png?ex=691b3a0a&is=6919e88a&hm=f925c40dbdd18a2f697abd25dd8c8c421c2c6500504fb84ead11253615e8a8ab&'),
(8, 'A Arte da Guerra', 'Livro por Sun Tzu', 'Tratado', '\"A Arte da Guerra\" de Sun Tzu é um tratado militar antigo que se tornou um guia estratégico aplicável à vida e aos negócios, não apenas à guerra. O resumo central do livro é que a vitória deve ser alcançada com o mínimo de conflito possível, através da astúcia, planejamento e conhecimento do inimigo e de si mesmo.', '2010', 1, 'https://cdn.discordapp.com/attachments/1261878212380856421/1439773778635915264/arte_guerra_classicos_9788525429896_hd.png?ex=691bbd52&is=691a6bd2&hm=abfbf5d5561a4f812de63c3a262421ea36b0d0c423c63c262f80b4f815977b09&');

-- --------------------------------------------------------

--
-- Estrutura para tabela `pedidos`
--

CREATE TABLE `pedidos` (
  `id_pedido` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_livro` int(11) NOT NULL,
  `data_pedido` datetime DEFAULT current_timestamp(),
  `data_retirada` date DEFAULT NULL,
  `data_entrega` date DEFAULT NULL,
  `status` enum('pendente','retirado','entregue','atrasado','cancelado') DEFAULT 'pendente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `pedidos`
--

INSERT INTO `pedidos` (`id_pedido`, `id_usuario`, `id_livro`, `data_pedido`, `data_retirada`, `data_entrega`, `status`) VALUES
(1, 2, 1, '2025-11-02 17:41:34', '2025-11-05', '2025-11-12', 'atrasado'),
(2, 3, 1, '2025-11-16 16:51:16', '2025-11-17', '2025-11-18', 'cancelado'),
(4, 3, 6, '2025-11-16 18:59:02', '2025-11-24', '2025-12-17', 'retirado'),
(5, 3, 4, '2025-11-16 19:31:37', '2025-11-20', '2025-11-27', 'pendente'),
(6, 5, 8, '2025-11-16 21:32:52', '2025-11-19', '2025-12-18', 'pendente');

--
-- Acionadores `pedidos`
--
DELIMITER $$
CREATE TRIGGER `trg_pedido_after_insert` AFTER INSERT ON `pedidos` FOR EACH ROW BEGIN
  IF NEW.status = 'retirado' THEN
    UPDATE livros SET disponivel = FALSE WHERE id_livro = NEW.id_livro;
  END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_pedido_after_update` AFTER UPDATE ON `pedidos` FOR EACH ROW BEGIN
  IF NEW.status = 'entregue' THEN
    UPDATE livros SET disponivel = TRUE WHERE id_livro = NEW.id_livro;
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `tipo` enum('cliente','admin') DEFAULT 'cliente',
  `data_cadastro` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nome`, `email`, `senha`, `telefone`, `tipo`, `data_cadastro`) VALUES
(1, 'Administrador', 'admin@biblioteca.com', '$2y$10$Sk2jMuRhRW8u7Jbf6/6g8.4iCxKDa58sM1lqey2lF2q2thIhDbWFO', '11999999999', 'admin', '2025-11-02 17:41:34'),
(2, 'Mariana Silva', 'mariana@email.com', '$2y$10$uT5wrVVK6EQoCjxYLDQbDeo3hPbMKtkNHfIfOEif93l7Yd8s.yugy', '11988888888', 'cliente', '2025-11-02 17:41:34'),
(3, 'Anthony Brazier Leite', 'anthonybleite@gmail.com', '$2y$10$Pq59mOM3q2asWk4MXkWANeGdqRra2OUpEH1UsHmzdhGeNp6l83Khy', '19988532148', 'cliente', '2025-11-14 17:07:42'),
(4, 'Gustavo Lima', 'gustavolimajesus0@gmail.com', '$2y$10$.M/yANvHwXmYi62k8yvQd.4nrvio7uB5yFIqlb0qS2IGFN1U92e7q', '19991094785', 'admin', '2025-11-16 12:54:05'),
(5, 'Joao', 'joao@email.com', '$2y$10$qHJdTBwR9dtB7wauLf4T4OvJqA2ekyprO5FTvws4tVtbK86N5DMR2', '', 'cliente', '2025-11-16 21:31:29');

-- --------------------------------------------------------

--
-- Estrutura stand-in para view `vw_historico_usuario`
-- (Veja abaixo para a visão atual)
--
CREATE TABLE `vw_historico_usuario` (
`id_log` int(11)
,`id_usuario` int(11)
,`nome_usuario` varchar(100)
,`acao` varchar(255)
,`data_acao` datetime
);

-- --------------------------------------------------------

--
-- Estrutura stand-in para view `vw_livros_disponiveis`
-- (Veja abaixo para a visão atual)
--
CREATE TABLE `vw_livros_disponiveis` (
`id_livro` int(11)
,`titulo` varchar(150)
,`autor` varchar(100)
,`genero` varchar(50)
,`ano_publicacao` year(4)
);

-- --------------------------------------------------------

--
-- Estrutura para view `vw_historico_usuario`
--
DROP TABLE IF EXISTS `vw_historico_usuario`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_historico_usuario`  AS SELECT `h`.`id_log` AS `id_log`, `h`.`id_usuario` AS `id_usuario`, `u`.`nome` AS `nome_usuario`, `h`.`acao` AS `acao`, `h`.`data_acao` AS `data_acao` FROM (`historico` `h` left join `usuarios` `u` on(`u`.`id_usuario` = `h`.`id_usuario`)) ;

-- --------------------------------------------------------

--
-- Estrutura para view `vw_livros_disponiveis`
--
DROP TABLE IF EXISTS `vw_livros_disponiveis`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_livros_disponiveis`  AS SELECT `livros`.`id_livro` AS `id_livro`, `livros`.`titulo` AS `titulo`, `livros`.`autor` AS `autor`, `livros`.`genero` AS `genero`, `livros`.`ano_publicacao` AS `ano_publicacao` FROM `livros` WHERE `livros`.`disponivel` = 1 ;

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `avaliacoes`
--
ALTER TABLE `avaliacoes`
  ADD PRIMARY KEY (`id_avaliacao`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_livro` (`id_livro`);

--
-- Índices de tabela `feedbacks`
--
ALTER TABLE `feedbacks`
  ADD PRIMARY KEY (`id_feedback`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_livro` (`id_livro`);

--
-- Índices de tabela `historico`
--
ALTER TABLE `historico`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Índices de tabela `livros`
--
ALTER TABLE `livros`
  ADD PRIMARY KEY (`id_livro`);

--
-- Índices de tabela `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id_pedido`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_livro` (`id_livro`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `avaliacoes`
--
ALTER TABLE `avaliacoes`
  MODIFY `id_avaliacao` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `feedbacks`
--
ALTER TABLE `feedbacks`
  MODIFY `id_feedback` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `historico`
--
ALTER TABLE `historico`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `livros`
--
ALTER TABLE `livros`
  MODIFY `id_livro` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id_pedido` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `avaliacoes`
--
ALTER TABLE `avaliacoes`
  ADD CONSTRAINT `avaliacoes_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`),
  ADD CONSTRAINT `avaliacoes_ibfk_2` FOREIGN KEY (`id_livro`) REFERENCES `livros` (`id_livro`);

--
-- Restrições para tabelas `feedbacks`
--
ALTER TABLE `feedbacks`
  ADD CONSTRAINT `feedbacks_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Restrições para tabelas `historico`
--
ALTER TABLE `historico`
  ADD CONSTRAINT `historico_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Restrições para tabelas `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE,
  ADD CONSTRAINT `pedidos_ibfk_2` FOREIGN KEY (`id_livro`) REFERENCES `livros` (`id_livro`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
