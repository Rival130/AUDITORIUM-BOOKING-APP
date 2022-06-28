-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 28, 2022 at 04:27 AM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 8.0.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `igrej`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbla_avizu`
--

CREATE TABLE `tbla_avizu` (
  `id_avizu` int(11) NOT NULL,
  `loron` varchar(50) DEFAULT NULL,
  `titulu_avizu` varchar(100) DEFAULT NULL,
  `deskrisaun_avizu` text DEFAULT NULL,
  `data_publika` date DEFAULT NULL,
  `user` varchar(50) DEFAULT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbla_avizu`
--

INSERT INTO `tbla_avizu` (`id_avizu`, `loron`, `titulu_avizu`, `deskrisaun_avizu`, `data_publika`, `user`, `status`) VALUES
(1, 'QUARTA - FEIRA', 'Missa Agradesimentu ba Sao Joao', '<p>Iha missa ida ne&#39;e sei halo mudansa de horario ba tinan oin ba kotuk</p>\r\n', '2022-06-28', 'Alvario Soares', 'Avizu GeralSs'),
(2, 'Domingo', 'Avizu Geral Ba Universitario Sira', '<p>wqqqqqqqqqqqqqqqqqqqq</p>\r\n', '2022-06-28', 'Martinho Soares Locatelli', 'MarriEDDHJFS');

-- --------------------------------------------------------

--
-- Table structure for table `tbla_kartorio`
--

CREATE TABLE `tbla_kartorio` (
  `id_kartorio` int(11) NOT NULL,
  `krtorio_knba` varchar(50) DEFAULT NULL,
  `krtorio_titulu` varchar(100) DEFAULT NULL,
  `krtorio_deskrisaun` text DEFAULT NULL,
  `data_publika` date DEFAULT NULL,
  `user` varchar(50) NOT NULL,
  `h_atend` text DEFAULT NULL,
  `id_padre` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbla_kartorio`
--

INSERT INTO `tbla_kartorio` (`id_kartorio`, `krtorio_knba`, `krtorio_titulu`, `krtorio_deskrisaun`, `data_publika`, `user`, `h_atend`, `id_padre`) VALUES
(3, 'SERTIDAUN OBITU', 'ATU HALO KA TRATA DEKLARASAUN/REKERIMENTU', '<p>sadsadasdas</p>\r\n', '2022-06-28', 'Martinho Soares Locatelli', '9h - 12h e 14h - 17h (Segunda a Sexta)', 1),
(9, 'SERTIDAUN BATISMU', 'ATU HALO KA TRATA SERTIDAUN OBITU', '', '2022-06-09', 'Martinho Soares Locatelli', '9h - 12h e 14h - 17h (Segunda a Sexta)', 1),
(10, 'SERTIDAUN OBITU', 'ATU HALO KA TRATA DEKLARASAUN/REKERIMENTU', '', '2022-05-30', 'Alvario Soares', 'dgbgd', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbla_mensagem`
--

CREATE TABLE `tbla_mensagem` (
  `id_mensagem` int(11) NOT NULL,
  `naran` varchar(40) DEFAULT NULL,
  `nu_telfoni` varchar(20) DEFAULT NULL,
  `email` varchar(40) DEFAULT NULL,
  `mensagem` varchar(400) DEFAULT NULL,
  `data` date DEFAULT NULL,
  `sura` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbla_mensagem`
--

INSERT INTO `tbla_mensagem` (`id_mensagem`, `naran`, `nu_telfoni`, `email`, `mensagem`, `data`, `sura`) VALUES
(5, 'Tito dos Reis V.C. Guterres', '3452345', 'titoguterres.1405@gmail.com', 'Hau mak hakarak kandidadu ba', '2022-06-17', 1),
(6, 'Tito dos Reis V.C. Guterres', '73553458', 'titoguterres.1405@gmail.com', 'Ha\'u Hadia Sistema ', '2022-06-28', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbla_orario`
--

CREATE TABLE `tbla_orario` (
  `id_orario` int(11) NOT NULL,
  `orario_loron` varchar(50) DEFAULT NULL,
  `titulu` varchar(100) DEFAULT NULL,
  `deskrisaun` text DEFAULT NULL,
  `data_publika` date DEFAULT NULL,
  `user` varchar(50) DEFAULT NULL,
  `status` varchar(10) NOT NULL,
  `dadus_orario` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbla_orario`
--

INSERT INTO `tbla_orario` (`id_orario`, `orario_loron`, `titulu`, `deskrisaun`, `data_publika`, `user`, `status`, `dadus_orario`) VALUES
(1, 'Segunda-Feira to Sexta-Feira', 'Missa Dadersan', '<p>Missa sei hanesan bain bain ba dadersan nian</p>\r\n', '2022-06-29', 'Martinho Soares Locatelli', '', ''),
(2, 'ohin', 'Hahu ona', '<p>asdasd</p>\r\n', '2022-06-29', 'Alvario Soares', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `tbla_padre`
--

CREATE TABLE `tbla_padre` (
  `id_padre` int(2) NOT NULL,
  `naran_padre` varchar(70) DEFAULT NULL,
  `pdre_kategoria` varchar(70) DEFAULT NULL,
  `imagen` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbla_padre`
--

INSERT INTO `tbla_padre` (`id_padre`, `naran_padre`, `pdre_kategoria`, `imagen`) VALUES
(1, 'Tito dos Reis V.C. Guterres', 'Padre Paroco', ''),
(2, 'Pedro Abel Miguel Arcanjo', 'Padre Vigario', ''),
(3, 'Edgar Guterres Lemos', 'Padre Vigario', '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id_user` int(11) NOT NULL,
  `user_name` varchar(40) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`id_user`, `user_name`, `password`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbla_avizu`
--
ALTER TABLE `tbla_avizu`
  ADD PRIMARY KEY (`id_avizu`);

--
-- Indexes for table `tbla_kartorio`
--
ALTER TABLE `tbla_kartorio`
  ADD PRIMARY KEY (`id_kartorio`),
  ADD KEY `id_padre` (`id_padre`);

--
-- Indexes for table `tbla_mensagem`
--
ALTER TABLE `tbla_mensagem`
  ADD PRIMARY KEY (`id_mensagem`);

--
-- Indexes for table `tbla_orario`
--
ALTER TABLE `tbla_orario`
  ADD PRIMARY KEY (`id_orario`);

--
-- Indexes for table `tbla_padre`
--
ALTER TABLE `tbla_padre`
  ADD PRIMARY KEY (`id_padre`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbla_avizu`
--
ALTER TABLE `tbla_avizu`
  MODIFY `id_avizu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbla_kartorio`
--
ALTER TABLE `tbla_kartorio`
  MODIFY `id_kartorio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbla_mensagem`
--
ALTER TABLE `tbla_mensagem`
  MODIFY `id_mensagem` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbla_orario`
--
ALTER TABLE `tbla_orario`
  MODIFY `id_orario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbla_padre`
--
ALTER TABLE `tbla_padre`
  MODIFY `id_padre` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbla_kartorio`
--
ALTER TABLE `tbla_kartorio`
  ADD CONSTRAINT `tbla_kartorio_ibfk_1` FOREIGN KEY (`id_padre`) REFERENCES `tbla_padre` (`id_padre`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
