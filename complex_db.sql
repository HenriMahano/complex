-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 09 déc. 2026 à 19:38
-- Version du serveur : 10.11.16-MariaDB
-- Version de PHP : 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `complex_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `archive_lettres`
--

CREATE TABLE `archive_lettres` (
  `id` int(11) NOT NULL,
  `reference` varchar(50) NOT NULL,
  `type` varchar(20) NOT NULL COMMENT 'Arrivée, Départ',
  `expediteur` varchar(100) DEFAULT NULL,
  `destinataire` varchar(100) DEFAULT NULL,
  `objet` varchar(255) NOT NULL,
  `date_lettre` date DEFAULT NULL,
  `date_reception` date DEFAULT NULL,
  `date_depart` date DEFAULT NULL,
  `statut` varchar(30) DEFAULT 'Archivé' COMMENT 'Archivé',
  `priorite` varchar(20) DEFAULT 'Normale' COMMENT 'Normale, Haute, Urgent',
  `fichier` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `attendance_tb`
--

CREATE TABLE `attendance_tb` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `rfid_code` varchar(100) NOT NULL,
  `status` enum('present','late','absent') DEFAULT 'present',
  `attendance_date` date NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `books_tb`
--

CREATE TABLE `books_tb` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `author` varchar(150) NOT NULL,
  `quantity` int(11) NOT NULL,
  `shelf` varchar(100) NOT NULL,
  `available` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `borrow_tb`
--

CREATE TABLE `borrow_tb` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `borrow_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` varchar(20) DEFAULT 'borrowed',
  `year_id` int(11) NOT NULL,
  `due_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `casier_disciplinaire`
--

CREATE TABLE `casier_disciplinaire` (
  `id` int(11) NOT NULL,
  `eleve_id` int(11) NOT NULL COMMENT 'ID de l''élève (référence student_tb.id)',
  `classe_id` int(11) NOT NULL COMMENT 'ID de la classe (référence class_tb.id)',
  `date_incident` datetime NOT NULL COMMENT 'Date et heure de l''incident',
  `type_incident` varchar(50) NOT NULL COMMENT 'Retard, Absence, Violence, etc.',
  `gravite` varchar(20) NOT NULL COMMENT 'Légère, Modérée, Grave, Très grave',
  `description` text NOT NULL COMMENT 'Description détaillée de l''incident',
  `sanction_appliquee` varchar(100) DEFAULT NULL COMMENT 'Sanction donnée',
  `duree_sanction` varchar(30) DEFAULT NULL COMMENT 'Durée : 1 jour, 1 semaine, etc.',
  `decision_direction` text DEFAULT NULL COMMENT 'Décision de la direction',
  `parent_contacte` tinyint(1) DEFAULT 0 COMMENT '0=Non, 1=Oui',
  `statut` varchar(20) DEFAULT 'Ouvert' COMMENT 'Ouvert, En cours, Clôturé',
  `created_by` int(11) DEFAULT NULL COMMENT 'ID de l''utilisateur qui a créé',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `chat_groups_tb`
--

CREATE TABLE `chat_groups_tb` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `avatar` varchar(10) DEFAULT '?',
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `chat_group_members_tb`
--

CREATE TABLE `chat_group_members_tb` (
  `group_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `joined_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `chat_group_messages_tb`
--

CREATE TABLE `chat_group_messages_tb` (
  `id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `chat_group_reads_tb`
--

CREATE TABLE `chat_group_reads_tb` (
  `group_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `last_read` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `chat_messages_tb`
--

CREATE TABLE `chat_messages_tb` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `chat_messages_tb`
--

INSERT INTO `chat_messages_tb` (`id`, `sender_id`, `receiver_id`, `message`, `is_read`, `created_at`) VALUES
(1, 23, 13, 'SALUT CHER ADMIN', 0, '2026-10-04 09:54:03'),
(2, 13, 24, 'Bonjour Monsieur le comptable. Ne fermer jamais la fenêtre ou éteindre l\'ordinateur sans vous déconnecter de votre compte utilisateur. Merci de respecter  cette consigne pour la bonne maintenance préventive du logiciel et la sécurité de votre compte', 1, '2026-10-20 06:27:11'),
(3, 13, 24, 'Bonjour copmtable. N\'oubliez pas de vous déconnecter avant d\'éteindre l\'ordinateur. C\'EST TRES NECESSAIRE', 1, '2026-10-21 10:51:48');

-- --------------------------------------------------------

--
-- Structure de la table `class_tb`
--

CREATE TABLE `class_tb` (
  `id` int(11) NOT NULL,
  `class` varchar(50) NOT NULL,
  `option_id` int(11) NOT NULL,
  `year_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `class_tb`
--

INSERT INTO `class_tb` (`id`, `class`, `option_id`, `year_id`, `created_at`) VALUES
(57, '7ème/A', 20, 29, '2026-10-04 09:38:23'),
(58, '7ème/B', 20, 29, '2026-10-04 09:38:36'),
(59, '7ème/C', 20, 29, '2026-10-04 09:38:52'),
(60, '7ème/D', 20, 29, '2026-10-04 09:39:14'),
(61, '7ème/E', 20, 29, '2026-10-04 09:39:32'),
(62, '7ème/F', 20, 29, '2026-10-04 09:39:48'),
(63, '7ème/G', 20, 29, '2026-10-04 09:40:18'),
(64, '7ème/H', 20, 29, '2026-10-04 09:40:34'),
(65, '8ème/A', 20, 29, '2026-10-04 09:40:49'),
(66, '8ème/B', 20, 29, '2026-10-04 09:41:05'),
(67, '8ème/C', 20, 29, '2026-10-04 09:41:21'),
(68, '8ème/D', 20, 29, '2026-10-04 09:41:35'),
(69, '8ème/E', 20, 29, '2026-10-04 09:41:47'),
(70, '8ème/F', 20, 29, '2026-10-04 09:42:03'),
(71, '8ème/G', 20, 29, '2026-10-04 09:44:26'),
(72, '1ère/A', 17, 29, '2026-10-04 09:45:33'),
(73, '1ère/B', 17, 29, '2026-10-04 09:45:49'),
(74, '2ème', 17, 29, '2026-10-04 09:46:07'),
(75, '3ème', 17, 29, '2026-10-04 09:46:19'),
(76, '4ème', 17, 29, '2026-10-04 09:46:29'),
(77, '1ère/A', 16, 29, '2026-10-04 09:46:48'),
(78, '1ère/B', 16, 29, '2026-10-04 09:47:03'),
(79, '2ème/A', 16, 29, '2026-10-04 09:47:17'),
(80, '2ème/B', 16, 29, '2026-10-04 09:47:30'),
(81, '3ème/A', 16, 29, '2026-10-04 09:47:40'),
(82, '3ème/B', 16, 29, '2026-10-04 09:47:51'),
(83, '4ème/A', 16, 29, '2026-10-04 09:48:25'),
(84, '4ème/B', 16, 29, '2026-10-04 09:48:36'),
(85, '1ère', 18, 29, '2026-10-04 09:48:54'),
(86, '2ème', 18, 29, '2026-10-04 09:49:05'),
(87, '3ème', 18, 29, '2026-10-04 09:49:27'),
(88, '4ème/A', 18, 29, '2026-10-04 09:49:43'),
(89, '4ème/B', 18, 29, '2026-10-04 09:49:58'),
(90, '1ère', 19, 29, '2026-10-04 09:50:27'),
(91, '2ème', 19, 29, '2026-10-04 09:50:41'),
(92, '3ème', 19, 29, '2026-10-04 09:50:51');

-- --------------------------------------------------------

--
-- Structure de la table `conduct_tb`
--

CREATE TABLE `conduct_tb` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `year_id` int(11) NOT NULL,
  `sem` tinyint(4) NOT NULL DEFAULT 1,
  `application` varchar(5) DEFAULT '',
  `conduite` varchar(5) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `conduct_tb`
--

INSERT INTO `conduct_tb` (`id`, `student_id`, `year_id`, `sem`, `application`, `conduite`) VALUES
(5, 78, 29, 1, '', 'B'),
(6, 78, 29, 2, '', 'B'),
(7, 78, 29, 3, '', 'B'),
(8, 78, 29, 4, '', 'B');

-- --------------------------------------------------------

--
-- Structure de la table `course_tb`
--

CREATE TABLE `course_tb` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `code` varchar(20) NOT NULL,
  `coefficient` int(11) NOT NULL DEFAULT 1,
  `max_periode` int(11) NOT NULL DEFAULT 10,
  `class_id` int(11) NOT NULL,
  `ordre` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `course_tb`
--

INSERT INTO `course_tb` (`id`, `name`, `code`, `coefficient`, `max_periode`, `class_id`, `ordre`, `created_at`) VALUES
(36, 'Religion', 'RELIGION', 1, 10, 75, 1, '2026-11-01 16:15:56'),
(37, 'Education à la vie', 'EDVIE', 1, 10, 75, 2, '2026-11-01 16:17:01'),
(38, 'Ed. civ. et morale', 'ECM', 1, 10, 75, 3, '2026-11-01 16:18:06'),
(39, 'Ed. Physique', 'GYMNA', 1, 10, 75, 4, '2026-11-01 16:18:40'),
(40, 'Géographie', 'GEO', 1, 10, 75, 5, '2026-11-01 16:20:05'),
(41, 'Fiscalité', 'FISC', 1, 10, 75, 6, '2026-11-01 16:20:20'),
(42, 'Mathématique Financière', 'MATHFIN', 1, 10, 75, 7, '2026-11-01 16:21:13'),
(43, 'Op. des banques & Crédits', 'OBC', 1, 10, 75, 8, '2026-11-01 16:23:15'),
(45, 'Acticom (Visites guidées)', 'ACTICOM', 1, 10, 75, 9, '2026-11-01 16:31:42'),
(46, 'Correspondance com. Anglaise', 'CCA', 1, 20, 75, 10, '2026-11-01 16:32:21'),
(47, 'Correspondance com. Française', 'CCF', 1, 20, 75, 11, '2026-11-01 16:32:51'),
(48, 'DROIT', 'DROIT', 1, 20, 75, 12, '2026-11-01 16:33:21'),
(49, 'Economie Politique', 'ECOPOL', 1, 20, 75, 13, '2026-11-01 16:33:52'),
(50, 'Entrepreneuria', 'ENTR', 1, 20, 75, 14, '2026-11-01 16:34:27'),
(51, 'Mathématique Générales', 'MATHGEN', 1, 20, 75, 15, '2026-11-01 16:35:23'),
(52, 'Anglais', 'ANGL', 1, 30, 75, 16, '2026-11-01 16:36:13'),
(53, 'Français', 'FR', 1, 40, 75, 17, '2026-11-01 16:37:01'),
(54, 'INFORMATIQUE', 'INFO', 1, 40, 75, 18, '2026-11-01 16:37:19'),
(55, 'Comptabilité', 'COMPT', 1, 60, 75, 19, '2026-11-01 16:38:13'),
(56, 'Pratique Professionnell', 'PP', 1, 100, 75, 20, '2026-11-01 16:38:59');

-- --------------------------------------------------------

--
-- Structure de la table `election_candidates_tb`
--

CREATE TABLE `election_candidates_tb` (
  `id` int(11) NOT NULL,
  `year_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `post` enum('chef_classe','commandant') NOT NULL,
  `class_id` int(11) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `slogan` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `election_sessions_tb`
--

CREATE TABLE `election_sessions_tb` (
  `id` int(11) NOT NULL,
  `year_id` int(11) NOT NULL,
  `is_open` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `election_votes_tb`
--

CREATE TABLE `election_votes_tb` (
  `id` int(11) NOT NULL,
  `year_id` int(11) NOT NULL,
  `voter_id` int(11) NOT NULL,
  `candidate_id` int(11) NOT NULL,
  `post` enum('chef_classe','commandant') NOT NULL,
  `voted_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `events_tb`
--

CREATE TABLE `events_tb` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `event_type` enum('academic','holiday','exam','vacation','payment','other') DEFAULT 'other',
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `color` varchar(7) DEFAULT '#4e73df',
  `is_recurring` tinyint(1) DEFAULT 0,
  `recurrence_pattern` varchar(50) DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `expense_motifs_tb`
--

CREATE TABLE `expense_motifs_tb` (
  `id` int(11) NOT NULL,
  `motif` varchar(255) NOT NULL,
  `is_active` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `expense_motifs_tb`
--

INSERT INTO `expense_motifs_tb` (`id`, `motif`, `is_active`, `date`) VALUES
(15, 'Motivation des enseignants', 'active', '2026-10-06 15:56:38'),
(16, 'salaire du personnel d\'appui', 'active', '2026-10-06 15:57:47'),
(17, 'Formation du personnel', 'active', '2026-10-06 15:58:33'),
(20, 'Achat papiers ', 'active', '2026-10-06 16:00:47'),
(21, 'Abonnement internet', 'active', '2026-10-06 16:01:00'),
(22, 'Achat électricité', 'active', '2026-10-06 16:01:32'),
(24, 'Achat mériels du laboratoire informatique', 'active', '2026-10-06 16:02:33'),
(25, 'Achat matériels du laboratoire (Sciences, Chimie, Biologie et Physique)', 'active', '2026-10-06 16:03:42'),
(27, 'Atelier et options techniques', 'active', '2026-10-06 16:06:10'),
(29, 'Maintenance informatique', 'active', '2026-10-06 16:09:10'),
(30, 'Impression des documents scolaires', 'active', '2026-10-06 16:09:43'),
(32, 'Matériel de bureau (encre, agrafe, agrafeuse, classeurs, farde, ...)', 'active', '2026-10-06 16:11:46'),
(33, 'Sorties pédagogiques et visites guidée ', 'active', '2026-10-06 16:12:46'),
(34, 'Organisation des examens internes (papier, impression, surveillance, correction, délibération ...)', 'active', '2026-10-06 16:14:03'),
(35, 'Examen d\'Etat (EXETAT)', 'active', '2026-10-06 16:15:00'),
(36, 'Relation avec le Gouvernorat/ Sous-division EPST', 'active', '2026-10-06 16:15:45'),
(38, 'Frais d\'inspection scolaire (visites des inspecteurs, rapports, prises en charges des missions d\'inspection', 'active', '2026-10-06 16:17:44'),
(39, 'Concours et compétitions inter-scolaires (Génie en herbe, concours, tournois sportifs...)', 'active', '2026-10-06 16:19:11'),
(40, 'Logiciels informatiques', 'active', '2026-10-06 16:19:57'),
(41, 'Carburant et lubrifiant', 'active', '2026-10-06 16:20:36'),
(42, 'Frais de communication pour l\'équipe administratif', 'active', '2026-10-06 16:21:38'),
(44, 'Assenissement et évacuation des déchets', 'active', '2026-10-06 16:22:21'),
(46, 'Frais de transport et missions', 'active', '2026-10-06 16:22:59'),
(47, 'Reception d\'autorités, visiteurs, parents, cérémonies officielles, collation de réunions...', 'active', '2026-10-06 16:24:17'),
(48, 'Entretien et réparation des bâtiments (peinture, toiture, porte, fenêtres, plombérie, réparation des fissures...)', 'active', '2026-10-06 16:26:16'),
(49, 'Construction des nouvelles salles de classes ', 'active', '2026-10-06 16:27:09'),
(50, 'Sanitaire s et latrines (construction, entretien  et hygiène)', 'active', '2026-10-06 16:28:48'),
(51, 'Clôture et sécurisation du site ', 'active', '2026-10-06 16:29:27'),
(52, 'Aménagement de la cour et du terrain de sport', 'active', '2026-10-06 16:30:21'),
(53, 'Maintenance électrique ', 'active', '2026-10-06 16:30:59'),
(54, 'Sécurité informatique', 'active', '2026-10-06 16:31:14'),
(55, 'Equipements de bureau (ordinateurs, imprimantes, photocopieuse, armoire, coffre-fort, ventilateurs...)', 'active', '2026-10-06 16:32:52'),
(56, 'Entretien et réparation du matériel roulant', 'active', '2026-10-06 16:33:29'),
(57, 'Amortissement des immobilisations (renouvellement du mobilier, du matériel et des bâtiments', 'active', '2026-10-06 16:35:02'),
(58, 'Cantine / restauration scolaire (achat des vivres, gaz/bois, cuisine, vaisselle', 'active', '2026-10-06 16:36:18'),
(59, 'santé scolaire et infirmerie', 'active', '2026-10-06 16:36:49'),
(60, 'Uniformes et insignes', 'active', '2026-10-06 16:37:10'),
(61, 'Bourses et aides aux élèves vulnérables', 'active', '2026-10-06 16:37:56'),
(63, 'Cérémonies officielles et remise des cadeaux (remise des bulletins, proclamation des résultats, célébration des finalistes ...)', 'active', '2026-10-06 16:41:42'),
(64, '¨Pastorale scolaire / Aumonérie', 'active', '2026-10-06 16:42:22'),
(65, 'Encadrement psychosocial ', 'active', '2026-10-06 16:43:06'),
(66, 'Associations des parents d\'élèves (COPA/COGES) ', 'active', '2026-10-06 16:43:44'),
(67, 'impôts et taxes', 'active', '2026-10-06 16:44:19'),
(68, 'Gestion des épidémies (dispositifs de lavage des mains, désinfection, masues, riposte cholera, Ebola, Rougeole, mpox, ...)', 'active', '2026-10-06 16:46:10'),
(69, 'Réparation des dommages (inondation, séisme, intempérie...)', 'active', '2026-10-06 16:47:19'),
(70, 'Fonds de réserve / imprévus', 'active', '2026-10-06 16:47:56'),
(71, 'Communication et visibilité (Affiches, banderoles, site-web, page facebook, annonce radio, panneau d\'inscription)', 'active', '2026-10-06 16:49:17'),
(72, 'Audit et expertise comptable (honoraire d\'audit d\'expert comptable, de conseiller juridique)', 'active', '2026-10-06 16:50:50'),
(73, 'Frais juridiques et contentieux', 'active', '2026-10-06 16:51:18'),
(74, 'Logiciel de gestion scolaire', 'active', '2026-10-06 16:51:50'),
(75, 'Payement facture REGIDESO', 'active', '2026-10-08 14:10:02'),
(76, 'Payement personnel ouvrier et sentinelle', 'active', '2026-10-08 14:11:41'),
(77, 'Achat craies, marqueurs, cahiers de préparation et documents pédagogiques', 'active', '2026-10-08 14:18:20'),
(78, 'Achat mobiliers scolaires (Bancs, tables, TN, armoires...)', 'active', '2026-10-08 14:21:51'),
(79, 'Réparation mobilier scolaire(Bancs, tables, TN, armoires...)', 'active', '2026-10-08 14:22:13'),
(80, 'Cadeaux d\'encouragement aux élèves ayant bien travaillé', 'active', '2026-10-08 14:23:56'),
(82, 'Achat fournitures et matériels didactiques', 'active', '2026-10-08 14:25:36'),
(83, 'Achat manuels scolaires et livres', 'active', '2026-10-08 14:26:09'),
(84, 'Achat consommables informatiques (papier, Tonner, cartouches, tambour...)', 'active', '2026-10-08 14:27:15'),
(85, 'Assurance élèves', 'active', '2026-10-08 14:29:54'),
(86, 'Achat matériels de pratique pour la section HTC', 'active', '2026-10-08 14:32:49'),
(87, 'Activités scolaires et parascolaires  journée de l\'élève, fête de fin d\'année...)', 'active', '2026-10-08 14:35:01');

-- --------------------------------------------------------

--
-- Structure de la table `expense_tb`
--

CREATE TABLE `expense_tb` (
  `id` int(11) NOT NULL,
  `description` text NOT NULL,
  `fees_id` int(11) NOT NULL,
  `motif_id` int(11) NOT NULL,
  `eamount` decimal(10,2) NOT NULL,
  `approval` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `edate` datetime DEFAULT current_timestamp(),
  `created_by` int(11) NOT NULL,
  `approved_at` datetime DEFAULT NULL,
  `year_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `grade_tb`
--

CREATE TABLE `grade_tb` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `year_id` int(11) NOT NULL,
  `type` enum('p1','p2','exam1','p3','p4','exam2') NOT NULL,
  `points` decimal(5,2) NOT NULL DEFAULT 0.00,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `notifications_tb`
--

CREATE TABLE `notifications_tb` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `type` enum('event_reminder','payment_due','exam_reminder','attendance_alert','system') DEFAULT 'system',
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `read_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `option_tb`
--

CREATE TABLE `option_tb` (
  `id` int(11) NOT NULL,
  `options` varchar(50) NOT NULL,
  `code` varchar(10) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `option_tb`
--

INSERT INTO `option_tb` (`id`, `options`, `code`, `is_active`, `created_at`) VALUES
(16, 'SCIENCES', 'SC', 1, '2026-10-04 09:26:31'),
(17, 'COMMERCIALE ET GESTION', 'CG', 1, '2026-10-04 09:27:04'),
(18, 'PEDAGOGIE GENERALE', 'HP', 1, '2026-10-04 09:27:28'),
(19, 'HUMANITES  TECHNIQUES DE CONSTRUCTION', 'HTC', 1, '2026-10-04 09:29:57'),
(20, 'EDUCATION DE BASE', 'EB', 1, '2026-10-04 09:37:33');

-- --------------------------------------------------------

--
-- Structure de la table `payment_motifs_tb`
--

CREATE TABLE `payment_motifs_tb` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `payment_motifs_tb`
--

INSERT INTO `payment_motifs_tb` (`id`, `name`, `description`, `is_active`, `created_at`) VALUES
(23, 'MOTIVAT.  ENSEIGNANTS', 'Frais alloués à la motivation des enseignants', 1, '2026-10-04 10:33:09'),
(24, 'FRAIS TECHNIQUES', 'Pour les laboratoires et maintenance des appareils', 1, '2026-10-04 10:36:53'),
(25, 'F. FONCTIONNEMENT', 'Pour le fonctionnement de l\'école', 1, '2026-10-04 10:37:25'),
(26, 'Frais Bulletin', 'pour les bulletins scolaires', 1, '2026-10-08 11:20:47'),
(27, 'FRAIS D\'INFRASTRUCTURES', 'pour la réhabilitation des infrastructures scolaires...', 1, '2026-10-08 11:24:53'),
(28, 'FRAIS MINERVAL', 'pour le minerval', 1, '2026-10-08 11:26:43'),
(29, 'FRAIS DES ACTIVITES SPORTIVES', 'pour les activités sportives', 1, '2026-10-08 11:27:20'),
(30, 'FRAIS DE CARTE D\'ELEVES ', 'pour achat de carte d\'élèves', 1, '2026-10-08 11:34:52'),
(31, 'FRAIS CONNEXES', 'Bulletin, carte d\'élève, minerval, activités sportives, infrastructures', 1, '2026-10-20 09:00:03');

-- --------------------------------------------------------

--
-- Structure de la table `payment_tb`
--

CREATE TABLE `payment_tb` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `fees_id` int(11) NOT NULL,
  `cashier_id` int(11) NOT NULL,
  `p_amount` decimal(10,4) NOT NULL,
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `reference` varchar(20) DEFAULT NULL,
  `year_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `payment_tb`
--

INSERT INTO `payment_tb` (`id`, `student_id`, `fees_id`, `cashier_id`, `p_amount`, `payment_date`, `reference`, `year_id`) VALUES
(42, 677, 112, 24, 2.0000, '2026-10-20 09:12:45', 'PAY-20261020-D6A267', 29),
(43, 699, 112, 24, 3.4160, '2026-10-20 09:16:10', 'PAY-20261020-A80603', 29),
(44, 76, 109, 24, 3.4160, '2026-10-20 09:18:24', 'PAY-20261020-0BD7B6', 29),
(45, 865, 112, 24, 3.4160, '2026-10-20 09:20:53', 'PAY-20261020-552338', 29),
(46, 791, 108, 24, 3.4160, '2026-10-20 09:23:43', 'PAY-20261020-F1F2EA', 29),
(47, 72, 71, 24, 38.2520, '2026-10-20 09:28:45', 'PAY-20261020-D4EBB8', 29),
(48, 72, 77, 24, 4.1660, '2026-10-20 09:28:45', 'PAY-20261020-D4EBB8', 29),
(49, 72, 79, 24, 4.1660, '2026-10-20 09:28:45', 'PAY-20261020-D4EBB8', 29),
(50, 72, 109, 24, 3.4160, '2026-10-20 09:28:45', 'PAY-20261020-D4EBB8', 29),
(51, 278, 71, 24, 38.2520, '2026-10-20 09:32:17', 'PAY-20261020-1AC631', 29),
(52, 278, 77, 24, 4.1660, '2026-10-20 09:32:17', 'PAY-20261020-1AC631', 29),
(53, 278, 79, 24, 4.1660, '2026-10-20 09:32:17', 'PAY-20261020-1AC631', 29),
(54, 278, 109, 24, 3.4160, '2026-10-20 09:32:17', 'PAY-20261020-1AC631', 29),
(55, 224, 71, 24, 71.6680, '2026-10-20 10:07:58', 'PAY-20261020-ED92FA', 29),
(56, 224, 77, 24, 4.1660, '2026-10-20 10:07:58', 'PAY-20261020-ED92FA', 29),
(57, 224, 79, 24, 4.1660, '2026-10-20 10:07:58', 'PAY-20261020-ED92FA', 29),
(58, 224, 109, 24, 3.4160, '2026-10-20 10:07:59', 'PAY-20261020-ED92FA', 29),
(59, 498, 72, 24, 34.0000, '2026-10-20 10:14:45', 'PAY-20261020-585C95', 29),
(60, 498, 80, 24, 4.1660, '2026-10-20 10:14:45', 'PAY-20261020-585C95', 29),
(61, 498, 110, 24, 3.4160, '2026-10-20 10:14:45', 'PAY-20261020-585C95', 29),
(62, 336, 111, 24, 3.4160, '2026-10-20 10:43:55', 'PAY-20261020-BA4E23', 29),
(63, 751, 74, 24, 30.0000, '2026-10-20 10:48:37', 'PAY-20261020-5CDACD', 29),
(64, 751, 74, 24, 58.3340, '2026-10-20 10:57:05', 'PAY-20261020-1CE644', 29),
(65, 751, 82, 24, 4.1660, '2026-10-20 10:57:05', 'PAY-20261020-1CE644', 29),
(66, 751, 112, 24, 3.4160, '2026-10-20 10:57:05', 'PAY-20261020-1CE644', 29),
(67, 751, 74, 24, 1.6660, '2026-10-20 11:05:14', 'PAY-20261020-AC6EA3', 29),
(68, 197, 72, 24, 90.0000, '2026-10-20 11:17:39', 'PAY-20261020-30B7D2', 29),
(69, 197, 80, 24, 4.1660, '2026-10-20 11:17:39', 'PAY-20261020-30B7D2', 29),
(70, 197, 110, 24, 3.4160, '2026-10-20 11:17:39', 'PAY-20261020-30B7D2', 29),
(71, 662, 112, 24, 3.4160, '2026-10-20 11:34:49', 'PAY-20261020-9B5B6C', 29),
(72, 93, 109, 24, 3.4160, '2026-10-20 11:36:15', 'PAY-20261020-FD0129', 29),
(73, 503, 110, 24, 3.4160, '2026-10-20 11:37:33', 'PAY-20261020-D2D21A', 29),
(74, 599, 111, 24, 3.4160, '2026-10-20 11:38:11', 'PAY-20261020-310635', 29),
(75, 822, 112, 24, 3.4160, '2026-10-20 11:39:19', 'PAY-20261020-749741', 29),
(76, 702, 112, 24, 3.4160, '2026-10-20 11:40:28', 'PAY-20261020-C0802C', 29),
(77, 788, 112, 24, 3.4160, '2026-10-20 12:06:55', 'PAY-20261020-F6D946', 29),
(78, 600, 111, 24, 3.4160, '2026-10-20 12:07:56', 'PAY-20261020-CEA526', 29),
(79, 911, 112, 24, 3.4160, '2026-10-20 12:10:37', 'PAY-20261020-D028BF', 29),
(80, 879, 74, 24, 17.4000, '2026-10-20 12:14:19', 'PAY-20261020-BDD4FD', 29),
(81, 879, 112, 24, 3.4160, '2026-10-20 12:14:19', 'PAY-20261020-BDD4FD', 29),
(82, 131, 108, 24, 3.4160, '2026-10-20 12:17:01', 'PAY-20261020-D329BA', 29),
(83, 906, 112, 24, 3.4160, '2026-10-20 12:17:54', 'PAY-20261020-2E011B', 29),
(84, 853, 112, 24, 3.4160, '2026-10-20 12:18:39', 'PAY-20261020-F94084', 29),
(85, 638, 112, 24, 3.4160, '2026-10-20 12:19:30', 'PAY-20261020-2AB768', 29),
(86, 527, 108, 24, 3.4160, '2026-10-20 12:20:14', 'PAY-20261020-EDEF1A', 29),
(87, 307, 111, 24, 3.4160, '2026-10-20 12:21:04', 'PAY-20261020-0C7487', 29),
(88, 713, 112, 24, 3.4160, '2026-10-20 12:22:30', 'PAY-20261020-67D1BF', 29),
(89, 490, 110, 24, 3.4160, '2026-10-20 12:23:05', 'PAY-20261020-9EC8C7', 29),
(90, 709, 112, 24, 3.4160, '2026-10-20 12:24:52', 'PAY-20261020-4B9112', 29),
(91, 185, 110, 24, 3.4160, '2026-10-20 12:25:27', 'PAY-20261020-7436CD', 29),
(92, 424, 111, 24, 3.4160, '2026-10-20 12:26:09', 'PAY-20261020-17B8DB', 29),
(93, 952, 108, 24, 3.4160, '2026-10-20 12:26:43', 'PAY-20261020-304FA6', 29),
(94, 326, 111, 24, 3.4160, '2026-10-20 12:54:39', 'PAY-20261020-F82C41', 29),
(95, 922, 70, 24, 36.5000, '2026-10-21 04:55:22', 'PAY-20261021-ADA8DC', 29),
(96, 922, 108, 24, 3.4160, '2026-10-21 04:55:22', 'PAY-20261021-ADA8DC', 29),
(97, 790, 108, 24, 3.4160, '2026-10-21 04:59:34', 'PAY-20261021-6BFF64', 29),
(98, 922, 70, 24, 0.0800, '2026-10-21 05:03:39', 'PAY-20261021-B74081', 29),
(99, 922, 70, 24, 0.0040, '2026-10-21 05:05:07', 'PAY-20261021-33D286', 29),
(100, 246, 71, 24, 111.6680, '2026-10-21 05:42:07', 'PAY-20261021-F2D46A', 29),
(101, 246, 77, 24, 4.1660, '2026-10-21 05:42:07', 'PAY-20261021-F2D46A', 29),
(102, 246, 79, 24, 4.1660, '2026-10-21 05:42:07', 'PAY-20261021-F2D46A', 29),
(103, 246, 109, 24, 3.4160, '2026-10-21 05:42:07', 'PAY-20261021-F2D46A', 29),
(104, 491, 72, 24, 20.0000, '2026-10-21 06:02:01', 'PAY-20261021-9972E5', 29),
(105, 718, 72, 24, 20.0000, '2026-10-21 06:04:53', 'PAY-20261021-5018C6', 29),
(106, 718, 110, 24, 3.1660, '2026-10-21 06:04:53', 'PAY-20261021-5018C6', 29),
(107, 348, 71, 24, 20.0000, '2026-10-21 06:06:40', 'PAY-20261021-04B1CB', 29),
(108, 76, 71, 24, 41.6680, '2026-10-21 06:16:45', 'PAY-20261021-D3A0D2', 29),
(109, 76, 77, 24, 4.1660, '2026-10-21 06:16:45', 'PAY-20261021-D3A0D2', 29),
(110, 76, 79, 24, 4.1660, '2026-10-21 06:16:45', 'PAY-20261021-D3A0D2', 29),
(111, 891, 74, 24, 62.4180, '2026-10-21 06:22:32', 'PAY-20261021-8CD2A6', 29),
(112, 891, 82, 24, 4.1660, '2026-10-21 06:22:32', 'PAY-20261021-8CD2A6', 29),
(113, 891, 112, 24, 3.4160, '2026-10-21 06:22:32', 'PAY-20261021-8CD2A6', 29),
(114, 408, 73, 24, 54.0850, '2026-10-21 06:26:19', 'PAY-20261021-BC82EC', 29),
(115, 408, 76, 24, 8.3330, '2026-10-21 06:26:19', 'PAY-20261021-BC82EC', 29),
(116, 408, 81, 24, 4.1660, '2026-10-21 06:26:19', 'PAY-20261021-BC82EC', 29),
(117, 408, 111, 24, 3.4160, '2026-10-21 06:26:19', 'PAY-20261021-BC82EC', 29),
(118, 794, 82, 24, 4.1660, '2026-10-21 06:33:22', 'PAY-20261021-204B82', 29),
(119, 794, 112, 24, 3.4160, '2026-10-21 06:33:22', 'PAY-20261021-204B82', 29),
(120, 544, 70, 24, 17.5010, '2026-10-21 06:36:34', 'PAY-20261021-25374D', 29),
(121, 544, 75, 24, 8.3330, '2026-10-21 06:36:34', 'PAY-20261021-25374D', 29),
(122, 544, 78, 24, 4.1660, '2026-10-21 06:36:34', 'PAY-20261021-25374D', 29),
(123, 544, 108, 24, 3.4160, '2026-10-21 06:36:34', 'PAY-20261021-25374D', 29),
(124, 585, 73, 24, 17.2010, '2026-10-21 06:42:00', 'PAY-20261021-83229D', 29),
(125, 585, 76, 24, 8.3330, '2026-10-21 06:42:00', 'PAY-20261021-83229D', 29),
(126, 585, 81, 24, 4.1660, '2026-10-21 06:42:00', 'PAY-20261021-83229D', 29),
(127, 585, 111, 24, 3.4160, '2026-10-21 06:42:00', 'PAY-20261021-83229D', 29),
(128, 871, 112, 24, 3.4160, '2026-10-21 06:43:55', 'PAY-20261021-B6B919', 29),
(129, 628, 111, 24, 3.4160, '2026-10-21 07:35:42', 'PAY-20261021-ED43F0', 29),
(130, 564, 108, 24, 3.4160, '2026-10-21 07:38:37', 'PAY-20261021-DB4FDF', 29),
(131, 572, 111, 24, 3.4160, '2026-10-21 07:39:22', 'PAY-20261021-A3D60B', 29),
(132, 354, 109, 24, 3.4160, '2026-10-21 07:40:28', 'PAY-20261021-C56879', 29),
(133, 119, 108, 24, 3.4160, '2026-10-21 08:11:52', 'PAY-20261021-81A328', 29),
(134, 843, 112, 24, 3.4160, '2026-10-21 08:49:47', 'PAY-20261021-B7ED0E', 29),
(135, 75, 109, 24, 3.4160, '2026-10-21 08:52:36', 'PAY-20261021-4BFB9F', 29),
(136, 648, 112, 24, 3.4160, '2026-10-21 08:54:45', 'PAY-20261021-59EE20', 29),
(137, 335, 111, 24, 3.4160, '2026-10-21 08:59:17', 'PAY-20261021-591622', 29),
(138, 722, 112, 24, 3.4160, '2026-10-21 09:05:05', 'PAY-20261021-15DF66', 29),
(139, 57, 109, 24, 3.4160, '2026-10-21 09:06:19', 'PAY-20261021-BBBE24', 29),
(140, 749, 112, 24, 3.4160, '2026-10-21 09:16:34', 'PAY-20261021-21A3B7', 29),
(141, 857, 112, 24, 3.4160, '2026-10-21 09:19:09', 'PAY-20261021-D0DCC6', 29),
(142, 614, 111, 24, 3.4160, '2026-10-21 09:41:46', 'PAY-20261021-A68787', 29),
(143, 401, 111, 24, 3.4160, '2026-10-21 09:43:00', 'PAY-20261021-4A1C83', 29),
(144, 671, 112, 24, 3.4160, '2026-10-21 09:44:36', 'PAY-20261021-4DF200', 29),
(145, 338, 111, 24, 3.4160, '2026-10-21 10:10:32', 'PAY-20261021-8C26CF', 29),
(146, 485, 110, 24, 3.4160, '2026-10-21 10:12:22', 'PAY-20261021-6CCDED', 29),
(147, 370, 108, 24, 3.4160, '2026-10-21 10:13:28', 'PAY-20261021-87B600', 29),
(148, 307, 73, 24, 20.0000, '2026-10-21 10:17:29', 'PAY-20261021-94AEF4', 29),
(149, 490, 72, 24, 15.0000, '2026-10-21 10:18:56', 'PAY-20261021-035325', 29),
(150, 713, 74, 24, 3.0000, '2026-10-21 10:20:14', 'PAY-20261021-EBACE6', 29),
(151, 86, 109, 24, 3.4160, '2026-10-21 10:21:59', 'PAY-20261021-74E1BE', 29),
(152, 423, 111, 24, 3.4160, '2026-10-21 10:23:41', 'PAY-20261021-DEEA19', 29),
(153, 810, 112, 24, 3.4160, '2026-10-21 10:24:35', 'PAY-20261021-3D11AD', 29),
(154, 653, 112, 24, 3.4160, '2026-10-21 10:25:32', 'PAY-20261021-C158C9', 29),
(155, 462, 108, 24, 3.4160, '2026-10-21 10:26:34', 'PAY-20261021-A5FB00', 29),
(156, 453, 108, 24, 3.4160, '2026-10-21 10:27:24', 'PAY-20261021-C27EE5', 29),
(157, 184, 110, 24, 3.4160, '2026-10-21 10:30:06', 'PAY-20261021-EBB2BD', 29),
(158, 295, 108, 24, 3.4160, '2026-10-21 10:31:29', 'PAY-20261021-15F0D2', 29),
(159, 566, 108, 24, 3.4160, '2026-10-21 10:32:42', 'PAY-20261021-AD12CC', 29),
(160, 619, 111, 24, 3.4160, '2026-10-21 10:33:42', 'PAY-20261021-6B4F45', 29),
(161, 654, 112, 24, 3.4160, '2026-10-21 10:34:34', 'PAY-20261021-A2AE98', 29),
(162, 287, 108, 24, 3.4160, '2026-10-21 10:35:24', 'PAY-20261021-C1E658', 29),
(163, 386, 108, 24, 3.4160, '2026-10-21 10:36:42', 'PAY-20261021-A7FF7B', 29),
(164, 861, 112, 24, 3.4160, '2026-10-21 10:59:46', 'PAY-20261021-277145', 29),
(165, 292, 70, 24, 16.5840, '2026-10-21 11:08:15', 'PAY-20261021-F7F86A', 29),
(166, 292, 108, 24, 3.4160, '2026-10-21 11:08:15', 'PAY-20261021-F7F86A', 29),
(167, 477, 108, 24, 3.4160, '2026-10-21 11:15:50', 'PAY-20261021-669D5D', 29),
(168, 371, 108, 24, 3.4160, '2026-10-21 11:16:33', 'PAY-20261021-19544D', 29),
(169, 721, 74, 24, 36.5840, '2026-10-22 06:13:02', 'PAY-20261022-EE6243', 29),
(170, 721, 112, 24, 3.4160, '2026-10-22 06:13:02', 'PAY-20261022-EE6243', 29),
(171, 463, 70, 24, 25.7180, '2026-10-22 06:29:31', 'PAY-20261022-B6F852', 29),
(172, 463, 78, 24, 4.1660, '2026-10-22 06:29:31', 'PAY-20261022-B6F852', 29),
(173, 463, 108, 24, 3.4160, '2026-10-22 06:29:31', 'PAY-20261022-B6F852', 29),
(174, 780, 112, 24, 3.4160, '2026-10-22 06:55:07', 'PAY-20261022-B9458D', 29),
(175, 658, 112, 24, 3.4160, '2026-10-22 06:56:17', 'PAY-20261022-12D60C', 29),
(176, 102, 109, 24, 3.4160, '2026-10-22 06:57:10', 'PAY-20261022-690173', 29),
(177, 634, 111, 24, 3.4160, '2026-10-22 06:58:11', 'PAY-20261022-376DDF', 29),
(178, 929, 108, 24, 3.4160, '2026-10-22 07:01:34', 'PAY-20261022-E1A9ED', 29),
(179, 207, 109, 24, 3.4160, '2026-10-22 07:02:38', 'PAY-20261022-EEB853', 29),
(180, 529, 108, 24, 3.4160, '2026-10-22 07:03:34', 'PAY-20261022-6A3F6B', 29),
(181, 121, 108, 24, 3.4160, '2026-10-22 07:04:26', 'PAY-20261022-A53026', 29),
(182, 516, 108, 24, 3.4160, '2026-10-22 07:05:13', 'PAY-20261022-911DA7', 29),
(183, 720, 112, 24, 3.4160, '2026-10-22 07:06:31', 'PAY-20261022-7AE353', 29),
(184, 306, 108, 24, 3.4160, '2026-10-22 07:07:40', 'PAY-20261022-C47D18', 29),
(185, 219, 109, 24, 3.4160, '2026-10-22 07:08:36', 'PAY-20261022-4B0605', 29),
(186, 299, 108, 24, 3.4160, '2026-10-22 07:09:41', 'PAY-20261022-56FBEA', 29),
(187, 398, 108, 24, 3.4160, '2026-10-22 07:11:02', 'PAY-20261022-699077', 29),
(188, 136, 108, 24, 3.4160, '2026-10-22 07:11:55', 'PAY-20261022-BC911B', 29),
(189, 739, 112, 24, 3.4160, '2026-10-22 07:12:54', 'PAY-20261022-62B7AB', 29),
(190, 329, 111, 24, 3.4160, '2026-10-22 07:13:56', 'PAY-20261022-4BF656', 29),
(191, 675, 112, 24, 3.4160, '2026-10-22 07:14:45', 'PAY-20261022-598AAF', 29),
(192, 595, 111, 24, 3.4160, '2026-10-22 07:15:43', 'PAY-20261022-F1CAA2', 29),
(193, 598, 111, 24, 3.4160, '2026-10-22 07:17:52', 'PAY-20261022-0E458F', 29),
(194, 534, 108, 24, 3.4160, '2026-10-22 07:20:05', 'PAY-20261022-594761', 29),
(195, 934, 108, 24, 3.4160, '2026-10-22 07:21:26', 'PAY-20261022-62474C', 29),
(196, 921, 70, 24, 22.5000, '2026-10-22 07:26:22', 'PAY-20261022-E30DBD', 29),
(197, 921, 108, 24, 3.4160, '2026-10-22 07:26:22', 'PAY-20261022-E30DBD', 29),
(198, 297, 70, 24, 22.5000, '2026-10-22 07:27:55', 'PAY-20261022-BDFDC4', 29),
(199, 297, 108, 24, 3.4160, '2026-10-22 07:27:55', 'PAY-20261022-BDFDC4', 29),
(200, 831, 112, 24, 3.4160, '2026-10-22 07:29:16', 'PAY-20261022-CB1A5E', 29),
(201, 806, 112, 24, 3.4160, '2026-10-22 07:36:45', 'PAY-20261022-DDCBB0', 29),
(202, 664, 112, 24, 3.4160, '2026-10-22 07:38:38', 'PAY-20261022-EF1EF8', 29),
(203, 581, 111, 24, 3.4160, '2026-10-22 07:39:42', 'PAY-20261022-ED5416', 29),
(204, 767, 112, 24, 3.4160, '2026-10-22 07:50:43', 'PAY-20261022-3874D7', 29),
(205, 380, 108, 24, 3.4160, '2026-10-22 07:51:48', 'PAY-20261022-4C7E1E', 29),
(206, 562, 108, 24, 3.4160, '2026-10-22 07:54:47', 'PAY-20261022-7502F8', 29),
(207, 474, 108, 24, 3.4160, '2026-10-22 07:55:59', 'PAY-20261022-FF26FF', 29),
(208, 366, 109, 24, 3.4160, '2026-10-22 07:58:19', 'PAY-20261022-B61379', 29),
(209, 688, 112, 24, 3.4160, '2026-10-22 08:02:41', 'PAY-20261022-106921', 29),
(210, 435, 111, 24, 3.4160, '2026-10-22 08:03:30', 'PAY-20261022-243BC4', 29),
(211, 82, 71, 24, 38.2520, '2026-10-22 08:11:40', 'PAY-20261022-CB8524', 29),
(212, 82, 77, 24, 4.1660, '2026-10-22 08:11:40', 'PAY-20261022-CB8524', 29),
(213, 82, 79, 24, 4.1660, '2026-10-22 08:11:40', 'PAY-20261022-CB8524', 29),
(214, 82, 109, 24, 3.4160, '2026-10-22 08:11:40', 'PAY-20261022-CB8524', 29),
(215, 53, 71, 24, 16.5840, '2026-10-22 08:13:57', 'PAY-20261022-534F40', 29),
(216, 53, 109, 24, 3.4160, '2026-10-22 08:13:57', 'PAY-20261022-534F40', 29),
(217, 111, 70, 24, 16.5840, '2026-10-22 08:16:17', 'PAY-20261022-183183', 29),
(218, 111, 108, 24, 3.4160, '2026-10-22 08:16:17', 'PAY-20261022-183183', 29),
(219, 154, 108, 24, 3.4160, '2026-10-22 08:21:21', 'PAY-20261022-113DE7', 29),
(220, 663, 112, 24, 3.4160, '2026-10-22 08:23:58', 'PAY-20261022-EB760A', 29),
(221, 466, 108, 24, 3.4160, '2026-10-22 08:31:57', 'PAY-20261022-D65808', 29),
(222, 496, 110, 24, 3.4160, '2026-10-22 08:32:58', 'PAY-20261022-AB8055', 29),
(223, 187, 110, 24, 3.4160, '2026-10-22 08:35:43', 'PAY-20261022-FCB42F', 29),
(224, 536, 108, 24, 3.4160, '2026-10-22 09:12:10', 'PAY-20261022-AC88D9', 29),
(225, 171, 108, 24, 3.4160, '2026-10-22 09:13:03', 'PAY-20261022-F28844', 29),
(226, 215, 109, 24, 3.4160, '2026-10-22 09:13:48', 'PAY-20261022-CBEE2A', 29),
(227, 596, 111, 24, 3.4160, '2026-10-22 09:14:32', 'PAY-20261022-854839', 29),
(228, 764, 112, 24, 3.4160, '2026-10-22 09:15:25', 'PAY-20261022-D0880C', 29),
(229, 88, 109, 24, 3.4160, '2026-10-22 09:16:52', 'PAY-20261022-434FEE', 29),
(230, 545, 108, 24, 3.4160, '2026-10-22 09:18:53', 'PAY-20261022-DDD7A9', 29),
(231, 873, 112, 24, 3.4160, '2026-10-22 09:23:50', 'PAY-20261022-649552', 29),
(232, 558, 108, 24, 3.4160, '2026-10-22 09:24:34', 'PAY-20261022-24C1C7', 29),
(233, 901, 112, 24, 3.4160, '2026-10-22 09:28:07', 'PAY-20261022-71F588', 29),
(234, 105, 108, 24, 3.4160, '2026-10-22 09:28:47', 'PAY-20261022-F50C3A', 29),
(235, 126, 108, 24, 3.4160, '2026-10-22 09:29:54', 'PAY-20261022-2A2988', 29),
(236, 369, 109, 24, 3.4160, '2026-10-22 09:30:47', 'PAY-20261022-7090C2', 29),
(237, 685, 112, 24, 3.4160, '2026-10-22 09:40:01', 'PAY-20261022-1CD861', 29),
(238, 576, 111, 24, 3.4160, '2026-10-22 09:40:46', 'PAY-20261022-EEDCF9', 29),
(239, 30, 109, 24, 3.4160, '2026-10-22 10:06:03', 'PAY-20261022-BD0674', 29),
(240, 502, 110, 24, 3.4160, '2026-10-22 10:07:42', 'PAY-20261022-EB88C8', 29),
(241, 476, 108, 24, 3.4160, '2026-10-22 10:08:45', 'PAY-20261022-DB6CF0', 29),
(242, 962, 112, 24, 3.4160, '2026-10-22 10:19:59', 'PAY-20261022-F38D46', 29),
(243, 959, 109, 24, 3.4160, '2026-10-22 10:21:23', 'PAY-20261022-3706CB', 29),
(244, 960, 111, 24, 3.4160, '2026-10-22 10:25:36', 'PAY-20261022-0BCFA1', 29),
(245, 963, 112, 24, 3.4160, '2026-10-22 10:26:43', 'PAY-20261022-38EF94', 29),
(246, 961, 111, 24, 3.4160, '2026-10-22 10:27:23', 'PAY-20261022-BC2EEE', 29),
(247, 958, 110, 24, 3.4160, '2026-10-22 10:29:07', 'PAY-20261022-3C32FA', 29),
(248, 964, 108, 24, 3.4160, '2026-10-22 10:30:20', 'PAY-20261022-C599C8', 29),
(249, 965, 108, 24, 3.4160, '2026-10-22 10:30:58', 'PAY-20261022-277106', 29),
(250, 862, 74, 24, 42.4180, '2026-10-22 10:35:20', 'PAY-20261022-803CCE', 29),
(251, 862, 82, 24, 4.1660, '2026-10-22 10:35:20', 'PAY-20261022-803CCE', 29),
(252, 862, 112, 24, 3.4160, '2026-10-22 10:35:20', 'PAY-20261022-803CCE', 29),
(253, 362, 71, 24, 133.3334, '2026-10-22 10:42:46', 'PAY-20261022-68803A', 29),
(254, 362, 77, 24, 8.3330, '2026-10-22 10:42:46', 'PAY-20261022-68803A', 29),
(255, 362, 79, 24, 8.3330, '2026-10-22 10:42:46', 'PAY-20261022-68803A', 29),
(256, 362, 109, 24, 3.4160, '2026-10-22 10:42:46', 'PAY-20261022-68803A', 29),
(257, 430, 111, 24, 3.4160, '2026-10-22 11:02:24', 'PAY-20261022-0C89E3', 29),
(258, 216, 109, 24, 3.4160, '2026-10-22 11:03:17', 'PAY-20261022-594A8E', 29),
(259, 966, 111, 24, 3.4160, '2026-10-22 11:04:55', 'PAY-20261022-7D2782', 29),
(260, 409, 111, 24, 3.4160, '2026-10-22 11:08:42', 'PAY-20261022-A74F18', 29),
(261, 890, 112, 24, 3.4160, '2026-10-22 11:09:13', 'PAY-20261022-971BF8', 29),
(262, 412, 111, 24, 3.4160, '2026-10-22 11:10:20', 'PAY-20261022-C4EF0F', 29),
(263, 402, 111, 24, 3.4160, '2026-10-22 11:10:57', 'PAY-20261022-1A0499', 29),
(264, 452, 108, 24, 3.4160, '2026-10-22 11:11:33', 'PAY-20261022-5293B8', 29),
(265, 943, 108, 24, 3.4160, '2026-10-22 11:12:09', 'PAY-20261022-965C6C', 29),
(266, 931, 108, 24, 3.4160, '2026-10-22 11:13:05', 'PAY-20261022-1187A2', 29),
(267, 645, 112, 24, 3.4160, '2026-10-22 11:13:42', 'PAY-20261022-637E38', 29),
(268, 303, 108, 24, 3.4160, '2026-10-22 11:14:17', 'PAY-20261022-9229C4', 29),
(269, 280, 108, 24, 3.4160, '2026-10-22 11:14:48', 'PAY-20261022-870A7E', 29),
(270, 546, 108, 24, 3.4160, '2026-10-22 11:15:23', 'PAY-20261022-B32DB5', 29),
(271, 181, 110, 24, 3.4160, '2026-10-22 11:15:49', 'PAY-20261022-5CE54E', 29),
(272, 771, 112, 24, 3.4160, '2026-10-22 11:16:39', 'PAY-20261022-71F32B', 29),
(273, 406, 111, 24, 3.4160, '2026-10-22 11:17:20', 'PAY-20261022-04B7C5', 29),
(274, 624, 111, 24, 3.4160, '2026-10-22 11:17:48', 'PAY-20261022-CC4C9C', 29),
(275, 148, 108, 24, 3.4160, '2026-10-22 11:18:14', 'PAY-20261022-6F1CAE', 29),
(276, 155, 108, 24, 3.4160, '2026-10-22 11:18:52', 'PAY-20261022-C2968A', 29),
(277, 54, 109, 24, 3.4160, '2026-10-22 11:19:58', 'PAY-20261022-E295BA', 29),
(278, 657, 112, 24, 3.4160, '2026-10-22 11:20:42', 'PAY-20261022-A53455', 29),
(279, 309, 111, 24, 3.4160, '2026-10-22 11:21:10', 'PAY-20261022-6001CE', 29),
(280, 524, 108, 24, 3.4160, '2026-10-22 11:22:31', 'PAY-20261022-737B55', 29),
(281, 525, 108, 24, 3.4160, '2026-10-22 11:23:15', 'PAY-20261022-357ABA', 29),
(282, 967, 111, 24, 3.4160, '2026-10-22 11:27:13', 'PAY-20261022-11231C', 29),
(283, 495, 110, 24, 3.4160, '2026-10-22 11:27:47', 'PAY-20261022-354901', 29),
(284, 115, 108, 24, 3.4160, '2026-10-22 11:28:27', 'PAY-20261022-BD760E', 29),
(285, 743, 112, 24, 3.4160, '2026-10-22 11:29:10', 'PAY-20261022-670331', 29),
(286, 742, 112, 24, 3.4160, '2026-10-22 11:29:45', 'PAY-20261022-99890A', 29),
(287, 868, 112, 24, 3.4160, '2026-10-22 11:30:30', 'PAY-20261022-6D63F7', 29),
(288, 481, 110, 24, 3.4160, '2026-10-22 11:31:49', 'PAY-20261022-54020D', 29),
(289, 625, 111, 24, 3.4160, '2026-10-22 11:32:31', 'PAY-20261022-FA5897', 29),
(290, 935, 108, 24, 3.4160, '2026-10-22 11:33:18', 'PAY-20261022-E840F4', 29),
(291, 391, 108, 24, 3.4160, '2026-10-22 11:34:46', 'PAY-20261022-68A125', 29),
(292, 257, 109, 24, 3.4160, '2026-10-22 11:35:21', 'PAY-20261022-9DC882', 29),
(293, 689, 112, 24, 3.4160, '2026-10-22 11:35:54', 'PAY-20261022-A02865', 29),
(294, 724, 112, 24, 3.4160, '2026-10-22 11:36:39', 'PAY-20261022-72857D', 29),
(295, 357, 109, 24, 3.4160, '2026-10-22 11:37:15', 'PAY-20261022-B7847E', 29),
(296, 541, 108, 24, 3.4160, '2026-10-22 11:39:48', 'PAY-20261022-4E27F4', 29),
(297, 829, 112, 24, 3.4160, '2026-10-22 11:40:32', 'PAY-20261022-06BA61', 29),
(298, 670, 112, 24, 3.4160, '2026-10-22 11:41:30', 'PAY-20261022-A27638', 29),
(299, 144, 108, 24, 3.4160, '2026-10-22 11:47:04', 'PAY-20261022-88B881', 29),
(300, 930, 108, 24, 3.4160, '2026-10-22 11:47:56', 'PAY-20261022-CC8E79', 29),
(301, 532, 108, 24, 3.4160, '2026-10-22 11:54:02', 'PAY-20261022-AE9B10', 29),
(302, 781, 112, 24, 3.4160, '2026-10-22 11:54:46', 'PAY-20261022-65409E', 29),
(303, 405, 111, 24, 3.4160, '2026-10-22 11:55:39', 'PAY-20261022-B0B291', 29),
(304, 141, 108, 24, 3.4160, '2026-10-23 06:13:12', 'PAY-20261023-89C301', 29),
(305, 31, 109, 24, 3.4160, '2026-10-23 06:14:11', 'PAY-20261023-39D41A', 29),
(306, 143, 108, 24, 3.4160, '2026-10-23 06:14:56', 'PAY-20261023-0DEF30', 29),
(307, 955, 109, 24, 3.4160, '2026-10-23 06:15:48', 'PAY-20261023-490D56', 29),
(308, 898, 74, 24, 24.5840, '2026-10-23 06:23:49', 'PAY-20261023-5E7FB8', 29),
(309, 898, 112, 24, 3.4160, '2026-10-23 06:23:49', 'PAY-20261023-5E7FB8', 29),
(310, 552, 108, 24, 3.4160, '2026-10-23 06:32:22', 'PAY-20261023-6DFE3E', 29),
(311, 953, 108, 24, 3.4160, '2026-10-23 06:33:26', 'PAY-20261023-69DB22', 29),
(312, 687, 112, 24, 3.4160, '2026-10-23 06:34:27', 'PAY-20261023-33FE58', 29),
(313, 389, 108, 24, 3.4160, '2026-10-23 06:35:16', 'PAY-20261023-428DAF', 29),
(314, 373, 108, 24, 3.4160, '2026-10-23 06:36:00', 'PAY-20261023-07A575', 29),
(315, 777, 112, 24, 3.4160, '2026-10-23 06:37:00', 'PAY-20261023-C447AC', 29),
(316, 622, 111, 24, 3.4160, '2026-10-23 06:38:07', 'PAY-20261023-F08CC1', 29),
(317, 174, 110, 24, 3.4160, '2026-10-23 06:39:26', 'PAY-20261023-EE08F9', 29),
(318, 837, 112, 24, 3.4160, '2026-10-23 06:40:25', 'PAY-20261023-9E2529', 29),
(319, 741, 112, 24, 3.4160, '2026-10-23 06:41:22', 'PAY-20261023-255AA0', 29),
(320, 786, 112, 24, 3.4160, '2026-10-23 06:42:05', 'PAY-20261023-D05F36', 29),
(321, 208, 109, 24, 3.4160, '2026-10-23 06:42:59', 'PAY-20261023-30E87A', 29),
(322, 900, 112, 24, 3.4160, '2026-10-23 06:43:42', 'PAY-20261023-EAC689', 29),
(323, 418, 111, 24, 3.4160, '2026-10-23 06:44:42', 'PAY-20261023-ADEFE9', 29),
(324, 342, 109, 24, 3.4160, '2026-10-23 06:45:51', 'PAY-20261023-F51087', 29),
(325, 451, 108, 24, 3.4160, '2026-10-23 06:53:24', 'PAY-20261023-4EA25D', 29),
(326, 530, 108, 24, 3.4160, '2026-10-23 06:54:21', 'PAY-20261023-D85BA9', 29),
(327, 768, 112, 24, 3.4160, '2026-10-23 06:55:17', 'PAY-20261023-506817', 29),
(328, 351, 109, 24, 3.4160, '2026-10-23 06:59:06', 'PAY-20261023-A62B1A', 29),
(329, 684, 112, 24, 3.4160, '2026-10-23 06:59:55', 'PAY-20261023-B7E9C0', 29),
(330, 773, 74, 24, 90.0000, '2026-10-23 07:18:02', 'PAY-20261023-A5FD88', 29),
(331, 773, 82, 24, 4.1660, '2026-10-23 07:18:02', 'PAY-20261023-A5FD88', 29),
(332, 773, 112, 24, 3.4160, '2026-10-23 07:18:02', 'PAY-20261023-A5FD88', 29),
(333, 590, 111, 24, 3.4160, '2026-10-23 07:33:12', 'PAY-20261023-88E96E', 29),
(334, 438, 111, 24, 3.4160, '2026-10-23 07:34:11', 'PAY-20261023-3CBEAD', 29),
(335, 700, 112, 24, 3.4160, '2026-10-23 07:35:01', 'PAY-20261023-5C53FB', 29),
(336, 78, 109, 24, 3.4160, '2026-10-23 07:35:51', 'PAY-20261023-7900CE', 29),
(337, 145, 108, 24, 3.4160, '2026-10-23 07:36:30', 'PAY-20261023-E67927', 29),
(338, 139, 108, 24, 3.4160, '2026-10-23 07:37:57', 'PAY-20261023-592D42', 29),
(339, 602, 111, 24, 3.4160, '2026-10-23 07:39:36', 'PAY-20261023-8B7276', 29),
(340, 647, 112, 24, 3.4160, '2026-10-23 07:40:52', 'PAY-20261023-442304', 29),
(341, 464, 108, 24, 3.4160, '2026-10-23 07:47:02', 'PAY-20261023-62A477', 29),
(342, 926, 108, 24, 3.4160, '2026-10-23 07:47:50', 'PAY-20261023-6B64B7', 29),
(343, 570, 111, 24, 3.4160, '2026-10-23 07:49:21', 'PAY-20261023-14EA7D', 29),
(344, 355, 109, 24, 3.4160, '2026-10-23 07:49:55', 'PAY-20261023-3EDD57', 29),
(345, 70, 109, 24, 3.4160, '2026-10-23 07:50:48', 'PAY-20261023-8B00EF', 29),
(346, 514, 110, 24, 3.4160, '2026-10-23 07:51:43', 'PAY-20261023-F756AA', 29),
(347, 567, 108, 24, 3.4160, '2026-10-23 07:52:50', 'PAY-20261023-2D05C7', 29),
(348, 580, 111, 24, 3.4160, '2026-10-23 07:53:46', 'PAY-20261023-AF27BA', 29),
(349, 183, 110, 24, 3.4160, '2026-10-23 07:54:25', 'PAY-20261023-1C19E5', 29),
(350, 914, 112, 24, 3.4160, '2026-10-23 07:59:53', 'PAY-20261023-93C5FF', 29),
(351, 765, 112, 24, 3.4160, '2026-10-23 08:00:30', 'PAY-20261023-E09D52', 29),
(352, 725, 112, 24, 3.4160, '2026-10-23 08:02:33', 'PAY-20261023-902ECE', 29),
(353, 797, 112, 24, 3.4160, '2026-10-23 08:03:15', 'PAY-20261023-36DEF8', 29),
(354, 565, 108, 24, 3.4160, '2026-10-23 08:04:28', 'PAY-20261023-C91461', 29),
(355, 569, 111, 24, 3.4160, '2026-10-23 08:05:24', 'PAY-20261023-489485', 29),
(356, 79, 109, 24, 3.4160, '2026-10-23 08:09:14', 'PAY-20261023-A3EB02', 29),
(357, 374, 108, 24, 3.4160, '2026-10-23 08:10:04', 'PAY-20261023-C943CB', 29),
(358, 344, 109, 24, 3.4160, '2026-10-23 08:16:07', 'PAY-20261023-7345BD', 29),
(359, 549, 108, 24, 3.4160, '2026-10-23 08:16:53', 'PAY-20261023-5BC819', 29),
(360, 118, 70, 24, 16.5840, '2026-10-23 08:18:37', 'PAY-20261023-D05066', 29),
(361, 118, 108, 24, 3.4160, '2026-10-23 08:18:37', 'PAY-20261023-D05066', 29),
(362, 611, 111, 24, 3.4160, '2026-10-23 08:19:47', 'PAY-20261023-3140EB', 29),
(363, 841, 112, 24, 3.4160, '2026-10-23 08:22:52', 'PAY-20261023-C6F2D3', 29),
(364, 413, 111, 24, 3.4160, '2026-10-23 08:25:47', 'PAY-20261023-B32CB2', 29),
(365, 304, 108, 24, 3.4160, '2026-10-23 08:26:41', 'PAY-20261023-17860C', 29),
(366, 290, 108, 24, 3.4160, '2026-10-23 08:27:18', 'PAY-20261023-63274A', 29),
(367, 172, 110, 24, 3.4160, '2026-10-23 08:27:52', 'PAY-20261023-80C08D', 29),
(368, 375, 108, 24, 3.4160, '2026-10-23 08:29:00', 'PAY-20261023-C62854', 29),
(369, 942, 108, 24, 3.2080, '2026-10-23 08:35:49', 'PAY-20261023-50800F', 29),
(370, 937, 108, 24, 3.2080, '2026-10-23 08:41:02', 'PAY-20261023-E9382D', 29),
(371, 533, 108, 24, 3.2080, '2026-10-23 08:42:06', 'PAY-20261023-E3619B', 29),
(372, 655, 112, 24, 3.2080, '2026-10-23 08:42:44', 'PAY-20261023-436043', 29),
(373, 636, 112, 24, 3.2080, '2026-10-23 08:43:19', 'PAY-20261023-71CB1C', 29),
(374, 396, 108, 24, 3.2080, '2026-10-23 08:43:55', 'PAY-20261023-B76CC4', 29),
(375, 927, 108, 24, 3.2080, '2026-10-23 08:44:28', 'PAY-20261023-C3C614', 29),
(376, 478, 110, 24, 3.4160, '2026-10-23 08:44:55', 'PAY-20261023-7D6974', 29),
(377, 917, 112, 24, 3.2080, '2026-10-23 08:46:09', 'PAY-20261023-17F67A', 29),
(378, 62, 109, 24, 3.4160, '2026-10-23 08:47:19', 'PAY-20261023-7D81AD', 29),
(379, 302, 108, 24, 3.4160, '2026-10-23 08:56:51', 'PAY-20261023-37984F', 29),
(380, 77, 109, 24, 3.4160, '2026-10-23 08:57:33', 'PAY-20261023-DD27B1', 29),
(381, 594, 111, 24, 3.4160, '2026-10-23 08:58:22', 'PAY-20261023-E08AFB', 29),
(382, 726, 112, 24, 3.4160, '2026-10-23 08:59:15', 'PAY-20261023-34921C', 29),
(383, 618, 111, 24, 3.4160, '2026-10-23 09:00:07', 'PAY-20261023-7056FE', 29),
(384, 867, 112, 24, 3.4160, '2026-10-23 09:00:39', 'PAY-20261023-794761', 29),
(385, 196, 110, 24, 3.4160, '2026-10-23 09:01:16', 'PAY-20261023-C4E27A', 29),
(386, 591, 111, 24, 3.4160, '2026-10-23 09:02:33', 'PAY-20261023-95459F', 29),
(387, 738, 112, 24, 3.4160, '2026-10-23 09:03:39', 'PAY-20261023-BB7064', 29),
(388, 612, 111, 24, 3.4160, '2026-10-23 09:04:40', 'PAY-20261023-8CCEC9', 29),
(389, 361, 109, 24, 3.4160, '2026-10-23 09:05:29', 'PAY-20261023-963CA3', 29),
(390, 65, 109, 24, 3.4160, '2026-10-23 09:06:02', 'PAY-20261023-ADF7A3', 29),
(391, 243, 109, 24, 3.4160, '2026-10-23 09:06:39', 'PAY-20261023-F0EB9D', 29),
(392, 531, 108, 24, 3.4160, '2026-10-23 09:07:37', 'PAY-20261023-92F078', 29),
(393, 836, 74, 24, 50.0000, '2026-10-23 10:09:22', 'PAY-20261023-28AF08', 29),
(394, 656, 112, 24, 3.4160, '2026-10-23 10:23:14', 'PAY-20261023-228176', 29),
(395, 112, 108, 24, 3.4160, '2026-10-23 10:24:34', 'PAY-20261023-262BF1', 29),
(396, 209, 109, 24, 3.4160, '2026-10-23 10:25:30', 'PAY-20261023-A04E60', 29),
(397, 236, 109, 24, 3.4160, '2026-10-23 10:26:31', 'PAY-20261023-70A5AE', 29),
(398, 792, 112, 24, 3.4160, '2026-10-23 10:27:10', 'PAY-20261023-E49760', 29),
(399, 85, 109, 24, 3.4160, '2026-10-23 10:27:48', 'PAY-20261023-4F100A', 29),
(400, 848, 112, 24, 3.4160, '2026-10-23 10:28:37', 'PAY-20261023-5009DF', 29),
(401, 244, 109, 24, 3.4160, '2026-10-23 10:31:09', 'PAY-20261023-D2110E', 29),
(402, 491, 110, 24, 3.4160, '2026-10-23 10:35:38', 'PAY-20261023-ABF40C', 29),
(403, 421, 111, 24, 3.4160, '2026-10-23 10:36:23', 'PAY-20261023-7A3B63', 29),
(404, 795, 112, 24, 3.4160, '2026-10-23 10:37:07', 'PAY-20261023-352CF2', 29),
(405, 813, 112, 24, 3.4160, '2026-10-23 10:37:57', 'PAY-20261023-5A9525', 29),
(406, 667, 112, 24, 3.4160, '2026-10-23 10:38:39', 'PAY-20261023-F48CD0', 29),
(407, 324, 111, 24, 3.4160, '2026-10-23 10:39:50', 'PAY-20261023-6B72FB', 29),
(408, 213, 109, 24, 3.4160, '2026-10-23 10:40:51', 'PAY-20261023-3E846C', 29),
(409, 227, 109, 24, 3.4160, '2026-10-23 10:41:59', 'PAY-20261023-7822B2', 29),
(410, 840, 112, 24, 3.2080, '2026-10-23 10:43:22', 'PAY-20261023-A45862', 29),
(411, 784, 74, 24, 37.8000, '2026-10-23 10:54:34', 'PAY-20261023-A15867', 29),
(412, 784, 112, 24, 3.4160, '2026-10-23 10:54:34', 'PAY-20261023-A15867', 29),
(413, 353, 109, 24, 3.4160, '2026-10-23 10:57:39', 'PAY-20261023-3465CA', 29),
(414, 393, 108, 24, 3.2080, '2026-10-23 11:03:27', 'PAY-20261023-FDD926', 29),
(415, 483, 110, 24, 3.2080, '2026-10-23 11:04:56', 'PAY-20261023-8C1CE8', 29),
(416, 800, 112, 24, 3.4160, '2026-10-23 11:05:56', 'PAY-20261023-4A5769', 29),
(417, 847, 112, 24, 3.2080, '2026-10-23 11:10:01', 'PAY-20261023-9985CF', 29),
(418, 775, 112, 24, 3.4160, '2026-10-23 11:16:19', 'PAY-20261023-39B6C4', 29),
(419, 186, 110, 24, 3.4160, '2026-10-23 11:17:07', 'PAY-20261023-3EF3B7', 29),
(420, 420, 111, 24, 3.4160, '2026-10-23 11:17:56', 'PAY-20261023-4AA35A', 29),
(421, 277, 109, 24, 3.2080, '2026-10-23 11:19:06', 'PAY-20261023-AE002B', 29),
(422, 587, 111, 24, 3.2080, '2026-10-23 11:20:46', 'PAY-20261023-E6BEA9', 29),
(423, 120, 108, 24, 3.4160, '2026-10-23 11:21:38', 'PAY-20261023-2761BC', 29),
(424, 269, 109, 24, 3.2080, '2026-10-23 11:22:31', 'PAY-20261023-7D94B1', 29),
(425, 459, 108, 24, 3.2080, '2026-10-23 11:23:23', 'PAY-20261023-B613F2', 29),
(426, 392, 108, 24, 3.2080, '2026-10-23 11:24:51', 'PAY-20261023-325F10', 29),
(427, 325, 111, 24, 3.4160, '2026-10-23 11:26:18', 'PAY-20261023-A88EF1', 29),
(428, 842, 112, 24, 3.2080, '2026-10-23 11:27:24', 'PAY-20261023-C1239E', 29),
(429, 766, 112, 24, 3.2080, '2026-10-23 11:28:17', 'PAY-20261023-19B6DC', 29),
(430, 629, 111, 24, 3.2080, '2026-10-23 11:29:10', 'PAY-20261023-6E7CE0', 29),
(431, 559, 108, 24, 3.2080, '2026-10-23 11:30:08', 'PAY-20261023-089D93', 29),
(432, 818, 112, 24, 3.2080, '2026-10-23 12:13:23', 'PAY-20261023-3AFD46', 29),
(433, 696, 112, 24, 3.2080, '2026-10-23 12:14:13', 'PAY-20261023-5BE9CC', 29),
(434, 803, 112, 24, 3.4160, '2026-10-23 12:15:01', 'PAY-20261023-58DB9C', 29),
(435, 381, 108, 24, 3.2080, '2026-10-23 12:15:48', 'PAY-20261023-41C780', 29),
(436, 798, 112, 24, 3.2080, '2026-10-23 12:16:38', 'PAY-20261023-600E61', 29),
(437, 318, 111, 24, 3.4160, '2026-10-23 12:17:22', 'PAY-20261023-28150C', 29),
(438, 95, 109, 24, 3.4160, '2026-10-23 12:17:51', 'PAY-20261023-F937BF', 29),
(439, 140, 108, 24, 3.2080, '2026-10-23 12:18:20', 'PAY-20261023-CD736E', 29),
(440, 157, 108, 24, 3.2080, '2026-10-23 12:18:50', 'PAY-20261023-A56C66', 29),
(441, 845, 112, 24, 3.2080, '2026-10-23 12:19:34', 'PAY-20261023-679CA9', 29),
(442, 383, 108, 24, 3.2080, '2026-10-23 12:22:00', 'PAY-20261023-8E5A03', 29),
(443, 695, 112, 24, 3.2080, '2026-10-23 12:22:50', 'PAY-20261023-AD841C', 29),
(444, 876, 112, 24, 3.2080, '2026-10-23 12:24:39', 'PAY-20261023-733496', 29),
(445, 348, 109, 24, 3.2080, '2026-10-23 12:25:15', 'PAY-20261023-B48727', 29),
(446, 106, 108, 24, 3.2080, '2026-10-23 12:25:51', 'PAY-20261023-F7A4FB', 29),
(447, 315, 111, 24, 3.2080, '2026-10-23 12:26:29', 'PAY-20261023-57FCB6', 29),
(448, 674, 112, 24, 3.2080, '2026-10-23 12:27:05', 'PAY-20261023-91A316', 29),
(449, 563, 108, 24, 3.2080, '2026-10-23 12:27:54', 'PAY-20261023-AAADA1', 29),
(450, 661, 112, 24, 3.2080, '2026-10-23 12:28:27', 'PAY-20261023-B5C96C', 29),
(451, 903, 112, 24, 3.2080, '2026-10-23 12:28:54', 'PAY-20261023-6B355C', 29),
(452, 945, 108, 24, 3.2080, '2026-10-23 12:29:36', 'PAY-20261023-0A5E68', 29),
(453, 426, 111, 24, 3.2080, '2026-10-23 12:32:20', 'PAY-20261023-443AE0', 29),
(454, 918, 108, 24, 3.2080, '2026-10-23 12:33:01', 'PAY-20261023-D39F86', 29),
(455, 247, 109, 24, 3.2080, '2026-10-23 12:33:42', 'PAY-20261023-6CE457', 29),
(456, 762, 112, 24, 3.2080, '2026-10-23 12:34:24', 'PAY-20261023-04E529', 29),
(457, 441, 111, 24, 3.2080, '2026-10-23 12:35:17', 'PAY-20261023-58E1F5', 29),
(458, 468, 108, 24, 3.4160, '2026-10-23 12:35:47', 'PAY-20261023-34E425', 29),
(459, 60, 109, 24, 3.2080, '2026-10-23 12:36:59', 'PAY-20261023-B5A507', 29),
(460, 333, 111, 24, 3.4160, '2026-10-23 12:37:45', 'PAY-20261023-9E1F15', 29),
(461, 345, 109, 24, 3.2080, '2026-10-23 12:38:19', 'PAY-20261023-B22ED1', 29),
(462, 723, 112, 24, 3.2080, '2026-10-23 12:38:56', 'PAY-20261023-0F1681', 29),
(463, 68, 109, 24, 3.2080, '2026-10-23 12:39:24', 'PAY-20261023-CEE8F7', 29),
(464, 550, 108, 24, 3.4160, '2026-10-23 12:39:58', 'PAY-20261023-E9F961', 29),
(465, 195, 110, 24, 3.2080, '2026-10-23 12:40:27', 'PAY-20261023-B0B100', 29),
(466, 271, 109, 24, 3.2080, '2026-10-23 12:40:54', 'PAY-20261023-64ACF9', 29),
(467, 332, 111, 24, 3.2080, '2026-10-23 12:41:34', 'PAY-20261023-EA6E11', 29),
(468, 232, 109, 24, 3.2080, '2026-10-23 12:42:08', 'PAY-20261023-006793', 29),
(469, 809, 112, 24, 3.2080, '2026-10-23 12:42:34', 'PAY-20261023-A18372', 29),
(470, 772, 112, 24, 3.4160, '2026-10-23 12:43:12', 'PAY-20261023-09257E', 29),
(471, 946, 108, 24, 3.2080, '2026-10-23 12:44:11', 'PAY-20261023-B46050', 29),
(472, 427, 111, 24, 3.2080, '2026-10-23 12:44:54', 'PAY-20261023-6CECAC', 29),
(473, 395, 108, 24, 3.4160, '2026-10-23 12:45:28', 'PAY-20261023-80681E', 29),
(474, 261, 109, 24, 3.2080, '2026-10-23 12:46:09', 'PAY-20261023-14808D', 29),
(475, 250, 109, 24, 3.2080, '2026-10-23 12:46:42', 'PAY-20261023-25ACA3', 29),
(476, 327, 111, 24, 3.4160, '2026-10-23 12:47:11', 'PAY-20261023-FDDD0D', 29),
(477, 439, 111, 24, 3.2080, '2026-10-23 12:47:51', 'PAY-20261023-71DC96', 29),
(478, 81, 109, 24, 3.2080, '2026-10-23 12:48:28', 'PAY-20261023-CB0EF8', 29),
(479, 588, 111, 24, 3.2080, '2026-10-23 12:49:06', 'PAY-20261023-2A641B', 29),
(480, 819, 112, 24, 3.2080, '2026-10-23 12:49:40', 'PAY-20261023-423334', 29),
(481, 852, 112, 24, 3.2080, '2026-10-23 12:52:31', 'PAY-20261023-F24D45', 29),
(482, 894, 112, 24, 3.2080, '2026-10-23 12:52:59', 'PAY-20261023-B30FC9', 29),
(483, 746, 112, 24, 3.4160, '2026-10-23 12:53:28', 'PAY-20261023-8EF43B', 29),
(484, 754, 112, 24, 3.4160, '2026-10-23 12:53:59', 'PAY-20261023-7D7129', 29),
(485, 543, 108, 24, 3.2080, '2026-10-23 12:55:04', 'PAY-20261023-8E302C', 29),
(486, 83, 109, 24, 3.4160, '2026-10-23 12:55:43', 'PAY-20261023-F46D33', 29),
(487, 561, 108, 24, 3.2080, '2026-10-23 12:56:15', 'PAY-20261023-FD9158', 29),
(488, 682, 112, 24, 3.4160, '2026-10-23 12:57:29', 'PAY-20261023-90444C', 29),
(489, 45, 109, 24, 3.4160, '2026-10-23 12:57:58', 'PAY-20261023-698905', 29),
(490, 368, 109, 24, 3.4160, '2026-10-23 12:58:28', 'PAY-20261023-4013D7', 29),
(491, 226, 109, 24, 3.4160, '2026-10-23 12:58:59', 'PAY-20261023-354F33', 29),
(492, 665, 112, 24, 3.4160, '2026-10-23 12:59:33', 'PAY-20261023-5401DB', 29),
(493, 783, 112, 24, 3.4160, '2026-10-23 13:00:05', 'PAY-20261023-5D070C', 29),
(494, 107, 108, 24, 3.4160, '2026-10-23 13:00:36', 'PAY-20261023-466C9E', 29),
(495, 854, 112, 24, 3.2080, '2026-10-23 13:01:10', 'PAY-20261023-63526E', 29),
(496, 916, 112, 24, 3.2080, '2026-10-23 13:01:37', 'PAY-20261023-16D93E', 29),
(497, 388, 108, 24, 3.2080, '2026-10-23 13:02:15', 'PAY-20261023-72A58E', 29),
(498, 910, 112, 24, 3.2080, '2026-10-23 13:02:45', 'PAY-20261023-5BECF9', 29),
(499, 644, 112, 24, 3.2080, '2026-10-23 13:03:18', 'PAY-20261023-6CCC09', 29),
(500, 499, 110, 24, 3.2080, '2026-10-23 13:03:45', 'PAY-20261023-152306', 29),
(501, 114, 108, 24, 3.2080, '2026-10-23 13:04:15', 'PAY-20261023-F62490', 29),
(502, 130, 108, 24, 3.4160, '2026-10-23 13:04:43', 'PAY-20261023-B0F995', 29),
(503, 231, 109, 24, 3.2080, '2026-10-23 13:05:23', 'PAY-20261023-3CADEE', 29),
(504, 637, 112, 24, 3.2080, '2026-10-23 13:05:50', 'PAY-20261023-E3EA93', 29),
(505, 736, 112, 24, 3.2080, '2026-10-23 13:06:22', 'PAY-20261023-E66830', 29),
(506, 608, 111, 24, 3.2080, '2026-10-23 13:06:59', 'PAY-20261023-3ECD7A', 29),
(507, 866, 112, 24, 3.2080, '2026-10-23 13:07:29', 'PAY-20261023-123455', 29),
(508, 192, 110, 24, 3.2080, '2026-10-23 13:08:15', 'PAY-20261023-F5FE66', 29),
(509, 605, 111, 24, 3.2080, '2026-10-23 13:08:49', 'PAY-20261023-122E32', 29),
(510, 201, 109, 24, 3.2080, '2026-10-23 13:09:30', 'PAY-20261023-A3A321', 29),
(511, 390, 108, 24, 3.4160, '2026-10-23 13:10:14', 'PAY-20261023-6250E4', 29),
(512, 30, 71, 25, 10.0000, '2026-10-28 05:50:14', 'PAY-20261028-620D68', 29),
(513, 677, 74, 25, 20.0000, '2026-10-28 07:14:14', 'PAY-20261028-646C91', 29),
(514, 677, 74, 25, 20.0000, '2026-10-28 07:15:00', 'PAY-20261028-4D867C', 29),
(515, 677, 74, 25, 2.0000, '2026-10-28 07:16:26', 'PAY-20261028-ABE689', 29),
(516, 677, 82, 25, 2.0000, '2026-10-28 07:16:26', 'PAY-20261028-ABE689', 29),
(517, 677, 74, 25, 3.0000, '2026-10-28 07:17:08', 'PAY-20261028-4B71F6', 29),
(518, 677, 74, 25, 3.0000, '2026-10-28 07:17:40', 'PAY-20261028-495783', 29),
(519, 30, 71, 25, 40.5610, '2026-10-28 22:23:04', 'PAY-20261028-8A49CA', 29),
(520, 30, 77, 25, 4.1660, '2026-10-28 22:23:04', 'PAY-20261028-8A49CA', 29),
(521, 30, 79, 25, 4.1570, '2026-10-28 22:23:04', 'PAY-20261028-8A49CA', 29),
(522, 30, 71, 25, 40.0000, '2026-11-04 19:23:55', 'PAY-20261104-B5FF85', 29),
(523, 30, 71, 25, 10.0000, '2026-11-04 20:33:39', 'PAY-20261104-3DFCAE', 29),
(524, 30, 77, 25, 6.0000, '2026-11-04 20:33:39', 'PAY-20261104-3DFCAE', 29);

-- --------------------------------------------------------

--
-- Structure de la table `repechage_tb`
--

CREATE TABLE `repechage_tb` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `year_id` int(11) NOT NULL,
  `points` decimal(5,2) NOT NULL DEFAULT 0.00,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `rfid_cards_tb`
--

CREATE TABLE `rfid_cards_tb` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `rfid` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `schedule_tb`
--

CREATE TABLE `schedule_tb` (
  `id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `course_tb_id` int(11) NOT NULL,
  `day` enum('Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi') NOT NULL,
  `slot_id` int(11) NOT NULL,
  `salle` varchar(30) DEFAULT NULL,
  `year_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `school_fees_tb`
--

CREATE TABLE `school_fees_tb` (
  `id` int(11) NOT NULL,
  `year_id` int(11) NOT NULL,
  `motif_id` int(11) NOT NULL,
  `option_id` int(11) DEFAULT NULL,
  `class_id` int(11) DEFAULT NULL,
  `is_active` tinyint(4) DEFAULT 1,
  `amount` decimal(10,4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `school_fees_tb`
--

INSERT INTO `school_fees_tb` (`id`, `year_id`, `motif_id`, `option_id`, `class_id`, `is_active`, `amount`, `created_at`) VALUES
(70, 29, 23, 16, NULL, 1, 270.0000, '2026-10-08 11:42:04'),
(71, 29, 23, 17, NULL, 1, 270.0000, '2026-10-08 11:42:04'),
(72, 29, 23, 18, NULL, 1, 270.0000, '2026-10-08 11:42:04'),
(73, 29, 23, 19, NULL, 1, 270.0000, '2026-10-08 11:42:04'),
(74, 29, 23, 20, NULL, 1, 270.0000, '2026-10-08 11:42:04'),
(75, 29, 24, 16, NULL, 1, 25.0000, '2026-10-08 11:43:20'),
(76, 29, 24, 19, NULL, 1, 25.0000, '2026-10-08 11:43:20'),
(77, 29, 24, 17, NULL, 1, 12.5000, '2026-10-08 11:44:33'),
(78, 29, 25, 16, NULL, 1, 12.5000, '2026-10-08 11:50:39'),
(79, 29, 25, 17, NULL, 1, 12.5000, '2026-10-08 11:50:39'),
(80, 29, 25, 18, NULL, 1, 12.5000, '2026-10-08 11:50:39'),
(81, 29, 25, 19, NULL, 1, 12.5000, '2026-10-08 11:50:39'),
(82, 29, 25, 20, NULL, 1, 12.5000, '2026-10-08 11:50:39'),
(83, 29, 26, 16, NULL, 0, 0.4166, '2026-10-08 11:54:09'),
(84, 29, 26, 17, NULL, 0, 0.4166, '2026-10-08 11:54:09'),
(85, 29, 26, 18, NULL, 0, 0.4166, '2026-10-08 11:54:09'),
(86, 29, 26, 19, NULL, 0, 0.4166, '2026-10-08 11:54:09'),
(87, 29, 26, 20, NULL, 0, 0.4166, '2026-10-08 11:54:09'),
(88, 29, 27, 16, NULL, 0, 2.0800, '2026-10-08 11:56:36'),
(89, 29, 27, 17, NULL, 0, 2.0800, '2026-10-08 11:56:36'),
(90, 29, 27, 18, NULL, 0, 2.0800, '2026-10-08 11:56:36'),
(91, 29, 27, 19, NULL, 0, 2.0800, '2026-10-08 11:56:36'),
(92, 29, 27, 20, NULL, 0, 2.0800, '2026-10-08 11:56:36'),
(93, 29, 28, 16, NULL, 0, 0.6250, '2026-10-08 11:57:42'),
(94, 29, 28, 17, NULL, 0, 0.6250, '2026-10-08 11:57:42'),
(95, 29, 28, 18, NULL, 0, 0.6250, '2026-10-08 11:57:42'),
(96, 29, 28, 19, NULL, 0, 0.6250, '2026-10-08 11:57:42'),
(97, 29, 28, 20, NULL, 0, 0.6250, '2026-10-08 11:57:43'),
(98, 29, 29, 16, NULL, 0, 0.0830, '2026-10-08 11:58:54'),
(99, 29, 29, 17, NULL, 0, 0.0830, '2026-10-08 11:58:54'),
(100, 29, 29, 18, NULL, 0, 0.0830, '2026-10-08 11:58:54'),
(101, 29, 29, 19, NULL, 0, 0.0830, '2026-10-08 11:58:54'),
(102, 29, 29, 20, NULL, 0, 0.0830, '2026-10-08 11:58:54'),
(103, 29, 30, 16, NULL, 0, 0.2083, '2026-10-08 12:04:03'),
(104, 29, 30, 17, NULL, 0, 0.2083, '2026-10-08 12:04:03'),
(105, 29, 30, 18, NULL, 0, 0.2083, '2026-10-08 12:04:03'),
(106, 29, 30, 19, NULL, 0, 0.2083, '2026-10-08 12:04:03'),
(107, 29, 30, 20, NULL, 0, 0.2083, '2026-10-08 12:04:03'),
(108, 29, 31, 16, NULL, 1, 3.4160, '2026-10-20 09:00:19'),
(109, 29, 31, 17, NULL, 1, 3.4160, '2026-10-20 09:00:19'),
(110, 29, 31, 18, NULL, 1, 3.4160, '2026-10-20 09:00:19'),
(111, 29, 31, 19, NULL, 1, 3.4160, '2026-10-20 09:00:19'),
(112, 29, 31, 20, NULL, 1, 3.4160, '2026-10-20 09:00:19');

-- --------------------------------------------------------

--
-- Structure de la table `student_enrollment_tb`
--

CREATE TABLE `student_enrollment_tb` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `year_id` int(11) NOT NULL,
  `date_enrolled` datetime NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'active',
  `changed_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `student_enrollment_tb`
--

INSERT INTO `student_enrollment_tb` (`id`, `student_id`, `class_id`, `year_id`, `date_enrolled`, `status`, `changed_at`) VALUES
(20, 30, 75, 29, '2026-10-07 09:12:48', 'active', '2026-10-07 09:12:48'),
(21, 31, 75, 29, '2026-10-07 09:16:50', 'active', '2026-10-07 09:16:50'),
(22, 32, 75, 29, '2026-10-07 09:20:07', 'active', '2026-10-07 09:20:07'),
(23, 33, 75, 29, '2026-10-07 09:23:11', 'active', '2026-10-07 09:23:11'),
(24, 34, 75, 29, '2026-10-07 09:27:38', 'active', '2026-10-07 09:27:38'),
(25, 35, 75, 29, '2026-10-07 09:32:18', 'active', '2026-10-07 09:32:18'),
(26, 36, 75, 29, '2026-10-07 09:35:29', 'active', '2026-10-07 09:35:29'),
(27, 37, 75, 29, '2026-10-07 09:38:25', 'active', '2026-10-07 09:38:25'),
(28, 38, 75, 29, '2026-10-07 09:41:36', 'active', '2026-10-07 09:41:36'),
(29, 39, 75, 29, '2026-10-07 10:00:10', 'active', '2026-10-07 10:00:10'),
(30, 40, 75, 29, '2026-10-07 10:03:48', 'active', '2026-10-07 10:03:48'),
(31, 41, 75, 29, '2026-10-07 10:07:36', 'active', '2026-10-07 10:07:36'),
(32, 42, 75, 29, '2026-10-07 10:10:45', 'active', '2026-10-07 10:10:45'),
(33, 43, 75, 29, '2026-10-07 10:13:01', 'active', '2026-10-07 10:13:01'),
(34, 44, 75, 29, '2026-10-07 10:22:27', 'active', '2026-10-07 10:22:27'),
(35, 45, 75, 29, '2026-10-07 10:25:13', 'active', '2026-10-07 10:25:13'),
(36, 46, 75, 29, '2026-10-07 10:27:43', 'active', '2026-10-07 10:27:43'),
(37, 47, 87, 29, '2026-10-07 10:30:15', 'active', '2026-10-07 10:30:15'),
(38, 48, 75, 29, '2026-10-07 10:32:51', 'active', '2026-10-07 10:32:51'),
(39, 49, 75, 29, '2026-10-07 10:41:09', 'active', '2026-10-07 10:41:09'),
(40, 50, 75, 29, '2026-10-07 10:43:45', 'active', '2026-10-07 10:43:45'),
(41, 51, 75, 29, '2026-10-07 10:46:57', 'active', '2026-10-07 10:46:57'),
(42, 52, 75, 29, '2026-10-07 10:52:26', 'active', '2026-10-07 10:52:26'),
(43, 53, 75, 29, '2026-10-07 10:54:47', 'active', '2026-10-07 10:54:47'),
(44, 54, 75, 29, '2026-10-07 10:57:33', 'active', '2026-10-07 10:57:33'),
(45, 55, 75, 29, '2026-10-07 10:59:44', 'active', '2026-10-07 10:59:44'),
(46, 56, 75, 29, '2026-10-07 11:02:17', 'active', '2026-10-07 11:02:17'),
(47, 57, 75, 29, '2026-10-07 11:05:16', 'active', '2026-10-07 11:05:16'),
(48, 58, 75, 29, '2026-10-07 11:07:30', 'active', '2026-10-07 11:07:30'),
(49, 59, 75, 29, '2026-10-07 11:38:33', 'active', '2026-10-07 11:38:33'),
(50, 60, 75, 29, '2026-10-07 11:40:42', 'active', '2026-10-07 11:40:42'),
(51, 61, 75, 29, '2026-10-07 11:43:14', 'active', '2026-10-07 11:43:14'),
(52, 62, 75, 29, '2026-10-07 11:47:25', 'active', '2026-10-07 11:47:25'),
(53, 63, 75, 29, '2026-10-07 11:49:48', 'active', '2026-10-07 11:49:48'),
(54, 64, 75, 29, '2026-10-07 11:52:18', 'active', '2026-10-07 11:52:18'),
(55, 65, 75, 29, '2026-10-07 11:55:18', 'active', '2026-10-07 11:55:18'),
(56, 66, 75, 29, '2026-10-07 11:58:23', 'active', '2026-10-07 11:58:23'),
(57, 67, 75, 29, '2026-10-07 12:02:06', 'active', '2026-10-07 12:02:06'),
(58, 68, 75, 29, '2026-10-07 12:06:43', 'active', '2026-10-07 12:06:43'),
(59, 69, 75, 29, '2026-10-07 12:10:28', 'active', '2026-10-07 12:10:28'),
(60, 70, 75, 29, '2026-10-07 12:16:03', 'active', '2026-10-07 12:16:03'),
(61, 71, 75, 29, '2026-10-07 12:19:22', 'active', '2026-10-07 12:19:22'),
(62, 72, 75, 29, '2026-10-07 12:22:33', 'active', '2026-10-07 12:22:33'),
(63, 73, 75, 29, '2026-10-07 12:25:50', 'active', '2026-10-07 12:25:50'),
(64, 74, 75, 29, '2026-10-07 12:29:02', 'active', '2026-10-07 12:29:02'),
(65, 75, 75, 29, '2026-10-07 12:33:30', 'active', '2026-10-07 12:33:30'),
(66, 76, 75, 29, '2026-10-07 12:37:26', 'active', '2026-10-07 12:37:26'),
(67, 77, 75, 29, '2026-10-07 12:39:57', 'active', '2026-10-07 12:39:57'),
(68, 78, 75, 29, '2026-10-07 12:42:35', 'active', '2026-10-07 12:42:35'),
(69, 79, 76, 29, '2026-10-07 12:56:23', 'active', '2026-10-07 12:56:23'),
(70, 80, 76, 29, '2026-10-07 13:00:08', 'active', '2026-10-07 13:00:08'),
(71, 81, 76, 29, '2026-10-07 13:05:00', 'active', '2026-10-07 13:05:00'),
(72, 82, 76, 29, '2026-10-07 13:07:06', 'active', '2026-10-07 13:07:06'),
(73, 83, 76, 29, '2026-10-07 13:09:09', 'active', '2026-10-07 13:09:09'),
(74, 84, 76, 29, '2026-10-07 13:12:31', 'active', '2026-10-07 13:12:31'),
(75, 85, 76, 29, '2026-10-07 13:15:47', 'active', '2026-10-07 13:15:47'),
(76, 86, 76, 29, '2026-10-07 13:17:48', 'active', '2026-10-07 13:17:48'),
(77, 87, 76, 29, '2026-10-07 13:19:58', 'active', '2026-10-07 13:19:58'),
(78, 88, 76, 29, '2026-10-07 13:24:27', 'active', '2026-10-07 13:24:27'),
(79, 89, 76, 29, '2026-10-07 13:27:15', 'active', '2026-10-07 13:27:15'),
(80, 90, 76, 29, '2026-10-07 13:29:38', 'active', '2026-10-07 13:29:38'),
(81, 91, 76, 29, '2026-10-07 13:32:35', 'active', '2026-10-07 13:32:35'),
(82, 92, 76, 29, '2026-10-07 13:35:21', 'active', '2026-10-07 13:35:21'),
(83, 93, 76, 29, '2026-10-07 13:37:44', 'active', '2026-10-07 13:37:44'),
(84, 94, 76, 29, '2026-10-07 13:41:33', 'active', '2026-10-07 13:41:33'),
(85, 95, 76, 29, '2026-10-07 13:43:52', 'active', '2026-10-07 13:43:52'),
(86, 96, 76, 29, '2026-10-07 13:46:53', 'active', '2026-10-07 13:46:53'),
(87, 97, 76, 29, '2026-10-07 13:49:17', 'active', '2026-10-07 13:49:17'),
(88, 98, 76, 29, '2026-10-07 13:51:37', 'active', '2026-10-07 13:51:37'),
(89, 99, 76, 29, '2026-10-07 13:53:42', 'active', '2026-10-07 13:53:42'),
(90, 100, 76, 29, '2026-10-07 13:55:50', 'active', '2026-10-07 13:55:50'),
(91, 101, 76, 29, '2026-10-07 13:57:59', 'active', '2026-10-07 13:57:59'),
(92, 102, 76, 29, '2026-10-07 14:01:14', 'active', '2026-10-07 14:01:14'),
(93, 103, 76, 29, '2026-10-07 14:04:14', 'active', '2026-10-07 14:04:14'),
(94, 104, 80, 29, '2026-10-07 14:09:24', 'active', '2026-10-07 14:09:24'),
(95, 105, 80, 29, '2026-10-07 14:11:30', 'active', '2026-10-07 14:11:30'),
(96, 106, 80, 29, '2026-10-07 14:14:56', 'active', '2026-10-07 14:14:56'),
(97, 107, 80, 29, '2026-10-07 14:18:47', 'active', '2026-10-07 14:18:47'),
(98, 108, 80, 29, '2026-10-07 14:21:28', 'active', '2026-10-07 14:21:28'),
(99, 109, 80, 29, '2026-10-07 14:26:03', 'active', '2026-10-07 14:26:03'),
(100, 110, 80, 29, '2026-10-07 14:30:20', 'active', '2026-10-07 14:30:20'),
(101, 111, 80, 29, '2026-10-07 14:33:46', 'active', '2026-10-07 14:33:46'),
(102, 112, 80, 29, '2026-10-07 14:36:30', 'active', '2026-10-07 14:36:30'),
(103, 113, 80, 29, '2026-10-07 14:40:55', 'active', '2026-10-07 14:40:55'),
(104, 114, 80, 29, '2026-10-07 14:43:30', 'active', '2026-10-07 14:43:30'),
(105, 115, 80, 29, '2026-10-07 14:47:18', 'active', '2026-10-07 14:47:18'),
(106, 116, 80, 29, '2026-10-07 14:50:20', 'active', '2026-10-07 14:50:20'),
(107, 117, 80, 29, '2026-10-07 14:53:58', 'active', '2026-10-07 14:53:58'),
(108, 118, 80, 29, '2026-10-07 14:58:07', 'active', '2026-10-07 14:58:07'),
(109, 119, 80, 29, '2026-10-07 15:02:14', 'active', '2026-10-07 15:02:14'),
(110, 120, 80, 29, '2026-10-07 15:05:39', 'active', '2026-10-07 15:05:39'),
(111, 121, 80, 29, '2026-10-07 15:08:21', 'active', '2026-10-07 15:08:21'),
(112, 122, 80, 29, '2026-10-07 15:11:48', 'active', '2026-10-07 15:11:48'),
(113, 123, 80, 29, '2026-10-07 15:14:29', 'active', '2026-10-07 15:14:29'),
(114, 124, 80, 29, '2026-10-07 15:17:34', 'active', '2026-10-07 15:17:34'),
(115, 125, 76, 29, '2026-10-07 15:21:58', 'active', '2026-10-07 15:21:58'),
(116, 126, 83, 29, '2026-10-08 09:42:35', 'active', '2026-10-08 09:42:35'),
(117, 127, 83, 29, '2026-10-08 09:46:56', 'active', '2026-10-08 09:46:56'),
(118, 128, 83, 29, '2026-10-08 09:47:19', 'active', '2026-10-08 09:47:19'),
(119, 129, 83, 29, '2026-10-08 09:51:15', 'active', '2026-10-08 09:51:15'),
(120, 130, 83, 29, '2026-10-08 09:52:00', 'active', '2026-10-08 09:52:00'),
(121, 131, 83, 29, '2026-10-08 09:56:09', 'active', '2026-10-08 09:56:09'),
(122, 132, 83, 29, '2026-10-08 09:56:09', 'active', '2026-10-08 09:56:09'),
(123, 133, 83, 29, '2026-10-08 09:59:33', 'active', '2026-10-08 09:59:33'),
(124, 134, 83, 29, '2026-10-08 09:59:48', 'active', '2026-10-08 09:59:48'),
(125, 135, 83, 29, '2026-10-08 10:02:34', 'active', '2026-10-08 10:02:34'),
(126, 136, 83, 29, '2026-10-08 10:02:37', 'active', '2026-10-08 10:02:37'),
(127, 137, 83, 29, '2026-10-08 10:06:31', 'active', '2026-10-08 10:06:31'),
(128, 138, 83, 29, '2026-10-08 10:09:39', 'active', '2026-10-08 10:09:39'),
(129, 139, 83, 29, '2026-10-08 10:10:55', 'active', '2026-10-08 10:10:55'),
(130, 140, 83, 29, '2026-10-08 10:13:05', 'active', '2026-10-08 10:13:05'),
(131, 141, 83, 29, '2026-10-08 10:17:52', 'active', '2026-10-08 10:17:52'),
(132, 142, 83, 29, '2026-10-08 10:22:29', 'active', '2026-10-08 10:22:29'),
(133, 143, 83, 29, '2026-10-08 10:33:20', 'active', '2026-10-08 10:33:20'),
(134, 144, 83, 29, '2026-10-08 10:44:45', 'active', '2026-10-08 10:44:45'),
(135, 145, 83, 29, '2026-10-08 10:44:55', 'active', '2026-10-08 10:44:55'),
(136, 146, 83, 29, '2026-10-08 10:46:54', 'active', '2026-10-08 10:46:54'),
(137, 147, 83, 29, '2026-10-08 10:54:08', 'active', '2026-10-08 10:54:08'),
(138, 148, 83, 29, '2026-10-08 10:54:29', 'active', '2026-10-08 10:54:29'),
(139, 149, 83, 29, '2026-10-08 10:55:28', 'active', '2026-10-08 10:55:28'),
(140, 150, 83, 29, '2026-10-08 10:57:34', 'active', '2026-10-08 10:57:34'),
(141, 151, 83, 29, '2026-10-08 10:59:35', 'active', '2026-10-08 10:59:35'),
(142, 152, 83, 29, '2026-10-08 11:03:25', 'active', '2026-10-08 11:03:25'),
(143, 153, 83, 29, '2026-10-08 11:04:25', 'active', '2026-10-08 11:04:25'),
(144, 154, 83, 29, '2026-10-08 11:06:07', 'active', '2026-10-08 11:06:07'),
(145, 155, 83, 29, '2026-10-08 11:06:48', 'active', '2026-10-08 11:06:48'),
(146, 156, 83, 29, '2026-10-08 11:08:45', 'active', '2026-10-08 11:08:45'),
(147, 157, 83, 29, '2026-10-08 11:09:06', 'active', '2026-10-08 11:09:06'),
(148, 158, 83, 29, '2026-10-08 11:11:22', 'active', '2026-10-08 11:11:22'),
(149, 159, 83, 29, '2026-10-08 11:13:27', 'active', '2026-10-08 11:13:27'),
(153, 169, 72, 29, '2026-10-08 11:50:35', 'active', '2026-10-08 11:50:35'),
(154, 170, 83, 29, '2026-10-08 12:03:52', 'active', '2026-10-08 12:03:52'),
(155, 171, 83, 29, '2026-10-08 12:08:28', 'active', '2026-10-08 12:08:28'),
(156, 172, 88, 29, '2026-10-08 12:08:59', 'active', '2026-10-08 12:08:59'),
(157, 173, 83, 29, '2026-10-08 12:11:15', 'active', '2026-10-08 12:11:15'),
(158, 174, 88, 29, '2026-10-08 12:12:47', 'active', '2026-10-08 12:12:47'),
(159, 175, 88, 29, '2026-10-08 12:14:13', 'active', '2026-10-08 12:14:13'),
(160, 176, 88, 29, '2026-10-08 12:16:20', 'active', '2026-10-08 12:16:20'),
(161, 177, 88, 29, '2026-10-08 12:16:42', 'active', '2026-10-08 12:16:42'),
(162, 178, 88, 29, '2026-10-08 12:20:15', 'active', '2026-10-08 12:20:15'),
(163, 179, 88, 29, '2026-10-08 12:21:20', 'active', '2026-10-08 12:21:20'),
(164, 180, 88, 29, '2026-10-08 12:25:03', 'active', '2026-10-08 12:25:03'),
(165, 181, 88, 29, '2026-10-08 12:25:31', 'active', '2026-10-08 12:25:31'),
(166, 182, 88, 29, '2026-10-08 12:29:09', 'active', '2026-10-08 12:29:09'),
(167, 183, 88, 29, '2026-10-08 12:29:24', 'active', '2026-10-08 12:29:24'),
(168, 184, 88, 29, '2026-10-08 12:31:39', 'active', '2026-10-08 12:31:39'),
(169, 185, 88, 29, '2026-10-08 12:33:24', 'active', '2026-10-08 12:33:24'),
(170, 186, 88, 29, '2026-10-08 12:38:07', 'active', '2026-10-08 12:38:07'),
(171, 187, 89, 29, '2026-10-08 12:45:44', 'active', '2026-10-08 12:45:44'),
(172, 188, 89, 29, '2026-10-08 12:45:54', 'active', '2026-10-08 12:45:54'),
(173, 189, 89, 29, '2026-10-08 12:46:39', 'active', '2026-10-08 12:46:39'),
(174, 190, 89, 29, '2026-10-08 12:48:42', 'active', '2026-10-08 12:48:42'),
(175, 191, 89, 29, '2026-10-08 12:49:45', 'active', '2026-10-08 12:49:45'),
(176, 192, 89, 29, '2026-10-08 12:50:18', 'active', '2026-10-08 12:50:18'),
(177, 193, 89, 29, '2026-10-08 12:51:24', 'active', '2026-10-08 12:51:24'),
(178, 194, 88, 29, '2026-10-08 12:53:07', 'active', '2026-10-08 12:53:07'),
(179, 195, 89, 29, '2026-10-08 12:54:19', 'active', '2026-10-08 12:54:19'),
(180, 196, 89, 29, '2026-10-08 12:54:46', 'active', '2026-10-08 12:54:46'),
(181, 197, 89, 29, '2026-10-08 12:55:31', 'active', '2026-10-08 12:55:31'),
(182, 198, 74, 29, '2026-10-09 07:50:30', 'active', '2026-10-09 07:50:30'),
(183, 199, 74, 29, '2026-10-09 07:57:03', 'active', '2026-10-09 07:57:03'),
(184, 200, 74, 29, '2026-10-09 07:59:25', 'active', '2026-10-09 07:59:25'),
(185, 201, 74, 29, '2026-10-09 07:59:41', 'active', '2026-10-09 07:59:41'),
(186, 202, 74, 29, '2026-10-09 08:00:12', 'active', '2026-10-09 08:00:12'),
(187, 203, 74, 29, '2026-10-09 08:02:54', 'active', '2026-10-09 08:02:54'),
(188, 204, 74, 29, '2026-10-09 08:05:41', 'active', '2026-10-09 08:05:41'),
(189, 205, 75, 29, '2026-10-09 08:06:53', 'inactive', '2026-10-09 08:39:54'),
(190, 206, 74, 29, '2026-10-09 08:06:57', 'active', '2026-10-09 08:06:57'),
(191, 207, 74, 29, '2026-10-09 08:08:09', 'active', '2026-10-09 08:08:09'),
(192, 208, 74, 29, '2026-10-09 08:10:28', 'active', '2026-10-09 08:10:28'),
(193, 209, 74, 29, '2026-10-09 08:10:51', 'active', '2026-10-09 08:10:51'),
(194, 210, 74, 29, '2026-10-09 08:13:12', 'active', '2026-10-09 08:13:12'),
(195, 211, 74, 29, '2026-10-09 08:13:32', 'active', '2026-10-09 08:13:32'),
(196, 212, 74, 29, '2026-10-09 08:14:31', 'active', '2026-10-09 08:14:31'),
(197, 213, 74, 29, '2026-10-09 08:15:15', 'active', '2026-10-09 08:15:15'),
(198, 214, 74, 29, '2026-10-09 08:17:53', 'active', '2026-10-09 08:17:53'),
(199, 215, 74, 29, '2026-10-09 08:18:32', 'active', '2026-10-09 08:18:32'),
(200, 216, 74, 29, '2026-10-09 08:18:56', 'active', '2026-10-09 08:18:56'),
(201, 217, 74, 29, '2026-10-09 08:20:00', 'active', '2026-10-09 08:20:00'),
(202, 218, 74, 29, '2026-10-09 08:22:45', 'active', '2026-10-09 08:22:45'),
(203, 219, 74, 29, '2026-10-09 08:22:48', 'active', '2026-10-09 08:22:48'),
(204, 220, 74, 29, '2026-10-09 08:23:21', 'active', '2026-10-09 08:23:21'),
(205, 221, 74, 29, '2026-10-09 08:25:01', 'active', '2026-10-09 08:25:01'),
(206, 222, 74, 29, '2026-10-09 08:26:23', 'active', '2026-10-09 08:26:23'),
(207, 223, 74, 29, '2026-10-09 08:28:01', 'active', '2026-10-09 08:28:01'),
(208, 224, 74, 29, '2026-10-09 08:28:26', 'active', '2026-10-09 08:28:26'),
(209, 225, 74, 29, '2026-10-09 08:29:44', 'active', '2026-10-09 08:29:44'),
(210, 226, 74, 29, '2026-10-09 08:30:58', 'active', '2026-10-09 08:30:58'),
(211, 227, 74, 29, '2026-10-09 08:34:16', 'active', '2026-10-09 08:34:16'),
(212, 228, 74, 29, '2026-10-09 08:34:19', 'active', '2026-10-09 08:34:19'),
(213, 229, 74, 29, '2026-10-09 08:34:20', 'active', '2026-10-09 08:34:20'),
(214, 230, 74, 29, '2026-10-09 08:37:50', 'active', '2026-10-09 08:37:50'),
(215, 205, 74, 29, '2026-10-09 08:39:54', 'active', '2026-10-09 08:39:54'),
(216, 231, 74, 29, '2026-10-09 08:41:32', 'active', '2026-10-09 08:41:32'),
(217, 232, 74, 29, '2026-10-09 08:41:35', 'active', '2026-10-09 08:41:35'),
(218, 233, 74, 29, '2026-10-09 08:43:10', 'active', '2026-10-09 08:43:10'),
(219, 234, 74, 29, '2026-10-09 08:45:56', 'active', '2026-10-09 08:45:56'),
(220, 235, 74, 29, '2026-10-09 08:46:43', 'active', '2026-10-09 08:46:43'),
(221, 236, 74, 29, '2026-10-09 08:47:30', 'active', '2026-10-09 08:47:30'),
(222, 237, 74, 29, '2026-10-09 08:50:07', 'active', '2026-10-09 08:50:07'),
(223, 238, 74, 29, '2026-10-09 08:52:51', 'active', '2026-10-09 08:52:51'),
(224, 239, 74, 29, '2026-10-09 08:53:53', 'active', '2026-10-09 08:53:53'),
(225, 240, 74, 29, '2026-10-09 08:55:40', 'active', '2026-10-09 08:55:40'),
(226, 241, 74, 29, '2026-10-09 08:57:36', 'active', '2026-10-09 08:57:36'),
(227, 242, 74, 29, '2026-10-09 08:58:02', 'active', '2026-10-09 08:58:02'),
(228, 243, 74, 29, '2026-10-09 08:58:20', 'active', '2026-10-09 08:58:20'),
(229, 244, 74, 29, '2026-10-09 08:58:41', 'active', '2026-10-09 08:58:41'),
(230, 245, 74, 29, '2026-10-09 09:04:33', 'active', '2026-10-09 09:04:33'),
(231, 246, 74, 29, '2026-10-09 09:05:46', 'active', '2026-10-09 09:05:46'),
(232, 247, 74, 29, '2026-10-09 09:06:55', 'active', '2026-10-09 09:06:55'),
(233, 248, 74, 29, '2026-10-09 09:07:03', 'active', '2026-10-09 09:07:03'),
(234, 249, 74, 29, '2026-10-09 09:09:04', 'active', '2026-10-09 09:09:04'),
(235, 250, 74, 29, '2026-10-09 09:09:39', 'active', '2026-10-09 09:09:39'),
(236, 251, 74, 29, '2026-10-09 09:10:20', 'active', '2026-10-09 09:10:20'),
(237, 252, 74, 29, '2026-10-09 09:11:33', 'active', '2026-10-09 09:11:33'),
(238, 253, 74, 29, '2026-10-09 09:11:54', 'active', '2026-10-09 09:11:54'),
(239, 254, 74, 29, '2026-10-09 09:12:12', 'active', '2026-10-09 09:12:12'),
(240, 255, 74, 29, '2026-10-09 09:13:08', 'active', '2026-10-09 09:13:08'),
(241, 256, 74, 29, '2026-10-09 09:14:37', 'active', '2026-10-09 09:14:37'),
(242, 257, 74, 29, '2026-10-09 09:15:40', 'active', '2026-10-09 09:15:40'),
(243, 258, 73, 29, '2026-10-09 09:24:57', 'active', '2026-10-09 09:24:57'),
(244, 259, 73, 29, '2026-10-09 09:25:19', 'active', '2026-10-09 09:25:19'),
(245, 260, 73, 29, '2026-10-09 09:25:49', 'active', '2026-10-09 09:25:49'),
(246, 261, 73, 29, '2026-10-09 09:26:42', 'active', '2026-10-09 09:26:42'),
(247, 262, 73, 29, '2026-10-09 09:28:16', 'active', '2026-10-09 09:28:16'),
(248, 263, 73, 29, '2026-10-09 09:28:47', 'active', '2026-10-09 09:28:47'),
(249, 264, 73, 29, '2026-10-09 09:29:06', 'active', '2026-10-09 09:29:06'),
(250, 265, 73, 29, '2026-10-09 09:31:29', 'active', '2026-10-09 09:31:29'),
(251, 266, 73, 29, '2026-10-09 09:31:58', 'active', '2026-10-09 09:31:58'),
(252, 267, 73, 29, '2026-10-09 09:33:27', 'active', '2026-10-09 09:33:27'),
(253, 268, 73, 29, '2026-10-09 09:33:50', 'active', '2026-10-09 09:33:50'),
(254, 269, 73, 29, '2026-10-09 09:33:57', 'active', '2026-10-09 09:33:57'),
(255, 270, 73, 29, '2026-10-09 09:35:58', 'active', '2026-10-09 09:35:58'),
(256, 271, 73, 29, '2026-10-09 09:36:41', 'active', '2026-10-09 09:36:41'),
(257, 272, 73, 29, '2026-10-09 09:37:29', 'active', '2026-10-09 09:37:29'),
(258, 273, 73, 29, '2026-10-09 09:38:59', 'active', '2026-10-09 09:38:59'),
(259, 274, 73, 29, '2026-10-09 09:39:08', 'active', '2026-10-09 09:39:08'),
(260, 275, 73, 29, '2026-10-09 09:39:53', 'active', '2026-10-09 09:39:53'),
(261, 276, 73, 29, '2026-10-09 09:41:06', 'active', '2026-10-09 09:41:06'),
(262, 277, 73, 29, '2026-10-09 09:42:20', 'active', '2026-10-09 09:42:20'),
(263, 278, 73, 29, '2026-10-09 09:44:12', 'active', '2026-10-09 09:44:12'),
(264, 279, 73, 29, '2026-10-09 09:45:42', 'active', '2026-10-09 09:45:42'),
(265, 280, 77, 29, '2026-10-09 09:46:48', 'active', '2026-10-09 09:46:48'),
(266, 281, 77, 29, '2026-10-09 09:46:58', 'active', '2026-10-09 09:46:58'),
(267, 282, 77, 29, '2026-10-09 09:49:23', 'active', '2026-10-09 09:49:23'),
(268, 283, 77, 29, '2026-10-09 09:49:29', 'active', '2026-10-09 09:49:29'),
(269, 284, 77, 29, '2026-10-09 09:50:13', 'active', '2026-10-09 09:50:13'),
(270, 285, 77, 29, '2026-10-09 09:50:17', 'active', '2026-10-09 09:50:17'),
(271, 286, 77, 29, '2026-10-09 09:52:36', 'active', '2026-10-09 09:52:36'),
(272, 287, 77, 29, '2026-10-09 09:54:12', 'active', '2026-10-09 09:54:12'),
(273, 288, 77, 29, '2026-10-09 09:54:52', 'active', '2026-10-09 09:54:52'),
(274, 289, 77, 29, '2026-10-09 09:54:53', 'active', '2026-10-09 09:54:53'),
(275, 290, 77, 29, '2026-10-09 09:55:48', 'active', '2026-10-09 09:55:48'),
(276, 291, 77, 29, '2026-10-09 09:57:31', 'active', '2026-10-09 09:57:31'),
(277, 292, 77, 29, '2026-10-09 09:58:29', 'active', '2026-10-09 09:58:29'),
(278, 293, 77, 29, '2026-10-09 09:58:57', 'active', '2026-10-09 09:58:57'),
(279, 294, 77, 29, '2026-10-09 09:59:58', 'active', '2026-10-09 09:59:58'),
(280, 295, 77, 29, '2026-10-09 10:00:41', 'active', '2026-10-09 10:00:41'),
(281, 296, 77, 29, '2026-10-09 10:02:19', 'active', '2026-10-09 10:02:19'),
(282, 297, 77, 29, '2026-10-09 10:04:23', 'active', '2026-10-09 10:04:23'),
(283, 298, 77, 29, '2026-10-09 10:04:28', 'active', '2026-10-09 10:04:28'),
(284, 299, 77, 29, '2026-10-09 10:05:25', 'active', '2026-10-09 10:05:25'),
(285, 300, 77, 29, '2026-10-09 10:05:35', 'active', '2026-10-09 10:05:35'),
(286, 301, 77, 29, '2026-10-09 10:08:12', 'active', '2026-10-09 10:08:12'),
(287, 302, 77, 29, '2026-10-09 10:09:22', 'active', '2026-10-09 10:09:22'),
(288, 303, 77, 29, '2026-10-09 10:09:36', 'active', '2026-10-09 10:09:36'),
(289, 304, 77, 29, '2026-10-09 10:11:38', 'active', '2026-10-09 10:11:38'),
(290, 305, 77, 29, '2026-10-09 10:12:03', 'active', '2026-10-09 10:12:03'),
(291, 306, 77, 29, '2026-10-09 10:14:01', 'active', '2026-10-09 10:14:01'),
(292, 307, 92, 29, '2026-10-09 10:27:24', 'active', '2026-10-09 10:27:24'),
(293, 308, 92, 29, '2026-10-09 10:28:07', 'active', '2026-10-09 10:28:07'),
(294, 309, 92, 29, '2026-10-09 10:28:32', 'active', '2026-10-09 10:28:32'),
(295, 310, 92, 29, '2026-10-09 10:29:56', 'active', '2026-10-09 10:29:56'),
(296, 311, 92, 29, '2026-10-09 10:30:14', 'active', '2026-10-09 10:30:14'),
(297, 312, 92, 29, '2026-10-09 10:31:20', 'active', '2026-10-09 10:31:20'),
(298, 313, 92, 29, '2026-10-09 10:32:26', 'active', '2026-10-09 10:32:26'),
(299, 314, 92, 29, '2026-10-09 10:32:41', 'active', '2026-10-09 10:32:41'),
(300, 315, 92, 29, '2026-10-09 10:34:43', 'active', '2026-10-09 10:34:43'),
(301, 316, 92, 29, '2026-10-09 10:34:52', 'active', '2026-10-09 10:34:52'),
(302, 317, 92, 29, '2026-10-09 10:37:33', 'active', '2026-10-09 10:37:33'),
(303, 318, 92, 29, '2026-10-09 10:37:57', 'active', '2026-10-09 10:37:57'),
(304, 319, 92, 29, '2026-10-09 10:38:40', 'active', '2026-10-09 10:38:40'),
(305, 320, 92, 29, '2026-10-09 10:38:48', 'active', '2026-10-09 10:38:48'),
(306, 321, 92, 29, '2026-10-09 10:40:26', 'active', '2026-10-09 10:40:26'),
(307, 322, 92, 29, '2026-10-09 10:40:30', 'active', '2026-10-09 10:40:30'),
(308, 323, 92, 29, '2026-10-09 10:42:25', 'active', '2026-10-09 10:42:25'),
(309, 324, 92, 29, '2026-10-09 10:42:55', 'active', '2026-10-09 10:42:55'),
(310, 325, 92, 29, '2026-10-09 10:44:17', 'active', '2026-10-09 10:44:17'),
(311, 326, 92, 29, '2026-10-09 10:46:51', 'active', '2026-10-09 10:46:51'),
(312, 327, 92, 29, '2026-10-09 10:47:13', 'active', '2026-10-09 10:47:13'),
(313, 328, 92, 29, '2026-10-09 10:47:36', 'active', '2026-10-09 10:47:36'),
(314, 329, 92, 29, '2026-10-09 10:48:02', 'active', '2026-10-09 10:48:02'),
(315, 330, 92, 29, '2026-10-09 10:50:03', 'active', '2026-10-09 10:50:03'),
(316, 331, 92, 29, '2026-10-09 10:50:18', 'active', '2026-10-09 10:50:18'),
(317, 332, 92, 29, '2026-10-09 10:50:35', 'active', '2026-10-09 10:50:35'),
(318, 333, 92, 29, '2026-10-09 10:52:15', 'active', '2026-10-09 10:52:15'),
(319, 334, 92, 29, '2026-10-09 10:53:22', 'active', '2026-10-09 10:53:22'),
(320, 335, 92, 29, '2026-10-09 10:53:26', 'active', '2026-10-09 10:53:26'),
(321, 336, 92, 29, '2026-10-09 10:53:33', 'active', '2026-10-09 10:53:33'),
(322, 337, 92, 29, '2026-10-09 10:56:26', 'active', '2026-10-09 10:56:26'),
(323, 338, 92, 29, '2026-10-09 10:56:31', 'active', '2026-10-09 10:56:31'),
(324, 339, 92, 29, '2026-10-09 10:56:48', 'active', '2026-10-09 10:56:48'),
(325, 340, 92, 29, '2026-10-09 10:56:52', 'active', '2026-10-09 10:56:52'),
(326, 341, 92, 29, '2026-10-09 10:59:27', 'active', '2026-10-09 10:59:27'),
(327, 342, 72, 29, '2026-10-09 11:03:13', 'active', '2026-10-09 11:03:13'),
(328, 343, 72, 29, '2026-10-09 11:03:26', 'active', '2026-10-09 11:03:26'),
(329, 344, 72, 29, '2026-10-09 11:03:52', 'active', '2026-10-09 11:03:52'),
(330, 345, 72, 29, '2026-10-09 11:05:16', 'active', '2026-10-09 11:05:16'),
(331, 346, 72, 29, '2026-10-09 11:06:39', 'active', '2026-10-09 11:06:39'),
(332, 347, 72, 29, '2026-10-09 11:07:07', 'active', '2026-10-09 11:07:07'),
(333, 348, 72, 29, '2026-10-09 11:07:26', 'active', '2026-10-09 11:07:26'),
(334, 349, 72, 29, '2026-10-09 11:10:16', 'active', '2026-10-09 11:10:16'),
(335, 350, 72, 29, '2026-10-09 11:11:17', 'active', '2026-10-09 11:11:17'),
(336, 351, 72, 29, '2026-10-09 11:14:18', 'active', '2026-10-09 11:14:18'),
(337, 352, 72, 29, '2026-10-09 11:14:22', 'active', '2026-10-09 11:14:22'),
(338, 353, 72, 29, '2026-10-09 11:14:32', 'active', '2026-10-09 11:14:32'),
(339, 353, 72, 29, '2026-10-09 11:14:32', 'active', '2026-10-09 11:14:32'),
(340, 354, 72, 29, '2026-10-09 11:16:11', 'active', '2026-10-09 11:16:11'),
(341, 355, 72, 29, '2026-10-09 11:17:54', 'active', '2026-10-09 11:17:54'),
(342, 356, 72, 29, '2026-10-09 11:18:04', 'active', '2026-10-09 11:18:04'),
(343, 357, 72, 29, '2026-10-09 11:18:10', 'active', '2026-10-09 11:18:10'),
(344, 358, 72, 29, '2026-10-09 11:20:49', 'active', '2026-10-09 11:20:49'),
(345, 359, 72, 29, '2026-10-09 11:21:02', 'active', '2026-10-09 11:21:02'),
(346, 360, 72, 29, '2026-10-09 11:21:11', 'active', '2026-10-09 11:21:11'),
(347, 361, 72, 29, '2026-10-09 11:22:24', 'active', '2026-10-09 11:22:24'),
(348, 362, 72, 29, '2026-10-09 11:24:24', 'active', '2026-10-09 11:24:24'),
(349, 363, 72, 29, '2026-10-09 11:25:00', 'active', '2026-10-09 11:25:00'),
(350, 364, 72, 29, '2026-10-09 11:25:38', 'active', '2026-10-09 11:25:38'),
(351, 365, 72, 29, '2026-10-09 11:26:24', 'active', '2026-10-09 11:26:24'),
(352, 366, 72, 29, '2026-10-09 11:27:14', 'active', '2026-10-09 11:27:14'),
(353, 367, 72, 29, '2026-10-09 11:29:47', 'active', '2026-10-09 11:29:47'),
(354, 368, 72, 29, '2026-10-09 11:30:24', 'active', '2026-10-09 11:30:24'),
(355, 369, 72, 29, '2026-10-09 11:32:42', 'active', '2026-10-09 11:32:42'),
(356, 370, 78, 29, '2026-10-09 11:36:15', 'active', '2026-10-09 11:36:15'),
(357, 371, 78, 29, '2026-10-09 11:36:25', 'active', '2026-10-09 11:36:25'),
(358, 372, 78, 29, '2026-10-09 11:36:33', 'active', '2026-10-09 11:36:33'),
(359, 373, 78, 29, '2026-10-09 11:39:18', 'active', '2026-10-09 11:39:18'),
(360, 374, 78, 29, '2026-10-09 11:40:19', 'active', '2026-10-09 11:40:19'),
(361, 375, 78, 29, '2026-10-09 11:40:43', 'active', '2026-10-09 11:40:43'),
(362, 376, 78, 29, '2026-10-09 11:41:16', 'active', '2026-10-09 11:41:16'),
(363, 377, 78, 29, '2026-10-09 11:42:54', 'active', '2026-10-09 11:42:54'),
(364, 378, 78, 29, '2026-10-09 11:43:33', 'active', '2026-10-09 11:43:33'),
(365, 379, 78, 29, '2026-10-09 11:45:44', 'active', '2026-10-09 11:45:44'),
(366, 380, 78, 29, '2026-10-09 11:45:55', 'active', '2026-10-09 11:45:55'),
(367, 381, 78, 29, '2026-10-09 11:46:18', 'active', '2026-10-09 11:46:18'),
(368, 382, 78, 29, '2026-10-09 11:46:27', 'active', '2026-10-09 11:46:27'),
(369, 383, 78, 29, '2026-10-09 11:48:06', 'active', '2026-10-09 11:48:06'),
(370, 384, 78, 29, '2026-10-09 11:49:23', 'active', '2026-10-09 11:49:23'),
(371, 385, 78, 29, '2026-10-09 11:50:02', 'active', '2026-10-09 11:50:02'),
(372, 386, 78, 29, '2026-10-09 11:51:21', 'active', '2026-10-09 11:51:21'),
(373, 387, 78, 29, '2026-10-09 11:52:08', 'active', '2026-10-09 11:52:08'),
(374, 388, 78, 29, '2026-10-09 11:52:23', 'active', '2026-10-09 11:52:23'),
(375, 389, 78, 29, '2026-10-09 11:53:27', 'active', '2026-10-09 11:53:27'),
(376, 390, 78, 29, '2026-10-09 11:55:26', 'active', '2026-10-09 11:55:26'),
(377, 391, 78, 29, '2026-10-09 11:55:34', 'active', '2026-10-09 11:55:34'),
(378, 392, 78, 29, '2026-10-09 11:56:27', 'active', '2026-10-09 11:56:27'),
(379, 393, 78, 29, '2026-10-09 11:56:30', 'active', '2026-10-09 11:56:30'),
(380, 394, 78, 29, '2026-10-09 11:58:41', 'active', '2026-10-09 11:58:41'),
(381, 395, 78, 29, '2026-10-09 11:59:53', 'active', '2026-10-09 11:59:53'),
(382, 396, 78, 29, '2026-10-09 12:00:21', 'active', '2026-10-09 12:00:21'),
(383, 397, 78, 29, '2026-10-09 12:01:28', 'active', '2026-10-09 12:01:28'),
(384, 398, 78, 29, '2026-10-09 12:02:19', 'active', '2026-10-09 12:02:19'),
(385, 399, 91, 29, '2026-10-09 12:10:36', 'active', '2026-10-09 12:10:36'),
(386, 400, 91, 29, '2026-10-09 12:10:51', 'active', '2026-10-09 12:10:51'),
(387, 401, 91, 29, '2026-10-09 12:10:59', 'active', '2026-10-09 12:10:59'),
(388, 402, 91, 29, '2026-10-09 12:12:01', 'active', '2026-10-09 12:12:01'),
(389, 403, 91, 29, '2026-10-09 12:13:36', 'active', '2026-10-09 12:13:36'),
(390, 404, 91, 29, '2026-10-09 12:15:28', 'active', '2026-10-09 12:15:28'),
(391, 405, 91, 29, '2026-10-09 12:16:12', 'active', '2026-10-09 12:16:12'),
(392, 406, 91, 29, '2026-10-09 12:16:20', 'active', '2026-10-09 12:16:20'),
(393, 407, 91, 29, '2026-10-09 12:17:56', 'active', '2026-10-09 12:17:56'),
(394, 408, 91, 29, '2026-10-09 12:19:54', 'active', '2026-10-09 12:19:54'),
(395, 409, 91, 29, '2026-10-09 12:20:38', 'active', '2026-10-09 12:20:38'),
(396, 410, 91, 29, '2026-10-09 12:21:18', 'active', '2026-10-09 12:21:18'),
(397, 411, 91, 29, '2026-10-09 12:22:12', 'active', '2026-10-09 12:22:12'),
(398, 412, 91, 29, '2026-10-09 12:23:14', 'active', '2026-10-09 12:23:14'),
(399, 413, 91, 29, '2026-10-09 12:24:25', 'active', '2026-10-09 12:24:25'),
(400, 414, 91, 29, '2026-10-09 12:24:36', 'active', '2026-10-09 12:24:36'),
(401, 415, 91, 29, '2026-10-09 12:26:48', 'active', '2026-10-09 12:26:48'),
(402, 416, 91, 29, '2026-10-09 12:26:51', 'active', '2026-10-09 12:26:51'),
(403, 417, 91, 29, '2026-10-09 12:27:25', 'active', '2026-10-09 12:27:25'),
(404, 418, 91, 29, '2026-10-09 12:27:57', 'active', '2026-10-09 12:27:57'),
(405, 419, 91, 29, '2026-10-09 12:29:54', 'active', '2026-10-09 12:29:54'),
(406, 420, 91, 29, '2026-10-09 12:30:29', 'active', '2026-10-09 12:30:29'),
(407, 421, 91, 29, '2026-10-09 12:31:14', 'active', '2026-10-09 12:31:14'),
(408, 422, 91, 29, '2026-10-09 12:31:31', 'active', '2026-10-09 12:31:31'),
(409, 423, 91, 29, '2026-10-09 12:33:03', 'active', '2026-10-09 12:33:03'),
(410, 424, 91, 29, '2026-10-09 12:33:12', 'active', '2026-10-09 12:33:12'),
(411, 425, 91, 29, '2026-10-09 12:34:31', 'active', '2026-10-09 12:34:31'),
(412, 426, 91, 29, '2026-10-09 12:36:38', 'active', '2026-10-09 12:36:38'),
(413, 427, 91, 29, '2026-10-09 12:36:58', 'active', '2026-10-09 12:36:58'),
(414, 428, 91, 29, '2026-10-09 12:38:59', 'active', '2026-10-09 12:38:59'),
(415, 429, 91, 29, '2026-10-09 12:40:43', 'active', '2026-10-09 12:40:43'),
(416, 430, 91, 29, '2026-10-09 12:41:39', 'active', '2026-10-09 12:41:39'),
(417, 431, 91, 29, '2026-10-09 12:43:55', 'active', '2026-10-09 12:43:55'),
(418, 432, 91, 29, '2026-10-09 12:46:03', 'active', '2026-10-09 12:46:03'),
(419, 433, 91, 29, '2026-10-09 12:47:59', 'active', '2026-10-09 12:47:59'),
(420, 434, 91, 29, '2026-10-09 12:51:37', 'active', '2026-10-09 12:51:37'),
(421, 435, 91, 29, '2026-10-09 12:51:43', 'active', '2026-10-09 12:51:43'),
(422, 436, 91, 29, '2026-10-09 12:54:43', 'active', '2026-10-09 12:54:43'),
(423, 437, 91, 29, '2026-10-09 12:55:27', 'active', '2026-10-09 12:55:27'),
(424, 438, 91, 29, '2026-10-09 12:58:21', 'active', '2026-10-09 12:58:21'),
(425, 439, 91, 29, '2026-10-09 12:58:34', 'active', '2026-10-09 12:58:34'),
(426, 440, 91, 29, '2026-10-09 12:59:36', 'active', '2026-10-09 12:59:36'),
(427, 441, 91, 29, '2026-10-09 13:02:45', 'active', '2026-10-09 13:02:45'),
(428, 442, 91, 29, '2026-10-09 13:03:54', 'active', '2026-10-09 13:03:54'),
(429, 443, 91, 29, '2026-10-09 13:04:38', 'active', '2026-10-09 13:04:38'),
(430, 444, 91, 29, '2026-10-09 13:08:00', 'active', '2026-10-09 13:08:00'),
(431, 445, 91, 29, '2026-10-09 13:09:23', 'active', '2026-10-09 13:09:23'),
(432, 446, 91, 29, '2026-10-09 13:09:24', 'active', '2026-10-09 13:09:24'),
(433, 447, 82, 29, '2026-10-09 13:11:28', 'active', '2026-10-09 13:11:28'),
(434, 448, 82, 29, '2026-10-09 13:13:58', 'active', '2026-10-09 13:13:58'),
(435, 449, 82, 29, '2026-10-09 13:14:13', 'active', '2026-10-09 13:14:13'),
(436, 450, 82, 29, '2026-10-09 13:15:09', 'active', '2026-10-09 13:15:09'),
(437, 451, 82, 29, '2026-10-09 13:18:18', 'active', '2026-10-09 13:18:18'),
(438, 452, 82, 29, '2026-10-09 13:18:45', 'active', '2026-10-09 13:18:45'),
(439, 453, 82, 29, '2026-10-09 13:18:58', 'active', '2026-10-09 13:18:58'),
(440, 454, 82, 29, '2026-10-09 13:20:48', 'active', '2026-10-09 13:20:48'),
(441, 455, 82, 29, '2026-10-09 13:21:51', 'active', '2026-10-09 13:21:51'),
(442, 456, 82, 29, '2026-10-09 13:22:44', 'active', '2026-10-09 13:22:44'),
(443, 457, 82, 29, '2026-10-09 13:25:05', 'active', '2026-10-09 13:25:05'),
(444, 458, 82, 29, '2026-10-09 13:25:29', 'active', '2026-10-09 13:25:29'),
(445, 459, 82, 29, '2026-10-09 13:25:50', 'active', '2026-10-09 13:25:50'),
(446, 460, 82, 29, '2026-10-09 13:28:20', 'active', '2026-10-09 13:28:20'),
(447, 461, 82, 29, '2026-10-09 13:28:47', 'active', '2026-10-09 13:28:47'),
(448, 462, 82, 29, '2026-10-09 13:30:40', 'active', '2026-10-09 13:30:40'),
(449, 463, 82, 29, '2026-10-09 13:32:41', 'active', '2026-10-09 13:32:41'),
(450, 464, 82, 29, '2026-10-09 13:34:21', 'active', '2026-10-09 13:34:21'),
(451, 465, 82, 29, '2026-10-09 13:35:46', 'active', '2026-10-09 13:35:46'),
(452, 466, 82, 29, '2026-10-09 13:36:41', 'active', '2026-10-09 13:36:41'),
(453, 467, 82, 29, '2026-10-09 13:39:13', 'active', '2026-10-09 13:39:13'),
(454, 468, 82, 29, '2026-10-09 13:40:10', 'active', '2026-10-09 13:40:10'),
(455, 469, 82, 29, '2026-10-09 13:40:40', 'active', '2026-10-09 13:40:40'),
(456, 470, 82, 29, '2026-10-09 13:41:45', 'active', '2026-10-09 13:41:45'),
(457, 471, 82, 29, '2026-10-09 13:44:15', 'active', '2026-10-09 13:44:15'),
(458, 472, 82, 29, '2026-10-09 13:45:24', 'active', '2026-10-09 13:45:24'),
(459, 473, 82, 29, '2026-10-09 13:45:58', 'active', '2026-10-09 13:45:58'),
(460, 474, 82, 29, '2026-10-09 13:47:41', 'active', '2026-10-09 13:47:41'),
(461, 475, 82, 29, '2026-10-09 13:49:41', 'active', '2026-10-09 13:49:41'),
(462, 476, 82, 29, '2026-10-09 13:50:02', 'active', '2026-10-09 13:50:02'),
(463, 477, 82, 29, '2026-10-09 13:50:30', 'active', '2026-10-09 13:50:30'),
(464, 478, 85, 29, '2026-10-10 07:44:22', 'active', '2026-10-10 07:44:22'),
(465, 479, 85, 29, '2026-10-10 07:44:48', 'active', '2026-10-10 07:44:48'),
(466, 480, 85, 29, '2026-10-10 07:48:46', 'active', '2026-10-10 07:48:46'),
(467, 481, 85, 29, '2026-10-10 07:49:44', 'active', '2026-10-10 07:49:44'),
(468, 482, 86, 29, '2026-10-10 08:00:54', 'active', '2026-10-10 08:00:54'),
(469, 483, 86, 29, '2026-10-10 08:02:38', 'active', '2026-10-10 08:02:38'),
(470, 484, 86, 29, '2026-10-10 08:02:43', 'active', '2026-10-10 08:02:43'),
(471, 485, 86, 29, '2026-10-10 08:03:46', 'active', '2026-10-10 08:03:46'),
(472, 486, 86, 29, '2026-10-10 08:06:53', 'active', '2026-10-10 08:06:53'),
(473, 487, 86, 29, '2026-10-10 08:07:41', 'active', '2026-10-10 08:07:41'),
(474, 488, 86, 29, '2026-10-10 08:08:41', 'active', '2026-10-10 08:08:41'),
(475, 489, 86, 29, '2026-10-10 08:11:52', 'active', '2026-10-10 08:11:52'),
(476, 490, 86, 29, '2026-10-10 08:11:56', 'active', '2026-10-10 08:11:56'),
(477, 491, 86, 29, '2026-10-10 08:14:00', 'active', '2026-10-10 08:14:00'),
(478, 492, 86, 29, '2026-10-10 08:16:18', 'active', '2026-10-10 08:16:18'),
(479, 493, 86, 29, '2026-10-10 08:19:53', 'active', '2026-10-10 08:19:53'),
(480, 494, 87, 29, '2026-10-10 08:22:15', 'active', '2026-10-10 08:22:15'),
(481, 495, 87, 29, '2026-10-10 08:22:58', 'active', '2026-10-10 08:22:58'),
(482, 496, 87, 29, '2026-10-10 08:25:18', 'active', '2026-10-10 08:25:18'),
(483, 497, 87, 29, '2026-10-10 08:26:07', 'active', '2026-10-10 08:26:07'),
(484, 498, 87, 29, '2026-10-10 08:27:47', 'active', '2026-10-10 08:27:47'),
(485, 499, 87, 29, '2026-10-10 08:28:37', 'active', '2026-10-10 08:28:37'),
(486, 500, 87, 29, '2026-10-10 08:29:19', 'active', '2026-10-10 08:29:19'),
(487, 501, 87, 29, '2026-10-10 08:31:19', 'active', '2026-10-10 08:31:19'),
(488, 502, 87, 29, '2026-10-10 08:32:32', 'active', '2026-10-10 08:32:32'),
(489, 503, 87, 29, '2026-10-10 08:33:25', 'active', '2026-10-10 08:33:25'),
(490, 504, 87, 29, '2026-10-10 08:36:24', 'active', '2026-10-10 08:36:24'),
(491, 505, 87, 29, '2026-10-10 08:37:26', 'active', '2026-10-10 08:37:26'),
(492, 506, 87, 29, '2026-10-10 08:37:56', 'active', '2026-10-10 08:37:56'),
(493, 507, 87, 29, '2026-10-10 08:40:33', 'active', '2026-10-10 08:40:33'),
(494, 508, 87, 29, '2026-10-10 08:40:38', 'active', '2026-10-10 08:40:38'),
(495, 509, 87, 29, '2026-10-10 08:41:12', 'active', '2026-10-10 08:41:12'),
(496, 510, 87, 29, '2026-10-10 08:43:50', 'active', '2026-10-10 08:43:50'),
(497, 511, 87, 29, '2026-10-10 08:44:28', 'active', '2026-10-10 08:44:28'),
(498, 512, 87, 29, '2026-10-10 08:45:10', 'active', '2026-10-10 08:45:10'),
(499, 513, 87, 29, '2026-10-10 08:47:45', 'active', '2026-10-10 08:47:45'),
(500, 514, 87, 29, '2026-10-10 08:47:46', 'active', '2026-10-10 08:47:46'),
(501, 515, 87, 29, '2026-10-10 08:48:55', 'active', '2026-10-10 08:48:55'),
(502, 516, 79, 29, '2026-10-10 09:04:05', 'active', '2026-10-10 09:04:05'),
(503, 517, 79, 29, '2026-10-10 09:04:27', 'active', '2026-10-10 09:04:27'),
(504, 518, 79, 29, '2026-10-10 09:05:10', 'active', '2026-10-10 09:05:10'),
(505, 519, 79, 29, '2026-10-10 09:06:28', 'active', '2026-10-10 09:06:28'),
(506, 520, 79, 29, '2026-10-10 09:07:26', 'active', '2026-10-10 09:07:26'),
(507, 521, 79, 29, '2026-10-10 09:09:54', 'active', '2026-10-10 09:09:54'),
(508, 522, 79, 29, '2026-10-10 09:11:37', 'active', '2026-10-10 09:11:37'),
(509, 523, 79, 29, '2026-10-10 09:13:13', 'active', '2026-10-10 09:13:13'),
(510, 524, 79, 29, '2026-10-10 09:13:35', 'active', '2026-10-10 09:13:35'),
(511, 525, 79, 29, '2026-10-10 09:14:39', 'active', '2026-10-10 09:14:39'),
(512, 526, 79, 29, '2026-10-10 09:16:06', 'active', '2026-10-10 09:16:06'),
(513, 527, 79, 29, '2026-10-10 09:17:02', 'active', '2026-10-10 09:17:02'),
(514, 528, 79, 29, '2026-10-10 09:17:43', 'active', '2026-10-10 09:17:43'),
(515, 529, 79, 29, '2026-10-10 09:19:12', 'active', '2026-10-10 09:19:12'),
(516, 530, 79, 29, '2026-10-10 09:20:56', 'active', '2026-10-10 09:20:56'),
(517, 531, 79, 29, '2026-10-10 09:23:04', 'active', '2026-10-10 09:23:04'),
(518, 532, 79, 29, '2026-10-10 09:23:21', 'active', '2026-10-10 09:23:21'),
(519, 533, 79, 29, '2026-10-10 09:24:40', 'active', '2026-10-10 09:24:40'),
(520, 534, 79, 29, '2026-10-10 09:26:43', 'active', '2026-10-10 09:26:43'),
(521, 535, 79, 29, '2026-10-10 09:28:35', 'active', '2026-10-10 09:28:35'),
(522, 536, 79, 29, '2026-10-10 09:28:40', 'active', '2026-10-10 09:28:40'),
(523, 537, 79, 29, '2026-10-10 09:31:55', 'active', '2026-10-10 09:31:55'),
(524, 538, 84, 29, '2026-10-10 09:37:31', 'active', '2026-10-10 09:37:31'),
(525, 539, 84, 29, '2026-10-10 09:38:24', 'active', '2026-10-10 09:38:24'),
(526, 540, 84, 29, '2026-10-10 09:39:17', 'active', '2026-10-10 09:39:17'),
(527, 541, 84, 29, '2026-10-10 09:41:26', 'active', '2026-10-10 09:41:26'),
(528, 542, 84, 29, '2026-10-10 09:42:21', 'active', '2026-10-10 09:42:21'),
(529, 543, 84, 29, '2026-10-10 09:42:32', 'active', '2026-10-10 09:42:32'),
(530, 544, 84, 29, '2026-10-10 09:44:48', 'active', '2026-10-10 09:44:48'),
(531, 545, 84, 29, '2026-10-10 09:44:55', 'active', '2026-10-10 09:44:55'),
(532, 546, 84, 29, '2026-10-10 09:45:59', 'active', '2026-10-10 09:45:59'),
(533, 547, 84, 29, '2026-10-10 09:47:56', 'active', '2026-10-10 09:47:56'),
(534, 548, 84, 29, '2026-10-10 09:49:17', 'active', '2026-10-10 09:49:17'),
(535, 549, 84, 29, '2026-10-10 09:50:08', 'active', '2026-10-10 09:50:08'),
(536, 550, 84, 29, '2026-10-10 09:52:36', 'active', '2026-10-10 09:52:36'),
(537, 551, 84, 29, '2026-10-10 09:52:36', 'active', '2026-10-10 09:52:36'),
(538, 552, 84, 29, '2026-10-10 09:53:55', 'active', '2026-10-10 09:53:55'),
(539, 553, 84, 29, '2026-10-10 09:56:15', 'active', '2026-10-10 09:56:15'),
(540, 554, 84, 29, '2026-10-10 09:56:53', 'active', '2026-10-10 09:56:53'),
(541, 555, 84, 29, '2026-10-10 09:57:26', 'active', '2026-10-10 09:57:26'),
(542, 556, 84, 29, '2026-10-10 09:59:39', 'active', '2026-10-10 09:59:39'),
(543, 557, 84, 29, '2026-10-10 10:00:57', 'active', '2026-10-10 10:00:57'),
(544, 558, 84, 29, '2026-10-10 10:01:45', 'active', '2026-10-10 10:01:45'),
(545, 559, 84, 29, '2026-10-10 10:03:10', 'active', '2026-10-10 10:03:10'),
(546, 560, 84, 29, '2026-10-10 10:03:25', 'active', '2026-10-10 10:03:25'),
(547, 561, 84, 29, '2026-10-10 10:05:46', 'active', '2026-10-10 10:05:46'),
(548, 562, 84, 29, '2026-10-10 10:06:29', 'active', '2026-10-10 10:06:29'),
(549, 563, 84, 29, '2026-10-10 10:09:16', 'active', '2026-10-10 10:09:16'),
(550, 564, 84, 29, '2026-10-10 10:09:22', 'active', '2026-10-10 10:09:22'),
(551, 565, 84, 29, '2026-10-10 10:10:26', 'active', '2026-10-10 10:10:26'),
(552, 566, 84, 29, '2026-10-10 10:12:16', 'active', '2026-10-10 10:12:16'),
(553, 567, 84, 29, '2026-10-10 10:13:20', 'active', '2026-10-10 10:13:20'),
(554, 568, 90, 29, '2026-10-10 10:29:01', 'active', '2026-10-10 10:29:01'),
(555, 569, 90, 29, '2026-10-10 10:29:35', 'active', '2026-10-10 10:29:35'),
(556, 570, 90, 29, '2026-10-10 10:30:04', 'active', '2026-10-10 10:30:04'),
(557, 571, 90, 29, '2026-10-10 10:33:06', 'active', '2026-10-10 10:33:06'),
(558, 572, 90, 29, '2026-10-10 10:33:12', 'active', '2026-10-10 10:33:12'),
(559, 573, 90, 29, '2026-10-10 10:33:14', 'active', '2026-10-10 10:33:14'),
(560, 574, 90, 29, '2026-10-10 10:36:10', 'active', '2026-10-10 10:36:10'),
(561, 575, 90, 29, '2026-10-10 10:36:41', 'active', '2026-10-10 10:36:41'),
(562, 576, 90, 29, '2026-10-10 10:37:57', 'active', '2026-10-10 10:37:57'),
(563, 577, 90, 29, '2026-10-10 10:39:13', 'active', '2026-10-10 10:39:13'),
(564, 578, 90, 29, '2026-10-10 10:39:55', 'active', '2026-10-10 10:39:55'),
(565, 579, 90, 29, '2026-10-10 10:41:42', 'active', '2026-10-10 10:41:42'),
(566, 580, 90, 29, '2026-10-10 10:42:12', 'active', '2026-10-10 10:42:12'),
(567, 581, 90, 29, '2026-10-10 10:45:16', 'active', '2026-10-10 10:45:16'),
(568, 582, 90, 29, '2026-10-10 10:46:32', 'active', '2026-10-10 10:46:32'),
(569, 583, 90, 29, '2026-10-10 10:49:25', 'active', '2026-10-10 10:49:25'),
(570, 584, 90, 29, '2026-10-10 10:49:44', 'active', '2026-10-10 10:49:44'),
(571, 585, 90, 29, '2026-10-10 10:49:44', 'active', '2026-10-10 10:49:44'),
(572, 586, 90, 29, '2026-10-10 10:52:41', 'active', '2026-10-10 10:52:41'),
(573, 587, 90, 29, '2026-10-10 10:53:29', 'active', '2026-10-10 10:53:29'),
(574, 588, 90, 29, '2026-10-10 10:54:03', 'active', '2026-10-10 10:54:03'),
(575, 589, 90, 29, '2026-10-10 10:55:25', 'active', '2026-10-10 10:55:25'),
(576, 590, 90, 29, '2026-10-10 10:57:41', 'active', '2026-10-10 10:57:41'),
(577, 591, 90, 29, '2026-10-10 10:58:14', 'active', '2026-10-10 10:58:14'),
(578, 592, 90, 29, '2026-10-10 10:59:01', 'active', '2026-10-10 10:59:01'),
(579, 593, 90, 29, '2026-10-10 11:00:46', 'active', '2026-10-10 11:00:46'),
(580, 594, 90, 29, '2026-10-10 11:01:19', 'active', '2026-10-10 11:01:19'),
(581, 595, 90, 29, '2026-10-10 11:01:57', 'active', '2026-10-10 11:01:57'),
(582, 596, 90, 29, '2026-10-10 11:01:58', 'active', '2026-10-10 11:01:58'),
(583, 597, 90, 29, '2026-10-10 11:03:44', 'active', '2026-10-10 11:03:44'),
(584, 598, 90, 29, '2026-10-10 11:03:55', 'active', '2026-10-10 11:03:55'),
(585, 599, 90, 29, '2026-10-10 11:05:24', 'active', '2026-10-10 11:05:24'),
(586, 600, 90, 29, '2026-10-10 11:05:55', 'active', '2026-10-10 11:05:55'),
(587, 601, 90, 29, '2026-10-10 11:06:09', 'active', '2026-10-10 11:06:09'),
(588, 602, 90, 29, '2026-10-10 11:07:28', 'active', '2026-10-10 11:07:28'),
(589, 603, 90, 29, '2026-10-10 11:09:21', 'active', '2026-10-10 11:09:21'),
(590, 604, 90, 29, '2026-10-10 11:10:34', 'active', '2026-10-10 11:10:34'),
(591, 605, 90, 29, '2026-10-10 11:11:36', 'active', '2026-10-10 11:11:36'),
(592, 606, 90, 29, '2026-10-10 11:11:46', 'active', '2026-10-10 11:11:46'),
(593, 607, 90, 29, '2026-10-10 11:13:04', 'active', '2026-10-10 11:13:04'),
(594, 608, 90, 29, '2026-10-10 11:15:19', 'active', '2026-10-10 11:15:19'),
(595, 609, 90, 29, '2026-10-10 11:15:38', 'active', '2026-10-10 11:15:38'),
(596, 610, 90, 29, '2026-10-10 11:15:39', 'active', '2026-10-10 11:15:39'),
(597, 611, 90, 29, '2026-10-10 11:15:43', 'active', '2026-10-10 11:15:43'),
(598, 612, 90, 29, '2026-10-10 11:18:40', 'active', '2026-10-10 11:18:40'),
(599, 613, 90, 29, '2026-10-10 11:18:50', 'active', '2026-10-10 11:18:50'),
(600, 614, 90, 29, '2026-10-10 11:18:59', 'active', '2026-10-10 11:18:59'),
(601, 615, 90, 29, '2026-10-10 11:20:24', 'active', '2026-10-10 11:20:24'),
(602, 616, 90, 29, '2026-10-10 11:22:03', 'active', '2026-10-10 11:22:03'),
(603, 617, 90, 29, '2026-10-10 11:22:13', 'active', '2026-10-10 11:22:13'),
(604, 618, 90, 29, '2026-10-10 11:22:43', 'active', '2026-10-10 11:22:43'),
(605, 619, 90, 29, '2026-10-10 11:24:28', 'active', '2026-10-10 11:24:28'),
(606, 620, 90, 29, '2026-10-10 11:24:52', 'active', '2026-10-10 11:24:52'),
(607, 621, 90, 29, '2026-10-10 11:27:29', 'active', '2026-10-10 11:27:29'),
(608, 622, 90, 29, '2026-10-10 11:27:35', 'active', '2026-10-10 11:27:35'),
(609, 623, 90, 29, '2026-10-10 11:28:27', 'active', '2026-10-10 11:28:27'),
(610, 624, 90, 29, '2026-10-10 11:29:47', 'active', '2026-10-10 11:29:47'),
(611, 625, 90, 29, '2026-10-10 11:30:11', 'active', '2026-10-10 11:30:11'),
(612, 626, 90, 29, '2026-10-10 11:30:26', 'active', '2026-10-10 11:30:26'),
(613, 627, 90, 29, '2026-10-10 11:32:33', 'active', '2026-10-10 11:32:33'),
(614, 628, 90, 29, '2026-10-10 11:32:50', 'active', '2026-10-10 11:32:50'),
(615, 629, 90, 29, '2026-10-10 11:33:34', 'active', '2026-10-10 11:33:34'),
(616, 630, 90, 29, '2026-10-10 11:34:00', 'active', '2026-10-10 11:34:00'),
(617, 631, 90, 29, '2026-10-10 11:36:04', 'active', '2026-10-10 11:36:04'),
(618, 632, 90, 29, '2026-10-10 11:36:44', 'active', '2026-10-10 11:36:44'),
(619, 633, 90, 29, '2026-10-10 11:37:26', 'active', '2026-10-10 11:37:26'),
(620, 634, 90, 29, '2026-10-10 11:39:01', 'active', '2026-10-10 11:39:01'),
(621, 635, 90, 29, '2026-10-10 11:40:49', 'active', '2026-10-10 11:40:49'),
(622, 636, 57, 29, '2026-10-10 11:47:28', 'active', '2026-10-10 11:47:28'),
(623, 637, 57, 29, '2026-10-10 11:47:45', 'active', '2026-10-10 11:47:45'),
(624, 638, 57, 29, '2026-10-10 11:51:25', 'active', '2026-10-10 11:51:25'),
(625, 639, 57, 29, '2026-10-10 11:51:36', 'active', '2026-10-10 11:51:36'),
(626, 640, 57, 29, '2026-10-10 11:52:46', 'active', '2026-10-10 11:52:46'),
(627, 641, 57, 29, '2026-10-10 11:54:25', 'active', '2026-10-10 11:54:25'),
(628, 642, 57, 29, '2026-10-10 11:55:38', 'active', '2026-10-10 11:55:38'),
(629, 643, 57, 29, '2026-10-10 11:56:09', 'active', '2026-10-10 11:56:09'),
(630, 644, 57, 29, '2026-10-10 11:57:38', 'active', '2026-10-10 11:57:38'),
(631, 645, 57, 29, '2026-10-10 11:59:21', 'active', '2026-10-10 11:59:21'),
(632, 646, 57, 29, '2026-10-10 12:00:15', 'active', '2026-10-10 12:00:15'),
(633, 647, 57, 29, '2026-10-10 12:00:46', 'active', '2026-10-10 12:00:46'),
(634, 648, 57, 29, '2026-10-10 12:01:23', 'active', '2026-10-10 12:01:23'),
(635, 649, 57, 29, '2026-10-10 12:05:26', 'active', '2026-10-10 12:05:26'),
(636, 650, 57, 29, '2026-10-10 12:05:30', 'active', '2026-10-10 12:05:30'),
(637, 651, 57, 29, '2026-10-10 12:08:19', 'active', '2026-10-10 12:08:19'),
(638, 652, 57, 29, '2026-10-10 12:08:44', 'active', '2026-10-10 12:08:44'),
(639, 653, 57, 29, '2026-10-10 12:10:14', 'active', '2026-10-10 12:10:14'),
(640, 654, 57, 29, '2026-10-10 12:13:06', 'active', '2026-10-10 12:13:06'),
(641, 655, 57, 29, '2026-10-10 12:13:26', 'active', '2026-10-10 12:13:26'),
(642, 656, 57, 29, '2026-10-10 12:14:31', 'active', '2026-10-10 12:14:31'),
(643, 657, 59, 29, '2026-10-10 12:15:57', 'active', '2026-10-10 12:15:57'),
(644, 658, 59, 29, '2026-10-10 12:19:19', 'active', '2026-10-10 12:19:19'),
(645, 659, 58, 29, '2026-10-10 12:20:03', 'active', '2026-10-10 12:20:03'),
(646, 660, 59, 29, '2026-10-10 12:21:09', 'active', '2026-10-10 12:21:09'),
(647, 661, 59, 29, '2026-10-10 12:21:18', 'active', '2026-10-10 12:21:18'),
(648, 662, 58, 29, '2026-10-10 12:23:26', 'active', '2026-10-10 12:23:26'),
(649, 663, 58, 29, '2026-10-10 12:23:56', 'active', '2026-10-10 12:23:56'),
(650, 664, 59, 29, '2026-10-10 12:24:52', 'active', '2026-10-10 12:24:52'),
(651, 665, 58, 29, '2026-10-10 12:26:30', 'active', '2026-10-10 12:26:30'),
(652, 666, 59, 29, '2026-10-10 12:27:02', 'active', '2026-10-10 12:27:02'),
(653, 667, 58, 29, '2026-10-10 12:28:16', 'active', '2026-10-10 12:28:16'),
(654, 668, 59, 29, '2026-10-10 12:28:54', 'active', '2026-10-10 12:28:54'),
(655, 669, 59, 29, '2026-10-10 12:30:04', 'active', '2026-10-10 12:30:04'),
(656, 670, 59, 29, '2026-10-10 12:32:10', 'active', '2026-10-10 12:32:10'),
(657, 671, 58, 29, '2026-10-10 12:32:30', 'active', '2026-10-10 12:32:30'),
(658, 672, 59, 29, '2026-10-10 12:33:32', 'active', '2026-10-10 12:33:32'),
(659, 673, 58, 29, '2026-10-10 12:33:38', 'active', '2026-10-10 12:33:38'),
(660, 674, 58, 29, '2026-10-10 12:36:06', 'active', '2026-10-10 12:36:06'),
(661, 675, 58, 29, '2026-10-10 12:36:39', 'active', '2026-10-10 12:36:39'),
(662, 676, 59, 29, '2026-10-10 12:36:58', 'active', '2026-10-10 12:36:58'),
(663, 677, 59, 29, '2026-10-10 12:37:49', 'active', '2026-10-10 12:37:49'),
(664, 678, 58, 29, '2026-10-10 12:38:57', 'active', '2026-10-10 12:38:57'),
(665, 679, 58, 29, '2026-10-10 12:39:45', 'active', '2026-10-10 12:39:45'),
(666, 680, 59, 29, '2026-10-10 12:41:37', 'active', '2026-10-10 12:41:37'),
(667, 681, 59, 29, '2026-10-10 12:41:51', 'active', '2026-10-10 12:41:51'),
(668, 682, 58, 29, '2026-10-10 12:42:56', 'active', '2026-10-10 12:42:56'),
(669, 683, 58, 29, '2026-10-10 12:43:01', 'active', '2026-10-10 12:43:01'),
(670, 684, 59, 29, '2026-10-10 12:45:31', 'active', '2026-10-10 12:45:31'),
(671, 685, 58, 29, '2026-10-10 12:45:45', 'active', '2026-10-10 12:45:45'),
(672, 686, 59, 29, '2026-10-10 12:47:10', 'active', '2026-10-10 12:47:10'),
(673, 687, 59, 29, '2026-10-10 12:47:39', 'active', '2026-10-10 12:47:39'),
(674, 688, 58, 29, '2026-10-10 12:49:23', 'active', '2026-10-10 12:49:23'),
(675, 689, 59, 29, '2026-10-10 12:50:30', 'active', '2026-10-10 12:50:30'),
(676, 690, 59, 29, '2026-10-10 12:50:41', 'active', '2026-10-10 12:50:41'),
(677, 691, 59, 29, '2026-10-10 12:53:43', 'active', '2026-10-10 12:53:43'),
(678, 692, 58, 29, '2026-10-12 07:23:16', 'active', '2026-10-12 07:23:16'),
(679, 693, 60, 29, '2026-10-12 07:26:10', 'active', '2026-10-12 07:26:10'),
(680, 694, 60, 29, '2026-10-12 07:28:56', 'active', '2026-10-12 07:28:56'),
(681, 695, 60, 29, '2026-10-12 07:30:09', 'active', '2026-10-12 07:30:09'),
(682, 696, 60, 29, '2026-10-12 07:32:20', 'active', '2026-10-12 07:32:20'),
(683, 697, 60, 29, '2026-10-12 07:33:00', 'active', '2026-10-12 07:33:00'),
(684, 698, 60, 29, '2026-10-12 07:34:59', 'active', '2026-10-12 07:34:59'),
(685, 699, 58, 29, '2026-10-12 07:37:01', 'active', '2026-10-12 07:37:01'),
(686, 700, 60, 29, '2026-10-12 07:37:36', 'active', '2026-10-12 07:37:36'),
(687, 701, 60, 29, '2026-10-12 07:40:07', 'active', '2026-10-12 07:40:07'),
(688, 702, 60, 29, '2026-10-12 07:42:35', 'active', '2026-10-12 07:42:35'),
(689, 703, 60, 29, '2026-10-12 07:45:34', 'active', '2026-10-12 07:45:34'),
(690, 704, 60, 29, '2026-10-12 07:46:06', 'active', '2026-10-12 07:46:06'),
(691, 705, 60, 29, '2026-10-12 07:48:53', 'active', '2026-10-12 07:48:53'),
(692, 706, 60, 29, '2026-10-12 07:49:42', 'active', '2026-10-12 07:49:42'),
(693, 707, 60, 29, '2026-10-12 07:50:26', 'active', '2026-10-12 07:50:26'),
(694, 708, 60, 29, '2026-10-12 07:52:40', 'active', '2026-10-12 07:52:40'),
(695, 709, 60, 29, '2026-10-12 07:52:47', 'active', '2026-10-12 07:52:47'),
(696, 710, 60, 29, '2026-10-12 07:54:30', 'active', '2026-10-12 07:54:30'),
(697, 711, 60, 29, '2026-10-12 07:56:16', 'active', '2026-10-12 07:56:16');
INSERT INTO `student_enrollment_tb` (`id`, `student_id`, `class_id`, `year_id`, `date_enrolled`, `status`, `changed_at`) VALUES
(698, 712, 60, 29, '2026-10-12 07:57:20', 'active', '2026-10-12 07:57:20'),
(699, 713, 60, 29, '2026-10-12 07:58:38', 'active', '2026-10-12 07:58:38'),
(700, 714, 60, 29, '2026-10-12 07:59:14', 'active', '2026-10-12 07:59:14'),
(701, 715, 60, 29, '2026-10-12 08:01:40', 'active', '2026-10-12 08:01:40'),
(702, 716, 61, 29, '2026-10-12 08:03:28', 'active', '2026-10-12 08:03:28'),
(703, 717, 61, 29, '2026-10-12 08:04:41', 'active', '2026-10-12 08:04:41'),
(704, 718, 87, 29, '2026-10-12 08:04:42', 'active', '2026-10-12 08:04:42'),
(705, 719, 61, 29, '2026-10-12 08:06:19', 'active', '2026-10-12 08:06:19'),
(706, 720, 61, 29, '2026-10-12 08:06:22', 'active', '2026-10-12 08:06:22'),
(707, 721, 61, 29, '2026-10-12 08:08:42', 'active', '2026-10-12 08:08:42'),
(708, 722, 61, 29, '2026-10-12 08:08:57', 'active', '2026-10-12 08:08:57'),
(709, 723, 61, 29, '2026-10-12 08:09:12', 'active', '2026-10-12 08:09:12'),
(710, 724, 61, 29, '2026-10-12 08:11:35', 'active', '2026-10-12 08:11:35'),
(711, 725, 61, 29, '2026-10-12 08:11:51', 'active', '2026-10-12 08:11:51'),
(712, 726, 61, 29, '2026-10-12 08:12:12', 'active', '2026-10-12 08:12:12'),
(713, 727, 61, 29, '2026-10-12 08:13:22', 'active', '2026-10-12 08:13:22'),
(714, 728, 61, 29, '2026-10-12 08:14:40', 'active', '2026-10-12 08:14:40'),
(715, 729, 61, 29, '2026-10-12 08:16:12', 'active', '2026-10-12 08:16:12'),
(716, 730, 61, 29, '2026-10-12 08:17:09', 'active', '2026-10-12 08:17:09'),
(717, 731, 61, 29, '2026-10-12 08:17:38', 'active', '2026-10-12 08:17:38'),
(718, 732, 61, 29, '2026-10-12 08:17:50', 'active', '2026-10-12 08:17:50'),
(719, 733, 61, 29, '2026-10-12 08:19:32', 'active', '2026-10-12 08:19:32'),
(720, 734, 61, 29, '2026-10-12 08:21:17', 'active', '2026-10-12 08:21:17'),
(721, 735, 61, 29, '2026-10-12 08:22:03', 'active', '2026-10-12 08:22:03'),
(722, 736, 62, 29, '2026-10-12 08:24:39', 'active', '2026-10-12 08:24:39'),
(723, 737, 62, 29, '2026-10-12 08:25:36', 'active', '2026-10-12 08:25:36'),
(724, 738, 62, 29, '2026-10-12 08:26:42', 'active', '2026-10-12 08:26:42'),
(725, 739, 62, 29, '2026-10-12 08:28:29', 'active', '2026-10-12 08:28:29'),
(726, 740, 62, 29, '2026-10-12 08:28:35', 'active', '2026-10-12 08:28:35'),
(727, 741, 62, 29, '2026-10-12 08:28:55', 'active', '2026-10-12 08:28:55'),
(728, 742, 62, 29, '2026-10-12 08:30:47', 'active', '2026-10-12 08:30:47'),
(729, 743, 62, 29, '2026-10-12 08:31:31', 'active', '2026-10-12 08:31:31'),
(730, 744, 77, 29, '2026-10-12 08:32:07', 'active', '2026-10-12 08:32:07'),
(731, 745, 62, 29, '2026-10-12 08:33:11', 'active', '2026-10-12 08:33:11'),
(732, 746, 62, 29, '2026-10-12 08:34:23', 'active', '2026-10-12 08:34:23'),
(733, 747, 62, 29, '2026-10-12 08:34:53', 'active', '2026-10-12 08:34:53'),
(734, 748, 62, 29, '2026-10-12 08:35:12', 'active', '2026-10-12 08:35:12'),
(735, 749, 62, 29, '2026-10-12 08:36:44', 'active', '2026-10-12 08:36:44'),
(736, 750, 62, 29, '2026-10-12 08:38:33', 'active', '2026-10-12 08:38:33'),
(737, 751, 62, 29, '2026-10-12 08:38:40', 'active', '2026-10-12 08:38:40'),
(738, 752, 62, 29, '2026-10-12 08:38:42', 'active', '2026-10-12 08:38:42'),
(739, 753, 62, 29, '2026-10-12 08:40:14', 'active', '2026-10-12 08:40:14'),
(740, 754, 62, 29, '2026-10-12 08:43:27', 'active', '2026-10-12 08:43:27'),
(741, 755, 62, 29, '2026-10-12 08:43:57', 'active', '2026-10-12 08:43:57'),
(742, 756, 62, 29, '2026-10-12 08:46:57', 'active', '2026-10-12 08:46:57'),
(743, 757, 63, 29, '2026-10-12 08:47:50', 'active', '2026-10-12 08:47:50'),
(744, 758, 63, 29, '2026-10-12 08:48:31', 'active', '2026-10-12 08:48:31'),
(745, 759, 63, 29, '2026-10-12 08:49:05', 'active', '2026-10-12 08:49:05'),
(746, 760, 63, 29, '2026-10-12 08:50:01', 'active', '2026-10-12 08:50:01'),
(747, 761, 63, 29, '2026-10-12 08:51:25', 'active', '2026-10-12 08:51:25'),
(748, 762, 63, 29, '2026-10-12 08:52:37', 'active', '2026-10-12 08:52:37'),
(749, 763, 63, 29, '2026-10-12 08:52:40', 'active', '2026-10-12 08:52:40'),
(750, 764, 63, 29, '2026-10-12 08:54:29', 'active', '2026-10-12 08:54:29'),
(751, 765, 63, 29, '2026-10-12 08:54:33', 'active', '2026-10-12 08:54:33'),
(752, 766, 63, 29, '2026-10-12 08:55:50', 'active', '2026-10-12 08:55:50'),
(753, 767, 63, 29, '2026-10-12 08:55:58', 'active', '2026-10-12 08:55:58'),
(754, 768, 63, 29, '2026-10-12 08:57:14', 'active', '2026-10-12 08:57:14'),
(755, 769, 63, 29, '2026-10-12 08:58:37', 'active', '2026-10-12 08:58:37'),
(756, 770, 63, 29, '2026-10-12 08:58:51', 'active', '2026-10-12 08:58:51'),
(757, 771, 63, 29, '2026-10-12 08:59:00', 'active', '2026-10-12 08:59:00'),
(758, 772, 63, 29, '2026-10-12 09:00:38', 'active', '2026-10-12 09:00:38'),
(759, 773, 64, 29, '2026-10-12 09:05:57', 'active', '2026-10-12 09:05:57'),
(760, 774, 64, 29, '2026-10-12 09:06:27', 'active', '2026-10-12 09:06:27'),
(761, 775, 64, 29, '2026-10-12 09:07:24', 'active', '2026-10-12 09:07:24'),
(762, 776, 64, 29, '2026-10-12 09:07:29', 'active', '2026-10-12 09:07:29'),
(763, 777, 64, 29, '2026-10-12 09:08:56', 'active', '2026-10-12 09:08:56'),
(764, 778, 64, 29, '2026-10-12 09:11:21', 'active', '2026-10-12 09:11:21'),
(765, 779, 64, 29, '2026-10-12 09:11:32', 'active', '2026-10-12 09:11:32'),
(766, 780, 64, 29, '2026-10-12 09:11:32', 'active', '2026-10-12 09:11:32'),
(767, 781, 64, 29, '2026-10-12 09:11:35', 'active', '2026-10-12 09:11:35'),
(768, 782, 64, 29, '2026-10-12 09:14:15', 'active', '2026-10-12 09:14:15'),
(769, 783, 64, 29, '2026-10-12 09:14:29', 'active', '2026-10-12 09:14:29'),
(770, 784, 64, 29, '2026-10-12 09:15:05', 'active', '2026-10-12 09:15:05'),
(771, 785, 64, 29, '2026-10-12 09:15:44', 'active', '2026-10-12 09:15:44'),
(772, 786, 64, 29, '2026-10-12 09:17:17', 'active', '2026-10-12 09:17:17'),
(773, 787, 64, 29, '2026-10-12 09:18:14', 'active', '2026-10-12 09:18:14'),
(774, 788, 64, 29, '2026-10-12 09:18:52', 'active', '2026-10-12 09:18:52'),
(775, 789, 64, 29, '2026-10-12 09:21:10', 'active', '2026-10-12 09:21:10'),
(776, 790, 77, 29, '2026-10-12 09:21:41', 'active', '2026-10-12 09:21:41'),
(777, 791, 77, 29, '2026-10-12 09:23:10', 'active', '2026-10-12 09:23:10'),
(778, 792, 65, 29, '2026-10-12 09:29:45', 'active', '2026-10-12 09:29:45'),
(779, 793, 65, 29, '2026-10-12 09:29:56', 'active', '2026-10-12 09:29:56'),
(780, 794, 65, 29, '2026-10-12 09:30:34', 'active', '2026-10-12 09:30:34'),
(781, 795, 65, 29, '2026-10-12 09:30:58', 'active', '2026-10-12 09:30:58'),
(782, 796, 65, 29, '2026-10-12 09:33:42', 'active', '2026-10-12 09:33:42'),
(783, 797, 65, 29, '2026-10-12 09:33:57', 'active', '2026-10-12 09:33:57'),
(784, 798, 65, 29, '2026-10-12 09:34:38', 'active', '2026-10-12 09:34:38'),
(785, 799, 65, 29, '2026-10-12 09:35:14', 'active', '2026-10-12 09:35:14'),
(786, 800, 65, 29, '2026-10-12 09:37:11', 'active', '2026-10-12 09:37:11'),
(787, 801, 65, 29, '2026-10-12 09:38:18', 'active', '2026-10-12 09:38:18'),
(788, 802, 65, 29, '2026-10-12 09:39:17', 'active', '2026-10-12 09:39:17'),
(789, 803, 65, 29, '2026-10-12 09:39:50', 'active', '2026-10-12 09:39:50'),
(790, 804, 65, 29, '2026-10-12 09:40:42', 'active', '2026-10-12 09:40:42'),
(791, 805, 65, 29, '2026-10-12 09:41:21', 'active', '2026-10-12 09:41:21'),
(792, 806, 65, 29, '2026-10-12 09:43:17', 'active', '2026-10-12 09:43:17'),
(793, 807, 65, 29, '2026-10-12 09:43:24', 'active', '2026-10-12 09:43:24'),
(794, 808, 65, 29, '2026-10-12 09:45:00', 'active', '2026-10-12 09:45:00'),
(795, 809, 65, 29, '2026-10-12 09:45:13', 'active', '2026-10-12 09:45:13'),
(796, 810, 65, 29, '2026-10-12 09:46:06', 'active', '2026-10-12 09:46:06'),
(797, 811, 66, 29, '2026-10-12 09:51:36', 'active', '2026-10-12 09:51:36'),
(798, 812, 66, 29, '2026-10-12 09:52:22', 'active', '2026-10-12 09:52:22'),
(799, 813, 66, 29, '2026-10-12 09:52:22', 'active', '2026-10-12 09:52:22'),
(800, 814, 66, 29, '2026-10-12 09:52:44', 'active', '2026-10-12 09:52:44'),
(801, 815, 66, 29, '2026-10-12 09:54:40', 'active', '2026-10-12 09:54:40'),
(802, 816, 66, 29, '2026-10-12 09:55:10', 'active', '2026-10-12 09:55:10'),
(803, 817, 66, 29, '2026-10-12 09:55:36', 'active', '2026-10-12 09:55:36'),
(804, 818, 66, 29, '2026-10-12 09:56:00', 'active', '2026-10-12 09:56:00'),
(805, 819, 66, 29, '2026-10-12 09:57:01', 'active', '2026-10-12 09:57:01'),
(806, 820, 66, 29, '2026-10-12 09:58:08', 'active', '2026-10-12 09:58:08'),
(807, 821, 66, 29, '2026-10-12 09:58:39', 'active', '2026-10-12 09:58:39'),
(808, 822, 66, 29, '2026-10-12 09:59:23', 'active', '2026-10-12 09:59:23'),
(809, 823, 66, 29, '2026-10-12 10:00:42', 'active', '2026-10-12 10:00:42'),
(810, 824, 66, 29, '2026-10-12 10:00:59', 'active', '2026-10-12 10:00:59'),
(811, 825, 66, 29, '2026-10-12 10:01:27', 'active', '2026-10-12 10:01:27'),
(812, 826, 66, 29, '2026-10-12 10:03:10', 'active', '2026-10-12 10:03:10'),
(813, 827, 66, 29, '2026-10-12 10:04:58', 'active', '2026-10-12 10:04:58'),
(814, 828, 66, 29, '2026-10-12 10:05:00', 'active', '2026-10-12 10:05:00'),
(815, 829, 67, 29, '2026-10-12 10:30:18', 'active', '2026-10-12 10:30:18'),
(816, 830, 67, 29, '2026-10-12 10:30:22', 'active', '2026-10-12 10:30:22'),
(817, 831, 67, 29, '2026-10-12 10:31:41', 'active', '2026-10-12 10:31:41'),
(818, 832, 67, 29, '2026-10-12 10:33:33', 'active', '2026-10-12 10:33:33'),
(819, 833, 67, 29, '2026-10-12 10:33:55', 'active', '2026-10-12 10:33:55'),
(820, 834, 67, 29, '2026-10-12 10:34:40', 'active', '2026-10-12 10:34:40'),
(821, 835, 67, 29, '2026-10-12 10:35:40', 'active', '2026-10-12 10:35:40'),
(822, 836, 67, 29, '2026-10-12 10:36:37', 'active', '2026-10-12 10:36:37'),
(823, 837, 67, 29, '2026-10-12 10:37:12', 'active', '2026-10-12 10:37:12'),
(824, 838, 67, 29, '2026-10-12 10:37:18', 'active', '2026-10-12 10:37:18'),
(825, 839, 67, 29, '2026-10-12 10:39:42', 'active', '2026-10-12 10:39:42'),
(826, 840, 67, 29, '2026-10-12 10:40:09', 'active', '2026-10-12 10:40:09'),
(827, 841, 67, 29, '2026-10-12 10:40:17', 'active', '2026-10-12 10:40:17'),
(828, 842, 67, 29, '2026-10-12 10:40:32', 'active', '2026-10-12 10:40:32'),
(829, 843, 67, 29, '2026-10-12 10:42:08', 'active', '2026-10-12 10:42:08'),
(830, 844, 67, 29, '2026-10-12 10:42:58', 'active', '2026-10-12 10:42:58'),
(831, 845, 67, 29, '2026-10-12 10:43:08', 'active', '2026-10-12 10:43:08'),
(832, 846, 67, 29, '2026-10-12 10:44:56', 'active', '2026-10-12 10:44:56'),
(833, 847, 67, 29, '2026-10-12 10:45:27', 'active', '2026-10-12 10:45:27'),
(834, 848, 67, 29, '2026-10-12 10:45:49', 'active', '2026-10-12 10:45:49'),
(835, 849, 68, 29, '2026-10-12 10:48:47', 'active', '2026-10-12 10:48:47'),
(836, 850, 68, 29, '2026-10-12 10:49:27', 'active', '2026-10-12 10:49:27'),
(837, 851, 68, 29, '2026-10-12 10:50:12', 'active', '2026-10-12 10:50:12'),
(838, 852, 68, 29, '2026-10-12 10:51:07', 'active', '2026-10-12 10:51:07'),
(839, 853, 68, 29, '2026-10-12 10:51:10', 'active', '2026-10-12 10:51:10'),
(840, 854, 68, 29, '2026-10-12 10:53:06', 'active', '2026-10-12 10:53:06'),
(841, 855, 68, 29, '2026-10-12 10:53:13', 'active', '2026-10-12 10:53:13'),
(842, 856, 68, 29, '2026-10-12 10:53:29', 'active', '2026-10-12 10:53:29'),
(843, 857, 68, 29, '2026-10-12 10:54:57', 'active', '2026-10-12 10:54:57'),
(844, 858, 68, 29, '2026-10-12 10:55:44', 'active', '2026-10-12 10:55:44'),
(845, 859, 68, 29, '2026-10-12 10:56:27', 'active', '2026-10-12 10:56:27'),
(846, 860, 68, 29, '2026-10-12 10:57:08', 'active', '2026-10-12 10:57:08'),
(847, 861, 68, 29, '2026-10-12 10:57:50', 'active', '2026-10-12 10:57:50'),
(848, 862, 68, 29, '2026-10-12 10:58:46', 'active', '2026-10-12 10:58:46'),
(849, 863, 68, 29, '2026-10-12 10:59:43', 'active', '2026-10-12 10:59:43'),
(850, 864, 68, 29, '2026-10-12 11:00:13', 'active', '2026-10-12 11:00:13'),
(851, 865, 68, 29, '2026-10-12 11:00:23', 'active', '2026-10-12 11:00:23'),
(852, 866, 68, 29, '2026-10-12 11:03:08', 'active', '2026-10-12 11:03:08'),
(853, 867, 68, 29, '2026-10-12 11:03:25', 'active', '2026-10-12 11:03:25'),
(854, 868, 68, 29, '2026-10-12 11:03:45', 'active', '2026-10-12 11:03:45'),
(855, 869, 68, 29, '2026-10-12 11:03:56', 'active', '2026-10-12 11:03:56'),
(856, 870, 68, 29, '2026-10-12 11:07:35', 'active', '2026-10-12 11:07:35'),
(857, 871, 69, 29, '2026-10-12 11:10:59', 'active', '2026-10-12 11:10:59'),
(858, 872, 69, 29, '2026-10-12 11:11:02', 'active', '2026-10-12 11:11:02'),
(859, 873, 69, 29, '2026-10-12 11:12:14', 'active', '2026-10-12 11:12:14'),
(860, 874, 68, 29, '2026-10-12 11:12:14', 'active', '2026-10-12 11:12:14'),
(861, 875, 69, 29, '2026-10-12 11:14:58', 'active', '2026-10-12 11:14:58'),
(862, 876, 69, 29, '2026-10-12 11:15:04', 'active', '2026-10-12 11:15:04'),
(863, 877, 69, 29, '2026-10-12 11:15:26', 'active', '2026-10-12 11:15:26'),
(864, 878, 69, 29, '2026-10-12 11:16:19', 'active', '2026-10-12 11:16:19'),
(865, 879, 69, 29, '2026-10-12 11:18:20', 'active', '2026-10-12 11:18:20'),
(866, 880, 69, 29, '2026-10-12 11:18:28', 'active', '2026-10-12 11:18:28'),
(867, 881, 69, 29, '2026-10-12 11:20:02', 'active', '2026-10-12 11:20:02'),
(868, 882, 69, 29, '2026-10-12 11:20:04', 'active', '2026-10-12 11:20:04'),
(869, 883, 69, 29, '2026-10-12 11:21:45', 'active', '2026-10-12 11:21:45'),
(870, 884, 69, 29, '2026-10-12 11:22:20', 'active', '2026-10-12 11:22:20'),
(871, 885, 70, 29, '2026-10-12 11:27:25', 'active', '2026-10-12 11:27:25'),
(872, 886, 70, 29, '2026-10-12 11:28:17', 'active', '2026-10-12 11:28:17'),
(873, 887, 70, 29, '2026-10-12 11:28:43', 'active', '2026-10-12 11:28:43'),
(874, 888, 70, 29, '2026-10-12 11:29:15', 'active', '2026-10-12 11:29:15'),
(875, 889, 70, 29, '2026-10-12 11:29:43', 'active', '2026-10-12 11:29:43'),
(876, 890, 70, 29, '2026-10-12 11:31:25', 'active', '2026-10-12 11:31:25'),
(877, 891, 70, 29, '2026-10-12 11:32:16', 'active', '2026-10-12 11:32:16'),
(878, 892, 70, 29, '2026-10-12 11:32:16', 'active', '2026-10-12 11:32:16'),
(879, 893, 69, 29, '2026-10-12 11:32:58', 'active', '2026-10-12 11:32:58'),
(880, 894, 70, 29, '2026-10-12 11:34:19', 'active', '2026-10-12 11:34:19'),
(881, 895, 70, 29, '2026-10-12 11:35:35', 'active', '2026-10-12 11:35:35'),
(882, 896, 70, 29, '2026-10-12 11:36:27', 'active', '2026-10-12 11:36:27'),
(883, 897, 70, 29, '2026-10-12 11:37:07', 'active', '2026-10-12 11:37:07'),
(884, 898, 70, 29, '2026-10-12 11:38:18', 'active', '2026-10-12 11:38:18'),
(885, 899, 70, 29, '2026-10-12 11:38:41', 'active', '2026-10-12 11:38:41'),
(886, 900, 70, 29, '2026-10-12 11:40:38', 'active', '2026-10-12 11:40:38'),
(887, 901, 70, 29, '2026-10-12 11:40:56', 'active', '2026-10-12 11:40:56'),
(888, 902, 70, 29, '2026-10-12 11:42:31', 'active', '2026-10-12 11:42:31'),
(889, 903, 71, 29, '2026-10-12 11:49:13', 'active', '2026-10-12 11:49:13'),
(890, 904, 71, 29, '2026-10-12 11:51:27', 'active', '2026-10-12 11:51:27'),
(891, 905, 71, 29, '2026-10-12 11:51:34', 'active', '2026-10-12 11:51:34'),
(892, 906, 71, 29, '2026-10-12 11:53:14', 'active', '2026-10-12 11:53:14'),
(893, 907, 71, 29, '2026-10-12 11:54:56', 'active', '2026-10-12 11:54:56'),
(894, 908, 71, 29, '2026-10-12 11:55:16', 'active', '2026-10-12 11:55:16'),
(895, 909, 71, 29, '2026-10-12 11:55:53', 'active', '2026-10-12 11:55:53'),
(896, 910, 71, 29, '2026-10-12 11:57:50', 'active', '2026-10-12 11:57:50'),
(897, 911, 71, 29, '2026-10-12 11:58:16', 'active', '2026-10-12 11:58:16'),
(898, 912, 71, 29, '2026-10-12 11:58:38', 'active', '2026-10-12 11:58:38'),
(899, 913, 71, 29, '2026-10-12 11:58:41', 'active', '2026-10-12 11:58:41'),
(900, 914, 71, 29, '2026-10-12 12:01:29', 'active', '2026-10-12 12:01:29'),
(901, 915, 71, 29, '2026-10-12 12:03:28', 'active', '2026-10-12 12:03:28'),
(902, 916, 71, 29, '2026-10-12 12:04:47', 'active', '2026-10-12 12:04:47'),
(903, 917, 71, 29, '2026-10-12 12:07:24', 'active', '2026-10-12 12:07:24'),
(904, 918, 81, 29, '2026-10-12 12:09:14', 'active', '2026-10-12 12:09:14'),
(905, 919, 81, 29, '2026-10-12 12:10:17', 'active', '2026-10-12 12:10:17'),
(906, 920, 81, 29, '2026-10-12 12:10:35', 'active', '2026-10-12 12:10:35'),
(907, 921, 81, 29, '2026-10-12 12:11:19', 'active', '2026-10-12 12:11:19'),
(908, 922, 81, 29, '2026-10-12 12:12:11', 'active', '2026-10-12 12:12:11'),
(909, 923, 81, 29, '2026-10-12 12:13:06', 'active', '2026-10-12 12:13:06'),
(910, 924, 81, 29, '2026-10-12 12:14:40', 'active', '2026-10-12 12:14:40'),
(911, 925, 81, 29, '2026-10-12 12:15:17', 'active', '2026-10-12 12:15:17'),
(912, 926, 81, 29, '2026-10-12 12:15:32', 'active', '2026-10-12 12:15:32'),
(913, 927, 81, 29, '2026-10-12 12:19:33', 'active', '2026-10-12 12:19:33'),
(914, 928, 81, 29, '2026-10-12 12:20:22', 'active', '2026-10-12 12:20:22'),
(915, 929, 81, 29, '2026-10-12 12:20:46', 'active', '2026-10-12 12:20:46'),
(916, 930, 81, 29, '2026-10-12 12:21:21', 'active', '2026-10-12 12:21:21'),
(917, 931, 81, 29, '2026-10-12 12:21:45', 'active', '2026-10-12 12:21:45'),
(918, 932, 81, 29, '2026-10-12 12:23:14', 'active', '2026-10-12 12:23:14'),
(919, 933, 81, 29, '2026-10-12 12:24:00', 'active', '2026-10-12 12:24:00'),
(920, 934, 81, 29, '2026-10-12 12:25:14', 'active', '2026-10-12 12:25:14'),
(921, 935, 81, 29, '2026-10-12 12:25:19', 'active', '2026-10-12 12:25:19'),
(922, 936, 81, 29, '2026-10-12 12:27:26', 'active', '2026-10-12 12:27:26'),
(923, 937, 81, 29, '2026-10-12 12:27:35', 'active', '2026-10-12 12:27:35'),
(924, 938, 81, 29, '2026-10-12 12:29:26', 'active', '2026-10-12 12:29:26'),
(925, 939, 81, 29, '2026-10-12 12:29:38', 'active', '2026-10-12 12:29:38'),
(926, 940, 81, 29, '2026-10-12 12:30:22', 'active', '2026-10-12 12:30:22'),
(927, 941, 81, 29, '2026-10-12 12:30:42', 'active', '2026-10-12 12:30:42'),
(928, 942, 81, 29, '2026-10-12 12:33:10', 'active', '2026-10-12 12:33:10'),
(929, 943, 81, 29, '2026-10-12 12:34:46', 'active', '2026-10-12 12:34:46'),
(930, 944, 81, 29, '2026-10-12 12:34:54', 'active', '2026-10-12 12:34:54'),
(931, 945, 81, 29, '2026-10-12 12:37:01', 'active', '2026-10-12 12:37:01'),
(932, 946, 81, 29, '2026-10-12 12:37:31', 'active', '2026-10-12 12:37:31'),
(933, 947, 81, 29, '2026-10-12 12:38:04', 'active', '2026-10-12 12:38:04'),
(934, 948, 81, 29, '2026-10-12 12:38:15', 'active', '2026-10-12 12:38:15'),
(935, 949, 81, 29, '2026-10-12 12:39:36', 'active', '2026-10-12 12:39:36'),
(936, 950, 81, 29, '2026-10-12 12:41:04', 'active', '2026-10-12 12:41:04'),
(937, 951, 81, 29, '2026-10-12 12:41:51', 'active', '2026-10-12 12:41:51'),
(938, 952, 81, 29, '2026-10-12 12:42:27', 'active', '2026-10-12 12:42:27'),
(939, 953, 81, 29, '2026-10-12 12:44:00', 'active', '2026-10-12 12:44:00'),
(940, 954, 81, 29, '2026-10-12 12:44:55', 'active', '2026-10-12 12:44:55'),
(941, 955, 76, 29, '2026-10-12 12:47:55', 'active', '2026-10-12 12:47:55'),
(942, 956, 69, 29, '2026-10-13 10:22:12', 'active', '2026-10-13 10:22:12'),
(943, 957, 74, 29, '2026-10-13 13:08:25', 'active', '2026-10-13 13:08:25'),
(944, 958, 89, 29, '2026-10-22 10:41:59', 'active', '2026-10-22 10:41:59'),
(945, 959, 74, 29, '2026-10-22 10:47:24', 'active', '2026-10-22 10:47:24'),
(946, 960, 91, 29, '2026-10-22 10:52:13', 'active', '2026-10-22 10:52:13'),
(947, 961, 91, 29, '2026-10-22 10:54:47', 'active', '2026-10-22 10:54:47'),
(948, 962, 58, 29, '2026-10-22 11:10:04', 'active', '2026-10-22 11:10:04'),
(949, 963, 63, 29, '2026-10-22 11:12:48', 'active', '2026-10-22 11:12:48'),
(950, 964, 84, 29, '2026-10-22 12:06:11', 'active', '2026-10-22 12:06:11'),
(951, 965, 84, 29, '2026-10-22 12:10:32', 'active', '2026-10-22 12:10:32'),
(952, 966, 90, 29, '2026-10-22 13:02:18', 'active', '2026-10-22 13:02:18'),
(953, 967, 91, 29, '2026-10-22 13:26:36', 'active', '2026-10-22 13:26:36'),
(954, 968, 79, 29, '2026-10-23 15:25:12', 'active', '2026-10-23 15:25:12'),
(955, 969, 82, 29, '2026-10-23 15:29:19', 'active', '2026-10-23 15:29:19'),
(956, 970, 57, 29, '2026-10-23 15:33:12', 'active', '2026-10-23 15:33:12'),
(957, 971, 74, 29, '2026-10-23 15:37:06', 'active', '2026-10-23 15:37:06');

-- --------------------------------------------------------

--
-- Structure de la table `student_tb`
--

CREATE TABLE `student_tb` (
  `id` int(11) NOT NULL,
  `matricule` varchar(50) NOT NULL,
  `fname` varchar(100) NOT NULL,
  `lname` varchar(100) NOT NULL,
  `sname` varchar(100) NOT NULL,
  `pob` varchar(50) NOT NULL,
  `dob` varchar(20) NOT NULL,
  `sex` enum('M','F') NOT NULL,
  `phone` varchar(15) NOT NULL,
  `image` varchar(100) NOT NULL,
  `admission_year` int(10) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `father` varchar(255) DEFAULT NULL,
  `fatherprofession` varchar(255) DEFAULT NULL,
  `mother` varchar(255) DEFAULT NULL,
  `motherprofession` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `provschool` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `student_tb`
--

INSERT INTO `student_tb` (`id`, `matricule`, `fname`, `lname`, `sname`, `pob`, `dob`, `sex`, `phone`, `image`, `admission_year`, `created_at`, `father`, `fatherprofession`, `mother`, `motherprofession`, `address`, `provschool`) VALUES
(30, '202627001', 'AKONKWA ', 'MWENDANGA', 'LUCIEN', 'BUKAVU', '03/05/2009', 'M', '', 'student_6ac5f0f08501e4.83767210.jpg', 2026, '2026-10-07 09:12:48', 'MWENDANGA', 'Commerçant', 'NYOTA', 'Commerçante', 'Av. APENDEKI, Q. MAPENDO', 'Institut de Goma'),
(31, '202627002', 'ABIBA', 'NAKATE', 'ABIGAËL', 'GOMA', '12/03/2009', 'F', '+243995895545', 'student_6ac5f1e1eedfd3.01979479.png', 2026, '2026-10-07 09:16:49', 'ISSA', 'Commerçant', 'DESANGE', 'Infirmière', 'av. KABEGA, Q. KASIKA', 'Institut de Goma'),
(32, '202627003', 'ACHIZA ', 'MWENZE', 'NATHALIE', 'GOMA', '30/06/2010', 'F', '+243994120913', 'student_6ac5f2a799b8e6.83594595.png', 2026, '2026-10-07 09:20:07', 'MWENZE', 'ENSEIGNANT', 'MANGAZA', 'Couturière', 'av. MUHAVURA, Q. KASIKA', 'Institut de Goma'),
(33, '202627004', 'AMANI ', 'BONANE', 'KETHIA', 'KIBUMBA', '30/09/2011', 'F', '+243970075520', 'student_6ac5f35f4dbb85.18931226.png', 2026, '2026-10-07 09:23:11', 'BONANE', 'Commerçant', 'MWAMINI', 'COUTURIERE', 'AV. BITWAYIKI, Q. MAJENGO', 'Institut de Goma'),
(34, '202627005', 'ATOSHA', 'SONGA', 'NATHALIE', 'GOMA', '03/09/2009', 'F', '+243993953051', 'student_6ac5f46a072688.36819144.png', 2026, '2026-10-07 09:27:38', 'SONGA', 'SANS EMPLOI', 'ZIRIRANE', 'Commerçante', 'AV. NTOTO, Q. MABANGA-SUD', 'Institut de Goma'),
(35, '202627006', 'AWEZAYE', 'BYAMUNGU', 'JUSTINE', 'GOMA', '17/01/2009', 'F', '+243978340362', 'student_6ac5f581f25330.18652253.png', 2026, '2026-10-07 09:32:17', 'BYAMUNGU', 'Commerçant', 'BAHATI', 'Commerçante', 'AV. BUGAMBA2, Q. NDOSHO', 'Institut de Goma'),
(36, '202627007', 'BACHU', 'MIRINDI', 'CECILE', 'GOMA', '01/12/2009', 'F', '', 'student_6ac5f6413150f5.05174687.png', 2026, '2026-10-07 09:35:29', 'BACHU', 'SANS EMPLOI', 'MAPENDO', 'Commerçante', 'AV. KABARE, Q. MURARA', 'Institut de Goma'),
(37, '202627008', 'BAHATI', 'BAHAVU', 'OLIVIER', 'GOMA', '27/03/2007', 'M', '+243832145194', 'student_6ac5f6f12cea32.97701783.jpg', 2026, '2026-10-07 09:38:25', 'MAKASI', 'LIBERALE', 'SIFA', 'DIRECTRICE D\'ECOLE PRIMAIRE', 'AV. LA FRONTIERE, Q. KATINDO', 'Institut de Goma'),
(38, '202627009', 'BAHATI', 'NABUHESI', 'EDISON', 'GOMA', '30/10/2006', 'M', '+243997097596', 'student_6ac5f7b06478a9.75067035.jpg', 2026, '2026-10-07 09:41:36', 'KAPAYA', 'Commerçant', 'JEANINE', 'LIBERALE', 'AV. KIRAMBO, Q. MAPENDO', 'Institut de Goma'),
(39, '202627010', 'BARAKA', 'BUSHIBULA', 'EMMANUEL', 'GOMA', '28/11/2010', 'M', '+243977338015', 'student_6ac5fc0a958a73.26319591.jpg', 2026, '2026-10-07 10:00:10', 'BAHAVU', 'ENSEIGNANT', 'CIZUNGU', 'Commerçante', 'AV. NDOWE, Q. KATOY', 'Institut de Goma'),
(40, '202627011', 'BINJA', 'ZIHALIRWA', 'FLORENCE', 'BUKAVU', '12/12/2009', 'F', '+243994795811', 'student_6ac5fce40a9866.86644831.png', 2026, '2026-10-07 10:03:48', 'ZIHALIRWA', 'LIBERALE', 'MAPENDO', 'Commerçante', 'AV. BUKONDE, Q. KATOY', 'INSTITUT NURU/UVIRA'),
(41, '202627012', 'AMINA', 'BANGA', 'DORCAS', 'GOMA', '08/02/2009', 'F', '+243971514555', 'student_6ac5fdc8924a28.49447777.png', 2026, '2026-10-07 10:07:36', 'BANGA', 'MILITAIRE', 'SERENGE', 'SANS EMPLOI', 'AV. BUTEMBO, Q. KAHEMBE', 'Institut de Goma'),
(42, '202627013', 'BORA', 'BYAMUNGU', 'LOUANGE', 'BUKAVU', '05/05/2008', 'F', '+243973352464', 'student_6ac5fe8599c253.17090340.png', 2026, '2026-10-07 10:10:45', 'BYAMUNGU', 'Commerçant', 'KABUO', 'Commerçante', 'Q. VIRUNGA', 'Institut de Goma'),
(43, '202627014', 'BOTEMA', 'PEMBE', 'LILIANE', 'GOMA', '10/07/2010', 'F', '+243995795011', 'student_6ac5ff0dc39549.32225549.png', 2026, '2026-10-07 10:13:01', 'LISEKO', 'ENSEIGNANT', 'SIFA', 'Commerçante', 'Q. KAHEMBE', 'Institut de Goma'),
(44, '202627015', 'BWENGE', 'BALUZI', 'ETHAN', 'GOMA', '14/03/2011', 'M', '+243997697479', 'student_6ac601437c6a73.86012335.jpg', 2026, '2026-10-07 10:22:27', 'BALUZI', 'FONCTIONNAIRE', 'BARHUNZI', 'FONCTIONNAIRE/OCC', 'AV. MASISI', 'Q. KATINDO'),
(45, '202627016', 'CIKURU', 'ZIHIMIRWE', 'ELVINE', 'BUKAVU', '16/11/2009', 'F', '+243892690859', 'student_6ac601e9bbefa7.27608242.png', 2026, '2026-10-07 10:25:13', 'ZIHIMIRWE', 'MACHINISTE', 'FURAHA', 'MENAGERE', 'Q. OFFICE2', 'COLLEGE ADORA'),
(46, '202627017', 'DANIELI', 'LUKONGE', 'TRESOR', 'GOMA', '05/10/2009', 'M', '+243997992137', 'student_6ac6027fab9fb6.12710468.jpg', 2026, '2026-10-07 10:27:43', 'BAHATI', 'AGENT DGRNK', 'NZELE', 'Couturière', 'AV. UVIRA, Q. OFFICE2', 'Institut de Goma'),
(47, '202627018', 'FEZA', 'NYAMPINGA', 'JULIA', 'GOMA', '13/09/2009', 'F', '+243997771536', 'student_6ac6031797bee0.57090855.png', 2026, '2026-10-07 10:30:15', 'BARIKURE', 'AGENT REGIDESO', 'KAVIRA', 'AGRICULTRICE', 'AV. SALONGO2, Q. MABANGA-NORD', 'Institut de Goma'),
(48, '202627019', 'FURAHA', 'MULIRO', 'KETSIA', 'GOMA', '12/12/2008', 'F', '+243977251664', 'student_6ac603b325b4f2.08802529.png', 2026, '2026-10-07 10:32:51', 'MULIRO', 'AGENT SNEL', 'FAIDA ', 'Commerçante', 'AV. TSHELA, Q. MURARA', 'Institut de Goma'),
(49, '202627020', 'IZANEZA', 'SAMVURA', 'AISHA', 'GOMA', '25/02/2010', 'F', '+243973989400', 'student_6ac605a5b54348.36198219.png', 2026, '2026-10-07 10:41:09', 'SAMVURA', 'ENSEIGNANT', 'LOUISE', 'ENSEIGNANTE', 'Q. NYABUSHONGO', 'Institut de Goma'),
(50, '202627021', 'KAHINDO ', 'KATOTO', 'ROSALIE', 'GOMA', '26/02/2010', 'F', '+243997167175', 'student_6ac6064192b6f7.41179853.png', 2026, '2026-10-07 10:43:45', 'KATOTO', 'LIBERALE', 'CHANTAL', 'Commerçante', 'AV. MUHAVURA, Q. KATOY ', 'Institut de Goma'),
(51, '202627022', 'KAHINDO', 'KIGHOMBWE', 'CHEKINAH', 'BUTEMBO', '02/03/2009', 'F', '+243994891826', 'student_6ac6070125ed61.42627450.png', 2026, '2026-10-07 10:46:57', 'MUMBERE', 'Commerçant', 'VAKE LYDIA', 'Commerçante', 'Q. OFFICE', 'INSTITUT MONSEIGNEUR GRISON'),
(52, '202627023', 'KATINDI', 'NGOY', 'REBECCA', 'GOMA', '17/05/2010', 'F', '+243990335091', 'student_6ac6084a07a380.30902474.png', 2026, '2026-10-07 10:52:26', 'KATINDI', 'CAPITAINE BATEAU AKONKWA', 'AKAKE MADO', 'AGENT RVA', 'AV. BUHIMBA, Q. VIRUNGA', 'INSTITUT MAJENGO'),
(53, '202627024', 'KATUNGU', 'NGELEPE', 'GLODIE', 'GOMA', '03/05/2008', 'F', '+243993171800', 'student_6ac608d71dbe66.32572547.png', 2026, '2026-10-07 10:54:47', 'KATEMBO', 'Commerçant', 'KAHAMBU', 'Commerçante', 'AV. KIHIRA, Q. KAHEMBE', 'Institut de Goma'),
(54, '202627025', 'LIKOSO', 'ASSUMANI', 'MARTIN', 'KISANGANI', '04/08/2008', 'M', '+243970049868', 'student_6ac6097ce49208.70772622.jpg', 2026, '2026-10-07 10:57:32', 'ASSUMANI', 'SANS EMPLOI', 'BIBISHE', 'MENAGERE', 'AV. MUKOSASENGE, Q. MURARA', 'Institut de Goma'),
(55, '202627026', 'LUANDA', 'KASOLE', 'JOSCARE', 'GOMA', '12/11/2009', 'M', '+243979515545', 'student_6ac60a00a564a1.07149064.jpg', 2026, '2026-10-07 10:59:44', 'NDAKOLA', 'Commerçant', 'BAUMA', 'MENAGERE', 'AV. MULAMBA, Q. VIRUNGA', 'INSTITUT MORIA'),
(56, '202627027', 'MAOMBI', 'BAKIZA', 'WINNY', 'BENI', '10/06/2011', 'F', '+243993814724', 'student_6ac60a99dd17f4.71263064.png', 2026, '2026-10-07 11:02:17', 'MAPENDO', 'Commerçant', 'JEVERINA', 'Commerçante', 'Q. KATINDO', 'Institut de Goma'),
(57, '202627028', 'MAPENDO', 'MWAKA', 'AIMERANCE', 'BUKAVU', '22/12/2007', 'F', '+243994971050', 'student_6ac60b4c235118.02699573.png', 2026, '2026-10-07 11:05:16', 'TOMBO', 'LIBERALE', 'FURAHA', 'Couturière', 'AV. KINSHASA, Q. MABANGA-SUD', 'Institut de Goma'),
(58, '202627029', 'MASIKA', 'KALENGYA', 'GLORIA', 'GOMA', '21/01/2009', 'F', '+243998867139', 'student_6ac60bd21e2c09.78537469.png', 2026, '2026-10-07 11:07:30', 'KAMBALE', 'Commerçant', 'KAVIRA', 'Commerçante', 'AV. SALONGO, Q. MABANGA-SUD', 'Institut de Goma'),
(59, '202627030', 'MIFURUMBU', 'UWAMUNGU', 'THOMAS', 'GOMA', '27/10/2007', 'M', '+243998932830', 'student_6ac61319c84ad3.39823425.jpg', 2026, '2026-10-07 11:38:33', 'MIFURUMBO', 'ENSEIGNANT', 'MIKEKEMO', 'ENSEIGNANTE', 'AV. NYAKAGOZI, Q. BUJOVU', 'Institut de Goma'),
(60, '202627031', 'MPOY', 'KABANGU', 'JAPHET', 'BUKAVU', '08/03/2010', 'M', '+243970007139', 'student_6ac6139a44a912.25700545.jpg', 2026, '2026-10-07 11:40:42', 'KADIMA', 'SANS EMPLOI', 'BAHATI', 'MENAGERE', 'AV. VITWAYIKI, Q. MABANGA', 'Institut de Goma'),
(61, '202627032', 'MBUSA', 'KALIMWABENE', 'GRADY', 'GOMA', '20/02/2010', 'M', '+243994143671', 'student_6ac614328e2ef7.68066215.jpg', 2026, '2026-10-07 11:43:14', 'KALIMWABENE', 'LIBERALE', 'KAHINDO', 'MENAGERE', 'AV. OSSO2, Q. MABANGA-NORD', 'Institut de Goma'),
(62, '202627033', 'MUISA', 'NKANGO', 'CHRISTOPHE', 'GOMA', '10/09/2010', 'M', '+243991755786', 'student_6ac6152cef6158.12493330.jpg', 2026, '2026-10-07 11:47:24', 'MUISA', 'SG KARISIMBI2', 'WETEWABO', 'Infirmière', 'AV. LUSULI, Q. NDOSHO', 'Institut de Goma'),
(63, '202627034', 'MUKONKOLE', 'LABUTU', 'DANIELLA', 'GOMA', '05/12/2009', 'F', '+243973541421', 'student_6ac615bcc95648.12494913.png', 2026, '2026-10-07 11:49:48', 'LABUTU', 'MILITAIRE', 'NGALULA', 'MENAGERE', 'AV. LUMUMBA, Q. MURARA', 'C.S LA GRACE'),
(64, '202627035', 'MWAMINI', 'AKILI', 'GLORIA', 'GOMA', '25/02/2010', 'F', '+243995493646', 'student_6ac61652387b03.86493189.png', 2026, '2026-10-07 11:52:18', 'AKILIMALI', 'Commerçant', 'ZABARI', 'Commerçante', 'AV. MUGARA, Q. MAJENGO', 'Institut de Goma'),
(65, '202627036', 'MWIZA', 'KABEYA', 'LANDRINE', 'GOMA', '05/03/2010', 'F', '+243990438040', 'student_6ac617069b3a99.33293148.png', 2026, '2026-10-07 11:55:18', 'KABEYA', 'AGENT ONG UNICEF', 'POLISE', 'Commerçante', 'AV.BWEREMANA, Q. MAPENDO', 'Institut de Goma'),
(66, '202627037', 'NDAHONDI', 'NGWASI', 'CHRISTIVIE', 'GOMA', '06/02/2011', 'F', '', 'student_6ac617bf0f0586.40734374.png', 2026, '2026-10-07 11:58:23', 'NGWASI', 'Commerçant', 'MAGAYANE', 'MENAGERE', 'AV. MAHINDULE, Q. MAJENGO', 'Institut de Goma'),
(67, '202627038', 'PALUKU', 'LUSASA', 'PRINCE', 'LUBUMBASHI', '19/04/2011', 'M', '+243995360366', 'student_6ac6189e14fab1.11780409.jpg', 2026, '2026-10-07 12:02:06', 'PALUKU', 'DECLARANT EN DOUANE', 'WALUMONA', 'Commerçante', 'AV. MULAMBA, Q. VIRUNGA', 'C.S MAMA SOPHIE HIMBI'),
(68, '202627039', 'PATILANI', 'LOLIYA', 'GHISLAINE', 'DUNGU', '03/09/2009', 'F', '+243910107576', 'student_6ac619b3a65f40.06183484.png', 2026, '2026-10-07 12:06:43', 'BABE', 'LIBERALE', 'MINISALE', 'Commerçante', 'AV. UMOJA, Q. KATOY', 'Institut de Goma'),
(69, '202627040', 'REHEMA', 'UWEMEYE', 'CHARITE', 'KIKUKU', '16/10/2009', 'F', '+243974281150', 'student_6ac61a942b5797.38961836.png', 2026, '2026-10-07 12:10:28', 'TUMAINI', 'Commerçant', 'MWAMINI', 'MENAGERE', 'VILLAGE RUKOKO', 'Institut de Goma'),
(70, '202627041', 'RIZIKI', 'CHINIGA', 'ELISABETH', 'GOMA', '24/04/2008', 'F', '', 'student_6ac61be3453344.64760739.png', 2026, '2026-10-07 12:16:03', 'BADERAH', 'LIBERALE', 'TINA', 'MENAGERE', 'AV. KITO, Q. NDOSHO', 'Institut de Goma'),
(71, '202627042', 'SADIKI', 'FURAHA', 'AURELIE', 'GOMA', '03/06/2010', 'F', '+243999854699', 'student_6ac61caacffd64.88852236.png', 2026, '2026-10-07 12:19:22', 'SADIKI', 'Commerçant', 'ANITA', 'Commerçante', 'AV. MUTAKATO, Q. MABANGA-SUD', 'Institut de Goma'),
(72, '202627043', 'SAFARI', 'MABOKO', 'JONAS', 'GOMA', '21/04/2008', 'M', '', 'student_6ac61d69d3e405.03539774.jpg', 2026, '2026-10-07 12:22:33', 'BYAMUNGU', 'Commerçant', 'NGONGO', 'MENAGERE', 'Q. KATINDO', 'Institut de Goma'),
(73, '202627044', 'SEMPABUKA', 'MUGISHA', 'JEPHTE', 'GOMA', '15/12/2007', 'M', '+243851370045', 'student_6ac61e2dd755f6.18428439.jpg', 2026, '2026-10-07 12:25:49', 'MIGISHA', 'AGENT REGIDESO', 'OMBENI', 'Commerçante', 'AV. MBAYIKI, Q. BUJOVU', 'Institut de Goma'),
(74, '202627045', 'SIFA', 'GATASHA', 'GENTILLE', 'BUNAGANA', '27/09/2009', 'F', '+243977841857', 'student_6ac61eee4423d6.77801776.png', 2026, '2026-10-07 12:29:02', 'GATASGA', 'SANS EMPLOI', 'FURAHA', 'AGRICULTRICE', 'Q. KATINDO', 'Institut de Goma'),
(75, '202627046', 'TCHOMBA', 'DJUMA', 'ARIETTE', 'PUNIA', '21/08/2009', 'F', '+243981903410', 'student_6ac61ffad0e557.23598779.png', 2026, '2026-10-07 12:33:30', 'DJUMA', 'Commerçant', 'OWANGA', 'Commerçante', 'AV. DU LAC, Q. KATINDO', 'Institut de Goma'),
(76, '202627047', 'UWASE', 'KABERA', 'GAEL', 'GOMA', '20/08/2010', 'F', '+243972610338', 'student_6ac620e60237d2.74102801.png', 2026, '2026-10-07 12:37:26', 'KABERA', 'COUTURIER', 'BONDELE', 'Commerçante', 'AV. KISANGANI, Q. MAPENDO', 'Institut de Goma'),
(77, '202627048', 'UWEZO', 'NSENGA', 'TITHE', 'BUNAGANA', '29/07/2010', 'M', '+243975455324', 'student_6ac6217d44d571.73389374.jpg', 2026, '2026-10-07 12:39:57', 'NSENGA', 'DECLARANT EN DOUANE', 'AKISA', 'Commerçante', 'Q. BUJOVU', 'Institut de Goma'),
(78, '202627049', 'WAMBANA', 'BURABA', 'GUELORD', 'GOMA', '12/10/2008', 'M', '+243972435647', 'student_6ac6221bb26071.39779526.jpg', 2026, '2026-10-07 12:42:35', 'WAMBANA', 'DECLARANT EN DOUANE', 'KILOLO', 'Commerçante', 'Q. MABANGA-NORD', 'Institut de Goma'),
(79, '202627050', 'AISHA', 'MUNGA', 'AGNES', 'GOMA', '15/08/2009', 'F', '+243995863439', 'student_6ac6255725e2c2.95177111.png', 2026, '2026-10-07 12:56:23', 'DJAFARI', 'LIBERALE', 'KABUO', 'Commerçante', 'Q. LE VOLCAN', 'Institut de Goma'),
(80, '202627051', 'AKONKWA', 'MUGISHA', 'BEN', 'GOMA', '26/11/2007', 'M', '', 'student_6ac6263808b4e4.80368059.jpg', 2026, '2026-10-07 13:00:08', 'MIGISHA', 'ENSEIGNANT ESU', 'SIFA', 'Commerçante', 'AV. MBAYIKI, Q. BUJOVU', 'Institut de Goma'),
(81, '202627052', 'ANANE', 'TUSSI', 'SYLVAIN', 'GOMA', '13/02/2007', 'M', '+243991356020', 'student_6ac6275c48d151.90523269.jpg', 2026, '2026-10-07 13:05:00', 'TUSSI', 'FONCTIONNAIRE', 'BANGWERE', 'AGRICULTRICE', 'AV. BUGITI, Q. MAJENGO', 'Institut de Goma'),
(82, '202627053', 'ANDEMA', 'TANGO', 'LYSA', 'GOMA', '27/02/2008', 'F', '+243993130340', 'student_6ac627dad2fab0.15596530.png', 2026, '2026-10-07 13:07:06', 'TANGO', 'AGENT DGI', 'AGNES', 'Commerçante', 'AV. MUSE, Q.HIMBI', 'Institut de Goma'),
(83, '202627054', 'ASIFIWE', 'GASANA', 'AIMERANCE', 'MUSHAKI', '25/08/2008', 'F', '+243993374978', 'student_6ac62855c95899.34239655.png', 2026, '2026-10-07 13:09:09', 'GASANA', 'Commerçant', 'ALPHONSINE', 'Commerçante', 'Q. LE VOLCAN', 'Institut de Goma'),
(84, '202627055', 'BALUME', 'BYAMUNGU', 'GEDEON', 'MONVU', '02/01/2010', 'M', '+243996965835', 'student_6ac6291f6d08a7.00303390.jpg', 2026, '2026-10-07 13:12:31', 'BYAMUNGU', 'Commerçant', 'CIMANA', 'Commerçante', 'Q. KIZIBA2', 'Institut de Goma'),
(85, '202627056', 'BASHAGALUKE', 'BANYWESIZE', 'JOSUE', 'BUKAVU', '26/11/2007', 'M', '+243971871592', 'student_6ac629e3ce2a45.19636900.jpg', 2026, '2026-10-07 13:15:47', 'BAGUMA', 'Commerçant', 'NYAKASANE', 'Commerçante', 'AV. DE GOMA, Q. HIMBI', 'Institut de Goma'),
(86, '202627057', 'BASHONGA', 'RUVUZO', 'GEORGES', 'GOMA', '09/09/2008', 'M', '+243990370538', 'student_6ac62a5cdc3915.86059651.jpg', 2026, '2026-10-07 13:17:48', 'BASHONGA', 'SANS EMPLOI', 'FURAHA', 'Commerçante', 'AV. MUTAKATO, Q. MABANGA-SUD', 'Institut de Goma'),
(87, '202627058', 'BISIMWA', 'NDEKO', 'WILLIAM', 'BUKAVU', '26/11/2009', 'M', '+243971038356', 'student_6ac62adec46ff1.77720941.jpg', 2026, '2026-10-07 13:19:58', 'BISIMWA', 'FONCTIONNAIRE', 'KATADILO', 'Commerçante', 'Q. MURARA', 'Institut de Goma'),
(88, '202627059', 'FURAHA', 'BWANAMPONGO', 'NICOLE', 'GOMA', '06/12/2008', 'F', '+243973311456', 'student_6ac62bebe86da0.12348776.png', 2026, '2026-10-07 13:24:27', 'BWANAMPONGO', 'HUMANITAIRE', 'PASCASIE', 'Commerçante', 'AV. MUTONGO, Q. MABANGA-SUD', 'Institut de Goma'),
(89, '202627060', 'FURAHA', 'MUGABO', 'LYDIE', 'GOMA', '07/09/2010', 'F', '+243974174789', 'student_6ac62c93853930.33092938.png', 2026, '2026-10-07 13:27:15', 'MUZIGO', 'ENTREPRENEUR', 'BAHATI', 'Commerçante', 'AV. NYAMULAGIRA, Q. MURARA', 'Institut de Goma'),
(90, '202627061', 'IRENGE', 'BIRHASHWIRWA', 'DAVID', 'GOMA', '10/01/2010', 'M', '+243994292461', 'student_6ac62d224dbf98.45991866.jpg', 2026, '2026-10-07 13:29:38', 'BIRHASHWIRWA', 'ENSEIGNANT', 'NSIMIRE', 'MENAGERE', 'AV. KATOY, Q. KASIKA', 'Institut de Goma'),
(91, '202627062', 'IYAHAYE', 'KAVUTSE', 'NOELLA', 'GOMA', '18/12/2009', 'F', '+243972910137', 'student_6ac62dd31cc719.82468924.png', 2026, '2026-10-07 13:32:35', 'KAVUTSE', 'HOTELIER', 'MUHAWE', 'Commerçante', 'GISENYI/RWANDA', 'Institut de Goma'),
(92, '202627063', 'KALALA', 'NZEBA', 'EXAUCE', 'GOMA', '22/02/2009', 'M', '+243976510413', 'student_6ac62e792daf76.55305981.jpg', 2026, '2026-10-07 13:35:21', 'BAOTO', 'LIBERALE', 'KALALA', 'Commerçante', 'AV. BUNIA, Q. MURARA', 'Institut de Goma'),
(93, '202627064', 'KAMBALE', 'BAZUNGU', 'KEVIN', 'GOMA', '26/11/2008', 'M', '+243994067192', 'student_6ac62f087338d5.47482565.jpg', 2026, '2026-10-07 13:37:44', 'MUHINDO', 'AGENT RVA', 'REBECCA', 'Commerçante', 'AV. NTONTO, Q. MABANGA-NORD', 'Institut de Goma'),
(94, '202627065', 'KAMULUME', 'LWENGA', 'CHRINOVIC', 'KASONGO', '15/03/2010', 'M', '+243974230849', 'student_6ac62fed3f09a0.14445218.jpg', 2026, '2026-10-07 13:41:33', 'KAMULUME', 'AVOCAT', 'PAYPAY', 'Commerçante', 'AV. MUTAKATO, Q. MABANGA-SUD', 'Institut de Goma'),
(95, '202627066', 'KASEREKA', 'BINIKERE', 'MICHEL', 'GOMA', '04/04/2009', 'M', '+243997723121', 'student_6ac63078922715.48055132.jpg', 2026, '2026-10-07 13:43:52', 'MUMBERE', 'Commerçant', 'KABUO', 'Commerçante', 'AV. BUGITI, Q. MAJENGO', 'Institut de Goma'),
(96, '202627067', 'KASEREKA', 'ISEMISINGI', 'MICHEL', 'GOMA', '19/05/2009', 'M', '+243971242432', 'student_6ac6312d7590e1.06468680.jpg', 2026, '2026-10-07 13:46:53', 'KABUYAYA', 'AGENT DE L\'ANR', 'MWASIMUKE', 'EVANGELISTE', 'AV. MUZINDUSI, Q. VIRUNGA', 'Institut de Goma'),
(97, '202627068', 'LUMOO', 'MAFUNGO', 'ROMAIN', 'GOMA', '28/02/2007', 'M', '+243986426729', 'student_6ac631bd80bef9.00605636.jpg', 2026, '2026-10-07 13:49:17', 'MWAKA', 'FONCTIONNAIRE', 'RIZIKI', 'Commerçante', 'AV. BITWAYIKI, Q. MAJENGO', 'Institut de Goma'),
(98, '202627069', 'MIRIMO', 'MUHINDO', 'JORDAN', 'GOMA', '06/02/2007', 'M', '+243991280684', 'student_6ac632493ad906.36105254.jpg', 2026, '2026-10-07 13:51:37', 'MIRIMO', 'Commerçant', 'FEZA', 'MENAGERE', 'AV. LA FRONTIERE, Q. KATINDO', 'Institut de Goma'),
(99, '202627070', 'MONGA', 'BIN KALIMBA', 'ROGER', 'GOMA', '23/07/2009', 'M', '+243993681330', 'student_6ac632c5f2da09.98722005.jpg', 2026, '2026-10-07 13:53:41', 'MONGA', 'JOURNALISTE', 'MANGAZA', 'Commerçante', 'AV. LOWA, Q. MABANGA-SUD', 'Institut de Goma'),
(100, '202627071', 'MWATI ', 'MBULA', 'DANIEL', 'GOMA', '06/01/2007', 'M', '+243995681984', 'student_6ac633461206a8.59709877.jpg', 2026, '2026-10-07 13:55:50', 'MWENYI', 'MENUISIER', 'RIZIKI', 'Commerçante', 'AV. MUTONGO, Q. MABANGA-SUD', 'Institut de Goma'),
(101, '202627072', 'NGONGO', 'MAHAMUDI', 'EXAUCE', 'GOMA', '03/08/2007', 'M', '+243997851197', 'student_6ac633c7ba39a2.34138911.jpg', 2026, '2026-10-07 13:57:59', 'AMISI', 'Commerçant', 'KABUO', 'Commerçante', 'Q. KATINDO', 'Institut de Goma'),
(102, '202627073', 'NTYO', 'KATULA', 'LUNE', 'BUKAVU', '02/04/2009', 'F', '+243974983622', 'student_6ac6348add8e13.77242582.png', 2026, '2026-10-07 14:01:14', 'KATULA', 'MEDECIN', 'BAHAYA', 'DECLARANTE EN DOUANE', 'AV. KABARE, Q. MURARA', 'Institut de Goma'),
(103, '202627074', 'NYOTA', 'BISIMWA', 'ESTHER', 'GOMA', '24/09/2009', 'F', '+243994132029', 'student_6ac6353e0835b0.39075557.png', 2026, '2026-10-07 14:04:14', 'BISIMWA', 'CAMBUSTE', 'CIZUNGU', 'Commerçante', 'AV. MASISI, Q. KATINDO', 'Institut de Goma'),
(104, '202627075', 'AJABU ', 'BITWAYIKI', 'EZECHIEL', 'GOMA', '04/01/2011', 'M', '+243977484462', 'student_6ac636740f5f97.89253378.jpg', 2026, '2026-10-07 14:09:24', 'BITWAYIKI', 'SANS EMPLOI', 'FURAHA', 'Commerçante', 'AV. OPTIGO, Q. MAJENGO', 'Institut de Goma'),
(105, '202627076', 'AMANI', 'BAKUNGU', 'GRADY', 'GOMA', '15/10/2011', 'M', '+243978925787', 'student_6ac636f2680b03.52186202.jpg', 2026, '2026-10-07 14:11:30', 'BAKUNGU', 'Commerçant', 'UWIMANA', 'Commerçante', 'Q. MABANGA-SUD', 'Institut de Goma'),
(106, '202627077', 'ASANTE', 'MPAGAZE', 'ALPHONSINE', 'GOMA', '30/08/2011', 'F', '+243996608486', 'student_6ac637c057de52.91196488.png', 2026, '2026-10-07 14:14:56', 'MPAGAZE', 'SANS EMPLOI', 'BAZIRAKE', 'DIRECTRICE EPAIGO', 'AV. SALAMA, Q. NDOSHO', 'Institut de Goma'),
(107, '202627078', 'BELINDA', 'TUNANI', 'ORNELLA', 'RUTSHURU', '18/01/2010', 'F', '+243990721687', 'student_6ac638a7437ed4.37675700.png', 2026, '2026-10-07 14:18:47', 'TUNANI', 'SANS EMPLOI', 'JEANNETTE', 'SANS EMPLOI', 'AV. MASISI, Q. KATINDO', 'INSTITUT RUTSHURU'),
(108, '202627079', 'FARIJI', 'KAMANYULA', 'PASCALINE', 'GOMA', '20/04/2013', 'F', '', 'student_6ac63948b465e6.62978104.png', 2026, '2026-10-07 14:21:28', 'BASINYIZE', 'Commerçant', 'IMANI', 'Commerçante', 'AV. BUKAMA, Q. KYESHERO', 'C.S LA CONVIVANCE'),
(109, '202627080', 'IRAKIZA', 'KAZADI', 'MELANIE', 'KIWANJA', '01/05/2012', 'F', '+243977484716', 'student_6ac63a5bb58c51.17736347.png', 2026, '2026-10-07 14:26:03', 'KAZADI', 'Commerçant', 'UWINEZA', 'Commerçante', 'Q. MAJENGO', 'C.S SAINTE CHRETIENNE'),
(110, '202627081', 'KABABA', 'MURUTSI', 'VICTOR', 'GOMA', '01/11/2009', 'M', '+243993088400', 'student_6ac63b5cd81004.86672242.jpg', 2026, '2026-10-07 14:30:20', 'BAHATI', 'FOOTBALEUR', 'FATUMA', 'LIBERALE', 'AV. NDALAGA, Q. MABANGA-SUD', 'Institut de Goma'),
(111, '202627082', 'KAHINDO', 'KIKALA', 'BLANDINE', 'BUTEMBO', '17/05/2010', 'F', '+243990110236', 'student_6ac63c2a8a9a68.38859030.png', 2026, '2026-10-07 14:33:46', 'BUTROS', 'LIBERALE', 'KAVUGHO', 'Commerçante', 'AV. MUSHUNGANYA, Q. MABANGA-SUD', 'Institut de Goma'),
(112, '202627083', 'KAHINDO ', 'MUBUYA', 'SARAH', 'GOMA', '20/03/2012', 'F', '', 'student_6ac63cce64da63.90656179.png', 2026, '2026-10-07 14:36:30', 'MUHINDO', 'MEDECIN', 'HANGI', 'Couturière', 'AV. BUNIA, Q. MURARA', 'Institut de Goma'),
(113, '202627084', 'KAKULE', 'MASUA', 'JOACHIM', 'GOMA', '02/11/2012', 'M', '+243992991351', 'student_6ac63dd7413fb8.70303775.jpg', 2026, '2026-10-07 14:40:55', 'KABUYAYA', 'ENSEIGNANT', 'KAVIRA', 'COMISSIONNAIRE', 'AV. MIHAKANO, Q. KYESHERO', 'Institut de Goma'),
(114, '202627085', 'KAZEMBE', 'EFOKO', 'ISAAC', 'MANIEMA', '25/10/2010', 'M', '+243810093459', 'student_6ac63e722d94c8.73051409.jpg', 2026, '2026-10-07 14:43:30', 'KAZEMBE', 'SANS EMPLOI', 'MAKABA', 'MENAGERE', 'AV. OSSO, Q. MABANGA-NORD', 'Institut de Goma'),
(115, '202627086', 'KUJIRAKWINJA', 'BAHIGA', 'AARON', 'GOMA', '04/09/2011', 'M', '+243993196023', 'student_6ac63f562da950.27052610.jpg', 2026, '2026-10-07 14:47:18', 'BAHIGA', 'PASTEUR', 'BAHATI', 'Commerçante', 'Q. KASIKA', 'INSTITUT ISIDORE BAKANJA'),
(116, '202627087', 'MAHORO', 'NDEGA', 'OLIVE', 'GOMA', '05/04/2012', 'F', '+243992575386', 'student_6ac6400bee5b96.37887027.png', 2026, '2026-10-07 14:50:19', 'NDEGA', 'LIBERALE', 'WACHILIA', 'MENAGERE', 'AV. MULUMBA, Q. MAJENGO', 'Institut de Goma'),
(117, '202627088', 'MBILIZI', 'LUSOLO', 'JESSICA', 'GOMA', '02/04/2012', 'F', '+243995445765', 'student_6ac640e61ad332.01401112.png', 2026, '2026-10-07 14:53:58', 'MAKWERA', 'LIBERALE', 'SEBUSHARI', 'Commerçante', 'GISENYI/RWANDA', 'Institut de Goma'),
(118, '202627089', 'MISANDELA', 'LUTALA', 'HILARINE', 'GOMA', '03/06/2013', 'F', '+24398360007', 'student_6ac641dfe62013.79274642.png', 2026, '2026-10-07 14:58:07', 'LUTALA ', 'MAGISTRAT', 'REHEMA', 'MENAGERE', 'AV. TILIPIER, Q. LE VOLCAN', 'Institut de Goma'),
(119, '202627090', 'MUSONGELA', 'MULENDA', 'JOSEPH', 'KITSHANGA', '10/05/2009', 'M', '+243999775217', 'student_6ac642d67b9e42.50905979.jpg', 2026, '2026-10-07 15:02:14', 'MULENDA', 'CHAUFFEUR', 'N\'KEBE', 'ENSEIGNANTE', 'AV. BILATI, Q. KATOY', 'Institut de Goma'),
(120, '202627091', 'MUSSA', 'RACHIDI', 'MOISE', 'KINDU', '10/03/2010', 'M', '', 'student_6ac643a3b00a48.56348016.jpg', 2026, '2026-10-07 15:05:39', 'RACHIDI', 'INSPECTEUR A L\'EPST', 'MASIDA', 'Couturière', 'Q. MABANGA-SUD', 'C.S MULAMBI/KINDU'),
(121, '202627092', 'NGALYA', 'MULINGATI', 'GENEROSE', 'SHABUNDA', '29/10/2010', 'F', '+243811664065', 'student_6ac644454bf202.77652759.png', 2026, '2026-10-07 15:08:21', 'AMISI', 'Commerçant', 'JEANNE', 'Commerçante', 'AV. MUTAKATO, Q. MABANGA-SUD', 'Institut de Goma'),
(122, '202627093', 'PENDANI', 'MAKECHI', 'CHANCELINE', 'GOMA', '07/12/2011', 'F', '+24391442210', 'student_6ac64514939701.48304355.png', 2026, '2026-10-07 15:11:48', 'MAKECHI', 'FONCTIONNAIRE', 'FATUMA', 'ENSEIGNANTE', 'AV. SALONGO2, Q. MABANGA-NORD', 'Institut de Goma'),
(123, '202627094', 'RACHIDI', 'NYAMWINDA', 'APOLINE', 'GOMA', '07/10/2010', 'F', '', 'student_6ac645b5cecac4.86166966.png', 2026, '2026-10-07 15:14:29', 'RACHIDI', 'LIBERALE', 'ZABULONDA', 'Commerçante', 'AV. LOWA, Q. MABANGA-SUD', 'Institut de Goma'),
(124, '202627095', 'AMANI', 'CIGOHO', 'BENIT', 'KINSHASA', '18/03/2010', 'M', '+243974187041', 'student_6ac6466e2ba716.61100721.jpg', 2026, '2026-10-07 15:17:34', 'CIGOHO', 'AGRONOME', 'NAWENGA', 'Commerçante', 'AV. LYN LUSI', 'C.S MAMA MULEZI'),
(125, '202627096', 'UWASE', 'KALWIRA', 'RACHEL', 'GOMA', '23/07/2007', 'F', '+243994244690', 'student_6ac647762e4150.16776977.png', 2026, '2026-10-07 15:21:58', 'KALWIRA', 'LIBERALE', 'SIFA', 'HUMANITAIRE', 'Q. MURARA', 'Institut de Goma'),
(126, '202627097', 'AGANZE', 'ZIHINDULA', 'DAVID', 'GOMA', '30/03/2010', 'M', '+243994157733', 'student_6ac7496be48089.11153155.jpg', 2026, '2026-10-08 09:42:35', 'ZIHINDULA', 'CONSTRUCTEUR', 'BASIMAGE', 'ENSEGNANTE', 'Q. KASIKA', 'Institut de Goma'),
(127, '202627098', 'ALAME ', 'KALINDA', 'ALICE', 'GOMA', '24/09/2009', 'F', '+243994063315', 'student_6ac74a70909046.50402175.png', 2026, '2026-10-08 09:46:56', 'HABYARIMANA', 'DOCTEUR ', 'BITASIMWA', 'HUMANITAIRE', 'AV. BUGAMBA2, Q. NDOSHO', 'Institut de Goma'),
(128, '202627099', 'ASIATI', 'MUKINGI', 'FURAHA', 'GOMA', '08/08/2009', 'F', '+243977669061', 'student_6ac74a873d74e6.66898656.png', 2026, '2026-10-08 09:47:19', 'HASSANI', 'LIBERAL', 'SAIDATI', 'COMMERCANTE', 'Q. KASIKA', 'Institut de Goma'),
(129, '202627100', 'ASINE', 'OWIA', 'OBED', 'ISIRO', '22/03/2010', 'M', '+243810861665', 'student_6ac74b731b0760.80501186.jpg', 2026, '2026-10-08 09:51:15', 'KONGI', 'HUMANITAIRE', 'NYAMUNDU', 'MENAGERE', 'AV. TULIPIEN, Q. LES VOLCANS', 'Institut de Goma'),
(130, '202627101', 'BAHATI', 'KABANZA', 'CHRISTIANE', 'GOMA', '11/08/2009', 'F', '+243975275891', 'student_6ac74ba06d7426.67509971.png', 2026, '2026-10-08 09:52:00', 'KABANZA', 'MEDECIN', 'IGABA', 'PHARMACIENNE', 'NGANGI 3', 'Institut de Goma'),
(131, '202627102', 'BAHATI', 'NTAHORUTABA', 'DORCAS', 'GOMA', '20/06/2009', 'F', '+243990096033', 'student_6ac74c992875e4.90508261.png', 2026, '2026-10-08 09:56:09', 'NTAHORUTABA', 'LIBERAL', 'NTIMULENGANE ', 'COMMERCANTE', 'Q. MAJENGO', 'Institut de Goma'),
(132, '202627103', 'BULEDI', 'THUTHU', 'VAINQUEUR ', 'GOMA', '11/08/2010', 'M', '+243998686788', 'student_6ac74c99ce98b5.49195629.jpg', 2026, '2026-10-08 09:56:09', 'BULEDI ', 'AGENT SOUS-DIVISION EPST NYIRAGONGO', 'KIZA', 'MENAGERE', 'AV. RWISOMA, Q. KATINDO', 'Institut de Goma'),
(133, '202627104', 'HEKIMA', 'MATUMUABIRHY', 'MICHEL', 'BUKAVU', '03/07/2008', 'M', '+243987568342', 'student_6ac74d65dbc862.64519196.jpg', 2026, '2026-10-08 09:59:33', 'MATUMUABIRHY', 'LIBERALE', 'ZUYA', 'Commerçante', 'AV. MUSHUNGANYA, Q. MABANGA-SUD', 'Institut de Goma'),
(134, '202627105', 'CHIREZI', 'MWEZE', 'RIANE', 'GOMA', '12/07/2009', 'F', '+243997323919', 'student_6ac74d740d77c2.33848535.png', 2026, '2026-10-08 09:59:48', 'MWEZE', 'POLICIER', 'SIKUZANI', 'COMMERCANTE', 'Q. KASIKA', 'Institut de Goma'),
(135, '202627106', 'KAMWANYA', 'TSHILONDA', 'GRACE', 'GOMA', '23/06/2008', 'F', '', 'student_6ac74e1a5ecff4.07755546.png', 2026, '2026-10-08 10:02:34', 'TSHILONDA', 'MEDECIN', 'MBUYI', 'Couturière', 'Q. KATINDO', 'Institut de Goma'),
(136, '202627107', 'IRANZI', 'NGIRISHAKA', 'AUGUSTIN', 'GOMA', '25/04/2008', 'M', '+243971370351', 'student_6ac74e1d17c0e8.04619401.jpg', 2026, '2026-10-08 10:02:37', 'NGIRISHAKA', 'ENSEIGNANT', 'HABINEZA', 'COMMERCANTE', 'Q. MAJENGO', 'Institut de Goma'),
(137, '202627108', 'KANYERE', 'KITSA', 'AIMERANCE', 'MUGHOLA', '20/12/2005', 'F', '+243994080313', 'student_6ac74f078709f3.52581200.png', 2026, '2026-10-08 10:06:31', 'KAKULE', 'CHAUFFEUR HUMANITAIRE', 'KAHAMBU', 'Commerçante', 'Q. KIHISI', 'Institut de Goma'),
(138, '202627109', 'KASOKI', 'KASEREKA', 'DYLAN', 'GOMA', '15/01/2008', 'F', '', 'student_6ac74fc363b9a4.14781740.png', 2026, '2026-10-08 10:09:39', 'KASEREKA', 'STYLISTE', 'ANSIMA', 'Commerçante', 'Q. KYESHERO', 'Institut de Goma'),
(139, '202627110', 'KAVIRA', 'IGHANA', 'MILCA', 'BENI', '15/05/2009', 'F', '+243973172751', 'student_6ac7500f05d081.60967707.png', 2026, '2026-10-08 10:10:55', 'MBUSA', 'INFIRMIER', 'KYAKIMWA', 'ENSEIGNANTE', 'Q. MABANGA NORD', 'Institut de Goma'),
(140, '202627111', 'KITUMAINI ', 'SHAMAVU', 'ESPOIR', 'BUKAVU', '25/07/2007', 'M', '+243990918808', 'student_6ac75091bc7256.33841689.jpg', 2026, '2026-10-08 10:13:05', 'SHAMAVU', 'Commerçant', 'AZIZA', 'MENAGERE', 'Q. KATINDO', 'Institut de Goma'),
(141, '202627112', 'MAHESHE', 'MUDEKEREZA', 'EXAUCE', 'GOMA', '05/05/2010', 'M', '+243972068626', 'student_6ac751b000b463.54241250.jpg', 2026, '2026-10-08 10:17:52', 'MAHESHE', 'HUMANITAIRE', 'NABINTU', 'COMMERCANTE', 'Q. HIMBI', 'Institut de Goma'),
(142, '202627113', 'MALIMINGI', 'BAHATI', 'KAVUKO', 'GOMA', '11/11/2009', 'M', '+243972834995', 'student_6ac752c585ff38.08233385.jpg', 2026, '2026-10-08 10:22:29', 'JANDA', 'CONSTRUCTEUR', 'SIFA', 'COMMERCANTE', 'Q. MAPENDO', 'Institut de Goma'),
(143, '202627114', 'MUNGUAKONKWA', 'NFUNDIKO', 'ARMAND', 'GOMA', '25/08/2008', 'M', '+243974930969', 'student_6ac75550354247.38208281.jpg', 2026, '2026-10-08 10:33:20', 'MURHULA', 'COMMUNICATION', 'KAHAMBU', 'LIBERAL', 'Q. KIZIBA', 'Institut de Goma'),
(144, '202627115', 'NYIRAZIBERA', 'KABUGA', 'JUDITH', 'BUGUSA', '', 'F', '+256764884874', 'student_6ac757fdc08f98.79746818.png', 2026, '2026-10-08 10:44:45', 'KABUGA', 'BERGER', 'UWAMAHORO', 'COMMERCANTE', 'GISENYI', 'Institut Busimba'),
(145, '202627116', 'MUHINDO ', 'TASI', 'MECHACK', 'GOMA', '07/11/2007', 'M', '+243997544370', 'student_6ac758075b6582.01405531.jpg', 2026, '2026-10-08 10:44:55', 'KAKULE TASI', 'MEDECIN', 'KAHAMBU SIVAYIHANA', 'INFIRMIERE', 'Q. MABANGA NORD', 'INSTITUT DE GOMA'),
(146, '202627117', 'SIFA', 'KAHOMBO', 'HUGUETTE', 'GOMA', '22/02/2009', 'F', '+243986417137', 'student_6ac7587e2cb081.04032917.png', 2026, '2026-10-08 10:46:54', 'KAHOMBO', 'ENSEIGNANT', 'SEBINWA', 'ENSEIGNANTE', 'Q. MABANGA NORD', 'Institut de Goma'),
(147, '202627118', 'RAMAZANI', 'MUBINZA', 'JOSEPH', 'KINDU', '24/03/2008', 'M', '+243985705119', 'student_6ac75a303dc844.05481103.jpg', 2026, '2026-10-08 10:54:08', 'MUBINZA', 'MEDCIN', 'MWAYUMA', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(148, '202627119', 'NZAMUYE', 'SEMABUMBA', 'SALOMON', 'BUNAGANA', '05/05/2009', 'M', '+243995654307', 'student_6ac75a4509ad70.49891665.jpg', 2026, '2026-10-08 10:54:29', 'NSABIMANA', 'Commerçant', 'N\'BYEYI', 'Commerçante', 'AV. OSSO1, Q. VIRUNGA', 'Institut de Goma'),
(149, '202627120', 'N\'SIMIRE', 'SADIKI', 'HORTENCE', 'GOMA', '09/01/2009', 'F', '+243975712497', 'student_6ac75a804a7b72.78957193.png', 2026, '2026-10-08 10:55:28', 'SADIKI', 'COMMERCANT', 'ANITA', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(150, '202627121', 'SIKIMINYWA', 'SILUSAWA', 'EXAUCEE', 'GOMA', '16/12/2008', 'F', '+243998955943', 'student_6ac75afed3cbd7.05418796.png', 2026, '2026-10-08 10:57:34', 'KIVASUVAMO', 'FONCTIONNAIRE', 'SINDAYAGAYA', 'FONCTIONNAIRE', 'Q. KYESHERO', 'C.S TUPENDANE/ BUKAVU'),
(151, '202627122', 'MUCYO', 'NDIZIHIWE', 'NATHALIE', 'GOMA', '25/10/2008', 'F', '+243851002563', 'student_6ac75b76ef62d6.78281411.png', 2026, '2026-10-08 10:59:34', 'NDAYO', 'HUMANITAIRE', 'FAIDA', 'COMMERCANTE', 'Q. NDOSHO', 'Institut de Goma'),
(152, '202627123', 'RIZIKI', 'AMANI', 'Beyond', 'GOMA', '26/09/2009', 'F', '+243988387216', 'student_6ac75c5d2d2955.40808042.png', 2026, '2026-10-08 11:03:25', 'AMANI', 'BOUCHER', 'FURAHA', 'LIBERAL', 'Q. MABANGA SUD', 'Institut de Goma'),
(153, '202627124', 'MUISSA', 'MUNGERE', 'JEMUELLE', 'GOMA', '14/04/2009', 'F', '+243899859552', 'student_6ac75c98f20396.67256387.png', 2026, '2026-10-08 11:04:24', 'MUHINDO', 'AGENT DE L\'ETAT', 'KUBUYA', 'COMMERCANTE', 'Q. MURARA', 'Institut de Goma'),
(154, '202627125', 'ONGORIKO', 'KAPITULA', 'PRECIEUSE', 'GOMA', '', 'F', '+243979050484', 'student_6ac75cffcc6680.27014263.png', 2026, '2026-10-08 11:06:07', 'KAPITULA', 'LIBERALE', 'KIKANDI', 'MENAGERE', 'Q. TURUNGA', 'Institut de Goma'),
(155, '202627126', 'NYOTA', 'NAMWEMBE', 'RUPHINE', 'GOMA', '14/12/2009', 'F', '+243993603235', 'student_6ac75d2846fba1.19547845.png', 2026, '2026-10-08 11:06:48', 'BYEMBA', 'PLOMBIER', 'KAVIRA', 'COMMERCANTE', 'Q. MABABGA SUD', 'Institut de Goma'),
(156, '202627127', 'NSIMIRE', 'BUSHIBULA', 'JUSTINE', 'GOMA', '14/11/2008', 'F', '+243977338015', 'student_6ac75d9d248f91.97484541.png', 2026, '2026-10-08 11:08:45', 'MASUMBUKO', 'ENSEIGNANT', 'CIZUNGU', 'COMMERCANTE', 'Q. KATINDO2', 'Institut de Goma'),
(157, '202627128', 'MINANE', 'KAHALALO', 'GRACIELLA', 'GOMA', '14/05/2010', 'F', '+243993685635', 'student_6ac75db26c43c1.47054398.png', 2026, '2026-10-08 11:09:06', 'MINANE', 'DECLARANT EN DOUANE', 'MUNYERENKANA', 'Commerçante', 'Q. LES VOLCANS', 'Institut de Goma'),
(158, '202627129', 'SHUKRI', 'DJUMAPILI', 'NADHWIFA', 'BUKAVU', '23/05/2008', 'F', '+243 971357696', 'student_6ac75e3a9e40d6.84269925.png', 2026, '2026-10-08 11:11:22', 'MURAMA DJUMAPILI FISTON', 'AGENT MONUSCO', 'MUKALA NAWEZA SAFIA', 'COMMERCANTE', 'Q. OFFICE 2', 'INSTITUT DE GOMA'),
(159, '202627130', 'WASINGYA', 'MUKONDO', 'MIRIAM', 'GOMA', '16/05/2008', 'F', '+243973181990', 'student_6ac75eb7522069.59772593.png', 2026, '2026-10-08 11:13:27', 'KAMBALE', 'HUMANITAIRE', 'BORA', 'AGENT SECOPE/ EPST', 'Q. MABANGA-SUD', 'INSTITUT SAINT JOSEPH'),
(169, '202627131', 'MULUMEODERWA', 'HABAMUNGU', 'EZECHIEL', 'GOMA', '09/11/2012', 'M', '+243999761790', 'student_6ac7676b54a0d4.48098424.jpg', 2026, '2026-10-08 11:50:35', 'RUHIGIRA', 'Commerçant', 'NAKANYERE', 'Commerçante', 'Q. KYESHERO', 'Institut de Goma'),
(170, '202627132', 'MWANGA', 'KATWAGA', 'ADRIEN', 'KENENE', '05/06/2005', 'M', '+243998844301', 'student_6ac76a8897e1d4.67114585.jpg', 2026, '2026-10-08 12:03:52', 'KATWAGA', 'ENVIRONNEMENTARISTE', 'MAWAZO', 'ENSEIGNANTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(171, '202627133', 'PALUKU', 'NDABU', 'SAMUEL', 'GOMA', '13/06/2008', 'M', '+243970908560', 'student_6ac76b9c8cc326.59161423.jpg', 2026, '2026-10-08 12:08:28', 'NDABU', 'SANS EMPLOI', 'IDAYA', 'Commerçante', 'Q. MABANGA-NORD', 'Institut de Goma'),
(172, '202627134', 'MUTUYIMANA', 'NDAMIYEHE', 'DAVID', 'RUBARE', '05/05/2005', 'M', '+243993541406', 'student_6ac76bbb5f34c7.11726796.jpg', 2026, '2026-10-08 12:08:59', 'NDAMIYEHE', 'ENSEIGNANT', 'BIGOHE', 'ENSEIGNANTE', 'Q. KYESHERO', 'Institut de KALANGALA'),
(173, '202627135', 'MWAMBA', 'NYARUSAZA', 'URBAIN', 'GOMA', '03/12/2005', 'M', '+243975404237', 'student_6ac76c43bfb282.83616143.jpg', 2026, '2026-10-08 12:11:15', 'DUSABE', 'MEDECIN', 'BIRIKO', 'CUISINIERE', 'Q. NDOSHO', 'Institut Mbula'),
(174, '202627136', 'AKILIMALI', 'MUGOROZI', 'MARDOCHE', 'GOMA', '02/06/2007', 'M', '+243990296257', 'student_6ac76c9f22f5b9.31837646.jpg', 2026, '2026-10-08 12:12:47', 'AKILIMALI', 'HOTELIER', 'OMBENI', 'Commerçante', 'Q. KATINDO', 'Institut de Goma'),
(175, '202627137', 'MAMADOU', 'BIN KAYEYE', 'HERVE', 'GOMA', '24/07/2010', 'M', '+243973125768', 'student_6ac76cf54ac663.02397191.jpg', 2026, '2026-10-08 12:14:13', 'KAYEYE', 'ENSEIGNANT', 'FAIDA', 'COMMERCANTE', 'TURUNGA', 'Institut de Goma'),
(176, '202627138', 'UTAMURIZA', 'NGEZE', 'SYNTICHE', 'GOMA', '28/05/2007', 'F', '+243995666610', 'student_6ac76d74bb0e00.62649424.png', 2026, '2026-10-08 12:16:20', 'NSENGIMANA', 'FONCTIONNAIRE', 'BANGA', 'Commerçante', 'Q. HIMBI', 'Institut de Goma'),
(177, '202627139', 'NDUWAYO', 'HAKIZIMANA', 'AIMABLE', 'RUGARAMA', '10/04/2006', 'M', '', 'student_6ac76d8a25e197.49468084.jpg', 2026, '2026-10-08 12:16:42', 'HAKIZIMANA', 'AGENT DE L\'ETAT', 'BANGANYIGABO', 'COMMERCANTE', 'Q. KYESHERO', 'Institut de Goma'),
(178, '202627140', 'NZIAVAKE', 'NDUNGO', 'MATHILDE', 'GOMA', '20/12/2009', 'F', '+243991811296', 'student_6ac76e5f1e00b8.55935472.png', 2026, '2026-10-08 12:20:15', 'PALUKU', 'SECURITE', 'KABUO', 'MENAGERE', 'MAJENGO/KILIJIWE', 'Lycée AMANI2'),
(179, '202627141', 'YOWALI', 'SELEMANI', 'LEANER', 'GOMA', '17/12/2006', 'F', '+243993079121', 'student_6ac76ea0752e26.40622306.png', 2026, '2026-10-08 12:21:20', 'MUGARA', 'COMMERCANT', 'AMIDA', 'AGENT DE L\'ETAT', 'Q. MABANGA SUD', 'Institut de Goma'),
(180, '202627142', 'ELIYA', 'BYIRINGIRO', 'GABRIEL', 'MASISI', '25/10/2009', 'M', '+243892049692', 'student_6ac76f7f0c43b8.92287069.jpg', 2026, '2026-10-08 12:25:03', 'BYIRINGIRO', 'CULTIVATEUR', 'NIYONSENGA', 'COMMERCANTE', 'Q. KATOYI', 'Institut de Goma'),
(181, '202627143', 'OLAME', 'BONANE', 'MIRACLE', 'GOMA', '07/07/2007', 'F', '', 'student_6ac76f9b8c1805.79917644.png', 2026, '2026-10-08 12:25:31', 'BONANE', 'SECURITE', 'NZIGIRE', 'CAMBUSTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(182, '202627144', 'MANENO', 'BUKARABA', 'DEOGRATIAS', 'BUKAVU', '20/12/2007', 'M', '+243980818291', 'student_6ac7707524c5a9.86221803.jpg', 2026, '2026-10-08 12:29:09', 'MANENO', 'ELECTRICIEN', 'KOKO', 'COMMERCANTE', 'Q. KATINDO', 'Institut de Goma'),
(183, '202627145', 'LILEKO', 'BOFINDI', 'GERTRUDE', 'KINDU', '25/06/2006', 'F', '+243981571380', 'student_6ac77084db7ab4.42264328.png', 2026, '2026-10-08 12:29:24', 'LILEKO', 'AGENT DE L\'ETAT', 'MBOMBO', 'COMMERCANTE', 'Q. KATINDO', 'Institut de Goma'),
(184, '202627146', 'KAKIRA', 'CIKURU', 'ABIGAEL', 'GOMA', '25/10/2009', 'F', '', 'student_6ac7710bb483d0.78157523.png', 2026, '2026-10-08 12:31:39', 'KASI', 'Commerçant', 'RIZIKI', 'Commerçante', 'Q. MAPENDO', 'Institut de Goma'),
(185, '202627147', 'SHANGWE', 'NYAMULIZA', 'EDITH', 'GOMA', '18/07/2010', 'F', '+243997095608', 'student_6ac771746003e5.35268625.png', 2026, '2026-10-08 12:33:24', 'BARAMA', 'LIBERAL', 'KINYUNYI', 'COMMERCANTE', 'Q. LES VOLCANS', 'Institut de Goma'),
(186, '202627148', 'MOYAYA', 'BOYONGO', 'JESSICA', 'GOMA', '06/12/2009', 'F', '+243902787923', 'student_6ac7728f83e545.06066343.png', 2026, '2026-10-08 12:38:07', 'BOYONGO', 'Commerçant', 'BELINDA', 'Commerçante', 'Q.MURARA', 'INSTITUT DE GOMA'),
(187, '202627149', 'ARHUSIMA', 'BISIMWA', 'AIMEE', 'GOMA', '12/07/2007', 'F', '+243974644962', 'student_6ac77458a53c60.50625512.png', 2026, '2026-10-08 12:45:44', 'MUDERWA', 'COMMERCANT', 'MAOMBI', 'MENAGERE', 'Q. MAJENGO', 'Institut de Goma'),
(188, '202627150', 'SIFA', 'KALWIRA', 'BENEDICTE', 'GOMA', '14/08/2009', 'F', '+243994244690', 'student_6ac77462b29421.37039221.png', 2026, '2026-10-08 12:45:54', 'KALWIRA', 'LIBERAL', 'SIFA', 'HUMANITAIRE', 'Q. MURARA', 'Institut de Goma'),
(189, '202627151', 'BAHATI', 'NGWATARA', 'DANIEL', 'GOMA', '01/01/2008', 'M', '+243973906755', 'student_6ac7748f84c132.68649874.jpg', 2026, '2026-10-08 12:46:39', 'KASEREKA', 'SANS EMPLOI', 'KWETA', 'Commerçante', 'Q. MABANGA-SUD', 'Institut de Goma'),
(190, '202627152', 'NABINTU', 'ZIHINDULA', 'DANIELLA', 'GOMA', '27/10/2008', 'F', '+243991421620', 'student_6ac7750a18c664.18118207.png', 2026, '2026-10-08 12:48:42', 'ZIHINDULA', 'Commerçant', 'MUNYERENKANA', 'Commerçante', 'Q. MABANGA-SUD', 'Institut de Goma'),
(191, '202627153', 'FAZILI', 'KUMBA', 'JOSAPHAT', 'GOMA', '09/02/2008', 'M', '+243988401264', 'student_6ac775496fe8e6.08187982.jpg', 2026, '2026-10-08 12:49:45', 'AKILIMALI', 'INFORMEL', 'SIFA', 'INFORMEL', 'Q. MURARA', 'Institut de Goma'),
(192, '202627154', 'TSHIBWABWA', 'NTUMBA', 'OSCAR', 'GOMA', '14/08/2007', 'M', '+243975250000', 'student_6ac7756ac2bd50.13553442.jpg', 2026, '2026-10-08 12:50:18', 'BAGAYA', 'COMMERCANT', 'NGUVU', 'MENAGERE', 'Q. MABANGA SUD', 'Institut de Goma'),
(193, '202627155', 'MASIKA', 'MUHAYO', 'KEVINE', 'GOMA', '26/06/2010', 'F', '+243991268607', 'student_6ac775aca07811.44672940.png', 2026, '2026-10-08 12:51:24', 'MANONGORO', 'ENSEIGNANT', 'KAHAMBU', 'Commerçante', 'Q. MAJENGO', 'Institut de Goma'),
(194, '202627156', 'BARAKA', 'MUHIMA', 'MESHACK', 'GOMA', '01/01/2009', 'M', '+243976884115', 'student_6ac7761331d094.91649350.jpg', 2026, '2026-10-08 12:53:07', 'MWICHO MUHIMA', 'AGENT DE L\'ETAT', 'BALOLE SOLANGE', 'MENAGERE', 'Q/ MABANGA SUD', 'INSTITUT DE GOMA'),
(195, '202627157', 'INSHUTI', 'ABIYINGOMA', 'ALICE', 'GOMA', '03/09/2007', 'F', '+243978483853', 'student_6ac7765bdc4fc4.93476281.png', 2026, '2026-10-08 12:54:19', 'ABIYINGOMA', 'AGENT DE L\'ETAT', 'ZAWADI', 'COMMERCANTE', 'Q. MURARA', 'Institut de Goma'),
(196, '202627158', 'SHETEBO', 'NEEMA', 'DJEMIMAH', 'GOMA', '23/03/2009', 'F', '+243973536292', 'student_6ac776761e8d98.77929005.png', 2026, '2026-10-08 12:54:46', 'SHETEBO', 'HUMANITAIRE', 'KAGENZI', 'COMMERCANTE', 'Q. KATINDO', 'Institut de Goma'),
(197, '202627159', 'MBUTU', 'MANARA', 'DIDIER', 'KINDU', '07/02/2007', 'M', '+243995510763', 'student_6ac776a3131379.79594971.jpg', 2026, '2026-10-08 12:55:31', 'MBUTU', 'FONCTIONNAIRE', 'BRIGITTE', 'ENSEIGNANTE', 'Q. MABANGA-SUD', 'Institut de Goma'),
(198, '202627160', 'IRENGE', 'TAFAZALI', 'JEAN-JACQUES', 'BUKAVU', '07/09/2010', 'M', '+243971290907', 'student_6ac880a604f925.99515381.jpg', 2026, '2026-10-09 07:50:30', 'TAFAZALI', 'Commerçant', 'BALIKI', 'FONCTIONNAIRE', 'Q. MABANGA-NORD', 'EDAP/ ISP BUKAVU'),
(199, '202627161', 'BARAKA', 'SADIKI', 'OLIVIER', 'GOMA', '30/01/2012', 'M', '+243999854699', 'student_6ac8822f2b8f91.69440340.jpg', 2026, '2026-10-09 07:57:03', 'SADIKI', 'Commerçant', 'ANITA', 'Commerçante', 'Q. MABANGA-SUD', 'Institut de Goma'),
(200, '202627162', 'KAVIRA', 'KASANGA', 'LINDA', 'BUTEMBO', '09/08/2009', 'F', '+243975501743', 'student_6ac882bd636178.61249725.png', 2026, '2026-10-09 07:59:25', 'KASEREKA', 'CHAUFFEUR', 'KYAKIMWA', 'ENSEIGNANTE', 'Q. MABANGA-SUD', 'Institut de Goma'),
(201, '202627163', 'ALIKA', 'SADIKI', 'ARNOLD', 'GOMA', '23/03/2010', 'M', '+243994134973', 'student_6ac882cd034f33.88886523.jpg', 2026, '2026-10-09 07:59:41', 'SADIKI KAMANGO', 'POLICIER', 'VUMILIYA CHIBALONZA', 'CHEF DE  CELLULE', 'Q.KATINDO', 'INSTITUT DE GOMA'),
(202, '202627164', 'SALUMU', 'RAMAZANI', 'JOVANYSS', 'Goma', '19/02/2011', 'M', '+243993492066', 'student_6ac882ecddbf04.15619651.jpg', 2026, '2026-10-09 08:00:12', 'MITINDO', 'MAGISTRAT', 'SIFA', 'COMMERCANTE', 'Q. KATONDO', 'Institut de Goma'),
(203, '202627165', 'URINGI', 'NYAMUNGU', 'RACHEL', 'RUTSHURU', '27/07/2007', 'F', '', 'student_6ac8838debab29.59836711.png', 2026, '2026-10-09 08:02:53', 'GASHAMBA', 'IPP à L\'FPMA', 'BORA', 'MENAGERE', 'Q. KASIKA', 'Institut de Goma'),
(204, '202627166', 'BAHATI', 'SONGE', 'SIFA', 'BUKAVU', '13/02/2012', 'F', '+243999527777', 'student_6ac88435e11e87.03843743.png', 2026, '2026-10-09 08:05:41', 'MUHINDO', 'AVOCAT', 'ANITA', 'CUISINIERE', 'Q. MABANGA-SUD', 'Institut de Goma'),
(205, '202627167', 'AKILI', 'KASHEMWA', 'BENEDICTION', 'GOMA', '25/08/2010', 'M', '+243993450411', 'student_6ac8847dce9589.64719259.jpg', 2026, '2026-10-09 08:06:53', 'PASCAL KASHEMWA', 'COMMERCANT', 'IRAGI BAGALWA', 'COMMERCANTE', 'Q.HIMBI', 'INSTITUT ISIDORE BAKANJA'),
(206, '202627168', 'RUHUMURIZA', 'SANKINDI', 'TRISTAN', 'Goma', '30/07/2010', 'M', '+243963763458', 'student_6ac8848174e539.54258565.jpg', 2026, '2026-10-09 08:06:57', 'SANKINDI', 'SUPERVISEUR DE LA SECURITE', 'KATUNGU', 'COMMERCANTE', 'Q. MURARA', 'Institut MIKENO NC'),
(207, '202627169', 'BYAMUNGU', 'KAMANA', 'POLYCARPE', 'GOMA', '22/02/2010', 'M', '+243985750431', 'student_6ac884c97202d6.16117093.jpg', 2026, '2026-10-09 08:08:09', 'KAMANA', 'Commerçant', 'NANGABO', 'AGRICULTRICE', 'Q. HIMBI', 'Institut de Goma'),
(208, '202627170', 'MISINGI', 'KASONGO', 'PAULIN', 'Goma', '22/11/2010', 'M', '+243983168033', 'student_6ac885545e3fb7.45643794.jpg', 2026, '2026-10-09 08:10:28', 'KASIWA', 'COMMERCANT', 'OLUNGU', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(209, '202627171', 'ARHUSIMA', 'BANYWESIZE', 'YVES', 'GOMA', '24/10/2010', 'M', '+243971871592', 'student_6ac8856b379130.87187476.jpg', 2026, '2026-10-09 08:10:51', 'BANYWESIZE', 'COMMISSIONNAIRE', 'CLAUDINE', 'Commerçante', 'Q. HIMBI', 'Institut de Goma'),
(210, '202627172', 'MELISSA', 'MWANANTEBA', 'PROVIDENCE', 'GOMA', '02/11/2011', 'F', '+243903217789', 'student_6ac885f82e6ba6.81872901.png', 2026, '2026-10-09 08:13:12', 'MILENGE', 'LIBERALE', 'JUSTINE', 'Commerçante', 'Q. MABANGA-SUD', 'Institut de Goma'),
(211, '202627173', 'RIZIKI', 'MUNVANO', 'KETHIA', 'GOMA', '05/05/2011', 'F', '+243977507427', 'student_6ac8860c91dcb9.07877326.png', 2026, '2026-10-09 08:13:32', 'SANGO MUNVANO ELIE', 'PASTEUR', 'NZIGIRE CHISHUGI NOELLA', 'COMMERCANTE', 'Q/ KASIKA', 'INSTITUT DE GOMA'),
(212, '202627174', 'BIWAGA', 'FWALING', 'ELISABETH', 'Goma', '25/11/2011', 'F', '+243995691704', 'student_6ac88647244322.58298704.png', 2026, '2026-10-09 08:14:31', 'ADUBANGO', 'COMMERCANT', 'ULYERA', 'COMMERCANTE', 'Q. KASIKA', 'Institut de Goma'),
(213, '202627175', 'BAHATI', 'AKONKWA', 'ISAAC', 'GOMA', '22/02/2010', 'M', '+243970741947', 'student_6ac88673428f87.01679712.jpg', 2026, '2026-10-09 08:15:15', 'BISIMWA', 'Commerçant', 'ANGELIQUE', 'Commerçante', 'Q. KATINDO', 'Institut de Goma'),
(214, '202627176', 'MUHIMBO', 'BAHAVU', 'DIEUMERCI', 'GOMA', '16/05/2011', 'M', '+243833727015', 'student_6ac8871176ca39.48606841.jpg', 2026, '2026-10-09 08:17:53', 'MAKASI', 'ENSEIGNANT', 'BYENDA', 'Commerçante', 'Q. KATINDO', 'INSTITUT MAJENGO'),
(215, '202627177', 'MUNGUIKO', 'MISAGWE', 'DORCAS', 'GOMA', '06/07/2011', 'F', '+243970305044', 'student_6ac887386accb4.99499553.png', 2026, '2026-10-09 08:18:32', 'MUNGUIKO', 'COMMERCANT', 'TUBUBA', 'COMMERCANTE', 'Q/KYESHERO', 'INSTITUT DE GOMA'),
(216, '202627178', 'BORA ', 'MINEMBWE', 'NICE', 'BENI', '22/02/2012', 'F', '+243979067259', 'student_6ac88750aae909.41547231.png', 2026, '2026-10-09 08:18:56', 'PATI', 'ECOGARDE', 'FAZILA', 'MENAGERE', 'Q. MABANGA SUD', 'Institut de Goma'),
(217, '202627179', 'KITOKO', 'KIBOMBO', 'DYLAN', 'GOMA', '29/07/2008', 'M', '+243973757227', 'student_6ac88790afb989.25884962.jpg', 2026, '2026-10-09 08:20:00', 'KIBOMBO', 'Commerçant', 'KAVIRA', 'Commerçante', 'Q. HIMBI', 'Institut de Goma'),
(218, '202627180', 'SEBURO', 'BAUMA', 'PLAMEDI', 'GOMA', '25/07/2010', 'F', '+243979943819', 'student_6ac888350a2665.55704064.png', 2026, '2026-10-09 08:22:45', 'SEBURO', 'CHAUFFEUR', 'GUMIRIZA', 'COMMERCANTE', 'Q. KYESHERO', 'Institut de Goma'),
(219, '202627181', 'RAMAZANI', 'IMANI', 'AMURI', 'KISANGANI', '24/08/2009', 'M', '', 'student_6ac888389f0771.94386851.jpg', 2026, '2026-10-09 08:22:48', 'RAMAZANI', 'Commerçant', 'MARIE', 'Commerçante', 'Q. MABANGA-SUD', 'Institut de Goma'),
(220, '202627182', 'KAHIINDO', 'MUSAVULI', 'JOYCE', 'GOMA', '21/06/2011', 'F', '+24398623997', 'student_6ac88859524002.15851402.png', 2026, '2026-10-09 08:23:21', 'KAKULE', 'CHAUFFEUR', 'KATUNGU', 'COMMERCANTE', 'Q/HIMBI', 'INSTITUT DE GOMA'),
(221, '202627183', 'BWENGE', 'SHANDAUSA', 'JAPHET', 'GOMA', '08/12/2011', 'M', '+243896611672', 'student_6ac888bd43d8e8.49018319.jpg', 2026, '2026-10-09 08:25:01', 'BALUME', 'Commerçant', 'SALAMA', 'Commerçante', 'Q. KASIKA', 'Institut de Goma'),
(222, '202627184', 'KABONGI', 'LUNGELE', 'ALPHONSE', 'BUKAVU', '19/06/2011', 'M', '+243971211813', 'student_6ac8890f2f1b17.79695585.jpg', 2026, '2026-10-09 08:26:23', 'KABONGI', 'COMPTABLE', 'FURAHINI', 'MENAGERE', 'Q. MABANGA NORD', 'Institut de Goma'),
(223, '202627185', 'SERUGENDO', 'ISHIMWE', 'YVAN', 'GOMA', '02/02/2010', 'M', '+24399315576', 'student_6ac88971a9a5e5.34687644.jpg', 2026, '2026-10-09 08:28:01', 'SERUGENDO', 'SANS EMPLOI', 'UWIMANA', 'Commerçante', 'Q. KATINDO', 'Institut de Goma'),
(224, '202627186', 'KAMBALE', 'NGASIRYA', 'MARCELIN', 'GOMA', '16/09/2008', 'M', '+24397701937', 'student_6ac88989f15e12.71914878.jpg', 2026, '2026-10-09 08:28:25', 'KAKULE', 'CHAUFFEUR', 'KAHAMBU', 'COMMERCANTE', 'Q.MABANGA NORD', 'INSTITUT DE GOMA'),
(225, '202627187', 'MPALA', 'ASIFIWE', 'GRACIELLA', 'GOMA', '14/03/2009', 'F', '+243981061348', 'student_6ac889d85a8b16.25134423.png', 2026, '2026-10-09 08:29:44', 'PALUKU', 'MENUISIER', 'ASIFIWE', 'COMMERCANTE', 'Q. MABANGA NORD', 'Institut de Goma'),
(226, '202627188', 'KITO', 'ZIHIMIRWE', 'ELYANE', 'BUKAVU', '16/11/2009', 'F', '', 'student_6ac88a22d87355.11602516.png', 2026, '2026-10-09 08:30:58', 'MAGAMBO', 'MACHINISTE', 'FURAHA', 'MENAGERE', 'Q. MURARA', 'COLLEGE ADORA/ BUKAVU'),
(227, '202627189', 'NADIA', 'FWAMBA', 'GRACIELLA', 'LUBUMBASHI', '01/02/2012', 'F', '+24395452953', 'student_6ac88ae820d535.40838177.png', 2026, '2026-10-09 08:34:16', 'TAMBWE', 'AGENT DE L\'ETAT', 'ALICE', 'COMMERCANTE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(228, '202627190', 'TAMBWE', 'MAYAMBA', 'OLIVE', 'GOMA', '16/10/2010', 'F', '+243990706272', 'student_6ac88aeb3a94f5.97580662.png', 2026, '2026-10-09 08:34:19', 'MAYAMBA', '-', 'PITCHOU', 'AGENT DE LA BRALIMA', 'Q. MABANGA SUD', 'Institut Mont Goma'),
(229, '202627191', 'KOKO', 'MUGABO', 'RUSSELL', 'GOMA', '14/07/2011', 'M', '+243974174789', 'student_6ac88aec2864f0.65662382.jpg', 2026, '2026-10-09 08:34:20', 'MUGABO', 'ENTREPRENEUR', 'MUSHAGALUSA', 'LIBERALE', 'Q. MURARA', 'Institut de Goma'),
(230, '202627192', 'AMISA', 'DJUMA', 'ELIAS', 'GOMA', '25/11/2010', 'F', '+243974011558', 'student_6ac88bbe9db885.76665243.png', 2026, '2026-10-09 08:37:50', 'YASSIN', 'JOURNALISTE', 'HAWA', 'ENSEIGNANTE', 'Q. MURARA', 'Institut de Goma'),
(231, '202627193', 'BISIMWA', 'BYAMUNGU', 'MOISE', 'GOMA', '05/05/2010', 'M', '+243975386533', 'student_6ac88c9cb907f2.54196432.jpg', 2026, '2026-10-09 08:41:32', 'BYAMUNGU', 'COMMERCANT', 'ANSIMA', 'COMMERCANTE', 'Q.KASIKA', 'INSTITUT DE GOMA'),
(232, '202627194', 'ISHIMWE', 'KABASHA', 'PRISCILE', 'GOMA', '11/11/2011', 'F', '+243994245397', 'student_6ac88c9fd71fb8.98820046.png', 2026, '2026-10-09 08:41:35', 'BUHANGA', 'AGENT DE L\'ETAT', 'MAPENDO', 'MENAGERE', 'Q. MABANGA SUD', 'Institut de Goma'),
(233, '202627195', 'FEZA', 'KENGO', 'ROLANDE', 'BUKAVU', '17/08/2011', 'F', '+243991104844', 'student_6ac88cfe6c0221.24163809.png', 2026, '2026-10-09 08:43:10', 'LUSAMBYA', 'FONCTIONNAIRE', 'ELVINE', 'Commerçante', 'Q. KATINDO', 'C.S LUMIERE/ BUKAVU'),
(234, '202627196', 'MASIKA', 'KITAMULIKO', 'FLORENCE', 'BUTEMBO', '05/05/2010', 'F', '+243903085461', 'student_6ac88da4cd56d2.69188820.png', 2026, '2026-10-09 08:45:56', 'MUHINDO', 'POLICIER', 'KAHINDO', 'COMMERCANTE', 'Q. MAJENGO', 'Institut de Goma');
INSERT INTO `student_tb` (`id`, `matricule`, `fname`, `lname`, `sname`, `pob`, `dob`, `sex`, `phone`, `image`, `admission_year`, `created_at`, `father`, `fatherprofession`, `mother`, `motherprofession`, `address`, `provschool`) VALUES
(235, '202627197', 'KUNGWA', 'KABEYA', 'ELISABETH', 'RUTSHURU', '20/10/2010', 'F', '+243974076552', 'student_6ac88dd2f10370.90881479.png', 2026, '2026-10-09 08:46:42', 'KABEYA', 'MILITAIRE', 'KAVIRA', 'Commerçante', 'Q. MABANGA-NORD', 'Institut de Goma'),
(236, '202627198', 'SAFARI', 'BANYWESIZE', 'ISAAC', 'GOMA', '24/12/2009', 'M', '+243971871592', 'student_6ac88e02519c52.02522590.jpg', 2026, '2026-10-09 08:47:30', 'BANYWESIZE', 'COMMERCANT', 'CLAUDINE', 'COMMERCANTE', 'Q.HIMBI', 'INSTITUT DE GOMA'),
(237, '202627199', 'MIRAMBO', 'KAWAYA', 'JEAN', 'BUKAVU', '01/08/2012', 'M', '+243830378424', 'student_6ac88e9f81f2c5.62117680.jpg', 2026, '2026-10-09 08:50:07', 'MIRAMBO', 'COMMERCANT', 'ASHINA', 'COMMERTCANTE', 'Q. MABANGA NORD', 'Institut de Goma'),
(238, '202627200', 'BIKINGA', 'NEEMA', 'CHRISTELLE', 'GOMA', '17/07/2012', 'F', '+243994671830', 'student_6ac88f43869ec9.02348343.png', 2026, '2026-10-09 08:52:51', 'NDAGIJIMANA', 'ENSEIGNANT', 'BORA', 'ENSEIGNANTE', 'Q. MAJENGO', 'Institut de Goma'),
(239, '202627201', 'ASIFIWE', 'DUSHIME', 'ANGE', 'NGUNGU', '05/05/2012', 'F', '+243808903125', 'student_6ac88f819e31f7.83992642.png', 2026, '2026-10-09 08:53:53', 'DUSHIME', 'COMMERCANT', 'MUSABYIMANA', 'COMMERANTE', 'Q. KAHEMBE', 'Institut Saint Joseph'),
(240, '202627202', 'ANSIMA', 'BASHWIRA', 'JOËLLE', 'GOMA', '04/04/2009', 'F', '', 'student_6ac88fec763c86.86589387.png', 2026, '2026-10-09 08:55:40', 'MURHULA', 'Commerçant', 'NEEMA', 'Commerçante', 'Q. MAJENGO', 'Institut de Goma'),
(241, '202627203', 'MAKASI', 'MAKUTA', 'MOISE', 'GOMA', '27/05/2008', 'M', '+243976632202', 'student_6ac89060aa2e93.02362774.jpg', 2026, '2026-10-09 08:57:36', 'KASEREKA', 'DECLARANT', 'NZUVA', 'COMMERCANTE', 'Q. MABANGA NORD', 'Institut de Goma'),
(242, '202627204', 'KAHAMBU', 'KALIMWABENE', 'SHEKINAH', 'GOMA', '04/07/2012', 'F', '+24394143671', 'student_6ac8907a5997c2.10413317.png', 2026, '2026-10-09 08:58:02', 'KASEREKA', 'CHAUFFEUR', 'KAHINDO', 'COMMERCANTE', 'Q.MABANGA NORD', 'INSTITUT DE GOMA'),
(243, '202627205', 'SHAKUSIMWA', 'MUBIKIRE', 'WILLIAM', 'GOMA', '23/05/2009', 'M', '', 'student_6ac8908ccd7fc3.43140275.jpg', 2026, '2026-10-09 08:58:20', 'SHAKUSIMWA', 'MEDECIN', 'NABINTU', 'COMMERCANTE', 'Q. LES VOLCANS', 'Institut de Goma'),
(244, '202627206', 'MWELETENGA', 'SEFU', 'GUILLAIN', 'GOMA', '23/05/2011', 'M', '+243975510170', 'student_6ac890a1600409.04835071.jpg', 2026, '2026-10-09 08:58:41', 'MWELETENGA', 'LIBERALE', 'KATALIKO', 'MENAGERE', 'Q. MAJENGO', 'Institut de Goma'),
(245, '202627207', 'AKILIMALI', 'KAHUTSI', 'JOSUE', 'GOMA', '24/07/2009', 'M', '+243978781382', 'student_6ac89201395ee3.93918080.jpg', 2026, '2026-10-09 09:04:33', 'KAHUTSI', 'Commerçant', 'NAKASUNYU', 'Commerçante', 'Q. KATINDO', 'Institut de Goma'),
(246, '202627208', 'BALUME', 'BISHERYA', 'CHANCE', 'GOMA', '04/09/2010', 'M', '+24384104256', 'student_6ac8924a45eca4.94773199.jpg', 2026, '2026-10-09 09:05:46', 'BALUME', 'COMMISSIONNNAIRE', 'RIZIKI', 'COMMERCANTE', 'VILLAGE RUKOKO/KIHISI', 'Institut de Goma'),
(247, '202627209', 'SIFA', 'SEMIVUMBI', 'BERNADETTE', 'GOMA', '20/06/2012', 'F', '+243991993971', 'student_6ac8928f2f0e07.49102833.png', 2026, '2026-10-09 09:06:55', 'BIZIMUNGU', 'ENSEIGNANT', 'SAFI', 'ENSEIGNANTE', 'Q.MAJENGO', 'INSTITUT DE GOMA'),
(248, '202627210', 'YOWALI', 'MULOBA', 'JOYCE', 'GOMA', '20/06/2011', 'F', '+243998708900', 'student_6ac892979c8607.21693874.png', 2026, '2026-10-09 09:07:03', 'MULOBA', 'HUMANITAIRE', 'MITILA', 'Commerçante', 'Q. KASIKA', 'Institut de Goma'),
(249, '202627211', 'SAKINA', 'KITETE', 'KERMELISS', 'GOMA', '17/04/2013', 'F', '+243820088586', 'student_6ac89310d45ea5.82150513.png', 2026, '2026-10-09 09:09:04', 'KITETE', 'MEDECIN', 'ZAHABU', 'Commerçante', 'Q. MABANGA-SUD', 'Institut de Goma'),
(250, '202627212', 'NTEY', 'MUYESI', 'HAPPY', 'GOMA', '17/10/2011', 'F', '+243997790504', 'student_6ac893336db633.09897505.png', 2026, '2026-10-09 09:09:39', 'NGOMA', 'CHAUFFEUR', 'KITO', 'COMMERCANTE', 'Q. MAGANGA SUD', 'Institut de Goma'),
(251, '202627213', 'KIPOY', 'MFUMU', 'ROYAL', 'KINSHASA', '02/01/2012', 'M', '+243997771401', 'student_6ac8935c590b98.42832351.jpg', 2026, '2026-10-09 09:10:20', 'ROMBAUT', 'AGENT DE L\'ETAT', 'MUTABU', 'COMMERCANTE', 'Q. MURARA', 'Institut de Goma'),
(252, '202627214', 'KAHAMBU', 'MUHABURA', 'BAUDOUINE', 'GOMA', '21/06/2010', 'F', '+243997701015', 'student_6ac893a5a284b6.10673707.png', 2026, '2026-10-09 09:11:33', 'MUHABURA', 'ENSEIGNANT', 'AKSANTI', 'Couturière', 'Q. MABANGA-NORD', 'Institut de Goma'),
(253, '202627215', 'KABEDI', 'TSHILONDA', 'KERENE', 'GOMA', '09/05/2011', 'F', '+243982437979', 'student_6ac893ba3eb992.48406543.png', 2026, '2026-10-09 09:11:54', 'TSHILONDA', 'NUTRITIONNISTE', 'MBUYI', 'COUTURIERE', 'Q.KATINDO', 'INSTITUT DE GOMA'),
(254, '202627216', 'SALUFA', 'WANYA', 'EUNICE', 'GOMA', '03/10/2012', 'F', '+24393903060', 'student_6ac893cc102196.42913525.png', 2026, '2026-10-09 09:12:12', 'WANYA', 'LIBERAL', 'MWANGAZA', 'COMMERCANTE', 'Q. MURARA', 'Institut de Goma'),
(255, '202627217', 'AKILIMALI ', 'SHAMAVU', 'SAMMY', 'BUKAVU', '26/04/2011', 'M', '+243990918808', 'student_6ac89404854f54.62436018.jpg', 2026, '2026-10-09 09:13:08', 'SHAMAVU', 'COMMERCANT', 'AZIZA', 'COMMERANTE', 'Q. KATOYI', 'Institut de Goma'),
(256, '202627218', 'KAHAMBU', 'SABUNI', 'ESTHER', 'GOMA', '04/12/2009', 'F', '+243974185506', 'student_6ac8945dbfd370.99157027.png', 2026, '2026-10-09 09:14:37', 'SABUNI', 'CHAUFFEUR', 'RIZIKI', 'Commerçante', 'Q. VIRUNGA', 'INSTITUT VURUNGA QUARTIER'),
(257, '202627219', 'AKITOWA', 'KUSINZA', 'GLORIA', 'KINSHASA', '02/11/2009', 'F', '+243998956537', 'student_6ac8949c8ca474.86474255.png', 2026, '2026-10-09 09:15:40', 'KUSINZA', 'MEDECIN', 'NYAKABASA', 'COMMERCANTE', 'Q. MABANGA NORD', 'Institut de Goma'),
(258, '202627220', 'MWAMINI', 'ZIHINDULA', 'LAETITIA', 'GOMA', '03/11/2012', 'F', '+243991421620', 'student_6ac896c9475563.80526787.png', 2026, '2026-10-09 09:24:57', 'ZIHINDULA', 'COMMERCANT', 'MUNYERENKANA', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(259, '202627221', 'BANYANGA', 'BUTAKA', 'NEIGE', 'GOMA', '28/08/2010', 'F', '+243994068509', 'student_6ac896df57e306.26549415.png', 2026, '2026-10-09 09:25:19', 'BANYANGA', 'COMMERCANT', 'NOFA', 'COMMERCANTE', 'Q. MAJENGO', 'Institut de Goma'),
(260, '202627222', 'KERAKABO', 'KALIMWABENE', 'ESTHER', 'GOMA', '19/03/2013', 'F', '+243999767381', 'student_6ac896fd35e4e0.98256251.png', 2026, '2026-10-09 09:25:49', 'KERAKABO', 'GARDIEN', 'KATUNGU', 'Commerçante', 'Q. MABANGA-NORD', 'Institut de Goma'),
(261, '202627223', 'LUSIENSE', 'MUYESI', 'HOPE', 'GOMA', '25/10/2012', 'M', '°243981347539', 'student_6ac89732720450.57412297.jpg', 2026, '2026-10-09 09:26:42', 'MUYESI', 'CHAUFFEUR', 'REGINE', 'COMMERCA?TE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(262, '202627224', 'BAHATI', 'KABIONA', 'FIDELINE', 'GOMA', '03/03/2011', 'F', '+243978889115', 'student_6ac8979037c3a7.65692484.png', 2026, '2026-10-09 09:28:16', 'KABIONA', 'COMMERCANT', 'NEEMA', 'COMMERCANTE', 'Q. MAJENGO', 'Institut de Goma'),
(263, '202627225', 'SHABANI', 'LUMENA', 'MAYLIN', 'GOMA', '30/06/2012', 'M', '', 'student_6ac897afa33058.18933930.jpg', 2026, '2026-10-09 09:28:47', 'LUKAMBA', 'Commerçant', 'KAHINDO', 'Commerçante', 'Q. MABANGA-SUD', 'Institut de Goma'),
(264, '202627226', 'KASEREKA ', 'MBUGHEKI', 'DIVIN', 'GOMA', '22/07/2010', 'M', '+243992295362', 'student_6ac897c2b4bbf2.20873902.png', 2026, '2026-10-09 09:29:06', 'KAMBALE', 'MEDECIN', 'KABUYA', 'MEDECIN', 'Q. MABANGA NORD', 'Institut de Goma'),
(265, '202627227', 'NEPA', 'BENGANA', 'GLOIRE', 'KINDU', '30/06/2011', 'M', '+243974396486', 'student_6ac89851e21750.68142799.jpg', 2026, '2026-10-09 09:31:29', 'NEPA', 'COMMISSIONNAIRE', 'NUMBI', 'MENAGERE', 'Q. MIKENO', 'Institut de Goma'),
(266, '202627228', 'KATUNGU ', 'KENZA', 'BENEDICTE', 'GOMA', '23/10/2012', 'F', '+243994150000', 'student_6ac8986e165a68.80493487.png', 2026, '2026-10-09 09:31:58', 'KATEMBO', 'AGENT DE LA BANQUE', 'MABOTI', 'COMMERCANTE', 'Q. MURARA', 'Institut de Goma'),
(267, '202627229', 'MUTCHINDI', 'BYENDA', 'IBRAHIM', 'GOMA', '24/04/2011', 'M', '+243993301106', 'student_6ac898c7b284e4.62292635.jpg', 2026, '2026-10-09 09:33:27', 'AIME', 'Commerçant', 'CECILE', 'Commerçante', 'Q. KATINDO', 'Institut de Goma'),
(268, '202627230', 'WASINGYA', 'LWANZO', 'GEORGETTE', 'GOMA', '22/11/2012', 'F', '+243993762255', 'student_6ac898de1dca50.73693435.png', 2026, '2026-10-09 09:33:50', 'KAMBALE', 'COMMERCANT', 'MUGHOLE', 'COMMERCANTE', 'Q.MABANGA SUD', 'INSTITUT MONT GOMA'),
(269, '202627231', 'MUGISHA', 'KATSHUKI', 'NICOLAS', 'JOMBA', '06/08/2010', 'M', '+243998816487', 'student_6ac898e5d5d2c9.28783072.jpg', 2026, '2026-10-09 09:33:57', 'KATSHUKI', 'AGENT DE L\'ETAT', 'MAMY', 'LIBERAL', 'Q. MABANGA SUD', 'Institut Uzima'),
(270, '202627232', 'MWICHO', 'MUHIMA', 'ELISHA', 'GOMA', '02/06/2011', 'M', '+243976884115', 'student_6ac8995eb06612.77196051.jpg', 2026, '2026-10-09 09:35:58', 'MWICHO', 'AGENT DE L\'ETAT', 'FAIDA', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(271, '202627233', 'MASIRI', 'BWIRA', 'JOSLINE', 'GOMA', '26/06/2013', 'F', '+243998821123', 'student_6ac89989a11fa2.85392113.png', 2026, '2026-10-09 09:36:41', 'MASIRI', 'LIBERALE', 'LUSHIKU', 'Commerçante', 'Q. MABANGA-SUD', 'INSTITUT MONT-GOMA'),
(272, '202627234', 'MUSHAGALUSA', 'RWANKUBA', 'ELIE', 'GOMA', '16/10/2009', 'M', '', 'student_6ac899b9824c80.31694887.jpg', 2026, '2026-10-09 09:37:29', 'RWANKUBA', 'COMMERCANT', 'TSHIBUGO', 'COMMERCANTE', 'Q. KATINDO', 'Institut de Goma'),
(273, '202627235', 'KAMBALE', 'LWANZO', 'JOHN', 'BUTEMBO', '05/05/2011', 'M', '+243973573037', 'student_6ac89a137d4e93.08832883.jpg', 2026, '2026-10-09 09:38:59', 'LWANZO', 'FONCTIONNAIRE', 'FURAHA', 'Couturière', 'Q. MURARA', 'Institut de Goma'),
(274, '202627236', 'MURHULA', 'MUSHEGERA', 'MOISE', 'GOMA', '17/11/2011', 'M', '+243991343223', 'student_6ac89a1cb95ec9.86991195.jpg', 2026, '2026-10-09 09:39:08', 'MUSHEGERA', 'COMMERCANT', 'BYAMUNGU', 'MENAGERE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(275, '202627237', 'NKURUNZIZA', 'BARINDA', 'MICKAEL', 'SAKE', '07/07/2009', 'M', '+243905079867', 'student_6ac89a49374048.02100963.jpg', 2026, '2026-10-09 09:39:53', 'BARINDA', 'MILITAIRE', 'VUMILIA', 'COMMERCANTE', 'Q. MAPENDO', 'Institut de Goma'),
(276, '202627238', 'RIZIKI', 'BAGULA', 'ARCHANGE', 'BUKAVU', '02/12/2012', 'F', '+243978110767', 'student_6ac89a92cbc5b9.28818128.png', 2026, '2026-10-09 09:41:06', 'BAGULA', 'COMMERCANT', 'BERNADETTE', 'LIBERAL', 'Q. MABANGA SUD', 'Institut de Goma'),
(277, '202627239', 'SHIMIRAY', 'MBULA', 'MARTIN', 'GOMA', '02/05/2011', 'M', '+243994974280', 'student_6ac89adcd30900.03186187.jpg', 2026, '2026-10-09 09:42:20', 'KUBUYA', 'PASTEUR', 'MWAVITA', 'Commerçante', 'Q. MABANGA-SUD', 'Institut de Goma'),
(278, '202627240', 'ISHARA', 'BYAMUNGU', 'ABIGAEL', 'GOMA', '13/08/2012', 'F', '+243972657662', 'student_6ac89b4bf2cdb9.49201439.png', 2026, '2026-10-09 09:44:11', 'BYAMUNGU', 'MENUISIER', 'NGONGO', 'COMMERCANTE', 'Q.KATINDO', 'INSTITUT DE GOMA'),
(279, '202627241', 'BINDU', 'LUKONGE', 'RICKY', 'GOMA', '08/01/2012', 'M', '+243976123126', 'student_6ac89ba64b1d04.24012933.jpg', 2026, '2026-10-09 09:45:42', 'BAHATI', 'AGENT DE L\'ETAT', 'NSIMIRE', 'COUTURIERE', 'Q. MUIRARA', 'Institut de Goma'),
(280, '202627242', 'MAISHA', 'MUKOBYA', 'IMPERATRICE', 'KINDU', '08/03/2012', 'F', '+243960641083', 'student_6ac89be88217e1.77884000.png', 2026, '2026-10-09 09:46:48', 'WABANZA', 'CREUSEUR MINIER', 'KABUKA', 'Commerçante', 'Q. MAJENGO', 'Institut de Goma'),
(281, '202627243', 'AMANI ', 'MUKWEMBE', 'GHISLAIN', 'WALIKALE', '30/05/2012', 'M', '+243826134582', 'student_6ac89bf2d76983.17131494.jpg', 2026, '2026-10-09 09:46:58', 'RAMAZANI', 'COMMERCANT', 'MWINYI', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(282, '202627244', 'NEEMA', 'IYAKAREMYE', 'AIMERANCE', 'RUTSHURU', '25/01/2011', 'F', '+243992092419', 'student_6ac89c830f0001.67542371.png', 2026, '2026-10-09 09:49:23', 'IYAKAREMYE', 'COMMERCANT', 'N\'NEZA', 'COMMERCANTE', 'Q. KAHEMBE', 'Institut Maendeleo'),
(283, '202627245', 'NGABOYEKA', 'NURU', 'ISRAEL', 'GOMA', '13/08/2013', 'M', '+243998882203', 'student_6ac89c89c29396.04852050.jpg', 2026, '2026-10-09 09:49:29', 'NGABOYEKA', 'AGENT DE L\'ETAT', 'SABURO', 'COMMERCANTE', 'Q.HIMBI', 'COLLEGE PROFESSEUR MIDAGU'),
(284, '202627246', 'FEZA', 'KARUNGU', 'ORNELLA', 'GOMA', '04/04/2012', 'F', '+243974858389', 'student_6ac89cb5d03497.59767506.png', 2026, '2026-10-09 09:50:13', 'MAYUWANO', 'Commerçant', 'ANONCIATA', 'MENAGERE', 'Q. MIKENO', 'INSTITUT SAINT JOSEPH'),
(285, '202627247', 'FATUMA', 'BUUNDA', 'SARAH', 'GOMA', '10/09/2011', 'F', '+243970919232', 'student_6ac89cb9548777.25456820.png', 2026, '2026-10-09 09:50:17', 'MWAKAMWEMA', 'MEDECIN', 'FATUMA', 'COMMERCANTE', 'Q. KASIKA', 'Institut de Goma'),
(286, '202627248', 'PALUKU', 'KALWAHALI', 'GEDEON', 'GOMA', '30/06/2013', 'M', '+243997780934', 'student_6ac89d44a4a5d5.95596377.jpg', 2026, '2026-10-09 09:52:36', 'KAMBALE', 'MENUISIER', 'BARAKA', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut Mikeno NC'),
(287, '202627249', 'KABALA', 'SADIKI', 'JODELLE', 'GOMA', '11/11/2011', 'F', '', 'student_6ac89da41ec071.38569718.png', 2026, '2026-10-09 09:54:12', 'MUSSA', 'AVOCAT', 'YOHA', 'MENAGERE', 'Q. LES VOLCANS', 'INSTITUT ZANNER'),
(288, '202627250', 'TSHISHI', 'TAMBWE', 'LAURENT', 'GOMA', '29/11/2012', 'M', '+243970515172', 'student_6ac89dcc762f26.88522034.jpg', 2026, '2026-10-09 09:54:52', 'NYINDU', 'CHAUFFEUR', 'MUJINGA', 'COMMERCANTE', 'Q.LES VOLCANS', 'INSTITUT DE GOMA'),
(289, '202627251', 'AKONKWA', 'SAFARI', 'RAPHAEL', 'MINOVA', '01/03/2013', 'M', '+243999420814', 'student_6ac89dcd58dbc9.08119309.jpg', 2026, '2026-10-09 09:54:53', 'MUHIZI', 'HUMANITAIRE', 'KANYERE', 'COMMERCANTE', 'Q. KASIKA', 'Institut Mugunga'),
(290, '202627252', 'OMARI', 'EMUNGU', 'BONIFACE', 'KINDU', '10/04/2011', 'M', '+243977910060', 'student_6ac89e047f00c5.15110236.jpg', 2026, '2026-10-09 09:55:48', 'OMARI', 'AVOCAT', 'MANGAZA', 'MENAGERE', 'Q. KASIKA', 'Institut Muzizi'),
(291, '202627253', 'ANIFA', 'SALMINA', 'MICHAELLA', 'KINDU', '16/06/2012', 'F', '', 'student_6ac89e6aed5232.80647499.png', 2026, '2026-10-09 09:57:30', 'NDRABU', 'Commerçant', 'NOTIA', 'Commerçante', 'Q. MAPENDO', 'Institut de Goma'),
(292, '202627254', 'BUNGANZEMI', 'MISSA', 'TATIANA', 'GOMA', '11/11/2011', 'F', '+243974647652', 'student_6ac89ea5613e07.16917592.png', 2026, '2026-10-09 09:58:29', 'BUNGANZEMI', 'POLICIER', 'KAHAMBU', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(293, '202627255', 'REHEMA', 'LUBUTO', 'ABIGAEL', 'GOMA', '22/09/2010', 'F', '+243999844647', 'student_6ac89ec184c583.61622587.png', 2026, '2026-10-09 09:58:57', 'LUBUTO', 'AGENT DE L\'ETAT', 'KUBUYA', 'COMMERCANTE', 'Q. HIMBI', 'Institut de Goma'),
(294, '202627256', 'KAVIRA', 'LAYLAY', 'URSILE', 'GOMA', '15/10/2013', 'F', '+243994167001', 'student_6ac89efe862918.21626836.png', 2026, '2026-10-09 09:59:58', 'MUHINDO', 'ELECTRICIEN', 'SHUKURU', 'DMEDECIN', 'Q.MURARA', 'INSTITUT DE GOMA'),
(295, '202627257', 'KAKIRA', 'CIKURU', 'GABRIEL', 'GOMA', '19/12/2012', 'M', '+243901608324', 'student_6ac89f29c972b2.20926745.jpg', 2026, '2026-10-09 10:00:41', 'KASI', 'LIBERALE', 'BALAGA', 'MENAGERE', 'Q. MAPENDO', 'Institut de Goma'),
(296, '202627258', 'FURAHA', 'KAVUKO', 'ESTHER', 'GOMA', '26/08/2013', 'F', '+243990952253', 'student_6ac89f8b958b40.84181984.png', 2026, '2026-10-09 10:02:19', 'BAHATI', 'INGENIEUR', 'SIFA', 'COMMERCANTE', 'Q. LES VOLCANS', 'Institut de Goma'),
(297, '202627259', 'KAHINDO', 'FEPRODI', 'HAPPY', 'KINSHASA', '24/08/2013', 'F', '', 'student_6ac8a0074c43e5.34121430.png', 2026, '2026-10-09 10:04:23', 'KAMBALE', 'HUMANITAIRE', 'BASEME', 'LIBERAL', 'Q. MAJENGO', 'CS LA FONTAINE'),
(298, '202627260', 'USHINDI', 'BYIRINGIRO', 'SAGE', 'GOMA', '01/06/2011', 'M', '+243844238724', 'student_6ac8a00ce45c05.31660073.jpg', 2026, '2026-10-09 10:04:28', 'BYIRINGIRO', 'Commerçant', 'JUSTINE', 'CAMBUSTE', 'Q. KASIKA', 'Institut de Goma'),
(299, '202627261', 'BINTI', 'BAHANULE', 'CHRISTELLE', 'GOMA', '08/03/2013', 'F', '+243976141068', 'student_6ac8a045921585.20438168.png', 2026, '2026-10-09 10:05:25', 'KAHINDO', 'LIBERAL', 'ZAWADI', 'COMMERCANTE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(300, '202627262', 'ASIFIWE ', 'ANGARUYE', 'MARIE', 'GOMA', '01/01/2013', 'F', '+243970973556', 'student_6ac8a04f7ddf70.14492550.png', 2026, '2026-10-09 10:05:35', 'NZABONIMPA', 'AGENT PREMIDIS', 'TWIZEYIMANA', 'MENAGERE', 'Q. MAJENGO', 'Institut de Goma'),
(301, '202627263', 'NKAMBULO', 'KITETE', 'YACINE', 'GOMA', '17/04/2013', 'F', '', 'student_6ac8a0ec71ae99.39914029.png', 2026, '2026-10-09 10:08:12', 'WAGUNIA', 'MEDECIN', 'ZAHABU', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(302, '202627264', 'NIKUZE', 'GATO', 'ESPERANCE', 'GOMA', '06/06/2013', 'F', '+243985821502', 'student_6ac8a1328677b6.02380989.png', 2026, '2026-10-09 10:09:22', 'NDIKUBWIMANA', 'ENSEIGNANT', 'DUSHIMIMANA', 'Commerçante', 'Q. NDOSHO', 'Institut de Goma'),
(303, '202627265', 'WEMA ', 'JUGUNYA', 'DORCAS', 'GOMA', '10/10/2013', 'F', '+243981770341', 'student_6ac8a1408453b7.21685189.png', 2026, '2026-10-09 10:09:36', 'JUGUNYA', 'COMMERCANT', 'NYIRAHABIMANA', 'COMMERCANTE', 'Q. MAPENDO', 'Institut Saint Joseph'),
(304, '202627266', 'BARAKA ', 'LUENDO', 'BENOIT', 'GOMA', '11/03/2011', 'M', '+243987161668', 'student_6ac8a1ba83a896.43640707.jpg', 2026, '2026-10-09 10:11:38', 'KANOO', 'FONCTIONNAIRE', 'KAVIRA', 'Commerçante', 'Q. MABANGA-SUD', 'Institut de Goma'),
(305, '202627267', 'MUSAGI', 'OMARI', 'MICHEL', 'GOMA', '21/06/2012', 'M', '+243995473560', 'student_6ac8a1d324b4e4.17950399.jpg', 2026, '2026-10-09 10:12:03', 'OMARI', 'AVOCAT', 'MANGAZA', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(306, '202627268', 'MUREKEZI', 'BARAKA', 'JOHNSON', 'GOMA', '26/04/2015', 'M', '+243891599930', 'student_6ac8a24981bc60.06326967.jpg', 2026, '2026-10-09 10:14:01', 'MUREKEZI', 'MEDECIN', 'MWAMINI', 'MENAGERE', 'Q.BUJOVU', 'C.S. KWEZI'),
(307, '202627269', 'NARI', 'BWIKO', 'AUGUSTIN', 'GOMA', '08/01/2010', 'M', '+243993171290', 'student_6ac8a56cca2102.53643424.jpg', 2026, '2026-10-09 10:27:24', 'NARI', 'MANOEUVRE', 'JEANNE', 'LIBERALE', 'Q. MAJENGO', 'Institut de Goma'),
(308, '202627270', 'ALIMASI', 'TUMAINI', 'JOSIAS', 'GOMA', '10/10/2009', 'M', '+243971020318', 'student_6ac8a597902879.16057477.jpg', 2026, '2026-10-09 10:28:07', 'ALIMASI', 'LIBERAL', 'FULUKO', 'COMMERCANTE', 'Q. VIRUNGA', 'CS JOSUE TOM'),
(309, '202627271', 'USENI', 'ASSUMANI', 'EXAUCE', 'KISANGANI', '09/01/2008', 'M', '+243970049868', 'student_6ac8a5b0593e40.70526748.jpg', 2026, '2026-10-09 10:28:32', 'ASSUMANI', 'MENUISIER', 'ASINA', 'COMMERCANTE', 'Q. MURARA', 'Institut de Goma'),
(310, '202627272', 'KASEREKA', 'MASEHYI', 'DAVID', 'GOMA', '01/10/2009', 'M', '+243997794437', 'student_6ac8a6045eb0d0.15509336.jpg', 2026, '2026-10-09 10:29:56', 'MUSUBAO', 'LIBERALE', 'KATUNGU', 'Commerçante', 'Q. MURARA', 'Institut de Goma'),
(311, '202627273', 'AGANZE-RAGI', 'SHABISHIMBO', 'BRAVE', 'GOMA', '27/12/2011', 'M', '+243990317110', 'student_6ac8a6163848d3.60680048.jpg', 2026, '2026-10-09 10:30:14', 'SHABISHIMBO', 'ENSEIGNANT', 'FURAHA', 'AGENT DE L\'ETAT', 'Q.KYESHERO', 'INSTITUT DE GOMA'),
(312, '202627274', 'AGANZE', 'MUGOKERWA', 'JOSPIN', 'GOMA', '20/01/2010', 'M', '+243995526378', 'student_6ac8a65883bc30.67018069.jpg', 2026, '2026-10-09 10:31:20', 'MUGOKERWA', 'ENSEIGNANT', 'BEATRICE', 'COMMERCANTE', 'Q. NDOSHO', 'Institut de Goma'),
(313, '202627275', 'MUTEULE', 'MUNGUIKO', 'ANSWER', 'GOMA', '05/01/2010', 'M', '+243995398129', 'student_6ac8a69ae02344.10532171.jpg', 2026, '2026-10-09 10:32:26', 'MUNGUIKO', 'CHAUFFEUR', 'KIPENDO', 'Commerçante', 'Q. KASIKA', 'Institut de Goma'),
(314, '202627276', 'BARAKA', 'MWESHA', 'RODRIGUE', 'GOMA', '04/12/2008', 'M', '+243971415549', 'student_6ac8a6a9aed875.14067577.jpg', 2026, '2026-10-09 10:32:41', 'MWESHA', 'AGENT DE L\'OVG', 'NSIMIRE', 'COMMERCANTE', 'VILLAGE RUKOKO / KIHISI', 'Institut Don Bosco'),
(315, '202627277', 'MURHULA', 'MUNGANGA', 'EMMANUEL', 'GOMA', '25/12/2011', 'M', '+243905053312', 'student_6ac8a723b877e8.27001948.jpg', 2026, '2026-10-09 10:34:43', 'MINANI', 'COMMERCANT', 'BWANAKA', 'CAMBUSTE', 'Q. MAPENDO', 'Institut de Goma'),
(316, '202627278', 'MUYISA', 'MIHIMBI', 'GEREMIE', 'KISANGANI', '04/04/2009', 'M', '+24391414987', 'student_6ac8a72cd5a400.82857408.jpg', 2026, '2026-10-09 10:34:52', 'KULE', 'INGENIEUR', 'MASIKA', 'COMMERCANTE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(317, '202627279', 'FIKIRI', 'SHEKE', 'KEVIN', 'KISANGANI', '05/01/2009', 'M', '+243974278246', 'student_6ac8a7cda27ed7.22688177.jpg', 2026, '2026-10-09 10:37:33', 'MUSSA', 'LABORANTIN MINIER', 'SANDRA', 'Commerçante', 'Q. KASIKA', 'C.S KABA'),
(318, '202627280', 'KAMBALE', 'VWAKYA', 'ESAIE', 'BUTEMBO', '22/07/2009', 'M', '+243816322144', 'student_6ac8a7e52486a6.12800642.jpg', 2026, '2026-10-09 10:37:57', 'KANGITSI', 'COMMERCANT', 'MASIKA', 'COMMERCANTE', 'Q. MABANGA SUD', 'CS GRADIEU'),
(319, '202627281', 'BAHATI', ' MUGUGU', 'GHISLAIN', 'GOMA', '22/06/2010', 'M', '+243970054828', 'student_6ac8a810168ef6.65673631.jpg', 2026, '2026-10-09 10:38:40', 'BAHATI', 'HUMANITAIRE', 'KALINDA', 'COMMERCANTE', 'Q. HIMBI1', 'Institut de Goma'),
(320, '202627282', 'BISIMWA', 'BALOLE', 'GHISLAIN', 'GOMA', '18/01/2010', 'M', '+243977555835', 'student_6ac8a8183f1051.20820697.jpg', 2026, '2026-10-09 10:38:48', 'BALOLE', 'COMMERCANT', 'BAGALWA', 'COMMERCANTE', 'Q.KATOYI', 'INSTITUT MAJENGO'),
(321, '202627283', 'KAVUNE', 'GATSIMBANYI', 'JOSPIN', 'GOMA', '18/08/2010', 'M', '+243995516104', 'student_6ac8a87a4c6991.41228804.jpg', 2026, '2026-10-09 10:40:26', 'KAVUNE', 'INGENIEUR', 'JOSEPHINE', 'Commerçante', 'Q. BUJOVU', 'Institut de Goma'),
(322, '202627284', 'KALEBO', 'ODRI', 'CHRISTIAN', 'GOMA', '23/12/2009', 'M', '', 'student_6ac8a87e19fd17.49219367.jpg', 2026, '2026-10-09 10:40:30', 'ODRI', 'COMMERCANT', 'KABUMBA', 'COMMERCANTE', 'Q. KASIKA', 'Institut de Goma'),
(323, '202627285', 'KATEMBO', 'MUSAVULI', 'ELIE', 'GOMA', '23/02/2008', 'M', '+243992102039', 'student_6ac8a8f1cf0287.96448330.jpg', 2026, '2026-10-09 10:42:25', 'KAKULE', 'CHAUFFEUR', 'KATUNGU', 'COMMERCANTE', 'Q.HIMBI', 'INSTITUT DE GOMA'),
(324, '202627286', 'BANYENE', 'HANGI', 'JUNIOR', 'GOMA', '26/02/2010', 'M', '+243995521848', 'student_6ac8a90fa140d2.40565939.jpg', 2026, '2026-10-09 10:42:55', 'HANGI', 'CHAUFFEUR', 'KABISA', 'COMMERCANTE', 'Q. MURARA', 'GST Kamanyola'),
(325, '202627287', 'ALI', 'WARAMAZANI', 'FIDELE', 'GOMA', '27/04/2012', 'M', '+243971937233', 'student_6ac8a9614373c9.79518813.jpg', 2026, '2026-10-09 10:44:17', 'SAIDI', 'ENSEIGNANT', 'KASUKU', 'Commerçante', 'Q. KATINDO', 'Institut de Goma'),
(326, '202627288', 'BIRINDWA', 'CHEUSI', 'MAGUY', 'GOMA', '11/04/2010', 'F', '+243994188527', 'student_6ac8a9fb9f5295.87355244.png', 2026, '2026-10-09 10:46:51', 'BIRINDWA', 'ELECTRICIEN EN AUTOMOBILE', 'KAVIRA', 'HUMANITAIRE', 'Q. MABANGA SUD', 'Institut de Goma'),
(327, '202627289', 'HERI', 'SEBURO', 'BONHEUR', 'GOMA', '02/08/2010', 'M', '+243997285449', 'student_6ac8aa119134f7.94013709.jpg', 2026, '2026-10-09 10:47:13', 'SEBURO', 'GEOLOGUE', 'MAZIRANE', 'COMMERCANTE', 'Q. MURARA', 'Institut de Goma'),
(328, '202627290', 'MUHINDO', 'MULYATA', 'MAURICE-GREVICE', 'GOMA', '14/02/2009', 'M', '+243999920585', 'student_6ac8aa28cd0e42.88108796.jpg', 2026, '2026-10-09 10:47:36', 'KAMBALE', 'HUMANITAIRE', 'BUSHISHI', 'Commerçante', 'Q. KATINDO', 'Institut de Goma'),
(329, '202627291', 'MUSHAGALUSA', 'MULUMEODERWA', 'JOSUE', 'GOMA', '20/06/2009', 'M', '+243973888307', 'student_6ac8aa429a69d9.73824678.jpg', 2026, '2026-10-09 10:48:02', 'MULUMEODERWA', 'AGENT R V A', 'NABINTU', 'COMMERCANTE', 'Q.MURARA', 'C.S. MULEZI'),
(330, '202627292', 'AMANI', 'MANEGU', 'VICTOIRE', 'RUTSHURU', '09/09/2009', 'M', '+243973407096', 'student_6ac8aabb0bf315.04757034.jpg', 2026, '2026-10-09 10:50:03', 'MANEGU', 'AGENT DE L\'ETAT', 'MAHESHE', 'MEDECIN', 'Q. KATINDO', 'Institut de Goma'),
(331, '202627293', 'SHEKE', 'RUBAMBIZA', 'CHRISTIAN', 'GOMA', '14/07/2005', 'M', '+243994564117', 'student_6ac8aaca8ddf26.65816584.jpg', 2026, '2026-10-09 10:50:18', 'KANENE', 'INGENIEUR', 'ZAWADI', 'COMMERCANTE', 'TURUNGA', 'Institut de Goma'),
(332, '202627294', 'AKSANTI', 'SHAMAVU', 'DIEUMERCI', 'BUKAVU', '08/03/2009', 'M', '+243990918808', 'student_6ac8aadb6b1c18.74520884.jpg', 2026, '2026-10-09 10:50:35', 'SHAMAVU', 'Commerçant', 'AZIZA', 'Commerçante', 'Q. HIMBI', 'C.S LES AIGLONS'),
(333, '202627295', 'KIMBUNDA', 'KANGELA', 'FLORIBERT', 'WALIKALE', '13/04/2010', 'M', '+243964695980', 'student_6ac8ab3fcda809.84150977.jpg', 2026, '2026-10-09 10:52:15', 'MANZEKELE', 'LIBERAL', 'WAMUNZILA', 'COMMERCANTE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(334, '202627296', 'MWENGE', 'BAKULU', 'EXAUCE', 'GOMA', '21/03/2009', 'M', '+243982370475', 'student_6ac8ab82bff4f7.92662704.jpg', 2026, '2026-10-09 10:53:22', 'BAKULU', 'Commerçant', 'MWAMINI', 'Commerçante', 'Q. TURUNGA', 'Institut de Goma'),
(335, '202627297', 'NSENGIYUMVA', 'UWIRINDA', 'DAVID', 'JOMBA', '26/04/2008', 'M', '+243840211260', 'student_6ac8ab86753636.31295723.jpg', 2026, '2026-10-09 10:53:26', 'UWIRINDA', 'CULTIVATEUR', 'NYIRAZANA', 'COMMERCANTE', 'Q. MAJENGO', 'Institut de Goma'),
(336, '202627298', 'MULEMBERI', 'MUHINDO', 'RAPHAEL', 'GOMA', '10/10/2010', 'M', '+243991330404', 'student_6ac8ab8da0a723.05514772.jpg', 2026, '2026-10-09 10:53:33', 'MUZON ', 'ENTREPRENEUR', 'KABUO', 'COMMERCANTE', 'Q. MURARA', 'Institut de Goma'),
(337, '202627299', 'AKONKWA', 'MULOBA', 'JOSEPH', 'LUBERO', '14/07/2010', 'M', '+243997158359', 'student_6ac8ac3ab27404.45358150.jpg', 2026, '2026-10-09 10:56:26', 'MULOBA', 'HUMANITAIRE', 'BASUBI', 'COMMERCANTE', 'Q. KATINDO', 'Institut de Goma'),
(338, '202627300', 'MUHINDO', 'MUGANZA', 'JOSUE', 'GOMA', '24/08/2010', 'M', '+243995015133', 'student_6ac8ac3f0cae98.61488197.jpg', 2026, '2026-10-09 10:56:31', 'MUGANZA', 'ENTREPRENEUR', 'FURAHA', 'COMMERCANTE', 'Q. HIMBI', 'Institut de Goma'),
(339, '202627301', 'BYENDA', 'MPOZEMBIZI', 'BARTH', 'GOMA', '24/08/2012', 'M', '+243981428237', 'student_6ac8ac50e447b9.79774600.jpg', 2026, '2026-10-09 10:56:48', 'KAPALATA', 'ENTREPRENEUR', 'MABI', 'Commerçante', 'Q. MABANGA-NORD', 'Institut de Goma'),
(340, '202627302', 'MUNYERENKANA', 'MUNIHUZI', 'CHARLINE', 'GOMA', '15/05/2009', 'F', '+243983327332', 'student_6ac8ac53ee0e47.71310897.png', 2026, '2026-10-09 10:56:51', 'MUNIHUZI', 'ENSEIGNANT', 'NDENGEYI', 'COMMERCANTE', 'Q.KASIKA', 'INSTITUT DE GOMA'),
(341, '202627303', 'KALAMBAY', 'BINENE', 'SIMEON', 'MBUJIMAYI', '23/07/2008', 'M', '+243992367764', 'student_6ac8acefa6b571.85840524.jpg', 2026, '2026-10-09 10:59:27', 'BINENE ILUNGA', 'ENTREPRENEUR', 'MBUYI', 'COMMERCANTE', 'Q. KASIKA', 'Institut de Goma'),
(342, '202627304', 'MUGISHA', 'MAZIRANE', 'BRAYAN', 'GOMA', '13/05/2011', 'M', '+24396999501', 'student_6ac8add16457e7.44589062.jpg', 2026, '2026-10-09 11:03:13', 'MAZIRANE', 'Commerçant', 'JACQUELINE', 'Commerçante', 'Q. HIMBI', 'INSTITUT ISIDORE BAKANJA'),
(343, '202627305', 'MURHULA', 'NGEREZA', 'KENNEDY', 'GOMA', '01/03/2011', 'M', '+243993755481', 'student_6ac8addeceee97.71009370.jpg', 2026, '2026-10-09 11:03:26', 'NGUBIRE', 'COMMISSIONNAIRE', 'MAPATANO', 'COMMERCANTE', 'Q. VIRUNGA', 'Institut de Goma'),
(344, '202627306', 'KAPALATA', 'SADIKI', 'MOISE', 'GOMA', '12/05/2011', 'M', '+243993810418', 'student_6ac8adf8bf67e6.39862136.jpg', 2026, '2026-10-09 11:03:52', 'SADIKI', 'AGENT DE L\'ETAT', 'MINEENE', 'MENAGERE', 'Q. MURARA', 'Institut de Goma'),
(345, '202627307', 'MASIKA', 'KAVAKWA', 'IRENE', 'BUTA', '19/06/2011', 'F', '+243', 'student_6ac8ae4ce45f17.50370243.png', 2026, '2026-10-09 11:05:16', 'KAKULE', 'INFIRMIER', 'DAKO', 'COUTURIERE', 'Q.MAJENGO', 'INSTITUT ASIFIWA'),
(346, '202627308', 'TUMAINI', 'KASHEMWA', 'HARLENE', 'GOMA', '16/10/2012', 'F', '+243993450411', 'student_6ac8ae9f2f9f91.16909999.jpg', 2026, '2026-10-09 11:06:39', 'KASHEMWA', 'COMMERCANT', 'BAGALWA', 'COMMERCANTE', 'Q. HIMBI', 'Lycée Saint URSUL'),
(347, '202627309', 'SHABANI', 'NASIBU', 'DJIBRIL', 'GOMA', '11/11/2011', 'M', '+243812172318', 'student_6ac8aebb4d6e36.35142765.jpg', 2026, '2026-10-09 11:07:07', 'NASIBU', 'Commerçant', 'LABLONDE', 'Commerçante', 'Q. MABANGA-SUD', 'INSTITUT SAINT-ANDRE'),
(348, '202627310', 'BILUGE ', 'AMANI ', 'DAVID', 'GOMA', '24/06/2010', 'M', '+243973780241', 'student_6ac8aecebdb706.56421023.jpg', 2026, '2026-10-09 11:07:26', 'CHUBIRA', 'COMMERCANT', 'KABUZIZI', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut Uzima'),
(349, '202627311', 'FAIDA', 'BISIMWA', 'NOELLA', 'GOMA', '25/12/2012', 'F', '+243999453269', 'student_6ac8af7842e8a5.79305668.png', 2026, '2026-10-09 11:10:16', 'BISIMWA', 'COMMERCANT', 'KATAKA', 'COMMERCANTE', 'Q.MAPENDO', 'INSTITUT DE GOMA'),
(350, '202627312', 'LOFEMBA', 'BIRIKO', 'THIERRY', 'GOMA', '10/12/2011', 'M', '+243995703880', 'student_6ac8afb5b77b05.58014415.jpg', 2026, '2026-10-09 11:11:17', 'RYSHENDE', 'Commerçant', 'LOFEMBA', 'HUMANITAIRE', 'Q. LES VOLCANS', 'Institut de Goma'),
(351, '202627313', 'NYUNGU', 'KAKOTI', 'JULIEN', 'GOMA', '15/02/2011', 'M', '+243998771177', 'student_6ac8b06a9d2753.37696767.jpg', 2026, '2026-10-09 11:14:18', 'NYUNGU', 'COMMISSIONNAIRE', 'MUKIMBIRA', 'COMMERCANTE', 'Q. KASIKA', 'Institut de Goma'),
(352, '202627314', 'MUSIMWA ', 'CHISHIBANJI', 'MARLENE', 'GOMA', '13/04/2013', 'F', '+243833327954', 'student_6ac8b06ee31cc8.98263799.png', 2026, '2026-10-09 11:14:22', 'CHISHIBANJI', 'OPERATEUR MINIER', 'CHAKUPEWA', 'COMMERCANTE', 'Q. VIRUNGA', 'Institut Zawadi'),
(353, '202627315', 'BAHONZE', 'SHABANI', 'GRACE', 'GOMA', '18/12/2010', 'M', '+243988290124', 'student_6ac8b07809d1a3.15867220.jpg', 2026, '2026-10-09 11:14:32', 'BAHONZE', 'Commerçant', 'VIVIANE', 'Commerçante', 'Q. MIKENO', 'INSTITUT BYAHI'),
(354, '202627316', 'MPASA', 'KIKUNI', 'ELISABETH', 'LULINGU', '01/12/2012', 'F', '+243', 'student_6ac8b0dbb00207.36282521.png', 2026, '2026-10-09 11:16:11', 'KIKUNI', 'MEDECIN', 'SHINDANO', 'MENAGERE', 'Q.MAPENDO', 'INSTITUT DE GOMA'),
(355, '202627317', 'ASIFIWE', 'CHINIGA ', 'DORCAS', 'GOMA', '08/03/2011', 'F', '+243990413043', 'student_6ac8b14280b958.52954356.png', 2026, '2026-10-09 11:17:54', 'CHINIGA', 'COMMERCANT', 'TINA', 'MENAGERE', 'Q. NDOSHO', 'CS Saint Jean Marie Vianney'),
(356, '202627318', 'FEZA ', 'RAMAZANI', 'SMAYA', 'WALIKALE', '23/03/2010', 'F', '+243811429615', 'student_6ac8b14c426479.17808193.png', 2026, '2026-10-09 11:18:04', 'RAMAZANI', 'COMMERCANT', 'KANDOZI', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut Uzima'),
(357, '202627319', 'MUTUMBI', 'SALMA', 'THERESE', 'MANIEMA', '16/10/2011', 'F', '+243975569654', 'student_6ac8b1520a1908.37122948.png', 2026, '2026-10-09 11:18:10', 'MUTUMBI', 'DOCTEUR', 'UNIQUE', 'Commerçante', 'Q. LES VOLCANS', 'Institut de Goma'),
(358, '202627320', 'SAFARI', 'MUGOROZI', 'ANGEL', 'GOMA', '13/11/2013', 'F', '+243', 'student_6ac8b1f17f4804.64520447.png', 2026, '2026-10-09 11:20:49', 'SAFARI', 'QUINCAILLEUR', 'SAKINA', 'COMMERCANTE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(359, '202627321', 'IMARA', 'KUBUYA', 'STEPHANIE', 'GOMA', '12/05/2012', 'F', '+243994331933', 'student_6ac8b1fee56194.22355915.png', 2026, '2026-10-09 11:21:02', 'KUBUYA', 'Commerçant', 'LUKONGE', 'Couturière', 'Q. MABANGA-SUD', 'Institut de Goma'),
(360, '202627322', 'KAVIRA ', 'TSONGO', 'LOUANGE', 'GOMA', '20/02/2012', 'F', '+243998761908', 'student_6ac8b2076ee615.37363239.png', 2026, '2026-10-09 11:21:11', 'KAYENGA', 'MEDECIN', 'MASIKA', 'COMMERCANTE', 'Q. KAHEMBE', 'Institut de Goma'),
(361, '202627323', 'AKIMANA', 'NDABAHIMYE', 'BENITHA', 'GOMA', '12/12/2012', 'F', '+243970710876', 'student_6ac8b250c132d3.80627596.png', 2026, '2026-10-09 11:22:24', 'NDABAHIMYE', 'ENSEIGNANT', 'ICIMANIMPAYE', 'ENSEIGNANTE', 'Q. MAJENGO', 'Institut de Goma'),
(362, '202627324', 'SALUMU', 'ELELA', 'LEYLA', 'BUKAVU', '16/02/2012', 'F', '', 'student_6ac8b2c7f02a41.72165623.png', 2026, '2026-10-09 11:24:23', 'SALUMU', 'MEDECIN', 'KASONGO', 'MENAGERE', 'Q. MURARA', 'Institut de Goma'),
(363, '202627325', 'N\'ANSUBUGA', 'MUSOKE', 'SHEKINAH', 'GOMA', '11/12/2012', 'F', '+243970840618', 'student_6ac8b2ecc359a2.26300804.png', 2026, '2026-10-09 11:25:00', 'KYAZEE', 'PASTEUR', 'MUKAZIGIRA', 'Commerçante', 'Q. VIRUNGA', 'Institut de Goma'),
(364, '202627326', 'NYOTA', 'KAYUMBA', 'VERONIQUE', 'GOMA', '27/09/2012', 'F', '+243972092187', 'student_6ac8b31222b998.66084852.png', 2026, '2026-10-09 11:25:38', 'ZABUKINDO', 'COMMERCANT', 'FATUMA', 'COMMERCANTE', 'Q.MIKENO', 'INSTITUT DE GOMA'),
(365, '202627327', 'MUHINDO ', 'KENZA', 'DANIEL', 'GOMA', '05/12/2010', 'M', '+243994150000', 'student_6ac8b3401a8646.43774824.jpg', 2026, '2026-10-09 11:26:24', 'KATEMBO', 'CHANGEUR DES MONNAIES', 'MABOTI', 'COMMERCANTE', 'Q. MURARA', 'Institut de Goma'),
(366, '202627328', 'NKUBA', 'MAVUNA', 'RICHARD', 'GOMA', '20/11/2011', 'M', '+243974349884', 'student_6ac8b372aa2607.03337132.jpg', 2026, '2026-10-09 11:27:14', 'BAHATI', 'AGENT DE L\'ETAT', 'HANGI', 'MENAGERE', 'Q. MABANGA SUD', 'Institut de Goma'),
(367, '202627329', 'KAVIRA', 'VYAKUNO', 'CELINE', 'GOMA', '20/05/2012', 'F', '+243988266100', 'student_6ac8b40b412299.42885229.png', 2026, '2026-10-09 11:29:47', 'PALUKU', 'ENSEIGNANT', 'KAHAMBU', 'COMMERCANTE', 'Q.MAJENGO', 'INSTITUT DE GOMA'),
(368, '202627330', 'CIZA', 'ZIHIMIRWE', 'EVELINE', 'BUKAVU', '30/12/2012', 'F', '', 'student_6ac8b430a63a42.48991580.png', 2026, '2026-10-09 11:30:24', 'ZIHIMIRWE', 'CHAUFFEUR', 'FURAHA', 'COMMERCANTE', 'Q. MURARA', 'collège ADORA'),
(369, '202627331', 'WITANENE', 'KYSONYA', 'JOHN', 'KALIMA', '12/11/2010', 'M', '+243823081322', 'student_6ac8b4baed0529.72525488.jpg', 2026, '2026-10-09 11:32:42', 'KYSONYA', 'AGENT SAKIMA', 'LUHAVO', 'AGENT SAKIMA', 'Q. LES VOLCANS', 'INSTITUT TUPENDANE'),
(370, '202627332', 'NABINTU', 'BASHONGA', 'GRACE', 'GOMA', '02/09/2012', 'F', '+243', 'student_6ac8b58f034fe7.30378855.png', 2026, '2026-10-09 11:36:15', 'BASHONGA', 'SANS', 'BIRALI', 'COMMERCA?TE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(371, '202627333', 'ZABIBU', 'RUKENGEZA', 'GRACE', 'KALEMI', '12/02/2013', 'F', '+243977441733', 'student_6ac8b59918e754.10259624.png', 2026, '2026-10-09 11:36:25', 'RUKENGEZA', 'Commerçant', 'SALIMA', 'Commerçante', 'Q. MABANGA-SUD', 'Institut de Goma'),
(372, '202627334', 'AMISI', 'MUGERWA', 'SHARIFAH', 'GOMA', '05/07/2012', 'F', '+243854043628', 'student_6ac8b5a12835c9.14826740.png', 2026, '2026-10-09 11:36:33', 'MUGERWA', 'COMMERCANT', 'MADINA', '', 'Q. LES VOLCANS', 'Institut de Goma'),
(373, '202627335', 'KAHINDO', 'KAOMA', 'HEUREUSE', 'MWESO', '02/12/2012', 'F', '+243973963816', 'student_6ac8b646292d29.32778185.png', 2026, '2026-10-09 11:39:18', 'MUPIRA', 'ENSEIGNANT', 'MIHAKO', 'ENSEIGNANTE', 'Q. NGANGI III', 'Institut Walikale'),
(374, '202627336', 'JIBU', 'MUHINDO', 'ISAAC', 'KIBUMBA', '18/08/2011', 'M', '+243973234014', 'student_6ac8b6830374a6.64746788.jpg', 2026, '2026-10-09 11:40:19', 'MUHINDO', 'LIBERAL', 'DANSILA', 'COMMERCANTE', 'Q. MAJENGO', 'Institut de Goma'),
(375, '202627337', 'MAROY', 'NGOY', 'JOYCE', 'KINSHASA', '13/02/2009', 'F', '+243892035012', 'student_6ac8b69b2cedc0.52040271.png', 2026, '2026-10-09 11:40:43', 'MAROY', 'AVOCAT', 'MWANANTEBA', 'Commerçante', 'Q. VIRUNGA', 'Institut de Goma'),
(376, '202627338', 'PIA', 'MUSELEMU', 'EMMANUEL', 'GOMA', '28/11/2012', 'M', '+243993924089', 'student_6ac8b6bc3eb516.35419385.jpg', 2026, '2026-10-09 11:41:16', 'KIBUNDILA', 'LIBERAL', 'RAMAZANI', 'COMMERCANTE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(377, '202627339', 'KITO', 'KITENGE', 'NADINE', 'GOMA', '25/12/2012', 'F', '+243992100023', 'student_6ac8b71ec642b3.21250418.png', 2026, '2026-10-09 11:42:54', 'KASINDI', 'AGENT A L\'AVIATION', 'BITANGALA', 'MENAGERE', 'Q. KATOYI', 'Institut de Goma'),
(378, '202627340', 'CIREZI', 'CIBANGU', 'REBECCA', 'GOMA', '09/11/2012', 'F', '+243994376514', 'student_6ac8b7457e5147.88558795.png', 2026, '2026-10-09 11:43:33', 'CIBANGU', 'MENUISIER', 'NEEMA', 'COMMERCANTE', 'Q. NGANGI II', 'Institut JIWE'),
(379, '202627341', 'KAKULE', 'BARAKA', 'WILFRIED', 'GOMA', '12/10/2012', 'M', '+243992795697', 'student_6ac8b7c89e3132.13901058.jpg', 2026, '2026-10-09 11:45:44', 'OLIVIER', 'HOTELIER', 'JOÊLLE', 'HOTELIERE', 'Q. MABANGA-SUD', 'INSTITUT MIKENO NC'),
(380, '202627342', 'AKSANTI', 'MWIRAKIZA', 'DIEUMERCI', 'IDJWI', '02/02/2012', 'M', '+243999630279', 'student_6ac8b7d2f20999.46505025.jpg', 2026, '2026-10-09 11:45:54', 'MWIRAKIZA', 'COMMERCANT', 'BORA', 'COMMERCANTE', 'Q.MABANGA SUD', 'INSTITUT MIKENO'),
(381, '202627343', 'AMINA ', 'WASSO', 'BEATRICE', 'BUKAVU', '19/10/2013', 'F', '+243993092782', 'student_6ac8b7ea4390b1.83894073.png', 2026, '2026-10-09 11:46:18', 'WASSO', 'COMMERCANT', 'MUGOLI', 'COMMERCANTE', 'Q. KASIKA', 'CS SALAMU'),
(382, '202627344', 'FURAHA', 'BATIRAMIRA', 'DORCAS', 'GOMA', '12/12/2011', 'F', '+243995085822', 'student_6ac8b7f3ad7482.73983975.png', 2026, '2026-10-09 11:46:27', 'BATIRAMIRA', 'COMMERCANT', 'MAPENDO', 'MENAGERE', 'Q. MABANGA SUD', 'Institut de Goma'),
(383, '202627345', 'MUZURI', 'LWANWA', 'ABIGAEL', 'GOMA', '10/03/2010', 'F', '+243993132629', 'student_6ac8b8566804a2.89122236.png', 2026, '2026-10-09 11:48:06', 'VICTOR LWANWA', 'Commerçant', 'NABINTU', 'Couturière', 'Q. KASIKA', 'Institut de Goma'),
(384, '202627346', 'NSIMIRE', 'SHERIA', 'JOVIALE', 'MWESO', '16/10/2011', 'F', '+243893823260', 'student_6ac8b8a3c43697.59028625.png', 2026, '2026-10-09 11:49:23', 'MABUTWA', 'AGENT DE L\'ETAT', 'ZAWADI', 'MENAGERE', 'Q. LES VOLCANS', 'Institut de Goma'),
(385, '202627347', 'NZIGIRE', 'MURHEBWA', 'CHRISTIVIE', 'GOMA', '10/10/2013', 'F', '+243990753506', 'student_6ac8b8ca931451.63108445.png', 2026, '2026-10-09 11:50:02', 'MURHEBWA', 'COMMERCANT', 'SHAMAMBA', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut Zanner'),
(386, '202627348', 'KASEREKA', 'KIWANZA', 'MIGUEL', 'RUTSHURU', '30/01/2011', 'M', '+243', 'student_6ac8b918efc217.79338929.jpg', 2026, '2026-10-09 11:51:20', 'KIWANZA', 'DOCTEUR', 'SERUNDORI', 'COMMERCANTE', 'Q.MURARA', 'INSTITUT MAENDELEO'),
(387, '202627349', 'OLAME', 'BAHOGWERE', 'DIEUMERCI', 'GOMA', '16/10/2012', 'M', '+243973491845', 'student_6ac8b94807b856.49470492.jpg', 2026, '2026-10-09 11:52:08', 'MONJA', 'SANS EMPLOI', 'CHANTAL', 'Commerçante', 'Q. VIRUNGA', 'INSTITUT MONT-GOMA'),
(388, '202627350', 'UWIMANA', 'HAKIZUMWAMI', 'JACQUELINE', 'RUTSHURU', '28/02/2013', 'F', '', 'student_6ac8b95792db67.17087477.png', 2026, '2026-10-09 11:52:23', 'HAKIZUMWAMI', '', 'NKUBA', '', 'Q. KATINDO', 'Lycée MAPEMA'),
(389, '202627351', 'NSIMIRE', 'WETEMWAMI', 'ALICE', 'GOMA', '06/05/2013', 'F', '+243990977971', 'student_6ac8b997c17582.58110436.png', 2026, '2026-10-09 11:53:27', 'WETEMWAMI', 'ENSEIGNANT', 'KAHAMBU', 'MENAGERE', 'VILLAGE NGANGI III', 'Institut Muzizi'),
(390, '202627352', 'AKONKWA', 'BISIMWA', 'JONAS', 'GOMA', '09/06/2013', 'M', '+243999780917', 'student_6ac8ba0e8cdc67.40529259.jpg', 2026, '2026-10-09 11:55:26', 'BISIMWA', 'ENSEIGNANT', 'RIZIKI', 'LIBERALE', 'Q. KATINDO', 'C.S LA REFERENCE'),
(391, '202627353', 'UWIMANIKUNDA', 'KIGABO', 'GENEREUSE', 'GOMA', '01/01/2009', 'F', '+243896558986', 'student_6ac8ba16b6a8c4.97545491.png', 2026, '2026-10-09 11:55:34', 'GASAZA', 'CONSTRUCTEUR', 'AHIMPAYE', 'COMMERCANTE', 'Q. NDOSHO', 'CS AMMDI'),
(392, '202627354', 'KABEYA', 'BULENGE', 'HENRIETTE', 'KASONGO', '05/12/2012', 'F', '+243814607556', 'student_6ac8ba4bd607c2.92718854.png', 2026, '2026-10-09 11:56:27', 'KABEYA', 'HUMANITAIRE', 'SADI', 'COMMERCANTE', 'Q. MABANGA NORD', 'Institut de Goma'),
(393, '202627355', 'BAENI', 'NGASHANI', 'CHRISTEVIE', 'GOMA', '23/06/2010', 'F', '+2439932631632', 'student_6ac8ba4e9f8891.58841362.png', 2026, '2026-10-09 11:56:30', 'BAENI', 'COMMERCANT', 'MAKUTA', 'COMMERCANTE', 'Q.MABANGA SUD', 'INSTITUT RUBAYA'),
(394, '202627356', 'KABUO ', 'KASANGA', 'LYDIA', 'BUTEMBO', '10/11/2011', 'F', '+243993001911', 'student_6ac8bad17f65a2.61722232.png', 2026, '2026-10-09 11:58:41', 'KASEREKA', 'CHAUFFEUR', 'KYAKIMWA', 'ENSEIGNANTE', 'Q. MABANGA NORD', 'Institut de Goma'),
(395, '202627357', 'ANSIMA', 'NTABOBA', 'CHANCE', 'GOMA', '28/06/2011', 'F', '+243977331010', 'student_6ac8bb19681570.02676976.png', 2026, '2026-10-09 11:59:53', 'KOKO', 'HUMANITAIRE', 'CHARLINE', 'MENAGERE', 'Q. LES VOLCANS', 'Institut de Goma'),
(396, '202627358', 'UWINEZA', 'KAKUMBA', 'JULIENNE', 'GOMA', '29/06/2011', 'F', '+24390565378', 'student_6ac8bb353de918.08399875.png', 2026, '2026-10-09 12:00:21', 'KAKUMBA', '', 'ASYA KATEMBO', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(397, '202627359', 'MWADI', 'BADIBANGA', 'MIRA', 'LUBUMBASHI', '14/02/2012', 'F', '+243991012869', 'student_6ac8bb78a27478.18604648.png', 2026, '2026-10-09 12:01:28', 'BADIBANGA', 'AGENT DE L\'ETAT', 'MUSA', 'COMMERCANTE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(398, '202627360', 'MUKANDIRWA', 'MUHIHIRWA', 'THETHE', 'GOMA', '12/05/2012', 'F', '+243972474229', 'student_6ac8bbab09d305.29298944.png', 2026, '2026-10-09 12:02:19', 'MUKANDIRWA', 'AGENT DE L\'ETAT', 'KISEMBE', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(399, '202627361', 'GATO', 'RUZINGE', 'ARNOLD', 'GOMA', '30/06/2011', 'M', '+243976878366', 'student_6ac8bd9c18d3c1.53060849.jpg', 2026, '2026-10-09 12:10:36', 'RUZINGE', 'AVOCAT', 'SAMVURA', 'ENSEIGNANTE', 'Q.VIRUNGA', 'INSTITUT DE GOMA'),
(400, '202627362', 'CHIKUBIRA', 'ARUNI', 'CALEB', 'GOMA', '07/07/2009', 'M', '+243987637838', 'student_6ac8bdab92dc32.91432459.jpg', 2026, '2026-10-09 12:10:51', 'AMANI', 'COMMERCANT', 'BUJIRIRI', 'COMMERCANTE', 'Q. KASIKA', 'Institut de Goma'),
(401, '202627363', 'FERUZI', 'MAZOMBO', 'EXPEDIE', 'GOMA', '09/11/2009', 'M', '+2439853881755', 'student_6ac8bdb336d259.51991570.jpg', 2026, '2026-10-09 12:10:59', 'MAZOMBO', 'FONCTIONNAIRE', 'MARIE', 'Commerçante', 'Q. MURARA', 'Institut de Goma'),
(402, '202627364', 'NYOTA ', 'WANYA', 'ESTHER', 'GOMA', '03/01/2011', 'F', '', 'student_6ac8bdf1a0dec3.35357162.png', 2026, '2026-10-09 12:12:01', 'DIDJANGO', '', 'MANGAZA', 'COMMERCANTE', 'Q. MURARA', 'Institut de Goma'),
(403, '202627365', 'SAFARI', 'ZIGABE', 'GLOIRE', 'BUKAVU', '13/04/2009', 'M', '+243994997719', 'student_6ac8be50818276.16554190.jpg', 2026, '2026-10-09 12:13:36', 'MULUME', 'CHAUFFEUR', 'CHITO', 'Commerçante', 'Q. MABANGA-SUD', 'Institut de Goma'),
(404, '202627366', 'PALUKU', 'MBAKULA', 'YVES', 'GOMA', '04/08/2010', 'M', '+243984035691', 'student_6ac8bec09f6c57.27264515.jpg', 2026, '2026-10-09 12:15:28', 'KAKULE', 'COMMERCANT', 'BUSIHO', 'MENAGERE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(405, '202627367', 'MATABARO ', 'SAIDI', 'SALOMON', 'GOMA', '10/12/2010', 'M', '+243990614055', 'student_6ac8beec02e295.02526481.jpg', 2026, '2026-10-09 12:16:12', 'MATABARO', 'COMMMERCANT', 'MUGONJI', 'COMMERCANTE', 'Q. MAJENGO / BUGITI', 'Institut de Goma'),
(406, '202627368', 'CHAKUBILA', 'KIBILA', 'FLORY', 'GOMA', '13/09/2010', 'M', '+243859543338', 'student_6ac8bef4578f07.27853151.jpg', 2026, '2026-10-09 12:16:20', 'MAKINGA', 'COMMERCANT', 'BITISHO', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(407, '202627369', 'ODINGA', 'SARO', 'MICHAEL', 'KINSHASA', '01/09/2010', 'M', '+243973389358', 'student_6ac8bf547ca011.19423159.jpg', 2026, '2026-10-09 12:17:56', 'BYENDA', 'FONCTIONNAIRE', 'MWAMINI', 'Commerçante', 'Q. MABANGA-SUD', 'C.S LA FONTAINE/ BUKAVU'),
(408, '202627370', 'TSHIBOLA', 'BWENDE', 'DANIELA', 'BENI', '22/07/2011', 'F', '+243971741082', 'student_6ac8bfca1e8738.44525670.png', 2026, '2026-10-09 12:19:54', 'MUSAVULI', '', 'SHOUSHOU', 'CUISINIERE', 'Q. KATINDO', 'Institut de Goma'),
(409, '202627371', 'RAMAZANI ', 'OMARI', 'WILLIAM', 'KINDU', '13/11/2010', 'M', '+243812322280', 'student_6ac8bff641f233.94101683.jpg', 2026, '2026-10-09 12:20:38', 'RAMAZANI', 'AGENT D\'UNE AVIATION', 'ESPERANCE', 'MENAGERE', 'Q. MABANGA NORD', 'Institut de Goma'),
(410, '202627372', 'AGANZE', 'KASAZI', 'MOISE', 'GOMA', '20/10/2009', 'M', '+243999981647', 'student_6ac8c01e96bd38.84540951.jpg', 2026, '2026-10-09 12:21:18', 'ZAGABE', 'AGENT SNEL', 'MAMY', 'COMISSIONNAIRE', 'Q. MABANGA-SUD', 'Institut de Goma'),
(411, '202627373', 'BITWE', 'KATIMA', 'JOVIAL', 'GOMA', '10/11/2008', 'M', '+243974676389', 'student_6ac8c054b41548.63862563.jpg', 2026, '2026-10-09 12:22:12', 'MUSEMAKWELI', 'AGENT DE L\'ETAT', 'AZIZA', 'COMMERCANTE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(412, '202627374', 'MUKOMBOZI', 'KIBIRA', 'MEDARD', 'GOMA', '25/09/2012', 'M', '+243998557449', 'student_6ac8c092c8d341.34219592.jpg', 2026, '2026-10-09 12:23:14', 'BAUMA', 'ENSEIGNANT', 'FURAHA', 'SECRETAIRE', 'Q. NGANGI III', 'Institut de Goma'),
(413, '202627375', 'MUGOLI', 'KARENGANE', 'GLORIA', 'GOMA', '16/10/2011', 'F', '+243991557081', 'student_6ac8c0d9520467.33953659.png', 2026, '2026-10-09 12:24:25', 'CEKANABO', 'DOCTEUR', 'NAMUBUMBI', 'Commerçante', 'Q. MAJENGO', 'Institut de Goma'),
(414, '202627376', 'MILEMBA ', 'ELONGO', 'GRACE', 'GOMA', '26/05/2011', 'F', '', 'student_6ac8c0e46c2299.51435570.png', 2026, '2026-10-09 12:24:36', 'KITOKO ELONGO', 'ELECTRICIEN', 'AFUA  OKANDA', 'COMMERCANTE', 'Q. MURARA', 'Institut de Goma'),
(415, '202627377', 'BARAKA', 'BAENI', 'JULIEN', 'NYABIONDO', '10/02/2012', 'M', '+243815901832', 'student_6ac8c167ef2ca0.87825503.jpg', 2026, '2026-10-09 12:26:47', 'MUBAWA', 'COMMERCANT', 'MASIKA', 'COMMERCANTE', 'Q.KATOYI', 'INSTITUT KISHONJA'),
(416, '202627378', 'MWAMI ', 'CIBUMBURO', 'GAIUS', 'GOMA', '23/03/2012', 'M', '+243998955479', 'student_6ac8c16aef0796.27130679.jpg', 2026, '2026-10-09 12:26:50', 'CIBUMBIRO', 'ENSEIGNANT', 'KEKUMI', '', 'Q. KASIKA', 'Institut de Goma'),
(417, '202627379', 'MUNYURWA', 'NSABIMANA', 'SARAH', 'GOMA', '11/12/2011', 'F', '+243971783830', 'student_6ac8c18d0a0e84.23309472.png', 2026, '2026-10-09 12:27:25', 'MUNYURWA', 'Commerçant', 'NDAHOBARI', 'Commerçante', 'Q. KAHEMBE', 'Institut de Goma'),
(418, '202627380', 'LUSAMBA', 'ILUNGA', 'WILL', 'GOMA', '18/01/2010', 'M', '+243994681685', 'student_6ac8c1ad297249.81229160.jpg', 2026, '2026-10-09 12:27:57', 'TSHINKOBO', 'INGENIEUR', 'KAPINGA', 'MEDECIN', 'Q. KATOYI', 'Institut de Goma'),
(419, '202627381', 'ASIFIWE', 'KANGELA', 'ERNESTINE', 'GOMA', '08/07/2011', 'F', '+243976580767', 'student_6ac8c22284ccf0.12464935.png', 2026, '2026-10-09 12:29:54', 'KAKULE', 'MENUISIER', 'ASIFIWE', 'COMMERCANTE', 'Q. MABANGA NORD', 'Institut de Goma'),
(420, '202627382', 'KIKANDI', 'NDOOLE', 'RACHETE', 'GOMA', '23/01/2011', 'M', '+243991961659', 'student_6ac8c245bc8925.81346837.jpg', 2026, '2026-10-09 12:30:29', 'ALEXIS', 'ENSEIGNANT', 'MASIKA', 'Commerçante', 'Q. MABANGA-NORD', 'Institut de Goma'),
(421, '202627383', 'FURAHA', 'SIKABWE', 'SAMUELLA', 'GOMA', '10/06/2012', 'F', '+243994262979', 'student_6ac8c272873a46.71756785.png', 2026, '2026-10-09 12:31:14', 'SIKABWE', 'COMMERCANT', 'KILOSHO', 'COMMERCANTE', 'Q. HIMBI I', 'Institut de Goma'),
(422, '202627384', 'BACHIGALE', 'MASTAKI', 'DANIEL', 'GOMA', '23/07/2011', 'M', '+243995398486', 'student_6ac8c283be8a30.25437594.jpg', 2026, '2026-10-09 12:31:31', 'MASTAKI', 'ENSEIGNANT', 'CHIBALONZA', 'COMMERCANTE', 'Q.NDOSHO', 'INSTITUT DE GOMA'),
(423, '202627385', 'AMANI', 'MUTAYONGWA', 'JEAN LUC', 'GOMA', '15/08/2013', 'M', '+243973925106', 'student_6ac8c2df517071.36122963.jpg', 2026, '2026-10-09 12:33:03', 'MUTULA', 'COMMERCANT', 'OMBENI', 'COMMERCANTE', 'Q. MABANGA NORD', 'Institut de Goma'),
(424, '202627386', 'NYAMULIZA', 'MARIKE', 'AIMEE', 'GOMA', '18/05/2012', 'F', '+243995974413', 'student_6ac8c2e8c5ca11.60088823.png', 2026, '2026-10-09 12:33:12', 'CHARLES', 'Commerçant', 'FRANCOISE', 'Commerçante', 'Q. LES VOLCANS', 'Institut de Goma'),
(425, '202627387', 'MATEENE', 'KABALI', 'DAVID', 'PINGA', '16/01/2009', 'M', '+243842122060', 'student_6ac8c337d9a9f4.05479524.jpg', 2026, '2026-10-09 12:34:31', 'MACHOZI', 'COMMERCANT', 'MATEENE', 'COMMERCANTE', 'Q. MABANGA NORD', 'Institut de Goma'),
(426, '202627388', 'PONGA', 'WAKILONGO', 'MIRIEILLE', 'GOMA', '20/02/2012', 'F', '+243972167609', 'student_6ac8c3b6d857a7.87300551.png', 2026, '2026-10-09 12:36:38', 'WAKILONGO', 'LIBERAL', 'LWANGO', 'MENAGERE', 'Q.KATOYI', 'INSTITUT DE GOMA'),
(427, '202627389', 'MUHINDO', 'SIRAVWE', 'ELDY', 'BUTEMBO', '11/01/2012', 'M', '+243994117487', 'student_6ac8c3ca7f0c38.58351925.jpg', 2026, '2026-10-09 12:36:58', 'PALUKU', 'HUMANITAIRE', 'ODILE', 'COMMERCANTE', 'Q. MAJENGO', 'Institut de Goma'),
(428, '202627390', 'MUGISHA', 'RUKAMATA', 'STEVEN', 'GOMA', '06/05/2009', 'M', '+243994466017', 'student_6ac8c443d49b82.76450344.jpg', 2026, '2026-10-09 12:38:59', 'MUHINDO', '-', 'IRAKIZA', 'COMMERCANTE', 'Q. MAJENGO', 'Institut Luapula'),
(429, '202627391', 'KAMBALE', 'KASHAURI', 'QUERTICE', 'GOMA', '14/02/2010', 'M', '+243974020430', 'student_6ac8c4ab2bfd75.67567545.jpg', 2026, '2026-10-09 12:40:43', 'KATEMBO', 'COUTURIER', 'SIFA', 'COMMERCANTE', 'Q. KAHEMBE', 'Institut de Goma'),
(430, '202627392', 'MWIZA', 'BWIRUZI', 'PASCALINE', 'GOMA', '06/04/2009', 'F', '+243971420641', 'student_6ac8c4e365c623.38177466.png', 2026, '2026-10-09 12:41:39', 'VENUSTE', 'AGENT DE L\'ETAT', 'SAUDA', 'COMMERCANTE', 'Q.KAHEMBE', 'C.S. CHANCE ELISEE'),
(431, '202627393', 'IRAGI', 'NDISANZE', 'VAINQUEUR', 'GOMA', '30/04/2011', 'M', '', 'student_6ac8c56be5adf9.30291011.jpg', 2026, '2026-10-09 12:43:55', 'ZABONA', '-', 'IRENE', 'MEDECIN', 'Q. MAJENGO', 'Institut de Goma'),
(432, '202627394', 'UWIMANA', 'KAMO', 'SALVADOR', 'GOMA', '08/08/2009', 'M', '+243990546717', 'student_6ac8c5ebd95386.64892849.jpg', 2026, '2026-10-09 12:46:03', 'KAMO', 'ENSEIGNANT', 'NIKUZE', 'INFIRMIERE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(433, '202627395', 'MAENE', 'BITEKO', 'MELISSA', 'GOMA', '28/08/2011', 'F', '+243982788178', 'student_6ac8c65fa82d55.34556699.png', 2026, '2026-10-09 12:47:59', 'MUHINDO', 'ENSEIGNANT', 'NZUVA', 'ENSEIGNANTE', 'Q. KYESHERO', 'Institut de Goma'),
(434, '202627396', 'KANYERE', 'BUSHU', 'CHRISTELLE', 'GOMA', '05/09/2012', 'F', '24393324503', 'student_6ac8c7390ab401.57077765.png', 2026, '2026-10-09 12:51:37', 'BAUMA', 'ENSEIGNANT', 'KAHINDO', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(435, '202627397', 'KAMATHE', 'LUZOLO', 'JOSUE', 'GOMA', '11/07/2009', 'M', '+243998332522', 'student_6ac8c73fd090f1.66480693.jpg', 2026, '2026-10-09 12:51:43', 'LUZOLO', 'INGENIEUR', 'BWANGA', 'COMMERCANTE', 'Q.MYRARA', 'C.S. CHILDREN VOICE');
INSERT INTO `student_tb` (`id`, `matricule`, `fname`, `lname`, `sname`, `pob`, `dob`, `sex`, `phone`, `image`, `admission_year`, `created_at`, `father`, `fatherprofession`, `mother`, `motherprofession`, `address`, `provschool`) VALUES
(436, '202627398', 'ASHUZA', 'MWEZE', 'JOYCE', 'GOMA', '21/07/2011', 'F', '+243993484703', 'student_6ac8c7f2eeddc6.15242409.png', 2026, '2026-10-09 12:54:42', 'MWEZE', 'HUMANITAIRE', 'NSIMIRE', 'COMMERCANTE', 'Q. LES VOLCANS', 'Institut de Goma'),
(437, '202627399', 'HESHIMA', 'MVUKIYEHE', 'VIVIER', 'BUZIGABA', '16/06/2007', 'M', '+243971925016', 'student_6ac8c81f850761.73602938.jpg', 2026, '2026-10-09 12:55:27', 'KASIGWA', 'INFIRMIER', 'NYIRAHABINEZA', 'INFIRMIERE', 'Q. MAJENGO', 'Institut de Goma'),
(438, '202627400', 'AMANI', 'BULALO', 'JUNIOR', 'MINOVA', '20/12/2009', 'M', '+243995503059', 'student_6ac8c8cd84cf04.34368587.jpg', 2026, '2026-10-09 12:58:21', 'BULALO', 'INFIRMIER', 'SIFA', 'COMMERCANTE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(439, '202627401', 'CHIZA', 'SHAMAVU', 'SHADRACK', 'GOMA', '11/12/2010', 'M', '+243977978319', 'student_6ac8c8da778b19.77794442.jpg', 2026, '2026-10-09 12:58:34', 'SHAMAVU', 'ENSEIGNANT', 'FURAHA', 'MENAGERE', 'Q. KASIKA', 'Institut de Goma'),
(440, '202627402', 'KULU', 'KASAY', 'DANIEL', 'GOMA', '16/05/2009', 'M', '+243970315570', 'student_6ac8c918d75fe7.96032240.jpg', 2026, '2026-10-09 12:59:36', 'ALOMA', 'ENVIRONNEMENTARISTE', 'KULU', 'COMMERCANTE', 'Q. MURARA', 'Institut Byahi'),
(441, '202627403', 'FIKIRI ', 'KABASHA', 'LEBON', 'GOMA', '01/12/2009', 'M', '+243994245397', 'student_6ac8c9d524e394.99376971.jpg', 2026, '2026-10-09 13:02:45', 'KABASHA', 'AGENT DE L\'ETAT', 'MAPENDO', 'MENAGERE', 'Q. MABANGA SUD', 'Institut de Goma'),
(442, '202627404', 'MUTIYA', 'AKILIMALI', 'MESHACK', 'GOMA', '10/10/2010', 'M', '+243991545066', 'student_6ac8ca1aeaafc2.36835000.jpg', 2026, '2026-10-09 13:03:54', 'AKILIMALI', 'ENSEIGNANT', 'SAKINA', 'COMMERCANTE', 'Q. KATOYI', 'Institut de Goma'),
(443, '202627405', 'ABDALLAH', 'SADIKI', 'ABDOUL', 'BENI', '19/04/2011', 'M', '+243998502809', 'student_6ac8ca46bfb4c3.36285003.jpg', 2026, '2026-10-09 13:04:38', 'LAMEKE', 'COMMERCANT', 'MARIAM', 'COMMERCANTE', 'Q.VIRUNGA', 'INSTITUT DE GOMA'),
(444, '202627406', 'KAHINDO', 'MULEWA', 'ARCHIMED', 'BAMBO', '07/12/2009', 'F', '+243973324733', 'student_6ac8cb10935c61.39317501.png', 2026, '2026-10-09 13:08:00', 'KATEMBO', 'INSPECTEUR', 'KABUO', 'COMMERCANTE', 'Q. KASIKA', 'Institut ASIFIWA'),
(445, '202627407', 'BAHATI', 'SEMAKUBA', 'ELIE', 'GOMA', '27/07/2011', 'M', '+243973958898', 'student_6ac8cb636fd692.96452242.jpg', 2026, '2026-10-09 13:09:23', 'SEMAKUBA', 'MENUISIER', 'WELELA', 'ELEVATRICE', 'Q.MAPENDO', 'INSTITUT DE GOMA'),
(446, '202627408', 'HAMULI ', 'BAHATI ', 'JOHN', 'GOMA', '06/09/2010', 'M', '+243970986877', 'student_6ac8cb64d40863.39422026.jpg', 2026, '2026-10-09 13:09:24', 'HAMULI', 'CHAUFFEUR', 'NTEZIMANA', 'MENAGERE', 'Q. VIRUNGA', 'Institut de Goma'),
(447, '202627409', 'BALISEMA', 'BIREKE', 'JUNETTE', 'GOMA', '15/07/2009', 'F', '+243972883283', 'student_6ac8cbe029e153.02839179.png', 2026, '2026-10-09 13:11:28', 'JOHNNY', 'FONCTIONNAIRE INPP', 'META', 'MENAGERE', 'Q. MABANGA-SUD', 'Institut de Goma'),
(448, '202627410', 'KUYAMA', 'ZOGO', 'VODY', 'KINSHASA', '09/11/2009', 'M', '+243827256071', 'student_6ac8cc76686256.54833220.jpg', 2026, '2026-10-09 13:13:58', 'KUYAMA', 'AGENT CHEZ AFRICELL', 'BEYA WA BEYA', 'MEDECIN', 'Q. MURARA', 'Institut de Goma'),
(449, '202627411', 'ZILFAT', 'NAMASOMBWA', 'ESTHER', 'GOMA', '18/08/2011', 'F', '+243981545045', 'student_6ac8cc85b84495.78217427.png', 2026, '2026-10-09 13:14:13', 'MUSAFIRI', 'AGENT DE L\'ETAT', 'AISHA', 'MENAGERE', 'Q.MURARA', 'INSTITUT DE GOMA'),
(450, '202627412', 'NABINTU', 'MATERANYA', 'REBECCA', 'GOMA', '08/03/2010', 'F', '', 'student_6ac8ccbd9d6372.23559540.png', 2026, '2026-10-09 13:15:09', 'MATERANYA', 'INFIRMIER', 'KAVIRA', 'Infirmière', 'Q. KASIKA', 'Institut de Goma'),
(451, '202627413', 'NGOWA', 'BANYENE', 'ORNELLA', 'GOMA', '23/05/2008', 'F', '+243990468261', 'student_6ac8cd7a13b671.83324295.png', 2026, '2026-10-09 13:18:18', 'LUMOO', 'INGENIEUR', 'MASIKA', 'Commerçante', 'Q. MABANGA-NORD', 'INSTITUT MAJENGO'),
(452, '202627414', 'CIKURU ', 'BAGALWA', 'JOSEPH', 'BUKAVU', '14/11/2007', 'M', '+243999899407', 'student_6ac8cd954a1f52.50942303.jpg', 2026, '2026-10-09 13:18:45', 'KASHAGALA', 'AGENT DE L\'ETAT', 'NTAKWINJA', 'MENAGERE', 'Q. MABANGA SUD', 'Institut Fadhili'),
(453, '202627415', 'KATUNGU', 'MOSANGE', 'ORNELLA', 'GOMA', '23/03/2008', 'F', '+243984377233', 'student_6ac8cda254be50.57349247.png', 2026, '2026-10-09 13:18:58', 'MUHINDO', 'CHAUFFEUR', 'KAHINDO', 'COMMERCANTE', 'Q.MABANGA NORD', 'INSTITUT MAJENGO'),
(454, '202627416', 'KALAMO', 'BUTAKA', 'JEREMIE', 'GOMA', '15/05/2009', 'M', '+24390545866', 'student_6ac8ce10b6c7c5.11673139.jpg', 2026, '2026-10-09 13:20:48', 'KISUBA', 'FONCTIONNAIRE', 'FURAHA', 'Commerçante', 'Q. MAJENGO', 'Institut de Goma'),
(455, '202627417', 'KAVIRA', 'KAJANGWA', 'ESTHER', 'GOMA', '17/05/2010', 'F', '+243977494574', 'student_6ac8ce4fa9f085.44940654.png', 2026, '2026-10-09 13:21:51', 'PALUKU', 'MILITAIRE', 'NGABO', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(456, '202627418', 'UPENDO', 'BUHAMBA', 'OLIVE', 'BUKAVU', '13/04/2011', 'F', '+243994138180', 'student_6ac8ce83eea9b3.49079462.png', 2026, '2026-10-09 13:22:43', 'SIRIRE', 'Commerçant', 'BORA', 'Commerçante', 'Q. KATINDO', 'Institut de Goma'),
(457, '202627419', 'FEZA', 'NDEGA', 'CHRISTIALE', 'GOMA', '13/06/2009', 'F', '+243992575386', 'student_6ac8cf110c5af5.28463162.png', 2026, '2026-10-09 13:25:05', 'MUOMBAMUNGU', 'AGENT DE L\'ETAT', 'WITONZE', 'MENAGERE', 'Q. MAJENGO', 'Institut de Goma'),
(458, '202627420', 'KANGA', 'NYOTA', 'GRACIELLA', 'GOMA', '10/10/2010', 'F', '+24395095360', 'student_6ac8cf29c7dc44.65143388.png', 2026, '2026-10-09 13:25:29', 'KANGA', 'INGENIEUR', 'ISAGA', 'COUTURIERE', 'Q.KASIKA', 'INSTITUT DE GOMA'),
(459, '202627421', 'KABEYA', 'SHEDA', 'VELERIENNE', 'KASONGO', '12/02/2009', 'F', '+243814607556', 'student_6ac8cf3e343ed5.38912547.png', 2026, '2026-10-09 13:25:50', 'KABEYA', 'ENSEIGNANT', 'YVONE', 'Commerçante', 'Q. MABANGA-NORD', 'Institut de Goma'),
(460, '202627422', 'KAHINDO', 'MUHONGYA', 'QUEEN', 'GOMA', '03/03/2008', 'F', '+243988716318', 'student_6ac8cfd4d63ae3.08399941.png', 2026, '2026-10-09 13:28:20', 'KATSUVA', 'DECLARANT EN DOUANE', 'CHIRIMWAMI', 'Commerçante', 'Q. MURARA', 'Institut de Goma'),
(461, '202627423', 'MUISSA', 'NDOOLE', 'SAMUEL', 'GOMA', '16/05/2010', 'M', '+243994922727', 'student_6ac8cfeef29259.76685278.jpg', 2026, '2026-10-09 13:28:46', 'NDOOLE', 'SECURITE', 'WEMA', 'COUTURIERE', 'Q. KASIKA', 'Institut de Goma'),
(462, '202627424', 'NEEMA', 'BAVUGA', 'ESTHER', 'GOMA', '22/01/2009', 'F', '+243977539989', 'student_6ac8d060dee905.47192289.png', 2026, '2026-10-09 13:30:40', 'BAVUGA', 'CAMBUSTE', 'FURAHA', 'Commerçante', 'Q. KYESHERO', 'C.S LA FONTAINE'),
(463, '202627425', 'MUTULA ', 'BALOLEZI', 'MOISE', 'RUTSHURU', '24/08/2008', 'M', '+243990341181', 'student_6ac8d0d92db1c1.33255857.jpg', 2026, '2026-10-09 13:32:41', 'BALOLEZI', 'INFIRMIER', 'BUTOTO', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(464, '202627426', 'NEEMA', 'MAVIRE', 'LAETITIA', 'GOMA', '03/07/2011', 'F', '+243842272407', 'student_6ac8d13d15aa73.66687447.png', 2026, '2026-10-09 13:34:21', 'NDAYO', 'COMMERCANT', 'SEDIRE', 'MENAGERE', 'Q.KATOYI', 'INSTITUT ISIDORE BAKANJA'),
(465, '202627427', 'ANSIMA', 'ZIHINDULA', 'ROSALIE', 'GOMA', '30/08/2008', 'F', '+243991421620', 'student_6ac8d192b6fa83.74645430.png', 2026, '2026-10-09 13:35:46', 'ZIHINDULA', 'Commerçant', 'MUNYERENKANA', 'Commerçante', 'Q. MABANGA-SUD', 'Institut de Goma'),
(466, '202627428', 'ZABIBU', 'ABDOUL', 'ADJARA', 'GOMA', '28/12/2010', 'F', '+24394831318', 'student_6ac8d1c9b2d687.44214873.png', 2026, '2026-10-09 13:36:41', 'ABDOUL', 'COMMERCANT', 'MASIDA', 'COMMERCANTE', 'Q. VIRUNGA', 'Institut de Goma'),
(467, '202627429', 'HANYIYE', 'BAKALI', 'GLORIEUSE', 'MINOVA', '02/01/2009', 'F', '+243993938330', 'student_6ac8d2614c7ef9.34520444.png', 2026, '2026-10-09 13:39:13', 'MAMBO', 'MILITAIRE', 'KYAKIMWA', 'MENAGERE', 'Q. MABANGA-SUD', 'Institut de Goma'),
(468, '202627430', 'SIDON', 'LOSAMBA', 'ESTHER', 'BUKAVU', '31/08/2008', 'F', '+243811806361', 'student_6ac8d29a29e0f0.68202128.png', 2026, '2026-10-09 13:40:10', 'RICHARD', 'MILITAIRE', 'NOELLA', 'MENAGERE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(469, '202627431', 'MADUDU ', 'KASHOLO', 'BERTIN', 'KIROTSHE', '10/06/2010', 'M', '+243997268373', 'student_6ac8d2b7edfdf8.54516780.jpg', 2026, '2026-10-09 13:40:39', 'SIKUNDINDI', 'ENSEINGNANT', 'FAIDA', 'MENAGERE', 'Q. NDOSHO', 'Institut de Goma'),
(470, '202627432', 'IRANZI', 'SABITI', 'BONHEUR', 'GOMA', '22/08/2009', 'M', '+243990620546', 'student_6ac8d2f9573275.57632415.jpg', 2026, '2026-10-09 13:41:45', 'SABITI', 'LIBERALE', 'SARAH', 'MENAGERE', 'Q. KATINDO', 'Institut de Goma'),
(471, '202627433', 'BARAKA', 'RAFIKI', 'LUCIEN', 'GOMA', '17/01/2009', 'M', '+243971084760', 'student_6ac8d38f6376b9.63228594.jpg', 2026, '2026-10-09 13:44:15', 'RAFIKI', 'CHAUFFEUR', 'WETEWABO', 'Infirmière', 'Q. MABANGA-NORD', 'Institut de Goma'),
(472, '202627434', 'NYOTA', 'KISUBI', 'GLADIS', 'GOMA', '01/01/2010', 'F', '+243990327882', 'student_6ac8d3d420a9d8.57804812.png', 2026, '2026-10-09 13:45:24', 'KISUBI', 'COIFFEUR', 'NGOY', 'MAQUIEUSE', 'Q. DE VOLCAN', 'INSTITUT AKYEKYA'),
(473, '202627435', 'BARAKA', 'BONANE', 'JOSUE', 'GOMA', '15/05/2009', 'M', '+243970075520', 'student_6ac8d3f62a42e4.86007510.jpg', 2026, '2026-10-09 13:45:58', 'BONANE', 'COMMERCANT', 'ESPERANCE', 'COUTURIERE', 'Q. MAJENGO', 'Institut de Goma'),
(474, '202627436', 'KARAFULI', 'MUKENGA', 'CHERUBIN', 'KINSHASA', '28/02/2010', 'M', '+243991041488', 'student_6ac8d45daad2f3.57149399.jpg', 2026, '2026-10-09 13:47:41', 'KARAFULI', 'AUDITEUR DE BANQUE', 'LANGALANGA', 'Commerçante', 'Q. VIRUNGA', 'Institut de Goma'),
(475, '202627437', 'CIRABA', 'CIRHUZA', 'KEVIN', 'GOMA', '20/08/2008', 'M', '+243970624037', 'student_6ac8d4d52234d2.86762440.jpg', 2026, '2026-10-09 13:49:41', 'CIRABA', 'AGENT DE L\'ETAT', 'BAVURE', 'COMMERCANTE', 'Q. MABANGA NORD', 'Institut Mwanga'),
(476, '202627438', 'LUKOO', 'MURONGANYI', 'CHRISPIN', 'GOMA', '20/12/2010', 'M', '+243971733789', 'student_6ac8d4eae6e1b7.23630894.jpg', 2026, '2026-10-09 13:50:02', 'MUNIHIRE', 'Commerçant', 'JUDITH', 'Couturière', 'Q. KASIKA', 'Institut de Goma'),
(477, '202627439', 'AMANI', 'CHIRAGARULA', 'BIENVENU', 'BUKAVU', '12/06/2011', 'M', '+243994312158', 'student_6ac8d50600bd14.08658645.jpg', 2026, '2026-10-09 13:50:30', 'CHIRAGARULA', 'COMMERCANT', 'MARHUME', 'COMMERCANTE', 'Q.MAPENDO', 'INSTITIT DE GOMA'),
(478, '202627440', 'YAYA', 'FAZILI', 'DIVINE', 'LUBUMBASHI', '20/11/2010', 'F', '', 'student_6ac9d0b696d234.41228826.png', 2026, '2026-10-10 07:44:22', 'FAZILI', 'SANS', 'KITENGE', 'COMMERCANTE', 'Q.MURARA', 'INSTITUT DE GOMA'),
(479, '202627441', 'FATUMA', 'BUUNDA', 'ABIGAËL', 'GOMA', '05/09/2012', 'F', '+243970919232', 'student_6ac9d0d0946748.26226138.png', 2026, '2026-10-10 07:44:48', 'BUUNDA', 'HUMANITAIRE', 'FATUMA', 'COMMERCANTE', 'Q. KASIKA', 'Institut de Goma'),
(480, '202627442', 'ALAME ', 'MATEENE', 'KING', 'GOMA', '24/10/2011', 'M', '+243970583749', 'student_6ac9d1be307db8.97882228.jpg', 2026, '2026-10-10 07:48:46', 'MUHINDO', '', 'KABUO', 'ENSEIGNANTE', 'Q. NDOSHO', 'Institut de Goma'),
(481, '202627443', 'BAHATI', 'MALIZIA', 'GRACE', 'GOMA', '02/07/2012', 'F', '+243993856825', 'student_6ac9d1f8110517.86630405.png', 2026, '2026-10-10 07:49:44', 'BYAMUNGU ', 'COMMERCANT', 'KUBUTANWA', 'DOCTEUR', 'Q.NDOSHO', 'INSTITUT DE GOMA'),
(482, '202627444', 'KASEREKA', 'KIKOVA', 'EXAUCE', 'GOMA', '01/02/2010', 'M', '+243997743174', 'student_6ac9d496266073.98981253.jpg', 2026, '2026-10-10 08:00:54', 'MUHINDO', 'COMMISSIONNAIRE', 'FATUMA', 'COMMERCANTE', 'Q. MAPENDO', 'Institut de Goma'),
(483, '202627445', 'AKILIMALI', 'LUVU', 'DANIEL', 'GOMA', '25/04/2010', 'M', '+243992892777', 'student_6ac9d4fe2d6e45.88450085.jpg', 2026, '2026-10-10 08:02:38', 'MUKWAMBA', 'MENUISIER', 'MAKELELE', 'ENSEIGNANTE', 'Q. MAJENGO', 'Institut de Goma'),
(484, '202627446', 'BASHWIRA', 'KARUMBA', 'GLORIA', 'GOMA', '19/07/2009', 'F', '+243903013770', 'student_6ac9d5038e0494.20363317.png', 2026, '2026-10-10 08:02:43', 'BASHWIRA', 'CHANGEUR', 'MWAMI?I', 'COMMERCANTE', 'Q.VIRUNGA', 'INSTITUT DE GOMA'),
(485, '202627447', 'NTWALI', 'KASIKILA', 'ARMAND', 'GOMA', '05/05/2010', 'M', '+243994042037', 'student_6ac9d542916262.91573796.jpg', 2026, '2026-10-10 08:03:46', 'MPAZO', 'COMMERCANT', 'BILEMBO', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(486, '202627448', 'MBEETSA', 'BALINGENE', 'SARAH', 'KISANGANI', '20/10/2009', 'F', '+243827108151', 'student_6ac9d5fdedde19.54001470.jpg', 2026, '2026-10-10 08:06:53', 'MALIRE', 'PASTEUR', 'BELIGO', 'ENSEIGNANTE', 'Q. KATINDO', 'Institut de Goma'),
(487, '202627449', 'DORIKA', 'LUTIMBA', 'CHARLINE', 'PEMBELIBA', '01/01/2011', 'F', '+24384052877', 'student_6ac9d62d3436f4.49846104.png', 2026, '2026-10-10 08:07:41', 'LUTIMBA', '', 'ALI ESTHER', '', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(488, '202627450', 'KIESSE', 'POLEPOLE', 'JOYCE', 'GOMA', '14/02/2010', 'F', '', 'student_6ac9d66912f7d0.59969383.png', 2026, '2026-10-10 08:08:41', 'PATIENT POLEPOLE', 'APOTRE', 'JACQUELINE', '', 'Q. KASIKA', 'Institut de Goma'),
(489, '202627451', 'KAVIRA', 'LUHAYO', 'KERENE', 'GOMA', '10/08/2011', 'F', '+243991268607', 'student_6ac9d728c688e1.02809459.png', 2026, '2026-10-10 08:11:52', 'MANONGORO', 'ENSEIGNANT', 'RIZIKI', 'COMMERCANTE', 'Q.MAJENGO', 'INSTITUT DE GOMA'),
(490, '202627452', 'MUPENZI', 'BWIKO', 'NELLYANNA', 'GOMA', '22/02/2011', 'F', '+243993171290', 'student_6ac9d72c125d13.02344522.png', 2026, '2026-10-10 08:11:56', 'BWIKO', 'PORTIER', 'JEANNE KASORE', 'COMMERCANTE', 'Q. MAJENGO', 'Institut de Goma'),
(491, '202627453', 'NABINTU', 'CHUBIRA', 'JOSEPHINE', 'GOMA', '16/12/2010', 'F', '+243973780241', 'student_6ac9d7a8b941b6.65991740.png', 2026, '2026-10-10 08:14:00', 'AMANI', 'COMMERCANT', 'ANONCIATA', '', 'Q. MABANGA SUD', 'Institut de Goma'),
(492, '202627454', 'KYAKIMWA', 'MUHESI', 'JUSTINE', 'GOMA', '03/11/2008', 'F', '+243993313549', 'student_6ac9d83245ec56.95286478.png', 2026, '2026-10-10 08:16:18', 'KAMBALE', 'POLICIER RVA', 'KABUO', 'COMMERCANTE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(493, '202627455', 'MWANGAZA', 'MIZERERO', 'DIVINE', 'GOMA', '20/01/2010', 'F', '+243994313409', 'student_6ac9d909ccf165.94396605.png', 2026, '2026-10-10 08:19:53', 'ITINYWE', 'ENTREPRENEUR', 'SIFA NANYAMA', 'COMMERCANTE', 'Q. VIRUNGA', 'Institut de GOMA'),
(494, '202627456', 'KISONIA', 'KAMBALE', 'MATHIEU', 'GOMA', '26/12/2008', 'M', '+243977902440', 'student_6ac9d997849f69.41632284.jpg', 2026, '2026-10-10 08:22:15', 'KISONIA', '', 'KAHAMBU', '', 'Q. MURARA', 'Institut de Goma'),
(495, '202627457', 'MASIKA', 'SIVOWA', 'CLEMENCE', 'GOMA', '02/08/2009', 'F', '+243994974280', 'student_6ac9d9c2743612.77973799.png', 2026, '2026-10-10 08:22:58', 'KAMBALE', '', 'KAHINDO', 'MENAGERE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(496, '202627458', 'NKUBA', 'MUTIYA', 'GRADY', 'GOMA', '01/05/2008', 'M', '+243989599619', 'student_6ac9da4e529966.09975664.jpg', 2026, '2026-10-10 08:25:18', 'MUHIMA', '-', 'nyabita', 'AGENT DE L\'ETAT', 'Q. MABANGA SUD', 'Institut de Goma'),
(497, '202627459', 'MURHEBWA', 'NABINTU', 'PRINCESSE', 'GOMA', '24/10/2011', 'F', '+243990753506', 'student_6ac9da7fd91477.39245820.png', 2026, '2026-10-10 08:26:07', 'MURHEBWA', 'COMMERCANT', 'SHAMAMBA', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(498, '202627460', 'REPONSE', 'MUGISHA', 'JOEL', 'MUNYAGA', '31/05/2008', 'M', '+243', 'student_6ac9dae3373375.82570409.jpg', 2026, '2026-10-10 08:27:47', 'MUGISHA', 'DECLARANT', 'INIDI', 'COMMERCANTE', 'Q.HIMBI', 'INSTITUT MAENDELEO'),
(499, '202627461', 'AISHA', 'MUTOKAMBALI', 'ESPERENCE', 'GOMA', '18/04/2009', 'F', '+243978255933', 'student_6ac9db15c88ce8.54024499.png', 2026, '2026-10-10 08:28:37', 'MUTOKAMBALI', 'PLOMBIER', 'BAHATI', '', 'Q. MAPENDO', 'Institut de Goma'),
(500, '202627462', 'SIFA', 'MONGA', 'ARIANNE', 'GOMA', '15/05/2009', 'F', '+24397141123', 'student_6ac9db3f681ad0.33802705.png', 2026, '2026-10-10 08:29:19', 'BWAMI MONGA', 'INGENIEUR', 'BITISHO', 'COMMERCANTE', 'Q. LES VOLCANS', 'Institut de Goma'),
(501, '202627463', 'MUGISHO', 'CHENTWALI', 'JACQUES', 'GOMA', '09/07/2007', 'M', '+243975658051', 'student_6ac9dbb79a99c1.66434809.jpg', 2026, '2026-10-10 08:31:19', 'MURHABAZI', 'COMMERCANT', 'BAHATI', 'AGENT DE L\'ETAT', 'Q. LES VOLCANS', 'Institut de Goma'),
(502, '202627464', 'AMANI', 'MUGISHA', 'PACIFIQUE', 'BUKAVU', '26/07/2009', 'M', '+243997652131', 'student_6ac9dc00816877.10373818.jpg', 2026, '2026-10-10 08:32:32', 'BIENVENU MUHIGIRI', 'INGENIEUR', 'NABIKWARA', 'MENAGERE', 'Q.KATOYI', 'C.S. SAINT JACQUES'),
(503, '202627465', 'SHABANI', 'EALE', 'MERVEDI', 'GOMA', '27/09/2006', 'M', '+243994434352', 'student_6ac9dc3536d177.97994506.jpg', 2026, '2026-10-10 08:33:25', 'EALE', 'MECANICIEN', 'MUMBILI', 'AGENT DE L\'ETAT', 'Q. MURARA', 'Institut de Goma'),
(504, '202627466', 'BANYANGA', 'BUTAKA', 'EUTYCHE', 'GOMA', '03/06/2007', 'M', '+243994068509', 'student_6ac9dce88ec811.28684368.jpg', 2026, '2026-10-10 08:36:24', 'BANYANGA', 'COMMERCANT', 'NUFA', 'MENAGERE', 'Q.MAJENGO', 'INSTITUT DE GOMA'),
(505, '202627467', 'HAKIZIMANA', 'NKINGI', 'ELOGE', 'GOMA', '17/12/2006', 'M', '+243999700003', 'student_6ac9dd2683f134.19864706.jpg', 2026, '2026-10-10 08:37:26', 'BISINDE', 'TRANSPORTEUR', 'MEDIATRICE', '', 'Q. BUJOVU', 'Institut Tuungane'),
(506, '202627468', 'SALAMA', 'KUMBA', 'MARTHE', 'GOMA', '30/03/2011', 'F', '+243992090702', 'student_6ac9dd44558e14.64904220.png', 2026, '2026-10-10 08:37:56', 'AKILIMALI KUMBA', 'COMMERCANT', 'DJUMA SIFA', 'COMMERCANTE', 'Q. MURARA', 'Institut de Goma'),
(507, '202627469', 'KAMBALE', 'MBUGHEKI', 'DELPHIN', 'GOMA', '30/06/2008', 'M', '+243992295362', 'student_6ac9dde0ef5a30.86529950.jpg', 2026, '2026-10-10 08:40:32', 'KAMBALE', 'MEDECIN', 'FURAHA', 'MEDECIN', 'Q. MABANGA-NORD', 'Institut de Goma'),
(508, '202627470', 'ATOSHA', 'KAKUMBA', 'DORCAS', 'GOMA', '08/08/2010', 'F', '+243975625726', 'student_6ac9dde6762956.94182513.png', 2026, '2026-10-10 08:40:38', 'KAKUMBA', 'INFIRMIER', 'ASYA', 'COMMERCANTE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(509, '202627471', 'MASIKA', 'SABUNI', 'ORNELLA', 'GOMA', '08/12/2007', 'F', '+243998624832', 'student_6ac9de08ce6e41.81565381.png', 2026, '2026-10-10 08:41:12', 'BADERA', 'JOURANALISTE', 'NZIAVAKE', 'COMMERCANTE', 'Q. MAJENGO', 'Institut de Goma'),
(510, '202627472', 'MOZA', 'AWAZI', 'SYLVIE', 'MALELA', '08/03/2009', 'F', '', 'student_6ac9dea6561a90.01364256.png', 2026, '2026-10-10 08:43:50', 'AWAZE', 'COMMERCANT', 'MWAIDI', 'COMMERCANTE', 'Q. VIRUNGA', 'Institut de Goma'),
(511, '202627473', 'CIDORO', 'MUDAHAMA', 'JUSTIN ', 'BUKAVU', '07/07/2010', 'M', '+243994371451', 'student_6ac9deccb91cb2.41833146.jpg', 2026, '2026-10-10 08:44:28', 'MUDAHAMA', 'HUMANITAIRE', 'NSIMIRE', 'COMMERCANTE', 'Q. KATINDO', 'Institut de Goma'),
(512, '202627474', 'MUTALA', 'TSHIBANDA', 'NEPHTALI', 'KINSHASA', '23/06/2008', 'M', '+243997414821', 'student_6ac9def637a964.08432663.jpg', 2026, '2026-10-10 08:45:10', 'MUTALA', 'DOUANIER', 'MARIE TSHIBWABWA', 'INFIRMIERE', 'Q.DE VOLCAN', 'INSTITUT DE GOMA'),
(513, '202627475', 'MUGENI', 'KANAMUGIRE', 'ALEXANDRINE', 'GOMA', '06/06/2009', 'F', '+243970312990', 'student_6ac9df9165d6f7.53214637.png', 2026, '2026-10-10 08:47:45', 'KANAMUGIRE', '', 'MARIE-JEANNE', 'CUISINIERE', 'Q. BUJOVU', 'INSTITUT SAINT JOSEPH'),
(514, '202627476', 'AKIBARIKI', 'MUSHIGO', 'DANIEL', 'BUKAVU', '11/04/2009', 'M', '+243977218301', 'student_6ac9df9200c424.94699677.jpg', 2026, '2026-10-10 08:47:46', 'MUSHIGO', 'COMMERCANT', 'FURAHA', 'COMMERCANTE', 'Q. LES VOLCANS', 'Institut de Goma'),
(515, '202627477', 'KIBOMBO', 'KITOKO', 'STEPHAN', 'GOMA', '09/03/2010', 'M', '+243973757227', 'student_6ac9dfd7c83ae7.76844483.jpg', 2026, '2026-10-10 08:48:55', 'KIBOMBO', 'HOTELIER', 'KAVIRA', 'COMMERCANTE', 'Q.OFFICE 2', 'INSTITUT DE GOMA'),
(516, '202627478', 'MASUDI', 'KABALA', 'RAMAZANI', 'GOMA', '24/09/2011', 'M', '+243906324507', 'student_6ac9e365a44c39.32606174.jpg', 2026, '2026-10-10 09:04:05', 'KABALA', 'COMMERCANT', 'AISHA', 'COMMERCANTE', 'Q. MABANGA-SUD', 'Institut de Goma'),
(517, '202627479', 'NZIGIRE', 'BIRHASHWIRWA', 'VICTORIEUSE', 'GOMA', '26/04/2012', 'F', '+243994292461', 'student_6ac9e37be2a094.40781838.png', 2026, '2026-10-10 09:04:27', 'BIRHASHWIRWA', 'ENSEIGNANT', 'NSIMIRE', 'MENAGERE', 'Q. KATOYI', 'Institut de Goma'),
(518, '202627480', 'WETU', 'KAPINGA', 'LAREINE', 'MBUJIMAYI', '24/02/2012', 'F', '+243821716290', 'student_6ac9e3a6b41956.18794829.png', 2026, '2026-10-10 09:05:10', 'KAPINGA', 'DOCTEUR', 'KAJINGA', 'COMMERCANTE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(519, '202627481', 'ERAGI', 'HERI', 'JACOB', 'MINOVA', '02/09/2012', 'M', '+243993426997', 'student_6ac9e3f4d419d8.40711061.jpg', 2026, '2026-10-10 09:06:28', 'HERI', 'ENSEIGNANT', 'AKUZWE', 'COMMERCANTE', 'Q. KASIKA', 'Institut de Goma'),
(520, '202627482', 'NAFISA', 'MUNGA', 'DJAFARI', 'GOMA', '19/09/2011', 'F', '+243994014270', 'student_6ac9e42ee7a681.45504415.png', 2026, '2026-10-10 09:07:26', 'DJAFARI', 'ELECTRONICIEN', 'KABUO', 'COMMERCANTE', 'Q. LES VOLCANS', 'Institut de Goma'),
(521, '202627483', 'BUGUMBA', 'KAMBELANGWA', 'SFAX', 'GOMA', '14/05/2013', 'F', '+24394749222', 'student_6ac9e4c23a99c3.24167453.png', 2026, '2026-10-10 09:09:54', 'KAMBELANGWA', 'DOUANIER', 'JOYEUSE', 'COUTURIERE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(522, '202627484', 'KATEMBO', 'KAFUNIKO', 'JUSLIN', 'VITSHUMBI', '29/03/2008', 'M', '', 'student_6ac9e529d10ee3.14606503.jpg', 2026, '2026-10-10 09:11:37', 'KAMBALE', 'COMMERCANT', 'KABUO', 'COMMERCANTE', 'Q. VIRUNGA', 'Institut de Goma'),
(523, '202627485', 'KADIATA', 'NGOY', 'SEVERINE', 'KANYABAYONGA', '23/11/2009', 'F', '+243973624264', 'student_6ac9e5892b9ab9.69691169.png', 2026, '2026-10-10 09:13:13', 'NGOY', 'MILITAIRE', 'KABUO', 'COMMERCANTE', 'Q. MAJENGO', 'Institut de Goma'),
(524, '202627486', 'SAFI', 'AWEZAYE', 'KATIMBA', 'GOMA', '11/11/2011', 'F', '+243999330337', 'student_6ac9e59f296951.39202621.png', 2026, '2026-10-10 09:13:35', 'JUSTIN', 'COMMERCANT', 'APOLLINE', 'COMMERCANTE', 'Q.KATINDO', 'INSTITUT DE GOMA'),
(525, '202627487', 'KAHINDO', 'KASAMBASAMBA', 'KEREN', 'GOMA', '10/12/2011', 'F', '+243994203153', 'student_6ac9e5dfa71ce4.67574610.png', 2026, '2026-10-10 09:14:39', 'ASAMBA', 'COMMERCANT', 'KASOKI', 'MENAGERE', 'Q. KASIKA', 'Institut de Goma'),
(526, '202627488', 'GAKURU', 'RUZINGE', 'ARMAND', 'GOMA', '30/06/2011', 'M', '+243976878366', 'student_6ac9e636abbd56.26827095.jpg', 2026, '2026-10-10 09:16:06', 'RUZINGE', 'AVOCAT', 'MAOMBI', 'ENSEIGNANTE', 'Q. VIRUNGA', 'Institut de Goma'),
(527, '202627489', 'TEGEMEYA', 'MUCHINDI', 'EMILIE', 'BUKAVU', '22/08/2009', 'F', '+243990547774', 'student_6ac9e66de78ec8.29115921.png', 2026, '2026-10-10 09:17:01', 'HAMADA', 'COMMERCANT', 'SIFA', 'COMMERCANTE', 'Q.HIMBI', 'INSTITUT DE GOMA'),
(528, '202627490', 'ASIFIWE', 'NIRERE', 'ESTHER', 'GOMA', '11/05/2012', 'F', '+243998336439', 'student_6ac9e6978d6078.18808926.png', 2026, '2026-10-10 09:17:43', 'MAPENDANO', '', 'SAFI', 'COMMERCANTE', 'Q. KASIKA', 'Institut de Goma'),
(529, '202627491', 'SEKANABO', 'MULINGATI', 'WIVINE', 'KINDU', '11/01/2011', 'F', '+243821664065', 'student_6ac9e6f093d964.58477995.png', 2026, '2026-10-10 09:19:12', 'AMISI', 'COMMERCANT', 'ABIGAEL', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(530, '202627492', 'MBILIZI', 'MUTATWA', 'JOSEPH', 'GOMA', '15/12/2010', 'M', '+243855927259', 'student_6ac9e758e3cfb0.06645130.jpg', 2026, '2026-10-10 09:20:56', 'MUKAMBA', 'COMMERCANT', 'BWIZA', 'COMMERCANTE', 'Q.MABANGA NORD', 'INSTITUT DE GOMA'),
(531, '202627493', 'ALIMASI', 'MAGWA', 'CHANCE', 'WALIKALE', '23/08/2012', 'M', '+243822267153', 'student_6ac9e7d850d2e7.76392621.jpg', 2026, '2026-10-10 09:23:04', 'ALIMASI', 'COMMERCANT', 'RIZIKI', 'COMMERCANTE', 'Q. VIRUNGA', 'Institut de Goma'),
(532, '202627494', 'SARAH', 'KAKORE', 'GLORIA', 'GOMA', '27/02/2012', 'F', '+243907378889', 'student_6ac9e7e9965278.45260916.png', 2026, '2026-10-10 09:23:21', 'KAKORE', 'COMMERCANT', 'NYABYENDA', 'COMMERCANTE', 'Q. MIKENO', 'Institut de Goma'),
(533, '202627495', 'KYAKIMWA', 'MALIRO', 'HELENE', 'BUTEMBO', '16/10/2010', 'F', '+243998149757', 'student_6ac9e838bcfca9.99077275.png', 2026, '2026-10-10 09:24:40', 'PALUKU', 'COMMERCANT', 'KAVIRA', 'MENAGERE', 'Q.MABANGA NORD', 'INSTITUT DE GOMA'),
(534, '202627496', 'ATOSHA', 'BASHONGA', 'MARYLOU', 'GOMA', '11/08/2012', 'F', '+243975950550', 'student_6ac9e8b3664a30.36747672.png', 2026, '2026-10-10 09:26:43', 'BASHONGA', '', 'MULENGEZI', '', 'Q. BUJOVU', 'INSTITUT FARAJA'),
(535, '202627497', 'KALE', 'FAIDA', 'MIRIAM', 'GOMA', '10/04/2008', 'F', '+24393736402', 'student_6ac9e923e5e3a9.89304031.png', 2026, '2026-10-10 09:28:35', 'LUSALA', 'MECANICIEN', 'ABIBA', 'MENAGERE', 'Q.KASIKA', 'INSTITUT DE GOMA'),
(536, '202627498', 'MUHOMBO', 'ANDABITA', 'JEAN', 'WALIKALE', '08/05/2010', 'M', '+243979150602', 'student_6ac9e9283359d0.83007137.jpg', 2026, '2026-10-10 09:28:40', 'MUHOMBO', 'OPERATEUR MINIER', 'ZAWADI', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut Mwanga'),
(537, '202627499', 'KAMANA', 'TUBAANGALIE', 'NICOLAS', 'RUTSHURU', '15/07/2011', 'M', '+24398821715', 'student_6ac9e9eb55eea3.03174923.jpg', 2026, '2026-10-10 09:31:55', 'MAHANGAIKO', 'AGENT CNSS', 'MAPENDO', 'MENAGERE', 'Q. MAJENGO', 'Institut de Goma'),
(538, '202627500', 'SAFI', 'KASONGO', 'REBECCA', 'MANIEMA', '10/05/2009', 'F', '+243828481401', 'student_6ac9eb3b933961.79178925.png', 2026, '2026-10-10 09:37:31', 'KONDE', 'COMMERCANT', 'MASIKA', 'COMMERCANTE', 'Q. NDOSHO', 'Institut de Goma'),
(539, '202627501', 'BILONDA', 'TSHIBAMBA', 'MIRIAM', 'GOMA', '23/01/2009', 'F', '+243994382239', 'student_6ac9eb708314a0.21627998.png', 2026, '2026-10-10 09:38:24', 'BAMUSEKE', 'COPTABLE', 'BILONDA', 'COMPTABLE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(540, '202627502', 'BUHASHE', 'MAGALAGABILYA', 'MOISE', 'CHAHOBOKA', '05/07/2008', 'M', '+243970288525', 'student_6ac9eba5be50c0.47822431.jpg', 2026, '2026-10-10 09:39:17', 'MAGALAGABILYA', 'COMMERCANT', 'TABU', 'COMMERCANTE', 'Q. KATINDO', 'Institut de Goma'),
(541, '202627503', 'KAHINDO', 'LUKUNATO', 'LYSA', 'GOMA', '11/08/2007', 'F', '+243994488399', 'student_6ac9ec267191b6.57702345.png', 2026, '2026-10-10 09:41:26', 'KATEMBO', 'MENUISIER', 'KABUO', 'COMMERCANTE', 'Q. MABANGA NORD', 'Institut de Goma'),
(542, '202627504', 'NGWALO ', 'MWAMBA', 'JOEL', 'GOMA', '17/07/2007', 'M', '+243991706042', 'student_6ac9ec5dcecd09.72669438.jpg', 2026, '2026-10-10 09:42:21', 'MWAMBA', 'MILITAIRE', 'BIBISHE', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(543, '202627505', 'KWIZERA', 'BIZIMANA', 'ESPOIR', 'RUBARE', '', 'M', '+243808597464', 'student_6ac9ec68536e93.85895725.jpg', 2026, '2026-10-10 09:42:32', 'BIZIMANA', 'CHEF DE VILLAGE', 'MAMIE', 'COMMERCANTE', 'Q.BUJOVU', 'INSTITUT DE GOMA'),
(544, '202627506', 'SANVURA', 'MURHULA', 'FISTON', 'GOMA', '15/08/2008', 'M', '+243975798467', 'student_6ac9ecf01e87b9.03321561.jpg', 2026, '2026-10-10 09:44:48', 'MURHULA', 'COMMERCANT', 'KASHINDI', 'COMMERCANTE', 'Q. KASIKA', 'Institut de Goma'),
(545, '202627507', 'BWIZA', 'KIROKO', 'DEBORAH', 'GOMA', '16/01/2010', 'F', '+243842827896', 'student_6ac9ecf72e5529.10142929.png', 2026, '2026-10-10 09:44:55', 'SIBOMANA', 'ENSEIGNANT', 'BAKUZA', 'COMMERCANTE', 'VILLAGE MURAMBI', 'Institut de Goma'),
(546, '202627508', 'MAPENZI', 'KANYEMERA', 'ESTHER', 'GOMA', '14/10/2009', 'F', '+243833725146', 'student_6ac9ed37c9c900.76658515.png', 2026, '2026-10-10 09:45:59', 'SAFARI', 'COMMERCANT', 'BERIYA', 'COMMERCANTE', 'Q.KASIKA', 'INSTITUT DE GOMA'),
(547, '202627509', 'USHINDI', 'TANGO', 'PLAMEDIE', 'GOMA', '06/09/2009', 'F', '+243995648241', 'student_6ac9edac341b72.74709442.png', 2026, '2026-10-10 09:47:56', 'TANGO', 'FONCTIONNAIRE DE L\'ETAT', 'MAPENDO', 'COMMERCANTE', 'Q. LES VOLCANS', 'Institut de Goma'),
(548, '202627510', 'TUSIME', 'TIBASIMA', 'PLAMEDIE', 'BUNIA', '23/03/2009', 'F', '+243811627402', 'student_6ac9edfdd27474.64945263.png', 2026, '2026-10-10 09:49:17', 'TIBASIMA', 'HUMANITAIRE', 'NDJANGUSI', 'AGENT DE L\'ETAT', 'Q. KASIKA', 'Institut CADASA'),
(549, '202627511', 'ASIFIWE', 'HWABA', 'EDITH', 'BUKAVU', '18/02/2010', 'F', '+243978256939', 'student_6ac9ee30b9a608.03708601.png', 2026, '2026-10-10 09:50:08', 'HWABA', 'COMMERCANT', 'KIRIZA', 'HUMANITAIRE', 'Q.KATINDO', 'INSTITUT DE GOMA'),
(550, '202627512', 'TUISINGIZE', 'RUKAMBA', 'JOYEUSE', 'KIWANJA', '12/10/2009', 'F', '+243994302423', 'student_6ac9eec42310c6.77254091.png', 2026, '2026-10-10 09:52:36', 'NSENGIYUMVA', 'CULTIVATEUR', 'SANANI', 'COMMERCANTE', 'Q. MAJENGO', 'Institut de Goma'),
(551, '202627513', 'AKEZA', 'GIHUGO', 'DIVINA', 'GOMA', '07/11/2009', 'F', '+243998880392', 'student_6ac9eec477fb48.38907426.png', 2026, '2026-10-10 09:52:36', 'GIHUGO', '', 'BABONYE', 'ENSEIGNANTE', 'Q. KASIKA', 'Institut de Goma'),
(552, '202627514', 'CIREZI', 'KAGARABI', 'STEPHANIE', 'RUTSHURU', '14/10/2010', 'F', '+243976529492', 'student_6ac9ef13296942.67908087.png', 2026, '2026-10-10 09:53:55', 'KAGARABI', 'COMMERCANT', 'KIKA ALIMASI', 'MENAGERE', 'Q.MABANGA NORD', 'INSTITUT DE GOMA'),
(553, '202627515', 'MUHIMA', 'KIBANDJA', 'CELESTINE', 'GOMA', '08/03/2005', 'F', '', 'student_6ac9ef9faf1164.01324148.png', 2026, '2026-10-10 09:56:15', 'MUHIMA', 'SECOPER', 'BWIRA', 'MENAGERE', 'Q. MABANGA SUD', 'Institut de Goma'),
(554, '202627516', 'NYAMUHANGA', 'BWINJA', 'DESANGES', 'BUKAVU', '21/08/2007', 'F', '+243896910146', 'student_6ac9efc53213d0.02764276.png', 2026, '2026-10-10 09:56:53', 'NYAMUHANGA', 'SERVICE DE CADASTRE', 'NSIMIRE', 'COMMERCANTE', 'Q. KYESHERO', 'Institut MAPENDO'),
(555, '202627517', 'BWANAALI', 'NYEMBO', 'JUVENAL', 'KISANGANI', '23/07/2010', 'M', '+243821349724', 'student_6ac9efe67cbcb6.34252973.jpg', 2026, '2026-10-10 09:57:26', 'BWANAALI', 'MEDECIN', 'SITALA', 'INFIRMIERE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(556, '202627518', 'ALIMASI', 'APEMBA', 'QUEEN', 'GOMA', '24/12/2008', 'F', '+243994715472', 'student_6ac9f06bea6ff6.21668393.png', 2026, '2026-10-10 09:59:39', 'ALIMASI', 'ENSEIGNANT', 'KACHIBI', 'COMMERCANTE', 'Q. VIRUNGA', 'Institut de Goma'),
(557, '202627519', 'SINGBANGBE', 'EWAYA', 'BEYOND', 'KISANGANI', '20/02/2009', 'F', '+243812186362', 'student_6ac9f0b9be85f1.27983073.png', 2026, '2026-10-10 10:00:57', 'EWAYA', 'AGENT AU PNUD', 'BIBISHE', 'COMMERCANTE', 'Q. KATINDO', 'Institut de Goma'),
(558, '202627520', 'IRAKIZA', 'NSENGIYUNVA', 'DAVID', 'BUNAGANA', '18/07/2009', 'M', '+243977948802', 'student_6ac9f0e98a4137.90306594.jpg', 2026, '2026-10-10 10:01:45', 'NSENGIYUNVA', 'AGRICULTEUR', 'N\'RIBORA', 'MENAGERE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(559, '202627521', 'KAOTHA', 'KASE', 'REGINE', 'KITCHANGA', '09/12/2011', 'F', '+243895010764', 'student_6ac9f13ec9bcc5.63383536.png', 2026, '2026-10-10 10:03:10', 'BULAMBA', 'HUMANITAIRE', 'BUSHASHIRE', 'COMMERCANTE', 'Q. NDOSHO', 'Institut de Goma'),
(560, '202627522', 'KUBUYA ', 'MAHALI ', 'JUNIOR', 'GOMA', '11/07/2006', 'M', '+243902423165', 'student_6ac9f14d34f247.98616828.jpg', 2026, '2026-10-10 10:03:25', 'MAHALI', 'COMMERCANT', 'NYOTA', 'COMMERCANTE', 'Q. LES VOLCANS', 'Institut de Goma'),
(561, '202627523', 'NGALIA', 'KITETE', 'NVELLA', 'KALIMA', '30/07/2010', 'F', '+243975983928', 'student_6ac9f1dad3d773.38636530.png', 2026, '2026-10-10 10:05:46', 'KITETE', 'MEDECIN', 'ZAHABU', 'COMMERCANTE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(562, '202627524', 'NZIGIRE', 'MITIMA', 'GIMMIE', 'GOMA', '26/07/2009', 'F', '+243962261408', 'student_6ac9f205ce0f67.59977047.png', 2026, '2026-10-10 10:06:29', 'MITIMA', 'COMMISSIONNAIRE', 'CHEKANABO', 'COMMERCANTE', 'Q. KASIKA', 'Institut de Goma'),
(563, '202627525', 'LUKOO', 'KITSA', 'DELPHIN', 'GOMA', '30/08/2010', 'M', '+243994149296', 'student_6ac9f2ac019065.80269140.jpg', 2026, '2026-10-10 10:09:16', 'KITSA', 'ENSEIGNANT', 'MWAMINI', 'COMMERCANTE', 'Q.KYESHERO', 'INSTITUT DE GOMA'),
(564, '202627526', 'KIREZI', 'SENGABO', 'KEVIN', 'GOMA', '19/09/2008', 'M', '+243897586335', 'student_6ac9f2b24e7213.49633594.jpg', 2026, '2026-10-10 10:09:22', 'SENGABO', 'ENSEIGNANT', 'MUKESHIMANA', 'MEDECIN', 'Q. KYESHERO', 'Institut de Goma'),
(565, '202627527', 'BINDU', 'MAVIRE', 'STEVEN', 'GOMA', '02/01/2009', 'M', '+243983742617', 'student_6ac9f2f2d22a68.73634035.jpg', 2026, '2026-10-10 10:10:26', 'MAVIRE', 'COMMERCANT', 'SEDIRE', 'MENAGERE', 'Q. KATOYI', 'Institut de Goma'),
(566, '202627528', 'KAKIRA', 'CHIKURU', 'GADE', 'GOMA', '05/08/2010', 'M', '+243973473417', 'student_6ac9f360d064e2.37558087.jpg', 2026, '2026-10-10 10:12:16', 'KASI', 'COMMERCANT', 'BALAGA', 'COMMERCANTE', 'Q. MAPENDO', 'Institut de Goma'),
(567, '202627529', 'KYAKIMWA', 'NZOLOKA', 'RUTH', 'GOMA', '07/07/2011', 'F', '+243973464003', 'student_6ac9f3a072a316.12192536.png', 2026, '2026-10-10 10:13:20', 'VWIRA', '', 'MAKUTA', 'COMMERCANTE', 'Q.MAJENGO', 'INSTITUT DE GOMA'),
(568, '202627530', 'MAGAMBO', 'KARUHIJE', 'NATHANAEL', 'GOMA', '17/03/2009', 'M', '+243990651828', 'student_6ac9f74ddf94e6.25506522.jpg', 2026, '2026-10-10 10:29:01', 'KARUHIJE', 'COMMERCANT', 'IMANI', 'COMMERCANTE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(569, '202627531', 'KIZUNGU', 'NGALAMULUME', 'MOISE', 'GOMA', '12/12/2011', 'M', '+243973616524', 'student_6ac9f76fc44583.37505677.jpg', 2026, '2026-10-10 10:29:35', 'KIZUNGU', '-', 'MBOMBO', 'COMMERCANTE', 'Q. KATINDO', 'Institut de Goma'),
(570, '202627532', 'ERIVUKU', 'SOKONI', 'ISRAEL', 'GOMA', '26/07/2012', 'M', '', 'student_6ac9f78c78b094.87406875.jpg', 2026, '2026-10-10 10:30:04', 'KAMBALE', '', 'KATUNGU', 'MENAGERE', 'Q. MURARA', 'Institut de Goma'),
(571, '202627533', 'ELIHU', 'MUNYI', 'PACIFIQUE', 'GOMA', '29/12/2012', 'M', '+243994333644', 'student_6ac9f8420fa695.22016039.jpg', 2026, '2026-10-10 10:33:06', 'AMANI', 'ADMINISTREUR', 'NEEMA', 'COMMERCANTE', 'Q. MABANGA-SUD', 'INSTITUT MIKENO NC'),
(572, '202627534', 'KALAWE', 'MAHAMOUD', 'GLADY', 'GOMA', '26/11/2008', 'M', '+243', 'student_6ac9f84813a853.43146889.jpg', 2026, '2026-10-10 10:33:12', 'AMISI', 'COMMERCANT', 'KABUO', 'COMMERCANTE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(573, '202627535', 'NURU', 'NGILIMA', 'AZANDE', 'GOMA', '14/02/2013', 'M', '+243994332223', 'student_6ac9f84ae15477.28934817.jpg', 2026, '2026-10-10 10:33:14', 'NGILIMA', 'MECANICIEN', 'KITUNGA', 'COMMERCANTE', 'Q. KATINDO', 'Institut de Goma'),
(574, '202627536', 'MUCHANGA', 'BIKANABA', 'JAYSON', 'GOMA', '30/06/2010', 'M', '+243974279738', 'student_6ac9f8fa85ae85.60475890.jpg', 2026, '2026-10-10 10:36:10', 'MUCHANGA', 'ELECTRICIEN', 'KIKANDI', 'COMMERCANTE', 'Q. MABANGA-SUD', 'Institut de Goma'),
(575, '202627537', 'ZIGASHANE', 'BALUME', 'GRADY', 'KALEMIE', '25/06/2012', 'M', '+243907436742', 'student_6ac9f9195ab697.01683982.jpg', 2026, '2026-10-10 10:36:41', 'BALUME', 'COMMERCANT', 'KASEYA', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(576, '202627538', 'KAROMO', 'KAMPY', 'MOISE', 'GOMA', '11/11/2009', 'M', '+243990490094', 'student_6ac9f965a01b88.19178274.jpg', 2026, '2026-10-10 10:37:57', 'KAROMO', 'AGENT CROIX ROUGE', 'NIKUZE', 'HUMANITAIRE', 'Q.MURARA', 'INSTITUT DE GOMA'),
(577, '202627539', 'KANGELE', 'KYALONDAWA', 'RICHARD', 'BUKAVU', '03/05/2012', 'M', '+243902820180', 'student_6ac9f9b16b0863.05750940.jpg', 2026, '2026-10-10 10:39:13', 'KANGELE', 'COMMERCANT', 'NABITEMA', 'MENAGERE', 'Q. KASIKA', 'Institut nde Goma'),
(578, '202627540', 'RYSHENDE', 'BIRIKO', 'ARSENE', 'GOMA', '12/12/2009', 'M', '+243902498484', 'student_6ac9f9db055ff2.29863640.jpg', 2026, '2026-10-10 10:39:55', 'RYSHENDE PASCAL', 'MENUISIER', 'LOFEMBA', '', 'Q. LES VOLCANS', 'Institut de Goma'),
(579, '202627541', 'MUKOMBOZI', 'WITANDAYE', 'BLAISE', 'BUKAVU', '03/03/2008', 'M', '+243972890620', 'student_6ac9fa4683a185.74283603.jpg', 2026, '2026-10-10 10:41:42', 'WITANDAYE', '', 'SAFI', 'COMMERCANTE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(580, '202627542', 'USHINDI', 'KACHELE', 'GHISLAIN', 'GOMA', '28/09/2011', 'M', '+243992231847', 'student_6ac9fa645daa63.05003973.jpg', 2026, '2026-10-10 10:42:12', 'MWENZETU', 'COMMERCANT', 'NSIMIRE', 'COMMERCANTE', 'Q. MAPENDO', 'Iinstitut nde Goma'),
(581, '202627543', 'MUGISHO', 'KABENE', 'CEDRICK', 'GOMA', '08/02/2011', 'M', '+243975253702', 'student_6ac9fb1c8c42f6.39536165.jpg', 2026, '2026-10-10 10:45:16', 'KABENE', 'PLOMBIER', 'FURAHA', 'COMMERCANTE', 'Q.KATOYI', 'INSTITUT SAINT MICHEL'),
(582, '202627544', 'MBAKA', 'OLENGA', 'MUBARACK', 'GOMA', '20/06/2011', 'M', '+243993180561', 'student_6ac9fb68c77c95.16438169.jpg', 2026, '2026-10-10 10:46:32', 'MBAKA', 'INGENIEUR', 'KITENGE', 'INFIRMATICIENNE', 'Q. KATINDO', 'Institut de Goma'),
(583, '202627545', 'BUNDIBALO', 'RISASI', 'JOSUE', 'GOMA', '22/10/2010', 'M', '+243995471210', 'student_6ac9fc1513ed18.98831687.jpg', 2026, '2026-10-10 10:49:25', 'RISASI', 'COMMERCANT', 'CHRISTINE', 'COUTURIERE', 'Q. MABANGA-SUD', 'Institut de Goma'),
(584, '202627546', 'KAMULUME', 'MULIMA', 'ARSENE', 'KASONGO', '16/02/2013', 'M', '+243974230849', 'student_6ac9fc28a6ab08.37718661.jpg', 2026, '2026-10-10 10:49:44', 'KAMULUME', 'AVOCAT', 'PAYPAY', 'MENAGERE', 'Q. MABANGA SUD', 'Institut de Goma'),
(585, '202627547', 'KANANE', 'GASHANDO', 'LAMEKC', 'GOMA', '10/08/2012', 'M', '+243', 'student_6ac9fc28abd550.94653700.jpg', 2026, '2026-10-10 10:49:44', 'BIZIMANA', 'CHAUFFEUR', 'RIZIKI', 'MENAGERE', 'Q.MAJENGO', 'INSTITUT USHINDI'),
(586, '202627548', 'BACHU', 'BISHOVU', 'DIDIER', 'GOMA', '05/07/2010', 'M', '+243995614709', 'student_6ac9fcd925ac40.73418276.jpg', 2026, '2026-10-10 10:52:41', 'BACHU', 'AGENT DE L\'ETAT', 'MAPENDO', 'COMMERCANTE', 'Q. MURARA', 'Institut de Goma'),
(587, '202627549', 'SERUSHAGO', 'NIKUZE', 'MARIE', 'GOMA', '03/08/2011', 'F', '+2439998577430', 'student_6ac9fd09ca7ec5.07057159.png', 2026, '2026-10-10 10:53:29', 'SERUSHAGO', 'ENSEIGNANT', 'MBULA', 'COMMERCANTE', 'Q.MAJENGO', 'INSTITUT MAENDELEO'),
(588, '202627550', 'KUBUYA', 'TUSSI', 'HERVE', 'GOMA', '25/04/2010', 'M', '+243991356020', 'student_6ac9fd2b524eb1.65597372.jpg', 2026, '2026-10-10 10:54:03', 'TUSSI', 'ELECTRICIEN', 'KAVIRA', 'MENAGERE', 'Q. MABANGA NORD', 'Institut de Goma'),
(589, '202627551', 'KAMBALE ', 'KALONGO', 'MICHAEL', 'GOMA', '20/09/2010', 'M', '+243900214758', 'student_6ac9fd7dbca912.50956405.jpg', 2026, '2026-10-10 10:55:25', 'KALONGO', 'ENSEIGNANT', 'KAHAMBU', 'COUTURIERE', 'Q. MABANGA-NORD', 'Institut de Goma'),
(590, '202627552', 'MUGOLI', 'RUSANGIZA', 'PROVIDENCE', 'GOMA', '03/01/2012', 'F', '+243', 'student_6ac9fe05b40bb2.31739124.png', 2026, '2026-10-10 10:57:41', 'JUAKALI', 'PASTEUR', 'RIZIKI', 'MENAGERE', 'Q.HIMBI', 'C.S. MAMA SOPHIE HIMBI'),
(591, '202627553', 'BAHATI', 'MUGISHO', 'JUNIOR', 'GOMA', '25/07/2013', 'M', '+243994131662', 'student_6ac9fe25eed0d3.63139795.jpg', 2026, '2026-10-10 10:58:13', 'MUGISHO', 'CHANGEUR DES MONNAIES', 'NANKAVU', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut Visoke'),
(592, '202627554', 'KITOKO', 'LUTULA', 'JEAN', 'GOMA', '10/06/2011', 'M', '', 'student_6ac9fe55162636.07925573.jpg', 2026, '2026-10-10 10:59:01', 'CEPHAS KITOKO', 'ELECTRONICIEN', 'MPALA', 'COMMERCANTE', 'Q. MURARA', 'INSTITUT MIKENO NC'),
(593, '202627555', 'MUFUNDI', 'BUIFULO', 'DESTIN', 'GOMA', '14/05/2010', 'M', '+243994184046', 'student_6ac9febed57648.28803161.jpg', 2026, '2026-10-10 11:00:46', 'MUFUNDI', 'ENSEINGNANT', 'MURAIRI', 'Commerçante', 'Q. MAJENGO', 'INSTITUT DE GOMA'),
(594, '202627556', 'CUBAKA ', 'NTABOBA', 'MARCELIN', 'GOMA', '02/05/2012', 'M', '+243993028265', 'student_6ac9fedf28d3b6.95974590.jpg', 2026, '2026-10-10 11:01:19', 'NTABOBA', 'COMMERCANT', 'NZIGIRE', 'MENAGERE', 'Q. MURARA', 'Institut Mwanga'),
(595, '202627557', 'KIMBUNDA', 'MUTALEMBA', 'JORDAN ', 'RWINDI', '12/04/2011', 'M', '+243990659357', 'student_6ac9ff05db0bf7.41323738.jpg', 2026, '2026-10-10 11:01:57', 'KIMBU', 'GENIE CIVIL', 'GENTIL', 'COMMERCANTE', 'Q. MAJENGO', 'Institut de Goma'),
(596, '202627558', 'KATANGILA', 'BWENGE', 'LAURENT', 'GOMA', '11/11/2013', 'M', '+243978106900', 'student_6ac9ff06ac43e2.04334871.jpg', 2026, '2026-10-10 11:01:58', 'KATANGILA', 'DOUANIER', 'ELODIE', 'COMMERCANTE', 'Q.MABANGA SUD', 'INSTITUT BYAHI'),
(597, '202627559', 'AGANZE', 'MUNVANO', 'CHRISTNOVIE', 'GOMA', '30/09/2012', 'M', '+2439775078427', 'student_6ac9ff70445f97.79414279.jpg', 2026, '2026-10-10 11:03:44', 'SANGO', 'PASTEUR', 'NZIGIRE', 'Commerçante', 'Q. KASIKA', 'INSTITUT DE GOMA'),
(598, '202627560', 'NSHOKANO', 'KAKUDJA', 'MICKAEL', 'BUKAVU', '16/09/2012', 'M', '+243995843884', 'student_6ac9ff7bd43e36.79966381.jpg', 2026, '2026-10-10 11:03:55', 'KAKUDJA', 'COMMERCANT', 'MAYANGE', 'MENAGERE', 'Q. MURARA', 'Institut de Goma'),
(599, '202627561', 'MBUYI', 'NDJIBU', 'JUNIOR', 'GOMA', '25/12/2011', 'M', '+243973431906', 'student_6ac9ffd4c13b47.76795932.jpg', 2026, '2026-10-10 11:05:24', 'MBUYI', 'CHAUFFEUR', 'ANUARITE', 'COMMERCANTE', 'Q.MABANGA SUD', 'INSTITUT DE GOMA'),
(600, '202627562', 'MVUAMA', 'BAMANA', 'GLOIRE', 'GOMA', '21/11/2012', 'M', '+243973552769', 'student_6ac9fff39f3a45.46980585.jpg', 2026, '2026-10-10 11:05:55', 'MVUAMA', 'CONSTRUCTEUR', 'TUNUNGA', 'COMMERCANTE', 'Q. MABANGA-SUD', 'CS MAMA YETU'),
(601, '202627563', 'MUHINDO ', 'BANDU', 'MANASSE', 'GOMA', '12/08/2014', 'M', '+243976728688', 'student_6aca0001582618.94527393.jpg', 2026, '2026-10-10 11:06:09', 'BANDU', 'ENSEIGNANT', 'KISIMIRA', 'Commerçante', 'Q. VIRUNGA', 'INSTITUT VIRUNGA QUARTIER'),
(602, '202627564', 'NYAMULEMI', 'MANZI', 'AUGUSTIN', 'GOMA', '20/08/2011', 'M', '+243975905350', 'student_6aca0050a6ef35.73179970.jpg', 2026, '2026-10-10 11:07:28', 'BIRAMIRWA', 'COMMERCANT', 'FURAHA', 'COMMERCANTE', 'Q. KASIKA', 'Institut de Goma'),
(603, '202627565', 'MURHULA', 'MATAKUMBA', 'GUILLAUME', 'GOMA', '09/04/2011', 'M', '', 'student_6aca00c19143b0.11651448.jpg', 2026, '2026-10-10 11:09:21', 'PONDO', 'INFIRMIER', 'ROSINE', 'Commerçante', 'Q. HIMBI', 'INSTITUT MONT CARMEL'),
(604, '202627566', 'MURHULA', 'MATERANYA', 'GUERSHOM', 'GOMA', '25/05/2011', 'M', '+243994203296', 'student_6aca010ad9c212.35167740.jpg', 2026, '2026-10-10 11:10:34', 'BYAMUNGU', 'DOCTEUR', 'KAVIRA', 'COMMERCANTE', 'Q.KASIKA', 'INSTITUT DE GOMA'),
(605, '202627567', 'BALUME', 'SHAURI', 'AUGUSTIN', 'ISIRO', '12/12/2012', 'M', '+243817665198', 'student_6aca01486840b3.60445092.jpg', 2026, '2026-10-10 11:11:36', 'SHAURI', 'COMMERCANT', 'MWENGE', 'COMMERCANTE', 'Q. MURARA', 'Institut Mikeno NC'),
(606, '202627568', 'BIMULASHI', 'TWAHA', 'SELUWA', 'GOMA', '28/12/2011', 'F', '+243997732132', 'student_6aca01523fb900.98895100.png', 2026, '2026-10-10 11:11:46', 'TWAHA', 'INFIRMIER', 'YALALA', 'Commerçante', 'Q. MABANGA SUD', 'INSTITUT DE GOMA'),
(607, '202627569', 'KAMANGO', 'MADEMA', 'CHRISTAGIE', 'KISANGANI', '19/02/2011', 'F', '+243998837674', 'student_6aca01a0e21e28.08495268.png', 2026, '2026-10-10 11:13:04', 'KAMANGO', 'MEDECIN', 'MONIQUE', 'MENAGERE', 'Q. KASIKA', 'Institut de Goma'),
(608, '202627570', 'LWATUMBA', 'KAMATE', 'JOSKY', 'GOMA', '29/05/2011', 'M', '+243975421260', 'student_6aca0227bb0819.21968231.jpg', 2026, '2026-10-10 11:15:19', 'KISEMBO', 'COMMERCANT', 'SHAKILA', 'COMMERCANTE', 'Q.MIKENO', 'ECOLE INTERNATIONALE LES ELITES'),
(609, '202627571', 'AMISI', 'KAZIGA', 'DANIEL', 'GOMA', '20/03/2012', 'M', '+243985538578', 'student_6aca023ae38f32.60529359.jpg', 2026, '2026-10-10 11:15:38', 'AMISI', 'COMMERCANT', 'AZIZA', 'COMMERCANTE', 'Q. MURARA', 'Lycée Kimbilio'),
(610, '202627572', 'SAFARI', 'NGOROZI', 'MICHAEL', 'GOMA', '22/04/2010', 'M', '+243972022705', 'student_6aca023b38e4d3.07013963.jpg', 2026, '2026-10-10 11:15:39', 'SAFARI', 'Commerçant', 'SAKINA', 'Commerçante', 'Q. MABANGA SUD', 'INSTITUT DE GOMA'),
(611, '202627573', 'AHADI', 'HWABA', 'ELVINE', 'BUKAVU', '06/03/2012', 'F', '+243978256939', 'student_6aca023f1bd467.12259803.png', 2026, '2026-10-10 11:15:43', 'BAKUNGU', 'COMMERCANT', 'KIRIZA', 'HUMANITAIRE', 'Q. HIMBI', 'Institut de Goma'),
(612, '202627574', 'KWITONDA', 'NDABAHIMYE', 'MARCELIN', 'GOMA', '28/08/2010', 'M', '', 'student_6aca02f03c56b0.90646841.jpg', 2026, '2026-10-10 11:18:40', 'DAMIEN', 'ENSEIGNANT ESU', 'ICHIMANIMPAYE', 'ENSEIGNANTE EPST', 'Q. MAJENGO', 'INSTITUT DE GOMA'),
(613, '202627575', 'NZANZU', 'UPESI', 'MANASSE', 'GOMA', '09/07/2011', 'M', '+24393505020', 'student_6aca02fa7f7d66.76325957.jpg', 2026, '2026-10-10 11:18:50', 'UPESI', 'BANQUIER', 'BAHATI', 'COMMERCANTE', 'Q. MURARA', 'Institut de Goma'),
(614, '202627576', 'BAUMA', 'KANANE', 'ACACCIA', 'GOMA', '22/02/2010', 'M', '+243816398252', 'student_6aca03034ab087.77945084.jpg', 2026, '2026-10-10 11:18:59', 'BAUMA', '', 'KAMARA', 'COMMERCANTE', 'Q. MAJENGO', 'CS CHILDREN\'S VOICE'),
(615, '202627577', 'KITO', 'TSHANDA', 'EUPHREM', 'KASINDI', '05/09/2010', 'M', '+243972960111', 'student_6aca0358afdff7.05625940.jpg', 2026, '2026-10-10 11:20:24', 'TCHANDA', 'AGENT DE L\'ETAT', 'IMOA', 'COMMERCANTE', 'Q.KATOYI', 'INSTITUT DE GOMA'),
(616, '202627578', 'RAMAZANI ', 'MOUSTAFA', 'AKIM', 'GOMA', '08/08/2012', 'M', '+243997114000', 'student_6aca03bb205b71.28050061.jpg', 2026, '2026-10-10 11:22:03', 'MOUSTAFA', 'ENTREPRENEUR', 'JOLIE', 'Commerçante', 'Q. VIRUNGA', 'INSTITUT DE GOMA'),
(617, '202627579', 'KATSUVA', 'WASINGYA', 'FRANCK', 'KINSHASA', '07/09/2009', 'M', '+243979595353', 'student_6aca03c560c420.14788716.jpg', 2026, '2026-10-10 11:22:13', 'KATSUVA', 'MILITAIRE', 'KAHINDO', '', 'Q. VIRUNGA', 'Institut de Goma'),
(618, '202627580', 'DJUMA', 'ANIFA', 'LYNA', 'GOMA', '19/09/2011', 'F', '+243992292927', 'student_6aca03e341bbd2.43168173.png', 2026, '2026-10-10 11:22:43', 'DJUMA', 'AGENT DE L\'ETAT', 'ASHURA', 'COMMERCANTE', 'Q. MABANGA NORD', 'Lycée chemchem'),
(619, '202627581', 'BEROPAROTH', 'MANGE', 'NATHANAEL', 'BUNIA', '29/04/2013', 'M', '+243993174347', 'student_6aca044ca12700.57143093.jpg', 2026, '2026-10-10 11:24:28', 'AKENDA', 'PASTEUR', 'NDARU', 'COMMERCANTE', 'Q.MURARA', 'INSTITUT DE GOMA'),
(620, '202627582', 'LUANDA', 'BATSIBUHE', 'ARSENE', 'GOMA', '02/01/2012', 'M', '+243970741733', 'student_6aca046494db94.46085302.jpg', 2026, '2026-10-10 11:24:52', 'TSII', 'COMPTABLE', 'NEEMA', 'MENAGERE', 'Q. NDOSHO', 'C.S LA JOIE'),
(621, '202627583', 'KALUMBA', 'MWAMBA', 'DELPHIN', 'GOMA', '11/03/2008', 'M', '+243971547939', 'student_6aca0501df2057.02559799.jpg', 2026, '2026-10-10 11:27:29', 'MWAMBA', 'ENSEIGNANT', 'BAKENGA', 'MENAGERE', 'Q. KATOYI', 'Institut de Goma'),
(622, '202627584', 'ISHIMWE', 'MWANANTEBA', 'JORDAN', 'GOMA', '03/09/2011', 'M', '+243975867502', 'student_6aca0507d4cfc9.42339028.jpg', 2026, '2026-10-10 11:27:35', 'MWANANTEBA', 'ENTREPRENEUR', 'CHRISTINE', 'Commerçante', 'Q. KYESHERO', 'LYCEE ANNUARITE'),
(623, '202627585', 'KULONDWA', 'BUHENDWA', 'BINVENU', 'KIGALI', '10/10/2007', 'M', '+24393991440', 'student_6aca053be67ac2.65971284.jpg', 2026, '2026-10-10 11:28:27', 'BUHENDWA', 'MENUISIER', 'KABIKA', 'COMMERCANT', 'Q.KATOYI', 'INSTITUT DE GOMA'),
(624, '202627586', 'BATENDE', 'PILIPILI', 'GAEL', 'GOMA', '29/05/2010', 'M', '+243997737256', 'student_6aca058b1b63e1.85933415.jpg', 2026, '2026-10-10 11:29:47', 'MUHIMA', 'COMMERCANT', 'ASIFIWE', 'COMMERCANTE', 'Q. MABANGA-SUD', 'Institut de Goma'),
(625, '202627587', 'BARAKA', 'BAHATI', 'QUEEN', 'GOMA', '04/04/2011', 'M', '+243992157165', 'student_6aca05a3722949.00717102.png', 2026, '2026-10-10 11:30:11', 'BAHATI', 'COMMERCANT', 'KUBUTANWA', 'MEDECIN', 'Q. KATOYI', 'Institut de Goma'),
(626, '202627588', 'BANYWESIZE', 'REPONSE', 'KEVIN', 'GOMA', '10/10/2010', 'M', '+243995725195', 'student_6aca05b2da7549.19107462.jpg', 2026, '2026-10-10 11:30:26', 'BANYWESIZE', 'COMMERCANT', 'NYAKASANE', 'Commerçante', 'Q. HIMBI', 'INSTITUT DE GOMA'),
(627, '202627589', 'MUTOMBO', 'KADIMA', 'STYVE', 'GOMA', '24/12/2010', 'M', '+243990468027', 'student_6aca063100ef30.41981176.jpg', 2026, '2026-10-10 11:32:33', 'KADIMA', 'AGENT DE L\"ETAT', 'MUMBILI', 'MANAGERE', 'Q.MURARA', 'C.S. BIRORO'),
(628, '202627590', 'PALUKU', 'MUNGERE', 'BRAYAN', 'GOMA', '27/12/2011', 'M', '+243993505020', 'student_6aca0642163f87.19007307.jpg', 2026, '2026-10-10 11:32:50', 'ISAC MUNGERE', 'AGENT DE L\'ETAT', 'ADELINE KAHINDO', 'AGENT DE L\'ETAT', 'Q. MURARA', 'Institut de Goma'),
(629, '202627591', 'MUMBERE', 'KASAYI', 'HERMAN', 'GOMA', '28/06/2011', 'M', '+243994904137', 'student_6aca066ee53778.50669161.jpg', 2026, '2026-10-10 11:33:34', 'KATEMBO', 'LIBERAL', 'UWIMANA', 'MENAGERE', 'Q. VIRUNGA', 'INSTITUT SAINT-ANDRE'),
(630, '202627592', 'MASIKA', 'KAPINGA', 'ESTHER', 'GOMA', '03/03/2012', 'F', '+243990563703', 'student_6aca06887b26c0.51820530.png', 2026, '2026-10-10 11:34:00', 'BYAMUNGU', 'HUMANITAIRE', 'KABUO', 'COMMERCANTE', 'Q.MABANGA SUD', 'Institut Uzima'),
(631, '202627593', 'MUHINDO', 'LUKOO', 'CHANCEL', 'GOMA', '07/03/2012', 'M', '', 'student_6aca07045eae58.15044519.jpg', 2026, '2026-10-10 11:36:04', 'BAENI', 'CONSTRUCTEUR', 'KAMEME', 'MENAGERE', 'Q. MABANGA-SUD', 'CS LA BIENVEILLANCE'),
(632, '202627594', 'BIZOGA', 'NYENYEZI', 'GRADIE', 'GOMA', '12/03/2010', 'M', '+243963299441', 'student_6aca072c263967.47061599.jpg', 2026, '2026-10-10 11:36:44', 'BIZOGA', 'AGENT ALPHA MINE', 'NYEMBO', 'MENAGERE', 'Q.MURARA', 'INSTITUT DE GOMA'),
(633, '202627595', 'LOLONGA', 'AHOKA', 'BENJAMIN', 'GOMA', '31/10/2010', 'M', '+243995153200', 'student_6aca075621a658.83830669.jpg', 2026, '2026-10-10 11:37:26', 'LOLONGA', 'MECANICIEN', 'MULIRI', 'COMMERCANTE', 'Q. MIKENO', 'Institut de Goma'),
(634, '202627596', 'LOLA', 'MWANA', 'ROLAND', 'BUKAVU', '11/11/2012', 'M', '+243974983622', 'student_6aca07b521e8f0.93142469.jpg', 2026, '2026-10-10 11:39:01', 'KATULA', 'DOCTEUR', 'BAHAYA', 'DECLARANTE EN DOUANE', 'Q. MURARA', 'INSTITUT DE GOMA'),
(635, '202627597', 'BUKI', 'BAHIZI', 'PONTIEN', 'GOMA', '03/02/2011', 'M', '+243910321310', 'student_6aca082111edc6.77761835.jpg', 2026, '2026-10-10 11:40:49', 'BUKI', 'TAXIMAINE', 'KWABO', 'COMMERCANTE', 'Q. MABANGA-SUD', 'Institut de Goma'),
(636, '202627598', 'FURAHA', 'BABONANGENDA', 'HELENE', 'GOMA', '13/02/2015', 'F', '+243975549701', 'student_6aca09b0e088b1.28191554.png', 2026, '2026-10-10 11:47:28', 'BABONANGENDE', 'ENSEIGNANT', 'NTAMUKIZA', 'COMMERCANTE', 'Q. MAJENGO', 'CS AIGLE PECHEUR');
INSERT INTO `student_tb` (`id`, `matricule`, `fname`, `lname`, `sname`, `pob`, `dob`, `sex`, `phone`, `image`, `admission_year`, `created_at`, `father`, `fatherprofession`, `mother`, `motherprofession`, `address`, `provschool`) VALUES
(637, '202627599', 'AYAGIRWE', 'MIHIGO', 'ROSALIE', 'BUKAVU', '24/09/2014', 'F', '+243994840051', 'student_6aca09c191d9a1.39677005.png', 2026, '2026-10-10 11:47:45', 'NTAKOBAHABIRE', 'DOCTEUR', 'BAHATI', 'MENAGERE', 'Q.KYESHERO', 'E.P. HOZIANA'),
(638, '202627600', 'ZIHALIRWA', 'BISIMWA', 'JEAN DE LA CROIX', 'GOMA', '07/07/2012', 'M', '+243976705057', 'student_6aca0a9dae51d8.45882232.jpg', 2026, '2026-10-10 11:51:25', 'BISIMWA', 'MEDECIN', 'NTAKUBUSOGA', 'COMMERCANTE', 'Q. MABANGA-SUD', 'EP. CHIPUKO'),
(639, '202627601', 'KAMULUME', 'MANGAZA', 'ORNELLA', 'GOMA', '29/01/2015', 'F', '+243991342655', 'student_6aca0aa82a75f3.22921079.png', 2026, '2026-10-10 11:51:36', 'KAMULUME', 'AVOCAT', 'PAYPAY', 'MENAGERE', 'Q.MABANGA SUD', 'E.P. CHIPUKO'),
(640, '202627602', 'BUNYIBUNYI', 'KABUMBA', 'HONORE', 'GOMA', '03/04/2015', 'M', '+243994941953', 'student_6aca0aeecb3f45.52430597.jpg', 2026, '2026-10-10 11:52:46', 'KABUMBA', 'ENSEIGNANT', 'KAKURU', 'COMMERCANTE', 'Q. NDOSHO', 'cs saint Jean Marie Vianney'),
(641, '202627603', 'NABINTU', 'KARHEGANE', 'MARIANA', 'GOMA', '30/10/2014', 'F', '+243977834028', 'student_6aca0b516b8ee0.85330299.png', 2026, '2026-10-10 11:54:25', 'LWABOSHI', 'PASTEUR', 'MALINYOTA', 'COMMERCANTE', 'Q. MABANGA-SUD', 'EP FURAHA'),
(642, '202627604', 'NEEMA', 'LUKONGE', 'STELLA', 'GOMA', '11/05/2014', 'F', '+243976123127', 'student_6aca0b9a5d0cc1.37226869.png', 2026, '2026-10-10 11:55:38', 'BAHATI', 'AGENT DE L\'ETAT', 'NZELE', 'COUTURIERE', 'Q.OFFICE 2', 'E.P. BOUCLIER JOSEPH'),
(643, '202627605', 'BIKINGA', 'TUUNGANE', ' PRINCE', 'GOMA', '27/06/2014', 'M', '+243993292187', 'student_6aca0bb9840f68.07308394.jpg', 2026, '2026-10-10 11:56:09', 'NDAGIJIMANA', 'ENSEIGNANT', 'BORA BIRIKO', 'ENSEIGNANTE', 'Q. MAJENGO', 'CS Ushindi majengo'),
(644, '202627606', 'REHEMA', 'MUTOKAMBALI', 'AMINA', 'GOMA', '28/10/2013', 'F', '', 'student_6aca0c123db921.74791756.png', 2026, '2026-10-10 11:57:38', 'MUTOKAMBALI', '', 'BAHATI', 'COMMERCANTE', 'Q. MAPENDO', 'EP. CHIPUKO'),
(645, '202627607', 'AHADI', 'JUGUNYA', 'ETIENNE', 'GOMA', '21/08/2014', 'M', '+243992091234', 'student_6aca0c79c819f6.63528193.jpg', 2026, '2026-10-10 11:59:21', 'JUGUNYA', 'COMMERCANT', 'NYIRAHABIMANA', 'COMMERCANTE', 'Q. MAPENDO', 'EP Saint Benoit'),
(646, '202627608', 'KAMANGO', 'MALIYABWANA', 'BENEDICT', 'GOMA', '30/06/2010', 'F', '+243893309388', 'student_6aca0caf06ad56.35672954.png', 2026, '2026-10-10 12:00:15', 'DIEUDONNE', 'INGENIEUR', 'MYRIAM', 'COMMERCANTE', 'Q.KATINDO', 'E.P. MAENDELEO'),
(647, '202627609', 'BAZILERHE', 'MANZI', 'JEMIMA', 'GOMA', '21/12/2015', 'F', '+243905278864', 'student_6aca0ccec111b1.87248973.png', 2026, '2026-10-10 12:00:46', 'BIRHAMIRWA', 'COMMERCANT', 'FURAHA', 'COMMERCANTE', 'Q. KASIKA', 'EP. MONT CARMEL'),
(648, '202627610', 'TUISHIME', 'BIGIRIMANA', 'ORENE', 'BUHIMA', '08/08/2011', 'F', '+243975212819', 'student_6aca0cf30d9884.48581273.png', 2026, '2026-10-10 12:01:23', 'BIGIRIMANA', 'LIBERAL', 'UWAMAHORO', 'Commerçante', 'Q. MAJENGO', 'EP2 KIBUMBA'),
(649, '202627611', 'BAHATI', 'KABIONA', 'MICHELINE', 'GOMA', '20/06/2012', 'F', '++243978918815', 'student_6aca0de60bb716.95237401.jpg', 2026, '2026-10-10 12:05:26', 'PATRICK', 'COMMISSIONNAIRE', 'NEEMA', 'COMMERCANTE', 'Q.BUHENE', 'E.P. SAWASAWA'),
(650, '202627612', 'NGAMA', 'KISUBI', 'GYSSE', 'GOMA', '04/01/2014', 'M', '+243999327882', 'student_6aca0dead47871.79900634.jpg', 2026, '2026-10-10 12:05:30', 'WENDA KISUBI', 'COIFFEUR', 'NGOY MIRINDI', 'COIFFEUSE', 'Q. LES VOLCANS', 'EP AOLA'),
(651, '202627613', 'KABUO', 'LUHAYO', 'KETHIA', 'GOMA', '03/02/2014', 'F', '+243991268607', 'student_6aca0e935b7ba0.89435086.png', 2026, '2026-10-10 12:08:19', 'MANONGORO', 'ENSEIGNANT', 'KEZIYA', 'Commerçante', 'Q. MAJENGO', 'CS ELITE MUVANO'),
(652, '202627614', 'BANYANGA', 'BUTAKA', 'ADDI', 'GOMA', '02/03/2012', 'M', '+243994068509', 'student_6aca0eac218e79.31984379.jpg', 2026, '2026-10-10 12:08:44', 'BANYANGA', 'COMMERCANT', 'NOFA RUTARI', 'COMMERCANTE', 'Q. MAJENGO', 'Institut de Goma'),
(653, '202627615', 'AMANI', 'BASHI', 'SHARLE', 'GOMA', '21/02/2016', 'M', '+2439735106', 'student_6aca0f068a91f1.91830212.jpg', 2026, '2026-10-10 12:10:14', 'AMANI', 'COMMERCANT', 'OMBENI', 'COMMERCANTE', 'Q.KATOYI', 'E.P.I.GO'),
(654, '202627616', 'MONGA', 'ABDOUL', 'ARISTOTE', 'BUKAVU', '04/04/2014', 'M', '+243975183543', 'student_6aca0fb2877d01.62734230.jpg', 2026, '2026-10-10 12:13:06', 'MONGA', 'CHAUFFEUR', 'SUZANA', 'Commerçante.', 'Q. MABANGA NORD', 'EP UMOJA'),
(655, '202627617', 'AGANZE ', 'BAHOGWERE ', 'EMMANUEL', 'GOMA', '25/12/2012', 'M', '+243995955038', 'student_6aca0fc60f25c1.10466375.jpg', 2026, '2026-10-10 12:13:26', 'CHIRUZA', 'COORDONNIER', 'KATUNGU', 'COUTURIERE', 'Q. MABANGA SUD', 'ITIG'),
(656, '202627618', 'MARIAMU', 'ALIMASI', 'CHRISTINE', 'GOMA', '15/05/2015', 'F', '', 'student_6aca10071b9fa9.09878422.png', 2026, '2026-10-10 12:14:31', 'MASUMBUKO', 'ENSEIGNANT', 'KITUMAINI', 'COMMERCANTE', 'Q. MABANGA-NORD', 'CS CHILDREN\'S VOICE'),
(657, '202627619', 'LIKOSO', 'BASOSILA', 'SHEKINAH', 'KISANGANI', '06/08/2013', 'F', '+243', 'student_6aca105ddaf308.41746375.png', 2026, '2026-10-10 12:15:57', 'ASSUMANI', 'COMMERCANT', 'BIBISHE', 'AGENT MONUSCO', 'Q.MURARA', 'E.¨P. FARAJA'),
(658, '202627620', 'MWIRHONZI', 'BABUNGA', 'JEAN', 'GOMA', '06/08/2013', 'M', '+243976739546', 'student_6aca11276147e5.05176162.jpg', 2026, '2026-10-10 12:19:19', 'BABUNGA', 'OPERATEUR MINIER', 'MUNGWAKONKWA', 'MENAGERE', 'Q. KATINDO', 'EP Mont Carmel'),
(659, '202627621', 'BAHOTO', 'BOFUKI', 'KENAN', 'GOMA', '06/06/2014', 'M', '+243976510413', 'student_6aca1153761a89.52440820.jpg', 2026, '2026-10-10 12:20:03', 'BAHOTO', 'INGENIEUR', 'KALALA', 'Commerçante', 'Q. MURARA', 'CS MAMA YETU'),
(660, '202627622', 'LOMAMI', 'GEMIMA', 'ALPHONSINE', 'BUKAVU', '28/02/2011', 'F', '+2439O2682041', 'student_6aca1195bedda6.70331644.png', 2026, '2026-10-10 12:21:09', 'LOMAMI', 'LIBERAL', 'AGNES', 'COMMERCANTE', 'Q.MAPENDO', 'E.P/ MAVUNO'),
(661, '202627623', 'MUBUYA ', 'KITSA', 'DELICE', 'GOMA', '12/05/2015', 'M', '+24394149296', 'student_6aca119e2e3f40.52021341.jpg', 2026, '2026-10-10 12:21:18', 'KITSA', 'AGENT DE L\'ETAT', 'MWAMINI', 'COMMERCANTE', 'Q. KYESHERO', 'CS CASTELLA'),
(662, '202627624', 'BYAMUNGU', 'MURHABAZI', 'DAVID', 'GOMA', '17/10/2011', 'M', '+243997848438', 'student_6aca121e99cad1.38465055.jpg', 2026, '2026-10-10 12:23:26', 'PASCAL', 'MENUISIER', 'WIVINE', 'MENAGERE', 'Q. MABANGA SUD', 'INSTITUT DE GOMA'),
(663, '202627625', 'AKONKWA', 'MISAGWE', 'DOCILE', 'GOMA', '15/03/2013', 'F', '+243979551191', 'student_6aca123c6513d0.59905577.png', 2026, '2026-10-10 12:23:56', 'MISAGWE', 'ENSEIGNANT', 'IRAGI', 'COMMERCANTE', 'Q. MAPENDO', 'EP Nengapeta'),
(664, '202627626', 'OWANA', 'KATUMBA', 'AXEL', 'GOMA', '30/09/2013', 'M', '', 'student_6aca1274609d56.58563518.jpg', 2026, '2026-10-10 12:24:52', 'TADUMBA', 'INFORMATICIEN', 'NDOOLE', '', 'Q. MURARA', 'CS MAMA YETU'),
(665, '202627627', 'KAVIRA', 'MWANGUMWANGU', 'LILIANNE', 'RUBARE', '18/10/2012', 'F', '+243977619324', 'student_6aca12d6b6ebe7.62442637.png', 2026, '2026-10-10 12:26:30', 'AWAZI', 'AGENT CNSS', 'MARIE-LOUISE', 'Commerçante', 'Q. MABANGA SUD', 'CS CHILDRE VOICE'),
(666, '202627628', 'LUHEMBWE', 'KUNGWA', 'BRIGITTE', 'KASONGO', '08/02/2015', 'F', '+243997964741', 'student_6aca12f60b4755.55146329.png', 2026, '2026-10-10 12:27:02', 'LUHEMBWE', 'CHAUFFEUR', 'FURAHA', 'MENAGERE', 'Q.MURARA', 'E.P. CHIPUKO'),
(667, '202627629', 'KANYERE', 'MUKOKOMA', 'TATIANA', 'GOMA', '04/04/2014', 'F', '+243973762209', 'student_6aca13408a00f7.68767414.png', 2026, '2026-10-10 12:28:16', 'KATEMBO', 'TAXIMEN', 'MALIYETU', 'COMMERCANTE', 'Q. MAJENGO', 'EP Mikeno NC'),
(668, '202627630', 'INTWARI', 'BARAMBESHA', 'AIMERY', 'GOMA', '05/12/2013', 'M', '+243998691558', 'student_6aca136662ab81.50892741.jpg', 2026, '2026-10-10 12:28:54', 'BARAMBESHA', 'HUMANITAIRE', 'KAWAYA', 'Commerçante', 'Q. KASIKA', 'EP SAINTE FAMILLE'),
(669, '202627631', 'WENGA', 'WASSO', 'EMMANUEL', 'GOMA', '25/12/2011', 'M', '+143991822767', 'student_6aca13ac46c786.99276018.jpg', 2026, '2026-10-10 12:30:04', 'KASEKE', 'ENSEIGNANT', 'MANYUMBA', 'COMMERCANTE', 'Q. MABANGA', 'EPA FURAHA'),
(670, '202627632', 'ANSIMA', 'MARUME', ' BERNADETTE', 'GOMA', '12/02/2011', 'F', '+243999853997', 'student_6aca142aa1f1c7.56815288.png', 2026, '2026-10-10 12:32:10', 'MARUME', '', 'SOLANGE', 'COMMERCANTE', 'Q.KATINDO', 'E.P. KATINDO'),
(671, '202627633', 'AKOKWA', 'MUGANZA', 'PRISCILLA', 'GOMA', '23/11/2014', 'F', '+243987856769', 'student_6aca143e6f3820.86967605.png', 2026, '2026-10-10 12:32:30', 'MUGANZA', 'MECANICIEN', 'FURAHA SWEDI', 'COMMERCANTE', 'Q. KATINDO', 'EP Mont Carmel'),
(672, '202627634', 'KINGOMBE', 'BWABWA', 'EXAUCE', 'GOMA', '12/02/2011', 'M', '', 'student_6aca147cced742.47544671.jpg', 2026, '2026-10-10 12:33:32', 'TSHILUMBA', 'POLICIER', 'BERNADETTE', 'COMMERCANTE', 'Q. KATINDO', 'CS MUUNGANO'),
(673, '202627635', 'CHUGA', 'LAMAZANI', 'JOSEPH', 'KISANGANI', '12/12/2012', 'M', '+243906006070', 'student_6aca1482c922c8.39882507.jpg', 2026, '2026-10-10 12:33:38', 'CHUGA', 'AGENT RVA', 'BOKOTA', 'Commerçante', 'Q.VIRUNGA', 'EP BAHANUZI'),
(674, '202627636', 'BARAKA', 'RUKIMBA', 'FORTUNE', 'GOMA', '07/08/2015', 'F', '+243901540062', 'student_6aca1516272cd9.63572262.png', 2026, '2026-10-10 12:36:06', 'CHALENGIRE', 'AGENT DE L\'ETAT', 'BANGANA', 'ENSEIGNANTE', 'Q. MAJENGO', 'EP Neema'),
(675, '202627637', 'KEMBO', 'SALEH', 'ELVIS', 'BUNIA', '07/07/2014', 'M', '+243901541513', 'student_6aca15375a1522.46343284.jpg', 2026, '2026-10-10 12:36:39', 'SALEH', 'INGENIEUR', 'MAWAZO', 'MENAGERE', 'Q. MABANGA SUD', 'EP MARIA'),
(676, '202627638', 'MUKOMBELWA', 'LUMAMI', 'VERONIQUE', 'BUKAVU', '12/11/2010', 'F', '+243', 'student_6aca154a7f7bd1.11842578.png', 2026, '2026-10-10 12:36:58', 'LUMAME', '', 'MARIE', 'COMMERCANTE', 'Q.MAPENDO', 'I.C.L'),
(677, '202627639', 'BITWAYIKI', 'KANANE', 'DJAPHET', 'GOMA', '22/05/2011', 'M', '', 'student_6aca157d228198.09366931.jpg', 2026, '2026-10-10 12:37:49', 'KANANE', 'COMMISSIONNAIRE', 'BUTAKA', 'COMMERCANTE', 'Q. TURUNGA', 'CS LA SAGESSE FBI'),
(678, '202627640', 'SAFI', 'KABUNGULU', 'BENEDICTE', 'GOMA', '02/08/2013', 'F', '+243975006540', 'student_6aca15c112a226.32548168.png', 2026, '2026-10-10 12:38:57', 'KABUNGULU', 'MENUISIER', 'NSIMIRE KALUME', 'MENAGERE', 'Q. MABANGA SUD', 'EP Maua'),
(679, '202627641', 'KAKIRA', 'CIKURU', 'BENEDI', 'GOMA', '03/03/2014', 'M', '', 'student_6aca15f12b2f91.55299800.jpg', 2026, '2026-10-10 12:39:45', 'KAKIRA', 'MECANICIEN', 'RIZIKI', 'Commerçante', 'Q.MAPENDO', 'EPAIMOG'),
(680, '202627642', 'TUMAINI', 'N\'SHOMBO', 'RUTHE', 'GOMA', '09/09/2015', 'F', '', 'student_6aca166130f224.59557821.png', 2026, '2026-10-10 12:41:37', 'N\'SHOMBO', '', 'LANGA', 'COMMERCANTE', 'Q. MABANGA-SUD', 'EP. INJILI'),
(681, '202627643', 'NGELEKA', 'MUHINDO', 'JEREMIE', 'GOMA', '04/07/2012', 'M', '+243991280684', 'student_6aca166f6e49c8.52492661.jpg', 2026, '2026-10-10 12:41:51', 'NGELEKA', 'ENTREPRENEUR', 'FEZA', 'ENTREPRENEUSE', 'Q.KATINDO', 'E.P.KATINDO'),
(682, '202627644', 'CUBAKA', 'ZIHIMIRWE', 'BENEDI', 'BUKAVU', '04/04/2015', 'M', '+243978361367', 'student_6aca16b05bb835.48775488.jpg', 2026, '2026-10-10 12:42:56', 'ZIHIMIRWE', 'CHAUFFEUR', 'FURAHA', 'COMMERCANTE', 'Q. VIRUNGA', 'Collège ADORA'),
(683, '202627645', 'BURUME', 'SELEMANI', 'CHRISTIAN', 'GOMA', '16/09/2013', 'M', '', 'student_6aca16b58109a9.56912753.jpg', 2026, '2026-10-10 12:43:01', 'BURUNGU', 'HUMANITAIRE', 'ALICE', 'Commerçante', 'Q. MAPENDO', 'EP CHIPUKO'),
(684, '202627646', 'NZANZU', 'BYAMUNGU', 'DIEUBON', 'GOMA', '24/02/2014', 'M', '', 'student_6aca174b1169d8.07338035.jpg', 2026, '2026-10-10 12:45:31', 'BYAMUNGU', 'COMMERCANT', 'KABUO', 'COMMERCANTE', 'Q. VIRUNGA', 'EPAIGO'),
(685, '202627647', 'LINGAMA', 'MALINDA', 'ROBERT', 'GOMA', '12/12/2012', 'M', '+243970939722', 'student_6aca1759636958.10177335.jpg', 2026, '2026-10-10 12:45:45', 'LINGAMA', 'FONCTIONNAIRE', 'MUTOMBO', 'MENAGERE', 'Q. MABANGA SUD', 'EPAIGO'),
(686, '202627648', 'SELEMANI', 'KELE', 'IRENE', 'KINSHASA', '15/05/2012', 'F', '+243976416285', 'student_6aca17aed54c07.27904264.png', 2026, '2026-10-10 12:47:10', 'SELEMANI', 'MILITAIRE', 'MWAMINI SAFI', 'ENTREPRENEURE', 'Q. KASIKA', 'EP Tanganyika'),
(687, '202627649', 'AMISI', 'BAHOGWERE', 'VAINQUEUR', 'BUKAVU', '27/05/2013', 'M', '+243995775605', 'student_6aca17cb5a0435.73933101.jpg', 2026, '2026-10-10 12:47:39', 'AMISI', 'HOTELIER', 'DAMWINJA', 'MEDECIN', 'Q.MABANGA SUD', 'G.S. L'),
(688, '202627650', 'BANYWESIZE', 'BILIVE', 'DAVID', 'GOMA', '21/11/2012', 'M', '+243902545670', 'student_6aca1833bbc5e9.47128538.jpg', 2026, '2026-10-10 12:49:23', 'BANYWESIZE', 'COIFEUR', 'KATSUVA', 'MENAGERE', 'Q. KASIKA', 'INSTITUT DE GOMA'),
(689, '202627651', 'WASOLELA', 'SAMOMBO', 'DANIEL', 'GOMA', '26/06/2014', 'M', '+243971489171', 'student_6aca187615ebe5.80974846.jpg', 2026, '2026-10-10 12:50:30', 'KASEKE', 'ENSEIGNANT', 'BADERHA', '', 'Q. MABANGA-SUD', 'EP. RUTOBOKO'),
(690, '202627652', 'CHIRUZA', 'KAYENGA', 'ARISTOTE', 'GOMA', '22/01/2016', 'M', '+243971729971', 'student_6aca18813710f3.47702256.jpg', 2026, '2026-10-10 12:50:41', 'MUGISHO', 'COMMERCANT', 'NDENGEYE', 'COUTURIERE', 'Q. MABANGA SUD', 'CS Mama Mapendo'),
(691, '202627653', 'BORAUZIMA', 'PATAULI', 'BLANCHARD', 'BUKAVU', '16/01/2015', 'M', '+243972250813', 'student_6aca1937a3f399.20162441.jpg', 2026, '2026-10-10 12:53:43', 'BORAUZIMA', 'JOURNALISTE', 'ISHARA', 'MENAGERE', 'Q.MABANGA SUD', 'E.P.MAUA'),
(692, '202627654', 'BIBENTYO', 'NGUFU', 'CONSOLATRICE', 'GOMA', '28/04/2014', 'F', '', 'student_6acc6ec4cc7199.01593731.png', 2026, '2026-10-12 07:23:16', 'NGUFU', '', 'BUNYERE', 'COMMERCANTE', 'Q. MABANGA-SUD', 'EP. MAUA'),
(693, '202627655', 'SIFA', 'MVUKA', 'KERENE', 'GOMA', '27/05/2015', 'F', '+243972187020', 'student_6acc6f72a000c0.93676687.jpg', 2026, '2026-10-12 07:26:10', 'NITOYITA', 'ENSEIGNANT', 'KATUNGU', 'MENAGERE', 'Q. MAJENGO', 'CS USHINDI / MAJENGO'),
(694, '202627656', 'KAVIRA', 'MUYISA', 'VICTORINE', 'BENI', '11/10/2011', 'F', '+243853813236', 'student_6acc70180c5e41.22699342.png', 2026, '2026-10-12 07:28:56', 'MWANZA', 'AGENT VODACOM', 'KASOKI', 'RECEPTIONISTE', 'Q. KATINDO', 'EP. KATINDO'),
(695, '202627657', 'BINJA', 'LWANWA', 'ESTHER', 'GOMA', '19/03/2012', 'F', '+243993132629', 'student_6acc7061dc3d31.08742907.png', 2026, '2026-10-12 07:30:09', 'VICTOR', 'LIBERAL', 'NABINTU', 'Commerçante', 'Q. KASIKA', 'EP MAUA'),
(696, '202627658', 'BUHOLO', 'KASE', 'APPIAH', 'GOMA', '07/03/2015', 'F', '', 'student_6acc70e4e15f46.33920243.png', 2026, '2026-10-12 07:32:20', 'BULAMBA', 'HUMANITAIRE', 'BUSHASHIRE', 'Commerçante', 'Q. NDOSHO', 'CS LA CONVIVANCE'),
(697, '202627659', 'WEMA', 'MONGA', 'ARC-ANGES', 'GOMA', '28/11/2012', 'F', '+243971123876', 'student_6acc710bf30e29.43807586.png', 2026, '2026-10-12 07:32:59', 'MONGA', 'MECANICIEN', 'CHARLINE', '', 'Q. LES VOLCANS', 'EPAIMOG'),
(698, '202627660', 'SHAKO', 'RACHID', 'ISMA', 'GOMA', '04/04/2010', 'M', '+243995212632', 'student_6acc7183a6b8a4.84090384.jpg', 2026, '2026-10-12 07:34:59', 'RACHID', 'CHAUFFEUR', 'MWASHITI', 'MENAGERE', 'Q. MABANGA SUD', 'CS MUUNGANO'),
(699, '202627661', 'KABERA', 'ZAWADI', 'MICHAELLA', 'GOMA', '11/02/2014', 'F', '+243972610338', 'student_6acc71fd80bd55.52978712.png', 2026, '2026-10-12 07:37:01', 'KABERA', 'COUTURIER', 'BONDEME', 'COMMERCANTE', 'Q. MAPENDO', 'Institut de Goma'),
(700, '202627662', 'SHEMA', 'BABIRISHIKI', 'EVARISTE', 'GOMA', '07/04/2012', 'M', '+243976711902', 'student_6acc7220d23cd1.54542826.jpg', 2026, '2026-10-12 07:37:36', 'SAFARI', 'LIBERAL', 'NURA', 'Commerçante', 'Q. KASIKA', 'EP KATINDO'),
(701, '202627663', 'KALAMBAY', 'MUKENDI', 'MOISE', 'GOMA', '30/08/2012', 'M', '+243971899951', 'student_6acc72b7b18ad9.79623919.jpg', 2026, '2026-10-12 07:40:07', 'KALAMBAY', 'Commerçant', 'AMINA', 'Commerçante', 'Q. MURARA', 'CS MUUNGANO'),
(702, '202627664', 'BANYURWA', 'NGONGO', 'GRACE', 'GOMA', '21/08/2013', 'F', '+243979301058', 'student_6acc734b6d4a97.52880275.jpg', 2026, '2026-10-12 07:42:35', 'BANYURWA', 'MOTARD', 'OPANGO', 'Commerçante', 'Q. KASIKA', 'EP KATOY'),
(703, '202627665', 'ATENDA', 'MIZERERO', 'LIDOUINE', 'GOMA', '14/04/2015', 'F', '+243931349409', 'student_6acc73fe903ae8.13263248.png', 2026, '2026-10-12 07:45:34', 'ITINYWE', 'LIBERAL', 'SIFA', 'Commerçante', 'Q.VIRUNGA', 'EP BAHANUZI'),
(704, '202627666', 'MANGAZA', 'MUGONDOZI', 'MALIKIA', 'GOMA', '12/09/2013', 'F', '+243996856752', 'student_6acc741e880288.34486627.png', 2026, '2026-10-12 07:46:06', 'MUGONDOZI', 'COMMISSIONNAIRE', 'KAHINDO', 'COMMERCANTE', 'Q. LES VOLCANS', 'EP. MAUA'),
(705, '202627667', 'ABERA', 'MIZERERO', 'DIEUDONNE', 'GOMA', '23/09/2013', 'M', '+243931349409', 'student_6acc74c52aebd3.24112316.jpg', 2026, '2026-10-12 07:48:53', 'ITINYWE', 'ENTREPRENEUR', 'SIFA NANYAMA', 'COMM%ERCANTE', 'Q. VIRUNGA', 'EP  BAHANUZI'),
(706, '202627668', 'AKILI', 'NZABONARIBA', 'NELSON', 'KIBATI', '25/12/2013', 'F', '+243990189898', 'student_6acc74f6ea14a4.99061690.jpg', 2026, '2026-10-12 07:49:42', 'CHRISTOPHE', 'MOTARD', 'MAOMBI', 'CULTIVATRICE', 'Q. TURUNGA', 'EP KANYARUCINYA'),
(707, '202627669', 'MABINGO', 'ALU', 'RACHEL', 'GOMA', '02/02/2012', 'F', '+243992414730', 'student_6acc75228cc306.13924978.png', 2026, '2026-10-12 07:50:26', 'MABINGO', '', 'KALOMBOLA', 'COMMERCANTE', 'Q. KASIKA', 'EP. RUTOBOKO'),
(708, '202627670', 'NGANDU', 'MBOYATO', 'MARIE', 'GOMA', '08/01/2014', 'F', '+243970561730', 'student_6acc75a85f84a4.27351968.png', 2026, '2026-10-12 07:52:40', 'NGANDU', 'MECANICIEN', 'WAIYA ALOMBE', 'COMMERCANTE', 'Q. MURARA', 'EP NYIRAGONGO'),
(709, '202627671', 'SAFARI', 'MUGOROZI', 'RAPHAEL', 'GOMA', '29/01/2015', 'M', '+243903074213', 'student_6acc75af998e57.55979034.jpg', 2026, '2026-10-12 07:52:47', 'SAFARI', 'COMMERCANT', 'SAKINA', 'Commerçante', 'Q. MABANGA SUD', 'CS MAMA MAPENDO'),
(710, '202627672', 'BUZU', 'NYEMBO', 'ORNELLA', 'GOMA', '28/08/2012', 'F', '+243990972025', 'student_6acc76168dcb68.50695275.png', 2026, '2026-10-12 07:54:30', 'BUZU', '', 'TASIVIWE', 'COMMERCANTE', 'Q. KASIKA', 'CS. MARTIN LUTER'),
(711, '202627673', 'EBUMAMISI', 'MULOBI', 'JEAN ROSTAND', 'GOMA', '10/08/2013', 'M', '+243993986700', 'student_6acc7680097618.23149464.jpg', 2026, '2026-10-12 07:56:16', 'BAHATI', 'ENSEIGNANT', 'CIZA', 'Commerçante', 'Q. NDOSHO', 'EP VIRUNGA QUARTIER'),
(712, '202627674', 'MUZURI', 'MAPENZI', 'KERENE', 'GOMA', '17/10/2014', 'F', '+243973630061', 'student_6acc76c0508d48.53051668.png', 2026, '2026-10-12 07:57:20', 'MAPENZI', 'AGENT DE L\'ETAT', 'KAZEREBEBA', 'COMMERAN TE', 'Q. MABANGA SUD', 'EP MAUA'),
(713, '202627675', 'AMULI', 'BWIKO', 'CHRISTOPHE', 'GOMA', '16/03/2014', 'M', '+243993171290', 'student_6acc770e046825.52799267.jpg', 2026, '2026-10-12 07:58:38', 'NARI', 'OUVRIER', 'KASORE', 'COMMERCANTE', 'Q. MAJENGO', 'EP. NEEMA'),
(714, '202627676', 'ANAWEZA', 'KUMBA', 'EWALDY', 'GOMA', '21/11/2014', 'F', '+243992985917', 'student_6acc77326d1c93.41095872.png', 2026, '2026-10-12 07:59:14', 'KUMBA', 'Commerçant', 'SIFA', 'Commerçante', 'Q. MURARA', 'EPA TUUNGANE'),
(715, '202627677', 'NABINTU', 'MATUMABIRI', 'NOELLA', 'GOMA', '25/12/2014', 'F', '+243985351825', 'student_6acc77c418b1e2.96510150.png', 2026, '2026-10-12 08:01:40', 'KALUME BARATURWANGA', 'COMMERCANT', 'NIKUZE SANGIRA', 'MENAGERE', 'Q. MABANGA SUD', 'EP MORIA'),
(716, '202627678', 'AKIZINVURA', 'MADAGA', 'ANGEL', 'GOMA', '08/03/2013', 'F', '+243978014213', 'student_6acc783082ca60.36497556.png', 2026, '2026-10-12 08:03:28', 'AKIZINVURA', 'ECOGARDE', 'KASIGWA', 'Commerçante', 'Q. MABANGA SUD', 'CS LA DIFFERENCE'),
(717, '202627679', 'BALINGENE', 'BIRIMWERAY', 'PRINCE', 'GOMA', '29/09/2014', 'M', '+243979056539', 'student_6acc78793a1919.72951513.jpg', 2026, '2026-10-12 08:04:41', 'BIRIMWERAY', 'COMPTABLE', 'AMANI', 'COMMERANTE', 'Q. MABANGA SUD', 'EPAIMOG'),
(718, '202627680', 'AMANI', 'CHUBIRA', 'AUGUSTIN', 'GOMA', '24/08/2009', 'M', '+243973780242', 'student_6acc787ad23e18.19505647.jpg', 2026, '2026-10-12 08:04:42', 'AMANI', 'COMMERCANT', 'ANONCIATA', 'COMMERCANTE', 'Q. MABANGA-SUD', 'Institut de Goma'),
(719, '202627681', 'MINGA', 'KABALA', 'PAPY', 'GOMA', '23/01/2015', 'M', '+243990093208', 'student_6acc78dba1a1c2.92925884.jpg', 2026, '2026-10-12 08:06:19', 'ASANI', 'COMMERCANT', 'MARIAMU', 'COMMERCANTE', 'Q.MURARA', 'E.P. TUUNGANE'),
(720, '202627682', 'KABALA', 'RAMAZANI', 'KARIM', 'GOMA', '13/04/2013', 'M', '+243991363439', 'student_6acc78de980ee9.19757563.jpg', 2026, '2026-10-12 08:06:22', 'KABALA', 'Commerçant', 'AISHA', 'MENAGERE', 'Q. MABANGA SUD', 'CS LE BOUCLIER JOSEPH'),
(721, '202627683', 'ASHARAF', 'DJUMA', 'ACHIL', 'BUKAVU', '30/05/2013', 'M', '', 'student_6acc796a696818.65278642.jpg', 2026, '2026-10-12 08:08:42', 'OMARI', 'AGENT DE L\'ETAT', 'SALAMA', 'COMMERCANTE', 'Q. MAPENDO', 'Institut de Goma'),
(722, '202627684', 'CHIZA', 'CHIYOKA', 'DAVID', 'GOMA', '04/08/2013', 'M', '+243979996459', 'student_6acc79798326b3.39271077.jpg', 2026, '2026-10-12 08:08:57', 'KIBASAMALIBA', 'MILITAIRE', 'MUKANIRE', 'COMMERCANTE', 'Q. KASIKA', 'EPA  FURAHA'),
(723, '202627685', 'MWATHA', 'KISAMA', 'GRACE', 'SHABUNDA', '21/08/2014', 'F', '+243907010313', 'student_6acc79880c7549.95994825.png', 2026, '2026-10-12 08:09:12', 'KISAMA', 'Commerçant MINIER', 'REBECCA', 'Commerçante', 'Q. MURARA', 'EPAIGO'),
(724, '202627686', 'FURAHA', 'KALEKA', 'ANGELIQUE', 'BUKAVU', '23/02/2013', 'F', '+243970643171', 'student_6acc7a17861b58.63649625.png', 2026, '2026-10-12 08:11:35', 'KALEKA', '', 'NZIGIRE', 'COMMERCANTE', 'Q.MURARA', 'INSTITUT DE GOMA'),
(725, '202627687', 'ZAWADI', 'MITONDEKE', 'CHRISTIANA', 'GOMA', '29/04/2014', 'F', '+243971733789', 'student_6acc7a27926349.49240731.png', 2026, '2026-10-12 08:11:51', 'MUNIHIRE', 'Commerçant', 'JUDITH', 'COUTURIERE', 'Q. KASIKA', 'EP BIREMA'),
(726, '202627688', 'NSIMIRE', 'MWAKA', 'ESTHER', 'GOMA', '24/03/2013', 'F', '+243974740052', 'student_6acc7a3ccc9090.85789015.png', 2026, '2026-10-12 08:12:12', 'SENGA', '', 'MUDERHWA', 'COMMERCANTE', 'Q. MABANGA-SUD', 'CS. LA BERCEUSE'),
(727, '202627689', 'AWAZI', 'IRAGI', 'GRACE', 'GOMA', '04/04/2015', 'M', '+243971515697', 'student_6acc7a823c0675.66392841.jpg', 2026, '2026-10-12 08:13:22', 'BIRAGI', 'ENSEIGNANT', 'VUMILIA', 'COMMERCANTE', 'Q. MABANGA SUD', 'CS DE LA PAIX'),
(728, '202627690', 'SALUMU', 'PIA', 'ARSENE', 'GOMA', '27/11/2013', 'M', '+2439091921559', 'student_6acc7ad0cd1b27.24506987.jpg', 2026, '2026-10-12 08:14:40', 'SALUMU', 'LIBERAL', 'MWAMINI', 'MENAGERE', 'Q. KATINDO', 'INSTITUT DE GOMA'),
(729, '202627691', 'REHEMA', 'MWELETENGA', 'EDOCILE', 'KALEMI', '29/05/2013', 'F', '+243975510170', 'student_6acc7b2c649d04.94046869.png', 2026, '2026-10-12 08:16:12', 'MWELETENGA', '', 'KATALIKO', 'SECURITE', 'Q. VIRUNGA', 'Institut de Goma'),
(730, '202627692', 'LUNYANYA', 'NYANCHIRA', 'GHISLAINE', 'GOMA', '04/10/2011', 'F', '°243', 'student_6acc7b651fbdd1.46011832.png', 2026, '2026-10-12 08:17:09', 'JUSTIN LUNYANYA', 'AGENT DE L\'ETAT', 'SINGILI', 'COMMERCA?TE', 'Q.MAPENDO', 'C.S. DU LAC'),
(731, '202627693', 'KAHAMBU', 'MARUHO', 'AURORE', 'GOMA', '21/07/2013', 'F', '+243997743718', 'student_6acc7b8255b523.29728579.png', 2026, '2026-10-12 08:17:38', 'MBALE', 'CHAUFFEUR', 'BIBISHE', 'COUTURIERE', 'Q. MABANGA SUD', 'CS MAMA MULEZI SECONDAIRE'),
(732, '202627694', 'AMANI ', 'MAPENZI', 'KEN', 'VITSHUMBI', '30/04/2013', 'M', '+243973630061', 'student_6acc7b8e4f56b4.47732618.jpg', 2026, '2026-10-12 08:17:50', 'MAPENZI', 'AGENT DE L\'ETAT', 'NEEMA', 'COMMERCANTE', 'Q. MABANGA SUD', 'EP MAUA'),
(733, '202627695', 'BANDEMA', 'SANKINDI', 'USEULTE', 'GOMA', '29/09/2013', 'F', '', 'student_6acc7bf3f06a80.26443364.png', 2026, '2026-10-12 08:19:31', 'GAKURU', 'SECURITE', 'KATUNGU', 'COMMERCANTE', 'Q. MURARA', 'E.P CHIPUKO'),
(734, '202627696', 'KAMBALE', 'KENZA', 'JOSUE', 'GOMA', '05/02/2015', 'M', '+243907473070', 'student_6acc7c5d512bf9.32434429.jpg', 2026, '2026-10-12 08:21:17', 'KATEMBO', 'BANQUIER', 'MABOTI', 'COMMERCANTE', 'Q. MURARA', 'EPA TUUNGANE'),
(735, '202627697', 'MULOKO', 'MUNIHIRE', 'BRYAN', 'KITSHANGA', '15/11/2014', 'M', '', 'student_6acc7c8bdbfba0.58573178.jpg', 2026, '2026-10-12 08:22:03', 'FURAHA', 'MILITAIRE', 'MUHANUKA', 'COMMERCANTE', 'Q. MURAARA', 'CS MALKIA WA MBINGU'),
(736, '202627698', 'MUSANGA', 'MADADUM', 'BEN SHADAY', 'KINSHASA', '28/11/2014', 'M', '+243829362530', 'student_6acc7d27b16fb5.14260518.jpg', 2026, '2026-10-12 08:24:39', 'BOSCO', 'MENUISIER', 'APIBO', 'COUTURIERE', 'Q. MABANGA SUD', 'CS MUUNGANO'),
(737, '202627699', 'KALALA ', 'MAHENGE', 'GEDEON', 'GOMA', '23/09/2014', 'M', '+243994339096', 'student_6acc7d605186a6.50092627.jpg', 2026, '2026-10-12 08:25:36', 'KALALA', 'NONSTRUCTEUR', 'KATUNDI', 'COMMERCANTE', 'Q. MABANGA-SUD', 'EP. CHIPUKO'),
(738, '202627700', 'BITWENGE', 'NDABAHIMYE', 'DAVID', 'GOMA', '02/06/2015', 'M', '+243939771721', 'student_6acc7da2709f95.60192883.jpg', 2026, '2026-10-12 08:26:42', 'NDABAHIMYE', 'ENSEIGNANT', 'ICIMANIMPAYE', 'ENSEIGNANTE', 'Q. MAJENGO', 'EP VIRUNGA NORD'),
(739, '202627701', 'IBRAHIM', 'BASHOMEKA', 'BILLY', 'GOMA', '13/10/2013', 'M', '+24391020308076', 'student_6acc7e0d4a8ef2.31448706.jpg', 2026, '2026-10-12 08:28:29', 'FAUSTIN', 'MECANICIEN', 'PASCALINE', 'MENAGERE', 'Q. MAPENDO', 'EP MAVUNO'),
(740, '202627702', 'MAPENDO', 'RUBENGA', 'GLORIEUSE', 'BUKAVU', '31/08/2009', 'F', '+243', 'student_6acc7e132fadf6.08916764.png', 2026, '2026-10-12 08:28:35', 'RUBENGA', 'POLICIER', 'MARIE', 'MENAGERE', 'Q.LES VOLCANS', 'INSTITUT DE GOMA'),
(741, '202627703', 'AMURI', 'MASUDI', 'OSIAS', 'KINSHASA', '06/04/2012', 'M', '+243853168005', 'student_6acc7e272e6da1.16155568.png', 2026, '2026-10-12 08:28:55', 'JEAN CLAUDE', '', 'JOLIE', '', 'Q. MAJENGO', 'EP. SAINTE FAMILLE'),
(742, '202627704', 'BIBILA', 'TEBO', 'ALICE', 'GOMA', '26/06/2012', 'F', '+243998751207', 'student_6acc7e9758d644.58306138.png', 2026, '2026-10-12 08:30:47', 'BIBILA', 'COMMERCANT', 'UMUTONI', 'MENAGERE', 'Q. MABANGA SUD', 'CS COMMUNAUTAIRE DU LAC'),
(743, '202627705', 'KALONDA', 'NGONGO', 'CHRISTEVIE', 'GOMA', '27/02/2013', 'M', '+243851727763', 'student_6acc7ec334cb01.56449807.jpg', 2026, '2026-10-12 08:31:31', 'DANIEL', 'Commerçant', 'GEORGETTE', 'Commerçante', 'Q. MABANGA SUD', 'EP CHIPUKO'),
(744, '202627706', 'KAKIRA', 'CHIKURU', 'GABRIEL', 'GOMA', '19/12/2012', 'M', '+243901608324', 'student_6acc7ee7695b02.28700081.jpg', 2026, '2026-10-12 08:32:07', 'KASI', '', 'BALAGA', '', 'Q. MAPENDO', 'Institut de Goma'),
(745, '202627707', 'KATUNGU', 'MWAKA', 'DA?IELLA', 'GOMA', '18/01/2013', 'F', '+2439O3541971', 'student_6acc7f273daab5.82754477.png', 2026, '2026-10-12 08:33:11', 'KATEMBO', 'DOCTEUR', 'KAHINDO', 'MENAGERE', 'Q.MABANGA SUD', 'E.P.A.I.G.O'),
(746, '202627708', 'DUMERUME', 'MUSHAGALUSA', 'FAIDA', 'BUKAVU', '20/05/2011', 'F', '+243975598985', 'student_6acc7f6fd50cf0.61399223.png', 2026, '2026-10-12 08:34:23', 'MUSHAGALUSA', 'Commerçant', 'ANGE', 'Commerçante', 'Q. VIRUNGA', 'EP UMOJA'),
(747, '202627709', 'LUKAMBO', 'KABAKA', 'PLAMEDIE', 'GOMA', '25/10/2012', 'F', '+243974793716', 'student_6acc7f8db59d08.46190922.png', 2026, '2026-10-12 08:34:53', 'LUKAMBO', 'TAXIMAINE', 'KAVIRA', 'COMMERCANTE', 'Q. MABANGA-SUD', 'EPAIGO'),
(748, '202627710', 'MUHINDO', 'BANYENE', 'JOSAPHAT', 'GOMA', '28/01/2015', 'M', '+243972325218', 'student_6acc7fa073da05.62216254.jpg', 2026, '2026-10-12 08:35:12', 'TSHIMANGA', 'CHEF DE POOL', 'TSHIMANGA', 'COMMERCANTE', 'Q. MABANGA SUD', 'CS BOUCLIER JOSEPH'),
(749, '202627711', 'BIRINDWA', 'MULOLO', 'DAVID', 'GOMA', '03/08/2014', 'M', '+243995869836', 'student_6acc7ffc3795d6.09763044.jpg', 2026, '2026-10-12 08:36:44', 'MULOLO', 'MECANICIEN', 'MAYA', 'Commerçante', 'Q. MUIRARA', 'EP MAUA'),
(750, '202627712', 'KAMBALE ', 'MUVUNGA', 'CALEB', 'GOMA', '03/02/2013', 'M', '+243990691753', 'student_6acc80695113e7.40737845.jpg', 2026, '2026-10-12 08:38:33', 'PALUKU', 'MECANICIEN', 'MBITA', 'COUTURIERE', 'Q. MABANGA-SUD', 'CS MAMA MAPENDO'),
(751, '202627713', 'KILANGALANGA', 'DANIEL', 'VAINQUEUR', 'GOMA', '05/11/2015', 'M', '+2439O2207577', 'student_6acc806ff02ae2.49645217.jpg', 2026, '2026-10-12 08:38:39', 'KILANGALANGA', 'AVOCAT', 'MWAMINI', 'AIDE MECABICIENNE', 'Q.MABANGA SUD', 'C.S.KASIMBI'),
(752, '202627714', 'NGANZI ', 'YEE ', 'ISAAC', 'GOMA', '13/02/2016', 'M', '+243974185098', 'student_6acc8072ae8143.29957717.jpg', 2026, '2026-10-12 08:38:42', 'NGANZI', 'TAXIMEN', 'NYAMUSISI', 'COMMISSIONNAIRE', 'Q. MABANGA SUD', 'EPA TUUNGANE'),
(753, '202627715', 'BUSHASHIRE', 'BIRIMWERAY', 'SEPHORA', 'GOMA', '24/09/2015', 'F', '+243979056539', 'student_6acc80ce15ff05.05006665.png', 2026, '2026-10-12 08:40:14', 'BIRIMWERAY', 'NUTRITIONISTE', 'CHANTAL', 'NUTRITIONISTE', 'Q. MABANGA SUD', 'EPAIMOG'),
(754, '202627716', 'NSIMIRE', 'MBURUGU', 'REBECCA', 'GOMA', '24/04/2014', 'F', '+243971089838', 'student_6acc818fceeb40.66584373.png', 2026, '2026-10-12 08:43:27', 'MBURUGU', 'PASTEUR', 'MASIKA', 'COMMERCANTE', 'Q. MABANGA-SUD', 'CS MAMA MAPENDO'),
(755, '202627717', 'NEEMA ', 'NZONGA', 'ALINE', 'BUKAVU', '30/04/2014', 'F', '+243992804435', 'student_6acc81ad62f596.72878890.png', 2026, '2026-10-12 08:43:57', 'BIRINDWA', 'DIRECTEUR', 'ZAWADI', 'DIRECTRICE', 'Q. KASIKA', 'ECOLE INTERNATIONALE UNIVERS'),
(756, '202627718', 'MONJA', 'KAMUGUNGA', 'ARSENE', 'GOMA', '12/02/2015', 'M', '', 'student_6acc8261b8ad79.88769526.jpg', 2026, '2026-10-12 08:46:57', 'MONJA', 'SANS EMPLOI', 'CHANTAL', 'MENAGERE', 'Q. VIRUNGA', 'EP CHIPUKO'),
(757, '202627719', 'NDIVITO', 'FATY', 'JEANNE', 'BENI', '19/05/2012', 'F', '+243979262470', 'student_6acc8296319293.81437765.png', 2026, '2026-10-12 08:47:50', 'KATEMBO', 'COMMERCANT', 'ASHA', 'INFIRMIERE', 'Q. MABANGA-SUD', 'CS LA FONTAINE'),
(758, '202627720', 'MAKANGILA', 'KAITUNDU', 'MARCUS', 'KINDU', '24/01/2012', 'M', '+243996807500', 'student_6acc82bfbee390.84107199.jpg', 2026, '2026-10-12 08:48:31', 'KAITUNDU', 'AGENT DE L\'ETAT', 'DAUDA', 'HUMANITAIRE HCR', 'Q. MAPENDO', 'Institut de Goma'),
(759, '202627721', 'KAVIRA', 'KAMWANYA', 'BIENVEILLANCE', 'KITSHOMBIRO', '15/10/2011', 'F', '+243974793716', 'student_6acc82e1e0ce20.21814300.png', 2026, '2026-10-12 08:49:05', 'MUHINDO', 'CULTIVATEUR', 'KAHINDO', 'COUTURIERE', 'Q.MABANGA SUD', 'E.P.A.I.G.O'),
(760, '202627722', 'CITO', 'SAFARI', 'CHRISTOPHE', 'GOMA', '14/02/2013', 'M', '+243995821941', 'student_6acc83197eee94.60320660.jpg', 2026, '2026-10-12 08:50:01', 'SAFARI', 'Commerçant MINIER', 'KAMANA', 'Commerçante', 'Q. MAPENDO', 'EP KARISIMBI'),
(761, '202627723', 'AGANZE', 'MUSHEGERA', 'JOSUE', 'GOMA', '06/03/2015', 'M', '+243991343223', 'student_6acc836dc54765.69176691.jpg', 2026, '2026-10-12 08:51:25', 'TUMUSIFU', 'COMMERCANT', 'NSIMIRE', 'COMMERCANTE', 'Q. MABANGA-SUD', 'CS DE LA CONCORDE'),
(762, '202627724', 'FAIDA', 'BAHATI', 'YANNIS', 'BUNIA', '18/05/2014', 'M', '+24381272977456', 'student_6acc83b5e26533.70102028.jpg', 2026, '2026-10-12 08:52:37', 'BAHATI', 'CO0MMERCANT', 'ARERUNGA', 'COMMERCANTE', 'Q. MABANGA SUD', 'IDAP ISP BUNIA'),
(763, '202627725', 'WANNY', 'BASHWIRA', 'JOSUE', 'GOMA', '', 'M', '+243', 'student_6acc83b87fe3b9.55661946.jpg', 2026, '2026-10-12 08:52:40', 'MURHULA', 'COMMISSIONNNAIRE', 'NEEMA', 'Commerçante', 'Q. MAJENGO', 'EP MIKENO'),
(764, '202627726', 'BIKULO', 'OMBENI', 'GUSTAVE', 'GOMA', '02/06/2015', 'M', '+243999805783', 'student_6acc8425337169.70414150.jpg', 2026, '2026-10-12 08:54:29', 'OMBENI', 'AGENT DE L\'ETAT', 'MUNGO', 'COMMERCANTE', 'Q. MABANGA-SUD', 'EPAIMOG'),
(765, '202627727', 'WETESHI', 'AMANI', 'GABRIELLA', 'GOMA', '15/12/2014', 'F', '+243', 'student_6acc8429398934.63576197.png', 2026, '2026-10-12 08:54:33', 'AMANI', 'SANS', 'ZAWADI', 'BIJOUTIERE', 'Q.MABANGA NORD', 'C.S. DE LA PAIX'),
(766, '202627728', 'SALUMU', 'MUKEMENGE', 'CYPRIEN', 'KINDU', '11/07/2014', 'M', '+243817676917', 'student_6acc847600e733.47661429.jpg', 2026, '2026-10-12 08:55:50', 'MUKEMENGE', 'Commerçant', 'MISANGANANO', 'Commerçante', 'Q. MABANGA SUD', 'EP KATOYI'),
(767, '202627729', 'MUBIKAY ', 'MWAMBA ', 'ARSENE', 'GOMA', '26/08/2012', 'M', '+243907589149', 'student_6acc847e394cb4.11331332.jpg', 2026, '2026-10-12 08:55:58', 'MUBIKAY', 'COMMISSIONNAIRE', 'BALONGELWA', 'MENAGERE', 'Q. MAPENDO', 'EPAIGO'),
(768, '202627730', 'MAUA', 'ALIMASI', 'DIVINA', 'GOMA', '24/11/2012', 'F', '+243975744268', 'student_6acc84ca7b3f13.47521912.png', 2026, '2026-10-12 08:57:14', 'ALIMASI', 'COMMERCANT', 'ELALI', 'COMMERCANTE', 'Q. KATINDO', 'EP. TANGANYIKA'),
(769, '202627731', 'ABDALA', 'NASIBU', 'SHABANI', 'GOMA', '14/10/2013', 'M', '+243812172318', 'student_6acc851d9b8e35.85576611.jpg', 2026, '2026-10-12 08:58:37', 'PAULIN', 'Commerçant', 'LABLONDE', 'Commerçante', 'Q. MABANGA SUD', 'EP BAHANUZI'),
(770, '202627732', 'NZIGIRE', 'MUSHAGALUSA', 'MARIE', 'BUKAVU', '30/05/2014', 'F', '+243990650955', 'student_6acc852b7bdb15.65599138.png', 2026, '2026-10-12 08:58:51', 'MUSHAGALUSA', 'MECANICIEN', 'MUGOLI', 'COMMERCANTE', 'Q.MURARA', 'LYCEE WIMA'),
(771, '202627733', 'KAPINGA ', 'TSHIMANGA', 'PLAMEDIE', 'GOMA', '31/10/2014', 'F', '+243990571982', 'student_6acc8534bdc7e5.34248827.png', 2026, '2026-10-12 08:59:00', 'TSHIMANGA', 'CONGO PETROLE', 'WIDWAY', 'COMMERCANTE', 'Q. MABANGA SUD', 'EP MAUA'),
(772, '202627734', 'AKILI', 'CIRHUZA', 'OTHNIEL', 'BUKAVU', '18/10/2014', 'M', '+243833787486', 'student_6acc85964ed9b4.27268831.jpg', 2026, '2026-10-12 09:00:38', 'CIRHUZA', 'PASTEUR', 'NZIGIRE', 'COMMERCANTE', 'Q. MABANGA-SUD', 'INSTITUT MONT CARMEL'),
(773, '202627735', 'ENOCK', 'BUROKO', 'EXAUCE', 'GOMA', '27/09/2014', 'M', '243905581152', 'student_6acc86d52e16c0.15756540.jpg', 2026, '2026-10-12 09:05:57', 'FIKIRI', 'AGENT DGI', 'ELISEE', 'Commerçante', 'Q. MABANGA NORD', 'ECOLE INTERNATIONALE RIDVAN'),
(774, '202627736', 'BANYANGA ', 'BUTAKA', 'OBADIA', 'GOMA', '03/02/2015', 'M', '+24394068509', 'student_6acc86f31acb40.97235015.jpg', 2026, '2026-10-12 09:06:27', 'BANYANGA', 'COMMERCANT', 'NOFA', 'MENAGERE', 'Q. MAJENGO', 'EP VIRUNGA QUARTIER'),
(775, '202627737', 'KINJA', 'MIHIGO', 'EPERANCE', 'GOMA', '30/06/2013', 'F', '+24374403644', 'student_6acc872c9e1e09.24540123.png', 2026, '2026-10-12 09:07:24', 'BINDU', 'ENSEIGNANT', 'ELALIE', 'CUISINIERE', 'Q.MAJENGO', 'AIGLE PECHEUR'),
(776, '202627738', 'MUNYANFURA', 'MUDUMBI', 'SYNTHISHE', 'GOMA', '26/01/2015', 'F', '+243979793398', 'student_6acc87313d8aa6.87821770.png', 2026, '2026-10-12 09:07:29', 'AMANI', 'CONSTRUCTEUR', 'KALALA', 'COMMERCANTE', 'Q. MABANGA-SUD', 'EP. CHIPUKO'),
(777, '202627739', 'MUHINDO', 'KALIVOLO', 'CHRISTIAN', 'GOMA', '02/02/2014', 'M', '+243907564184', 'student_6acc87881118c1.57548408.jpg', 2026, '2026-10-12 09:08:56', 'KAMBERE', 'MECANICIEN', 'CHARMANTE', 'Commerçante', 'Q. MABANGA SUD', 'GCL'),
(778, '202627740', 'UWASE', 'SANKINDI', 'HELENA', 'GOMA', '18/08/2015', 'F', '+243977306600', 'student_6acc8819e4b8c7.60484130.png', 2026, '2026-10-12 09:11:21', 'GATO', 'AGENT DE L\'ETAT', 'KAVIRA', 'COMMERCANTE', 'Q. MURARA', 'CS CARDINAL MALULA'),
(779, '202627741', 'KAMBALE ', 'KASEREKA', 'DAVID', 'GOMA', '09/06/2011', 'M', '+243973563155', 'student_6acc882409b8c8.56301703.jpg', 2026, '2026-10-12 09:11:32', 'AKILIMALI', 'CHAUFFEUR', 'MWAMVUA', 'COMMERCANTE', 'Q. VIRUNGA', 'EP UMOJA'),
(780, '202627742', 'KANGAMINA', 'ALIMASI', 'SAMUEL', 'KINDU', '01/10/2013', 'M', '+2439983968199', 'student_6acc882493e643.04267756.jpg', 2026, '2026-10-12 09:11:32', 'ALIMASI', 'INFIRMIER', 'WABIWA', 'INFIRMIERE', 'Q. MABANGA NORD', 'EPAIGO'),
(781, '202627743', 'BARAKA', 'MUTABAZI', 'NAOMIE', 'GOMA', '20/12/2015', 'F', '+243818555642', 'student_6acc8827212180.25304809.png', 2026, '2026-10-12 09:11:35', 'MUTABAZI', 'ENSEIGNANT', 'WAMAHORO', 'ENSEIGNANTE', 'Q.MAJENGO', 'E.P. FAZ KATINDO'),
(782, '202627744', 'CIKURU ', 'SAFARI', 'CHRISTIAN', 'GOMA', '14/02/2014', 'M', '+243995821941', 'student_6acc88c7500662.75729654.jpg', 2026, '2026-10-12 09:14:15', 'SAFARI', 'LIBERAL', 'KAMANA', 'Commerçante', 'Q. MAPENDO', 'EP KARISIMBI'),
(783, '202627745', 'KAVIRA', 'KISUBA', 'ELVINE', 'KANYABAYONGA', '22/03/2014', 'F', '+243810493111', 'student_6acc88d5e27107.25775611.png', 2026, '2026-10-12 09:14:29', 'MYATSI', 'MILITAIRE', 'ZAWADI', 'COMMERCANTE', 'Q. MABANGA-SUD', 'EP2 NYIRAGONGO'),
(784, '202627746', 'OMARI', 'BAHATI', 'MARCELIN', 'GOMA', '12/02/2011', 'M', '+243819161457', 'student_6acc88f96843b6.96648253.jpg', 2026, '2026-10-12 09:15:05', 'BAHATI', 'TECHNICIEN EN CONSTRUCTION', 'MASAKA', 'COMMERCANTE', 'Q. KATOYI', 'CS NDOSHO'),
(785, '202627747', 'SERUSHAGO', 'KANGELA', 'DIEUDONNE', 'GOMA', '07/10/2012', 'M', '+243971049680', 'student_6acc8920cbad29.00673060.jpg', 2026, '2026-10-12 09:15:44', 'SERUSHAGO', 'MECANICIEN', 'ZAMZITO', 'COMMERCANTE', 'Q.MABANGA SUD', 'E.P.A.I.G.O'),
(786, '202627748', 'AMURI', 'BILENGE', 'BEN', 'KINSHASA', '16/03/2010', 'M', '+243853168005', 'student_6acc897d09fa50.56904718.jpg', 2026, '2026-10-12 09:17:17', 'AMURI', 'AGENT RVA', 'EKEYE', 'MENAGERE', 'Q. MAJENGO', 'EP SAINTE FAMILLE'),
(787, '202627749', 'SADIKI', 'NDALA', 'JEANNE D\'ARC', 'GOMA', '03/01/2014', 'F', '+243993233922', 'student_6acc89b6a8ba84.06148704.png', 2026, '2026-10-12 09:18:14', 'SADIKI', 'ENSEIGNANT', 'CELINE', '', 'Q. MAJENGO', 'EP. BAHANUZI'),
(788, '202627750', 'MVUAMA', 'MATOTA', 'KIF - KIF', 'KINSHASA', '01/01/2013', 'M', '+243973552769', 'student_6acc89dcb7d759.84269569.jpg', 2026, '2026-10-12 09:18:52', 'MVUAMA MAKOKELE', 'MACON', 'TUNUNGA', 'COMMERCANTE', 'Q. MABANGA SUD', 'CS MAMA MAPENDO'),
(789, '202627751', 'NGASHANI', 'SHERIA', 'CHRISTINE', 'MWESO', '12/12/2011', 'F', '+243893823260', 'student_6acc8a66e9b486.13727732.png', 2026, '2026-10-12 09:21:10', 'MABUTWA', 'GREFFIER', 'FURAHA', 'COMMERCANTE', 'Q.DE VOLCAN', 'E.P. MIKENO'),
(790, '202627752', 'KABADJI', 'ASITU', 'JEMIMA', 'BENI', '04/04/2013', 'F', '+24393141635', 'student_6acc8a859b6748.33929620.png', 2026, '2026-10-12 09:21:41', 'KABADJI', 'COMMERCANT', 'MISINGI', 'MENAGERE', 'Q. VIRUNGA', 'CS BIS'),
(791, '202627753', 'KAHINDO', 'MULINDA', 'DORIANE', 'GOMA', '27/02/2012', 'F', '+243990358350', 'student_6acc8ade474e57.26387817.jpg', 2026, '2026-10-12 09:23:10', 'MULINDA', 'Commerçant', 'KANYERE ', 'Commerçante', 'Q. MABANGA NORD', 'INSTITUT VISOKE'),
(792, '202627754', 'AKILIMALI ', 'BANYWESIZE', 'SOLEIL', 'GOMA', '03/10/2013', 'M', '+243971871592', 'student_6acc8c69e84904.80620371.jpg', 2026, '2026-10-12 09:29:45', 'BANYWESIZE', 'Commerçant', 'NYAKASANE', 'Commerçante', 'Q. HIMBI', 'EP MONT CARMEL'),
(793, '202627755', 'OPIO', 'WINO', 'PERSIDE', 'KISANGANI', '13/10/2013', 'F', '+243992660391', 'student_6acc8c7491d4d3.04924920.png', 2026, '2026-10-12 09:29:56', 'BEYA', 'CUISINIER', 'DIABODIA', 'COMMERCANTE', 'Q. MABANGA-SUD', 'Institut de Goma'),
(794, '202627756', 'MUTSIIRWA', 'BUINGO', 'JORDAN', 'GOMA', '11/09/2012', 'M', '+243973382027', 'student_6acc8c9a0b0727.49570005.jpg', 2026, '2026-10-12 09:30:34', 'BUINGO', 'SECOURISTE', 'KAVIRA', 'COMMERCANTE', 'Q.MURARA', 'E.P. CHIPUKO'),
(795, '202627757', 'KOMBE ', 'DOROTH', 'MARIE', 'SHABUNDA', '23/09/2011', 'F', '+243815744476', 'student_6acc8cb287aad0.53808399.png', 2026, '2026-10-12 09:30:58', 'KISANGA', 'HUMANITAIRE', 'MAPONZA', 'MENAGERE', 'Q. MABANGA SUD', 'Institut Moria'),
(796, '202627758', 'KAHAMBU', 'MWIGHA', 'LAETITIA', 'GOMA', '09/03/2013', 'F', '+243998688558', 'student_6acc8d569b63c3.94347356.png', 2026, '2026-10-12 09:33:42', 'KASEREKA', 'PHARMACIEN', 'BAHWERE', 'COMMERCANTE', 'Q. MABANGA-SUD', 'Institut de Goma'),
(797, '202627759', 'KALOBA', 'KALALA', 'FRANCK', 'GOMA', '04/08/2013', 'M', '+243810819724', 'student_6acc8d65bd3be5.01763311.jpg', 2026, '2026-10-12 09:33:57', 'KALALA', 'HUMANITAIRE', 'KAHINDO', 'Commerçante', 'Q. MABANGA SUD', 'INSTITUT DE GOMA'),
(798, '202627760', 'KASEREKA', 'KASAYI', 'SYLVAIN', 'GOMA', '11/11/2012', 'M', '+243998668814', 'student_6acc8d8ebc1717.78292722.jpg', 2026, '2026-10-12 09:34:38', 'BAHATI', 'COMMERCANT', 'KANYERE', 'COMMERCANTE', 'Q.NDOSHO', 'E.P. BUSIMBA'),
(799, '202627761', 'TAJIRI', 'SEGIHUNDE', 'DELPHIN', 'KIWANJA', '04/04/2009', 'M', '+243978692214', 'student_6acc8db2c67fe6.16179902.jpg', 2026, '2026-10-12 09:35:14', 'SEGIHUNDE ALEXIS', 'VIRUNGA COFFEE', 'NYIRACIZA RIZIKI', 'MENAGERE', 'Q.MAJENGO', 'Institut de Goma'),
(800, '202627762', 'CLARISSE', 'INGENE', 'HENRIETTE', 'KINDU', '14/09/2013', 'F', '+243813187400', 'student_6acc8e274fb2c1.42119657.png', 2026, '2026-10-12 09:37:11', 'INGENE', 'AGENT DE L\'ETAT', 'NGALULA', 'COMMERCANTE', 'Q. MABANGA-SUD', 'Institut de Goma'),
(801, '202627763', 'KILONGOZI', 'LUTALA', 'JOSEPH', 'SHABUNDA', '29/11/2012', 'M', '+243910573450', 'student_6acc8e6ade7075.33572480.jpg', 2026, '2026-10-12 09:38:18', 'LUTALA', 'MEDECIN', 'WABENGA', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(802, '202627764', 'MALAIKA', 'ZIZI', 'CHELSEA', 'BUKAVU', '02/10/2013', 'F', '+243999669609', 'student_6acc8ea5500457.74721323.png', 2026, '2026-10-12 09:39:17', 'BORAUZIMA', 'JOURNALISTE', 'ISHARA', 'MENAGERE', 'Q.MABANGA SUD', 'C.S. SAWASAWA 3'),
(803, '202627765', 'MINANE', 'MASINDA', 'AMITIE', 'GOMA', '07/09/2013', 'M', '+243994025082', 'student_6acc8ec61e9fb5.48984951.jpg', 2026, '2026-10-12 09:39:50', 'MAKELENDA', 'Commerçant', 'MUHIGIRWA', 'Commerçante', 'Q. KATOYI', 'INSTITUT DE GOMA'),
(804, '202627766', 'SHAKO', 'SHOTSHA', 'JAEL', 'BUKAVU', '03/05/2013', 'F', '+243995401544', 'student_6acc8efa63f721.84407655.png', 2026, '2026-10-12 09:40:42', 'SHOTSHA', 'MEDECIN', 'MANGA', 'INFIRMIERE', 'Q. MABANGA-SUD', 'INSTITUT DU SANCE'),
(805, '202627767', 'AKEZA', 'SEBINWA ', 'SOPHIE', 'GOMA', '26/11/2012', 'F', '+24391375293', 'student_6acc8f21cdf275.28347469.png', 2026, '2026-10-12 09:41:21', 'SEBINWA', 'INFIRMIER', 'MUSANGI', 'INFIRMIER', 'Q. KATOYI', 'Institut de Goma'),
(806, '202627768', 'KALEBA', 'NKOBO', 'ALBERT', 'KINDU', '04/10/2011', 'M', '+243821759390', 'student_6acc8f954e8274.83724797.jpg', 2026, '2026-10-12 09:43:17', 'KALEBA', 'COMMERCA?T', 'MANGAZA', 'COMMERCANTE', 'Q.LES VOLCANS', 'LUCEE KIMBILIO'),
(807, '202627769', 'HEKIMA', 'AMANI ', 'AUDACE', 'GOMA', '23/07/2014', 'M', '+243973887415', 'student_6acc8f9c01bba6.13551652.jpg', 2026, '2026-10-12 09:43:24', 'NAMEGABE', 'AVOCAT', 'CIZIGIRE', 'Commerçante', 'Q. KATINDO', 'INSTITUT DE GOMA'),
(808, '202627770', 'AKSANTI', 'BUSHIBULA', 'JULIENNE', 'GOMA', '20/04/2013', 'F', '+243977338015', 'student_6acc8ffc768d32.47885663.png', 2026, '2026-10-12 09:45:00', 'MASUMBUKO', 'ENSEIGNANT', 'CHIZUNGU', 'COMMERCANTE', 'Q. KATINDO', 'Institut de Goma'),
(809, '202627771', 'FURAHA', 'LUKA', 'NOELLA', 'GOMA', '25/12/2014', 'F', '+243984860158', 'student_6acc900943b682.40444221.png', 2026, '2026-10-12 09:45:13', 'LUKA', 'MEDECIN', 'HENRIETTE', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(810, '202627772', 'USHINDI', 'AMANI ', 'VAINQUEUR', 'GOMA', '20/12/2014', 'M', '+243951735206', 'student_6acc903e232f03.20452992.jpg', 2026, '2026-10-12 09:46:06', 'AMANI', 'Commerçant', 'OMBENI', 'Commerçante', 'Q. KATINDO', 'INSTITUT DE GOMA'),
(811, '202627773', 'AMURI', 'TCHEUSI', 'NATHALIE', 'KINDU', '18/11/2013', 'F', '+243819945090', 'student_6acc91883a45c4.24077226.png', 2026, '2026-10-12 09:51:36', 'AMURI', 'Commerçant', 'ALUA', 'MENAGERE', 'Q. MABANGA SUD', 'INSTITUT DE GOMA'),
(812, '202627774', 'KABUMBA', 'WABO', 'GERMAIN', 'GOMA', '07/05/2012', 'M', '+243993400288', 'student_6acc91b6315683.94291837.jpg', 2026, '2026-10-12 09:52:22', 'WABO', 'COMMERCANT', 'USHIRIKA', 'COMMERCANT', 'Q.KASIKA', 'INSTIGO'),
(813, '202627775', 'SIFA', 'KEKWA', 'GLORIA', 'LUBUMBASHI', '30/10/2013', 'F', '+243999135621', 'student_6acc91b6a6c749.80003601.png', 2026, '2026-10-12 09:52:22', 'KEKWA', 'COMMERCANT', 'BONGA', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(814, '202627776', 'KUBALI', 'SONGE', 'JEAN CALVIN', 'KINDU', '24/10/2009', 'M', '+243999527777', 'student_6acc91cc7deb31.18934591.jpg', 2026, '2026-10-12 09:52:44', 'MWINDO', 'AVOCAT', 'ANITA', 'MENAGERE', 'Q. MABANGA-SUD', 'Institut de Goma'),
(815, '202627777', 'FAIDA', 'TCHABA', 'JUSTINE', 'MANIEMA', '16/05/2011', 'F', '+243810380800', 'student_6acc9240940664.94120327.png', 2026, '2026-10-12 09:54:40', 'TCHABA', 'AGENT REGIDESO', 'MARIE', 'Commerçante', 'Q. MABANGA SUD', 'INSTITUT DE GOMA'),
(816, '202627778', 'KAVUGHO', 'PAMOJA', 'NADEGE', 'GOMA', '19/11/2011', 'F', '+243997036616', 'student_6acc925e080cb7.81803647.png', 2026, '2026-10-12 09:55:10', 'KAMBALE', 'COMMERCANT', 'KAHINDO', 'COMMERCANTE', 'Q. LES VOLCANS', 'Institut de Goma'),
(817, '202627779', 'NEEMA', 'SADIKI', 'ORNELLA', 'GOMA', '20/01/2013', 'F', '+243999854699', 'student_6acc92781dd0c8.31691572.png', 2026, '2026-10-12 09:55:36', 'SADIKI', 'COMMERCANT', 'ANITTA', 'COMMERCANTE', 'Q. MABANGA-SUD', 'Institut de Goma'),
(818, '202627780', 'BUXOKI', 'KASE', 'REMY', 'KITCHANGA', '', 'M', '+243', 'student_6acc929022f137.27340954.jpg', 2026, '2026-10-12 09:56:00', 'KASE', 'HUMANITAIRE', 'BUSHASHIRE', 'COMMERCANTE', 'Q.NDOSHO', 'INSTIGO'),
(819, '202627781', 'KABANGA', 'TUSI', 'MIRIANA', 'GOMA', '24/07/2014', 'F', '+243991356020', 'student_6acc92cdc4aab1.26781277.png', 2026, '2026-10-12 09:57:01', 'TUSI', 'MENUISIER', 'KAVIRA', 'Commerçante', 'Q. MABANGA NORD', 'INSTITUT DE GOMA'),
(820, '202627782', 'KABINDI', 'BINERA', 'ABIGAEL', 'GOMA', '09/04/2013', 'F', '+243990392676', 'student_6acc9310c43df5.85612249.png', 2026, '2026-10-12 09:58:08', 'BINERA', 'COMMERCANT', 'WINEZA', 'COMMERCANTE', 'Q. MAJENGO', 'Institut de Goma'),
(821, '202627783', 'BWALUMA', 'WABOBELE', 'JULIENNE', 'SHABUNDA', '08/01/2011', 'F', '+243992238507', 'student_6acc932f1f4c15.80072463.png', 2026, '2026-10-12 09:58:39', 'BWALUMA', 'COMMERCANT', 'MANGAZA', 'COMMERCANTE', 'Q. MABANGA-SUD', 'Institut de Goma'),
(822, '202627784', 'MAUWA', 'BATUBOLIRE', 'MARTHA', 'GOMA', '26/10/2012', 'F', '+243975104686', 'student_6acc935b92ad69.09262890.png', 2026, '2026-10-12 09:59:23', 'BATUBOLIRE', 'COMMERCANT', 'LUKOO', 'COMMERCANTE', 'Q.MABANGA NORD', 'INSTIGO'),
(823, '202627785', 'MASIDA ', 'ALIMA ', 'AUGUSTINE', 'GOMA', '18/11/2013', 'F', '+243995649736', 'student_6acc93a9e63ef0.42558237.png', 2026, '2026-10-12 10:00:41', 'MWINYI', 'COMMERCANT', 'AISHA', 'MENAGERE', 'Q. MURARA', 'Institut de Goma'),
(824, '202627786', 'SAFARI', 'RUBUMBA', 'SYLVAIN', 'RUTSHURU', '03/04/2008', 'M', '+243', 'student_6acc93bb3f37e5.57720391.jpg', 2026, '2026-10-12 10:00:59', 'SAFARI', 'AGRICULTEUR', 'MUSWAMBA', 'AGRICULTRICE', 'Q. MABANGA NORD', 'INSTITUT RUTSHURU'),
(825, '202627787', 'MWENGE', 'WATENGYA', 'ACACIA', 'GOMA', '12/05/2012', 'F', '+24397722829', 'student_6acc93d7445851.83678897.png', 2026, '2026-10-12 10:01:27', 'KAMBERE', 'TELECOMMUNICATION', 'KASOKI', 'MENAGERE', 'Q. LES VOLCANS', 'Institut de Goma'),
(826, '202627788', 'HASSANI', 'USSENI', 'ALTESSE', 'GOMA', '15/11/2009', 'M', '+243', 'student_6acc943eceecf4.55340617.jpg', 2026, '2026-10-12 10:03:10', 'USSENI', 'CHAUFFEUR', 'AMIDA', 'COMMERCANTE', 'Q.MAJENGO', 'INSTIGO'),
(827, '202627789', 'MUNYERENKANA', 'BADESIRE', 'GRACE', 'GOMA', '17/06/2012', 'F', '+243975721469', 'student_6acc94aa38d607.51538940.png', 2026, '2026-10-12 10:04:58', 'MATABARO', 'COMMERCANT', 'SAFI', 'MENAGERE', 'Q. KASIKA', 'Institut de Goma'),
(828, '202627790', 'KAVIRA', 'WEMA', 'CHRISTIVIE', 'ISHASHA', '23/03/2013', 'F', '+243983308308', 'student_6acc94ac5bfa21.10489031.png', 2026, '2026-10-12 10:05:00', 'KASEREKA', 'CULTIVATEUR', 'DORIKA', 'COMMERCANTE', 'Q. LES VOLCANS', 'CS Le Sabbat'),
(829, '202627791', 'ASIFIWE', 'BALOLAGE', 'CHRISTELLE', 'GOMA', '17/06/2015', 'F', '+243973583135', 'student_6acc9a99e48077.67430989.png', 2026, '2026-10-12 10:30:18', 'BALOLAGE', 'COMMERCANT', 'RIZIKI', 'COMMERCANTE', 'Q.KASIKA', 'Institut de Goma'),
(830, '202627792', 'MULIKUZA', 'BWINO', 'JORDAN', 'GOMA', '18/08/2012', 'M', '+243972792655', 'student_6acc9a9e579f43.39113216.jpg', 2026, '2026-10-12 10:30:22', 'BWINO', 'COMMERCANT', 'WABIWA', 'COMMERCANTE', 'Q. KASIKA', 'INSTITUT MONT CARMEL'),
(831, '202627793', 'ZAINABO', 'KANGELA', 'JOLIE', 'BUKAVU', '13/03/2013', 'F', '+243821759390', 'student_6acc9aed8a0588.76493130.png', 2026, '2026-10-12 10:31:41', 'KANGELA', 'COMMERCANT', 'MAGY', 'COMMERCANTE', 'Q.LES VOLCANS', 'LYCEE KIMBILIO'),
(832, '202627794', 'OMBA ', 'SHOTSHA', 'DEBORAH', 'BUKAVU', '03/05/2013', 'F', '+243995401544', 'student_6acc9b5d6fc0f8.08986226.png', 2026, '2026-10-12 10:33:33', 'SHOTSHA', 'MEDECIN', 'MANGA', 'MEDECIN', 'Q. MABANGA SUD', 'Institut Disase'),
(833, '202627795', 'FARAJA', 'MATUMABIRI', 'BENEDICTE', 'GOMA', '02/01/2012', 'F', '+243985351825', 'student_6acc9b73683c43.05214368.png', 2026, '2026-10-12 10:33:55', 'KALUMA', 'COMMERCANT', 'ODILE', 'COMMERCANTE', 'Q. MABANGA-SUD', 'LYCEE SANT URSULE'),
(834, '202627796', 'MWALYASHA', 'TABYABELE', 'DESANGES', 'GOMA', '29/11/2012', 'F', '243982830880', 'student_6acc9ba06ee954.30006283.png', 2026, '2026-10-12 10:34:40', 'TABYABELE', 'AGENT ICCN / PNKB', 'HUSSENI', 'Commerçante', 'Q. MABANGA NORD', 'INSTITUT DE GOMA'),
(835, '202627797', 'UWASE', 'BUHAZI', 'DORCAS', 'GOMA', '13/09/2013', 'F', '+24394000809', 'student_6acc9bdc7d03c1.55523870.png', 2026, '2026-10-12 10:35:40', 'BUHAZI', 'PASTEUR', 'WAKUSOMBA', 'COMMERCANTE', 'Q.LES VOLCANS', 'C.S. JESUS ET ROI'),
(836, '202627798', 'SHEBARUNDI', 'BINDU', 'ALVAIN', 'GOMA', '25/12/2013', 'M', '+243975554391', 'student_6acc9c152d0266.39507529.jpg', 2026, '2026-10-12 10:36:37', 'NDOOLE', 'COMMERCANT', 'SIFA', 'COMMERCANTE', 'VILLAGE NGANGI III', 'Institut de  Goma'),
(837, '202627799', 'KANYERE', 'MBUGHAVINYWA', 'PREFERENCE', 'KIWANJA', '28/07/2013', 'F', '+243998254578', 'student_6acc9c388624d8.77896856.png', 2026, '2026-10-12 10:37:12', 'KWIRAVIWE', 'INFIRMIER', 'DARLOSE', 'INFIRMIERE', 'Q. KASIKA', 'Institut de Goma'),
(838, '202627800', 'SAFIYA', 'FARANGA', 'BARAKATI', 'BUKAVU', '21/03/2012', 'F', '+243994730683', 'student_6acc9c3e521d49.69251500.png', 2026, '2026-10-12 10:37:18', 'IDRISSA', 'INSPECTEUR EPST', 'AISHA', 'DOCTEUR', 'Q. KATINDO', 'INSTITUT DE GOMA'),
(839, '202627801', 'SINDANI', 'N\'KALI', 'PIERRINE', 'GOMA', '30/09/2015', 'F', '+243973769095', 'student_6acc9ccea3b1b0.66212198.png', 2026, '2026-10-12 10:39:42', 'SINDANI', 'ENSEIGNANT', 'LUCIE', 'MENAGERE', 'Q. VIRUNGA', 'Institut de Goma');
INSERT INTO `student_tb` (`id`, `matricule`, `fname`, `lname`, `sname`, `pob`, `dob`, `sex`, `phone`, `image`, `admission_year`, `created_at`, `father`, `fatherprofession`, `mother`, `motherprofession`, `address`, `provschool`) VALUES
(840, '202627802', 'WANNY', 'MWIMANGIRE', 'LYSETTE', 'GOMA', '17/02/2012', 'F', '+243853128151', 'student_6acc9ce9a40f64.46806165.png', 2026, '2026-10-12 10:40:09', 'MWIMANGIRE', 'COMMERCANT', 'NJINIGIRE', 'COMMERCANTE', 'Q. KASIKA', 'Institut de Goma'),
(841, '202627803', 'CHIFUNDERA', 'SHOKANO', 'MODESTE', 'GOMA', '15/07/2011', 'M', '+243972328185', 'student_6acc9cf1828661.13400846.jpg', 2026, '2026-10-12 10:40:17', 'CHIFUNDERA', 'MENUISIER', 'NTAKA', 'Commerçante', 'Q. MAPENDO', 'INSTITUT MAVUNO'),
(842, '202627804', 'MARIA', 'MUKEMENGE', 'BRIGITTE', 'MANIEMA', '04/12/2012', 'F', '+243817676917', 'student_6acc9d006cbdc5.59013385.png', 2026, '2026-10-12 10:40:32', 'MUKEMENGE', 'COMMERCANT', 'MISANGANANO', 'COMMERCANTE', 'Q.MABANGA NORD', 'C.S. LE SAUVEUR'),
(843, '202627805', 'SAKINA', 'KIMINU', 'SANDRA', 'GOMA', '09/03/2013', 'F', '+243834328479', 'student_6acc9d60dfdf46.31114906.png', 2026, '2026-10-12 10:42:08', 'KIMINU', 'ENSEIGNANT', 'MATISHO', 'COMMERCANTE', 'Q. MABANGA-SUD', 'Institut de Goma'),
(844, '202627806', 'MWINJA ', 'MUDERHWA', 'MARTINE', 'GOMA', '08/10/2014', 'F', '+243997966136', 'student_6acc9d921067d0.92898022.png', 2026, '2026-10-12 10:42:58', 'MUDERHWA', 'ELECTRICIEN', 'NSIMIRE', 'MENAGERE', 'Q. MAPENDO', 'Institut de Goma'),
(845, '202627807', 'MINANE', 'KAHALALO', 'JOSPIN', 'GOMA', '24/04/2013', 'M', '+243973353383', 'student_6acc9d9c60c621.44512507.jpg', 2026, '2026-10-12 10:43:08', 'RACHID', 'DECLARANT EN DOUANE', 'CLEMENTINE', 'Commerçante', 'Q. LES VOLCANS', 'ECL'),
(846, '202627808', 'BAENI', 'LUANDA', 'JOSPIN', 'GOMA', '21/06/2013', 'M', '+243995437489', 'student_6acc9e089242d1.52791823.jpg', 2026, '2026-10-12 10:44:56', 'MALONGO', 'INSPECTEUR', 'BAENI', 'COMMERCANTE', 'Q. MABANGA-SUD', 'Institut de Goma'),
(847, '202627809', 'KASIMU', 'MAKUMU', 'HUGUES', 'KINSHASA', '12/03/2012', 'M', '+243977224329', 'student_6acc9e27640495.64728862.jpg', 2026, '2026-10-12 10:45:27', 'MOSENZI', 'Commerçant', 'KIKUNGWA', 'MENAGERE', 'Q. KASIKA', 'INSTITUT DE GOMA'),
(848, '202627810', 'SAFI', 'BANYUNGU', 'CHRISTELLE', 'GOMA', '15/03/2013', 'F', '+243993837947', 'student_6acc9e3da76345.79412290.png', 2026, '2026-10-12 10:45:49', 'BANYUNGU', 'AVOCAT', 'MASUDI', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut Mwanga'),
(849, '202627811', 'TCHANDA', 'CIZA', 'JEAN', 'GOMA', '15/02/2012', 'M', '+243', 'student_6acc9eefd48350.13679991.jpg', 2026, '2026-10-12 10:48:47', 'AKILIMALI', 'FONCTIONNAIRE', 'PHILOMENE', 'Commerçante', 'Q. MABANGA NORD', 'INSTITUT DE GOMA'),
(850, '202627812', 'ASIFIWE', 'BAREBERAHO', 'JOYCE', 'GOMA', '05/03/2014', 'F', '+243991638991', 'student_6acc9f1789eda3.65121829.png', 2026, '2026-10-12 10:49:27', 'BAREBERAHO', 'ENSEIGNANT', 'MUNYARUYENZI', 'ENSEIGNANTE', 'Q. MAJENGO', 'Institut de Goma'),
(851, '202627813', 'KABIONA', 'NDEZE', 'PLAMEDIE', 'GOMA', '15/07/2011', 'F', '+243970375088', 'student_6acc9f448e2439.47465456.png', 2026, '2026-10-12 10:50:12', 'AKILI', 'MEDECIN', 'MWAVITA', 'COMMERCANTE', 'Q. HIMBI II', 'Institut de Goma'),
(852, '202627814', 'DAYANA', 'ASSANI', 'KITO', 'GOMA', '26/08/2012', 'F', '+243976923793', 'student_6acc9f7b597114.67747019.png', 2026, '2026-10-12 10:51:07', 'SALUMU', 'INGENIEUR', 'KIMONGO', 'MENAGERE', 'Q.MAPENDO', 'INSTIGO'),
(853, '202627815', 'KAMERE', 'KASIHO', 'RAPHAEL', 'GOMA', '18/10/2012', 'M', '+243990548531', 'student_6acc9f7e86b124.92402711.jpg', 2026, '2026-10-12 10:51:10', 'KASIWA', 'HUMANITAIRE', 'JOSEPHINE', 'MENAGERE', 'Q. KASIKA', 'INSTITUT DE GOMA'),
(854, '202627816', 'MPALA', 'WAKIGILA ', 'ESPERENCE', 'GOMA', '09/09/2012', 'F', '+243978289378', 'student_6acc9ff2312c71.73812084.png', 2026, '2026-10-12 10:53:06', 'SALUMU', 'TAXIMAINE', 'WAKIGILA', 'COMMERCANTE', 'Q. MABANGA-NORD', 'Institut de Goma'),
(855, '202627817', 'NGONZO', 'KINYERE', 'GUILAINE', 'GOMA', '25/05/2010', 'F', '+243971825883', 'student_6acc9ff90f0f69.69219081.png', 2026, '2026-10-12 10:53:13', 'NGONZO', 'COMMERCANT', 'NYABYENDA', 'COMMERCANTE', 'Q. MAJENGO', 'Institut de Goma'),
(856, '202627818', 'MUGOLI', 'CIBUMBIRO', 'JAÊL', 'GOMA', '23/12/2013', 'F', '+243995902147', 'student_6acca00967a4f6.97771255.png', 2026, '2026-10-12 10:53:29', 'CIBUMBIRO', 'ENSEIGNANT', 'ALINE', 'MENAGERE', 'Q. KASIKA', 'INSTITUT DE GOMA'),
(857, '202627819', 'BIRINDWA', 'MALKIA', 'PREFNA', 'GOMA', '30/05/2012', 'F', '+243990661965', 'student_6acca0617b8f98.04750853.png', 2026, '2026-10-12 10:54:57', 'BRINDWA', 'MECANICIEN', 'MIHIGO', 'COMMERCANTE', 'Q.MURARA', 'C.S. ESPOR'),
(858, '202627820', 'KAHIGO', 'NYARUBWA', 'ODETTE', 'GOMA', '21/06/2014', 'F', '+243974907443', 'student_6acca090d586b9.11445530.png', 2026, '2026-10-12 10:55:44', 'NYARUBWA', 'FONCTIONNAIRE', 'FAIDA', 'BIJOUTIERE', 'Q. VIRUNGA', 'INSTITUT DE GOMA'),
(859, '202627821', 'MUNIHIRE', 'BANDU', 'GABRIELLA', 'GOMA', '30/03/2013', 'F', '+243997148617', 'student_6acca0bbd25961.55200781.png', 2026, '2026-10-12 10:56:27', 'MUNIHIRE', 'COMMISSIONNAIRE', 'KAHINDO', 'CHANGEUR DE MONNAIE', 'Q. MABANGA-SUD', 'Institut de Goma'),
(860, '202627822', 'SEBINYONI', 'UWIMANA', 'AIMELINE', 'GOMA', '03/10/2013', 'F', '+243971519842', 'student_6acca0e480bb05.16209812.png', 2026, '2026-10-12 10:57:08', 'SAFARI', 'ENSEIGNANT', 'NDIHONGA', 'COMMERCANTE', 'VILLAGE MURAMBI', 'Institut Heri'),
(861, '202627823', 'KAKULE', 'NGUKA', 'AUGUSTIN', 'GOMA', '30/01/2013', 'M', '+243990102055', 'student_6acca10e4c6328.84747121.jpg', 2026, '2026-10-12 10:57:50', 'MUSUBAO', 'Commerçant', 'MASIKA', 'PHARMACIENNE', 'Q. VIRUNGA', 'INSTITUT DE GOMA'),
(862, '202627824', 'AZANGA', 'APIBUSINE', 'IRENE', 'GOMA', '10/10/2010', 'F', '+243974743881', 'student_6acca146405a26.93623811.png', 2026, '2026-10-12 10:58:46', 'AZANGA', 'DOCTEUR', 'DONGO', 'COMMERCANTE', 'Q.MAPENDO', 'INSTIGO'),
(863, '202627825', 'SALIMA', 'BAHATI', 'ESPERANCE', 'BUHOMBO', '09/09/2011', 'F', '+243970307813', 'student_6acca17f0b1193.75623369.png', 2026, '2026-10-12 10:59:43', 'BAHATI', 'COMMERCANT', 'KANYERE', 'COMMERCANTE', 'VILLAGE BUHOMBO', 'Institut de Goma'),
(864, '202627826', 'KYAKIMWA', 'MUHABURA', 'CHRISTIANA', 'GOMA', '07/01/2014', 'F', '+243997701015', 'student_6acca19d58b0f3.99924979.png', 2026, '2026-10-12 11:00:13', 'MUHABURA', 'ENSEINGNANT', 'CASINGA', 'MENAGERE', 'Q. MABANGA NORD', 'INSTITUT DE GOMA'),
(865, '202627827', 'TUMAINI', 'NDIBAHEBA', 'ARUSI', 'GOMA', '07/03/2011', 'F', '+243995686911', 'student_6acca1a77dafd7.73885122.png', 2026, '2026-10-12 11:00:23', 'BITWAYIKI', 'CHEF DE VILLAGE ', 'MWAMINI', 'COMMERCANTE', 'Q. KYESHERO', 'Institut Mikeno NC'),
(866, '202627828', 'KANYERE', 'MUGHUMALEWA', 'DIANE', 'RUTSHURU', '12/05/2011', 'F', '+24391222814', 'student_6acca24cc5a4c7.18944748.png', 2026, '2026-10-12 11:03:08', 'KAMBALE', 'CHARPENTIER', 'KAHINDO', 'COMMERCANTE', 'Q.MAPENDO', 'INSTITUT JIKAZE'),
(867, '202627829', 'REHEMA', 'NYANDWI', 'DANIELLA', 'GOMA', '10/10/2012', 'F', '+243973536292', 'student_6acca25d71d2a7.58853842.png', 2026, '2026-10-12 11:03:25', 'KAGENZI', 'COMMERCANT', 'NYANDWI', 'COMMERCANTE', 'Q. KATINDO', 'Institut de Goma'),
(868, '202627830', 'AWEZA', 'MUCHANGA', 'ARSENE', 'GOMA', '30/07/2011', 'M', '+243996780210', 'student_6acca27128a302.32029530.jpg', 2026, '2026-10-12 11:03:45', 'MUCHANGA', 'ENSEIGNANT', 'MARIE-JEANNE', 'MENAGERE', 'Q. KATINDO', 'INSTITUT DE GOMA'),
(869, '202627831', 'USHINDI', 'MUNVANO', 'ISRAEL', 'GOMA', '17/05/2013', 'M', '+243994158819', 'student_6acca27bec1057.38367963.jpg', 2026, '2026-10-12 11:03:55', 'MUNVANO', 'PASTEUR', 'CHISHUGI', 'COMMERCANTE', 'Q. KASIKA', 'Institut de Goma'),
(870, '202627832', 'KAHENGA', 'MUGISHO', 'JOSPIN', 'GOMA', '16/11/2012', 'M', '+243993517994', 'student_6acca357a414d3.12330200.jpg', 2026, '2026-10-12 11:07:35', 'KAHENGA', 'COMMERCANT', 'BAZIGA', 'ENSEIGNANTE', 'Q. KASIKA', 'Institut Majengo'),
(871, '202627833', 'ERADI', 'BAHATI ', 'MADELEINE', 'KINDU', '25/12/2012', 'F', '+243997704866', 'student_6acca4234092b4.53357317.png', 2026, '2026-10-12 11:10:59', 'ERADI', 'SANS EMPLOI', 'SAKINA', 'Commerçante', 'Q. MABANGA SUD', 'INSTITUT DE GOMA'),
(872, '202627834', 'MULEMO', 'BAHATI ', 'LANDRY', 'MASISI', '14/07/2011', 'M', '+243985540355', 'student_6acca426db78c0.21996462.jpg', 2026, '2026-10-12 11:11:02', 'BAHATI', 'ENSEIGNANT', 'AHADI', 'COMMERCANTE', 'Q. KASIKA', 'Institut de Goma'),
(873, '202627835', 'KAHAMBU', 'KITAMULIKO', 'FABIOLA', 'BUTEMBO', '29/01/2014', 'F', '+243', 'student_6acca46e459d27.39299180.png', 2026, '2026-10-12 11:12:14', 'MUHINDO', 'POLICIER', 'KAHINDO', 'COMMERCANTE', 'Q.VIRUNGA', 'INSTIGO'),
(874, '202627836', 'KANYOMBO', 'WILUBULA', 'ISRAEL', 'GOMA', '08/02/2009', 'M', '+243983316015', 'student_6acca46e928ef3.71955905.jpg', 2026, '2026-10-12 11:12:14', 'BYABELE', 'CHAUFFEUR', 'NZIGIRE', 'MENAGERE', 'Q. MABANGA SUD', 'Institut de Goma'),
(875, '202627837', 'IREBU', 'NAFISA', 'ADEXIE', 'GOMA', '30/09/2013', 'F', '+243999950318', 'student_6acca51271dc84.60946972.png', 2026, '2026-10-12 11:14:58', 'IREBU', 'COMPAGNIE D\'AVIATION', 'AMINA', 'COMMERCANTE', 'Q. MABANGA-SUD', 'CS KABA'),
(876, '202627838', 'KASSAY', 'MULIRO', 'BEN', 'BENI', '03/10/2011', 'M', '+243', 'student_6acca5184c7ce3.34890475.jpg', 2026, '2026-10-12 11:15:04', 'KASAY', 'FONCTIONNAIRE', 'KASONGO', 'Commerçante', 'Q. LES VOLCANS', 'INSTITUT UZIMA'),
(877, '202627839', 'MUNYAKA ', 'KIBASOMBA', 'JONATHAN', 'GOMA', '05/01/2012', 'M', '+243977147430', 'student_6acca52e184943.02952455.jpg', 2026, '2026-10-12 11:15:26', 'KIBASOMBA', 'SECRETAIRE', 'KANYERE', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(878, '202627840', 'MUGISHO', 'MUSHAGALUSA', 'GABRIEL', 'GOMA', '15/08/2011', 'M', '+243991940915', 'student_6acca563d17ea7.61294890.jpg', 2026, '2026-10-12 11:16:19', 'BAKULIKIRA', 'MEDECIN', 'KABUO', 'COMMERCANTE', 'Q.KATINDO', 'INSTIGO'),
(879, '202627841', 'MORDEKAY', 'BACISEZE', 'MARDOCHE', 'GOMA', '22/06/2012', 'M', '+243976017515', 'student_6acca5dc509000.20510083.jpg', 2026, '2026-10-12 11:18:20', 'DEOKAR', 'Commerçant', 'AZIZA', 'MENAGERE', 'Q. MIKENO', 'INSTITUT HEKIMA'),
(880, '202627842', 'AMANI', 'GASHAMBA', 'JEAN DE DIEU', 'GOMA', '08/08/2013', 'M', '+243900321297', 'student_6acca5e4caafb0.66489168.jpg', 2026, '2026-10-12 11:18:28', 'EMMANUEL GASHAMBA', 'INSPECTEUR', 'BORA', 'COMMERCANTE', 'Q. KASIKA', 'Institut de Goma'),
(881, '202627843', 'KAHINDO', 'MUTHAYISUGHA', 'GRACIANNA', 'GOMA', '28/05/2012', 'F', '+243979343402', 'student_6acca642e33919.62097991.png', 2026, '2026-10-12 11:20:02', 'PALUKU', 'MENUISIER', 'NZAYISENGA', '', 'Q. MAJENGO', 'Institut de Goma'),
(882, '202627844', 'NAKABUYA', 'SHANDAUSA', 'JOSIANE', 'GOMA', '23/09/2014', 'F', '+243', 'student_6acca6449f1421.71775792.png', 2026, '2026-10-12 11:20:04', 'SHANDAUSA', 'COMMERCANT', 'SALAMA', 'COMMERCANTE', 'Q.KASIKA', 'INSTIGO'),
(883, '202627845', 'BARAKA', 'SHAURI', 'DANIEL', 'GOMA', '14/03/2012', 'M', '+243991359526', 'student_6acca6a9c79283.10656334.jpg', 2026, '2026-10-12 11:21:45', 'BARIWABO', 'COMMISSIONNNAIRE', 'NABINTU', 'Commerçante', 'Q. LES VOLCANS', 'INSTITUT MAVUNO'),
(884, '202627846', 'ANSIMA', 'BISIMWA', 'GRACE', 'GOMA', '03/08/2013', 'F', '+243991983057', 'student_6acca6cce8e028.19939849.png', 2026, '2026-10-12 11:22:20', 'MUDUMBI', 'CHANGEUR DE MONNAIE', 'CIZUNGU', 'COMMERCANTE', 'Q. KATINDO', 'Institut de Goma'),
(885, '202627847', 'MULUME ', 'BASHANGO', 'VAINQUEUR', 'GOMA', '13/04/2013', 'M', '+24390775448', 'student_6acca7fd0e0196.16099840.jpg', 2026, '2026-10-12 11:27:25', 'DEO', 'MECANICIEN', 'FATUMA', 'Commerçante', 'Q. MURARA', 'INSTITUT DE GOMA'),
(886, '202627848', 'AARON ', 'BINMULEY', 'DE QUINCEY', 'GOMA', '23/12/2012', 'M', '+243998088022', 'student_6acca831bf5937.88694801.jpg', 2026, '2026-10-12 11:28:17', 'ALAINBIN MULEY', 'COMMERCANT', 'SANGIRA', 'COMMERCANTE', 'Q. VIRUNGA', 'Institut Mwanga'),
(887, '202627849', 'MASIKA', 'MWENDAPOLE', 'AISHA', 'GOMA', '01/01/2012', 'F', '+243994326704', 'student_6acca84bcba151.20409446.png', 2026, '2026-10-12 11:28:43', 'KAKULE', 'MECANICIEN', 'MASIKA', 'COMMERCANTE', 'Q.MABANGA SUD', 'INSTIGO'),
(888, '202627850', 'HEKIMA', 'GASHAMBA', 'JEAN LOUIS', 'RUTSHURU', '28/08/2013', 'M', '+243974091032', 'student_6acca86b979068.14604297.jpg', 2026, '2026-10-12 11:29:15', 'IMANI', '', 'RIZIKI', 'AGENT DE L\'ETAT', 'Q. KASIKA', 'Institut de Goma'),
(889, '202627851', 'MUTAEGA', 'SEMUCO', 'PASCAL', 'GOMA', '13/04/2011', 'M', '+243993699203', 'student_6acca88763b8b8.19068252.jpg', 2026, '2026-10-12 11:29:43', 'AYOGUHORA', 'DOCTEUR', 'CHANTAL', 'Commerçante', 'Q. MAJENGO', 'INSTITUT DE GOMA'),
(890, '202627852', 'MANIRAGUHA', 'BATIRAMIRA', 'JOSEPH', 'GOMA', '27/12/2012', 'M', '+243995085822', 'student_6acca8edaa8d48.53201924.jpg', 2026, '2026-10-12 11:31:25', 'BATIRAMIRA', 'BOUCHER', 'MAPENDO', 'MENAGERE', 'Q. MABANGA SUD', 'Institut de Goma'),
(891, '202627853', 'KABONGO', 'BWENDE', 'DANIEL', 'BENI', '01/03/2013', 'M', '+24371741082', 'student_6acca920858448.42181483.jpg', 2026, '2026-10-12 11:32:16', 'MUHINDO', 'FONCTIONNAIRE', 'CHOUCHOU', 'Commerçante', 'Q. KATINDO', 'INSTITUT DE GOMA'),
(892, '202627854', 'BIENFAIT', 'KALIMIRA', 'BERTIN', 'BUKAVU', '20/12/2014', 'M', '+243970558212', 'student_6acca920ea8ce5.98805171.jpg', 2026, '2026-10-12 11:32:16', 'KALIMIRA', 'COMMERCANT', 'FURAHA', 'COMMERCANTE', 'Q. MABANGA-NORD', 'Institut de Goma'),
(893, '202627855', 'MWIRHONZI', 'BISIMWA', 'RACHEL', 'GOMA', '05/01/2012', 'F', '+243924132029', 'student_6acca94a12cd62.25472200.png', 2026, '2026-10-12 11:32:58', 'BISIMWA', 'CHANGEUR', 'CHIBIBI', 'COMMERCANTE', 'Q.KATINDO', 'INSTIGO'),
(894, '202627856', 'ASSANI', 'CHIKURU', 'DARIUS', 'GOMA', '26/08/2012', 'M', '+243976923793', 'student_6acca99bbf7b73.80881765.jpg', 2026, '2026-10-12 11:34:19', 'ASSANI SALUMU', 'COMMISSIONNAIRE', 'KIMONGO', 'COMMERCANTE', 'Q. MAPENDO', 'Institut de Goma'),
(895, '202627857', 'MUREGA', 'SEBUHORO', 'MICHEL', 'GOMA', '04/04/2011', 'M', '+243972602119', 'student_6acca9e7671d98.11829050.jpg', 2026, '2026-10-12 11:35:35', 'SEBUHORO', 'COMMERCANT', 'KATSUVA', 'COMMERCANTE', 'Q. MABANGA-NORD', 'Institut de Goma'),
(896, '202627858', 'BAHATI', 'MANAMA', 'NATASHA', 'GOMA', '22/05/2014', 'F', '+243974214616', 'student_6accaa1bbd2db1.69790972.png', 2026, '2026-10-12 11:36:27', 'SAFARI', 'FONCTIONNAIRE', 'INGABIRE', 'FONCTIONNAIRE', 'Q. MABANGA NORD', 'INSTITUT DE GOMA'),
(897, '202627859', 'HASSANI', 'KITEMULIKI', 'ROGER', 'GOMA', '01/06/2011', 'M', '+243997714311', 'student_6accaa435de103.87344400.jpg', 2026, '2026-10-12 11:37:07', 'KAMBALE', 'COMMERCANT', 'ASSANI', 'POLICIERE', 'Q.MABANGA SUD', 'INSTITUT UMOJA'),
(898, '202627860', 'OMBENI', 'KALIMUNDA', 'CHERUBIN', 'GOMA', '09/10/2012', 'M', '+243979355369', 'student_6accaa8a3d0a42.43970721.jpg', 2026, '2026-10-12 11:38:18', 'AMINI KALIMUNDA', 'COMMERCANT', 'TSHAKUPEWA BAHIMUZI', 'COMMEERCANTE', 'Q. MAPENDO', 'Institut de Goma'),
(899, '202627861', 'ITONGWA', 'MUKOBELWA', 'DANIEL', 'GOMA', '21/09/2010', 'M', '', 'student_6accaaa12c3d25.30037719.jpg', 2026, '2026-10-12 11:38:41', 'MUKOBELWA', '', 'KABUO ', 'ENSEIGNANTE', 'Q. MABANGA-NORD', 'Institut de Goma'),
(900, '202627862', 'KAMBALE ', 'KABUYAYA', 'LIGHT', 'GOMA', '31/08/2011', 'M', '+243966039400', 'student_6accab16af5143.11982365.jpg', 2026, '2026-10-12 11:40:38', 'DAVID', 'HUMANITAIRE', 'ZAWADI', 'Commerçante', 'Q. MABANGA SUD', 'INSTITUT MAJENGO'),
(901, '202627863', 'NABITEMA', 'KASHUMBUGULU', 'BENJAMIN', 'GOMA', '02/07/2010', 'M', '+243997636092', 'student_6accab28081659.91293303.jpg', 2026, '2026-10-12 11:40:56', 'NABITEMA', 'COMMERCANT', 'BIGIRIMANA', 'COMMERCANTE', 'Q.MURARA', 'INSTIGO'),
(902, '202627864', 'LUHEMBWE', 'TUMBA', 'AUDRY', 'KASONGO', '04/12/2010', 'M', '+243996974641', 'student_6accab879aa297.46604812.jpg', 2026, '2026-10-12 11:42:31', 'LUHEMBWE', 'CHAUFFEUR', 'FURAHA', 'COMMERCANT', 'Q. MURARA', 'Institut de Goma'),
(903, '202627865', 'LUBUTO', 'KITSA', 'MERVEILLE', 'GOMA', '27/07/2013', 'F', '+243994149296', 'student_6accad19b66097.21889431.png', 2026, '2026-10-12 11:49:13', 'KITSA', 'ENSEIGNANT', 'MWAMINI', 'MENAGERE', 'Q.KYESHERO', 'INSTIGO'),
(904, '202627866', 'RADJU', 'BUSHIRI', 'ADJI', 'BUKAVU', '26/10/2012', 'M', '', 'student_6accad9eeb3898.65047328.jpg', 2026, '2026-10-12 11:51:26', 'BUSHIRI', 'MILITAIRE', 'AISHA', 'HUMANITAIRE', 'Q. KATINDO', 'Institut de Goma'),
(905, '202627867', 'NGANDU', 'BOLOMBA ', 'SYLVAIN', 'GOMA', '15/08/2012', 'M', '+243970561730', 'student_6accada6b8f311.87237281.jpg', 2026, '2026-10-12 11:51:34', 'NGANDU', 'COMMERCANT', 'WAIYA', 'MENAGERE', 'Q. MURARA', 'Institut de Goma'),
(906, '202627868', 'BARAKA', 'MUJAWIMANA', 'ELIE', 'MASISI', '23/03/2012', 'M', '+243982526130', 'student_6accae0a0f3474.40230142.jpg', 2026, '2026-10-12 11:53:14', 'MUJAWIMANA', 'INGENIEUR', 'ZAWADI', 'COMMERCANTE', 'Q.MABANGA SUD', 'INSTIGO'),
(907, '202627869', 'BANDU', 'MITONDEKE', 'JEAN', 'GOMA', '08/03/2013', 'M', '+243999423013', 'student_6accae7082f7b2.30707416.jpg', 2026, '2026-10-12 11:54:56', 'MITONDEKE', 'PLOMBIER', 'ZAWADI', 'COMMERCANTE', 'Q. MABANGA-SUD', 'Institut de Goma'),
(908, '202627870', 'UBGIGENGE', 'SANKINDI', 'DARIUS', 'GOMA', '09/07/2011', 'M', '+243977306600', 'student_6accae84c79a81.52130824.jpg', 2026, '2026-10-12 11:55:16', 'SANKINDI', 'SECURITE', 'MAKELELE', 'COMMERCANTE', 'Q. MURARA', 'Institut de Goma'),
(909, '202627871', 'MUMBERE', 'LULIGA', 'CHRISPIN', 'GOMA', '07/05/2013', 'M', '+243995963938', 'student_6accaea9136f10.03207229.jpg', 2026, '2026-10-12 11:55:53', 'LULIGA', 'HUMANITAIRE', 'ALICE', 'Commerçante', 'Q. HIMBI', 'INSTITUT DE GOMA'),
(910, '202627872', 'AMINA', 'SALUMU', 'MIRADIE', 'GOMA', '13/02/2013', 'F', '+243', 'student_6accaf1ee46b86.36109553.png', 2026, '2026-10-12 11:57:50', 'MUGISHO', 'MECANICIEN', 'GEKO', 'MENAGERE', 'Q.DE VOLCAN', 'INSTITUT UWEZO'),
(911, '202627873', 'MVUAMA', 'MAKOKELE', 'FRANCOIS', 'GOMA', '12/12/2013', 'M', '+243992931926', 'student_6accaf37efd181.42630302.jpg', 2026, '2026-10-12 11:58:15', 'MVUAMA', 'CONSTRUCTEUR', 'MOZA', '', 'Q. MABANGA-SUD', 'CS MAMA YETU'),
(912, '202627874', 'MULUME', 'BUJIRIRI', 'ADRIEN', 'GOMA', '29/08/2012', 'M', '+243', 'student_6accaf4e92e087.02923286.jpg', 2026, '2026-10-12 11:58:38', 'MULUME', 'SANS EMPLOI', 'KAHINDO', 'Commerçante', 'Q. LES VOLCANS', 'CS SAINT PADRE PIO'),
(913, '202627875', 'BALUGE ', 'KABUMBA', 'DON BENI', 'GOMA', '18/01/2014', 'M', '+243994941953', 'student_6accaf50f34819.01445067.jpg', 2026, '2026-10-12 11:58:40', 'KABUMBA', 'ENSEIGNANT', 'MAOMBI', 'MENAGERE', 'Q. KATOYI', 'institut de Goma'),
(914, '202627876', 'SAFI', 'BINDU', 'JOYCE', 'GOMA', '29/01/2014', 'F', '+243976510400', 'student_6accaff9145c44.27755165.png', 2026, '2026-10-12 12:01:29', 'BINDU', 'CHANGEUR DES MONNAIES', 'KIKANDI', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(915, '202627877', 'BAHATI', 'BUSANGA', 'CHRIST-VIE', 'KIROTCHE', '11/11/2012', 'M', '', 'student_6accb070ac2e54.31835811.jpg', 2026, '2026-10-12 12:03:28', 'BAHATI', 'INSPECTEUR', 'SENGE', 'COMMERCANTE', 'Q. MABANGA-SUD', 'Institut de Goma'),
(916, '202627878', 'TUMAINI', 'BAREBE', 'MOISE', 'GOMA', '10/09/2011', 'M', '+243998751300', 'student_6accb0bf5daeb1.86659479.jpg', 2026, '2026-10-12 12:04:47', 'BAREBEREHO', 'AGENT UNIGOM', 'BIBISHE', 'ME?AGERE', 'Q.KATINDO', 'INSTIGO'),
(917, '202627879', 'AYENGULU', 'PAUNI', 'ANAIS', 'GOMA', '18/10/2012', 'F', '+243808815550', 'student_6accb15c25d597.29740130.png', 2026, '2026-10-12 12:07:24', 'NYANGA', 'ENSEIGNANT', 'KAVIRA', 'MENAGERE', 'Q. KASIKA', 'Institut de Goma'),
(918, '202627880', 'NEEMA', 'NYAMULINDUKA', 'KERENE', 'GOMA', '08/08/2010', 'F', '+243975721623', 'student_6accb1ca790b75.62972990.png', 2026, '2026-10-12 12:09:14', 'BAHATI', 'PHARMACIEN', 'MIRIAM', 'Commerçante', 'Q. KASIKA', 'INSTITUT DE GOMA'),
(919, '202627881', 'FURAHISHA', 'MATABARO', 'SORAYA', 'GOMA', '20/09/2011', 'F', '+243997743721', 'student_6accb20986f3e9.86235707.png', 2026, '2026-10-12 12:10:17', 'RUGENGE', 'COMMERCANT', 'SAFI', '', 'Q. KATINDO', 'Institut de Goma'),
(920, '202627882', 'NSHOBOLE', 'KAZAROHO', 'ESTHER', 'GOMA', '02/02/2010', 'F', '+243993980747', 'student_6accb21b0f3b37.97362660.png', 2026, '2026-10-12 12:10:35', 'MALULA', 'INGENIEUR EN ELECTRICITE', 'OMBENI', 'COMMERCANTE', 'Q. MAJENGO', 'Institut de Goma'),
(921, '202627883', 'KINYALI', 'FEPRODIE', 'EDDIE', 'KINSHASA', '30/11/2011', 'M', '+243817107537', 'student_6accb247e3c4d1.72868157.jpg', 2026, '2026-10-12 12:11:19', 'KAMBALE', 'HUMANITAIRE', 'KITUZA', 'MENAGERE', 'Q.MAJENGO', 'C.S.LAFONTAINE'),
(922, '202627884', 'BASELE', 'MPALA', 'LYSA', 'BUKAVU', '28/01/2009', 'F', '+243997780315', 'student_6accb27b530c84.00434553.png', 2026, '2026-10-12 12:12:11', 'ROGER', 'AVOCAT', 'VALERIE', 'Commerçante', 'Q. MURARA', 'INSTITUT DE GOMA'),
(923, '202627885', 'ZUULA', 'KASIMU', 'PATRICIA', 'BUNIA', '15/04/2011', 'F', '+243995649736', 'student_6accb2b24bcb50.88311968.png', 2026, '2026-10-12 12:13:06', 'MASOUDI', 'CHAUFFEUR', 'AISHA', '', 'Q. MURARA', 'Institut de Goma'),
(924, '202627886', 'TUMAINI', 'BAVUGA', 'ORTHANCE', 'RUTSHURU', '13/01/2011', 'F', '', 'student_6accb310a95e59.12787799.png', 2026, '2026-10-12 12:14:40', 'BAVUGA', 'COMMERCANT', 'BULAMBO', 'COMMERCANTE', 'Q. KYESHERO', 'CS La Fontaine'),
(925, '202627887', 'WANI', 'KWIGOMBA', 'JOSEPHINE', 'UVIRA', '10/04/2010', 'F', '+243997120680', 'student_6accb335c2bf03.25494045.png', 2026, '2026-10-12 12:15:17', 'BIRINDWA', 'HUMANITAIRE', 'ADELINE', 'SECRETAIRE', 'Q.KASIKA', 'C.S. NDOSHO'),
(926, '202627888', 'AISHA', 'MUSOKE', 'ASNATH', 'GOMA', '10/08/2010', 'F', '+243970840618', 'student_6accb344cb8c06.07332148.png', 2026, '2026-10-12 12:15:32', 'KYAZEE', 'Commerçant', 'HULDA ', 'Commerçante', 'Q. VIRUNGA', 'INSTITUT DE GOMA'),
(927, '202627889', 'MAYANI', 'MASIKA', 'LANDRINE', 'GOMA', '20/12/2009', 'F', '+243999737710', 'student_6accb43501a222.18307761.png', 2026, '2026-10-12 12:19:33', 'KAKULE', 'LIBERAL', 'DEBORAH', 'Commerçante', 'Q. MABANGA SUD', 'INSTITUT DE GOMA'),
(928, '202627890', ' KAHINDO', 'HANGI', 'ELVANIE', 'GOMA', '05/11/2011', 'F', '+243995661747', 'student_6accb466da4650.12950485.png', 2026, '2026-10-12 12:20:22', 'TUMAINI HANGI', 'HUMANITAIRE', 'ZIZINA', 'COMMERCANTE', 'Q. KATOYI', 'Institut de Goma'),
(929, '202627891', 'KAHINDO', 'KITONDA', 'CARINE', 'GOMA', '04/05/2010', 'F', '+24387225292', 'student_6accb47e71ae96.01794761.png', 2026, '2026-10-12 12:20:46', 'KAMBALE', 'CONSTRUCTEUR', 'MASIKA', 'COMMERCANTE', 'Q. MAJENGO', 'Institut de Goma'),
(930, '202627892', 'PROVIDENCE', 'NYEBONE', 'LILAH', 'GOMA', '20/11/2011', 'F', '+24399770092O', 'student_6accb4a1385483.22241833.png', 2026, '2026-10-12 12:21:21', 'NYEBONE', 'ACTIVISTE', 'MELINGO', 'INFIRMIERE', 'Q.MABANGA NORD', 'INSTIGO'),
(931, '202627893', 'IRAGI', 'SHANGALUME', 'VICTOIRE', 'GOMA', '16/10/2007', 'M', '+243970539572', 'student_6accb4b9dbdc08.58464880.jpg', 2026, '2026-10-12 12:21:45', 'BALOLEBWAMI', 'LIBERAL', 'AGNES', 'Commerçante', 'Q. MABANGA SUD', 'INSTITUT DE GOMA'),
(932, '202627894', 'MASIKA', 'LAYLAY', 'INGRID', 'GOMA', '01/09/2011', 'F', '+243962416283', 'student_6accb5127d6c47.17652797.png', 2026, '2026-10-12 12:23:14', 'MUHINDO LAYLAY', 'ELECTRICIEN', 'SHUKURU', 'MEDECIN', 'Q. MURARA', 'Institut de Goma'),
(933, '202627895', 'ELIMU', 'CHOMACHOMA', 'AHMADI', 'GOMA', '25/06/2011', 'M', '+243903348614', 'student_6accb5407938d5.23107875.jpg', 2026, '2026-10-12 12:24:00', 'OMARI', 'MEDECIN', 'AGNES', 'MEDECIN', 'Q. KATINDO', 'Institut de Goma'),
(934, '202627896', 'KASEREKA', 'NZUKI', 'DIEUBON', 'BUTEMBO', '30/05/2007', 'M', '+24393563090', 'student_6accb58a656b58.29281163.jpg', 2026, '2026-10-12 12:25:14', 'PALUKU', 'CHAUFFEUR', 'KAVUGHO', 'INFIRMIERE', 'Q.VIRUNGA', 'INSTIGO'),
(935, '202627897', 'NSIITAULWA', 'MATEENE', 'QUEEN', 'GOMA', '28/11/2009', 'F', '+243970583749', 'student_6accb58feca531.09039007.png', 2026, '2026-10-12 12:25:19', 'MUHINDI', 'SANS EMPLOI', 'KAVIRA', 'ENSEIGNANTE', 'Q. KATINDO', 'INSTITUT DE GOMA'),
(936, '202627898', 'LUTALA', 'MULAMBA', 'MARTHE', 'GOMA', '10/01/2011', 'F', '+243970703349', 'student_6accb60e9fdb25.27888895.png', 2026, '2026-10-12 12:27:26', 'MULAMBA', 'MEDECIN', 'BALA', 'COMMERCANTE', 'Q. MABANGA SUD', 'Institut de Goma'),
(937, '202627899', 'BINJA', 'MUGARUKA', 'NAOMIE', 'GOMA', '09/11/2011', 'F', '+243891820461', 'student_6accb617756700.45651724.png', 2026, '2026-10-12 12:27:35', 'MUGARUKA', 'MILITAIRE', 'NABINTU', 'COMMERCANTE', 'Q. KASIKA', 'Institut de Goma'),
(938, '202627900', 'MUGISHO', 'BISIMWA', 'JEAN CLAUDE', 'GOMA', '03/09/2009', 'M', '+243976705057', 'student_6accb686924475.37283989.jpg', 2026, '2026-10-12 12:29:26', 'BISIMWA ', 'INFIRMIER', 'NTAKUBUSOGA', 'Commerçante', 'Q. MABANGA SUD', 'INSTITUT DE GOMA'),
(939, '202627901', 'CHUGA', 'KWANGENE', 'JOSEPHINE', 'KISANGANI', '30/12/2008', 'F', '+243850606070', 'student_6accb692333698.90759392.png', 2026, '2026-10-12 12:29:38', 'CHUGA', 'COMMERCANT', 'BOKOTA', 'COMMERCANTE', 'Q.VIRUNGA', 'INSTIGO'),
(940, '202627902', 'KABINDI', 'BINERA', 'ESTHER', 'GOMA', '25/12/2010', 'F', '+243981698822', 'student_6accb6bed71574.92019063.png', 2026, '2026-10-12 12:30:22', 'BINERA', 'COMMERCANT', 'WINEZA', 'COMMERCANTE', 'Q. MAJENGO', 'Institut de Goma'),
(941, '202627903', 'NTWALI', 'KAISIRE ', 'EMMANUEL', 'GOMA', '25/12/2009', 'M', '+243999342114', 'student_6accb6d1f0a859.83068921.jpg', 2026, '2026-10-12 12:30:41', 'KAISIRE', 'AGENT A L\'OCC', 'NZIMA', 'COMMERCANTE', 'Q. LES VOLCANS', 'Institut de Goma'),
(942, '202627904', 'MATEENE', 'MANEGABE', 'VICTOIRE', 'GOMA', '18/02/2009', 'M', '+243962357131', 'student_6accb7663f29b1.70302939.jpg', 2026, '2026-10-12 12:33:10', 'MANEGABE', 'COMMERCANT', 'MIRINDI', 'COMMERCANTE', 'Q.MAPENDO', 'INSTIGO'),
(943, '202627905', 'CITO', 'BAGALWA', 'JOSUE', 'BUKAVU', '14/11/2007', 'M', '+243999899407', 'student_6accb7c68180b9.60784018.jpg', 2026, '2026-10-12 12:34:46', 'KASHAGALA BAGALWA', 'AGENT DE L\'ETAT', 'RWABISHUGI', 'AGENT DE L\'ETAT', 'Q. MABANGA SUD', 'Institut Fazili de BUKAVU'),
(944, '202627906', 'ISHARA', 'MUNVANO', 'KEVIN', 'GOMA', '09/03/2010', 'M', '+243977507427', 'student_6accb7ce59c603.47404120.jpg', 2026, '2026-10-12 12:34:54', 'SANGO', 'PASTEUR', 'NZIGIRE', 'COMMERCANTE', 'Q. KASIKA', 'Institut de Goma'),
(945, '202627907', 'SAFI', 'MWAMBA', 'CELESTINE', 'GOMA', '27/12/2009', 'F', '+243992861244', 'student_6accb84d78af72.82313899.png', 2026, '2026-10-12 12:37:01', 'MWAMBA', 'FONCTIONNAIRE', 'HAMULI', 'MENAGERE', 'Q. HIMBI', 'INSTITUT DE GOMA'),
(946, '202627908', 'USHINDI', 'BAGUMA', 'SAMUEL', 'GOMA', '28/03/2009', 'M', '+243994200045', 'student_6accb86b05c335.61585750.jpg', 2026, '2026-10-12 12:37:31', 'BAGUMA', 'COMMERCANT', 'NSIMIRE', 'COMMERCANTE', 'Q.MABANGA SUD', 'INSTITUT WAPOLE'),
(947, '202627909', 'BWIRA', 'MUNIHIRE', 'DESTINE', 'KIROTCHE', '29/10/2010', 'F', '+243995809037', 'student_6accb88c6b5528.41969413.png', 2026, '2026-10-12 12:38:04', 'BAENI', 'ENSEIGNANT', 'NSII-TAULWA', 'MEDECIN', 'Q. KYESHERO', 'Institut de Goma'),
(948, '202627910', 'MISSI', 'KUZANWA', 'MARIE ROSE', 'GOMA', '06/05/2010', 'F', '+243997675382', 'student_6accb897e2c2b8.49001943.png', 2026, '2026-10-12 12:38:15', 'KUZANWA MISSI', 'AGENT DE L\'ETAT', 'MAPENDO', 'AGENT DE L\'ETAT', 'Q. KATINDO AV. BENI', 'CS Theresa Mira'),
(949, '202627911', 'AGANZE', 'MUSOLE', 'DANIEL', 'GOMA', '12/07/2008', 'M', '+243992895089', 'student_6accb8e896dfc0.51707725.jpg', 2026, '2026-10-12 12:39:36', 'MUSOLE', 'MILITAIRE', 'ESTHER', 'Commerçante', 'Q. KASIKA', 'INSTITUT DE GOMA'),
(950, '202627912', 'YEMBA', 'KAHINDO', 'SIYE', 'MANIEMA', '09/06/2010', 'F', '+243972440209', 'student_6accb9402d8f13.34630048.png', 2026, '2026-10-12 12:41:04', 'YEMBA', 'COMMERCANT', 'MAONDE', 'COMMERCANTE', 'Q.LESVOLCANS', 'INSTIGO'),
(951, '202627913', 'TOLEKESANE', 'KENGE', 'JOHN', 'YAFUNGA', '15/10/2007', 'M', '+243828157512', 'student_6accb96fc2c5f1.17951121.jpg', 2026, '2026-10-12 12:41:51', 'BANDIMA', 'MEDECIN', 'BAWA', 'PHARMACIENNE', 'Q. LES VOLCANS', 'Institut de Goma'),
(952, '202627914', 'LUENDO', 'BINDU', 'ARISTOTE', 'GOMA', '08/04/2008', 'M', '+243995844864', 'student_6accb99387bc83.19631117.jpg', 2026, '2026-10-12 12:42:27', 'BINDU', 'SANS EMPLOI', 'PASCALINE', 'Commerçante', 'Q. KASIKA', 'INSTITUT MAJENGO'),
(953, '202627915', 'BAHATI', 'BUHENDWA', 'ARIANE', 'GOMA', '30/11/2011', 'F', '+243977497788', 'student_6accb9f09b8430.02386668.png', 2026, '2026-10-12 12:44:00', 'AMISI', 'HOTELIER', 'SOLANGE', 'MEDECIN', 'Q. MABANGA-SUD', 'INSTITUT NDAHURA'),
(954, '202627916', 'BARAKA', 'NDAYAMBAJE', 'EMMANUEL', 'BUNAGANA', '08/04/2008', 'M', '+243994089965', 'student_6accba2758dc61.32244718.jpg', 2026, '2026-10-12 12:44:55', 'NDAYAMBAJE', 'COMMERCANT', 'N\'MUGISHA', 'COMMERCANTE', 'Q.KYESHERO', 'INSTIGO'),
(955, '202627917', 'MAGALI', 'AMANI ', 'GENTILLE', 'GOMA', '12/12/2008', 'F', '+243991165011', 'student_6accbadb5ab576.92416605.png', 2026, '2026-10-12 12:47:55', 'AMANI', 'COMMISSIONNNAIRE', 'ZAINA', 'Commerçante', 'Q. MAJENGO', 'INSTITUT TUUNGANE'),
(956, '202627918', 'KOMBI', 'KIUSU', 'DELPHIN', 'GOMA', '07/07/2011', 'M', '+243999862886', 'student_6acdea34c9f9d6.30418243.jpg', 2026, '2026-10-13 10:22:12', 'CUBAKA', 'LIBERALE', 'KAVIRA', 'Couturière', 'Q. KATINDO', 'Institut de Goma'),
(957, '202627919', 'BIKANGANA', 'MUGASA', 'BIENFAIT', 'GOMA', '04/07/2009', 'M', '+243994124159', 'student_6ace1129ba1394.45353133.jpg', 2026, '2026-10-13 13:08:25', 'BIRIHASI', 'Commerçant', 'HONORINE', 'Commerçante', 'Q. VIRUNGA', 'Institut de Goma'),
(958, '202627920', 'MUGASA', 'BAGENDE', 'D ARCK', 'GOMA', '', 'F', '+24394124159', 'student_6ad9cc572bf052.51470776.png', 2026, '2026-10-22 10:41:59', 'BIRIHASE', 'Commerçant', 'NTAYENDERUNDI', 'COMMERCANTE', 'Q. VIRUNGA', 'Institut de Goma'),
(959, '202627921', 'JIBU', 'MUGASA', 'MERVEILLE', 'RUBARE', '14/05/2009', 'F', '+243993760286', 'student_6ad9cd9ce00b72.72965172.png', 2026, '2026-10-22 10:47:24', 'RWESIRE', 'PÊCHEUR ', 'BLANDINE', 'Commerçante', 'Q. VIRUNGA', 'Institut de Goma'),
(960, '202627922', 'BAHOGWERHE', 'NYAMUSHI', 'ARNOLD', 'GOMA', '27/12/2010', 'M', '+243999578555', 'student_6ad9cebdb0dc17.43646295.jpg', 2026, '2026-10-22 10:52:13', 'NDAMUGENDEREZI', 'ENSEIGNANT EPST', 'CIBALONZA', 'ENSEIGNANTE', 'Q. KYESHERO', 'INSTITUT DE GOMA'),
(961, '202627923', 'LUNANGA', 'MAVUNA', 'JUSCARD', 'GOMA', '15/10/2009', 'M', '+243981364862', 'student_6ad9cf576a6374.02992207.jpg', 2026, '2026-10-22 10:54:47', 'NKUBA', 'FONCTIONNAIRE', 'BAHATI', 'Commerçante', 'Q. MABANGA SUD', 'Institut de Goma'),
(962, '202627924', 'DAWAYA', 'KARASAMA', 'MERDY', 'GOMA', '11/11/2011', 'M', '+243993330606', 'student_6ad9d2ec826ed9.87868289.jpg', 2026, '2026-10-22 11:10:04', 'DAWAYA', 'BIJOUTIER', 'MAPENDO', 'MENAGERE', 'Q. MABANGA SUD', 'CS MAMA MAPENDO'),
(963, '202627925', 'BILONDA', 'MBUYI', 'NOELLA', 'GOMA', '25/12/2014', 'F', '+243999434676', 'student_6ad9d39036a2f9.41522542.png', 2026, '2026-10-22 11:12:48', 'CHARLES', 'PASTEUR', 'FEZA', 'MENAGERE', 'Q. MABANGA SUD', 'EP MAUA'),
(964, '202627926', 'AKILIMALI ', 'HAMULI', 'PLAMEDIE', 'KIROTSHE', '07/12/2009', 'F', '+243970801597', 'student_6ad9e01371f124.50726755.png', 2026, '2026-10-22 12:06:11', 'MUHINDO', 'ENSEIGNANT', 'KITO', 'COMPTABLE', 'Q. KYESHERO', 'INSTITUT DE GOMA'),
(965, '202627927', 'MIANDA', 'MALIAVO', 'REGINE', 'GOMA', '25/06/2009', 'F', '+243973970190', 'student_6ad9e11816cae5.35491993.png', 2026, '2026-10-22 12:10:32', 'KAMBUYI', 'LIBERAL', 'DUNIA', 'Commerçante', 'Q. KYESHERO', 'INSTITUT DE GOMA'),
(966, '202627928', 'USHINDI', 'BYAMUNGU', 'VAINQUEUR', 'KAMPALA', '', 'M', '+243989518700', 'student_6ad9ed3a845de5.92911916.jpg', 2026, '2026-10-22 13:02:18', 'AIME', 'ENSEIGNANT', 'BARAKA', 'MENAGERE', 'AV. KINDO', 'INSTITUT DE GOMA'),
(967, '202627929', 'KIBALI', 'KINYONGO', 'JOSEPH', 'GOMA', '11/09/2009', 'M', '+243825414882', 'student_6ad9f2ec3b31e9.08213637.jpg', 2026, '2026-10-22 13:26:36', 'JOSEPH', 'COMMERCANT', 'ISABELE', 'EVANGELISTE', 'AV. INDUSTRIEL', 'Institut de Goma'),
(968, '202627930', 'HANGI', 'FAIDA', 'LAYLEH', 'BUKAVU', '22/06/2011', 'F', '+243991934477', 'student_6adb60387c0932.40930448.png', 2026, '2026-10-23 15:25:12', 'YONGO', 'SANS EMPLOI', 'HANGI', 'MEDECIN', 'Q. KATINDO', 'INSTITUT DE GOMA'),
(969, '202627931', 'FEZA', 'INGENE', '', 'KALIMA', '28/01/2010', 'F', '+243813187400', 'student_6adb612fb64213.18827929.png', 2026, '2026-10-23 15:29:19', 'BIANA', 'LIBERAL', 'MARIE', 'MENAGERE', 'Q. MABANGA SUD', 'Institut de Goma'),
(970, '202627932', 'RAMAZANI ', 'BIN SALUBI', '', 'BUKAVU', '20/01/2014', 'M', '+243971343190', 'student_6adb621876ac77.38531204.jpg', 2026, '2026-10-23 15:33:12', 'ELEY', 'LIBERAL', 'ODETTE', 'MENAGERE', 'Q. MURARA', 'CS KARIMBI'),
(971, '202627933', 'BATECHI', 'KASHANI', 'PATRICE', 'GOMA', '07/07/2008', 'M', '+243974235871', 'student_6adb6302c1e659.50488226.jpg', 2026, '2026-10-23 15:37:06', 'FONTUNE', 'LIBERAL', 'LOUISE', 'MENAGERE', 'GOMA', 'Institut de Goma');

-- --------------------------------------------------------

--
-- Structure de la table `teacher_tb`
--

CREATE TABLE `teacher_tb` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `short` varchar(25) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `time_slot_tb`
--

CREATE TABLE `time_slot_tb` (
  `id` int(11) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `label` varchar(30) DEFAULT NULL,
  `ordre` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `user_session_tb`
--

CREATE TABLE `user_session_tb` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `login_time` datetime DEFAULT current_timestamp(),
  `logout_time` datetime DEFAULT NULL,
  `ip_address` varchar(50) DEFAULT NULL,
  `last_activity` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `user_session_tb`
--

INSERT INTO `user_session_tb` (`id`, `user_id`, `login_time`, `logout_time`, `ip_address`, `last_activity`) VALUES
(30, 13, '2026-10-04 10:21:29', '2026-10-04 11:18:36', '192.168.20.180', '2026-10-04 10:39:14'),
(31, 13, '2026-10-04 11:18:36', '2026-10-04 11:23:33', '192.168.20.180', '2026-10-04 11:22:49'),
(32, 30, '2026-10-04 11:23:53', '2026-10-04 11:24:47', '192.168.20.180', '2026-10-04 11:24:00'),
(33, 23, '2026-10-04 11:25:05', '2026-10-04 11:54:33', '192.168.20.180', '2026-10-04 11:54:12'),
(34, 29, '2026-10-04 11:54:56', '2026-10-04 11:57:46', '192.168.20.180', '2026-10-04 11:57:31'),
(35, 26, '2026-10-04 11:58:15', '2026-10-04 12:13:45', '192.168.20.180', '2026-10-04 12:13:39'),
(36, 29, '2026-10-04 12:14:14', '2026-10-04 12:30:05', '192.168.20.180', '2026-10-04 12:16:01'),
(37, 23, '2026-10-04 12:30:35', '2026-10-04 13:12:03', '192.168.20.180', '2026-10-04 12:43:32'),
(38, 13, '2026-10-04 13:01:23', '2026-10-04 13:26:23', '192.168.20.186', '2026-10-04 13:25:07'),
(39, 24, '2026-10-05 09:40:16', '2026-10-05 09:47:37', '192.168.20.180', '2026-10-05 09:45:34'),
(40, 13, '2026-10-05 09:48:00', '2026-10-05 13:53:07', '192.168.20.180', '2026-10-05 09:48:47'),
(41, 23, '2026-10-06 15:55:01', '2026-10-06 17:29:16', '192.168.20.180', '2026-10-06 17:15:47'),
(42, 26, '2026-10-07 09:09:03', '2026-10-07 15:29:39', '192.168.20.180', '2026-10-07 15:25:02'),
(43, 26, '2026-10-07 15:31:34', '2026-10-07 15:31:55', '192.168.20.180', '2026-10-07 15:31:45'),
(45, 26, '2026-10-08 09:44:30', '2026-10-08 10:13:44', '192.168.20.180', '2026-10-08 10:13:05'),
(46, 13, '2026-10-08 10:14:00', '2026-10-08 10:52:06', '192.168.20.180', '2026-10-08 10:18:19'),
(48, 33, '2026-10-08 10:38:47', '2026-10-08 12:56:43', '192.168.20.151', '2026-10-08 12:54:19'),
(49, 26, '2026-10-08 10:52:20', '2026-10-08 11:15:46', '192.168.20.180', '2026-10-08 11:15:32'),
(50, 29, '2026-10-08 11:16:09', '2026-10-08 11:20:15', '192.168.20.180', '2026-10-08 11:16:42'),
(51, 26, '2026-10-08 11:20:37', '2026-10-08 11:27:57', '192.168.20.180', '2026-10-08 11:27:49'),
(52, 29, '2026-10-08 11:28:35', '2026-10-08 11:41:17', '192.168.20.180', '2026-10-08 11:30:28'),
(53, 26, '2026-10-08 11:41:43', '2026-10-08 11:42:57', '192.168.20.180', '2026-10-08 11:41:56'),
(54, 29, '2026-10-08 11:43:19', '2026-10-08 11:45:27', '192.168.20.180', '2026-10-08 11:45:05'),
(55, 26, '2026-10-08 11:45:51', '2026-10-08 12:01:32', '192.168.20.180', '2026-10-08 11:50:35'),
(56, 13, '2026-10-08 12:01:46', '2026-10-08 12:03:46', '192.168.20.180', '2026-10-08 12:02:57'),
(57, 26, '2026-10-08 12:04:07', '2026-10-08 12:19:53', '192.168.20.180', '2026-10-08 12:16:21'),
(58, 35, '2026-10-08 12:06:53', '2026-10-08 12:57:57', '192.168.20.153', '2026-10-08 12:54:46'),
(59, 13, '2026-10-08 12:20:15', '2026-10-08 12:27:51', '192.168.20.180', '2026-10-08 12:25:38'),
(60, 36, '2026-10-08 12:26:50', '2026-10-08 12:58:19', '192.168.20.152', '2026-10-08 12:57:10'),
(61, 26, '2026-10-08 12:28:24', '2026-10-08 13:16:39', '192.168.20.180', '2026-10-08 13:15:35'),
(62, 23, '2026-10-08 13:17:45', '2026-10-08 14:40:02', '192.168.20.180', '2026-10-08 14:39:04'),
(63, 13, '2026-10-08 14:50:00', '2026-10-08 15:04:44', '192.168.20.180', '2026-10-08 14:59:59'),
(64, 23, '2026-10-08 15:05:01', '2026-10-08 15:11:05', '192.168.20.180', '2026-10-08 15:08:03'),
(65, 13, '2026-10-08 15:11:36', '2026-10-08 15:15:07', '192.168.20.180', '2026-10-08 15:15:01'),
(66, 26, '2026-10-08 15:15:33', '2026-10-08 15:17:52', '192.168.20.180', '2026-10-08 15:15:54'),
(67, 13, '2026-10-08 15:18:32', '2026-10-08 15:19:19', '192.168.20.180', '2026-10-08 15:18:38'),
(68, 23, '2026-10-08 15:19:43', '2026-10-08 15:28:32', '192.168.20.180', '2026-10-08 15:27:55'),
(69, 26, '2026-10-08 15:28:48', '2026-10-08 15:43:02', '192.168.20.180', '2026-10-08 15:29:09'),
(70, 26, '2026-10-08 16:11:46', '2026-10-08 16:12:31', '192.168.20.180', '2026-10-08 16:12:02'),
(71, 23, '2026-10-08 16:12:54', '2026-10-08 16:20:36', '192.168.20.180', '2026-10-08 16:15:50'),
(72, 24, '2026-10-08 16:21:05', '2026-10-08 16:31:00', '192.168.20.180', '2026-10-08 16:30:34'),
(73, 13, '2026-10-08 16:31:36', '2026-10-08 16:50:32', '192.168.20.180', '2026-10-08 16:42:32'),
(74, 24, '2026-10-08 16:52:35', '2026-10-08 16:59:48', '192.168.20.180', '2026-10-08 16:59:40'),
(75, 13, '2026-10-08 17:01:19', '2026-10-08 17:04:24', '192.168.20.180', '2026-10-08 17:02:11'),
(76, 26, '2026-10-09 07:47:05', '2026-10-09 08:38:21', '192.168.20.180', '2026-10-09 08:36:25'),
(77, 36, '2026-10-09 07:51:57', '2026-10-09 13:51:32', '192.168.20.155', '2026-10-09 13:50:30'),
(78, 33, '2026-10-09 07:55:06', '2026-10-09 13:58:28', '192.168.20.154', '2026-10-09 13:49:41'),
(79, 29, '2026-10-09 08:38:53', '2026-10-09 08:40:24', '192.168.20.180', '2026-10-09 08:39:55'),
(80, 26, '2026-10-09 08:40:38', '2026-10-09 14:00:33', '192.168.20.180', '2026-10-09 13:52:05'),
(81, 35, '2026-10-09 08:46:04', '2026-10-09 13:34:19', '192.168.20.152', '2026-10-09 13:08:00'),
(82, 25, '2026-10-09 14:00:53', '2026-10-09 14:25:30', '192.168.20.180', '2026-10-09 14:25:23'),
(83, 13, '2026-10-09 14:26:43', '2026-10-09 14:27:29', '192.168.20.154', '2026-10-09 14:27:03'),
(84, 33, '2026-10-10 07:25:50', '2026-10-10 12:53:49', '192.168.20.180', '2026-10-10 12:50:30'),
(85, 35, '2026-10-10 07:25:56', '2026-10-10 07:32:43', '192.168.20.153', '2026-10-10 07:26:02'),
(86, 36, '2026-10-10 07:36:24', '2026-10-10 13:01:40', '192.168.20.155', '2026-10-10 12:53:43'),
(87, 35, '2026-10-10 07:53:01', '2026-10-10 12:52:51', '192.168.20.153', '2026-10-10 12:50:41'),
(88, 26, '2026-10-10 10:58:08', '2026-10-10 13:15:26', '192.168.20.154', '2026-10-10 12:49:23'),
(89, 24, '2026-10-10 13:02:06', '2026-10-10 13:04:06', '192.168.20.155', '2026-10-10 13:03:36'),
(90, 24, '2026-10-10 13:04:31', '2026-10-10 13:09:39', '192.168.20.180', '2026-10-10 13:08:31'),
(91, 13, '2026-10-10 13:10:05', '2026-10-10 13:14:20', '192.168.20.180', '2026-10-10 13:10:18'),
(92, 13, '2026-10-10 13:15:34', '2026-10-10 13:16:14', '192.168.20.154', '2026-10-10 13:15:47'),
(93, 35, '2026-10-12 07:12:15', '2026-10-12 12:50:54', '192.168.20.154', '2026-10-12 12:44:00'),
(94, 26, '2026-10-12 07:18:39', '2026-10-12 10:14:57', '192.168.20.153', '2026-10-12 10:13:07'),
(95, 33, '2026-10-12 07:42:01', '2026-10-12 12:50:25', '192.168.20.151', '2026-10-12 12:41:51'),
(96, 36, '2026-10-12 08:00:56', '2026-10-12 12:53:05', '192.168.20.155', '2026-10-12 12:44:55'),
(97, 29, '2026-10-12 10:15:54', '2026-10-12 10:31:20', '192.168.20.153', '2026-10-12 10:30:58'),
(98, 26, '2026-10-12 10:31:35', '2026-10-12 12:53:23', '192.168.20.153', '2026-10-12 12:49:29'),
(99, 29, '2026-10-12 12:54:10', '2026-10-12 13:03:28', '192.168.20.154', '2026-10-12 13:02:16'),
(100, 13, '2026-10-12 13:44:18', '2026-10-12 13:46:52', '192.168.20.153', '2026-10-12 13:46:10'),
(101, 26, '2026-10-13 07:24:49', '2026-10-13 07:27:27', '192.168.20.154', '2026-10-13 07:26:30'),
(103, 26, '2026-10-13 10:18:54', '2026-10-13 10:41:23', '192.168.20.154', '2026-10-13 10:22:13'),
(104, 37, '2026-10-13 10:48:17', '2026-10-13 10:49:35', '192.168.20.154', '2026-10-13 10:49:06'),
(105, 26, '2026-10-13 13:05:37', '2026-10-13 13:09:47', '192.168.20.154', '2026-10-13 13:08:26'),
(106, 37, '2026-10-13 13:10:06', '2026-10-13 13:21:48', '192.168.20.154', '2026-10-13 13:21:27'),
(107, 13, '2026-10-13 13:22:09', '2026-10-13 13:29:12', '192.168.20.154', '2026-10-13 13:29:02'),
(109, 13, '2026-10-13 13:35:34', '2026-10-13 13:37:27', '192.168.20.154', '2026-10-13 13:36:28'),
(111, 37, '2026-10-13 13:41:22', '2026-10-13 13:42:03', '192.168.20.154', '2026-10-13 13:41:51'),
(112, 26, '2026-10-13 13:42:24', '2026-10-13 13:54:05', '192.168.20.154', '2026-10-13 13:52:42'),
(113, 29, '2026-10-15 11:53:28', '2026-10-15 11:59:49', '192.168.20.151', '2026-10-15 11:56:27'),
(114, 24, '2026-10-15 12:00:17', '2026-10-15 12:02:59', '192.168.20.144', '2026-10-15 12:02:55'),
(115, 23, '2026-10-15 12:25:45', '2026-10-15 12:55:50', '192.168.20.154', '2026-10-15 12:42:50'),
(116, 24, '2026-10-15 13:00:15', '2026-10-15 13:01:49', '192.168.20.143', '2026-10-15 13:01:16'),
(117, 24, '2026-10-15 13:02:15', '2026-10-15 13:02:57', '192.168.20.154', '2026-10-15 13:02:43'),
(118, 25, '2026-10-15 13:05:43', '2026-10-15 13:06:35', '192.168.20.143', '2026-10-15 13:06:17'),
(119, 13, '2026-10-19 13:53:49', '2026-10-19 13:54:13', '192.168.20.154', '2026-10-19 13:53:55'),
(120, 24, '2026-10-19 14:26:39', '2026-10-19 14:44:57', '192.168.20.154', '2026-10-19 14:44:15'),
(121, 24, '2026-10-19 14:47:06', '2026-10-19 14:56:06', '192.168.20.154', '2026-10-19 14:55:57'),
(122, 13, '2026-10-20 06:39:19', '2026-10-20 06:39:40', '192.168.20.146', '2026-10-20 06:39:26'),
(123, 23, '2026-10-20 06:39:59', '2026-10-20 07:13:53', '192.168.20.146', '2026-10-20 07:12:42'),
(124, 24, '2026-10-20 06:51:02', '2026-10-20 07:15:18', '192.168.20.154', '2026-10-20 07:15:11'),
(125, 25, '2026-10-20 07:25:25', '2026-10-20 07:27:03', '192.168.20.146', '2026-10-20 07:26:57'),
(126, 23, '2026-10-20 07:28:17', '2026-10-20 07:35:19', '192.168.20.146', '2026-10-20 07:32:38'),
(127, 25, '2026-10-20 07:35:43', '2026-10-20 07:40:29', '192.168.20.146', '2026-10-20 07:40:25'),
(128, 13, '2026-10-20 08:22:26', '2026-10-20 08:56:35', '192.168.20.146', '2026-10-20 08:56:23'),
(129, 25, '2026-10-20 08:56:59', '2026-10-20 09:38:57', '192.168.20.146', '2026-10-20 09:31:32'),
(130, 13, '2026-10-20 09:41:45', '2026-10-20 09:44:00', '192.168.20.146', '2026-10-20 09:43:37'),
(131, 26, '2026-10-20 09:44:15', '2026-10-20 10:13:25', '192.168.20.146', '2026-10-20 09:53:27'),
(132, 24, '2026-10-20 09:54:49', '2026-10-20 14:55:05', '192.168.20.154', '2026-10-20 14:54:54'),
(133, 23, '2026-10-20 10:13:44', '2026-10-20 10:36:06', '192.168.20.146', '2026-10-20 10:13:57'),
(134, 23, '2026-10-20 10:48:09', '2026-10-20 10:49:27', '192.168.20.146', '2026-10-20 10:49:06'),
(135, 25, '2026-10-20 10:49:36', '2026-10-20 10:50:24', '192.168.20.146', '2026-10-20 10:50:18'),
(136, 23, '2026-10-20 10:50:40', '2026-10-20 14:57:20', '192.168.20.146', '2026-10-20 11:19:00'),
(137, 13, '2026-10-20 14:57:35', '2026-10-20 14:58:43', '192.168.20.146', '2026-10-20 14:58:08'),
(138, 24, '2026-10-21 06:53:19', '2026-10-21 09:10:39', '192.168.20.154', '2026-10-21 09:10:27'),
(139, 24, '2026-10-21 09:32:27', '2026-10-21 14:50:44', '192.168.20.154', '2026-10-21 13:16:46'),
(140, 13, '2026-10-21 12:49:24', '2026-10-21 12:55:32', '192.168.20.146', '2026-10-21 12:55:15'),
(141, 25, '2026-10-21 12:55:46', '2026-10-21 12:58:48', '192.168.20.146', '2026-10-21 12:58:34'),
(143, 26, '2026-10-22 10:11:04', '2026-10-22 14:23:10', '192.168.20.151', '2026-10-22 13:46:07'),
(145, 24, '2026-10-22 14:14:41', '2026-10-22 14:25:44', '192.168.20.154', '2026-10-22 14:24:21'),
(146, 13, '2026-10-22 14:23:17', '2026-10-22 14:33:25', '192.168.20.151', '2026-10-22 14:31:08'),
(147, 24, '2026-10-22 14:26:49', '2026-10-22 14:29:48', '192.168.20.179', '2026-10-22 14:26:55'),
(148, 13, '2026-10-22 14:35:46', '2026-10-22 14:38:17', '192.168.20.151', '2026-10-22 14:38:02'),
(149, 24, '2026-10-23 08:11:05', '2026-10-23 11:08:24', '192.168.20.154', '2026-10-23 11:08:06'),
(150, 26, '2026-10-23 10:55:58', '2026-10-23 11:24:54', '192.168.20.150', '2026-10-23 11:24:37'),
(151, 26, '2026-10-23 11:25:05', '2026-10-23 14:01:49', '192.168.20.150', '2026-10-23 11:25:12'),
(152, 24, '2026-10-23 12:06:53', '2026-10-23 13:35:20', '192.168.20.154', '2026-10-23 13:33:14'),
(153, 26, '2026-10-23 14:02:14', '2026-10-23 15:43:16', '192.168.20.150', '2026-10-23 15:42:47'),
(154, 24, '2026-10-23 14:03:08', '2026-10-23 15:14:23', '192.168.20.154', '2026-10-23 15:13:33'),
(155, 25, '2026-10-23 15:43:29', '2026-10-23 15:45:47', '192.168.20.150', '2026-10-23 15:43:36'),
(156, 26, '2026-10-23 15:45:58', '2026-10-23 15:48:46', '192.168.20.150', '2026-10-23 15:46:14'),
(157, 13, '2026-10-23 15:48:52', '2026-10-23 15:58:57', '192.168.20.150', '2026-10-23 15:48:58'),
(158, 25, '2026-10-23 15:59:07', '2026-10-23 16:15:15', '192.168.20.150', '2026-10-23 16:13:43'),
(159, 23, '2026-10-23 16:15:24', '2026-10-23 16:23:03', '192.168.20.150', '2026-10-23 16:15:37'),
(160, 25, '2026-10-23 16:23:14', '2026-10-23 16:43:20', '192.168.20.150', '2026-10-23 16:23:24'),
(161, 13, '2026-10-23 16:43:28', '2026-10-26 20:19:19', '192.168.20.150', '2026-10-23 16:43:42'),
(162, 13, '2026-10-26 20:19:19', '2026-10-26 20:21:38', '::1', '2026-10-26 20:21:25'),
(163, 13, '2026-10-26 20:22:08', '2026-10-26 20:27:40', '::1', '2026-10-26 20:27:11'),
(165, 39, '2026-10-26 20:31:17', NULL, '::1', '2026-10-26 20:31:17'),
(166, 13, '2026-10-26 21:29:38', '2026-10-26 21:30:17', '::1', '2026-10-26 21:29:45'),
(167, 25, '2026-10-28 07:49:11', '2026-10-28 09:21:46', '::1', '2026-10-28 09:21:18'),
(168, 25, '2026-10-28 14:57:25', '2026-10-28 22:30:41', '::1', '2026-10-28 16:25:20'),
(169, 25, '2026-10-28 22:30:59', '2026-10-29 08:22:19', '::1', '2026-10-29 01:04:18'),
(170, 25, '2026-10-29 08:22:33', '2026-10-29 16:25:19', '::1', '2026-10-29 08:34:37'),
(171, 25, '2026-10-30 21:42:51', '2026-10-30 22:14:04', '::1', '2026-10-30 22:13:55'),
(172, 23, '2026-10-30 22:14:17', '2026-10-30 22:19:12', '::1', '2026-10-30 22:18:51'),
(173, 25, '2026-10-30 22:19:22', '2026-10-31 00:07:07', '::1', '2026-10-31 00:06:54'),
(174, 29, '2026-11-01 15:51:51', '2026-11-01 16:19:34', '::1', '2026-11-01 16:18:18'),
(175, 13, '2026-11-01 18:06:58', '2026-11-01 18:12:49', '::1', '2026-11-01 18:12:40'),
(176, 40, '2026-11-01 18:13:07', '2026-11-01 21:01:15', '::1', '2026-11-01 21:01:02'),
(177, 25, '2026-11-01 21:01:27', '2026-11-02 09:24:52', '::1', '2026-11-01 21:20:15'),
(178, 13, '2026-11-02 09:25:22', '2026-11-03 21:07:34', '::1', '2026-11-02 10:15:08'),
(179, 29, '2026-11-03 21:08:03', '2026-11-03 21:17:53', '::1', '2026-11-03 21:08:16'),
(180, 26, '2026-11-03 21:18:09', '2026-11-03 21:18:31', '::1', '2026-11-03 21:18:15'),
(181, 25, '2026-11-04 21:22:35', '2026-11-04 22:34:09', '::1', '2026-11-04 22:34:03'),
(182, 26, '2026-11-09 20:31:59', NULL, '::1', '2026-11-09 20:32:30');

-- --------------------------------------------------------

--
-- Structure de la table `user_tb`
--

CREATE TABLE `user_tb` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL DEFAULT '',
  `user_fname` varchar(100) NOT NULL,
  `user_lname` varchar(100) NOT NULL,
  `user_sname` varchar(100) NOT NULL,
  `fonction` varchar(100) NOT NULL,
  `pwd` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `force_password_change` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `user_tb`
--

INSERT INTO `user_tb` (`id`, `username`, `user_fname`, `user_lname`, `user_sname`, `fonction`, `pwd`, `phone`, `image`, `active`, `created_at`, `force_password_change`) VALUES
(10, 'Voter1', 'Voter', 'Machine', 'Vote1', 'Voter', '$2y$10$9C12JYsYZ8Rl19MX8ZzVJuc7xXcEphP4a3kAdAp.PqS6t44AIW1u.', '00000000000000', '', 1, '2026-06-27 06:18:35', 1),
(11, 'Voter2', 'Voter', 'Machine2', 'Vote2', 'Voter', '$2y$10$eiIaNc11q29n8aRyiifZKu3uI6/vXEppiQppVtkwluagmjSwm3nZi', '000000000001', '', 1, '2026-06-27 06:19:16', 1),
(13, 'HSENGI', 'SENGIYUMVA', 'MAHANO', 'HENRI', 'Admin', '$2y$10$bmVLhBIE3mQQ29b30I8NoO8nwN586V7cO4ljBziu5dzcLLLBiKJOi', '0993748967', '6adf99fe352d2.jpg', 1, '2026-07-11 06:19:26', 0),
(23, 'SBANGA', 'MANYURE', 'BANGA', 'Séverin', 'Prefet', '$2y$10$ZC6eHOwVbXMDp2ByJRzoK.1pk3evgxUC6mKSgxWijV2emhVci0VXa', '+243994403720', '', 1, '2026-10-04 07:26:58', 1),
(24, 'JTSUBA', 'BALINGENE', 'TSUBA', 'JEAN MARIE', 'Comptable', '$2y$10$j7VrGlulJD8LD0GBcR52PuPVXrM4W1.jXH4YXuV.20oqjl8B4AV1G', '0997798406', '6ad0b27c95d91.png', 1, '2026-10-04 07:30:07', 0),
(25, 'DRUGANYA', 'HATEGEKIMANA', 'RUGANYA', 'DIEUDONNE', 'Comptable', '$2y$10$htMEliznBk8OcfpELmWkVuX2XhRQKkXwRK8GFrw.fMCP3zOCwZn06', '+243974157596', '6ad0b3a9bebeb.png', 1, '2026-10-04 07:32:39', 1),
(26, 'CBIZURU', 'NDAGIJIMANA', 'BIZURU', 'CHRISTOPHE', 'DD', '$2y$10$SXlemej.dzIgqmwEZoCCyuJxEIESrkQ/jnoH1XmraVEz9TjlqmC6u', '+243994671830', '6adb27d596d55.png', 1, '2026-10-04 07:36:55', 1),
(28, 'ZNDUWAYO', 'NDUWAYO', 'BANGA', 'ZEPHYRIN', 'library', '$2y$10$1DaI8mZbMfGHZ8.YkbyI/e5s75/.z6Ct3d5YEH60x7Ngq3VlpwEea', '+243990478640', '', 1, '2026-10-04 08:23:26', 1),
(29, 'JMBURASA', 'MASENGESHO', 'BURASA', 'Jean Maurice', 'DE', '$2y$10$SXQ4s9QrdqZuoRxK60VR1ORd.p2LF6RfQ1AeSnez4PauL5UynXPYq', '', '', 1, '2026-10-04 08:25:00', 1),
(30, 'DMITINGI', 'MITINGI', 'GARUBAMBA', 'DESIRE', 'DE', '$2y$10$10fTAUUqI3GN4lDsNEOTw.7yhSFBIu9MieeN0Bx8qDsOVOOnjj99i', '+243970750072', '', 1, '2026-10-04 08:26:42', 1),
(31, 'AMUSHESHA', 'MUSHESHA', 'LUBUNGO', 'ABEL', 'Secretaire', '$2y$10$wQzJgH3Fv3HO7GQ9A9JSVOP9S2z2prmZGwHjZ.K9O38uIKGpZUXsy', '+243991960995', '', 1, '2026-10-04 09:22:49', 1),
(32, 'INSCRIPTION', 'AUXILIAIRE', 'OPS', 'DD', 'DD', '$2y$10$V9kN4OEkhjCcjGf57clHzu02XE0Ah49Kd1jHK6qto/AVKTYUMvstO', '0997665433', '', 1, '2026-10-04 11:08:47', 1),
(33, 'SAM', 'NTIBA', 'MUJAMBERE', 'SAMUEL', 'DD', '$2y$10$mymp.gtAUHm/S6C5ned9I.fMrjlIbCo6TbosqY4u/eOXzNiBi5Ije', '99999999999', '', 1, '2026-10-08 08:17:24', 1),
(35, 'MVUKA', 'NIYOYITA', 'MVUKA', 'PATIENT', 'DD', '$2y$10$cFHQwYgPXjVi1TxmpjuAEe6CID470GF0BUy41LIwXtlcPv0Vhccrq', '0000000000000', '6ac76a5170af2.jpg', 1, '2026-10-08 10:02:57', 1),
(36, 'AM', 'MUSHESHA', 'LUB', 'ABL', 'DD', '$2y$10$WcoRVu17y7fmfNc1dkrscOiqvHz9RT1KaaTwXBk/FsUTGEyUuRyma', '', '', 1, '2026-10-08 10:25:38', 1),
(37, 'HENRI', 'Sengi', 'Mahano', 'HENRY', 'Admin', '$2y$10$mzdfBRVt6apfGglqH7hpt.CJ8WjC3He7aLHi7f2/MA3BFobbXuSh6', '858526500', '6acdef3f1473e.jpg', 1, '2026-10-13 08:43:43', 1),
(38, 'NMH', 'NSENGIYUMVA', 'MAHANO', 'HENRI', 'Teacher', '$2y$10$NRTblEMBujr1NSjbeKMky.KNeNGU2FLPiBvvDDsOaxALPu06uSiO.', '', '6ace15fe28a0d.jpg', 1, '2026-10-13 11:29:02', 1),
(39, 'PATIENT', 'NIYOYITA', 'MVUKA', 'PATIENT', 'Teacher', '$2y$12$tDk0Bc7I9EwSJfCZnNPnN.4jvQsn58shg3pNR1.HoXU41aeKEptQq', '9009000909', '6adf9b7fcc35c.jpg', 1, '2026-10-26 18:27:11', 1),
(40, 'ICT HENRI', 'NSENGI', 'MAHANO', 'HENRI', 'Cyber_IT', '$2y$12$nATetzMbdDUnTnwuzT4wQ.s73mpRG0aO9/uSj/8uNIZoyfXpkkfR.', '0858526500', '6ae764f856fc1.jpg', 1, '2026-11-01 16:12:40', 1);

-- --------------------------------------------------------

--
-- Structure de la table `year_tb`
--

CREATE TABLE `year_tb` (
  `id` int(11) NOT NULL,
  `year` varchar(10) NOT NULL,
  `active` tinyint(1) NOT NULL,
  `start_date` varchar(22) NOT NULL,
  `end_date` varchar(22) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `year_tb`
--

INSERT INTO `year_tb` (`id`, `year`, `active`, `start_date`, `end_date`, `created_at`) VALUES
(27, '2027-2028', 0, '2027-09-02', '2028-07-02', '2026-07-18 08:38:23'),
(29, '2026-2027', 1, '2026-09-02', '2027-07-02', '2026-07-18 08:37:48');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `archive_lettres`
--
ALTER TABLE `archive_lettres`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_reference` (`reference`),
  ADD KEY `idx_type` (`type`),
  ADD KEY `idx_date_lettre` (`date_lettre`),
  ADD KEY `idx_created_by` (`created_by`);

--
-- Index pour la table `attendance_tb`
--
ALTER TABLE `attendance_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_attendance` (`student_id`,`attendance_date`);

--
-- Index pour la table `books_tb`
--
ALTER TABLE `books_tb`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `borrow_tb`
--
ALTER TABLE `borrow_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_borrow_student` (`student_id`),
  ADD KEY `fk_borrow_book` (`book_id`);

--
-- Index pour la table `casier_disciplinaire`
--
ALTER TABLE `casier_disciplinaire`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_eleve_id` (`eleve_id`),
  ADD KEY `idx_classe_id` (`classe_id`),
  ADD KEY `idx_date_incident` (`date_incident`),
  ADD KEY `idx_statut` (`statut`),
  ADD KEY `idx_type_incident` (`type_incident`),
  ADD KEY `idx_gravite` (`gravite`),
  ADD KEY `idx_created_by` (`created_by`);

--
-- Index pour la table `chat_groups_tb`
--
ALTER TABLE `chat_groups_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Index pour la table `chat_group_members_tb`
--
ALTER TABLE `chat_group_members_tb`
  ADD PRIMARY KEY (`group_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `chat_group_messages_tb`
--
ALTER TABLE `chat_group_messages_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `idx_group` (`group_id`,`created_at`);

--
-- Index pour la table `chat_group_reads_tb`
--
ALTER TABLE `chat_group_reads_tb`
  ADD PRIMARY KEY (`group_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `chat_messages_tb`
--
ALTER TABLE `chat_messages_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_conv` (`sender_id`,`receiver_id`),
  ADD KEY `idx_read` (`receiver_id`,`is_read`);

--
-- Index pour la table `class_tb`
--
ALTER TABLE `class_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `option_id` (`option_id`),
  ADD KEY `year_id` (`year_id`);

--
-- Index pour la table `conduct_tb`
--
ALTER TABLE `conduct_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_conduct` (`student_id`,`year_id`,`sem`),
  ADD KEY `year_id` (`year_id`);

--
-- Index pour la table `course_tb`
--
ALTER TABLE `course_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class_id` (`class_id`);

--
-- Index pour la table `election_candidates_tb`
--
ALTER TABLE `election_candidates_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_candidate` (`year_id`,`student_id`,`post`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `class_id` (`class_id`);

--
-- Index pour la table `election_sessions_tb`
--
ALTER TABLE `election_sessions_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `year_id` (`year_id`);

--
-- Index pour la table `election_votes_tb`
--
ALTER TABLE `election_votes_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_vote` (`year_id`,`voter_id`,`post`),
  ADD KEY `voter_id` (`voter_id`),
  ADD KEY `candidate_id` (`candidate_id`);

--
-- Index pour la table `events_tb`
--
ALTER TABLE `events_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Index pour la table `expense_motifs_tb`
--
ALTER TABLE `expense_motifs_tb`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `expense_tb`
--
ALTER TABLE `expense_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `motif_id` (`motif_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `expense_tb_ibfk_1` (`fees_id`),
  ADD KEY `fk_expense_year` (`year_id`);

--
-- Index pour la table `grade_tb`
--
ALTER TABLE `grade_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_grade` (`student_id`,`course_id`,`year_id`,`type`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `year_id` (`year_id`);

--
-- Index pour la table `notifications_tb`
--
ALTER TABLE `notifications_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Index pour la table `option_tb`
--
ALTER TABLE `option_tb`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `payment_motifs_tb`
--
ALTER TABLE `payment_motifs_tb`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `payment_tb`
--
ALTER TABLE `payment_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `fees_id` (`fees_id`),
  ADD KEY `cashier_id` (`cashier_id`);

--
-- Index pour la table `repechage_tb`
--
ALTER TABLE `repechage_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_rep` (`student_id`,`course_id`,`year_id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `year_id` (`year_id`);

--
-- Index pour la table `rfid_cards_tb`
--
ALTER TABLE `rfid_cards_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`),
  ADD UNIQUE KEY `uid` (`rfid`);

--
-- Index pour la table `schedule_tb`
--
ALTER TABLE `schedule_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_class_slot` (`class_id`,`day`,`slot_id`,`year_id`),
  ADD UNIQUE KEY `unique_teacher_slot` (`teacher_id`,`day`,`slot_id`,`year_id`),
  ADD KEY `course_tb_id` (`course_tb_id`),
  ADD KEY `slot_id` (`slot_id`),
  ADD KEY `year_id` (`year_id`);

--
-- Index pour la table `school_fees_tb`
--
ALTER TABLE `school_fees_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_fees` (`year_id`,`motif_id`,`option_id`,`class_id`),
  ADD KEY `motif_id` (`motif_id`),
  ADD KEY `option_id` (`option_id`),
  ADD KEY `class_id` (`class_id`);

--
-- Index pour la table `student_enrollment_tb`
--
ALTER TABLE `student_enrollment_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_enrollment_tb_ibfk_2` (`class_id`),
  ADD KEY `year_id` (`year_id`),
  ADD KEY `student_enrollment_tb_ibfk_1` (`student_id`);

--
-- Index pour la table `student_tb`
--
ALTER TABLE `student_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `matricule` (`matricule`);

--
-- Index pour la table `teacher_tb`
--
ALTER TABLE `teacher_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_id` (`user_id`),
  ADD UNIQUE KEY `unique_name` (`name`),
  ADD UNIQUE KEY `unique_user_name` (`user_id`,`name`),
  ADD KEY `idx_active` (`active`);

--
-- Index pour la table `time_slot_tb`
--
ALTER TABLE `time_slot_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_slot` (`start_time`,`end_time`);

--
-- Index pour la table `user_session_tb`
--
ALTER TABLE `user_session_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `user_tb`
--
ALTER TABLE `user_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Index pour la table `year_tb`
--
ALTER TABLE `year_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `year` (`year`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `archive_lettres`
--
ALTER TABLE `archive_lettres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `attendance_tb`
--
ALTER TABLE `attendance_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `books_tb`
--
ALTER TABLE `books_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `borrow_tb`
--
ALTER TABLE `borrow_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `casier_disciplinaire`
--
ALTER TABLE `casier_disciplinaire`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT pour la table `chat_groups_tb`
--
ALTER TABLE `chat_groups_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT pour la table `chat_group_messages_tb`
--
ALTER TABLE `chat_group_messages_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `chat_messages_tb`
--
ALTER TABLE `chat_messages_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `class_tb`
--
ALTER TABLE `class_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93;

--
-- AUTO_INCREMENT pour la table `conduct_tb`
--
ALTER TABLE `conduct_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `course_tb`
--
ALTER TABLE `course_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT pour la table `election_candidates_tb`
--
ALTER TABLE `election_candidates_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `election_sessions_tb`
--
ALTER TABLE `election_sessions_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `election_votes_tb`
--
ALTER TABLE `election_votes_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `events_tb`
--
ALTER TABLE `events_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `expense_motifs_tb`
--
ALTER TABLE `expense_motifs_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT pour la table `expense_tb`
--
ALTER TABLE `expense_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `grade_tb`
--
ALTER TABLE `grade_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT pour la table `notifications_tb`
--
ALTER TABLE `notifications_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `option_tb`
--
ALTER TABLE `option_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT pour la table `payment_motifs_tb`
--
ALTER TABLE `payment_motifs_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT pour la table `payment_tb`
--
ALTER TABLE `payment_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=525;

--
-- AUTO_INCREMENT pour la table `repechage_tb`
--
ALTER TABLE `repechage_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `rfid_cards_tb`
--
ALTER TABLE `rfid_cards_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `schedule_tb`
--
ALTER TABLE `schedule_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT pour la table `school_fees_tb`
--
ALTER TABLE `school_fees_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=113;

--
-- AUTO_INCREMENT pour la table `student_enrollment_tb`
--
ALTER TABLE `student_enrollment_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=958;

--
-- AUTO_INCREMENT pour la table `student_tb`
--
ALTER TABLE `student_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=972;

--
-- AUTO_INCREMENT pour la table `teacher_tb`
--
ALTER TABLE `teacher_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `time_slot_tb`
--
ALTER TABLE `time_slot_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `user_session_tb`
--
ALTER TABLE `user_session_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=183;

--
-- AUTO_INCREMENT pour la table `user_tb`
--
ALTER TABLE `user_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT pour la table `year_tb`
--
ALTER TABLE `year_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `archive_lettres`
--
ALTER TABLE `archive_lettres`
  ADD CONSTRAINT `fk_archive_lettres_user` FOREIGN KEY (`created_by`) REFERENCES `user_tb` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Contraintes pour la table `attendance_tb`
--
ALTER TABLE `attendance_tb`
  ADD CONSTRAINT `fk_attendance_student` FOREIGN KEY (`student_id`) REFERENCES `student_tb` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `borrow_tb`
--
ALTER TABLE `borrow_tb`
  ADD CONSTRAINT `fk_borrow_book` FOREIGN KEY (`book_id`) REFERENCES `books_tb` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_borrow_student` FOREIGN KEY (`student_id`) REFERENCES `student_tb` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `casier_disciplinaire`
--
ALTER TABLE `casier_disciplinaire`
  ADD CONSTRAINT `fk_casier_classe` FOREIGN KEY (`classe_id`) REFERENCES `class_tb` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_casier_eleve` FOREIGN KEY (`eleve_id`) REFERENCES `student_tb` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_casier_user` FOREIGN KEY (`created_by`) REFERENCES `user_tb` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Contraintes pour la table `chat_groups_tb`
--
ALTER TABLE `chat_groups_tb`
  ADD CONSTRAINT `chat_groups_tb_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `user_tb` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `chat_group_members_tb`
--
ALTER TABLE `chat_group_members_tb`
  ADD CONSTRAINT `chat_group_members_tb_ibfk_1` FOREIGN KEY (`group_id`) REFERENCES `chat_groups_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chat_group_members_tb_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user_tb` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `chat_group_messages_tb`
--
ALTER TABLE `chat_group_messages_tb`
  ADD CONSTRAINT `chat_group_messages_tb_ibfk_1` FOREIGN KEY (`group_id`) REFERENCES `chat_groups_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chat_group_messages_tb_ibfk_2` FOREIGN KEY (`sender_id`) REFERENCES `user_tb` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `chat_group_reads_tb`
--
ALTER TABLE `chat_group_reads_tb`
  ADD CONSTRAINT `chat_group_reads_tb_ibfk_1` FOREIGN KEY (`group_id`) REFERENCES `chat_groups_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chat_group_reads_tb_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user_tb` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `chat_messages_tb`
--
ALTER TABLE `chat_messages_tb`
  ADD CONSTRAINT `chat_messages_tb_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `user_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chat_messages_tb_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `user_tb` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `class_tb`
--
ALTER TABLE `class_tb`
  ADD CONSTRAINT `class_tb_ibfk_1` FOREIGN KEY (`option_id`) REFERENCES `option_tb` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `class_tb_ibfk_2` FOREIGN KEY (`year_id`) REFERENCES `year_tb` (`id`);

--
-- Contraintes pour la table `conduct_tb`
--
ALTER TABLE `conduct_tb`
  ADD CONSTRAINT `conduct_tb_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `student_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `conduct_tb_ibfk_2` FOREIGN KEY (`year_id`) REFERENCES `year_tb` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `course_tb`
--
ALTER TABLE `course_tb`
  ADD CONSTRAINT `course_tb_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `class_tb` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `election_candidates_tb`
--
ALTER TABLE `election_candidates_tb`
  ADD CONSTRAINT `election_candidates_tb_ibfk_1` FOREIGN KEY (`year_id`) REFERENCES `year_tb` (`id`),
  ADD CONSTRAINT `election_candidates_tb_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `student_tb` (`id`),
  ADD CONSTRAINT `election_candidates_tb_ibfk_3` FOREIGN KEY (`class_id`) REFERENCES `class_tb` (`id`);

--
-- Contraintes pour la table `election_sessions_tb`
--
ALTER TABLE `election_sessions_tb`
  ADD CONSTRAINT `election_sessions_tb_ibfk_1` FOREIGN KEY (`year_id`) REFERENCES `year_tb` (`id`);

--
-- Contraintes pour la table `election_votes_tb`
--
ALTER TABLE `election_votes_tb`
  ADD CONSTRAINT `election_votes_tb_ibfk_1` FOREIGN KEY (`year_id`) REFERENCES `year_tb` (`id`),
  ADD CONSTRAINT `election_votes_tb_ibfk_2` FOREIGN KEY (`voter_id`) REFERENCES `student_tb` (`id`),
  ADD CONSTRAINT `election_votes_tb_ibfk_3` FOREIGN KEY (`candidate_id`) REFERENCES `election_candidates_tb` (`id`);

--
-- Contraintes pour la table `events_tb`
--
ALTER TABLE `events_tb`
  ADD CONSTRAINT `events_tb_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `user_tb` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `expense_tb`
--
ALTER TABLE `expense_tb`
  ADD CONSTRAINT `expense_tb_ibfk_1` FOREIGN KEY (`fees_id`) REFERENCES `payment_motifs_tb` (`id`),
  ADD CONSTRAINT `expense_tb_ibfk_2` FOREIGN KEY (`motif_id`) REFERENCES `expense_motifs_tb` (`id`),
  ADD CONSTRAINT `expense_tb_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `user_tb` (`id`),
  ADD CONSTRAINT `fk_expense_year` FOREIGN KEY (`year_id`) REFERENCES `year_tb` (`id`);

--
-- Contraintes pour la table `grade_tb`
--
ALTER TABLE `grade_tb`
  ADD CONSTRAINT `grade_tb_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `student_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `grade_tb_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `course_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `grade_tb_ibfk_3` FOREIGN KEY (`year_id`) REFERENCES `year_tb` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `notifications_tb`
--
ALTER TABLE `notifications_tb`
  ADD CONSTRAINT `notifications_tb_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notifications_tb_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `events_tb` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `payment_tb`
--
ALTER TABLE `payment_tb`
  ADD CONSTRAINT `payment_tb_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `student_tb` (`id`),
  ADD CONSTRAINT `payment_tb_ibfk_2` FOREIGN KEY (`fees_id`) REFERENCES `school_fees_tb` (`id`),
  ADD CONSTRAINT `payment_tb_ibfk_3` FOREIGN KEY (`cashier_id`) REFERENCES `user_tb` (`id`);

--
-- Contraintes pour la table `repechage_tb`
--
ALTER TABLE `repechage_tb`
  ADD CONSTRAINT `repechage_tb_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `student_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `repechage_tb_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `course_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `repechage_tb_ibfk_3` FOREIGN KEY (`year_id`) REFERENCES `year_tb` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `rfid_cards_tb`
--
ALTER TABLE `rfid_cards_tb`
  ADD CONSTRAINT `rfid_cards_tb_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `student_tb` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `schedule_tb`
--
ALTER TABLE `schedule_tb`
  ADD CONSTRAINT `schedule_tb_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `class_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `schedule_tb_ibfk_2` FOREIGN KEY (`teacher_id`) REFERENCES `teacher_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `schedule_tb_ibfk_3` FOREIGN KEY (`course_tb_id`) REFERENCES `course_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `schedule_tb_ibfk_4` FOREIGN KEY (`slot_id`) REFERENCES `time_slot_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `schedule_tb_ibfk_5` FOREIGN KEY (`year_id`) REFERENCES `year_tb` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `school_fees_tb`
--
ALTER TABLE `school_fees_tb`
  ADD CONSTRAINT `school_fees_tb_ibfk_1` FOREIGN KEY (`year_id`) REFERENCES `year_tb` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `school_fees_tb_ibfk_2` FOREIGN KEY (`motif_id`) REFERENCES `payment_motifs_tb` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `school_fees_tb_ibfk_3` FOREIGN KEY (`option_id`) REFERENCES `option_tb` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `school_fees_tb_ibfk_4` FOREIGN KEY (`class_id`) REFERENCES `class_tb` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Contraintes pour la table `student_enrollment_tb`
--
ALTER TABLE `student_enrollment_tb`
  ADD CONSTRAINT `student_enrollment_tb_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `student_tb` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `student_enrollment_tb_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `class_tb` (`id`),
  ADD CONSTRAINT `student_enrollment_tb_ibfk_3` FOREIGN KEY (`year_id`) REFERENCES `year_tb` (`id`);

--
-- Contraintes pour la table `teacher_tb`
--
ALTER TABLE `teacher_tb`
  ADD CONSTRAINT `teacher_tb_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_tb` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `user_session_tb`
--
ALTER TABLE `user_session_tb`
  ADD CONSTRAINT `user_session_tb_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_tb` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
