-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : sam. 04 juil. 2026 à 22:37
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `beatitudes`
--

-- --------------------------------------------------------

--
-- Structure de la table `activites`
--

DROP TABLE IF EXISTS `activites`;
CREATE TABLE IF NOT EXISTS `activites` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `date_ajout` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$wUzVI8pHzteG/iECXrLPPe5dJmb8aUPTRlXMDPRnOwoULOPf7/Yc6');

-- --------------------------------------------------------

--
-- Structure de la table `annonces`
--

DROP TABLE IF EXISTS `annonces`;
CREATE TABLE IF NOT EXISTS `annonces` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(255) NOT NULL,
  `contenu` text NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `date_annonce` date NOT NULL,
  `date_creation` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `calendrier_liturgique`
--

DROP TABLE IF EXISTS `calendrier_liturgique`;
CREATE TABLE IF NOT EXISTS `calendrier_liturgique` (
  `id` int NOT NULL AUTO_INCREMENT,
  `date_liturgique` date NOT NULL,
  `evenement` varchar(255) NOT NULL,
  `description` text,
  `date_creation` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `commentaires`
--

DROP TABLE IF EXISTS `commentaires`;
CREATE TABLE IF NOT EXISTS `commentaires` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `date_ajout` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `galerie_photos`
--

DROP TABLE IF EXISTS `galerie_photos`;
CREATE TABLE IF NOT EXISTS `galerie_photos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(255) NOT NULL,
  `fichier` varchar(255) NOT NULL,
  `date_ajout` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `galerie_photos`
--

INSERT INTO `galerie_photos` (`id`, `titre`, `fichier`, `date_ajout`) VALUES
(10, '1', '694be7042d1da.jpeg', '2025-12-24 13:13:40'),
(11, '2', '694be724a30d0.jpg', '2025-12-24 13:14:12'),
(12, '3', '694be74288922.jpg', '2025-12-24 13:14:42'),
(13, '4', '694be751b93fb.jpg', '2025-12-24 13:14:57'),
(14, '5', '694be767e971d.jpeg', '2025-12-24 13:15:19'),
(15, '6', '694be776f040d.jpeg', '2025-12-24 13:15:34'),
(16, '9', '694bee8f62653.jpg', '2025-12-24 13:45:51'),
(17, '11', '694beed055575.jpg', '2025-12-24 13:46:56'),
(18, '12', '694befb29c9a8.jpeg', '2025-12-24 13:50:42'),
(19, '13', '694beff2c4e48.jpeg', '2025-12-24 13:51:46'),
(20, '14', '694bf071e1598.jpeg', '2025-12-24 13:53:53'),
(21, '15', '69de940c5a401.jpg', '2026-04-14 19:22:52'),
(22, '16', '6a0032c8109c2.jpg', '2026-05-10 07:24:56'),
(23, '17', '6a0032dc40f5b.jpg', '2026-05-10 07:25:16'),
(24, '18', '6a00339957682.jpg', '2026-05-10 07:28:25'),
(25, '19', '6a0033b37bc29.jpg', '2026-05-10 07:28:51'),
(26, '20', '6a0033e6751c6.jpg', '2026-05-10 07:29:42'),
(27, '21', '6a0033fd1317a.jpg', '2026-05-10 07:30:05'),
(28, '22', '6a00342236d4e.jpg', '2026-05-10 07:30:42'),
(29, '23', '6a00343939c45.jpg', '2026-05-10 07:31:05'),
(30, '24', '6a00345248b2d.jpg', '2026-05-10 07:31:30'),
(31, '25', '6a0034a03ab66.jpg', '2026-05-10 07:32:48'),
(32, '26', '6a0034d43d140.jpg', '2026-05-10 07:33:40'),
(33, '27', '6a0035220db98.jpg', '2026-05-10 07:34:58'),
(34, '28', '6a00367d731ea.jpg', '2026-05-10 07:40:45'),
(35, '29', '6a0036946b9f3.jpg', '2026-05-10 07:41:08'),
(36, '30', '6a0036a3a427d.jpg', '2026-05-10 07:41:23'),
(37, '31', '6a0036ba1102b.jpg', '2026-05-10 07:41:46'),
(38, '32', '6a0036cfc759c.jpg', '2026-05-10 07:42:07'),
(39, '33', '6a0036e6c68e8.jpg', '2026-05-10 07:42:30'),
(40, '34', '6a0036faac406.jpg', '2026-05-10 07:42:50'),
(41, '35', '6a00370843623.jpg', '2026-05-10 07:43:04'),
(42, '36', '6a00377d6a946.jpg', '2026-05-10 07:45:01'),
(43, '37', '6a0037f51efe0.jpg', '2026-05-10 07:47:01'),
(44, '38', '6a003869b2ab1.jpg', '2026-05-10 07:48:57'),
(45, '39', '6a0038e828406.jpg', '2026-05-10 07:51:04'),
(46, '40', '6a00392b43464.jpg', '2026-05-10 07:52:11');

-- --------------------------------------------------------

--
-- Structure de la table `galerie_videos`
--

DROP TABLE IF EXISTS `galerie_videos`;
CREATE TABLE IF NOT EXISTS `galerie_videos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(255) NOT NULL,
  `fichier` varchar(255) NOT NULL,
  `date_ajout` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `groupes_priere`
--

DROP TABLE IF EXISTS `groupes_priere`;
CREATE TABLE IF NOT EXISTS `groupes_priere` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `responsable` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `fichier_pdf` varchar(255) DEFAULT NULL,
  `date_ajout` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `groupes_priere`
--

INSERT INTO `groupes_priere` (`id`, `nom`, `responsable`, `description`, `photo`, `fichier_pdf`, `date_ajout`) VALUES
(1, 'La chorale des enfants', 'Madame Kassa Amandine', 'La chorale des enfants est une réalité d\'alliance associée de la communauté des Béatitudes.\r\nLes missions sont :\r\n-Initié les enfants à la vie chrétienne par le chant;\r\n-Apprentissage de la musique( Solfège);\r\n-Initiation à la catéchèse pour les sacrements.\r\nLes enfants sont présents à la communauté des béatitudes tous les samedis avec comme programme: \r\n-Répétitions; \r\n-Messe;\r\n-Cours de musique;\r\n-Catéchèse.', '1755972118_24.jpg', NULL, '2025-08-21 22:52:44'),
(2, 'Disciples de l\'Agneau.', 'Mariella', 'Le groupe des Disciples de l\'Agneau est une réalité d\'Alliance de la Communauté des Béattudes né en 1987 en Centrafrique et implanté au Gabon depuis 1994 Il rassemble desjeunes quit saisis par, le Christ, choisissent de vivre la radicalité de l\'Evangile et de marcher à la suite de Jésus avec tout leur cœur, leur âme et leur force,', '1760643667_Image2.jpg', '1760643667_DISCIPLE-1.pdf', '2025-08-21 22:52:44'),
(3, 'LA CHORALE GLORIA DEI', 'ZANG OYAME MARIE ARIELLE', 'La Chorale Gloria Dei est une Réalité \r\nd’Alliance de la Communauté des Béatitudes du \r\nGabon. \r\nElle  a vu le jour en octobre 2016 sous l’égide \r\nde la Sœur Gloria, et a à ce jour 9 ans d’existence.  \r\nElle est composée essentiellement de bénévoles, hommes et femmes de tous \r\nâges, passionnés de chant choral et pour le cas précis, amoureux des offices \r\nliturgiques bien animés. \r\nFêtée tous les 15 Octobre de chaque année, Sainte Thérèse d’Avila (1515\r\n1582), Docteur de l’Eglise, de la Congrégation des Carmélites  est le Saint Patron \r\nde la Chorale.', '1763109323_Image3.jpg', '1763109101_LA CHORALE GLORIA DEI.pdf', '2025-08-21 22:52:44'),
(4, 'LES ENFANTS DE LA DIVINE MISERICORDE', 'LARISSA MICHEL', 'Etre des passerelles de la Miséricorde Divine en vivant du culte\r\n qui lui est rattaché, conformément aux recommandations de\r\n Jésus à Sainte Faustine et ce à l’ombre de la spiritualité de la\r\n Communauté des Béatitudes.', '1763111262_27.jpg', '1763111262_Histoire des Edm _20251110_233600_0000.pdf', '2025-08-21 22:52:44'),
(5, 'PENTECOTE', 'une maman', 'Le groupe Pentecôte réalité d’alliance à la communauté des Béatitudes est un groupe charismatique, fondé en 2007 sous l’autorité de la sœur Anastasia avec la collaboration de certains amis de la communauté engagés en son sein. Elle a pour leitmotive l’épanouissement spirituel', '1764282328_Capture d\'écran 2025-11-27 215354.png', '1764282328_PRESENTATION DU GROUPE PENTECOTE.docx', '2025-08-21 22:52:44'),
(6, 'CHŒUR DE LA COMMUNAUTE  DES BEATITUDES', 'FANNY EYANG', 'Le chœur constitue une expression vivante de l’alliance communautaire, voulue et portée par la Communauté à mission évangélique.  \r\nIl a pour vocation de conduire le peuple de Dieu dans la louange et l’adoration, en créant une atmosphère de prière, de communion et de ferveur spirituelle...', '1765135840_Image4.jpg', '1765135840_CHOEUR DE LA COMMUNAUTE.pdf', '2025-08-21 22:52:44'),
(7, 'LA FLAMME D’AMOUR DU CŒUR IMMACULE DE MARIE', 'ROMILDA', '•	La « Flamme d\'Amour du Cœur Immaculé de Marie » est un mouvement à dévotion mariale inspirée  de locutions intérieures reçues par  Élisabeth Kindelmann durant une longue période, en \r\nHongrie.  Il vise à répandre la \"Flamme d\'Amour\" du Cœur de Marie, qui n’est autre que Jésus ( Jésus Amour).', '1765136137_Image5.jpg', '1765136137_Presentation de la flamme d amour- Copie.pdf', '2025-08-21 22:52:44'),
(8, 'FRATERNITE BEATITUDES PORT-GENTIL', 'PPM', 'La fraternité se compose aujourd’hui de 2 groupes :\r\n•	Des membres qui suivent un cheminement communautaire :\r\n-	2 Engagés temporaires (couple NGUIMBI), en attente de la réponse de demande d’engagement définitif\r\n-	2 Engagés temporaires (couple MABIALA)\r\n-	1 Personne en Probation (Jeff)', '1776195158_IMG-20260128-WA0086.jpg', '1778397556_2026_Présentation de la frat de POG .docx', '2025-08-21 22:52:44');

-- --------------------------------------------------------

--
-- Structure de la table `groupe_evenements`
--

DROP TABLE IF EXISTS `groupe_evenements`;
CREATE TABLE IF NOT EXISTS `groupe_evenements` (
  `id` int NOT NULL AUTO_INCREMENT,
  `groupe_id` int NOT NULL,
  `titre` varchar(255) NOT NULL,
  `date_evenement` date NOT NULL,
  `lieu` varchar(255) DEFAULT NULL,
  `description` text,
  `image` varchar(255) DEFAULT NULL,
  `date_ajout` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_groupe_id` (`groupe_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `parametres_site`
--

DROP TABLE IF EXISTS `parametres_site`;
CREATE TABLE IF NOT EXISTS `parametres_site` (
  `id` int NOT NULL AUTO_INCREMENT,
  `cle` varchar(50) NOT NULL,
  `valeur` varchar(255) NOT NULL,
  `date_modification` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cle` (`cle`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `parametres_site`
--

INSERT INTO `parametres_site` (`id`, `cle`, `valeur`, `date_modification`) VALUES
(1, 'mode_noel', '0', '2025-12-24 16:50:52'),
(2, 'mode_paques', '0', '2025-11-27 18:20:07');

-- --------------------------------------------------------

--
-- Structure de la table `presentation`
--

DROP TABLE IF EXISTS `presentation`;
CREATE TABLE IF NOT EXISTS `presentation` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(255) NOT NULL,
  `texte` longtext NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `date_modification` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `presentation`
--

INSERT INTO `presentation` (`id`, `titre`, `texte`, `image`, `date_modification`) VALUES
(1, ': Communauté des Béatitudes du Gabon.', 'LA COMMUNAUTE DES BEATITUDES DANS LE MONDE\r\n\r\nLa Communauté des Béatitudes est aujourd\'hui présente dans plus d\'une trentaine de pays et plus de 50 maisons sur tous les continents.\r\n\r\nEn Afrique, la première fondation fut au Congo démocratique (ex Zaïre) en 1982, pour prendre en charge un hôpital. Depuis lors, des maisons se sont ouvertes en Centrafrique, au Gabon, en Côte d\'Ivoire, au Burkina Faso, au Mali — soit 9 maisons sur le continent.\r\n\r\n\r\nLA SPIRITUALITE ET LE CHARISME\r\n\r\nLa Communauté des Béatitudes a d\'abord porté le nom de Lion de Juda et de l\'Agneau immolé, puis en 1991 celui de Béatitudes, désirant ainsi répondre à un appel à s\'ouvrir davantage à l\'accueil des pauvres.\r\n\r\nLa Communauté est une communauté nouvelle, née dans l\'Église à la suite du Concile Vatican II, dans la mouvance du Renouveau charismatique. Elle est la manifestation nouvelle du peuple de Dieu. Le Seigneur renouvelle son Église, l\'embellit et la prépare à la venue de l\'Époux, en l\'enrichissant de dons tout à fait nouveaux où des fidèles de toutes les vocations et de tous les états de vie — familles, célibataires, frères et sœurs consacrés, prêtres et diacres — vivent la communion des états de vie dans l\'attente du royaume.\r\n\r\nLa vocation fondamentale de la Communauté est une vocation contemplative, d\'inspiration carmélitaine. Au centre de tout : l\'Eucharistie, et les temps de prières liturgiques (laudes, vêpres, complies, matines), la méditation du rosaire, l\'adoration silencieuse du saint sacrement toute la journée et certaines nuits.\r\n\r\nLa Communauté porte aussi dans son cœur le peuple de la première Alliance, à la prière duquel elle s\'associe (repas du shabbat le vendredi soir).\r\n\r\nSous l\'impulsion toujours renouvelée de l\'expérience de Pentecôte et de l\'appel eschatologique, le charisme fondateur de la Communauté des Béatitudes se déploie à travers la vie dans l\'Esprit, la communion des états de vie et le rayonnement qui en découle :\r\n\r\nApostolats d\'évangélisation : campagnes d\'évangélisation, retraites spirituelles, camps de jeunes. Apostolats de compassion : accueil et accompagnement des pauvres, visites aux malades et aux prisonniers.\r\n\r\nLes Béatitudes nous rappellent notre vocation au bonheur par laquelle nous répondons à l\'appel universel à la sainteté à la suite du Christ. Toute notre vie est imprégnée par les Béatitudes (Mt 5, 1-12) pour témoigner de l\'espérance et de la joie du monde à venir.\r\n\r\n\r\nHISTORIQUE\r\n\r\nLa Communauté des Béatitudes est une communauté contemplative et apostolique née en France en 1973, dans l\'élan du Concile Vatican II et de la mouvance du Renouveau Charismatique. Elle a été fondée par deux couples : Gérard Croissant (Éphraïm) et son épouse Josette, et Jean-Marc et Mireille Hammel, ayant fait une expérience de l\'effusion du Saint-Esprit et de l\'intimité avec Dieu. Vivre en Communauté s\'est alors imposé comme une évidence venue d\'en haut pour vivre l\'Évangile à l\'image des premières communautés chrétiennes décrites dans les Actes des Apôtres.\r\n\r\nLa Communauté se développe dans un premier temps à Cordes-sur-Ciel, où le Cardinal Robert Coffy, Archevêque d\'Albi, la reconnaît comme « pieuse union ». Après de nombreuses étapes, elle devient en 2011 une Famille ecclésiale de vie consacrée, sous l\'autorité de Monseigneur Robert Le Gall, Archevêque de Toulouse.\r\n\r\nDans tous les diocèses où se trouve la Communauté, elle est reconnue par l\'évêque du lieu et vit en communion avec lui. La Communauté des Béatitudes est gouvernée par un président, homme ou femme, élu parmi ses membres consacrés par une Assemblée Générale.\r\n\r\nEn 2018, la Communauté compte environ 800 membres : 175 frères (dont 82 prêtres), 270 sœurs, 300 laïcs (dont 12 diacres permanents et 50 célibataires pour le Royaume), et une quarantaine de stagiaires en année de discernement.\r\n\r\n\r\nLA MAISON DE LIBREVILLE\r\n\r\nMonseigneur André Fernand Anguilé, alors Archevêque de Libreville, a sollicité en 1993 la venue de la Communauté pour être, au cœur de l\'Archidiocèse de Libreville, une présence d\'adoration et de soutien spirituel des groupes de prière et des jeunes. Le gouvernement de la Communauté décida d\'envoyer un petit groupe de six frères et sœurs, avec comme responsable le père Daniel Lacouture, qui arriva le 1er novembre 1987.\r\n\r\nNOS CELEBRATIONS\r\n\r\nMesse quotidienne : mardi, mercredi et samedi à 12 h 15\r\nMesse du jeudi : 18 h 00, suivie de la nuit d\'adoration jusqu\'au matin\r\nMesse du vendredi et du dimanche : 10 h 00\r\nPrière et enseignement avec le groupe Pentecôte : vendredi à 17 h 00\r\nPrière des vêpres de la résurrection : samedi à 17 h 30\r\n\r\nNOS ŒUVRES\r\n\r\nUne librairie est située dans l\'enceinte de notre Communauté, ouverte à tous les fidèles.\r\n\r\n\r\nLES REALITES D\'ALLIANCE\r\n\r\nLa Communauté des Béatitudes comprend également les Réalités d\'alliance, qui vivent dans le monde l\'esprit des Béatitudes :\r\n\r\nLes Amis de l\'Agneau\r\nLa Communion Marie Reine de la Paix\r\nLe groupe Pentecôte\r\nLe groupe Flamme d\'Amour\r\nLes disciples de l\'Agneau\r\nLes Enfants de la Divine Miséricorde', 'presentation_1776373161.jpeg', '2026-04-16 21:59:21');

-- --------------------------------------------------------

--
-- Structure de la table `programme`
--

DROP TABLE IF EXISTS `programme`;
CREATE TABLE IF NOT EXISTS `programme` (
  `id` int NOT NULL AUTO_INCREMENT,
  `affiche` varchar(255) NOT NULL,
  `date_ajout` datetime DEFAULT CURRENT_TIMESTAMP,
  `type` enum('annuel','mensuel') DEFAULT 'annuel',
  `mois` int DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `programme`
--

INSERT INTO `programme` (`id`, `affiche`, `date_ajout`, `type`, `mois`) VALUES
(8, 'programme_6a0044787cd2a6.81446890.jpeg', '2026-05-10 09:40:24', 'annuel', 1),
(10, 'programme_6a497b564ba422.71686519.jpeg', '2026-07-04 22:29:58', 'mensuel', 1),
(11, 'programme_6a497b62a5a0d3.36636278.jpeg', '2026-07-04 22:30:10', 'mensuel', 2),
(12, 'programme_6a497b72a31435.58581522.jpeg', '2026-07-04 22:30:26', 'mensuel', 3),
(13, 'programme_6a497b7f2517a3.32249365.jpeg', '2026-07-04 22:30:39', 'mensuel', 4),
(14, 'programme_6a497b8d703cd2.53011425.jpeg', '2026-07-04 22:30:53', 'mensuel', 5),
(15, 'programme_6a497b9c4f8e16.69580488.jpeg', '2026-07-04 22:31:08', 'mensuel', 6),
(16, 'programme_6a497bac3506a4.23192631.jpeg', '2026-07-04 22:31:24', 'mensuel', 7),
(17, 'programme_6a497bb744a3c8.30993322.jpeg', '2026-07-04 22:31:35', 'mensuel', 8),
(18, 'programme_6a497bc30b23a7.27514742.jpeg', '2026-07-04 22:31:47', 'mensuel', 9),
(19, 'programme_6a497bd86c92c1.04628237.jpeg', '2026-07-04 22:32:08', 'mensuel', 10),
(20, 'programme_6a497be3e741e6.22307856.jpeg', '2026-07-04 22:32:19', 'mensuel', 11),
(21, 'programme_6a497bf06f6572.03601531.jpeg', '2026-07-04 22:32:32', 'mensuel', 12);

-- --------------------------------------------------------

--
-- Structure de la table `programme_liturgique`
--

DROP TABLE IF EXISTS `programme_liturgique`;
CREATE TABLE IF NOT EXISTS `programme_liturgique` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lien` text NOT NULL,
  `fichier_pdf` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `programme_liturgique`
--

INSERT INTO `programme_liturgique` (`id`, `lien`, `fichier_pdf`) VALUES
(1, 'https://www.prionseneglise.fr/wp-content/uploads/2025/01/Calendrier-liturgique2025.pdf', NULL);

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `groupe_evenements`
--
ALTER TABLE `groupe_evenements`
  ADD CONSTRAINT `fk_groupe_evenements_groupe` FOREIGN KEY (`groupe_id`) REFERENCES `groupes_priere` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
