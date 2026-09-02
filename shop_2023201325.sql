-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 16, 2025 at 06:17 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `shop_2023201325`
--

-- --------------------------------------------------------

--
-- Table structure for table `akcije`
--

CREATE TABLE `akcije` (
  `ID_akcija` int(11) NOT NULL,
  `ID_proizvod` int(11) DEFAULT NULL,
  `ID_kategorija` int(11) DEFAULT NULL,
  `postotak` int(11) NOT NULL,
  `start_at` datetime NOT NULL,
  `end_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategorije`
--

CREATE TABLE `kategorije` (
  `ID_kategorija` int(11) NOT NULL,
  `naziv` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `korisnici`
--

CREATE TABLE `korisnici` (
  `ID_korisnik` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `lozinka` varchar(50) NOT NULL,
  `e-adresa` varchar(50) NOT NULL,
  `telefon` varchar(50) NOT NULL,
  `tip` enum('A','U') NOT NULL DEFAULT 'U',
  `aktivan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `korisnici`
--

INSERT INTO `korisnici` (`ID_korisnik`, `username`, `lozinka`, `e-adresa`, `telefon`, `tip`, `aktivan`) VALUES
(1, 'admin', 'admin', 'admin@gmail.com', '111222333', 'A', 1);

-- --------------------------------------------------------

--
-- Table structure for table `narudzbine`
--

CREATE TABLE `narudzbine` (
  `ID_narudzbina` int(11) NOT NULL,
  `ID_korisnika` int(11) NOT NULL,
  `datum` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `cena` int(11) NOT NULL,
  `adresa` varchar(50) NOT NULL,
  `status` enum('Y','N') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `proizvodi`
--

CREATE TABLE `proizvodi` (
  `ID_prozvod` int(11) NOT NULL,
  `ID_kategorija` int(11) NOT NULL,
  `ID_proizvodjac` int(11) NOT NULL,
  `naziv` varchar(50) NOT NULL,
  `cena` int(10) UNSIGNED DEFAULT NULL,
  `stanje` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `sifra_prozvoda` varchar(50) NOT NULL,
  `status` enum('Y','N') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `proizvodjaci`
--

CREATE TABLE `proizvodjaci` (
  `ID_proizvodjac` int(11) NOT NULL,
  `naziv` varchar(50) NOT NULL,
  `kontakt` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stavke_narudzbine`
--

CREATE TABLE `stavke_narudzbine` (
  `ID_stavke` int(11) NOT NULL,
  `ID_narudzbina` int(11) NOT NULL,
  `ID_proizvod` int(11) NOT NULL,
  `kolicina` int(11) NOT NULL,
  `cena` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `akcije`
--
ALTER TABLE `akcije`
  ADD PRIMARY KEY (`ID_akcija`),
  ADD KEY `akcija_proizvod_fk` (`ID_proizvod`),
  ADD KEY `akcija_kategorija_fk` (`ID_kategorija`);

--
-- Indexes for table `kategorije`
--
ALTER TABLE `kategorije`
  ADD PRIMARY KEY (`ID_kategorija`);

--
-- Indexes for table `korisnici`
--
ALTER TABLE `korisnici`
  ADD PRIMARY KEY (`ID_korisnik`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `narudzbine`
--
ALTER TABLE `narudzbine`
  ADD PRIMARY KEY (`ID_narudzbina`),
  ADD KEY `narudzbina_korisnik_fk` (`ID_korisnika`);

--
-- Indexes for table `proizvodi`
--
ALTER TABLE `proizvodi`
  ADD PRIMARY KEY (`ID_prozvod`),
  ADD KEY `proizvod_kategorija_fk` (`ID_kategorija`),
  ADD KEY `proizvod_proizvodjac_fk` (`ID_proizvodjac`);

--
-- Indexes for table `proizvodjaci`
--
ALTER TABLE `proizvodjaci`
  ADD PRIMARY KEY (`ID_proizvodjac`);

--
-- Indexes for table `stavke_narudzbine`
--
ALTER TABLE `stavke_narudzbine`
  ADD PRIMARY KEY (`ID_stavke`),
  ADD KEY `stavke_narudzbina_fk` (`ID_narudzbina`),
  ADD KEY `stavke_proizvod_fk` (`ID_proizvod`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `akcije`
--
ALTER TABLE `akcije`
  MODIFY `ID_akcija` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategorije`
--
ALTER TABLE `kategorije`
  MODIFY `ID_kategorija` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `korisnici`
--
ALTER TABLE `korisnici`
  MODIFY `ID_korisnik` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `narudzbine`
--
ALTER TABLE `narudzbine`
  MODIFY `ID_narudzbina` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `proizvodi`
--
ALTER TABLE `proizvodi`
  MODIFY `ID_prozvod` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `proizvodjaci`
--
ALTER TABLE `proizvodjaci`
  MODIFY `ID_proizvodjac` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stavke_narudzbine`
--
ALTER TABLE `stavke_narudzbine`
  MODIFY `ID_stavke` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `akcije`
--
ALTER TABLE `akcije`
  ADD CONSTRAINT `akcija_kategorija_fk` FOREIGN KEY (`ID_kategorija`) REFERENCES `kategorije` (`ID_kategorija`) ON UPDATE CASCADE,
  ADD CONSTRAINT `akcija_proizvod_fk` FOREIGN KEY (`ID_proizvod`) REFERENCES `proizvodi` (`ID_prozvod`) ON UPDATE CASCADE;

--
-- Constraints for table `narudzbine`
--
ALTER TABLE `narudzbine`
  ADD CONSTRAINT `narudzbina_korisnik_fk` FOREIGN KEY (`ID_korisnika`) REFERENCES `korisnici` (`ID_korisnik`) ON UPDATE CASCADE;

--
-- Constraints for table `proizvodi`
--
ALTER TABLE `proizvodi`
  ADD CONSTRAINT `proizvod_kategorija_fk` FOREIGN KEY (`ID_kategorija`) REFERENCES `kategorije` (`ID_kategorija`) ON UPDATE CASCADE,
  ADD CONSTRAINT `proizvod_proizvodjac_fk` FOREIGN KEY (`ID_proizvodjac`) REFERENCES `proizvodjaci` (`ID_proizvodjac`) ON UPDATE CASCADE;

--
-- Constraints for table `stavke_narudzbine`
--
ALTER TABLE `stavke_narudzbine`
  ADD CONSTRAINT `stavke_narudzbina_fk` FOREIGN KEY (`ID_narudzbina`) REFERENCES `narudzbine` (`ID_narudzbina`) ON UPDATE CASCADE,
  ADD CONSTRAINT `stavke_proizvod_fk` FOREIGN KEY (`ID_proizvod`) REFERENCES `proizvodi` (`ID_prozvod`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
