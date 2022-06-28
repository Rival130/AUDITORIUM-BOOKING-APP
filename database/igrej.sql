-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 28, 2022 at 02:15 PM
-- Server version: 10.1.38-MariaDB
-- PHP Version: 5.6.40

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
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
  `deskrisaun_avizu` text,
  `data_publika` date DEFAULT NULL,
  `user` varchar(50) DEFAULT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbla_avizu`
--

INSERT INTO `tbla_avizu` (`id_avizu`, `loron`, `titulu_avizu`, `deskrisaun_avizu`, `data_publika`, `user`, `status`) VALUES
(1, 'QUARTA - FEIRA', 'Missa Agradesimentu ba Sao Joao Baptista', '<p>Husi parokia hakarak foo hatene ba sarani sira katak iha loron Quarta Feira, 28 fulan junho sei iha misa agradesimentu ba Sao Joao Baptista ba komemorasaun loron mahein eskola sekundario Sao Joao Baptista.</p>\r\n', '2022-06-28', 'Alvario Soares', 'Avizu Geral'),
(2, 'SEGUNDA - FEIRA', 'Rejistrasaun ba SENOFA', '<p>Husi SEMINARIO MENOR NOSSA SENHORA DE FATIMA Balide ho biban ida ne&#39;e hakarak hato&#39;o ba sarani sira katak iha loron 03 fulan Jullu to&#39;o loron 5 fulan Jullu sei halo rejistrasaun/inskrisaun ba seminarista foun. Ba informasaun klaru bele hakat ba edifisiu SENOFA ou kontaktu ba numero tuir mai: +67075568940</p>\r\n', '2022-06-28', 'Alvario Soares', 'Avizu Geral'),
(3, 'TERCA - FEIRA', 'MIssa ba Festa Santa Maria Gorretti', '<p>Husi parokia hakarak hato&#39;o ba sarani sira katak iha loron tersa feira, 07 fulan jullu sei iha misa ba Komemorasaun Festa Santa Maria Goretti, oras tuku 5 lorokraik.</p>\r\n\r\n<p>MIsa sei selebra husi Padre Nelson.</p>\r\n', '2022-06-28', 'Alvario Soares', 'Avizu Geral'),
(4, 'QUARTA - FEIRA', 'Rertiru ba Fulan Jullu', '<p>Iha biban ida ne&#39;e husi parte parokia hakarak hato&#39;o ba sarani sira katak iha loron kuarta-feira, 8 fulan jullu sei iha retiru hamutuk ne&#39;ebe sei halo husi madre salesiana sira. Orariu ba retiru maka hanesan tuir mai:</p>\r\n\r\n<p>Loron: 08/07/2022</p>\r\n\r\n<p>Oras: Tuku 18:00 to&#39;o remata</p>\r\n\r\n<p>Fatin: Salao Parokial</p>\r\n\r\n<p>&nbsp;</p>\r\n', '2022-06-29', 'Alvario Soares', 'Avizu Jeral'),
(5, 'QUINTA - FEIRA', 'Konfraternidade ba Festa Komemorasaun Loron Santa Maria Goretti', '<p>Parokia hakarak konvida sarani sira mai hamutuk jantar kon fraternidade iha loron kinta feira, 9 fulan jullu 2022, iha salao parokial hafoin misa lororaik nian.</p>\r\n', '2022-06-30', 'Martinho Soares Locatelli', 'Avizu Jeral'),
(6, 'QUINTA - FEIRA', 'Limpeza Jeral', '<p>Husi parte parokia nian hakarak fo&#39;o avizu ba sarani sira hotu no grupu kartegorial sira hotu katak iha loron kinta feira, tuku 10 dader sei halo limpeza hamtuk iha aredores parokia hafoin misa diariu dader. Oras hahu&#39;u: tuku 8 dader.</p>\r\n', '2022-06-30', 'Alvario Soares', 'Avizu Jeral'),
(7, 'SEXTA - FEIRA', 'Promesa Apostulado da Oracao', '<p>Husi parte parokia hakarak hatoo ba Apostulado da Oracao foun sira katak iha loron Sesta Feira, 8 de Jullu 2022 katak misa no promesa sei hahu&#39;u tuku 8 dader.</p>\r\n', '2022-06-30', 'Alvario Soares', 'Avizu ba Kandidatu A');

-- --------------------------------------------------------

--
-- Table structure for table `tbla_kartorio`
--

CREATE TABLE `tbla_kartorio` (
  `id_kartorio` int(11) NOT NULL,
  `krtorio_knba` varchar(50) DEFAULT NULL,
  `krtorio_titulu` varchar(100) DEFAULT NULL,
  `krtorio_deskrisaun` text,
  `data_publika` date DEFAULT NULL,
  `user` varchar(50) NOT NULL,
  `h_atend` text,
  `id_padre` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbla_kartorio`
--

