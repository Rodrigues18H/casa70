-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 03-Dez-2026 às 09:24
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `casa70`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `clientes`
--

CREATE TABLE `clientes` (
  `id` int(11) NOT NULL,
  `nome` varchar(60) NOT NULL,
  `telefone` varchar(50) NOT NULL,
  `email` varchar(60) NOT NULL,
  `endereco` varchar(70) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `clientes`
--

INSERT INTO `clientes` (`id`, `nome`, `telefone`, `email`, `endereco`) VALUES
(1, 'Ana Jamba', '922222222', 'anajamba@gmail.com', 'Luanda'),
(8, 'Paulo Ze', '933333333', 'pauloze@gmail.com', 'Luanda, golfe 1'),
(10, 'Clara', '944444444', 'clara@gmail.com', 'Luanda,Golf 2'),
(12, 'Sandra Gonga', '999999999', 'sandragonga@gmail.com', 'Luanda');

-- --------------------------------------------------------

--
-- Estrutura da tabela `eventos`
--

CREATE TABLE `eventos` (
  `id` int(11) NOT NULL,
  `nome_evento` varchar(255) DEFAULT NULL,
  `cliente_id` int(11) NOT NULL,
  `tipo_evento` varchar(100) NOT NULL,
  `data_evento` date NOT NULL,
  `hora_evento` time DEFAULT NULL,
  `convidados` int(11) NOT NULL,
  `status` varchar(50) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `eventos`
--

INSERT INTO `eventos` (`id`, `nome_evento`, `cliente_id`, `tipo_evento`, `data_evento`, `hora_evento`, `convidados`, `status`, `usuario_id`) VALUES
(13, 'Festa da Dona Edna', 10, 'Festa', '2026-06-10', '19:57:00', 100, 'Confirmado', 10),
(14, 'Ordenação de Sacerdote', 8, 'Festa', '2026-06-20', '20:00:00', 300, 'Pendente', 5),
(15, 'dsdfsdfsdfsf', 10, 'Show', '2026-05-22', '22:23:00', 234, 'Confirmado', 5),
(16, 'aaaaaaaaa', 1, 'Casamento', '2026-06-21', '17:30:00', 222, 'Confirmado', 10),
(17, 'ddddddddd', 1, 'Show', '2026-06-27', '20:27:00', 3434, 'Confirmado', 5),
(19, 'Casamento da Sandra', 12, 'Casamento', '2025-12-08', '19:00:00', 50, 'Confirmado', 16),
(20, 'Mais um', 12, 'Almoço ', '2026-07-10', '16:36:00', 60, 'Confirmado', 16);

-- --------------------------------------------------------

--
-- Estrutura da tabela `eventos_site`
--

CREATE TABLE `eventos_site` (
  `id` int(11) NOT NULL,
  `evento_id` int(11) NOT NULL,
  `descricao` text DEFAULT NULL,
  `imagem` varchar(255) DEFAULT NULL,
  `publicado` tinyint(1) DEFAULT 1,
  `data_publicacao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `eventos_site`
--

INSERT INTO `eventos_site` (`id`, `evento_id`, `descricao`, `imagem`, `publicado`, `data_publicacao`) VALUES
(2, 13, 'Almoço das Mulheres na Casa70 14 de Março.', 'uploads/eventos/1796255875_641694622_18154678174439183_3203883720420736815_n.webp', 1, '2026-06-08 17:06:13'),
(4, 19, 'Evento musical', 'uploads/eventos/1796255808_477133989_18117153586439183_6128101236865353769_n.webp', 1, '2026-06-27 15:52:34'),
(5, 20, 'Evento musical', 'uploads/eventos/1796255625_483929908_18120087118439183_1035523944577474808_n.webp', 1, '2026-07-03 22:38:56'),
(6, 19, 'Novo evento disponivel venha comprar teu ingresso', 'uploads/eventos/1796256003_622663274_18111802849644889_3207125569285538657_n.webp', 1, '2026-12-03 00:00:03'),
(7, 20, 'Canticos', 'uploads/eventos/1796256178_478158504_637316948819381_1011127530245310648_n.jpg', 1, '2026-12-03 00:01:47'),
(8, 20, 'Mais um casamento', 'uploads/eventos/1796256231_eventos2.jpg', 1, '2026-12-03 00:03:51'),
(9, 20, 'Lindos casamentos', 'uploads/eventos/1796256251_eventos3.jpg', 1, '2026-12-03 00:04:11'),
(10, 20, 'Mais um contacto', 'uploads/eventos/1796256332_eventos1.jpg', 1, '2026-12-03 00:05:32');

-- --------------------------------------------------------

--
-- Estrutura da tabela `pagamentos`
--

CREATE TABLE `pagamentos` (
  `id` int(11) NOT NULL,
  `evento_id` int(11) NOT NULL,
  `valor_total` decimal(10,2) NOT NULL,
  `valor_pago` decimal(10,2) NOT NULL,
  `saldo` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `pagamentos`
--

INSERT INTO `pagamentos` (`id`, `evento_id`, `valor_total`, `valor_pago`, `saldo`) VALUES
(13, 17, 200000.00, 200000.00, 0.00),
(14, 20, 200000.00, 200000.00, 0.00);

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(60) NOT NULL,
  `email` varchar(60) NOT NULL,
  `senha` varchar(60) NOT NULL,
  `tipo` enum('admin','funcionario') NOT NULL DEFAULT 'funcionario',
  `codigo_recuperacao` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `tipo`, `codigo_recuperacao`) VALUES
(12, 'Amilton Joel Chato', 'amilton@gmail.com', '$2y$10$x8J.zNRBJEvFItzVIisx.OUK/PrnKqPkcXO5CfcYOxzt9SAcVP8Ca', 'funcionario', '$2y$10$5TlEVx9ggQ6Wi2tduM0cX.2HwHLehCdSNahEqBIRzM9ba6pXOjvW.'),
(19, 'BOSS', 'boss@gmail.com', '$2y$10$xaAD4i7VTuWmZ6Y/hjmbJOm7jlHELAwBVLh0ZBmOE1dEJCSW/LUHa', 'admin', '$2y$10$tcke7QOdnq7fYuWuw8l.oeuKenMYzvMiqLDQH.icE89LJ0NczTSxC');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `eventos`
--
ALTER TABLE `eventos`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `eventos_site`
--
ALTER TABLE `eventos_site`
  ADD PRIMARY KEY (`id`),
  ADD KEY `evento_id` (`evento_id`);

--
-- Índices para tabela `pagamentos`
--
ALTER TABLE `pagamentos`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de tabela `eventos`
--
ALTER TABLE `eventos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de tabela `eventos_site`
--
ALTER TABLE `eventos_site`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `pagamentos`
--
ALTER TABLE `pagamentos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `eventos_site`
--
ALTER TABLE `eventos_site`
  ADD CONSTRAINT `eventos_site_ibfk_1` FOREIGN KEY (`evento_id`) REFERENCES `eventos` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
