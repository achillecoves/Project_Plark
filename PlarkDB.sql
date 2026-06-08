-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 29 mai 2026 à 15:35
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
-- Base de données : `plark`
--

-- --------------------------------------------------------

--
-- Structure de la table `parking`
--

CREATE TABLE `parking` (
  `id_parking` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `adresse` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `parking`
--

INSERT INTO `parking` (`id_parking`, `nom`, `adresse`) VALUES
(1, 'Parking Centre-Ville', '12 rue de la République, Paris'),
(2, 'Parking Gare du Nord', '18 rue de Dunkerque, Paris'),
(3, 'Parking La Défense', '1 place du Dôme, Puteaux');

-- --------------------------------------------------------

--
-- Structure de la table `place`
--

CREATE TABLE `place` (
  `id_place` int(11) NOT NULL,
  `id_parking` int(11) NOT NULL,
  `numero_place` varchar(10) NOT NULL,
  `type_place` enum('standard','handicape','moto','electrique') NOT NULL DEFAULT 'standard',
  `prix_heure` decimal(5,2) NOT NULL,
  `disponible` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `place`
--

INSERT INTO `place` (`id_place`, `id_parking`, `numero_place`, `type_place`, `prix_heure`, `disponible`) VALUES
(1, 1, 'A-01', 'standard', 2.50, 0),
(2, 1, 'A-02', 'standard', 2.50, 0),
(3, 1, 'A-03', 'standard', 2.50, 0),
(4, 1, 'B-01', 'handicape', 1.50, 0),
(5, 1, 'C-01', 'electrique', 3.00, 1),
(6, 1, 'D-01', 'moto', 1.00, 0),
(7, 2, 'A-01', 'standard', 2.50, 0),
(8, 2, 'A-02', 'standard', 2.50, 1),
(9, 2, 'B-01', 'handicape', 1.50, 1),
(10, 2, 'C-01', 'electrique', 3.00, 1),
(11, 3, 'A-01', 'standard', 2.50, 1),
(12, 3, 'A-02', 'standard', 2.50, 1),
(13, 3, 'B-01', 'handicape', 1.50, 1);

-- --------------------------------------------------------

--
-- Structure de la table `reservation`
--

CREATE TABLE `reservation` (
  `id_reservation` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `prix_total` decimal(8,2) NOT NULL DEFAULT 0.00,
  `date_debut` datetime NOT NULL,
  `duree_heures` int(11) NOT NULL,
  `statut` enum('en_attente','confirmee','annulee','terminee') NOT NULL DEFAULT 'en_attente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `reservation`
--

INSERT INTO `reservation` (`id_reservation`, `id_user`, `prix_total`, `date_debut`, `duree_heures`, `statut`) VALUES
(1, 4, 7.50, '2026-05-27 11:32:00', 3, 'annulee'),
(2, 4, 5.00, '2026-05-27 11:33:00', 2, 'annulee'),
(3, 4, 7.50, '2026-05-27 14:48:00', 3, 'annulee'),
(4, 4, 1.00, '2026-05-27 19:15:00', 1, 'confirmee'),
(5, 4, 2.50, '2026-05-29 13:33:00', 1, 'confirmee'),
(6, 4, 4.50, '2026-05-29 16:59:00', 3, 'confirmee');

-- --------------------------------------------------------

--
-- Structure de la table `reservation_place`
--

CREATE TABLE `reservation_place` (
  `id_reservation` int(11) NOT NULL,
  `id_place` int(11) NOT NULL,
  `prix_unitaire` decimal(5,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `reservation_place`
--

INSERT INTO `reservation_place` (`id_reservation`, `id_place`, `prix_unitaire`) VALUES
(1, 1, 2.50),
(2, 2, 2.50),
(3, 7, 2.50),
(4, 6, 1.00),
(5, 3, 2.50),
(6, 4, 1.50);

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`id_user`, `username`, `email`, `password`, `role`) VALUES
(1, 'achilleaurafarmmax', 'achille.coves13@gmail.com', '$2y$10$0neLnIB8NdPGVrR6O1CKkuDNGz7SHxqcj6t542a3tjeUyi8ma1Iu.', 'user'),
(2, 'tom', 'tom@gmail.com', '$2y$10$ftotJ/a7ZzbiZmugcBYO.eagbh.pfXzBSBzjese0AHctPzHOfAeVm', 'user'),
(3, 'jean alain', 'boris@gmail.com', '$2y$10$UZ44zS0v9Xp0v3i1/ILKleezRTXPnpi5YQRSk60N00wPU9Y3g/TNa', 'user'),
(4, 'achilletest', 'achilletest@gmail.com', '$2y$10$yrUUb/fgm2BH3wwUDlcSrevkZ08Vk.UguiJpYvwCrpYvdv5XaG5gG', 'user');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `parking`
--
ALTER TABLE `parking`
  ADD PRIMARY KEY (`id_parking`);

--
-- Index pour la table `place`
--
ALTER TABLE `place`
  ADD PRIMARY KEY (`id_place`),
  ADD KEY `id_parking` (`id_parking`);

--
-- Index pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD PRIMARY KEY (`id_reservation`),
  ADD KEY `id_user` (`id_user`);

--
-- Index pour la table `reservation_place`
--
ALTER TABLE `reservation_place`
  ADD PRIMARY KEY (`id_reservation`,`id_place`),
  ADD KEY `id_place` (`id_place`);

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `parking`
--
ALTER TABLE `parking`
  MODIFY `id_parking` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `place`
--
ALTER TABLE `place`
  MODIFY `id_place` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `reservation`
--
ALTER TABLE `reservation`
  MODIFY `id_reservation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `place`
--
ALTER TABLE `place`
  ADD CONSTRAINT `place_ibfk_1` FOREIGN KEY (`id_parking`) REFERENCES `parking` (`id_parking`) ON DELETE CASCADE;

--
-- Contraintes pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD CONSTRAINT `reservation_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE;

--
-- Contraintes pour la table `reservation_place`
--
ALTER TABLE `reservation_place`
  ADD CONSTRAINT `reservation_place_ibfk_1` FOREIGN KEY (`id_reservation`) REFERENCES `reservation` (`id_reservation`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservation_place_ibfk_2` FOREIGN KEY (`id_place`) REFERENCES `place` (`id_place`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
