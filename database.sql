-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mar. 07 juil. 2026 à 11:51
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `parfumerie_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `motdepasse` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `admins`
--

INSERT INTO `admins` (`id`, `email`, `motdepasse`) VALUES
(1, 'admin@gmail.com', '123456');

-- --------------------------------------------------------

--
-- Structure de la table `commandes`
--

CREATE TABLE `commandes` (
  `id` int(11) NOT NULL,
  `nom_client` varchar(100) NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `ville` varchar(50) NOT NULL,
  `adresse` text NOT NULL,
  `parfum` varchar(100) NOT NULL,
  `date_commande` datetime NOT NULL,
  `taille` varchar(10) NOT NULL,
  `prix_total` varchar(20) NOT NULL,
  `cadeau` varchar(5) DEFAULT NULL,
  `message_cadeau` text DEFAULT NULL
  `refcommande` varchar(20) NOT NULL,
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `commandes`
--

INSERT INTO `commandes` (`id`, `nom_client`, `telephone`, `ville`, `adresse`, `parfum`, `date_commande`, `taille`, `prix_total`, `cadeau`, `message_cadeau`) VALUES
(1, 'yassine   olhaj', '0622668894', 'rabat', 'Avenue de France, Appt 5, etage 3', 'YSL Libre', '2026-06-23 23:25:40', '', '', '', ''),
(2, 'Ali marjane', '0622668833', 'rabat', 'Avenue Hassan 2', 'YSL Libre', '2026-06-23 23:40:31', '', '', '', ''),
(3, 'Ali lmki', '0622668833', 'rabat', 'Temara, Appt 5 ,etage 2', 'YSL Libre', '2026-06-24 10:28:24', '', '', '', ''),
(4, 'Ali lmki', '0622668833', 'rabat', 'Temara, Appt 5 ,etage 2', 'YSL Libre', '2026-06-24 10:28:24', '', '', '', ''),
(5, 'Yassine TLBI', '0622662378', 'rabat', 'nkjnijkojnjk', 'Bleu de Chanel', '2026-06-24 13:40:39', '100ml', '950 DH', 'Oui', 'Felicitation Bon courage'),
(6, 'sara mahdi', '0622663365', 'rabat', 'jknjknkjn', 'Gucci Flora', '2026-06-24 16:50:08', '100ml', '1800 DH', 'Non', ''),
(7, 'sanae', 'el kouri', 'temara', 'lkhljhmnnm', 'Dior Sauvage', '2026-06-26 12:24:34', '100ml', '720 DH', 'Oui', 'kljhjmnlmn'),
(8, 'sanae', 'el kouri', 'rabat', 'mnkjmjk', 'Bleu de Chanel', '2026-06-26 13:12:59', '', '', 'Non', ''),
(9, ',m', ',mn', ',mn', 'm,nn', 'Dior Sauvage', '2026-06-26 13:17:19', '', '', 'Non', ''),
(10, 'jfikd', 'ijdfoijfdio', 'jnnnnnfkn', 'njkvcijvi', 'Dior Sauvage', '2026-06-26 13:25:17', '50ml', '520 DH', 'Non', ''),
(11, 'nn', '0622668833', 'jkhnm', 'nkmj', 'Dior Sauvage', '2026-06-26 13:38:53', '50ml', '650 DH', 'Non', '');

-- --------------------------------------------------------

--
-- Structure de la table `parfums`
--

CREATE TABLE `parfums` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prix50` decimal(10,2) NOT NULL,
  `prix100` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `parfums`
--

INSERT INTO `parfums` (`id`, `nom`, `prix50`, `prix100`, `image`, `description`) VALUES
(3, 'Mon Guerlain', 1250.00, 1750.00, 'Capture d\'écran 2026-07-07 105004.png', 'Parfum élégant ');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `parfums`
--
ALTER TABLE `parfums`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `commandes`
--
ALTER TABLE `commandes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `parfums`
--
ALTER TABLE `parfums`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
