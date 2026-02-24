-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 20, 2025 at 12:17 PM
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
-- Database: `game_heaven`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', 'a');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `no` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`no`, `name`, `email`, `message`) VALUES
(2, 'a', 'a@gmail.com', 'sfsdfsdf343'),
(3, 'akshit', 'a@gmail.com', 'good'),
(4, 'Hirpara Akshit Vipulbhai', 'akshithirpara892@gmail.com', 'asdfasdf'),
(5, 'a', 'a@gmail.com', 'asfsdfas');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `name`, `email`, `message`) VALUES
(3, 'akshit', 'a@gmail.com', 'asdfasdf');

-- --------------------------------------------------------

--
-- Table structure for table `games`
--

CREATE TABLE `games` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `image` varchar(255) NOT NULL,
  `price` varchar(20) NOT NULL,
  `genre` varchar(50) DEFAULT NULL,
  `release` varchar(10) DEFAULT NULL,
  `developer` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `games`
--

INSERT INTO `games` (`id`, `title`, `image`, `price`, `genre`, `release`, `developer`, `description`) VALUES
(1, 'God of War Ragnarök', 'images/games/god_of_war_ragnarok.jpg', '₹4,999', 'Action', '2022', 'Santa Monica Studio', 'Epic Norse adventure with Kratos and Atreus.'),
(2, 'Grand Theft Auto V', 'images/games/gta5.jpg', '₹2,499', 'Action-Adventure', '2013', 'Rockstar Games', 'Open world crime and chaos in Los Santos.'),
(3, 'Red Dead Redemption 2', 'images/games/rdr2.jpg', '₹3,999', 'Action-Adventure', '2018', 'Rockstar Games', 'Epic tale of life in America’s unforgiving heartland.'),
(4, 'The Last of Us Part II', 'images/games/the_last_of_us_2.jpg', '₹3,499', 'Action', '2020', 'Naughty Dog', 'Survival in a post-apocalyptic world.'),
(5, 'Cyberpunk 2077', 'images/games/cyberpunk_2077.jpg', '₹2,999', 'RPG', '2020', 'CD Projekt', 'Futuristic open-world RPG in Night City.'),
(6, 'Elden Ring', 'images/games/elden_ring.jpg', '₹3,999', 'Action RPG', '2022', 'FromSoftware', 'Vast world of adventure and peril.'),
(7, 'Horizon Forbidden West', 'images/games/horizon_forbidden_west.jpg', '₹4,299', 'Action RPG', '2022', 'Guerrilla Games', 'Aloy’s journey continues in a far-future America.'),
(8, 'Spider-Man: Miles Morales', 'images/games/spiderman_miles_morales.jpg', '₹3,999', 'Action', '2020', 'Insomniac Games', 'Swing through New York as Miles Morales.'),
(9, 'Assassin\'s Creed Valhalla', 'images/games/ac_valhalla.jpg', '₹2,999', 'Action RPG', '2020', 'Ubisoft', 'Lead Viking raids against Saxon troops.'),
(10, 'Call of Duty: Modern Warfare II', 'images/games/cod_mw2.jpg', '₹4,499', 'FPS', '2022', 'Infinity Ward', 'Intense first-person shooter action.'),
(11, 'FIFA 23', 'images/games/fifa23.jpg', '₹3,499', 'Sports', '2022', 'EA Sports', 'The world’s game, more realistic than ever.'),
(12, 'NBA 2K23', 'images/games/nba2k23.jpg', '₹3,299', 'Sports', '2022', '2K Sports', 'Basketball simulation at its best.'),
(13, 'Minecraft', 'images/games/minecraft.jpg', '₹1,999', 'Sandbox', '2011', 'Mojang', 'Build, explore, survive in a blocky world.'),
(14, 'Fortnite', 'images/games/fortnite.jpg', '₹199', 'Battle Royale', '2017', 'Epic Games', 'Battle to be the last one standing.'),
(15, 'PUBG: Battlegrounds', 'images/games/pubg.jpg', '₹999', 'Battle Royale', '2017', 'PUBG Corporation', 'Intense 100-player battle royale.'),
(16, 'Valorant', 'images/games/valorant.jpg', '₹99', 'FPS', '2020', 'Riot Games', 'Tactical shooter with unique agents.'),
(17, 'Apex Legends', 'images/games/apex_legends.jpg', '₹150', 'Battle Royale', '2019', 'Respawn Entertainment', 'Squad-based battle royale shooter.'),
(18, 'Overwatch 2', 'images/games/overwatch2.jpg', '₹149', 'FPS', '2022', 'Blizzard Entertainment', 'Team-based hero shooter.'),
(19, 'League of Legends', 'images/games/league_of_legends.jpg', '₹129', 'MOBA', '2009', 'Riot Games', '5v5 competitive online battle arena.'),
(20, 'Dota 2', 'images/games/dota2.jpg', '₹99', 'MOBA', '2013', 'Valve', 'The world’s most-played MOBA.'),
(21, 'Counter-Strike: Global Offensive', 'images/games/csgo.jpg', '₹119', 'FPS', '2012', 'Valve', 'Legendary competitive shooter.'),
(22, 'Among Us', 'images/games/among_us.jpg', '₹199', 'Party', '2018', 'Innersloth', 'Find the imposter in your crew.'),
(23, 'Fall Guys', 'images/games/fall_guys.jpg', '₹299', 'Party', '2020', 'Mediatonic', 'Battle through rounds of chaos.'),
(24, 'Rocket League', 'images/games/rocket_league.jpg', '₹139', 'Sports', '2015', 'Psyonix', 'Soccer with rocket-powered cars.'),
(25, 'Genshin Impact', 'images/games/genshin_impact.jpg', '₹49', 'Action RPG', '2020', 'miHoYo', 'Open-world action RPG adventure.'),
(26, 'Resident Evil Village', 'images/games/resident_evil_village.jpg', '₹3,499', 'Horror', '2021', 'Capcom', 'Survive the terrors of the village.'),
(27, 'Forza Horizon 5', 'images/games/forza_horizon5.jpg', '₹4,499', 'Racing', '2021', 'Playground Games', 'An open-world racing experience with dynamic seasons and stunning graphics.'),
(28, 'Dead Space Remake', 'images/games/dead_space_remake.jpg', '₹4,999', 'Horror', '2023', 'Motive Studio', 'A terrifying sci-fi survival horror game rebuilt from the ground up.'),
(29, 'Watch Dogs: Legion', 'images/games/watch_dogs_legion.jpg', '₹2,999', 'Action', '2020', 'Ubisoft Toronto', 'Recruit and play as anyone in a futuristic London under surveillance.'),
(30, 'Ghost of Tsushima', 'images/games/ghost_of_tsushima.jpg', '₹3,999', 'Action', '2020', 'Sucker Punch', 'A samurai adventure in feudal Japan with stunning sword combat.'),
(31, 'Diablo IV', 'images/games/diablo4.jpg', '₹4,999', 'RPG', '2023', 'Blizzard Entertainment', 'A dark action-RPG filled with loot, dungeons, and demonic forces.'),
(32, 'Monster Hunter Rise', 'images/games/monster_hunter_rise.jpg', '₹3,299', 'Action', '2021', 'Capcom', 'Hunt powerful monsters in a beautiful, living ecosystem.'),
(33, 'Tekken 8', 'images/games/tekken8.jpg', '₹3,999', 'Fighting', '2024', 'Bandai Namco', 'The next-gen installment of the legendary fighting franchise.'),
(34, 'Baldur\'s Gate 3', 'images/games/baldurs_gate3.jpg', '₹4999', 'RPG', '2023-08-03', 'Larian Studios', 'A rich D&D adventure with deep storytelling and tactical combat.'),
(35, 'Final Fantasy XVI', 'images/games/final_fantasy16.jpg', '₹5,499', 'Action RPG', '2023', 'Square Enix', 'Epic fantasy tale with massive battles and rich lore.'),
(36, 'Alan Wake 2', 'images/games/alan_wake2.jpg', '₹4,799', 'Horror', '2023', 'Remedy Entertainment', 'Psychological horror thriller with gripping story and gameplay.'),
(37, 'Starfield', 'images/games/starfield.jpg', '₹5,999', 'RPG', '2023', 'Bethesda', 'Explore a massive universe in Bethesda’s new space RPG.'),
(38, 'Gran Turismo 7', 'images/games/gran_turismo7.jpg', '₹4,499', 'Racing', '2022', 'Polyphony Digital', 'Realistic driving simulator with hundreds of cars and tracks.'),
(39, 'Mortal Kombat 11', 'images/games/mortal_kombat_11.jpg', '₹2,999', 'Fighting', '2019', 'NetherRealm Studios', 'Brutal fighting game with iconic characters and story mode.'),
(40, 'Resident Evil 4 Remake', 'images/games/resident_evil4_remake.jpg', '₹4,999', 'Horror', '2023', 'Capcom', 'Remake of the classic survival horror game with modern graphics.'),
(42, 'The Last of Us Part I', 'images/games/last_of_us_1.jpg', '₹4,999', 'Action-Adventure, Survival Horror', '2023', 'Naughty Dog', 'A gripping journey of survival as Joel and Ellie fight through a deadly post-apocalyptic world.'),
(43, 'Cricket 19', 'images/games/cricket_19.jpg', '₹899', 'Sports, Simulation', '2019', 'Big Ant Studios', 'Official game of the Ashes. Experience deep career mode, realistic cricket action, and full control over teams, tournaments, and scenarios in a truly global cricket simulation.');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `email`, `password`) VALUES
(2, 'akshit', 'a@gmail.com', '1'),
(3, 'don', 'd@gmail.com', 'd');

-- --------------------------------------------------------

--
-- Table structure for table `user_purchases`
--

CREATE TABLE `user_purchases` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `game_id` int(11) NOT NULL,
  `game_title` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `payment_mode` varchar(50) NOT NULL,
  `purchase_date` date NOT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `payment_status` varchar(20) NOT NULL DEFAULT 'SUCCESS',
  `payment_details` varchar(255) DEFAULT NULL,
  `gateway` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_purchases`
--

INSERT INTO `user_purchases` (`id`, `user_id`, `game_id`, `game_title`, `price`, `payment_mode`, `purchase_date`, `transaction_id`, `payment_status`, `payment_details`, `gateway`) VALUES
(12, 2, 38, 'Gran Turismo 7', 4499.00, 'PayPal', '2025-09-24', 'TXN17587154123972', 'SUCCESS', 'PayPal:a@gmail.com', NULL),
(13, 2, 10, 'Call of Duty: Modern Warfare II', 4499.00, 'PayPal', '2025-11-20', 'TXN17636364463809', 'SUCCESS', 'PayPal:a@gmail.com', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`no`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_purchases`
--
ALTER TABLE `user_purchases`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `games`
--
ALTER TABLE `games`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user_purchases`
--
ALTER TABLE `user_purchases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
