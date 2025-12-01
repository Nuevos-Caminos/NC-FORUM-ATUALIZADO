-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 01/12/2025 às 19:32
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
-- Banco de dados: `forum`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `banned_emails`
--

CREATE TABLE `banned_emails` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `banned_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `feedbacks`
--

CREATE TABLE `feedbacks` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `tipo` enum('app','website') NOT NULL,
  `conteudo` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_id` int(11) DEFAULT NULL,
  `tag_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `posts`
--

INSERT INTO `posts` (`id`, `username`, `content`, `created_at`, `user_id`, `tag_id`) VALUES
(45, NULL, 'Hola buenas tardes, ¿alguien sabría cómo hacer un currículum adecuado dentro de los estándares brasileños?', '2024-11-21 02:32:20', 10, 2),
(46, NULL, '¡Buenos días! ¿Alguien puede decirme la tarifa actual del autobús aquí en Salvador?', '2024-11-21 02:57:09', 11, 3),
(87, NULL, '¿Cómo puedo encontrar un lugar barato para vivir en São Paulo?', '2024-11-28 04:23:58', 15, 1),
(88, NULL, '¿Es difícil encontrar trabajo en Brasil si no hablo portugués?', '2024-11-28 04:25:52', 15, 2),
(89, NULL, '¿Qué consejos me das para adaptarme a la vida en Brasil?', '2024-11-28 04:28:33', 16, 3),
(90, NULL, '¿Qué opinas del sitio web y la aplicación para inmigrantes?', '2024-11-28 04:39:32', 17, 5),
(91, NULL, '¿Has tenido alguna dificultad usando la aplicación?', '2024-11-28 04:46:46', 17, 4),
(92, NULL, '¿Recomendarías este sitio web a otros inmigrantes?', '2024-11-28 04:54:34', 18, 4),
(93, NULL, '¿Dónde puedo encontrar un trabajo en Brasil si tengo experiencia en tecnología, pero no hablo bien el portugués?', '2024-11-28 04:57:24', 19, 2),
(97, NULL, 'ola povo do canal', '2025-09-04 16:53:25', 29, 2),
(99, NULL, 'ooooaoasma', '2025-09-04 16:57:38', 29, 2),
(106, NULL, 'Olá pessoa', '2025-09-05 18:37:19', 29, 1),
(119, NULL, 'asasas', '2025-09-06 01:34:33', 29, 3),
(122, NULL, 'Ola pessoa', '2025-09-06 23:48:52', 29, 3),
(123, NULL, 'ollla', '2025-09-07 00:44:31', 29, 5),
(125, NULL, 'aasasa', '2025-09-07 00:50:46', 29, 5),
(127, NULL, 'dasdasda', '2025-09-07 00:54:41', 29, 2),
(128, NULL, 'Minha primeira publicação com foto', '2025-09-07 03:12:29', 29, 1),
(129, NULL, 'sasas', '2025-09-07 03:34:53', 30, 5),
(136, NULL, 'dsdsdsds', '2025-09-07 20:30:34', 30, 2),
(137, NULL, 'asasas', '2025-09-07 20:33:29', 30, 1),
(138, NULL, 'assasasa', '2025-09-07 20:36:02', 30, 2),
(139, NULL, 'assasasa', '2025-09-07 20:44:02', 30, 2),
(145, NULL, 'HOLA Brasil', '2025-11-16 15:08:40', 29, 3);

-- --------------------------------------------------------

--
-- Estrutura para tabela `post_images`
--

CREATE TABLE `post_images` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `post_images`
--

INSERT INTO `post_images` (`id`, `post_id`, `image_path`, `uploaded_at`) VALUES
(14, 119, '68bb8fa9c28db_Imagem2.jpg', '2025-09-06 01:34:33'),
(17, 122, '68bcc864e0d16_Todas as Sprints.jpg', '2025-09-06 23:48:52'),
(18, 128, '68bcf81d159ff_Captura de tela 2025-07-22 194526.png', '2025-09-07 03:12:29'),
(24, 136, '68bdeb6a07f4c_bandeirra.jpg', '2025-09-07 20:30:34');

-- --------------------------------------------------------

--
-- Estrutura para tabela `post_likes`
--

CREATE TABLE `post_likes` (
  `id` int(11) NOT NULL,
  `post_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `post_likes`
--

INSERT INTO `post_likes` (`id`, `post_id`, `user_id`) VALUES
(19, 45, 11),
(149, 45, 29),
(20, 46, 11),
(34, 46, 18),
(33, 46, 21),
(32, 89, 15),
(35, 89, 18),
(151, 97, 29),
(142, 128, 29),
(150, 136, 29),
(148, 139, 29);

-- --------------------------------------------------------

--
-- Estrutura para tabela `post_tags`
--

