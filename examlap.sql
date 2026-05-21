-- phpMyAdmin SQL Dump
-- version 4.1.14
-- http://www.phpmyadmin.net
--
-- Client :  127.0.0.1
-- Généré le :  Jeu 21 Mai 2026 à 05:47
-- Version du serveur :  5.6.17
-- Version de PHP :  5.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Base de données :  `examlap`
--

-- --------------------------------------------------------

--
-- Structure de la table `exams`
--

CREATE TABLE IF NOT EXISTS `exams` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text,
  `subject` varchar(100) DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=10 ;

--
-- Contenu de la table `exams`
--

INSERT INTO `exams` (`id`, `user_id`, `title`, `description`, `subject`, `duration`, `created_at`, `updated_at`) VALUES
(1, 2, 'baccalauréat 2025', 'viens cette année mais sois pret à echouer', 'mathematique', 60, '2025-05-05 16:46:46', NULL),
(2, 2, 'connaissance generale', NULL, 'culture', 60, '2025-05-05 17:04:12', NULL),
(3, 2, 'hj', 'bkjbj', 'jjbj', 60, '2025-05-05 17:05:51', NULL),
(5, 3, 'connaissance generale', NULL, 'culture', 60, '2025-05-05 17:11:02', NULL),
(6, 3, 'ghhjgyugg', 'jhghygvhygyuv', 'fgtfhgf', 60, '2025-05-08 15:49:43', NULL),
(7, 3, 'mk', 'mkk', 'k', 60, '2025-05-09 18:14:32', NULL),
(8, 4, 'baccalauréat', NULL, 'science', 60, '2025-05-09 18:39:46', NULL),
(9, 4, 'Baccalauréat', 'estrrdtrtifytftyujjnljkl/bbbbbbbbjj nblkncnlcksn lskn lkvfnm lk lkjnln', 'science', 60, '2025-05-09 18:42:18', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `questions`
--

CREATE TABLE IF NOT EXISTS `questions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `exam_id` int(11) NOT NULL,
  `question_text` text NOT NULL,
  `question_type` enum('qcm','true_false','essay') NOT NULL,
  `points` int(11) NOT NULL DEFAULT '1',
  `question_order` int(11) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `exam_id` (`exam_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=28 ;

--
-- Contenu de la table `questions`
--

INSERT INTO `questions` (`id`, `exam_id`, `question_text`, `question_type`, `points`, `question_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'knnink', 'qcm', 1, 1, '2025-05-05 17:00:51', NULL),
(2, 1, 'lo', 'qcm', 19, 2, '2025-05-05 17:01:21', NULL),
(3, 2, 'Le texte présente des arguments contradictoires.', 'true_false', 1, 1, '2025-05-05 17:04:12', NULL),
(4, 2, 'Quelle est l''idée principale du texte ?', 'qcm', 5, 2, '2025-05-05 17:04:13', NULL),
(5, 2, 'Quelle est l''idée principale du texte ?', 'qcm', 2, 3, '2025-05-05 17:04:13', NULL),
(6, 2, 'Quelle est l''idée principale du texte ?', 'qcm', 3, 4, '2025-05-05 17:04:13', NULL),
(7, 2, 'Quelle est l''idée principale du texte ?', 'qcm', 2, 5, '2025-05-05 17:04:14', NULL),
(11, 5, 'Le texte présente des arguments contradictoires.', 'true_false', 2, 1, '2025-05-05 17:11:02', NULL),
(12, 5, 'Analysez les principaux arguments présentés dans le texte et donnez votre opinion.', 'essay', 4, 2, '2025-05-05 17:11:03', NULL),
(13, 5, 'Analysez les principaux arguments présentés dans le texte et donnez votre opinion.', 'essay', 5, 3, '2025-05-05 17:11:03', NULL),
(14, 5, 'Quelle est l''idée principale du texte ?', 'qcm', 4, 4, '2025-05-05 17:11:03', NULL),
(15, 5, 'Quelle est l''idée principale du texte ?', 'qcm', 4, 5, '2025-05-05 17:11:03', NULL),
(16, 6, 'nbbn', 'essay', 1, 1, '2025-05-08 15:49:57', NULL),
(17, 6, 'jbhjbhjbhjbhjbvhj', 'qcm', 1, 2, '2025-05-08 15:50:17', NULL),
(18, 7, 'po', 'qcm', 15, 1, '2025-05-09 18:15:26', NULL),
(19, 7, 'mo', 'qcm', 5, 2, '2025-05-09 18:15:50', NULL),
(20, 7, 'to', 'true_false', 5, 3, '2025-05-09 18:16:09', NULL),
(21, 8, 'Quelle est l''idée principale du texte ?', 'qcm', 1, 1, '2025-05-09 18:39:46', NULL),
(22, 8, 'Quelle est l''idée principale du texte ?', 'qcm', 3, 2, '2025-05-09 18:39:46', NULL),
(23, 8, 'Le texte présente des arguments contradictoires.', 'true_false', 5, 3, '2025-05-09 18:39:46', NULL),
(24, 8, 'Le texte présente des arguments contradictoires.', 'true_false', 4, 4, '2025-05-09 18:39:47', NULL),
(25, 8, 'Analysez les principaux arguments présentés dans le texte et donnez votre opinion.', 'essay', 3, 5, '2025-05-09 18:39:47', NULL),
(26, 9, 'quest ce que lIA', 'qcm', 3, 1, '2025-05-09 18:44:39', NULL),
(27, 9, 'patrice', 'essay', 1, 2, '2025-05-09 18:48:05', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `question_answers`
--

CREATE TABLE IF NOT EXISTS `question_answers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `question_id` int(11) NOT NULL,
  `answer_text` text NOT NULL,
  PRIMARY KEY (`id`),
  KEY `question_id` (`question_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=7 ;

--
-- Contenu de la table `question_answers`
--

INSERT INTO `question_answers` (`id`, `question_id`, `answer_text`) VALUES
(2, 12, 'L''analyse devrait inclure une discussion des arguments principaux et une opinion personnelle bien argumentée.'),
(3, 13, 'L''analyse devrait inclure une discussion des arguments principaux et une opinion personnelle bien argumentée.'),
(4, 16, 'jhvbhjjvhbhjbjhvbhbhj'),
(5, 25, 'L''analyse devrait inclure une discussion des arguments principaux et une opinion personnelle bien argumentée.'),
(6, 27, 'bien venue');

-- --------------------------------------------------------

--
-- Structure de la table `question_options`
--

CREATE TABLE IF NOT EXISTS `question_options` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `question_id` int(11) NOT NULL,
  `option_text` text NOT NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `question_id` (`question_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=73 ;

--
-- Contenu de la table `question_options`
--

INSERT INTO `question_options` (`id`, `question_id`, `option_text`, `is_correct`) VALUES
(1, 1, 'nk', 1),
(2, 1, 'k', 0),
(3, 1, 'Vrai', 0),
(4, 1, 'Faux', 0),
(5, 2, 'Vrai', 0),
(6, 2, 'Faux', 0),
(7, 3, 'Vrai', 0),
(8, 3, 'Faux', 1),
(9, 4, 'Option A', 1),
(10, 4, 'Option B', 0),
(11, 4, 'Option C', 0),
(12, 4, 'Option D', 0),
(13, 5, 'Option A', 1),
(14, 5, 'Option B', 0),
(15, 5, 'Option C', 0),
(16, 5, 'Option D', 0),
(17, 6, 'Option A', 1),
(18, 6, 'Option B', 0),
(19, 6, 'Option C', 0),
(20, 6, 'Option D', 0),
(21, 7, 'Option A', 1),
(22, 7, 'Option B', 0),
(23, 7, 'Option C', 0),
(24, 7, 'Option D', 0),
(31, 11, 'Vrai', 0),
(32, 11, 'Faux', 1),
(33, 14, 'Option A', 1),
(34, 14, 'Option B', 0),
(35, 14, 'Option C', 0),
(36, 14, 'Option D', 0),
(37, 15, 'Option A', 1),
(38, 15, 'Option B', 0),
(39, 15, 'Option C', 0),
(40, 15, 'Option D', 0),
(41, 17, 'gvgvvg', 1),
(42, 17, 'hvbhjvh', 0),
(43, 17, 'Vrai', 0),
(44, 17, 'Faux', 0),
(45, 18, 'a', 1),
(46, 18, 'b', 0),
(47, 18, 'c', 0),
(48, 18, 'Vrai', 0),
(49, 18, 'Faux', 0),
(50, 19, '1', 1),
(51, 19, '2', 0),
(52, 19, '3', 0),
(53, 19, 'Vrai', 0),
(54, 19, 'Faux', 0),
(55, 20, 'Vrai', 0),
(56, 20, 'Faux', 0),
(57, 21, 'Option A', 1),
(58, 21, 'Option B', 0),
(59, 21, 'Option C', 0),
(60, 21, 'Option D', 0),
(61, 22, 'Option A', 1),
(62, 22, 'Option B', 0),
(63, 22, 'Option C', 0),
(64, 22, 'Option D', 0),
(65, 23, 'Vrai', 0),
(66, 23, 'Faux', 1),
(67, 24, 'Vrai', 0),
(68, 24, 'Faux', 1),
(69, 26, 'fffdf', 1),
(70, 26, 'fttttff', 0),
(71, 26, 'Vrai', 0),
(72, 26, 'Faux', 0);

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Contenu de la table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Enseignant Test', 'test@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2025-05-05 16:41:05', NULL),
(2, 'tonfack patrice', 'tonfackpatrice3@gmail.com', '$2y$10$Y7whBslOa1iUnlkmkcgSEuVB4ugY9ELDGSiFlCOX4EQjq9iV1fQ/G', '2025-05-05 16:44:17', NULL),
(3, 'days', 'p@hb.com', '$2y$10$/47p35EK6Zki9OaLN.b0HOOAFXQyFuZdD48nqEn/GEuP0ZWhoj37O', '2025-05-05 17:06:46', NULL),
(4, 'LAPANE', 'lapanechris@gmail.com', '$2y$10$10tFVNYF21U67U4mqKFqX.ujNKa9ALC8ide3IwETykem/3YHvDxy6', '2025-05-09 18:37:04', NULL);

--
-- Contraintes pour les tables exportées
--

--
-- Contraintes pour la table `exams`
--
ALTER TABLE `exams`
  ADD CONSTRAINT `exams_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_ibfk_1` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `question_answers`
--
ALTER TABLE `question_answers`
  ADD CONSTRAINT `question_answers_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `question_options`
--
ALTER TABLE `question_options`
  ADD CONSTRAINT `question_options_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
