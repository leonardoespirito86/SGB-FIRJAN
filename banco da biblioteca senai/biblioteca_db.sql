-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 29-Maio-2026 às 02:39
-- Versão do servidor: 10.4.28-MariaDB
-- versão do PHP: 8.2.4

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
-- Estrutura da tabela `acao_cultural`
--

CREATE TABLE `acao_cultural` (
  `id_acao_cultural` int(11) NOT NULL,
  `id_evento` int(11) NOT NULL COMMENT 'FK → evento',
  `titulo` varchar(300) NOT NULL COMMENT 'Título ou nome da ação cultural',
  `tema` varchar(200) NOT NULL COMMENT 'Tema ou assunto central abordado na ação',
  `data_realizacao` date DEFAULT NULL COMMENT 'Data de realização — nullable quando ainda não definida',
  `local` varchar(200) DEFAULT NULL COMMENT 'Local físico ou virtual de realização',
  `descricao` text DEFAULT NULL COMMENT 'Descrição detalhada da atividade, metodologia e recursos',
  `observacoes` text DEFAULT NULL COMMENT 'Informações complementares sobre a ação cultural',
  `matricula_func` varchar(20) NOT NULL COMMENT 'FK → funcionario — responsável pelo cadastro'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Entidade especializada — ações culturais e de convivência';

-- --------------------------------------------------------

--
-- Estrutura da tabela `cinebiblioteca`
--

CREATE TABLE `cinebiblioteca` (
  `id_sessao` int(11) NOT NULL,
  `id_evento` int(11) NOT NULL COMMENT 'FK → evento',
  `titulo` varchar(300) NOT NULL COMMENT 'Título do filme ou documentário exibido',
  `link` varchar(500) DEFAULT NULL COMMENT 'URL de acesso ao conteúdo (YouTube, streaming, etc.)',
  `data_exibicao` date DEFAULT NULL COMMENT 'Data em que a sessão foi ou será realizada',
  `informacoes` text DEFAULT NULL COMMENT 'Sinopse, ficha técnica e informações complementares',
  `matricula_func` varchar(20) NOT NULL COMMENT 'FK → funcionario — responsável pelo cadastro'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Entidade especializada — sessões de exibição da Cinebiblioteca';

-- --------------------------------------------------------

--
-- Estrutura da tabela `eixo`
--

CREATE TABLE `eixo` (
  `id_eixo` int(11) NOT NULL,
  `descricao` varchar(150) NOT NULL COMMENT 'Ex: Competência em Informação, Promoção da Leitura, Ações Culturais e de Convivência, Gestão da Biblioteca'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabela de domínio — eixos temáticos estratégicos';

--
-- Extraindo dados da tabela `eixo`
--

INSERT INTO `eixo` (`id_eixo`, `descricao`) VALUES
(3, 'Ações Culturais e de Convivência'),
(5, 'Cinebiblioteca'),
(1, 'Competência em Informação'),
(4, 'Gestão da Biblioteca'),
(2, 'Promoção da Leitura');

-- --------------------------------------------------------

--
-- Estrutura da tabela `evento`
--

CREATE TABLE `evento` (
  `id_evento` int(11) NOT NULL,
  `atividade` varchar(200) NOT NULL COMMENT 'Nome / título da atividade ou evento',
  `objetivo` text DEFAULT NULL COMMENT 'Descrição do objetivo da ação',
  `data_realizacao` date DEFAULT NULL COMMENT 'Data de realização — nullable quando ainda não definida',
  `observacoes` text DEFAULT NULL COMMENT 'Informações complementares sobre o evento',
  `id_periodicidade` int(11) NOT NULL COMMENT 'FK → periodicidade',
  `id_status` int(11) NOT NULL COMMENT 'FK → status_evento',
  `id_eixo` int(11) NOT NULL COMMENT 'FK → eixo',
  `id_publico_alvo` int(11) NOT NULL COMMENT 'FK → publico_alvo',
  `matricula_func` varchar(20) NOT NULL COMMENT 'FK → funcionario — responsável pelo cadastro'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Entidade central — eventos realizados ou planejados pela biblioteca';

--
-- Extraindo dados da tabela `evento`
--

INSERT INTO `evento` (`id_evento`, `atividade`, `objetivo`, `data_realizacao`, `observacoes`, `id_periodicidade`, `id_status`, `id_eixo`, `id_publico_alvo`, `matricula_func`) VALUES
(2, 'Livro infantil', 'Didatico', '2026-05-26', 'Crianças', 3, 4, 2, 2, '89745'),
(4, 'Evento musical', 'Discoteca', '2026-05-28', 'Evento de analise musical', 1, 4, 2, 2, '89745'),
(5, 'Palestra', 'Descrever  computação em nuvem', '2026-05-29', 'Palestrante interno', 4, 4, 3, 1, '89745'),
(6, 'Cafe filosofico', 'Debater idéias', '2026-05-21', 'Sem o café', 4, 4, 3, 2, '89745'),
(7, 'Livro Adultos', 'Leitura', '2026-05-30', 'Publico adulto', 2, 4, 3, 2, '457899'),
(8, 'Culinaria', 'Didatico', '2026-06-09', 'Palestras sobre alimentos', 4, 2, 3, 2, '6'),
(9, 'Cinema', 'Didatico', '2026-06-12', 'Amostra gratis', 4, 2, 3, 2, '999888'),
(10, 'livros infantis', 'Didatico', '2026-06-30', 'Teste', 3, 3, 4, 2, '999888'),
(11, 'Cinema livraria', 'Cultura e lazer', '2026-06-17', 'https://www.youtube.com/watch?v=obgBc1rPsEg', 2, 2, 5, 1, '999888'),
(12, 'Evento teste', 'TEste', '2026-06-01', '', 1, 3, 4, 3, '999888'),
(13, 'Cinema noturno', 'Assistir sessao noturna', '2026-06-04', 'Sera realizado Firjan Sapucai', 2, 2, 5, 2, '999888');

-- --------------------------------------------------------

--
-- Estrutura da tabela `funcionario`
--

CREATE TABLE `funcionario` (
  `matricula` varchar(20) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `sobrenome` varchar(100) NOT NULL,
  `cpf` varchar(14) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `cargo` varchar(100) NOT NULL,
  `nivel_acesso` varchar(30) NOT NULL DEFAULT 'Operador',
  `dt_cadastro` date NOT NULL DEFAULT curdate(),
  `sitcad` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `funcionario`
--

INSERT INTO `funcionario` (`matricula`, `nome`, `sobrenome`, `cpf`, `email`, `senha`, `cargo`, `nivel_acesso`, `dt_cadastro`, `sitcad`) VALUES
('999777', 'Leonardo', 'Espirito', '002.000.333-90', 'leonardo@email.com', '0000', 'Inspetor', 'Administrador', '2026-05-30', 1),
('999888', 'Leandro', 'Bastos', '001.002.003-89', 'bastos@email.com', '0000', 'Instrutor', 'Administrador', '2026-05-30', 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `interessado`
--

CREATE TABLE `interessado` (
  `id_interessado` int(11) NOT NULL,
  `id_evento` int(11) NOT NULL COMMENT 'FK → evento',
  `nome` varchar(200) NOT NULL COMMENT 'Nome completo do interessado',
  `matricula_cpf` varchar(20) DEFAULT NULL COMMENT 'Matrícula institucional ou CPF',
  `tipo_vinculo` varchar(50) NOT NULL COMMENT 'Aluno | Funcionário | Comunidade Externa',
  `contato` varchar(150) DEFAULT NULL COMMENT 'E-mail ou telefone para comunicação'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `interessado`
--

INSERT INTO `interessado` (`id_interessado`, `id_evento`, `nome`, `matricula_cpf`, `tipo_vinculo`, `contato`) VALUES
(3, 9, 'Leandro Bastos', '7', 'Aluno', 'leandro@email.com'),
(4, 10, 'Leandro Bastos', '7', 'Aluno', 'leandro.bastos@gm.rio');

-- --------------------------------------------------------

--
-- Estrutura da tabela `nivel_acesso`
--

CREATE TABLE `nivel_acesso` (
  `nivel` varchar(30) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `nivel_acesso`
--

INSERT INTO `nivel_acesso` (`nivel`) VALUES
('Administrador'),
('Operador');

-- --------------------------------------------------------

--
-- Estrutura da tabela `periodicidade`
--

CREATE TABLE `periodicidade` (
  `id_periodicidade` int(11) NOT NULL,
  `descricao` varchar(100) NOT NULL COMMENT 'Ex: Mensal, Semanal, Anual, Pontual, Ao longo do ano, A definir'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabela de domínio — frequências de realização dos eventos';

--
-- Extraindo dados da tabela `periodicidade`
--

INSERT INTO `periodicidade` (`id_periodicidade`, `descricao`) VALUES
(3, 'Anual'),
(5, 'Indeterminado'),
(1, 'Mensal'),
(4, 'Pontual'),
(2, 'Semanal');

-- --------------------------------------------------------

--
-- Estrutura da tabela `publico_alvo`
--

CREATE TABLE `publico_alvo` (
  `id_publico_alvo` int(11) NOT NULL,
  `descricao` varchar(100) NOT NULL COMMENT 'Ex: Alunos, Geral, Equipe da Biblioteca'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabela de domínio — públicos-alvo das atividades';

--
-- Extraindo dados da tabela `publico_alvo`
--

INSERT INTO `publico_alvo` (`id_publico_alvo`, `descricao`) VALUES
(1, 'Alunos'),
(3, 'Equipe da Biblioteca'),
(2, 'Público Geral');

-- --------------------------------------------------------

--
-- Estrutura da tabela `status_evento`
--

CREATE TABLE `status_evento` (
  `id_status` int(11) NOT NULL,
  `descricao` varchar(100) NOT NULL COMMENT 'Ex: Realizado, Planejado, Em Andamento, A Planejar'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabela de domínio — situação atual dos eventos';

--
-- Extraindo dados da tabela `status_evento`
--

INSERT INTO `status_evento` (`id_status`, `descricao`) VALUES
(1, 'A Planejar'),
(3, 'Em Andamento'),
(2, 'Planejado'),
(4, 'Realizado');

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `sobrenome` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp(),
  `senha` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `sobrenome`, `email`, `data_cadastro`, `senha`) VALUES
(1, 'Guilherme dos Santos', 'Marins ', 'gsmarins1185@gmail.com', '2026-05-26 16:47:22', '1234'),
(2, 'LEANDRO', 'BASTOS', 'bastos@email.com', '2026-05-26 18:33:03', '0000'),
(3, 'Joana', 'Abreu', 'joana@email.com', '2026-05-20 00:45:48', '1111'),
(4, 'Leonardo', 'Ott', 'ott@email.com', '2026-05-20 02:46:34', '1111'),
(5, 'leo', 'bastos', 'leo@email.com', '2026-05-28 17:49:59', '1111'),
(7, 'Leandro', 'Bastos', 'leandro@email.com', '2026-05-28 19:29:50', '0000');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `acao_cultural`
--
ALTER TABLE `acao_cultural`
  ADD PRIMARY KEY (`id_acao_cultural`),
  ADD KEY `fk_acao_evento` (`id_evento`),
  ADD KEY `fk_acao_func` (`matricula_func`);

--
-- Índices para tabela `cinebiblioteca`
--
ALTER TABLE `cinebiblioteca`
  ADD PRIMARY KEY (`id_sessao`),
  ADD KEY `fk_cine_evento` (`id_evento`),
  ADD KEY `fk_cine_func` (`matricula_func`);

--
-- Índices para tabela `eixo`
--
ALTER TABLE `eixo`
  ADD PRIMARY KEY (`id_eixo`),
  ADD UNIQUE KEY `uq_eixo_desc` (`descricao`);

--
-- Índices para tabela `evento`
--
ALTER TABLE `evento`
  ADD PRIMARY KEY (`id_evento`),
  ADD KEY `fk_evento_period` (`id_periodicidade`),
  ADD KEY `fk_evento_status` (`id_status`),
  ADD KEY `fk_evento_eixo` (`id_eixo`),
  ADD KEY `fk_evento_publico` (`id_publico_alvo`),
  ADD KEY `fk_evento_func` (`matricula_func`);

--
-- Índices para tabela `funcionario`
--
ALTER TABLE `funcionario`
  ADD PRIMARY KEY (`matricula`),
  ADD UNIQUE KEY `uq_funcionario_cpf` (`cpf`),
  ADD UNIQUE KEY `uq_funcionario_email` (`email`),
  ADD KEY `fk_funcionario_nivel` (`nivel_acesso`);

--
-- Índices para tabela `interessado`
--
ALTER TABLE `interessado`
  ADD PRIMARY KEY (`id_interessado`),
  ADD KEY `fk_inter_acao` (`id_evento`);

--
-- Índices para tabela `nivel_acesso`
--
ALTER TABLE `nivel_acesso`
  ADD PRIMARY KEY (`nivel`);

--
-- Índices para tabela `periodicidade`
--
ALTER TABLE `periodicidade`
  ADD PRIMARY KEY (`id_periodicidade`),
  ADD UNIQUE KEY `uq_periodicidade_desc` (`descricao`);

--
-- Índices para tabela `publico_alvo`
--
ALTER TABLE `publico_alvo`
  ADD PRIMARY KEY (`id_publico_alvo`),
  ADD UNIQUE KEY `uq_publico_desc` (`descricao`);

--
-- Índices para tabela `status_evento`
--
ALTER TABLE `status_evento`
  ADD PRIMARY KEY (`id_status`),
  ADD UNIQUE KEY `uq_status_desc` (`descricao`);

--
-- Índices para tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `acao_cultural`
--
ALTER TABLE `acao_cultural`
  MODIFY `id_acao_cultural` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `cinebiblioteca`
--
ALTER TABLE `cinebiblioteca`
  MODIFY `id_sessao` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `eixo`
--
ALTER TABLE `eixo`
  MODIFY `id_eixo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `evento`
--
ALTER TABLE `evento`
  MODIFY `id_evento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de tabela `interessado`
--
ALTER TABLE `interessado`
  MODIFY `id_interessado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `periodicidade`
--
ALTER TABLE `periodicidade`
  MODIFY `id_periodicidade` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `publico_alvo`
--
ALTER TABLE `publico_alvo`
  MODIFY `id_publico_alvo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `status_evento`
--
ALTER TABLE `status_evento`
  MODIFY `id_status` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `funcionario`
--
ALTER TABLE `funcionario`
  ADD CONSTRAINT `fk_funcionario_nivel` FOREIGN KEY (`nivel_acesso`) REFERENCES `nivel_acesso` (`nivel`);

--
-- Limitadores para a tabela `interessado`
--
ALTER TABLE `interessado`
  ADD CONSTRAINT `fk_interessado_evento` FOREIGN KEY (`id_evento`) REFERENCES `evento` (`id_evento`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
