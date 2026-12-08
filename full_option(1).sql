-- phpMyAdmin SQL Dump
-- version 5.2.1deb1+deb12u1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:3306
-- Généré le : ven. 03 avr. 2026 à 09:55
-- Version du serveur : 10.11.14-MariaDB-0+deb12u2
-- Version de PHP : 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `full_option`
--

-- --------------------------------------------------------

--
-- Structure de la table `CATEGORIE`
--

CREATE TABLE `CATEGORIE` (
  `categories_id` int(11) NOT NULL,
  `nom_categorie` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `CATEGORIE`
--

INSERT INTO `CATEGORIE` (`categories_id`, `nom_categorie`) VALUES
(1, 'Voiture'),
(2, 'Camion');

-- --------------------------------------------------------

--
-- Structure de la table `POST`
--

CREATE TABLE `POST` (
  `posts_id` int(11) NOT NULL,
  `nom_post` varchar(50) NOT NULL,
  `annee_post` int(11) NOT NULL,
  `kilometrage_post` int(11) NOT NULL,
  `energie_post` varchar(50) NOT NULL,
  `prix_post` int(11) NOT NULL,
  `users_id` int(11) NOT NULL,
  `categories_id` int(11) NOT NULL,
  `image_post` varchar(255) DEFAULT 'default.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `POST`
--

INSERT INTO `POST` (`posts_id`, `nom_post`, `annee_post`, `kilometrage_post`, `energie_post`, `prix_post`, `users_id`, `categories_id`, `image_post`) VALUES
(5, 'Citroen Jumper', 2010, 222500, 'Diesel', 6800, 1, 2, '1773994108_jumper.jpg'),
(6, 'Clio 5', 2024, 21000, 'Essence', 17000, 1, 1, '1773994284_clio4.jpg'),
(7, 'BMW Serie 1 F70', 2026, 7898, 'Diesel', 41900, 1, 1, '1773998034_BMW.jpg'),
(9, 'Peugeot 3008 130 ALLURE', 2019, 139567, 'Diesel', 12880, 1, 1, '1773998735_3008.jpg'),
(10, 'Peugeot iOn', 2015, 180000, 'Essence', 4000, 1, 1, '1773999014_peugeot ion.jpg'),
(13, 'Volkswagen Polo 1.0 R-LINE', 2022, 35500, 'Essence', 18990, 1, 1, '1775209850_POLO 1.0.jpg'),
(14, 'Seat ibiza 1.6 tdi', 2018, 122076, 'Diesel', 10000, 1, 1, '1775210007_SEAT IBIZA.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `USER`
--

CREATE TABLE `USER` (
  `users_id` int(11) NOT NULL,
  `email_user` varchar(50) NOT NULL,
  `mdp_user` int(11) NOT NULL,
  `nom_user` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `USER`
--

INSERT INTO `USER` (`users_id`, `email_user`, `mdp_user`, `nom_user`) VALUES
(1, 'admin@fulloption.com', 1234, 'Admin FullOption'),
(2, 'user@gmail.com', 1234, 'User Client'),
(3, 'killian@gmail.com', 1234, 'Killian');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `CATEGORIE`
--
ALTER TABLE `CATEGORIE`
  ADD PRIMARY KEY (`categories_id`);

--
-- Index pour la table `POST`
--
ALTER TABLE `POST`
  ADD PRIMARY KEY (`posts_id`),
  ADD KEY `POST_users_id_FK` (`users_id`),
  ADD KEY `POST_categories_id_FK` (`categories_id`);

--
-- Index pour la table `USER`
--
ALTER TABLE `USER`
  ADD PRIMARY KEY (`users_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `CATEGORIE`
--
ALTER TABLE `CATEGORIE`
  MODIFY `categories_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `POST`
--
ALTER TABLE `POST`
  MODIFY `posts_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `USER`
--
ALTER TABLE `USER`
  MODIFY `users_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `POST`
--
ALTER TABLE `POST`
  ADD CONSTRAINT `POST_categories_id_FK` FOREIGN KEY (`categories_id`) REFERENCES `CATEGORIE` (`categories_id`),
  ADD CONSTRAINT `POST_users_id_FK` FOREIGN KEY (`users_id`) REFERENCES `USER` (`users_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
