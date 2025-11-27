-- phpMyAdmin SQL Dump
-- version 4.0.10.18
-- https://www.phpmyadmin.net
--
-- Host: localhost:3306
-- Generation Time: Dec 12, 2017 at 06:32 AM
-- Server version: 5.5.54-38.6-log
-- PHP Version: 5.6.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `egobyekt_egobyekta`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE IF NOT EXISTS `contact` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `tel` varchar(50) NOT NULL,
  `email` text NOT NULL,
  `message` text NOT NULL,
  `block` varchar(50) NOT NULL DEFAULT 'unblock',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE IF NOT EXISTS `gallery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `maincat_id` varchar(50) NOT NULL,
  `image` varchar(255) NOT NULL,
  `sorting_no` varchar(50) NOT NULL,
  `block` varchar(50) NOT NULL DEFAULT 'unblock',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=48 ;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `maincat_id`, `image`, `sorting_no`, `block`) VALUES
(1, '1', '14995162171 (2).jpg', '', 'unblock'),
(2, '1', '14995162041 (1).jpg', '', 'unblock'),
(3, '2', '149951667420131210_113831.jpg', '', 'unblock'),
(4, '1', '14995194711 (3).jpg', '', 'unblock'),
(5, '1', '14995194791 (4).jpg', '', 'unblock'),
(6, '1', '14995194871 (5).jpg', '', 'unblock'),
(7, '1', '14995194961 (6).jpg', '', 'unblock'),
(8, '1', '14995195051 (7).jpg', '', 'unblock'),
(9, '1', '14995195141 (8).jpg', '', 'unblock'),
(10, '1', '14995195241 (9).jpg', '', 'unblock'),
(11, '1', '14995195341 (10).jpg', '', 'unblock'),
(12, '1', '14995195901 (11).jpg', '', 'unblock'),
(13, '1', '14995196381 (13).jpg', '', 'unblock'),
(14, '1', '14995196581 (14).jpg', '', 'unblock'),
(15, '1', '14995196761 (15).jpg', '', 'unblock'),
(16, '1', '14995196911 (16).jpg', '', 'unblock'),
(17, '2', '1499519782c.jpg', '', 'unblock'),
(18, '2', '1499519800DSC02223.JPG', '', 'unblock'),
(19, '3', '1499519852IMG_3006.JPG', '', 'unblock'),
(20, '3', '1499519867IMG_2919.JPG', '', 'unblock'),
(21, '3', '1499519987IMG_3010.JPG', '', 'unblock'),
(22, '4', '1499520029DSC_2906.JPG', '', 'unblock'),
(23, '4', '1499520061IMG_1072.JPG', '', 'unblock'),
(24, '4', '1499520077DSC03174.JPG', '', 'unblock'),
(25, '4', '1499520190IMG_2319.JPG', '', 'unblock'),
(26, '5', '1499520251IMG_2990.JPG', '', 'unblock'),
(27, '5', '1499520261u.jpg', '', 'unblock'),
(28, '5', '1499520278IMG_0254.JPG', '', 'unblock'),
(29, '5', '1499520290555740eb-9ee4-47ab-8add-7ac77ed570fa.jpg', '', 'unblock'),
(30, '6', '1499520340g.jpg', '', 'unblock'),
(31, '6', '1499520350pink.jpg', '', 'unblock'),
(32, '6', '1499520372IMG-20150121-WA0013.jpg', '', 'unblock'),
(33, '6', '1499520388IMG-20150726-WA0020.jpg', '', 'unblock'),
(34, '8', '14995206421486455726levi5.jpg', '', 'unblock'),
(35, '8', '14995206131486455697levi2.jpg', '', 'unblock'),
(36, '8', '14995206291486455712levi3.jpg', '', 'unblock'),
(37, '8', '14995206581486455740levi6.jpg', '', 'unblock'),
(38, '8', '14995206701486452040amante3.jpg', '', 'unblock'),
(39, '8', '14995206821486452065amante5.jpg', '', 'unblock'),
(40, '8', '14995206911486452079amante6.jpg', '', 'unblock'),
(41, '8', '14995207151486456226zubeda2.jpg', '', 'unblock'),
(42, '8', '14995207331486456263zubeda4.jpg', '', 'unblock'),
(43, '8', '14995207541486456291zubeda6.jpg', '', 'unblock'),
(44, '9', '14995208211486452017amante1.jpg', '', 'unblock'),
(45, '9', '14995208371486452055amante2.jpg', '', 'unblock'),
(46, '9', '14995208461486452095amante4.jpg', '', 'unblock'),
(47, '9', '14995208541486455679levi1.jpg', '', 'unblock');

-- --------------------------------------------------------

--
-- Table structure for table `login_admin`
--

CREATE TABLE IF NOT EXISTS `login_admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_name` varchar(100) DEFAULT NULL,
  `user_pass` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `login_admin`
--

INSERT INTO `login_admin` (`id`, `user_name`, `user_pass`) VALUES
(1, 'admin@gmail.com', 'ekta@123');

-- --------------------------------------------------------

--
-- Table structure for table `main_category`
--

CREATE TABLE IF NOT EXISTS `main_category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cat_name` varchar(255) NOT NULL,
  `block` varchar(50) NOT NULL DEFAULT 'unblock',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=10 ;

--
-- Dumping data for table `main_category`
--

INSERT INTO `main_category` (`id`, `cat_name`, `block`) VALUES
(1, 'Lehengas', 'unblock'),
(2, 'Kurtas & Tunics', 'unblock'),
(3, 'Gowns', 'unblock'),
(4, 'Saree & Blouses', 'unblock'),
(5, 'Indo-Western', 'unblock'),
(6, 'Dresses', 'unblock'),
(8, 'PRINTS', 'unblock'),
(9, 'PRODUCT SHOOT', 'unblock');

-- --------------------------------------------------------

--
-- Table structure for table `todo_list`
--

CREATE TABLE IF NOT EXISTS `todo_list` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `task` varchar(200) NOT NULL,
  `time` varchar(100) NOT NULL,
  `block` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `videolink`
--

CREATE TABLE IF NOT EXISTS `videolink` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `video_link` varchar(255) NOT NULL,
  `block` varchar(50) NOT NULL DEFAULT 'unblock',
  `vcat_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=6 ;

--
-- Dumping data for table `videolink`
--

INSERT INTO `videolink` (`id`, `video_link`, `block`, `vcat_id`) VALUES
(2, 'https://www.youtube.com/embed/gJLvjFLtxsk', 'unblock', 3),
(3, 'https://www.youtube.com/embed/v9fGPJ8ju0s', 'unblock', 3),
(4, 'https://www.youtube.com/embed/LwiboYOuwDY', 'unblock', 3),
(5, 'https://www.youtube.com/embed/0axEsoaEoQM', 'unblock', 3);

-- --------------------------------------------------------

--
-- Table structure for table `videos_categories`
--

CREATE TABLE IF NOT EXISTS `videos_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `vcat_name` varchar(255) NOT NULL,
  `block` varchar(50) NOT NULL DEFAULT 'unblock',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `videos_categories`
--

INSERT INTO `videos_categories` (`id`, `vcat_name`, `block`) VALUES
(3, 'COMMERCIAL', 'unblock');

-- --------------------------------------------------------

--
-- Table structure for table `vta_bio`
--

CREATE TABLE IF NOT EXISTS `vta_bio` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `description` text NOT NULL,
  `bio_image` varchar(100) NOT NULL,
  `bio_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `block` varchar(50) NOT NULL DEFAULT 'unblock',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
