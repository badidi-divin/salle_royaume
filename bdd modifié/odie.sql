-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 11 sep. 2025 à 17:10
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
-- Base de données : `odie`
--

-- --------------------------------------------------------

--
-- Structure de la table `actualites`
--

CREATE TABLE `actualites` (
  `id` int(11) NOT NULL,
  `titre` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `type_actualites` varchar(50) NOT NULL,
  `image` varchar(255) NOT NULL,
  `microfinance_id` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `nomcomplet` varchar(50) NOT NULL,
  `mdp` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL,
  `dates` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `admin`
--

INSERT INTO `admin` (`id`, `email`, `nomcomplet`, `mdp`, `role`, `dates`) VALUES
(3, 'admin@admin.com', 'admin', '21232f297a57a5a743894a0e4a801fc3', 'admin', '2025-09-02 06:04:22');

-- --------------------------------------------------------

--
-- Structure de la table `calendrier`
--

CREATE TABLE `calendrier` (
  `id` int(11) NOT NULL,
  `titre` varchar(100) NOT NULL,
  `detail` text NOT NULL,
  `dates` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `calendrier`
--

INSERT INTO `calendrier` (`id`, `titre`, `detail`, `dates`) VALUES
(5, 'Testament', '<p><a><strong>0.1. MISE EN CONTEXTE</strong></a></p>\r\n\r\n<p>Le système éducatif est un pilier fondamental du développement d\'un pays. Dans ce cadre, la gestion du personnel enseignant est un enjeu majeur, en particulier dans les institutions supérieures telles que l\'ISPT KIN (Institut Supérieur Pédagogique et Technique de Kinshasa). La gestion efficace des enseignants, en termes de collecte, organisation des informations, et gestion des carrières, est essentielle pour garantir une meilleure performance de l\'institution.</p>\r\n\r\n<p>La présente étude se propose donc de concevoir et de réaliser une application web de gestion du personnel enseignant de l\'ISPT KIN. Cette application vise à optimiser le contrôle physique et administratif des enseignants et à faciliter l’accès aux informations cruciales, notamment les dossiers des enseignants, leurs carrières, et autres informations pertinentes liées à leur statut au sein de l\'institution.</p>\r\n\r\n<a><strong>0.2. PROBLEMATIQUE</strong></a>\r\n\r\n<p>L’Institut Supérieur Pédagogique Technique de Kinshasa est un établissement d’enseignement supérieur public en République Démocratique du Congo qui pour mission de former des ingénieurs formateurs. </p>\r\n\r\n<p>Fort est de constater qu’actuellement l’ISPT-KIN gère manuellement les dossiers des enseignants. Cette gestion pose plusieurs problèmes, notamment la perte ou la mauvaise organisation des documents administratifs, l\'inefficacité dans le suivi des carrières et la difficulté d\'accès aux informations à jour. De plus, le contrôle physique des enseignants, en ce qui concerne leur présence et leur statut, est souvent peu précis et peut entraîner des erreurs dans la gestion des salaires ou des absences. Cette situation entraîne non seulement une perte de temps mais aussi une gestion inadéquate des ressources humaines au sein de l\'institution.</p>\r\n\r\n<p>Ainsi, la question principale de ce travail est : <em>Comment concevoir une application web permettant une gestion efficace et automatisée des informations relatives aux enseignants de l\'ISPT KIN pour améliorer le contrôle physique et la gestion des carrières ?</em></p>\r\n\r\n<a><strong>0.3. HYPOTHESE</strong></a>\r\n\r\n<p>Nous partons de l\'hypothèse que la conception d\'une application web adaptée aux besoins de l\'ISPT KIN permettra de résoudre plusieurs des problèmes identifiés dans la gestion du personnel enseignant. En automatisant les processus de collecte et d\'organisation des informations, en facilitant le suivi des carrières et en assurant une gestion plus précise du contrôle physique des enseignants, cette application pourrait réduire significativement les erreurs administratives, améliorer l\'efficacité de la gestion et fournir des données fiables pour une prise de décision optimale.</p>\r\n\r\n<p> </p>\r\n\r\n<p><a><strong>0.4. CHOIX ET INTERET DU SUJET</strong></a><strong> </strong></p>\r\n\r\n<p>Le choix de ce sujet s\'inscrit dans le cadre des évolutions technologiques récentes qui permettent d\'apporter des solutions innovantes à des problèmes complexes dans différents domaines, y compris l\'éducation. En effet, l\'intégration des technologies de l\'information et de la communication (TIC) dans la gestion des ressources humaines devient indispensable pour garantir une gestion plus fluide et transparente des institutions.</p>\r\n\r\n<p>Le sujet présente un double intérêt :</p>\r\n\r\n<ol>\r\n	<li><strong>Pratique</strong> : Il répond à un besoin concret de l\'ISPT KIN, où les processus de gestion sont encore majoritairement manuels et donc sujets à des erreurs et à des lenteurs.</li>\r\n	<li><strong>Théorique</strong> : Il permet de mettre en application des concepts liés à la gestion des ressources humaines, à la conception d\'applications web et à la transformation numérique dans les institutions publiques.\r\n	<ol>\r\n		<li><a><strong>Objectifs du travail</strong></a></li>\r\n	</ol>\r\n	</li>\r\n</ol>\r\n\r\n<p>L’objectif principal de ce travail est de concevoir et de réaliser une application web de gestion du personnel enseignant pour l’ISPT KIN. Plus précisément, les objectifs spécifiques sont les suivant :</p>\r\n\r\n<ol>\r\n	<li>Analyser le système actuel de gestion du personnel à l’ISPT-KIN afin d’identifier les insuffisances et les besoins réels en matière de contrôle physique.</li>\r\n</ol>\r\n\r\n<p> </p>\r\n\r\n<ol>\r\n	<li>Modéliser une solution informatique adaptée, en utilisant des outils d’analyse comme UML, pour formaliser les processus de gestion et de contrôle du personnel.</li>\r\n	<li>Développer une application Web intuitive et sécurisée permettant l’enregistrement, la consultation, le suivi de présence et la mise à jour des données du personnel.</li>\r\n</ol>\r\n\r\n<p> </p>\r\n\r\n<ol>\r\n	<li>Mettre en œuvre un système de pointage (ou contrôle d’accès) intégré à l’application, permettant le suivi physique des entrées/sorties du personnel.</li>\r\n</ol>\r\n', '2025-09-02 09:02:39');

-- --------------------------------------------------------

--
-- Structure de la table `inscriptions_microfinance`
--

CREATE TABLE `inscriptions_microfinance` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `postnom` varchar(50) NOT NULL,
  `prenom` varchar(25) NOT NULL,
  `sexe` varchar(10) NOT NULL,
  `etat_civil` varchar(50) NOT NULL,
  `nationalite` varchar(50) NOT NULL,
  `type_identite` varchar(25) NOT NULL,
  `numero_identite` varchar(15) NOT NULL,
  `adresse` varchar(255) NOT NULL,
  `telephone` varchar(15) NOT NULL,
  `email` varchar(50) NOT NULL,
  `profession` varchar(50) NOT NULL,
  `revenu_mensuel` varchar(15) NOT NULL,
  `date_inscription` timestamp NOT NULL DEFAULT current_timestamp(),
  `statut_validation` varchar(50) NOT NULL,
  `microfinance_id` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `inscriptions_microfinance`
--

INSERT INTO `inscriptions_microfinance` (`id`, `nom`, `postnom`, `prenom`, `sexe`, `etat_civil`, `nationalite`, `type_identite`, `numero_identite`, `adresse`, `telephone`, `email`, `profession`, `revenu_mensuel`, `date_inscription`, `statut_validation`, `microfinance_id`) VALUES
(1, 'BADIDI', 'KAZIMALI', 'DIVIN', 'Masculin', 'Célibataire', 'CONGOLAISE', 'XXX', 'XXX', 'KINSHAS', '0817767357', 'divinbadidi081@gmail.com', 'Informaticien', '1500', '0000-00-00 00:00:00', 'Validé', 'FINCA'),
(2, 'KELETE', 'MATULA', 'CLAUDINE', 'Masculin', 'Célibataire', 'CONGOLAISE', 'CARTE D\'ELECTEUR', 'XXX', 'KINSHASA', '0817767357', 'divinbadidi081@gmail.com', 'Informaticien', '1500', '2025-05-13 14:31:14', 'Validé', 'FINCA'),
(3, 'KOKO', 'KEVIN', 'CLAU', 'Féminin', 'Marié', 'CONGOLAISE', 'CARTE D\'ELECTEUR', 'XXXX', 'KINSHAS', '0817767357', 'divinbadidi081@gmail.com', 'Informaticien', '15', '2025-05-13 14:35:21', 'En attente', 'FINCA');

-- --------------------------------------------------------

--
-- Structure de la table `mariage`
--

CREATE TABLE `mariage` (
  `id` int(11) NOT NULL,
  `nommarie` varchar(255) NOT NULL,
  `nommari` varchar(255) NOT NULL,
  `adresse_mari` varchar(255) NOT NULL,
  `adresse_marie` varchar(255) NOT NULL,
  `resume` text NOT NULL,
  `email_user` varchar(100) NOT NULL,
  `dates` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `mariage`
--

INSERT INTO `mariage` (`id`, `nommarie`, `nommari`, `adresse_mari`, `adresse_marie`, `resume`, `email_user`, `dates`) VALUES
(2, 'BADIDI KAZIMALI', 'BADIDI MARIE', 'Kinshasa Pond ngambi', 'kinshasa/Lingwala/Bloc L19', 'Je suis là', 'badidi@gmail.com', '2025-09-06 18:25:07');

-- --------------------------------------------------------

--
-- Structure de la table `micro_finances`
--

CREATE TABLE `micro_finances` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `responsable` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `telephone` varchar(15) NOT NULL,
  `adresse` varchar(50) NOT NULL,
  `province` varchar(50) NOT NULL,
  `secteur` varchar(50) NOT NULL,
  `statut` varchar(50) NOT NULL,
  `logo` varchar(255) NOT NULL,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `micro_finances`
--

INSERT INTO `micro_finances` (`id`, `nom`, `responsable`, `email`, `telephone`, `adresse`, `province`, `secteur`, `statut`, `logo`, `date_creation`) VALUES
(1, 'FINCA', 'DIVIN', 'divinbadidi081@gmail.com', '0817767357', 'Kinshasa', 'Kinshasa', 'RAS', 'active', 'logo_68234c4d20eb43.03251805.jpg', '2025-05-12 22:00:00');

-- --------------------------------------------------------

--
-- Structure de la table `rendezvous`
--

CREATE TABLE `rendezvous` (
  `id` int(11) NOT NULL,
  `sujet` varchar(255) NOT NULL,
  `detail` text NOT NULL,
  `email_user` varchar(100) NOT NULL,
  `dates` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `rendezvous`
--

INSERT INTO `rendezvous` (`id`, `sujet`, `detail`, `email_user`, `dates`) VALUES
(1, 'Prière', 'La prière j\'en ai besoins pour ma vie', 'badidi@gmail.com', '2025-09-02 05:43:08');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `nom`, `email`, `mot_de_passe`, `date_creation`) VALUES
(7, 'badidi', 'badidi@gmail.com', 'badidi', '2025-09-02 05:07:11');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `actualites`
--
ALTER TABLE `actualites`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `calendrier`
--
ALTER TABLE `calendrier`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `inscriptions_microfinance`
--
ALTER TABLE `inscriptions_microfinance`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `mariage`
--
ALTER TABLE `mariage`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `micro_finances`
--
ALTER TABLE `micro_finances`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `rendezvous`
--
ALTER TABLE `rendezvous`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `actualites`
--
ALTER TABLE `actualites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `calendrier`
--
ALTER TABLE `calendrier`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `inscriptions_microfinance`
--
ALTER TABLE `inscriptions_microfinance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `mariage`
--
ALTER TABLE `mariage`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `micro_finances`
--
ALTER TABLE `micro_finances`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `rendezvous`
--
ALTER TABLE `rendezvous`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
