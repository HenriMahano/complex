-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 20, 2026 at 05:55 PM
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

--
-- Indexes for dumped tables
--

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
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `casier_disciplinaire`
--
ALTER TABLE `casier_disciplinaire`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `casier_disciplinaire`
--
ALTER TABLE `casier_disciplinaire`
  ADD CONSTRAINT `fk_casier_classe` FOREIGN KEY (`classe_id`) REFERENCES `class_tb` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_casier_eleve` FOREIGN KEY (`eleve_id`) REFERENCES `student_tb` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_casier_user` FOREIGN KEY (`created_by`) REFERENCES `user_tb` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
