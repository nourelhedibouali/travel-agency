-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : dim. 26 avr. 2026 à 15:31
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
-- Base de données : `travel-agency`
--

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom_categorie` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `destinations`
--

DROP TABLE IF EXISTS `destinations`;
CREATE TABLE IF NOT EXISTS `destinations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ville` varchar(100) NOT NULL,
  `pays` varchar(100) DEFAULT NULL,
  `prix` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `image_style` varchar(255) DEFAULT NULL,
  `categorie_id` int(11) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=68 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `destinations`
--

INSERT INTO `destinations` (`id`, `ville`, `pays`, `prix`, `description`, `image_style`, `categorie_id`, `image_path`) VALUES
(1, 'Paris', 'France', 1299, 'La ville de l\'amour avec ses monuments.', 'url(\'images/paris.png\')', NULL, 'images/paris.png'),
(2, 'Bali', 'Indonésie', 899, 'Plages paradisiaques et culture riche.', 'url(\'images/bali.png\')', NULL, 'images/bali.png'),
(3, 'Tokyo', 'Japon', 1499, 'Culture traditionnelle et modernité.', 'linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)', NULL, NULL),
(4, 'Maroc', 'Sahara', 599, 'Aventure désertique avec dunes dorées.', 'linear-gradient(135deg, #fa709a 0%, #fee140 100%)', NULL, NULL),
(5, 'Nouvelle-Zélande', '', 1899, 'Paysages montagneux et aventures extrêmes.', 'url(\'images/zelande.png\')', NULL, 'images/zelande.png'),
(6, 'Maldives', '', 1599, 'Îles tropicales avec récifs coralliens.', 'url(\'images/maldives.png\')', NULL, 'images/maldives.png'),
(7, 'Paris', 'France', 899, 'La ville lumière, capitale de la romance et de la culture', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1502602898657-3e91760cbb34)', NULL, NULL),
(8, 'Nice', 'France', 749, 'La perle de la Côte d\'Azur', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1583594452340-7d6e1b45b8b6)', NULL, NULL),
(9, 'Lyon', 'France', 699, 'Capitale de la gastronomie française', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1506909695346-6370c4f0c3b4)', NULL, NULL),
(10, 'Rome', 'Italie', 799, 'La ville éternelle, histoire et modernité', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1552832230-c0197dd311b5)', NULL, NULL),
(11, 'Venise', 'Italie', 899, 'La ville des canaux et du romantisme', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1514890547357-a9ee288728e0)', NULL, NULL),
(12, 'Florence', 'Italie', 849, 'Berceau de la Renaissance', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1534351590666-13e3e96b5017)', NULL, NULL),
(13, 'Barcelone', 'Espagne', 699, 'Art, architecture et plages méditerranéennes', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1583422409516-2895a77efded)', NULL, NULL),
(14, 'Madrid', 'Espagne', 649, 'Vibrante capitale espagnole', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1543785734-4b6e564642f8)', NULL, NULL),
(15, 'Séville', 'Espagne', 629, 'Capitale de l\'Andalousie', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1532372576444-dda954194ad6)', NULL, NULL),
(16, 'Berlin', 'Allemagne', 599, 'Histoire, culture et vie nocturne', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1560969184-10fe8719e047)', NULL, NULL),
(17, 'Munich', 'Allemagne', 629, 'Capitale de la Bavière', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1560969184-10fe8719e047)', NULL, NULL),
(18, 'Londres', 'Royaume-Uni', 849, 'La capitale britannique moderne et historique', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1513635269975-59663e0ac1ad)', NULL, NULL),
(19, 'Lisbonne', 'Portugal', 599, 'Collines, tramways et océan Atlantique', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1515405295579-ba7b45403062)', NULL, NULL),
(20, 'Porto', 'Portugal', 549, 'Ville du vin et du Douro', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1555881400-74d7acaacd8b)', NULL, NULL),
(21, 'Amsterdam', 'Pays-Bas', 699, 'Canal, vélos et musées', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1534351590666-13e3e96b5017)', NULL, NULL),
(22, 'Bruxelles', 'Belgique', 549, 'Capitale de l\'Europe, gaufres et bières', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1532372576444-dda954194ad6)', NULL, NULL),
(23, 'Zurich', 'Suisse', 999, 'Lacs, montagnes et qualité de vie', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1506909695346-6370c4f0c3b4)', NULL, NULL),
(24, 'Genève', 'Suisse', 949, 'Capitale de la paix', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1534351590666-13e3e96b5017)', NULL, NULL),
(25, 'Vienne', 'Autriche', 749, 'Musique, palaces et café', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1540973179675-4ec0b38d4a3a)', NULL, NULL),
(26, 'Athènes', 'Grèce', 649, 'Berceau de la démocratie', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1529578431407-21aef09c7d2b)', NULL, NULL),
(27, 'Santorini', 'Grèce', 899, 'Couchers de soleil sur la mer Égée', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1533105079780-92b9be482077)', NULL, NULL),
(28, 'Stockholm', 'Suède', 799, 'La Venise du Nord', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1506909695346-6370c4f0c3b4)', NULL, NULL),
(29, 'Copenhague', 'Danemark', 749, 'Design et hygge', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1515405295579-ba7b45403062)', NULL, NULL),
(30, 'Oslo', 'Norvège', 849, 'Fjords et nature sauvage', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1534351590666-13e3e96b5017)', NULL, NULL),
(31, 'Marrakech', 'Maroc', 499, 'La ville rouge aux souks enchantés', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1532372576444-dda954194ad6)', NULL, NULL),
(32, 'Casablanca', 'Maroc', 529, 'Métropole moderne et tradition', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1560969184-10fe8719e047)', NULL, NULL),
(33, 'Tunis', 'Tunisie', 449, 'Médina, Carthage et plages', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1552832230-c0197dd311b5)', NULL, NULL),
(34, 'Hammamet', 'Tunisie', 429, 'Station balnéaire prisée', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1515405295579-ba7b45403062)', NULL, NULL),
(35, 'Le Caire', 'Égypte', 599, 'Pyramides et musée égyptien', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1506909695346-6370c4f0c3b4)', NULL, NULL),
(36, 'Louxor', 'Égypte', 649, 'Vallée des rois et temples', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1540973179675-4ec0b38d4a3a)', NULL, NULL),
(37, 'Le Cap', 'Afrique du Sud', 899, 'Table Mountain et plages', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1515405295579-ba7b45403062)', NULL, NULL),
(38, 'Dakar', 'Sénégal', 549, 'Île de Gorée et teranga', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1555881400-74d7acaacd8b)', NULL, NULL),
(39, 'Nairobi', 'Kenya', 699, 'Safaris et nature', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1534351590666-13e3e96b5017)', NULL, NULL),
(40, 'Zanzibar', 'Tanzanie', 749, 'Îles aux épices', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1533105079780-92b9be482077)', NULL, NULL),
(41, 'Montréal', 'Canada', 799, 'Charme européen en Amérique', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1534351590666-13e3e96b5017)', NULL, NULL),
(42, 'Vancouver', 'Canada', 849, 'Océan et montagnes', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1506909695346-6370c4f0c3b4)', NULL, NULL),
(43, 'New York', 'États-Unis', 999, 'La ville qui ne dort jamais', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9)', NULL, NULL),
(44, 'Los Angeles', 'États-Unis', 949, 'Hollywood et plages', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1513407030348-c983a97b98d8)', NULL, NULL),
(45, 'Las Vegas', 'États-Unis', 799, 'La ville du divertissement', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1534351590666-13e3e96b5017)', NULL, NULL),
(46, 'Cancún', 'Mexique', 699, 'Plages paradisiaques et Mayas', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1534351590666-13e3e96b5017)', NULL, NULL),
(47, 'Rio de Janeiro', 'Brésil', 799, 'Christ, plages et samba', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1483729558449-99ef09a8c325)', NULL, NULL),
(48, 'Buenos Aires', 'Argentine', 749, 'Tango et architecture européenne', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1527838832700-5055d7b9b9c0)', NULL, NULL),
(49, 'La Havane', 'Cuba', 649, 'Vieilles voitures et salsa', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1506909695346-6370c4f0c3b4)', NULL, NULL),
(50, 'Santiago', 'Chili', 699, 'Entre mer et montagnes', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1515405295579-ba7b45403062)', NULL, NULL),
(51, 'Tokyo', 'Japon', 1199, 'Fusion ultramoderne et traditionnelle', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1536098561742-ca998e48cbcc)', NULL, NULL),
(52, 'Kyoto', 'Japon', 1099, 'Temples et jardins japonais', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e)', NULL, NULL),
(53, 'Shanghai', 'Chine', 899, 'Métropole futuriste', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1532094349184-78dacd7adf3c)', NULL, NULL),
(54, 'Pékin', 'Chine', 899, 'Cité interdite et Grande Muraille', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1506909695346-6370c4f0c3b4)', NULL, NULL),
(55, 'Bangkok', 'Thaïlande', 649, 'Temples et vie nocturne', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1506909695346-6370c4f0c3b4)', NULL, NULL),
(56, 'Phuket', 'Thaïlande', 749, 'Plages de rêve', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1589394815804-964ed0be2eb5)', NULL, NULL),
(57, 'Jaipur', 'Inde', 599, 'La ville rose et palais', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1532372576444-dda954194ad6)', NULL, NULL),
(58, 'Goa', 'Inde', 549, 'Plages et fêtes', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1515405295579-ba7b45403062)', NULL, NULL),
(59, 'Bali', 'Indonésie', 799, 'L\'île des Dieux', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1537996194471-e657df975ab4)', NULL, NULL),
(60, 'Hanoï', 'Vietnam', 549, 'Charme de l\'Asie du Sud-Est', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1534351590666-13e3e96b5017)', NULL, NULL),
(61, 'Kuala Lumpur', 'Malaisie', 599, 'Tours jumelles et multiculturalité', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1506909695346-6370c4f0c3b4)', NULL, NULL),
(62, 'Singapour', 'Singapour', 899, 'La ville jardin', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1525625293386-3f2f9da9586e)', NULL, NULL),
(63, 'Sydney', 'Australie', 1299, 'Opéra et plages', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1506909695346-6370c4f0c3b4)', NULL, NULL),
(64, 'Melbourne', 'Australie', 1199, 'Culture et café', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1515405295579-ba7b45403062)', NULL, NULL),
(65, 'Auckland', 'Nouvelle-Zélande', 1199, 'La ville aux 100 volcans', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1523482580672-f109ba8cb9be)', NULL, NULL),
(66, 'Queenstown', 'Nouvelle-Zélande', 1299, 'Aventure et paysages grandioses', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1534351590666-13e3e96b5017)', NULL, NULL),
(67, 'Nadi', 'Fidji', 1099, 'Paradis du Pacifique', 'linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url(https://images.unsplash.com/photo-1533105079780-92b9be482077)', NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
CREATE TABLE IF NOT EXISTS `reservations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom_client` varchar(100) NOT NULL,
  `email_client` varchar(100) NOT NULL,
  `client_pays` varchar(100) DEFAULT NULL,
  `destination_id` int(11) NOT NULL,
  `date_reservation` datetime DEFAULT current_timestamp(),
  `date_depart` date DEFAULT NULL,
  `date_retour` date DEFAULT NULL,
  `destination_pays` varchar(100) DEFAULT NULL,
  `destination_ville` varchar(100) DEFAULT NULL,
  `prix_total` decimal(10,2) DEFAULT NULL,
  `nombre_personnes` int(11) DEFAULT 1,
  `message_special` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `reservations`
--

INSERT INTO `reservations` (`id`, `nom_client`, `email_client`, `client_pays`, `destination_id`, `date_reservation`, `date_depart`, `date_retour`, `destination_pays`, `destination_ville`, `prix_total`, `nombre_personnes`, `message_special`) VALUES
(2, 'bouali nourelhedi', 'boualinourelhedi@gmail.com', NULL, 2, '2026-04-26 10:04:49', NULL, NULL, NULL, NULL, NULL, 1, NULL),
(3, 'Mhenni Ayoub', 'Mhenniayoub@gmail.com', NULL, 0, '2026-04-26 10:44:56', NULL, NULL, NULL, NULL, NULL, 1, NULL),
(5, 'jeriri ali', 'jeririali@gmail.com', 'France', 1, '2026-04-26 13:18:42', '2026-04-26', '2026-04-27', NULL, NULL, NULL, 1, NULL),
(6, 'jeriri ali', 'jeririali@gmail.com', '', 6, '2026-04-26 13:58:13', '2026-04-30', '2026-05-10', NULL, NULL, NULL, 1, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `date_inscription` datetime NOT NULL,
  `role` varchar(20) DEFAULT 'user',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `nom`, `email`, `password`, `date_inscription`, `role`) VALUES
(1, 'bouali nourelhedi', 'boualinourelhedi@gmail.com', '$2y$10$n8plq2RUMW1qPmW59voPk.8WnbU.CEQiEWg4.7Bo./ZWeReNBYmQK', '2026-04-26 13:36:26', 'user');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
