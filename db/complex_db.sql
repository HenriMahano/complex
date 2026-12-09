-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 20, 2026 at 05:53 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `complex_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `archive_lettres`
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

--
-- Dumping data for table `archive_lettres`
--

INSERT INTO `archive_lettres` (`id`, `reference`, `type`, `expediteur`, `destinataire`, `objet`, `date_lettre`, `date_reception`, `date_depart`, `statut`, `priorite`, `fichier`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES
(6, '20260002', 'Départ', 'Direction', 'Chef de pool', 'Demande de soutenance', '2026-07-14', '2026-07-17', NULL, 'Archivé', 'Normale', 'lettre_20260717_104450_6a59eb8287850.pdf', 'Lettre recu bien', 1, '2026-07-17 10:20:22', '2026-07-17 10:44:50');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_tb`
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
-- Table structure for table `books_tb`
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
-- Table structure for table `borrow_tb`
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
-- Table structure for table `casier_disciplinaire`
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
-- Table structure for table `chat_groups_tb`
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
-- Table structure for table `chat_group_members_tb`
--

CREATE TABLE `chat_group_members_tb` (
  `group_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `joined_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chat_group_messages_tb`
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
-- Table structure for table `chat_group_reads_tb`
--

CREATE TABLE `chat_group_reads_tb` (
  `group_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `last_read` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chat_messages_tb`
--

CREATE TABLE `chat_messages_tb` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `class_tb`
--

CREATE TABLE `class_tb` (
  `id` int(11) NOT NULL,
  `class` varchar(50) NOT NULL,
  `option_id` int(11) NOT NULL,
  `year_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `class_tb`
--

INSERT INTO `class_tb` (`id`, `class`, `option_id`, `year_id`, `created_at`) VALUES
(19, '7ème/A', 8, 23, '2026-06-09 08:56:34'),
(20, '8ème/A', 8, 23, '2026-06-09 08:56:46'),
(21, '1ère/A', 9, 23, '2026-06-09 08:56:59'),
(22, '2ème/A', 9, 23, '2026-06-09 08:57:09'),
(23, '1ère/A', 10, 23, '2026-06-09 08:57:23'),
(24, '2ème/A', 10, 23, '2026-06-09 08:57:34');

-- --------------------------------------------------------

--
-- Table structure for table `conduct_tb`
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
-- Dumping data for table `conduct_tb`
--

INSERT INTO `conduct_tb` (`id`, `student_id`, `year_id`, `sem`, `application`, `conduite`) VALUES
(1, 19, 23, 1, '', 'B'),
(2, 19, 23, 2, '', ''),
(3, 19, 23, 3, '', ''),
(4, 19, 23, 4, '', '');

-- --------------------------------------------------------

--
-- Table structure for table `course_tb`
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

-- --------------------------------------------------------

--
-- Table structure for table `election_candidates_tb`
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

--
-- Dumping data for table `election_candidates_tb`
--

INSERT INTO `election_candidates_tb` (`id`, `year_id`, `student_id`, `post`, `class_id`, `photo`, `slogan`, `created_at`) VALUES
(1, 23, 12, 'commandant', NULL, 'depositphotos_82263538-stock-photo-passport-picture-of-a-modern.jpg', 'Tous allons devant Tous pour UN', '2026-06-25 10:36:51'),
(2, 23, 14, 'commandant', NULL, 'Photo (10).jpg', 'Recreons le monde scolaire nouveau', '2026-06-25 10:37:30'),
(3, 23, 16, 'chef_classe', 21, 'Photo (4).jpg', 'Oui ensemble nous pouvons', '2026-06-25 10:38:07'),
(4, 23, 19, 'commandant', NULL, 'Photo (8).jpg', 'Tous ensemble', '2026-06-29 16:53:32'),
(5, 23, 14, 'chef_classe', 23, 'Photo (10).jpg', 'Je vais tout changer', '2026-07-01 10:04:53');

-- --------------------------------------------------------

--
-- Table structure for table `election_sessions_tb`
--

CREATE TABLE `election_sessions_tb` (
  `id` int(11) NOT NULL,
  `year_id` int(11) NOT NULL,
  `is_open` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `election_sessions_tb`
--

INSERT INTO `election_sessions_tb` (`id`, `year_id`, `is_open`, `created_at`) VALUES
(1, 23, 0, '2026-06-25 10:38:42');

-- --------------------------------------------------------

--
-- Table structure for table `election_votes_tb`
--

CREATE TABLE `election_votes_tb` (
  `id` int(11) NOT NULL,
  `year_id` int(11) NOT NULL,
  `voter_id` int(11) NOT NULL,
  `candidate_id` int(11) NOT NULL,
  `post` enum('chef_classe','commandant') NOT NULL,
  `voted_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `election_votes_tb`
--

INSERT INTO `election_votes_tb` (`id`, `year_id`, `voter_id`, `candidate_id`, `post`, `voted_at`) VALUES
(1, 23, 12, 2, 'commandant', '2026-07-03 21:17:41');

-- --------------------------------------------------------

--
-- Table structure for table `events_tb`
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
-- Table structure for table `expense_motifs_tb`
--

CREATE TABLE `expense_motifs_tb` (
  `id` int(11) NOT NULL,
  `motif` varchar(255) NOT NULL,
  `is_active` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expense_tb`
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
-- Table structure for table `grade_tb`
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
-- Table structure for table `notifications_tb`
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
-- Table structure for table `option_tb`
--

CREATE TABLE `option_tb` (
  `id` int(11) NOT NULL,
  `options` varchar(50) NOT NULL,
  `code` varchar(10) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `option_tb`
--

INSERT INTO `option_tb` (`id`, `options`, `code`, `is_active`, `created_at`) VALUES
(8, 'CTEB', '101', 1, '2026-06-09 08:55:19'),
(9, 'CG', '1010', 1, '2026-06-09 08:55:54'),
(10, 'Science', '1012', 1, '2026-06-09 08:56:17');

-- --------------------------------------------------------

--
-- Table structure for table `payment_motifs_tb`
--

CREATE TABLE `payment_motifs_tb` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_motifs_tb`
--

INSERT INTO `payment_motifs_tb` (`id`, `name`, `description`, `is_active`, `created_at`) VALUES
(11, 'Minervals', 'Frais scolaires', 1, '2026-06-09 10:07:21'),
(12, 'Frais de fonctionnement', 'Frais de fonctionnement', 1, '2026-06-09 10:07:41'),
(13, 'Frais Techniques', 'Frais connexes pour tout le monde', 1, '2026-06-09 10:08:28'),
(14, 'Frais de bulletin', 'Frais achat bulletin pour tout le monde', 1, '2026-06-09 10:09:13'),
(15, 'Frais de sonas', 'Assurance scolaire', 1, '2026-06-19 07:19:45');

-- --------------------------------------------------------

--
-- Table structure for table `payment_tb`
--

CREATE TABLE `payment_tb` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `fees_id` int(11) NOT NULL,
  `cashier_id` int(11) NOT NULL,
  `p_amount` decimal(10,2) NOT NULL,
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `reference` varchar(20) DEFAULT NULL,
  `year_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_tb`
--

INSERT INTO `payment_tb` (`id`, `student_id`, `fees_id`, `cashier_id`, `p_amount`, `payment_date`, `reference`, `year_id`) VALUES
(3, 12, 29, 1, 4.00, '2026-06-09 10:16:02', 'PAY-20260609-28E7E5', 23),
(4, 15, 24, 1, 45.00, '2026-06-09 10:16:52', 'PAY-20260609-48D8CF', 23),
(5, 15, 27, 1, 1.00, '2026-06-09 10:16:52', 'PAY-20260609-48D8CF', 23),
(6, 15, 30, 1, 4.00, '2026-06-09 10:16:52', 'PAY-20260609-48D8CF', 23),
(7, 14, 25, 1, 70.00, '2026-06-09 10:17:29', 'PAY-20260609-937A26', 23),
(8, 14, 28, 1, 1.00, '2026-06-09 10:17:29', 'PAY-20260609-937A26', 23),
(9, 14, 31, 1, 4.00, '2026-06-09 10:17:29', 'PAY-20260609-937A26', 23),
(10, 16, 24, 1, 200.00, '2026-06-09 10:18:31', 'PAY-20260609-7AD120', 23),
(11, 16, 27, 1, 1.00, '2026-06-09 10:18:31', 'PAY-20260609-7AD120', 23),
(12, 16, 30, 1, 4.00, '2026-06-09 10:18:31', 'PAY-20260609-7AD120', 23),
(13, 14, 25, 1, 25.50, '2026-06-10 08:22:59', 'PAY-20260610-360145', 23),
(14, 17, 23, 1, 45.00, '2026-06-10 11:35:36', 'PAY-20260610-81273D', 23),
(15, 17, 26, 1, 1.00, '2026-06-10 11:35:36', 'PAY-20260610-81273D', 23),
(16, 12, 23, 1, 10.00, '2026-06-11 12:30:20', 'PAY-20260611-C2FAB0', 23),
(17, 12, 23, 1, 105.00, '2026-06-12 06:30:08', 'PAY-20260612-0ED88E', 23),
(18, 12, 26, 1, 1.00, '2026-06-12 06:30:08', 'PAY-20260612-0ED88E', 23),
(19, 19, 25, 1, 26.00, '2026-06-14 09:08:02', 'PAY-20260614-224F74', 23),
(20, 19, 31, 1, 4.00, '2026-06-14 09:08:02', 'PAY-20260614-224F74', 23),
(21, 14, 25, 1, 64.49, '2026-06-16 16:30:53', 'PAY-20260616-DB6884', 23),
(22, 14, 25, 1, 20.00, '2026-06-17 12:05:01', 'PAY-20260617-D35D65', 23),
(23, 14, 25, 1, 5.00, '2026-06-17 12:06:37', 'PAY-20260617-D03E71', 23),
(24, 15, 24, 1, 40.00, '2026-06-17 12:08:06', 'PAY-20260617-69D3DA', 23),
(25, 15, 24, 1, 10.00, '2026-06-17 12:08:27', 'PAY-20260617-BBB8FE', 23),
(26, 15, 24, 1, 5.00, '2026-06-17 12:10:32', 'PAY-20260617-82F534', 23),
(27, 15, 24, 1, 2.00, '2026-06-17 12:32:08', 'PAY-20260617-80BCBB', 23),
(28, 12, 23, 1, 95.00, '2026-06-17 12:33:23', 'PAY-20260617-38CF3E', 23),
(29, 15, 24, 1, 20.00, '2026-06-17 12:43:16', 'PAY-20260617-4E229F', 23),
(30, 15, 24, 1, 24.00, '2026-06-17 12:56:41', 'PAY-20260617-92F6B4', 23),
(31, 14, 25, 1, 10.00, '2026-06-24 06:42:27', 'PAY-20260624-3D9D7A', 23),
(32, 15, 24, 1, 9.50, '2026-07-01 13:40:10', 'PAY-20260701-AB1E23', 23),
(33, 15, 33, 1, 0.50, '2026-07-01 13:40:10', 'PAY-20260701-AB1E23', 23),
(34, 19, 25, 1, 2.00, '2026-07-03 19:20:06', 'PAY-20260703-601595', 23),
(35, 12, 32, 1, 1.00, '2026-07-17 14:29:41', 'PAY-20260717-51D8B5', 23);

-- --------------------------------------------------------

--
-- Table structure for table `repechage_tb`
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
-- Table structure for table `rfid_cards_tb`
--

CREATE TABLE `rfid_cards_tb` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `rfid` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rfid_cards_tb`
--

INSERT INTO `rfid_cards_tb` (`id`, `student_id`, `rfid`, `created_at`) VALUES
(1, 12, '123456', '2026-06-14 06:26:47'),
(2, 14, 'aaaabbb2', '2026-06-14 06:27:52');

-- --------------------------------------------------------

--
-- Table structure for table `schedule_tb`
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
-- Table structure for table `school_fees_tb`
--

CREATE TABLE `school_fees_tb` (
  `id` int(11) NOT NULL,
  `year_id` int(11) NOT NULL,
  `motif_id` int(11) NOT NULL,
  `option_id` int(11) DEFAULT NULL,
  `class_id` int(11) DEFAULT NULL,
  `is_active` tinyint(4) DEFAULT 1,
  `amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `school_fees_tb`
--

INSERT INTO `school_fees_tb` (`id`, `year_id`, `motif_id`, `option_id`, `class_id`, `is_active`, `amount`, `created_at`) VALUES
(23, 23, 11, 8, NULL, 1, 210.00, '2026-06-09 10:09:43'),
(24, 23, 11, 9, NULL, 1, 250.00, '2026-06-09 10:10:00'),
(25, 23, 11, 10, NULL, 1, 260.00, '2026-06-09 10:10:14'),
(26, 23, 14, 8, NULL, 1, 2.00, '2026-06-09 10:10:43'),
(27, 23, 14, 9, NULL, 1, 1.00, '2026-06-09 10:10:54'),
(28, 23, 14, 10, NULL, 1, 1.00, '2026-06-09 10:11:05'),
(29, 23, 12, 8, NULL, 1, 4.00, '2026-06-09 10:11:25'),
(30, 23, 12, 9, NULL, 1, 4.00, '2026-06-09 10:11:36'),
(31, 23, 12, 10, NULL, 1, 4.00, '2026-06-09 10:11:46'),
(32, 23, 15, 8, NULL, 1, 1.00, '2026-06-19 07:22:48'),
(33, 23, 15, 9, NULL, 1, 1.00, '2026-06-19 07:22:48'),
(34, 23, 15, 10, NULL, 1, 1.00, '2026-06-19 07:22:48');

-- --------------------------------------------------------

--
-- Table structure for table `student_enrollment_tb`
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

-- --------------------------------------------------------

--
-- Table structure for table `student_tb`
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
-- Dumping data for table `student_tb`
--

INSERT INTO `student_tb` (`id`, `matricule`, `fname`, `lname`, `sname`, `pob`, `dob`, `sex`, `phone`, `image`, `admission_year`, `created_at`, `father`, `fatherprofession`, `mother`, `motherprofession`, `address`, `provschool`) VALUES
(12, '20260001', 'KAHINDO', 'AKILIMALI', 'Germaine', 'GOMA', '15/05/2015', 'F', '0898962782', 'depositphotos_82263538-stock-photo-passport-picture-of-a-modern.jpg', 2026, '2026-06-09 11:43:53', 'Kambale Albert', 'Journaliste', 'Aline Syami', 'Humanitaire', 'Goma, Q. Majengo, Av Tueshimiane 68B', 'CS Children Voice'),
(14, '20260002', 'MUHINDO', 'KAVULA', 'Leandre', 'Goma', '17/04/2001', 'M', '0993748999', 'Photo (10).jpg', 2026, '2026-06-09 11:49:49', NULL, NULL, NULL, NULL, NULL, NULL),
(15, '20260003', 'KIBANGALA', 'KITEMBO', 'Marck', 'Kindu', '15/04/1998', 'M', '+243999314118', 'Photo (11).jpg', 2026, '2026-06-09 11:55:15', NULL, NULL, NULL, NULL, NULL, NULL),
(16, '20260004', 'LUANDA', 'MYATSI', 'Pelagie', 'Kiwanja', '06/10/2004', 'F', '+243999314117', 'Photo (4).jpg', 2026, '2026-06-09 12:02:08', NULL, NULL, NULL, NULL, NULL, NULL),
(17, '20260005', 'KATO', 'KATONDOLO', 'Leon', 'Rwanguba', '11/06/2002', 'M', '0993748999', 'Photo (7).jpg', 2026, '2026-06-09 12:03:30', 'Rwimo Kato', 'Commerçant', 'Alice Marta', 'Enseignante', 'Goma, Q. Les Volcans, Av Mbanga 12', 'EP Karisimbi'),
(18, '20260006', 'MUHINDO', 'KITENDE', 'Eloise', 'BUTEMBO', '11/06/2000', 'M', '+243999314119', 'Photo (5)_1.jpg', 2026, '2026-06-12 16:16:58', 'Kaposo Katende', 'Ingenieur', 'Kahindo Alice', 'Logisticienne', 'Goma, Q. Virunga, Av De la lave 69', 'Institut Zanner'),
(19, '202627007', 'MUMBERE', 'WASIVINYWA', 'Reagan', 'RWINDI', '16/06/2000', 'M', '+243990717778', 'Photo (8).jpg', 2026, '2026-06-12 16:22:35', 'Wasivinywa', 'Ingenieur', 'Antony', 'Syndicaliste', 'Goma, Q. Virunga, Av De la lave 74', 'Institut Majengo');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_tb`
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
-- Table structure for table `time_slot_tb`
--

CREATE TABLE `time_slot_tb` (
  `id` int(11) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `label` varchar(30) DEFAULT NULL,
  `ordre` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `time_slot_tb`
--

INSERT INTO `time_slot_tb` (`id`, `start_time`, `end_time`, `label`, `ordre`) VALUES
(1, '07:30:00', '08:20:00', '1ère heure', 1),
(2, '08:20:00', '09:10:00', '2ème heure', 2),
(3, '09:10:00', '10:00:00', '3ème heure', 3),
(4, '10:00:00', '10:30:00', 'Récréation', 4),
(5, '10:30:00', '11:20:00', '4ème heure', 5),
(6, '11:20:00', '12:10:00', '5ème heure', 6),
(7, '12:10:00', '13:00:00', '6ème heure', 7),
(8, '13:00:00', '13:50:00', '7ème heure', 8);

-- --------------------------------------------------------

--
-- Table structure for table `user_session_tb`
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
-- Dumping data for table `user_session_tb`
--

INSERT INTO `user_session_tb` (`id`, `user_id`, `login_time`, `logout_time`, `ip_address`, `last_activity`) VALUES
(1, 4, '2026-07-18 08:12:52', '2026-07-18 08:24:13', '::1', '2026-07-18 08:13:03'),
(2, 1, '2026-07-18 11:19:06', '2026-07-18 13:00:38', '::1', '2026-07-18 11:19:12'),
(3, 4, '2026-07-18 13:00:44', '2026-07-18 14:47:06', '::1', '2026-07-18 13:00:50'),
(4, 4, '2026-07-18 14:47:06', '2026-07-18 16:43:21', '::1', '2026-07-18 15:12:22'),
(5, 3, '2026-07-18 15:13:43', '2026-07-18 16:02:02', '::1', '2026-07-18 15:19:01'),
(6, 3, '2026-07-18 16:04:17', '2026-07-18 16:43:18', '::1', '2026-07-18 16:43:08'),
(7, 4, '2026-07-18 16:43:21', '2026-07-19 12:49:53', '::1', '2026-07-18 16:58:16'),
(8, 4, '2026-07-19 12:49:53', '2026-07-19 14:11:01', '::1', '2026-07-19 12:51:43'),
(9, 4, '2026-07-19 14:11:01', '2026-07-19 14:17:03', '192.168.10.2', '2026-07-19 14:16:53'),
(10, 4, '2026-07-19 14:22:33', '2026-07-19 14:23:03', '192.168.10.2', '2026-07-19 14:22:39'),
(11, 1, '2026-07-19 14:23:27', NULL, '192.168.10.2', '2026-07-19 14:26:55'),
(12, 3, '2026-07-20 13:49:38', '2026-07-20 14:23:36', '127.0.0.1', '2026-07-20 14:22:56'),
(13, 4, '2026-07-20 14:23:40', '2026-07-20 14:24:30', '127.0.0.1', '2026-07-20 14:24:23'),
(14, 2, '2026-07-20 14:24:34', '2026-07-20 14:46:42', '127.0.0.1', '2026-07-20 14:24:54'),
(15, 3, '2026-07-20 14:46:46', '2026-07-20 16:22:48', '127.0.0.1', '2026-07-20 14:46:52'),
(16, 2, '2026-07-20 16:23:40', '2026-07-20 16:24:02', '127.0.0.1', '2026-07-20 16:23:57'),
(17, 4, '2026-07-20 16:24:06', '2026-07-20 16:42:26', '127.0.0.1', '2026-07-20 16:42:21');

-- --------------------------------------------------------

--
-- Table structure for table `user_tb`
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
-- Dumping data for table `user_tb`
--

INSERT INTO `user_tb` (`id`, `username`, `user_fname`, `user_lname`, `user_sname`, `fonction`, `pwd`, `phone`, `image`, `active`, `created_at`, `force_password_change`) VALUES
(1, 'Mbalezi', 'Matata', 'Balezi', 'Jean', 'Comptable', '$2y$10$28M0KGkYMYv67bXY8SbE2OTTlHzeTnU1lNQiU.ccli2cA4/Gu/TM2', '0999314117', 'images.jfif', 1, '2026-03-07 12:02:51', 1),
(2, 'Rwasiv', 'Mumbere', 'Wasiv', 'Reagan', 'Admin', '$2y$10$28M0KGkYMYv67bXY8SbE2OTTlHzeTnU1lNQiU.ccli2cA4/Gu/TM2', '0999314117', '69b10cfac570c.jpg', 1, '2026-03-11 06:34:34', 1),
(3, 'Abuta', 'Kasereka', 'Butasoswa', 'Alfred', 'DD', '$2y$10$Aol4/XWCKLRPgDP55HbwoeTUpjU3ZCx70jRnOtFGZnRdgCrgdHtKe', '0990717778', '69b574a585c02.PNG', 1, '2026-03-14 14:45:57', 1),
(4, 'PDE', 'Prefet', 'Des etudes', 'Respo', 'Prefet', '$2y$10$txRPJqYba8MtaZBSUHC41uzLqg.MmbFtA1NSZPAs1mGky.aeyyu3m', '0898962782', '69bc16988eae6.jpg', 1, '2026-03-19 15:30:32', 0),
(5, 'DESETUDES', 'Directeur', 'Des etudes', 'Director', 'DE', '$2y$10$QQZS.AaoAG9LXTg9g.GHf.NSuwM2WXTveVtgaCRH9oqGu.1/g7ZWS', '0990717778', '69bc16e614028.png', 1, '2026-03-19 15:31:50', 1),
(6, 'biblio', 'Bibli', 'Otheque', 'Vraiment', 'library', '$2y$10$Ru9/kawcDSMIXYs8p6i.Z.p8fZdXsr1K8eNer.DEHUlO2olKRTDv6', '0999314117', '69bfbaef6f957.jpeg', 1, '2026-03-22 09:48:31', 1),
(8, 'LukaElimu', 'Luka', 'Elimu', 'William', 'Cyber_IT', '$2y$10$Y0SiNmx/G2dAxsD.8EgWQu8IKQD.sGw.ScnDOIHmQrU60cfRPFHjC', '0993748999', '6a2953466e997.jpg', 1, '2026-06-10 12:06:30', 1),
(10, 'Voter1', 'Voter', 'Machine', 'Vote1', 'Voter', '$2y$10$9C12JYsYZ8Rl19MX8ZzVJuc7xXcEphP4a3kAdAp.PqS6t44AIW1u.', '00000000000000', '', 1, '2026-06-27 08:18:35', 1),
(11, 'Voter2', 'Voter', 'Machine2', 'Vote2', 'Voter', '$2y$10$eiIaNc11q29n8aRyiifZKu3uI6/vXEppiQppVtkwluagmjSwm3nZi', '000000000001', '', 1, '2026-06-27 08:19:16', 1),
(12, 'Ok', 'Any', 'Anita', 'Anny', 'Secretaire', '$2y$10$8pPJhVoC5j0d/v.NTS1yqul.IMoS52An5U6ujyZ/8QNQ.HKBVSiYe', '0222525225', '6a59e303483b0.jpeg', 1, '2026-07-17 08:08:35', 1);

-- --------------------------------------------------------

--
-- Table structure for table `year_tb`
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
-- Dumping data for table `year_tb`
--

INSERT INTO `year_tb` (`id`, `year`, `active`, `start_date`, `end_date`, `created_at`) VALUES
(23, '2025-2026', 1, '2025-09-01', '2026-07-02', '2026-06-09 10:43:34'),
(24, '2026-2027', 0, '2026-09-07', '2027-07-02', '2026-06-09 10:44:15'),
(25, '2027-2028', 0, '2027-09-06', '2028-07-02', '2026-06-09 12:24:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `archive_lettres`
--
ALTER TABLE `archive_lettres`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_reference` (`reference`),
  ADD KEY `idx_type` (`type`),
  ADD KEY `idx_date_lettre` (`date_lettre`),
  ADD KEY `idx_created_by` (`created_by`);

--
-- Indexes for table `attendance_tb`
--
ALTER TABLE `attendance_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_attendance` (`student_id`,`attendance_date`);

--
-- Indexes for table `books_tb`
--
ALTER TABLE `books_tb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `borrow_tb`
--
ALTER TABLE `borrow_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_borrow_student` (`student_id`),
  ADD KEY `fk_borrow_book` (`book_id`);

--
-- Indexes for table `casier_disciplinaire`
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
-- Indexes for table `chat_groups_tb`
--
ALTER TABLE `chat_groups_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `chat_group_members_tb`
--
ALTER TABLE `chat_group_members_tb`
  ADD PRIMARY KEY (`group_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `chat_group_messages_tb`
--
ALTER TABLE `chat_group_messages_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `idx_group` (`group_id`,`created_at`);

--
-- Indexes for table `chat_group_reads_tb`
--
ALTER TABLE `chat_group_reads_tb`
  ADD PRIMARY KEY (`group_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `chat_messages_tb`
--
ALTER TABLE `chat_messages_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_conv` (`sender_id`,`receiver_id`),
  ADD KEY `idx_read` (`receiver_id`,`is_read`),
  ADD KEY `idx_receiver_read` (`receiver_id`,`is_read`),
  ADD KEY `idx_private` (`sender_id`,`receiver_id`,`id`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `class_tb`
--
ALTER TABLE `class_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `option_id` (`option_id`),
  ADD KEY `year_id` (`year_id`);

--
-- Indexes for table `conduct_tb`
--
ALTER TABLE `conduct_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_conduct` (`student_id`,`year_id`,`sem`),
  ADD KEY `year_id` (`year_id`);

--
-- Indexes for table `course_tb`
--
ALTER TABLE `course_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class_id` (`class_id`);

--
-- Indexes for table `election_candidates_tb`
--
ALTER TABLE `election_candidates_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_candidate` (`year_id`,`student_id`,`post`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `class_id` (`class_id`);

--
-- Indexes for table `election_sessions_tb`
--
ALTER TABLE `election_sessions_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `year_id` (`year_id`);

--
-- Indexes for table `election_votes_tb`
--
ALTER TABLE `election_votes_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_vote` (`year_id`,`voter_id`,`post`),
  ADD KEY `voter_id` (`voter_id`),
  ADD KEY `candidate_id` (`candidate_id`);

--
-- Indexes for table `events_tb`
--
ALTER TABLE `events_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `expense_motifs_tb`
--
ALTER TABLE `expense_motifs_tb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expense_tb`
--
ALTER TABLE `expense_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `motif_id` (`motif_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `expense_tb_ibfk_1` (`fees_id`),
  ADD KEY `fk_expense_year` (`year_id`);

--
-- Indexes for table `grade_tb`
--
ALTER TABLE `grade_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_grade` (`student_id`,`course_id`,`year_id`,`type`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `year_id` (`year_id`);

--
-- Indexes for table `notifications_tb`
--
ALTER TABLE `notifications_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `option_tb`
--
ALTER TABLE `option_tb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment_motifs_tb`
--
ALTER TABLE `payment_motifs_tb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment_tb`
--
ALTER TABLE `payment_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `fees_id` (`fees_id`),
  ADD KEY `cashier_id` (`cashier_id`);

--
-- Indexes for table `repechage_tb`
--
ALTER TABLE `repechage_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_rep` (`student_id`,`course_id`,`year_id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `year_id` (`year_id`);

--
-- Indexes for table `rfid_cards_tb`
--
ALTER TABLE `rfid_cards_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`),
  ADD UNIQUE KEY `uid` (`rfid`);

--
-- Indexes for table `schedule_tb`
--
ALTER TABLE `schedule_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_class_slot` (`class_id`,`day`,`slot_id`,`year_id`),
  ADD UNIQUE KEY `unique_teacher_slot` (`teacher_id`,`day`,`slot_id`,`year_id`),
  ADD KEY `course_tb_id` (`course_tb_id`),
  ADD KEY `slot_id` (`slot_id`),
  ADD KEY `year_id` (`year_id`);

--
-- Indexes for table `school_fees_tb`
--
ALTER TABLE `school_fees_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_fees` (`year_id`,`motif_id`,`option_id`,`class_id`),
  ADD KEY `motif_id` (`motif_id`),
  ADD KEY `option_id` (`option_id`),
  ADD KEY `class_id` (`class_id`);

--
-- Indexes for table `student_enrollment_tb`
--
ALTER TABLE `student_enrollment_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_enrollment_tb_ibfk_2` (`class_id`),
  ADD KEY `year_id` (`year_id`),
  ADD KEY `student_enrollment_tb_ibfk_1` (`student_id`);

--
-- Indexes for table `student_tb`
--
ALTER TABLE `student_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `matricule` (`matricule`);

--
-- Indexes for table `teacher_tb`
--
ALTER TABLE `teacher_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_id` (`user_id`),
  ADD UNIQUE KEY `unique_name` (`name`),
  ADD UNIQUE KEY `unique_user_name` (`user_id`,`name`),
  ADD KEY `idx_active` (`active`);

--
-- Indexes for table `time_slot_tb`
--
ALTER TABLE `time_slot_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_slot` (`start_time`,`end_time`);

--
-- Indexes for table `user_session_tb`
--
ALTER TABLE `user_session_tb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `user_tb`
--
ALTER TABLE `user_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `year_tb`
--
ALTER TABLE `year_tb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `year` (`year`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `archive_lettres`
--
ALTER TABLE `archive_lettres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `attendance_tb`
--
ALTER TABLE `attendance_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `books_tb`
--
ALTER TABLE `books_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `borrow_tb`
--
ALTER TABLE `borrow_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `casier_disciplinaire`
--
ALTER TABLE `casier_disciplinaire`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `chat_groups_tb`
--
ALTER TABLE `chat_groups_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `chat_group_messages_tb`
--
ALTER TABLE `chat_group_messages_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `chat_messages_tb`
--
ALTER TABLE `chat_messages_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `class_tb`
--
ALTER TABLE `class_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `conduct_tb`
--
ALTER TABLE `conduct_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `course_tb`
--
ALTER TABLE `course_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `election_candidates_tb`
--
ALTER TABLE `election_candidates_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `election_sessions_tb`
--
ALTER TABLE `election_sessions_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `election_votes_tb`
--
ALTER TABLE `election_votes_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `events_tb`
--
ALTER TABLE `events_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `expense_motifs_tb`
--
ALTER TABLE `expense_motifs_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `expense_tb`
--
ALTER TABLE `expense_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `grade_tb`
--
ALTER TABLE `grade_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `notifications_tb`
--
ALTER TABLE `notifications_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `option_tb`
--
ALTER TABLE `option_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `payment_motifs_tb`
--
ALTER TABLE `payment_motifs_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `payment_tb`
--
ALTER TABLE `payment_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `repechage_tb`
--
ALTER TABLE `repechage_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rfid_cards_tb`
--
ALTER TABLE `rfid_cards_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `schedule_tb`
--
ALTER TABLE `schedule_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `school_fees_tb`
--
ALTER TABLE `school_fees_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `student_enrollment_tb`
--
ALTER TABLE `student_enrollment_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `student_tb`
--
ALTER TABLE `student_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `teacher_tb`
--
ALTER TABLE `teacher_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `time_slot_tb`
--
ALTER TABLE `time_slot_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user_session_tb`
--
ALTER TABLE `user_session_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `user_tb`
--
ALTER TABLE `user_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `year_tb`
--
ALTER TABLE `year_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `archive_lettres`
--
ALTER TABLE `archive_lettres`
  ADD CONSTRAINT `fk_archive_lettres_user` FOREIGN KEY (`created_by`) REFERENCES `user_tb` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `attendance_tb`
--
ALTER TABLE `attendance_tb`
  ADD CONSTRAINT `fk_attendance_student` FOREIGN KEY (`student_id`) REFERENCES `student_tb` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `borrow_tb`
--
ALTER TABLE `borrow_tb`
  ADD CONSTRAINT `fk_borrow_book` FOREIGN KEY (`book_id`) REFERENCES `books_tb` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_borrow_student` FOREIGN KEY (`student_id`) REFERENCES `student_tb` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `casier_disciplinaire`
--
ALTER TABLE `casier_disciplinaire`
  ADD CONSTRAINT `fk_casier_classe` FOREIGN KEY (`classe_id`) REFERENCES `class_tb` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_casier_eleve` FOREIGN KEY (`eleve_id`) REFERENCES `student_tb` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_casier_user` FOREIGN KEY (`created_by`) REFERENCES `user_tb` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `chat_groups_tb`
--
ALTER TABLE `chat_groups_tb`
  ADD CONSTRAINT `chat_groups_tb_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `user_tb` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `chat_group_members_tb`
--
ALTER TABLE `chat_group_members_tb`
  ADD CONSTRAINT `chat_group_members_tb_ibfk_1` FOREIGN KEY (`group_id`) REFERENCES `chat_groups_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chat_group_members_tb_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user_tb` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `chat_group_messages_tb`
--
ALTER TABLE `chat_group_messages_tb`
  ADD CONSTRAINT `chat_group_messages_tb_ibfk_1` FOREIGN KEY (`group_id`) REFERENCES `chat_groups_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chat_group_messages_tb_ibfk_2` FOREIGN KEY (`sender_id`) REFERENCES `user_tb` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `chat_group_reads_tb`
--
ALTER TABLE `chat_group_reads_tb`
  ADD CONSTRAINT `chat_group_reads_tb_ibfk_1` FOREIGN KEY (`group_id`) REFERENCES `chat_groups_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chat_group_reads_tb_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user_tb` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `chat_messages_tb`
--
ALTER TABLE `chat_messages_tb`
  ADD CONSTRAINT `chat_messages_tb_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `user_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chat_messages_tb_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `user_tb` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `class_tb`
--
ALTER TABLE `class_tb`
  ADD CONSTRAINT `class_tb_ibfk_1` FOREIGN KEY (`option_id`) REFERENCES `option_tb` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `class_tb_ibfk_2` FOREIGN KEY (`year_id`) REFERENCES `year_tb` (`id`);

--
-- Constraints for table `conduct_tb`
--
ALTER TABLE `conduct_tb`
  ADD CONSTRAINT `conduct_tb_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `student_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `conduct_tb_ibfk_2` FOREIGN KEY (`year_id`) REFERENCES `year_tb` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_tb`
--
ALTER TABLE `course_tb`
  ADD CONSTRAINT `course_tb_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `class_tb` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `election_candidates_tb`
--
ALTER TABLE `election_candidates_tb`
  ADD CONSTRAINT `election_candidates_tb_ibfk_1` FOREIGN KEY (`year_id`) REFERENCES `year_tb` (`id`),
  ADD CONSTRAINT `election_candidates_tb_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `student_tb` (`id`),
  ADD CONSTRAINT `election_candidates_tb_ibfk_3` FOREIGN KEY (`class_id`) REFERENCES `class_tb` (`id`);

--
-- Constraints for table `election_sessions_tb`
--
ALTER TABLE `election_sessions_tb`
  ADD CONSTRAINT `election_sessions_tb_ibfk_1` FOREIGN KEY (`year_id`) REFERENCES `year_tb` (`id`);

--
-- Constraints for table `election_votes_tb`
--
ALTER TABLE `election_votes_tb`
  ADD CONSTRAINT `election_votes_tb_ibfk_1` FOREIGN KEY (`year_id`) REFERENCES `year_tb` (`id`),
  ADD CONSTRAINT `election_votes_tb_ibfk_2` FOREIGN KEY (`voter_id`) REFERENCES `student_tb` (`id`),
  ADD CONSTRAINT `election_votes_tb_ibfk_3` FOREIGN KEY (`candidate_id`) REFERENCES `election_candidates_tb` (`id`);

--
-- Constraints for table `events_tb`
--
ALTER TABLE `events_tb`
  ADD CONSTRAINT `events_tb_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `user_tb` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `expense_tb`
--
ALTER TABLE `expense_tb`
  ADD CONSTRAINT `expense_tb_ibfk_1` FOREIGN KEY (`fees_id`) REFERENCES `payment_motifs_tb` (`id`),
  ADD CONSTRAINT `expense_tb_ibfk_2` FOREIGN KEY (`motif_id`) REFERENCES `expense_motifs_tb` (`id`),
  ADD CONSTRAINT `expense_tb_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `user_tb` (`id`),
  ADD CONSTRAINT `fk_expense_year` FOREIGN KEY (`year_id`) REFERENCES `year_tb` (`id`);

--
-- Constraints for table `grade_tb`
--
ALTER TABLE `grade_tb`
  ADD CONSTRAINT `grade_tb_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `student_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `grade_tb_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `course_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `grade_tb_ibfk_3` FOREIGN KEY (`year_id`) REFERENCES `year_tb` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications_tb`
--
ALTER TABLE `notifications_tb`
  ADD CONSTRAINT `notifications_tb_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notifications_tb_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `events_tb` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payment_tb`
--
ALTER TABLE `payment_tb`
  ADD CONSTRAINT `payment_tb_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `student_tb` (`id`),
  ADD CONSTRAINT `payment_tb_ibfk_2` FOREIGN KEY (`fees_id`) REFERENCES `school_fees_tb` (`id`),
  ADD CONSTRAINT `payment_tb_ibfk_3` FOREIGN KEY (`cashier_id`) REFERENCES `user_tb` (`id`);

--
-- Constraints for table `repechage_tb`
--
ALTER TABLE `repechage_tb`
  ADD CONSTRAINT `repechage_tb_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `student_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `repechage_tb_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `course_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `repechage_tb_ibfk_3` FOREIGN KEY (`year_id`) REFERENCES `year_tb` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rfid_cards_tb`
--
ALTER TABLE `rfid_cards_tb`
  ADD CONSTRAINT `rfid_cards_tb_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `student_tb` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `schedule_tb`
--
ALTER TABLE `schedule_tb`
  ADD CONSTRAINT `schedule_tb_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `class_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `schedule_tb_ibfk_2` FOREIGN KEY (`teacher_id`) REFERENCES `teacher_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `schedule_tb_ibfk_3` FOREIGN KEY (`course_tb_id`) REFERENCES `course_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `schedule_tb_ibfk_4` FOREIGN KEY (`slot_id`) REFERENCES `time_slot_tb` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `schedule_tb_ibfk_5` FOREIGN KEY (`year_id`) REFERENCES `year_tb` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `school_fees_tb`
--
ALTER TABLE `school_fees_tb`
  ADD CONSTRAINT `school_fees_tb_ibfk_1` FOREIGN KEY (`year_id`) REFERENCES `year_tb` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `school_fees_tb_ibfk_2` FOREIGN KEY (`motif_id`) REFERENCES `payment_motifs_tb` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `school_fees_tb_ibfk_3` FOREIGN KEY (`option_id`) REFERENCES `option_tb` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `school_fees_tb_ibfk_4` FOREIGN KEY (`class_id`) REFERENCES `class_tb` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `student_enrollment_tb`
--
ALTER TABLE `student_enrollment_tb`
  ADD CONSTRAINT `student_enrollment_tb_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `student_tb` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `student_enrollment_tb_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `class_tb` (`id`),
  ADD CONSTRAINT `student_enrollment_tb_ibfk_3` FOREIGN KEY (`year_id`) REFERENCES `year_tb` (`id`);

--
-- Constraints for table `teacher_tb`
--
ALTER TABLE `teacher_tb`
  ADD CONSTRAINT `teacher_tb_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_tb` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_session_tb`
--
ALTER TABLE `user_session_tb`
  ADD CONSTRAINT `user_session_tb_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_tb` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