CREATE TABLE `post_tags` (
  `post_id` int(11) NOT NULL,
  `tag_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `ratings`
--

CREATE TABLE `ratings` (
  `id` int(11) NOT NULL,
  `rating` decimal(3,1) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `replies`
--

CREATE TABLE `replies` (
  `id` int(11) NOT NULL,
  `post_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `replies`
--

INSERT INTO `replies` (`id`, `post_id`, `user_id`, `username`, `content`, `created_at`) VALUES
(2, 45, 11, 'Diego', '¡Buenas tardes! Esta información ya está contenida en el sitio web, al final de la página de empleabilidad, incluso hay un currículum de ejemplo', '2024-11-21 02:44:02'),
(25, 87, 16, 'Otavio', 'Te recomiendo buscar en barrios más alejados del centro, como Itaquera o Osasco. Los precios son más bajos y el transporte público es bastante accesible. Además, en sitios web como OLX o Zap Imóveis, puedes encontrar ofertas de alquiler de bajo costo.', '2024-11-28 04:24:27'),
(27, 88, 16, 'Otavio', 'Al principio puede ser complicado, pero hay muchas empresas que buscan personas con habilidades específicas, incluso si no hablas perfectamente el idioma. Te sugiero que busques trabajos en restaurantes, tiendas o como asistente, donde el conocimiento básico de portugués es suficiente. Además, no dudes en registrarte en plataformas como InfoJobs o LinkedIn.', '2024-11-28 04:27:42'),
(28, 89, 15, 'Julia', 'Te recomiendo ser paciente y estar abierto a nuevas experiencias. Participa en actividades locales, aprende sobre la comida y las festividades, y no dudes en hacer preguntas. ¡Los brasileños son muy amables y siempre están dispuestos a ayudar!', '2024-11-28 04:35:50'),
(29, 90, 16, 'Otavio', 'Me parece una herramienta muy útil. La interfaz es fácil de usar y la información es clara. Encontré consejos valiosos sobre vivienda y empleo. Además, el foro me ha ayudado a conectar con otras personas y a obtener recomendaciones personales.', '2024-11-28 04:43:32'),
(30, 91, 17, 'Marcos', 'No he tenido grandes problemas, pero a veces la aplicación se tarda un poco en cargar. Además, creo que las notificaciones podrían ser más personalizadas, ya que algunas veces recibo alertas de información que no es relevante para mí. Pero en general, es una herramienta muy buena.', '2024-11-28 04:47:39'),
(31, 92, 19, 'Theo', '¡Sí, absolutamente! Es un recurso valioso, especialmente para quienes recién llegan y no tienen mucha información sobre cómo adaptarse en Brasil. Es fácil de usar y la comunidad es muy activa. ¡Lo recomiendo sin dudas!', '2024-11-28 04:56:12'),
(32, 93, 21, 'Pedro', 'Existen varias empresas de tecnología que buscan personas con habilidades específicas, incluso sin un dominio total del portugués. Te sugiero que busques en plataformas como Glassdoor, LinkedIn o Indeed, y filtres por empresas que tienen programas para expatriados o equipos internacionales. En áreas como programación y soporte técnico, el inglés también puede ser muy valorado.', '2024-11-28 05:02:02'),
(37, 45, 29, 'jo4n', 'Carambolas', '2025-09-05 22:12:10'),
(53, 87, 29, 'jo4n', 'as', '2025-09-06 00:55:55'),
(56, 46, 29, 'jo4n', 'sss', '2025-09-06 01:32:02'),
(58, 45, 29, 'jo4n', 'olá pessola', '2025-09-06 23:08:50'),
(60, 127, 29, 'jo4n', 'sei la', '2025-09-07 01:27:05'),
(61, 127, 29, 'jo4n', 'saas', '2025-09-07 03:10:27'),
(66, 45, 29, 'jo4n', 'BUENAS TARDES', '2025-11-16 15:26:19');

-- --------------------------------------------------------

--
-- Estrutura para tabela `reported_posts`
--

CREATE TABLE `reported_posts` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `reported_by` int(11) NOT NULL,
  `reported_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tags`
--

CREATE TABLE `tags` (
  `id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tags`
--

INSERT INTO `tags` (`id`, `name`) VALUES
(1, 'Hogar'),
(2, 'Empreabilidad'),
(3, 'Consejos'),
(4, 'App'),
(5, 'Sitio Web');

-- --------------------------------------------------------

--
-- Estrutura para tabela `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`) VALUES
(7, 'admin', '$2y$10$kJFYPwDIY0htxACagflAlumR3Pr3qJWDkWUhBDACS/ZumyIdpOtC6', 'admin@email.com'),
(9, 'Diogo', '$2y$10$ITGiHHGcdeyec/ByhJg6beeP5vcNL8CYhPQh8IySQ7zJdXTo0fyyC', 'teste3@gmail.com'),
(10, 'Eduardo', '$2y$10$C0o/FMxgJDF2xiaOKqyGLO4mWM2xCu8K75MPPTCbFJ8/YzL/aPbMy', 'edu.345@gmail.com'),
(11, 'Diego', '$2y$10$FYgxAYpLH3V2gAP30dqJ/e6/n9FMBaVQNT3cpAoX/RSdrvM16HoTu', 'Diego@gmail.com'),
(15, 'Julia', '$2y$10$LVb4SvpQSDeVnLdS5MY4nebjA6LO6gQZxjyc2GqaLWcwpdzT3x4BS', 'e@gmail.com'),
(16, 'Otavio', '$2y$10$2knZ8rVo3zQzTwjHh8U0fObzY3wmt8RDc1iu5vTgr6EFYV6lGCk.6', 'a@email.dd'),
(17, 'Marcos', '$2y$10$hhWmMUAM0kBnp0gW78LcE.Zok9Xz.D31.xJUtInKpKJCNqkztuFZy', 'a@g.c'),
(18, 'Alice', '$2y$10$hriswLoWPSt8mlHJv7wk4.dr82faILUDc7s0dLxTBFWY7g.CTXSuG', 'teste4@gmail.cm'),
(19, 'Theo', '$2y$10$0l09.axke4Op1fUqxKYp4uEwnAxh4gxZmVBi9ZT1q15Mg1i0LWSgC', 'teste@gmail.cm'),
(21, 'Pedro', '$2y$10$PCRhVkhyAhQRbzvhMgfE3eexoyyGGsJ0qZ3OSn9IpnuiZUkHEXIwK', 'pedro@gmail.com'),
(29, 'jo4n', '$2y$10$f6sEi4la7Q7Y5WvbzyuX1uoMqIbe81Vx6Jqwuw0yu5mxP3tvv3AQq', 'j@gmail.com'),
(30, 'jo4nn', '$2y$10$EuQZraBzF.JF8fk/8dG8bO8FLK7PKHW3uOVTzd5y6GskR2L.VL3b6', 'jj@gmail.com');

-- --------------------------------------------------------

--
-- Estrutura para tabela `user_profiles`
--

CREATE TABLE `user_profiles` (
  `user_id` int(11) NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `user_profiles`
--

INSERT INTO `user_profiles` (`user_id`, `profile_image`) VALUES
(7, 'profile_68bce854293172.75275168.jpeg'),
(29, 'profile_68bdc893c33854.58830001.jpeg'),
(30, 'profile_68bdcca0c12b61.22481018.jpg');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `banned_emails`
--
ALTER TABLE `banned_emails`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Índices de tabela `feedbacks`
--
ALTER TABLE `feedbacks`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user` (`user_id`),
  ADD KEY `fk_username` (`username`),
  ADD KEY `fk_tag_id` (`tag_id`);

--
-- Índices de tabela `post_images`
--
ALTER TABLE `post_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_post_id` (`post_id`);

--
-- Índices de tabela `post_likes`
--
ALTER TABLE `post_likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `post_id` (`post_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Índices de tabela `post_tags`
--
ALTER TABLE `post_tags`
  ADD PRIMARY KEY (`post_id`,`tag_id`),
  ADD KEY `tag_id` (`tag_id`);

--
-- Índices de tabela `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `replies`
--
ALTER TABLE `replies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Índices de tabela `reported_posts`
--
ALTER TABLE `reported_posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `reported_by` (`reported_by`);

--
-- Índices de tabela `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Índices de tabela `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `banned_emails`
--
ALTER TABLE `banned_emails`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `feedbacks`
--
ALTER TABLE `feedbacks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=165;

--
-- AUTO_INCREMENT de tabela `post_images`
--
ALTER TABLE `post_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT de tabela `post_likes`
--
ALTER TABLE `post_likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=153;

--
-- AUTO_INCREMENT de tabela `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `replies`
--
ALTER TABLE `replies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT de tabela `reported_posts`
--
ALTER TABLE `reported_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tags`
--
ALTER TABLE `tags`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `fk_tag_id` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_username` FOREIGN KEY (`username`) REFERENCES `users` (`username`);

--
-- Restrições para tabelas `post_images`
--
ALTER TABLE `post_images`
  ADD CONSTRAINT `fk_post_images_post` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `post_likes`
--
ALTER TABLE `post_likes`
  ADD CONSTRAINT `post_likes_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `post_likes_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Restrições para tabelas `post_tags`
--
ALTER TABLE `post_tags`
  ADD CONSTRAINT `post_tags_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `post_tags_ibfk_2` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `replies`
--
ALTER TABLE `replies`
  ADD CONSTRAINT `replies_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `replies_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Restrições para tabelas `reported_posts`
--
ALTER TABLE `reported_posts`
  ADD CONSTRAINT `reported_posts_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`),
  ADD CONSTRAINT `reported_posts_ibfk_2` FOREIGN KEY (`reported_by`) REFERENCES `users` (`id`);

--
-- Restrições para tabelas `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD CONSTRAINT `user_profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
