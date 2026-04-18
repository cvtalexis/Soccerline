-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : dim. 07 mai 2023 à 22:40
-- Version du serveur : 10.4.27-MariaDB
-- Version de PHP : 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `projet_io2`
--

-- --------------------------------------------------------

--
-- Structure de la table `amis`
--

CREATE TABLE `amis` (
  `id` int(11) NOT NULL,
  `user1` int(11) NOT NULL,
  `user2` int(11) NOT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `amis`
--

INSERT INTO `amis` (`id`, `user1`, `user2`, `time`) VALUES
(29, 53, 56, '2023-05-07 21:09:23'),
(30, 53, 55, '2023-05-07 21:25:16'),
(31, 53, 60, '2023-05-07 21:59:55');

-- --------------------------------------------------------

--
-- Structure de la table `commentaire`
--

CREATE TABLE `commentaire` (
  `id` int(11) NOT NULL,
  `idMatch` int(11) NOT NULL,
  `idUserCom` int(11) NOT NULL,
  `texte` text NOT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `commentaire`
--

INSERT INTO `commentaire` (`id`, `idMatch`, `idUserCom`, `texte`, `time`) VALUES
(41, 105, 53, 'On veux notre revanche!!!', '2023-05-07 21:12:55'),
(42, 105, 53, 'Mais bien joué a vous quand meme\r\n', '2023-05-07 21:14:22'),
(43, 110, 53, 'Sa datteeee!!!\r\n', '2023-05-07 21:49:15'),
(44, 109, 59, 'Bien joué c\'etait un très beau match! 💪🏼', '2023-05-07 21:49:19'),
(45, 108, 59, 'C\'est jamais votre jour ! ', '2023-05-07 21:50:11'),
(46, 110, 53, 'Mais on kiffer a cette epoque!!', '2023-05-07 21:51:31');

-- --------------------------------------------------------

--
-- Structure de la table `like`
--

CREATE TABLE `like` (
  `id` int(11) NOT NULL,
  `idUser` int(11) NOT NULL,
  `idMatch` int(11) NOT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `like`
--

INSERT INTO `like` (`id`, `idUser`, `idMatch`, `time`) VALUES
(266, 53, 103, '2023-05-07 21:11:18'),
(267, 53, 105, '2023-05-07 21:11:21'),
(268, 53, 110, '2023-05-07 21:49:06'),
(269, 59, 110, '2023-05-07 21:50:51'),
(270, 60, 111, '2023-05-07 21:54:37'),
(272, 53, 111, '2023-05-07 22:04:56');

-- --------------------------------------------------------

--
-- Structure de la table `match`
--

CREATE TABLE `match` (
  `resultat` int(1) DEFAULT NULL,
  `score` text NOT NULL,
  `photo` varchar(256) NOT NULL,
  `description` text NOT NULL,
  `time` datetime NOT NULL,
  `idUser` int(11) NOT NULL,
  `id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `match`
--

INSERT INTO `match` (`resultat`, `score`, `photo`, `description`, `time`, `idUser`, `id`) VALUES
(1, '5-5', 'img/posts/105.png', 'Prochaine fois 🔫🔫🔫', '2023-05-07 20:23:28', 56, 105),
(0, '2-5', 'img/posts/106.png', 'On se vengeras... Bien jou&eacute; &agrave; l&#039;equipe quand meme!', '2023-05-07 21:24:22', 53, 106),
(2, '8-2', 'img/posts/107.png', 'Humilation comme bayern face au barca', '2023-05-07 21:36:04', 57, 107),
(0, '1-14', 'img/posts/108.png', 'Pas notre jour', '2023-05-07 21:40:53', 58, 108),
(1, '3-3', 'img/posts/109.png', 'On a quand meme bien fait le taff les gars.\r\n#tripl&eacute; a la derniere minute', '2023-05-07 21:44:56', 53, 109),
(2, '2-1', 'img/posts/110.png', 'On repart On repart 🚀🚀🚀', '2023-05-07 21:48:23', 59, 110),
(2, '8-3', 'img/posts/111.png', 'La Manita ✋🏼\r\nAlpha ram&egrave;ne des gens plus fort la prochaine fois', '2023-05-07 21:54:28', 60, 111);

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `lastname` text NOT NULL,
  `firstname` text NOT NULL,
  `nickname` text NOT NULL,
  `password` text NOT NULL,
  `city` text NOT NULL,
  `age` int(11) NOT NULL,
  `pdp` varchar(256) NOT NULL,
  `isAdmin` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `lastname`, `firstname`, `nickname`, `password`, `city`, `age`, `pdp`, `isAdmin`) VALUES
(53, 'Mtz', 'Telmo', 'Telmo_92', '098f6bcd4621d373cade4e832627b4f6', 'Issy-les-Moulineaux', 18, 'img/profils/Telmo_92.png', 0),
(54, 'Nodo', 'Nodo', 'Nodo92', '0cc175b9c0f1b6a831c399e269772661', 'a', 18, 'img/profils/Nodo92.png', 0),
(55, 'Zoba', 'Zibo', 'Zola92', '0cc175b9c0f1b6a831c399e269772661', 'A', 18, 'img/profils/Zola92.png', 0),
(56, 'Koba', 'Koba', 'Koba la D', '0cc175b9c0f1b6a831c399e269772661', 'A', 19, 'img/profils/Koba la D.png', 0),
(57, 'Hugo', 'Lepreux', 'Hugo DD', '0cc175b9c0f1b6a831c399e269772661', 'A', 19, 'img/profils/Hugo DD.png', 0),
(58, 'Elias', 'Riachy', 'Elias R', '0cc175b9c0f1b6a831c399e269772661', 'A', 20, 'img/profils/Elias R.png', 0),
(59, 'Damien', 'Bilou', 'Damien Bilou', '0cc175b9c0f1b6a831c399e269772661', 'A', 23, 'img/profils/Damien Bilou.png', 0),
(60, 'Gabriel', 'Nueve', 'Gabo Nueve', '0cc175b9c0f1b6a831c399e269772661', 'A', 20, 'img/profils/Gabo Nueve.png', 0);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `amis`
--
ALTER TABLE `amis`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `commentaire`
--
ALTER TABLE `commentaire`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `like`
--
ALTER TABLE `like`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `match`
--
ALTER TABLE `match`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `amis`
--
ALTER TABLE `amis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT pour la table `commentaire`
--
ALTER TABLE `commentaire`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT pour la table `like`
--
ALTER TABLE `like`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=273;

--
-- AUTO_INCREMENT pour la table `match`
--
ALTER TABLE `match`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=112;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
