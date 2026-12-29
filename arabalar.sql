-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 18 Eki 2026, 13:49:40
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `araba_galerisi`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `arabalar`
--

CREATE TABLE `arabalar` (
  `id` int(11) NOT NULL,
  `marka` varchar(50) NOT NULL,
  `model` varchar(50) NOT NULL,
  `yil` int(11) NOT NULL,
  `fiyat` int(11) NOT NULL,
  `renk` varchar(40) NOT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

--
-- Tablo döküm verisi `arabalar`
--

INSERT INTO `arabalar` (`id`, `marka`, `model`, `yil`, `fiyat`, `renk`, `foto`) VALUES
(0, 'T10X', 'V2', 0, 2350000, 'Anadolu Kırmızısı', 'uploads/k_images.jpg'),
(0, 'T10X', 'V2', 0, 2350000, 'Gemlik Mavisi', 'uploads/mavi togg.jpg'),
(0, 'T10X', 'V2', 0, 2350000, 'Seyhan Beyazı', 'uploads/bimages.jpg'),
(0, 'T10X', 'V2', 0, 2350000, 'Oltu Siyahı', 'uploads/simages.jpg'),
(0, 'T10X', 'V2', 0, 2350000, 'Kula Grisi', 'uploads/gri.jpg'),
(0, 'T10X', 'V2', 0, 2350000, 'Kapadokya Beji', 'uploads/bej.jpg'),
(0, 'T10X', 'V2', 0, 2350000, 'Ayder Yeşili', 'uploads/togg-t10xin-ayder-yesiline-yogun-bir-ilginin-oldugunu-duyurdu-3-copy.jpg');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
