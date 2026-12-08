SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `ex12`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `prece`
--

CREATE TABLE `prece` (
`id` int(11) NOT NULL,
`arma` varchar(20) DEFAULT NULL,
`deus` varchar(20) DEFAULT NULL,
`troca` varchar(80) DEFAULT NULL,
`descricao` text DEFAULT NULL,
`fk_usuario` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuario`
--

CREATE TABLE `usuario` (
`id` int(11) NOT NULL,
`nome` varchar(50) DEFAULT NULL,
`senha` varchar(20) DEFAULT NULL,
`email` varchar(50) DEFAULT NULL,
`nascimento` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `prece`
--
ALTER TABLE `prece`
ADD PRIMARY KEY (`id`),
ADD KEY `fk_usuario` (`fk_usuario`);

--
-- Índices para tabela `usuario`
--
ALTER TABLE `usuario`
ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `prece`
--
ALTER TABLE `prece`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `usuario`
--
ALTER TABLE `usuario`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `prece`
--
ALTER TABLE `prece`
ADD CONSTRAINT `prece_ibfk_1` FOREIGN KEY (`fk_usuario`) REFERENCES `usuario` (`id`);
COMMIT;