INSERT INTO `tbla_kartorio` (`id_kartorio`, `krtorio_knba`, `krtorio_titulu`, `krtorio_deskrisaun`, `data_publika`, `user`, `h_atend`, `id_padre`) VALUES
(3, 'SERTIDAUN OBITU', 'ATU HALO KA TRATA DEKLARASAUN/REKERIMENTU', '<p>Tratamentu ba seertidaun obitu bele halao lor-loron tuir orariu ne&#39;ebe publika.</p>\r\n\r\n<p>Responsavel atendimentu: Olgita Goncalves</p>\r\n', '2022-06-28', 'Martinho Soares Locatelli', '9h - 12h e 14h - 17h (Segunda a Sexta)', 1),
(9, 'SERTIDAUN BATISMU', 'ATU HALO KA TRATA SERTIDAUN OBITU', '<p>Tratamentu ba sertidaun batismu bele halao tuir loron ne&#39;ebe publika ona.</p>\r\n\r\n<p>Responsavel Atendimentu: Tito dos Reis V. C. Guterres</p>\r\n', '2022-06-09', 'Martinho Soares Locatelli', '9h - 12h e 14h - 17h (Segunda a Sexta)', 1),
(11, 'REJISTRASAUN MISSA', 'ATU HALO REJISTRASAUN MISSA', 'Rejistrasaun Misa privadu bele halao lor-loron iha kartoriu komesa husi oras tuku 8 dader tuir oras servisu', '2022-06-30', 'Alvario Soares', '8:00 - 12:00 kontinua fali 14:00 - 17:00', 1),
(12, 'DEKLARASAUN/REKERIMENTU', 'ATU HALO KA TRATA DEKLARASAUN/REKERIMENTU', '', '2022-06-28', 'Alvario Soares', '8:00 - 12:00 kontinua fali 14:00 - 17:00', 1);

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
  `deskrisaun` text,
  `data_publika` date DEFAULT NULL,
  `user` varchar(50) DEFAULT NULL,
  `status` varchar(10) NOT NULL,
  `dadus_orario` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbla_orario`
--

INSERT INTO `tbla_orario` (`id_orario`, `orario_loron`, `titulu`, `deskrisaun`, `data_publika`, `user`, `status`, `dadus_orario`) VALUES
(1, 'SEGUNDA-FEIRA', 'Missa Diariu (St. Elisabeth de Portugal)', '<p>Misa Diariu sei halao lor-loron oras tuku 6:30 dadeer.</p>\r\n\r\n<p>Ba sarani sira ho ne&#39;ebe lori intensaun bele mai hato&#39;o iha jelador antes de misa hahu&#39;u. Ba sira ne&#39;ebe mai tarde bele adia ba loron tuir mai</p>\r\n', '2022-07-02', 'Martinho Soares Locatelli', '', ''),
(2, 'TERCA - FEIRA', 'Missa Diariu (St. Antonio Maria Zacarias)', '', '2022-07-02', 'Alvario Soares', '', ''),
(3, 'QUARTA - FEIRA', 'Missa Diariu (St. Maria Goretti)', '<p>Misa Diariu sei halao lor-loron oras tuku 6:30 dadeer.</p>\r\n\r\n<p>Ba sarani sira ho ne&#39;ebe lori intensaun bele mai hato&#39;o iha jelador antes de misa hahu&#39;u. Ba sira ne&#39;ebe mai tarde bele adia ba loron tuir mai</p>\r\n', '2022-07-02', 'Alvario Soares', '', ''),
(4, 'QUINTA - FEIRA', 'Missa Diariu', '<p>Misa Diariu sei halao lor-loron oras tuku 6:30 dadeer.</p>\r\n\r\n<p>Ba sarani sira ho ne&#39;ebe lori intensaun bele mai hato&#39;o iha jelador antes de misa hahu&#39;u. Ba sira ne&#39;ebe mai tarde bele adia ba loron tuir mai</p>\r\n', '2022-07-02', 'Martinho Soares Locatelli', '', ''),
(5, 'SEXTA - FEIRA', 'Missa Diariu', '<p>Misa Diariu sei halao lor-loron oras tuku 6:30 dadeer.</p>\r\n\r\n<p>Ba sarani sira ho ne&#39;ebe lori intensaun bele mai hato&#39;o iha jelador antes de misa hahu&#39;u. Ba sira ne&#39;ebe mai tarde bele adia ba loron tuir mai</p>\r\n', '2022-07-02', 'Alvario Soares', '', ''),
(6, 'SABADO', 'Missa Diariu (St. Agustinho Zhao Rong no martir sira, St. Gregorio Grassi)', '<p>Misa Diariu sei halao lor-loron oras tuku 6:30 dadeer.</p>\r\n\r\n<p>Ba sarani sira ho ne&#39;ebe lori intensaun bele mai hato&#39;o iha jelador antes de misa hahu&#39;u. Ba sira ne&#39;ebe mai tarde bele adia ba loron tuir mai</p>\r\n', '2022-07-02', 'Martinho Soares Locatelli', '', ''),
(7, 'DOMINGO', 'Missa Domingo (Tempu Bai-bain)', '<p>Misa Domingo sei iha misa 5:</p>\r\n\r\n<ol>\r\n	<li>Primeira MIsa Tuku 7</li>\r\n	<li>Segunda Misa Tuku 9</li>\r\n	<li>Terseira Misa Tuku 11</li>\r\n	<li>Kuarta Misa Tuku 4</li>\r\n	<li>Kinta Misa Tuku 5</li>\r\n</ol>\r\n', '2022-07-02', 'Alvario Soares', '', '');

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
  MODIFY `id_avizu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbla_kartorio`
--
ALTER TABLE `tbla_kartorio`
  MODIFY `id_kartorio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tbla_mensagem`
--
ALTER TABLE `tbla_mensagem`
  MODIFY `id_mensagem` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbla_orario`
--
ALTER TABLE `tbla_orario`
  MODIFY `id_orario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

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
