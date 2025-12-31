-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 31, 2025 at 04:24 AM
-- Server version: 10.11.15-MariaDB-cll-lve
-- PHP Version: 8.4.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `aknoknqq_tipsmagic`
--

-- --------------------------------------------------------

--
-- Table structure for table `abouts`
--

CREATE TABLE `abouts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `abouts`
--

INSERT INTO `abouts` (`id`, `description`, `created_at`, `updated_at`) VALUES
(1, '<p><strong>Lorem Ipsum</strong> is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>', NULL, '2025-12-02 03:38:13');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Football', 'uploads/category/1763704118.png', '2025-09-25 10:33:56', '2025-11-21 00:18:38'),
(2, 'Cricket', 'uploads/category/1760362523.png', '2025-09-25 10:33:56', '2025-10-13 08:05:23'),
(3, 'Volleyball', 'uploads/category/1760362500.png', '2025-09-25 10:33:56', '2025-10-13 08:05:00'),
(4, 'Basketball', 'uploads/category/1760362477.png', '2025-09-25 10:33:56', '2025-10-13 08:04:37');

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `iso2` varchar(255) DEFAULT NULL,
  `dial_code` varchar(255) DEFAULT NULL,
  `flag` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`id`, `name`, `iso2`, `dial_code`, `flag`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Aruba', 'AW', '+297', 'https://flagcdn.com/48x36/aw.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(2, 'Afghanistan', 'AF', '+93', 'https://flagcdn.com/48x36/af.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(3, 'Angola', 'AO', '+244', 'https://flagcdn.com/48x36/ao.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(4, 'Anguilla', 'AI', '+1264', 'https://flagcdn.com/48x36/ai.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(5, 'Åland Islands', 'AX', '+35818', 'https://flagcdn.com/48x36/ax.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(6, 'Albania', 'AL', '+355', 'https://flagcdn.com/48x36/al.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(7, 'Andorra', 'AD', '+376', 'https://flagcdn.com/48x36/ad.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(8, 'United Arab Emirates', 'AE', '+971', 'https://flagcdn.com/48x36/ae.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(9, 'Argentina', 'AR', '+54', 'https://flagcdn.com/48x36/ar.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(10, 'Armenia', 'AM', '+374', 'https://flagcdn.com/48x36/am.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(11, 'American Samoa', 'AS', '+1684', 'https://flagcdn.com/48x36/as.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(13, 'French Southern and Antarctic Lands', 'TF', '+262', 'https://flagcdn.com/48x36/tf.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(14, 'Antigua and Barbuda', 'AG', '+1268', 'https://flagcdn.com/48x36/ag.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(15, 'Australia', 'AU', '+61', 'https://flagcdn.com/48x36/au.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(16, 'Austria', 'AT', '+43', 'https://flagcdn.com/48x36/at.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(17, 'Azerbaijan', 'AZ', '+994', 'https://flagcdn.com/48x36/az.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(18, 'Burundi', 'BI', '+257', 'https://flagcdn.com/48x36/bi.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(19, 'Belgium', 'BE', '+32', 'https://flagcdn.com/48x36/be.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(20, 'Benin', 'BJ', '+229', 'https://flagcdn.com/48x36/bj.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(21, 'Burkina Faso', 'BF', '+226', 'https://flagcdn.com/48x36/bf.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(22, 'Bangladesh', 'BD', '+880', 'https://flagcdn.com/48x36/bd.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(23, 'Bulgaria', 'BG', '+359', 'https://flagcdn.com/48x36/bg.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(24, 'Bahrain', 'BH', '+973', 'https://flagcdn.com/48x36/bh.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(25, 'Bahamas', 'BS', '+1242', 'https://flagcdn.com/48x36/bs.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(26, 'Bosnia and Herzegovina', 'BA', '+387', 'https://flagcdn.com/48x36/ba.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(27, 'Saint Barthélemy', 'BL', '+590', 'https://flagcdn.com/48x36/bl.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(28, 'Saint Helena, Ascension and Tristan da Cunha', 'SH', '+290', 'https://flagcdn.com/48x36/sh.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(29, 'Belarus', 'BY', '+375', 'https://flagcdn.com/48x36/by.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(30, 'Belize', 'BZ', '+501', 'https://flagcdn.com/48x36/bz.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(31, 'Bermuda', 'BM', '+1441', 'https://flagcdn.com/48x36/bm.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(32, 'Bolivia', 'BO', '+591', 'https://flagcdn.com/48x36/bo.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(33, 'Caribbean Netherlands', 'BQ', '+599', 'https://flagcdn.com/48x36/bq.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(34, 'Brazil', 'BR', '+55', 'https://flagcdn.com/48x36/br.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(35, 'Barbados', 'BB', '+1246', 'https://flagcdn.com/48x36/bb.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(36, 'Brunei', 'BN', '+673', 'https://flagcdn.com/48x36/bn.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(37, 'Bhutan', 'BT', '+975', 'https://flagcdn.com/48x36/bt.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(38, 'Bouvet Island', 'BV', '+47', 'https://flagcdn.com/48x36/bv.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(39, 'Botswana', 'BW', '+267', 'https://flagcdn.com/48x36/bw.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(40, 'Central African Republic', 'CF', '+236', 'https://flagcdn.com/48x36/cf.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(41, 'Canada', 'CA', '+1', 'https://flagcdn.com/48x36/ca.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(42, 'Cocos (Keeling) Islands', 'CC', '+61', 'https://flagcdn.com/48x36/cc.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(43, 'Switzerland', 'CH', '+41', 'https://flagcdn.com/48x36/ch.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(44, 'Chile', 'CL', '+56', 'https://flagcdn.com/48x36/cl.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(45, 'China', 'CN', '+86', 'https://flagcdn.com/48x36/cn.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(46, 'Ivory Coast', 'CI', '+225', 'https://flagcdn.com/48x36/ci.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(47, 'Cameroon', 'CM', '+237', 'https://flagcdn.com/48x36/cm.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(48, 'DR Congo', 'CD', '+243', 'https://flagcdn.com/48x36/cd.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(49, 'Republic of the Congo', 'CG', '+242', 'https://flagcdn.com/48x36/cg.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(50, 'Cook Islands', 'CK', '+682', 'https://flagcdn.com/48x36/ck.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(51, 'Colombia', 'CO', '+57', 'https://flagcdn.com/48x36/co.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(52, 'Comoros', 'KM', '+269', 'https://flagcdn.com/48x36/km.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(53, 'Cape Verde', 'CV', '+238', 'https://flagcdn.com/48x36/cv.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(54, 'Costa Rica', 'CR', '+506', 'https://flagcdn.com/48x36/cr.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(55, 'Cuba', 'CU', '+53', 'https://flagcdn.com/48x36/cu.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(56, 'Curaçao', 'CW', '+599', 'https://flagcdn.com/48x36/cw.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(57, 'Christmas Island', 'CX', '+61', 'https://flagcdn.com/48x36/cx.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(58, 'Cayman Islands', 'KY', '+1345', 'https://flagcdn.com/48x36/ky.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(59, 'Cyprus', 'CY', '+357', 'https://flagcdn.com/48x36/cy.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(60, 'Czechia', 'CZ', '+420', 'https://flagcdn.com/48x36/cz.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(61, 'Germany', 'DE', '+49', 'https://flagcdn.com/48x36/de.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(62, 'Djibouti', 'DJ', '+253', 'https://flagcdn.com/48x36/dj.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(63, 'Dominica', 'DM', '+1767', 'https://flagcdn.com/48x36/dm.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(64, 'Denmark', 'DK', '+45', 'https://flagcdn.com/48x36/dk.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(65, 'Dominican Republic', 'DO', '+1809', 'https://flagcdn.com/48x36/do.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(66, 'Algeria', 'DZ', '+213', 'https://flagcdn.com/48x36/dz.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(67, 'Ecuador', 'EC', '+593', 'https://flagcdn.com/48x36/ec.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(68, 'Egypt', 'EG', '+20', 'https://flagcdn.com/48x36/eg.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(69, 'Eritrea', 'ER', '+291', 'https://flagcdn.com/48x36/er.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(70, 'Western Sahara', 'EH', '+2125288', 'https://flagcdn.com/48x36/eh.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(71, 'Spain', 'ES', '+34', 'https://flagcdn.com/48x36/es.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(72, 'Estonia', 'EE', '+372', 'https://flagcdn.com/48x36/ee.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(73, 'Ethiopia', 'ET', '+251', 'https://flagcdn.com/48x36/et.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(74, 'Finland', 'FI', '+358', 'https://flagcdn.com/48x36/fi.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(75, 'Fiji', 'FJ', '+679', 'https://flagcdn.com/48x36/fj.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(76, 'Falkland Islands', 'FK', '+500', 'https://flagcdn.com/48x36/fk.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(77, 'France', 'FR', '+33', 'https://flagcdn.com/48x36/fr.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(78, 'Faroe Islands', 'FO', '+298', 'https://flagcdn.com/48x36/fo.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(79, 'Micronesia', 'FM', '+691', 'https://flagcdn.com/48x36/fm.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(80, 'Gabon', 'GA', '+241', 'https://flagcdn.com/48x36/ga.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(81, 'United Kingdom', 'GB', '+44', 'https://flagcdn.com/48x36/gb.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(82, 'Georgia', 'GE', '+995', 'https://flagcdn.com/48x36/ge.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(83, 'Guernsey', 'GG', '+44', 'https://flagcdn.com/48x36/gg.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(84, 'Ghana', 'GH', '+233', 'https://flagcdn.com/48x36/gh.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(85, 'Gibraltar', 'GI', '+350', 'https://flagcdn.com/48x36/gi.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(86, 'Guinea', 'GN', '+224', 'https://flagcdn.com/48x36/gn.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(87, 'Guadeloupe', 'GP', '+590', 'https://flagcdn.com/48x36/gp.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(88, 'Gambia', 'GM', '+220', 'https://flagcdn.com/48x36/gm.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(89, 'Guinea-Bissau', 'GW', '+245', 'https://flagcdn.com/48x36/gw.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(90, 'Equatorial Guinea', 'GQ', '+240', 'https://flagcdn.com/48x36/gq.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(91, 'Greece', 'GR', '+30', 'https://flagcdn.com/48x36/gr.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(92, 'Grenada', 'GD', '+1473', 'https://flagcdn.com/48x36/gd.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(93, 'Greenland', 'GL', '+299', 'https://flagcdn.com/48x36/gl.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(94, 'Guatemala', 'GT', '+502', 'https://flagcdn.com/48x36/gt.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(95, 'French Guiana', 'GF', '+594', 'https://flagcdn.com/48x36/gf.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(96, 'Guam', 'GU', '+1671', 'https://flagcdn.com/48x36/gu.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(97, 'Guyana', 'GY', '+592', 'https://flagcdn.com/48x36/gy.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(98, 'Hong Kong', 'HK', '+852', 'https://flagcdn.com/48x36/hk.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(99, 'Honduras', 'HN', '+504', 'https://flagcdn.com/48x36/hn.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(100, 'Croatia', 'HR', '+385', 'https://flagcdn.com/48x36/hr.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(101, 'Haiti', 'HT', '+509', 'https://flagcdn.com/48x36/ht.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(102, 'Hungary', 'HU', '+36', 'https://flagcdn.com/48x36/hu.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(103, 'Indonesia', 'ID', '+62', 'https://flagcdn.com/48x36/id.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(104, 'Isle of Man', 'IM', '+44', 'https://flagcdn.com/48x36/im.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(105, 'India', 'IN', '+91', 'https://flagcdn.com/48x36/in.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(106, 'British Indian Ocean Territory', 'IO', '+246', 'https://flagcdn.com/48x36/io.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(107, 'Ireland', 'IE', '+353', 'https://flagcdn.com/48x36/ie.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(108, 'Iran', 'IR', '+98', 'https://flagcdn.com/48x36/ir.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(109, 'Iraq', 'IQ', '+964', 'https://flagcdn.com/48x36/iq.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(110, 'Iceland', 'IS', '+354', 'https://flagcdn.com/48x36/is.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(111, 'Israel', 'IL', '+972', 'https://flagcdn.com/48x36/il.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(112, 'Italy', 'IT', '+39', 'https://flagcdn.com/48x36/it.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(113, 'Jamaica', 'JM', '+1876', 'https://flagcdn.com/48x36/jm.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(114, 'Jersey', 'JE', '+44', 'https://flagcdn.com/48x36/je.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(115, 'Jordan', 'JO', '+962', 'https://flagcdn.com/48x36/jo.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(116, 'Japan', 'JP', '+81', 'https://flagcdn.com/48x36/jp.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(117, 'Kazakhstan', 'KZ', '+76', 'https://flagcdn.com/48x36/kz.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(118, 'Kenya', 'KE', '+254', 'https://flagcdn.com/48x36/ke.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(119, 'Kyrgyzstan', 'KG', '+996', 'https://flagcdn.com/48x36/kg.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(120, 'Cambodia', 'KH', '+855', 'https://flagcdn.com/48x36/kh.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(121, 'Kiribati', 'KI', '+686', 'https://flagcdn.com/48x36/ki.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(122, 'Saint Kitts and Nevis', 'KN', '+1869', 'https://flagcdn.com/48x36/kn.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(123, 'South Korea', 'KR', '+82', 'https://flagcdn.com/48x36/kr.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(124, 'Kosovo', 'XK', '+383', 'https://flagcdn.com/48x36/xk.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(125, 'Kuwait', 'KW', '+965', 'https://flagcdn.com/48x36/kw.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(126, 'Laos', 'LA', '+856', 'https://flagcdn.com/48x36/la.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(127, 'Lebanon', 'LB', '+961', 'https://flagcdn.com/48x36/lb.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(128, 'Liberia', 'LR', '+231', 'https://flagcdn.com/48x36/lr.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(129, 'Libya', 'LY', '+218', 'https://flagcdn.com/48x36/ly.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(130, 'Saint Lucia', 'LC', '+1758', 'https://flagcdn.com/48x36/lc.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(131, 'Liechtenstein', 'LI', '+423', 'https://flagcdn.com/48x36/li.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(132, 'Sri Lanka', 'LK', '+94', 'https://flagcdn.com/48x36/lk.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(133, 'Lesotho', 'LS', '+266', 'https://flagcdn.com/48x36/ls.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(134, 'Lithuania', 'LT', '+370', 'https://flagcdn.com/48x36/lt.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(135, 'Luxembourg', 'LU', '+352', 'https://flagcdn.com/48x36/lu.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(136, 'Latvia', 'LV', '+371', 'https://flagcdn.com/48x36/lv.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(137, 'Macau', 'MO', '+853', 'https://flagcdn.com/48x36/mo.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(138, 'Saint Martin', 'MF', '+590', 'https://flagcdn.com/48x36/mf.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(139, 'Morocco', 'MA', '+212', 'https://flagcdn.com/48x36/ma.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(140, 'Monaco', 'MC', '+377', 'https://flagcdn.com/48x36/mc.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(141, 'Moldova', 'MD', '+373', 'https://flagcdn.com/48x36/md.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(142, 'Madagascar', 'MG', '+261', 'https://flagcdn.com/48x36/mg.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(143, 'Maldives', 'MV', '+960', 'https://flagcdn.com/48x36/mv.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(144, 'Mexico', 'MX', '+52', 'https://flagcdn.com/48x36/mx.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(145, 'Marshall Islands', 'MH', '+692', 'https://flagcdn.com/48x36/mh.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(146, 'North Macedonia', 'MK', '+389', 'https://flagcdn.com/48x36/mk.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(147, 'Mali', 'ML', '+223', 'https://flagcdn.com/48x36/ml.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(148, 'Malta', 'MT', '+356', 'https://flagcdn.com/48x36/mt.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(149, 'Myanmar', 'MM', '+95', 'https://flagcdn.com/48x36/mm.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(150, 'Montenegro', 'ME', '+382', 'https://flagcdn.com/48x36/me.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(151, 'Mongolia', 'MN', '+976', 'https://flagcdn.com/48x36/mn.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(152, 'Northern Mariana Islands', 'MP', '+1670', 'https://flagcdn.com/48x36/mp.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(153, 'Mozambique', 'MZ', '+258', 'https://flagcdn.com/48x36/mz.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(154, 'Mauritania', 'MR', '+222', 'https://flagcdn.com/48x36/mr.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(155, 'Montserrat', 'MS', '+1664', 'https://flagcdn.com/48x36/ms.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(156, 'Martinique', 'MQ', '+596', 'https://flagcdn.com/48x36/mq.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(157, 'Mauritius', 'MU', '+230', 'https://flagcdn.com/48x36/mu.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(158, 'Malawi', 'MW', '+265', 'https://flagcdn.com/48x36/mw.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(159, 'Malaysia', 'MY', '+60', 'https://flagcdn.com/48x36/my.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(160, 'Mayotte', 'YT', '+262', 'https://flagcdn.com/48x36/yt.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(161, 'Namibia', 'NA', '+264', 'https://flagcdn.com/48x36/na.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(162, 'New Caledonia', 'NC', '+687', 'https://flagcdn.com/48x36/nc.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(163, 'Niger', 'NE', '+227', 'https://flagcdn.com/48x36/ne.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(164, 'Norfolk Island', 'NF', '+672', 'https://flagcdn.com/48x36/nf.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(165, 'Nigeria', 'NG', '+234', 'https://flagcdn.com/48x36/ng.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(166, 'Nicaragua', 'NI', '+505', 'https://flagcdn.com/48x36/ni.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(167, 'Niue', 'NU', '+683', 'https://flagcdn.com/48x36/nu.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(168, 'Netherlands', 'NL', '+31', 'https://flagcdn.com/48x36/nl.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(169, 'Norway', 'NO', '+47', 'https://flagcdn.com/48x36/no.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(170, 'Nepal', 'NP', '+977', 'https://flagcdn.com/48x36/np.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(171, 'Nauru', 'NR', '+674', 'https://flagcdn.com/48x36/nr.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(172, 'New Zealand', 'NZ', '+64', 'https://flagcdn.com/48x36/nz.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(173, 'Oman', 'OM', '+968', 'https://flagcdn.com/48x36/om.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(174, 'Pakistan', 'PK', '+92', 'https://flagcdn.com/48x36/pk.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(175, 'Panama', 'PA', '+507', 'https://flagcdn.com/48x36/pa.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(176, 'Pitcairn Islands', 'PN', '+64', 'https://flagcdn.com/48x36/pn.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(177, 'Peru', 'PE', '+51', 'https://flagcdn.com/48x36/pe.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(178, 'Philippines', 'PH', '+63', 'https://flagcdn.com/48x36/ph.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(179, 'Palau', 'PW', '+680', 'https://flagcdn.com/48x36/pw.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(180, 'Papua New Guinea', 'PG', '+675', 'https://flagcdn.com/48x36/pg.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(181, 'Poland', 'PL', '+48', 'https://flagcdn.com/48x36/pl.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(182, 'Puerto Rico', 'PR', '+1787', 'https://flagcdn.com/48x36/pr.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(183, 'North Korea', 'KP', '+850', 'https://flagcdn.com/48x36/kp.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(184, 'Portugal', 'PT', '+351', 'https://flagcdn.com/48x36/pt.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(185, 'Paraguay', 'PY', '+595', 'https://flagcdn.com/48x36/py.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(186, 'Palestine', 'PS', '+970', 'https://flagcdn.com/48x36/ps.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(187, 'French Polynesia', 'PF', '+689', 'https://flagcdn.com/48x36/pf.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(188, 'Qatar', 'QA', '+974', 'https://flagcdn.com/48x36/qa.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(189, 'Réunion', 'RE', '+262', 'https://flagcdn.com/48x36/re.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(190, 'Romania', 'RO', '+40', 'https://flagcdn.com/48x36/ro.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(191, 'Russia', 'RU', '+73', 'https://flagcdn.com/48x36/ru.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(192, 'Rwanda', 'RW', '+250', 'https://flagcdn.com/48x36/rw.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(193, 'Saudi Arabia', 'SA', '+966', 'https://flagcdn.com/48x36/sa.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(194, 'Sudan', 'SD', '+249', 'https://flagcdn.com/48x36/sd.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(195, 'Senegal', 'SN', '+221', 'https://flagcdn.com/48x36/sn.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(196, 'Singapore', 'SG', '+65', 'https://flagcdn.com/48x36/sg.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(197, 'South Georgia', 'GS', '+500', 'https://flagcdn.com/48x36/gs.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(198, 'Svalbard and Jan Mayen', 'SJ', '+4779', 'https://flagcdn.com/48x36/sj.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(199, 'Solomon Islands', 'SB', '+677', 'https://flagcdn.com/48x36/sb.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(200, 'Sierra Leone', 'SL', '+232', 'https://flagcdn.com/48x36/sl.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(201, 'El Salvador', 'SV', '+503', 'https://flagcdn.com/48x36/sv.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(202, 'San Marino', 'SM', '+378', 'https://flagcdn.com/48x36/sm.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(203, 'Somalia', 'SO', '+252', 'https://flagcdn.com/48x36/so.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(204, 'Saint Pierre and Miquelon', 'PM', '+508', 'https://flagcdn.com/48x36/pm.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(205, 'Serbia', 'RS', '+381', 'https://flagcdn.com/48x36/rs.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(206, 'South Sudan', 'SS', '+211', 'https://flagcdn.com/48x36/ss.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(207, 'São Tomé and Príncipe', 'ST', '+239', 'https://flagcdn.com/48x36/st.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(208, 'Suriname', 'SR', '+597', 'https://flagcdn.com/48x36/sr.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(209, 'Slovakia', 'SK', '+421', 'https://flagcdn.com/48x36/sk.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(210, 'Slovenia', 'SI', '+386', 'https://flagcdn.com/48x36/si.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(211, 'Sweden', 'SE', '+46', 'https://flagcdn.com/48x36/se.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(212, 'Eswatini', 'SZ', '+268', 'https://flagcdn.com/48x36/sz.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(213, 'Sint Maarten', 'SX', '+1721', 'https://flagcdn.com/48x36/sx.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(214, 'Seychelles', 'SC', '+248', 'https://flagcdn.com/48x36/sc.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(215, 'Syria', 'SY', '+963', 'https://flagcdn.com/48x36/sy.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(216, 'Turks and Caicos Islands', 'TC', '+1649', 'https://flagcdn.com/48x36/tc.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(217, 'Chad', 'TD', '+235', 'https://flagcdn.com/48x36/td.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(218, 'Togo', 'TG', '+228', 'https://flagcdn.com/48x36/tg.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(219, 'Thailand', 'TH', '+66', 'https://flagcdn.com/48x36/th.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(220, 'Tajikistan', 'TJ', '+992', 'https://flagcdn.com/48x36/tj.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(221, 'Tokelau', 'TK', '+690', 'https://flagcdn.com/48x36/tk.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(222, 'Turkmenistan', 'TM', '+993', 'https://flagcdn.com/48x36/tm.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(223, 'Timor-Leste', 'TL', '+670', 'https://flagcdn.com/48x36/tl.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(224, 'Tonga', 'TO', '+676', 'https://flagcdn.com/48x36/to.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(225, 'Trinidad and Tobago', 'TT', '+1868', 'https://flagcdn.com/48x36/tt.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(226, 'Tunisia', 'TN', '+216', 'https://flagcdn.com/48x36/tn.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(227, 'Turkey', 'TR', '+90', 'https://flagcdn.com/48x36/tr.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(228, 'Tuvalu', 'TV', '+688', 'https://flagcdn.com/48x36/tv.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(229, 'Taiwan', 'TW', '+886', 'https://flagcdn.com/48x36/tw.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(230, 'Tanzania', 'TZ', '+255', 'https://flagcdn.com/48x36/tz.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(231, 'Uganda', 'UG', '+256', 'https://flagcdn.com/48x36/ug.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(232, 'Ukraine', 'UA', '+380', 'https://flagcdn.com/48x36/ua.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(233, 'United States Minor Outlying Islands', 'UM', '+268', 'https://flagcdn.com/48x36/um.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(234, 'Uruguay', 'UY', '+598', 'https://flagcdn.com/48x36/uy.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(235, 'United States', 'US', '+1201', 'https://flagcdn.com/48x36/us.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(236, 'Uzbekistan', 'UZ', '+998', 'https://flagcdn.com/48x36/uz.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(237, 'Vatican City', 'VA', '+3906698', 'https://flagcdn.com/48x36/va.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(238, 'Saint Vincent and the Grenadines', 'VC', '+1784', 'https://flagcdn.com/48x36/vc.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(239, 'Venezuela', 'VE', '+58', 'https://flagcdn.com/48x36/ve.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(240, 'British Virgin Islands', 'VG', '+1284', 'https://flagcdn.com/48x36/vg.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(241, 'United States Virgin Islands', 'VI', '+1340', 'https://flagcdn.com/48x36/vi.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(242, 'Vietnam', 'VN', '+84', 'https://flagcdn.com/48x36/vn.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(243, 'Vanuatu', 'VU', '+678', 'https://flagcdn.com/48x36/vu.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(244, 'Wallis and Futuna', 'WF', '+681', 'https://flagcdn.com/48x36/wf.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(245, 'Samoa', 'WS', '+685', 'https://flagcdn.com/48x36/ws.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(246, 'Yemen', 'YE', '+967', 'https://flagcdn.com/48x36/ye.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(247, 'South Africa', 'ZA', '+27', 'https://flagcdn.com/48x36/za.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(248, 'Zambia', 'ZM', '+260', 'https://flagcdn.com/48x36/zm.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16'),
(249, 'Zimbabwe', 'ZW', '+263', 'https://flagcdn.com/48x36/zw.png', 1, '2025-12-05 06:36:16', '2025-12-05 06:36:16');

-- --------------------------------------------------------

--
-- Table structure for table `create_events`
--

CREATE TABLE `create_events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `event_name` varchar(255) DEFAULT NULL,
  `dateandtime` datetime DEFAULT NULL,
  `team_A` varchar(255) DEFAULT NULL,
  `team_B` varchar(255) DEFAULT NULL,
  `flag` varchar(255) DEFAULT NULL,
  `country_code` varchar(255) DEFAULT NULL,
  `country_name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `create_events`
--

INSERT INTO `create_events` (`id`, `category_id`, `event_name`, `dateandtime`, `team_A`, `team_B`, `flag`, `country_code`, `country_name`, `created_at`, `updated_at`) VALUES
(1, 2, 'ICC World Cup 2025', '2025-12-24 18:17:01', 'India', 'Pakistan', 'https://flagcdn.com/48x36/in.png', '+91', 'India', '2025-12-18 17:47:03', '2025-12-18 17:56:39'),
(2, 2, 'ICC World Cup 2025', '2025-12-26 19:11:53', 'India', 'Afghanistan', 'https://flagcdn.com/48x36/in.png', '+91', 'India', '2025-12-18 18:41:55', '2025-12-18 18:41:55'),
(3, 3, 'Women Basket World Cup', '2025-12-20 10:30:30', 'Afghanistan', 'India', 'https://flagcdn.com/48x36/af.png', '+93', 'Afghanistan', '2025-12-19 10:00:32', '2025-12-19 10:00:32');

-- --------------------------------------------------------

--
-- Table structure for table `device_infos`
--

CREATE TABLE `device_infos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `fcm_token` varchar(255) DEFAULT NULL,
  `device_type` varchar(255) DEFAULT NULL,
  `device_id` varchar(255) DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `device_infos`
--

INSERT INTO `device_infos` (`id`, `user_id`, `fcm_token`, `device_type`, `device_id`, `role`, `created_at`, `updated_at`) VALUES
(7, 3, 'abcdefg', 'android', '12345', NULL, '2025-12-19 10:47:01', '2025-12-19 10:47:01'),
(8, 2, 'abcd', 'android', 'abcd', 'tipster', '2025-12-19 10:55:51', '2025-12-19 10:55:51'),
(10, 4, 'abcd', 'android', 'abcd', 'tipster', '2025-12-19 11:07:02', '2025-12-19 11:07:02'),
(13, 6, 'abcd', 'android', 'abcd', NULL, '2025-12-19 15:19:50', '2025-12-19 15:19:50'),
(24, 8, 'abcdefg', 'android', '12345', NULL, '2025-12-24 10:30:52', '2025-12-24 10:30:52'),
(26, 8, 'abcd', 'android', 'abcd', NULL, '2025-12-24 12:40:16', '2025-12-24 12:40:16'),
(30, 9, 'abcdefg', 'android', '12345', NULL, '2025-12-25 16:45:44', '2025-12-25 16:45:44'),
(48, 5, 'abcd', 'android', 'abcd', NULL, '2025-12-31 10:51:01', '2025-12-31 10:51:01');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `dateandtime` datetime DEFAULT NULL,
  `category` bigint(20) UNSIGNED NOT NULL,
  `odds` varchar(255) DEFAULT NULL,
  `market_tip` varchar(255) DEFAULT NULL,
  `tip` varchar(255) DEFAULT NULL,
  `tipster_id` bigint(20) UNSIGNED NOT NULL,
  `team_A` varchar(255) DEFAULT NULL,
  `team_B` varchar(255) DEFAULT NULL,
  `tip_type` varchar(255) DEFAULT NULL,
  `country_code` varchar(255) DEFAULT NULL,
  `country_name` varchar(255) DEFAULT NULL,
  `flag` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0 COMMENT 'pending=0,won=1,loss=2,draw=3',
  `payment_status` tinyint(1) NOT NULL DEFAULT 0,
  `is_approve` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `dateandtime`, `category`, `odds`, `market_tip`, `tip`, `tipster_id`, `team_A`, `team_B`, `tip_type`, `country_code`, `country_name`, `flag`, `status`, `payment_status`, `is_approve`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'test', '2025-12-29 00:00:00', 4, '1.9', 'test market tip-1', 'Team A will  win today', 4, 'test A', 'test B', 'Free', '+91', 'India', 'https://flagcdn.com/48x36/in.png', 1, 0, 1, '2025-12-19 11:07:21', '2025-12-19 11:07:21', NULL),
(2, 'test', '2025-12-31 00:00:00', 4, '1.9', 'test market tip-2', 'Team A will  win today', 4, 'pakistan', 'bangladesh', 'Free', '+91', 'India', 'https://flagcdn.com/48x36/in.png', 1, 0, 1, '2025-12-19 11:08:17', '2025-12-19 11:08:17', NULL),
(3, 'test', '2025-12-31 00:00:00', 4, '1.9', 'test market tip-3', 'Team A will  win today', 4, 'pakistan', 'bangladesh', 'Free', '+91', 'India', 'https://flagcdn.com/48x36/in.png', 0, 0, 1, '2025-12-19 13:59:53', '2025-12-19 13:59:53', NULL),
(4, 'India ka match', '2025-12-31 12:54:30', 2, '2.3', 'test market tip-4', 'this is my today tip  dec 19 2025', 4, 'team A', 'team b', 'Free', '+91', 'India', 'https://flagcdn.com/48x36/in.png', 0, 0, 1, '2025-12-19 17:12:39', '2025-12-19 17:28:38', NULL),
(5, 'title', '2025-12-23 12:52:00', 2, '1.0', 'mark', 'Tip', 5, 'a', 'a', 'Free', '+213', NULL, 'https://flagcdn.com/48x36/dz.png', 0, 0, 1, '2025-12-23 12:24:28', '2025-12-26 11:36:15', NULL),
(6, 'ICC World Cup 2025', '2025-12-24 18:17:01', 1, '1.0', 'mar', 'Tip', 5, 'India', 'Pakistan', 'Free', '+91', NULL, 'https://flagcdn.com/48x36/in.png', 0, 0, 1, '2025-12-23 12:29:29', '2025-12-26 11:36:12', NULL),
(7, 'tt', '2025-12-23 13:24:00', 2, '1.0', 'Cricket market tip', 'Tip', 5, 'a', 'a', 'Free', '+35818', 'Åland Islands', 'https://flagcdn.com/48x36/ax.png', 0, 0, 1, '2025-12-23 12:55:16', '2025-12-26 11:36:10', NULL),
(8, 'geg', '2025-12-23 15:01:00', 2, '1.0', 'Cricket market tip', 'Vh', 5, 'a', 'a', 'Free', '+35818', 'Åland Islands', 'https://flagcdn.com/48x36/ax.png', 0, 0, 1, '2025-12-23 14:32:38', '2025-12-26 11:36:08', NULL),
(9, 'geg', '2025-12-23 15:01:00', 2, '1.0', 'Cricket market tip', 'Vh', 5, 'a', 'a', 'Free', '+35818', 'Åland Islands', 'https://flagcdn.com/48x36/ax.png', 0, 0, 1, '2025-12-23 14:33:32', '2025-12-26 11:36:05', NULL),
(10, 'ICC World Cup 2025', '2025-12-26 19:11:53', 2, '1.0', 'Cricket market tip', 'Xe', 5, 'India', 'Afghanistan', 'Free', '+91', 'India', 'https://flagcdn.com/48x36/in.png', 1, 0, 1, '2025-12-23 14:35:16', '2025-12-23 16:40:20', NULL),
(14, 'test', '2025-12-25 13:28:00', 3, '1.0', 'Volleyball market tip', 'Tips New', 5, 'navneet', 'navneet', 'Free', '+91', 'India', 'https://flagcdn.com/48x36/in.png', 0, 0, 1, '2025-12-25 12:59:14', '2025-12-26 11:35:54', NULL),
(18, 'testmatch dec262025', '2025-12-31 12:54:30', 2, '4.5', 'market tip', 'this is my today tip  dec 26 2025', 4, 'team A', 'team B', 'Free', '+91', 'India', 'https://flagcdn.com/48x36/in.png', 0, 0, 0, '2025-12-26 11:14:14', '2025-12-26 11:14:14', NULL),
(24, 'testmatch dec262025', '2025-12-31 12:54:30', 3, '4.5', 'market tip', 'this is my today tip  dec 26 2025', 4, 'team A', 'team B', 'Free', '+91', 'India', 'https://flagcdn.com/48x36/in.png', 0, 0, 0, '2025-12-26 11:22:57', '2025-12-26 11:22:57', NULL),
(29, 'com test', '2025-12-26 11:59:00', 1, '1.0', 'hii', 'Hdhd', 5, 'rj', 'rj', 'Free', '+91', 'India', 'https://flagcdn.com/48x36/in.png', 2, 0, 1, '2025-12-26 11:26:18', '2025-12-26 11:36:32', NULL),
(30, 'com test', '2025-12-26 11:59:00', 1, '1.0', 'fugu', 'Ggh', 5, 'rj', 'rj', 'Free', '+91', 'India', 'https://flagcdn.com/48x36/in.png', 1, 0, 1, '2025-12-26 11:31:15', '2025-12-26 17:34:34', NULL),
(31, 'Greek Super League', '2025-12-27 12:00:00', 1, '1.69', 'O/U 2.5 goals', 'Over 2.5 Goals', 5, 'Panathinaikos', 'Panathinaikos', 'Free', '+30', 'Greece', 'https://flagcdn.com/48x36/gr.png', 0, 0, 0, '2025-12-26 15:16:32', '2025-12-26 15:39:26', NULL),
(32, 'GREEK SUPER LEAGUE', '2025-12-26 12:00:00', 1, '1.33', 'Over/Under 1.5 Goals', 'O1.5 Goals0', 5, 'Panathinaikos', 'Panathinaikos', 'Free', '+30', 'Greece', 'https://flagcdn.com/48x36/gr.png', 0, 0, 0, '2025-12-26 15:36:57', '2025-12-26 16:20:26', NULL),
(33, 'ipl2025', '2025-12-26 18:12:00', 2, '2.2', 'Cricket market tip', 'Ind Win', 7, 'ind', 'ind', 'Free', '+91', 'India', 'https://flagcdn.com/48x36/in.png', 0, 0, 1, '2025-12-26 17:42:32', '2025-12-26 17:42:53', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_07_04_061150_create_blogs_table', 1),
(5, '2025_07_04_094948_create_images_table', 2),
(6, '2025_07_04_115613_create_works_table', 3),
(7, '2025_07_07_060943_create_work_categories_table', 4),
(8, '2025_07_07_063227_add_work_category_id_to_works_table', 5),
(9, '2025_07_07_063638_drop_name__from_works_table', 6),
(10, '2025_07_07_065844_create_technologies_table', 7),
(11, '2025_07_08_052255_add_website_url_to_works_name', 8),
(12, '2025_07_08_052327_add_ios_url_to_works_name', 8),
(13, '2025_07_08_052402_add_android_url_to_works_name', 8),
(14, '2025_07_08_091548_create_blog_categories_table', 9),
(15, '2025_07_08_092152_add_blog_category_id_to_blogs_table', 10),
(16, '2025_07_08_092758_drop_name_from_blogs_table', 11),
(17, '2025_07_08_111451_create_contacts_table', 11),
(18, '2025_07_08_123452_create_admin_contacts_table', 12),
(19, '2025_07_09_045741_create_faqs_table', 13),
(20, '2025_07_09_085018_create_abouts_table', 14),
(21, '2025_07_09_101954_add_video_to_about_table', 15),
(22, '2025_07_09_104800_add_title_1_to_abouts_table', 16),
(23, '2025_07_09_104936_add_description_1_to_abouts_table', 16),
(24, '2025_07_09_105149_create_about_descriptions_table', 17),
(25, '2025_07_09_111234_create_services_table', 18),
(26, '2025_07_09_111731_create_service_categories_table', 19),
(27, '2025_07_10_073223_create_vacancies_table', 20),
(28, '2025_07_10_084801_create_moments_table', 21),
(29, '2025_07_10_100946_add_image_first_title_to_moments_table', 22),
(30, '2025_07_10_101104_add_image_second_title_to_moments_table', 22),
(31, '2025_07_10_101151_add_image_third_title_to_moments_table', 23),
(32, '2025_07_10_113706_create_testimonials_table', 24),
(33, '2025_07_11_045451_drop_name_from_blogs_table', 25),
(34, '2025_07_11_060540_create_carriers_table', 26),
(35, '2025_07_11_134243_add_status_to_vacancies_table', 27),
(36, '2025_07_29_132409_create_emails_table', 28),
(37, '2025_07_31_135443_add_access_type_to_emails_table', 29),
(38, '2025_07_31_135613_add_access_type_to_emails_table', 29),
(39, '2025_09_24_125137_create_personal_access_tokens_table', 30),
(40, '2025_09_24_133053_create_device_infos_table', 31),
(41, '2025_09_25_053753_create_password_resets_table', 32),
(42, '2025_09_25_073016_create_plans_table', 33),
(43, '2025_09_25_102643_create_categories_table', 34),
(44, '2025_09_25_132506_create_events_table', 35),
(45, '2025_09_26_103456_create_terms_table', 36),
(46, '2025_09_26_105728_create_privacies_table', 37),
(47, '2025_09_29_130404_create_tips_table', 38),
(48, '2025_10_06_085053_create_countries_table', 39),
(49, '2025_10_06_105055_create_subscriptions_table', 40),
(50, '2025_10_15_053435_create_transactions_table', 41),
(51, '2025_10_15_120505_remove_unique_from_users_email', 42),
(52, '2025_10_29_105645_create_create_events_table', 43),
(53, '2025_10_31_050204_create_store_subscriptions_table', 44),
(54, '2025_11_18_133108_create_tipster_own_subscriptions_table', 45),
(55, '2025_11_27_050632_rename_name_to_first_name_in_users_table', 46),
(56, '2025_12_02_075522_create_abouts_table', 47),
(57, '2025_12_05_115623_create_countries_table', 48),
(58, '2025_12_22_070704_create_unlock_accesses_table', 49);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `otp` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `phone`, `otp`, `created_at`, `updated_at`) VALUES
(3, '8878804624', '819432', '2025-12-25 12:26:04', NULL),
(4, '8085106082', '575954', '2025-12-25 12:27:43', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\User', 2, 'API TOKEN', 'fa613b6c3aefd496a9188698460f9618c7e5485d5c02d8d118547a032333e847', '[\"*\"]', NULL, NULL, '2025-12-18 12:39:53', '2025-12-18 12:39:53'),
(2, 'App\\Models\\User', 2, 'API TOKEN', 'fcf2901e2d0adfeef1db64fb47c3415febae8c9edc7ed5194d67782b123347c9', '[\"*\"]', '2025-12-18 14:19:28', NULL, '2025-12-18 12:41:16', '2025-12-18 14:19:28'),
(3, 'App\\Models\\User', 2, 'API TOKEN', '0b7640f24981cc21e9c340a1f3e8189c4b906916ad5e8712bca48f24f0787ec1', '[\"*\"]', NULL, NULL, '2025-12-18 18:14:05', '2025-12-18 18:14:05'),
(4, 'App\\Models\\User', 2, 'API TOKEN', 'cd620078fe14d3ea41d260066d8eacd676f2bdcea180e73defa54a5282c70771', '[\"*\"]', '2025-12-18 18:24:42', NULL, '2025-12-18 18:23:16', '2025-12-18 18:24:42'),
(5, 'App\\Models\\User', 2, 'API TOKEN', 'f52abe3e7bdd49c15bc9cb1c074b6a3e1a0d9b01fc7d209ce48f826ab613b061', '[\"*\"]', '2025-12-19 10:13:29', NULL, '2025-12-18 18:25:00', '2025-12-19 10:13:29'),
(6, 'App\\Models\\User', 2, 'API TOKEN', '19eaf059bd31d9af52fd9823a71ed5929106dfb3d530828d96e109a94335f2c9', '[\"*\"]', '2025-12-19 10:11:46', NULL, '2025-12-19 10:08:53', '2025-12-19 10:11:46'),
(11, 'App\\Models\\User', 3, 'API TOKEN', '6cafe5a3a29094be0b570c09d1a71a664b327e0b533c317c636279d507c5507e', '[\"*\"]', '2025-12-19 10:47:02', NULL, '2025-12-19 10:47:01', '2025-12-19 10:47:02'),
(12, 'App\\Models\\User', 2, 'API TOKEN', 'c1107398a7529df43e2f1b8d42b19a49aae43c7614d140582f8b0867a78a3581', '[\"*\"]', '2025-12-19 10:58:17', NULL, '2025-12-19 10:55:51', '2025-12-19 10:58:17'),
(14, 'App\\Models\\User', 4, 'API TOKEN', '1aee6925ef0e1f8d631dcc0da2fe2b9b930bce217c239f1f3dcca743853ea08c', '[\"*\"]', '2025-12-19 13:59:53', NULL, '2025-12-19 11:07:02', '2025-12-19 13:59:53'),
(15, 'App\\Models\\User', 5, 'API TOKEN', '5e7917fa6fe36995ac7034df4920438380d497da291b6b94875c544dd8f92765', '[\"*\"]', NULL, NULL, '2025-12-19 11:09:06', '2025-12-19 11:09:06'),
(16, 'App\\Models\\User', 5, 'API TOKEN', '7dd58cafdd8926d0ef27d42bfe6c6e103313bb474e117ad1792355e188f5804b', '[\"*\"]', NULL, NULL, '2025-12-19 11:09:32', '2025-12-19 11:09:32'),
(19, 'App\\Models\\User', 4, 'API TOKEN', '5c22f021c51de4984e6da84d0505ebce2e39ea4ffc161f51a13a8c045349651f', '[\"*\"]', '2025-12-24 11:28:10', NULL, '2025-12-19 14:09:18', '2025-12-24 11:28:10'),
(20, 'App\\Models\\User', 6, 'API TOKEN', '83ae2d8abee1818ba0e3a1d2601fd87eb1cbf1eb78d093cdddb3ca50357da74e', '[\"*\"]', NULL, NULL, '2025-12-19 15:19:50', '2025-12-19 15:19:50'),
(21, 'App\\Models\\User', 6, 'API TOKEN', 'bf2b653de997efa1f92999257c0c3ef5a3ea9f0c250be1646f20b9aae463848b', '[\"*\"]', '2025-12-19 16:33:15', NULL, '2025-12-19 15:24:42', '2025-12-19 16:33:15'),
(22, 'App\\Models\\User', 4, 'API Token', '12adc91ca9dd2f17429022e49bd7ab285914a665fb21bd76bcc355990ebd505c', '[\"*\"]', NULL, NULL, '2025-12-19 16:07:47', '2025-12-19 16:07:47'),
(23, 'App\\Models\\User', 4, 'API TOKEN', 'a4c974d241592c3d4b33ba564b7b0fb825683e2e566ad36a7da102e17c422ec6', '[\"*\"]', '2025-12-26 11:22:57', NULL, '2025-12-19 16:43:48', '2025-12-26 11:22:57'),
(24, 'App\\Models\\User', 6, 'API TOKEN', 'be977cc6571cfc356e7bfa52efbb4f42f014f5310b8d658a117dd587d814dd6a', '[\"*\"]', NULL, NULL, '2025-12-22 10:38:43', '2025-12-22 10:38:43'),
(28, 'App\\Models\\User', 5, 'API TOKEN', '4f4af7df647d28da4e1bed7c15937bb017f5a310a46df45cb47252e098fc8eae', '[\"*\"]', '2025-12-25 15:55:32', NULL, '2025-12-22 11:20:38', '2025-12-25 15:55:32'),
(29, 'App\\Models\\User', 6, 'API TOKEN', '0a88d8384da9cce3c33fe78288f2dbdda7ee37ab7110b00cbf857850228be8d3', '[\"*\"]', NULL, NULL, '2025-12-23 14:47:14', '2025-12-23 14:47:14'),
(37, 'App\\Models\\User', 8, 'API TOKEN', '4592f6e8ed18913bbca38ed89fb32cfbb24f3643668cee0f4d37b6814d5a3b9c', '[\"*\"]', '2025-12-24 10:45:52', NULL, '2025-12-24 10:30:52', '2025-12-24 10:45:52'),
(38, 'App\\Models\\User', 5, 'API TOKEN', 'aeb12271878a5772532dbfb528ae7a2f07c27bbdc0055083d206c3bd1dd8b5cf', '[\"*\"]', '2025-12-24 11:26:58', NULL, '2025-12-24 10:59:28', '2025-12-24 11:26:58'),
(39, 'App\\Models\\User', 5, 'API TOKEN', 'd64f273b872c7bab04dec561243676f07067a2477940bc75841ddda4a32fc015', '[\"*\"]', '2025-12-25 11:33:55', NULL, '2025-12-24 11:29:43', '2025-12-25 11:33:55'),
(40, 'App\\Models\\User', 5, 'API Token', 'cf141b2e074205bb4b0aaac256ad0b94c8aa7e5647ad1a3b63dcaa348cdf8de3', '[\"*\"]', NULL, NULL, '2025-12-24 11:34:00', '2025-12-24 11:34:00'),
(41, 'App\\Models\\User', 5, 'API Token', '4a89a084024909b5264fa0b9fb9385e3621be7796711165f38bd7a8141697992', '[\"*\"]', NULL, NULL, '2025-12-24 11:35:08', '2025-12-24 11:35:08'),
(42, 'App\\Models\\User', 5, 'API Token', '0c7fdff2bbcef15dad79f7f949fa546f92787b2e24fecd5da56314e4628c63b4', '[\"*\"]', NULL, NULL, '2025-12-24 11:35:32', '2025-12-24 11:35:32'),
(43, 'App\\Models\\User', 5, 'API Token', '5c8d4f98e4477e81106a2ef4e0459b1f943fc7e1596b75e47896cf24d226ac46', '[\"*\"]', NULL, NULL, '2025-12-24 11:36:10', '2025-12-24 11:36:10'),
(44, 'App\\Models\\User', 5, 'API Token', 'a09bec525519d8c6890b4c8427de48bd7be34a3878ddbe70a190b0948607fb27', '[\"*\"]', NULL, NULL, '2025-12-24 11:36:30', '2025-12-24 11:36:30'),
(45, 'App\\Models\\User', 5, 'API Token', 'c1b0eba31a6ffc85512b81e42ba860538968ebce7b3f41337c864af2762c88b1', '[\"*\"]', NULL, NULL, '2025-12-24 11:36:47', '2025-12-24 11:36:47'),
(46, 'App\\Models\\User', 4, 'API TOKEN', '7cf474969a542dedee48bc028aa49ea0461b08505fedffbf08f9b46dc2b260d0', '[\"*\"]', '2025-12-24 11:45:31', NULL, '2025-12-24 11:37:49', '2025-12-24 11:45:31'),
(47, 'App\\Models\\User', 5, 'API TOKEN', 'd6ccad96d165ad25699c7a1402aab973ea1f33b8263a91122f5c04af6c69cf24', '[\"*\"]', NULL, NULL, '2025-12-24 11:50:03', '2025-12-24 11:50:03'),
(48, 'App\\Models\\User', 5, 'API TOKEN', '7f2144abb90e968d15ccaf37d376b12f5b3ecfa788609d12d4b3267cff056fed', '[\"*\"]', '2025-12-25 10:16:07', NULL, '2025-12-24 11:50:07', '2025-12-25 10:16:07'),
(49, 'App\\Models\\User', 8, 'API TOKEN', '27b3cdb70ebf538db6b6aeaab95e4856abbc343d311b46820b3b14b5a4d57da3', '[\"*\"]', '2025-12-25 12:36:00', NULL, '2025-12-24 12:40:16', '2025-12-25 12:36:00'),
(50, 'App\\Models\\User', 8, 'API Token', '048f59b9e80e87a4119a6d7ef28b6a20b20708f377391a7d3c6a0f7d5b6f5b7e', '[\"*\"]', NULL, NULL, '2025-12-24 12:58:40', '2025-12-24 12:58:40'),
(51, 'App\\Models\\User', 5, 'API TOKEN', '35fc1ccd53c13a76ed1e284926e1079c02792e466045a45a6b72b998f4e5f501', '[\"*\"]', NULL, NULL, '2025-12-25 09:51:00', '2025-12-25 09:51:00'),
(52, 'App\\Models\\User', 5, 'API TOKEN', 'bda605e439b5e2bf53049b9844dcb6439a177a41c0ff95fc30c042ffbf17fdae', '[\"*\"]', '2025-12-25 10:17:07', NULL, '2025-12-25 09:57:12', '2025-12-25 10:17:07'),
(53, 'App\\Models\\User', 5, 'API TOKEN', '449a9e9c844d3ea93a1921acec6a43eb02ccfd715e9be248614727429bcad556', '[\"*\"]', '2025-12-25 11:31:13', NULL, '2025-12-25 10:11:59', '2025-12-25 11:31:13'),
(54, 'App\\Models\\User', 8, 'API TOKEN', '169c1858e29aa6c30afd51bcc600aa17056a6a2478e93471c8d81d21cb66ce72', '[\"*\"]', '2025-12-25 15:51:16', NULL, '2025-12-25 11:29:19', '2025-12-25 15:51:16'),
(55, 'App\\Models\\User', 5, 'API TOKEN', '480fae31261a8c72061049083f17816796a736d595e24b159a8ee5b30a0a570f', '[\"*\"]', '2025-12-25 11:34:21', NULL, '2025-12-25 11:34:15', '2025-12-25 11:34:21'),
(56, 'App\\Models\\User', 5, 'API TOKEN', '7d322e604acab6fcd7a7341758d9334ba740ffb093a82d6f2b15f1612df520a3', '[\"*\"]', '2025-12-25 12:15:47', NULL, '2025-12-25 11:36:31', '2025-12-25 12:15:47'),
(57, 'App\\Models\\User', 5, 'API TOKEN', 'a3544f0c150c4584aad15af940a169cc5bb09a5a4cf42755bc03befb919143d6', '[\"*\"]', '2025-12-26 11:33:41', NULL, '2025-12-25 12:17:10', '2025-12-26 11:33:41'),
(58, 'App\\Models\\User', 5, 'API TOKEN', '0f8c6f8d1262320959dc13e06845dd30d17cb0e5de9927a13912c9e227e3baa5', '[\"*\"]', '2025-12-26 13:49:48', NULL, '2025-12-25 15:50:02', '2025-12-26 13:49:48'),
(59, 'App\\Models\\User', 9, 'API TOKEN', '5e966b489851414953978823c0b9d6e6ebd036e89e5041591b1ad101cd4ce9ac', '[\"*\"]', '2025-12-26 03:19:24', NULL, '2025-12-25 16:45:44', '2025-12-26 03:19:24'),
(60, 'App\\Models\\User', 5, 'API TOKEN', 'a5bc0fd35e812533fe9427c9f9ac9f76942ee1b16b9aba84422ab8d4774e8f21', '[\"*\"]', '2025-12-26 12:52:13', NULL, '2025-12-26 10:45:59', '2025-12-26 12:52:13'),
(61, 'App\\Models\\User', 10, 'API TOKEN', '96707cad24609fe05ba1296acd71b33fe8eeb5888fd561df9b0793f1ce4bf9bb', '[\"*\"]', '2025-12-26 11:49:39', NULL, '2025-12-26 11:35:09', '2025-12-26 11:49:39'),
(62, 'App\\Models\\User', 5, 'API TOKEN', 'f48a53b98d4c4790a8b6cebe7f3415cec2ba70f2ace92faa50065f2babd206ab', '[\"*\"]', '2025-12-26 15:02:05', NULL, '2025-12-26 11:49:53', '2025-12-26 15:02:05'),
(63, 'App\\Models\\User', 11, 'API TOKEN', '431046e6fba0a74497753a12dca57edfb8e2de30254f146b4f62ee80e22689cf', '[\"*\"]', '2025-12-26 15:04:46', NULL, '2025-12-26 14:47:21', '2025-12-26 15:04:46'),
(64, 'App\\Models\\User', 5, 'API TOKEN', 'c603a4d98febc767ad4e0242bc4cece1ef83040da0ab24b59c76192ae8b66e31', '[\"*\"]', '2025-12-26 15:02:33', NULL, '2025-12-26 15:02:19', '2025-12-26 15:02:33'),
(65, 'App\\Models\\User', 7, 'API TOKEN', '13df558908b2c1bdd865413329725131ecfd6050c7ee59e2e18f18ad91a87507', '[\"*\"]', '2025-12-26 15:10:13', NULL, '2025-12-26 15:03:58', '2025-12-26 15:10:13'),
(66, 'App\\Models\\User', 5, 'API TOKEN', 'ffbe414b6f74e0d4aa99887d41b1abe90eeee9e1788302bca4d1a095b0d95aed', '[\"*\"]', '2025-12-26 15:53:53', NULL, '2025-12-26 15:05:58', '2025-12-26 15:53:53'),
(67, 'App\\Models\\User', 5, 'API TOKEN', '732e92f84f18e49443b1637277a34c8e5fc5f5290ee78ed135f221d674d107ad', '[\"*\"]', '2025-12-26 15:12:17', NULL, '2025-12-26 15:10:23', '2025-12-26 15:12:17'),
(68, 'App\\Models\\User', 7, 'API TOKEN', '2fa31a3d19ce58df091e4c110e72fd91822ed69b12ff835343860d4d14ada3b9', '[\"*\"]', '2025-12-26 15:12:40', NULL, '2025-12-26 15:12:29', '2025-12-26 15:12:40'),
(69, 'App\\Models\\User', 5, 'API TOKEN', '21033436b74dd32ac87760978e5129f0fc32483c6b31b453f92482d6845779e0', '[\"*\"]', '2025-12-26 15:13:22', NULL, '2025-12-26 15:12:52', '2025-12-26 15:13:22'),
(70, 'App\\Models\\User', 7, 'API TOKEN', 'cc3f940aaad8c34ab3008fbeef0dcf434f655cc1802513ba222fe88b4c9a058d', '[\"*\"]', '2025-12-26 15:46:12', NULL, '2025-12-26 15:13:35', '2025-12-26 15:46:12'),
(71, 'App\\Models\\User', 12, 'API TOKEN', 'f4299904898b980e2057cbfbaa5d201a5ffc7b77fb5d5a0a70af061f9fb9abdd', '[\"*\"]', '2025-12-26 16:15:29', NULL, '2025-12-26 15:46:59', '2025-12-26 16:15:29'),
(72, 'App\\Models\\User', 13, 'API TOKEN', '35155f5711ebd804cbde7f62544c461c25f9233aa88584ea7364b1cb8a1c3ebf', '[\"*\"]', '2025-12-26 16:21:36', NULL, '2025-12-26 16:16:15', '2025-12-26 16:21:36'),
(73, 'App\\Models\\User', 7, 'API TOKEN', '9f7e709dc3b0a7cbcffaa980397004c633d304fd379af0b9e6277daa1b72ddbe', '[\"*\"]', '2025-12-29 14:51:18', NULL, '2025-12-26 16:21:47', '2025-12-29 14:51:18'),
(74, 'App\\Models\\User', 5, 'API TOKEN', 'd942888a7ab603b8601bc753998286264ef11d01c7f59a5eb51667068773eb30', '[\"*\"]', '2025-12-29 12:07:06', NULL, '2025-12-29 12:03:21', '2025-12-29 12:07:06'),
(75, 'App\\Models\\User', 5, 'API TOKEN', '5bf7f0f959330a78c651c06e29053e04dcfb6f948b8fc8b2cf7adb3d77060d08', '[\"*\"]', '2025-12-29 14:50:01', NULL, '2025-12-29 12:24:39', '2025-12-29 14:50:01'),
(76, 'App\\Models\\User', 5, 'API TOKEN', '1c608e9beea4808cb621444e00ee35b3e84319dec3e30dabe07a8ab3476cfa4d', '[\"*\"]', '2025-12-29 15:46:20', NULL, '2025-12-29 14:50:56', '2025-12-29 15:46:20'),
(77, 'App\\Models\\User', 5, 'API TOKEN', '9c97079daddba90183d2edccb92fb786cae1502c52642310b7b765e77775f333', '[\"*\"]', '2025-12-29 17:53:16', NULL, '2025-12-29 15:47:16', '2025-12-29 17:53:16'),
(78, 'App\\Models\\User', 5, 'API TOKEN', '44fb3dd288e0eb8d22cb623d0f24484efcabc63e2fb6f8ca687f2e4183c0a2ea', '[\"*\"]', '2025-12-29 15:56:08', NULL, '2025-12-29 15:54:51', '2025-12-29 15:56:08'),
(79, 'App\\Models\\User', 5, 'API TOKEN', '6e758c69a9316e1166b775b9b1755a5cab1fb8df4c80ca0471caf426c7a7b40f', '[\"*\"]', '2025-12-31 09:09:08', NULL, '2025-12-30 14:07:06', '2025-12-31 09:09:08'),
(80, 'App\\Models\\User', 5, 'API TOKEN', '96b97b0d278b5b24a42b708a576c951f5543bc9a2ba455eb8abced4124e073c6', '[\"*\"]', '2025-12-31 10:49:27', NULL, '2025-12-31 10:42:17', '2025-12-31 10:49:27'),
(81, 'App\\Models\\User', 5, 'API TOKEN', 'dace3d56c7c2e157887e23bed2ef38cbf07c082cb73be3bbc6d3086866fe31c1', '[\"*\"]', '2025-12-31 10:51:41', NULL, '2025-12-31 10:51:01', '2025-12-31 10:51:41');

-- --------------------------------------------------------

--
-- Table structure for table `privacies`
--

CREATE TABLE `privacies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `privacies`
--

INSERT INTO `privacies` (`id`, `description`, `created_at`, `updated_at`) VALUES
(1, '<p>&quot;Privacies&quot; is&nbsp;the plural of privacy, referring to multiple instances of the state of being apart from others, free from intrusion, or the condition of being a private matter or secret.&nbsp;While &quot;privacy&quot; is generally an uncountable noun, the plural &quot;privacies&quot; can be used to distinguish between different kinds of privacy, such as the privacy of personal data, bodily autonomy, or private thoughts, or multiple distinct private matters.&nbsp;</p>', NULL, '2025-09-26 05:46:22');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subscriptions`
--

CREATE TABLE `subscriptions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `days` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subscriptions`
--

INSERT INTO `subscriptions` (`id`, `name`, `days`, `created_at`, `updated_at`) VALUES
(1, 'Bronze', '7', '2025-10-06 05:54:05', '2025-12-02 06:28:56'),
(2, 'Silver', '30', '2025-10-06 05:55:24', '2025-12-02 06:29:03'),
(3, 'Gold', '120', '2025-10-06 05:55:38', '2025-12-02 06:29:10'),
(4, 'Platinum', '365', '2025-10-06 05:55:51', '2025-12-02 06:29:19');

-- --------------------------------------------------------

--
-- Table structure for table `terms`
--

CREATE TABLE `terms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `terms`
--

INSERT INTO `terms` (`id`, `description`, `created_at`, `updated_at`) VALUES
(1, '<p>Terms and Conditions are a legally binding agreement that set out the rules for using a product, service, or website, establishing the rights and responsibilities of both the provider and the user.&nbsp;Also known as&nbsp;<a href=\"https://www.google.com/search?sca_esv=70a532a702b7bdb6&amp;sxsrf=AE3TifNykN4p8yWZSp4LNR_8bd2rfPDTtw%3A1758883986444&amp;q=Terms+of+Service&amp;sa=X&amp;sqi=2&amp;ved=2ahUKEwjtgtq5ofaPAxUOyDgGHashJlIQxccNegQIOhAB&amp;mstk=AUtExfCnY4oXTI2Te3rFTdhHSNe-PBxzx2o8BpBj--LzvmGGF48o3fcZ9HwmIjjw72jtYjP30iEf-P1o12f94LlaukessE9WSyZrAkqqj7MdEoEhqoGer8zHQAz72WDpkuRG-t9_wbkm9GJQayYSA1DqEmLO2KdAW0zVa1apQj0dA3o1tgBeuTCFTQJRVT5kSCP_A6P7dVaq7Rg0FT6-t7Jw4jOls6fi4yI9ZcIN3TvajKo78V61p2wpNh5z4bEuEYrq-DP2rGSNGKYivB5mt4UGoVx_&amp;csui=3\">Terms of Service</a>&nbsp;(ToS) or&nbsp;<a href=\"https://www.google.com/search?sca_esv=70a532a702b7bdb6&amp;sxsrf=AE3TifNykN4p8yWZSp4LNR_8bd2rfPDTtw%3A1758883986444&amp;q=Terms+of+Use&amp;sa=X&amp;sqi=2&amp;ved=2ahUKEwjtgtq5ofaPAxUOyDgGHashJlIQxccNegQIOhAC&amp;mstk=AUtExfCnY4oXTI2Te3rFTdhHSNe-PBxzx2o8BpBj--LzvmGGF48o3fcZ9HwmIjjw72jtYjP30iEf-P1o12f94LlaukessE9WSyZrAkqqj7MdEoEhqoGer8zHQAz72WDpkuRG-t9_wbkm9GJQayYSA1DqEmLO2KdAW0zVa1apQj0dA3o1tgBeuTCFTQJRVT5kSCP_A6P7dVaq7Rg0FT6-t7Jw4jOls6fi4yI9ZcIN3TvajKo78V61p2wpNh5z4bEuEYrq-DP2rGSNGKYivB5mt4UGoVx_&amp;csui=3\">Terms of Use</a>,&nbsp;these agreements define acceptable use, prohibit certain actions, detail intellectual property rights, outline payment terms, and specify how user accounts can be managed or terminated.&nbsp;They serve to protect the business and manage user expectations by providing a framework of rules and consequences for both parties.&nbsp;&nbsp;</p><p>What is a Terms and Conditions agreement?</p><ul><li>It is a contract between a business and its users.&nbsp;</li><li>It defines the rules for using a service, website, or product.&nbsp;</li><li>It outlines the obligations of both the business (provider) and the user (customer).&nbsp;</li></ul><p>What information is typically included?&nbsp;</p><ul><li><strong>Intellectual Property:</strong>&nbsp;Rights to content on the site or service.</li><li><strong>Account management:</strong>&nbsp;How user accounts can be created, deactivated, or terminated.</li><li><strong>Disclaimers:</strong>&nbsp;Limitations on warranties and legal liability for the business.</li><li><strong>Payment terms:</strong>&nbsp;How subscriptions and payments are handled.</li><li><strong>User-generated content:</strong>&nbsp;How content created by users is handled.</li><li><strong>Dispute resolution:</strong>&nbsp;Procedures for addressing disagreements.</li><li><strong>User conduct:</strong>&nbsp;What is and isn\'t allowed.</li></ul><p>Why are they important?</p><ul><li><strong>Legal Protection:</strong>&nbsp;They protect the business by setting clear boundaries and limiting liability.&nbsp;</li><li><strong>Manage Expectations:</strong>&nbsp;They inform users about what they can and cannot do, ensuring everyone is on the same page.&nbsp;</li><li><strong>Professionalism:</strong>&nbsp;They add a layer of professionalism to a website or service.&nbsp;</li><li><strong>Control:</strong>&nbsp;They help businesses maintain control over their services and brand.&nbsp;</li><li><p>Terms and Conditions Definition &amp; Meaning - TermsFeed</p><p>Terms and Conditions refers to a common and important legal agreement between a business and a customer or end user. Terms and Con...</p><p>&nbsp;</p><p>TermsFeed</p></li><li><p>Terms and Conditions Generator - Create Free Terms - Termly</p><p>What are terms and conditions? Terms and conditions are a legal agreement between a website or app and its users, also known as te...</p><p>&nbsp;</p><p>Termly</p><p>&nbsp;</p></li><li><p>Terms and Conditions: What They Are, What to Include</p><p>What are Terms and Conditions? Terms and conditions are part of a contract that ensure parties understand their contractual rights...</p><p>&nbsp;</p><p>Contracts Counsel</p><p>&nbsp;</p></li><li>Show all</li></ul>', '2025-09-29 12:54:29', '2025-10-16 04:46:09');

-- --------------------------------------------------------

--
-- Table structure for table `tips`
--

CREATE TABLE `tips` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tips`
--

INSERT INTO `tips` (`id`, `category_id`, `name`, `created_at`, `updated_at`) VALUES
(1, 3, 'Volleyball market tip', '2025-12-19 17:01:52', '2025-12-19 17:01:52'),
(2, 2, 'Cricket market tip', '2025-12-19 17:02:47', '2025-12-19 17:02:47');

-- --------------------------------------------------------

--
-- Table structure for table `tipster_own_subscriptions`
--

CREATE TABLE `tipster_own_subscriptions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tipster_id` bigint(20) UNSIGNED NOT NULL,
  `plan_id` bigint(20) UNSIGNED NOT NULL,
  `price` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tipster_own_subscriptions`
--

INSERT INTO `tipster_own_subscriptions` (`id`, `tipster_id`, `plan_id`, `price`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 4, 1, '150', NULL, '2025-12-19 16:46:44', NULL),
(2, 4, 2, '200', NULL, '2025-12-19 16:46:44', NULL),
(3, 4, 3, '300', NULL, '2025-12-19 16:46:44', NULL),
(4, 4, 4, '400', NULL, '2025-12-19 16:46:44', NULL),
(5, 5, 1, '20', '2025-12-23 16:09:31', '2025-12-23 16:09:31', NULL),
(6, 5, 2, '38', '2025-12-23 16:09:31', '2025-12-23 16:09:31', NULL),
(7, 5, 3, '40', '2025-12-23 16:09:31', '2025-12-23 16:09:31', NULL),
(8, 5, 4, '50', '2025-12-23 16:09:31', '2025-12-23 16:09:31', NULL),
(13, 12, 1, '20', '2025-12-26 15:53:26', '2025-12-26 15:53:26', NULL),
(14, 12, 2, '30', '2025-12-26 15:53:26', '2025-12-26 15:53:26', NULL),
(15, 12, 3, '40', '2025-12-26 15:53:26', '2025-12-26 15:53:26', NULL),
(16, 12, 4, '50', '2025-12-26 15:53:26', '2025-12-26 15:53:26', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tipster_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `subscription_id` bigint(20) UNSIGNED NOT NULL,
  `price` varchar(255) DEFAULT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `payment_status` varchar(255) DEFAULT NULL,
  `tipster_notification_status` tinyint(4) NOT NULL DEFAULT 0,
  `user_notification_status` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `tipster_id`, `user_id`, `subscription_id`, `price`, `transaction_id`, `payment_status`, `tipster_notification_status`, `user_notification_status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(2, 4, 5, 2, '200', '8B704661B7811660G', 'completed', 0, 0, '2025-12-30 14:12:58', '2025-12-30 14:12:58', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `unlock_accesses`
--

CREATE TABLE `unlock_accesses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tipster_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` tinyint(4) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `unlock_accesses`
--

INSERT INTO `unlock_accesses` (`id`, `tipster_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 4, 1, '2025-12-22 12:28:13', '2025-12-22 12:28:13'),
(37, 5, 0, '2025-12-24 11:29:50', '2025-12-24 11:29:50'),
(38, 5, 0, '2025-12-24 11:29:55', '2025-12-24 11:29:55'),
(39, 5, 0, '2025-12-24 11:30:14', '2025-12-24 11:30:14'),
(40, 5, 0, '2025-12-24 11:31:16', '2025-12-24 11:31:16'),
(41, 5, 0, '2025-12-24 11:32:55', '2025-12-24 11:32:55'),
(42, 5, 0, '2025-12-24 11:33:08', '2025-12-24 11:33:08'),
(43, 5, 0, '2025-12-24 11:33:27', '2025-12-24 11:33:27'),
(44, 12, 0, '2025-12-26 15:53:07', '2025-12-26 15:53:07');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `country_code` varchar(255) DEFAULT NULL,
  `country_name` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `device_type` varchar(255) DEFAULT NULL,
  `device_id` varchar(255) DEFAULT NULL,
  `fcm_token` varchar(255) DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL,
  `is_tipster_active` tinyint(1) DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `admin_status` tinyint(4) DEFAULT NULL,
  `bio_status` tinyint(4) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `login_time` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `username`, `country_code`, `country_name`, `phone`, `email`, `email_verified_at`, `password`, `device_type`, `device_id`, `fcm_token`, `role`, `is_tipster_active`, `image`, `description`, `admin_status`, `bio_status`, `remember_token`, `login_time`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Admin', NULL, NULL, NULL, NULL, NULL, 'admin@admin.com', '2025-12-18 12:37:38', '$2y$12$5Sbr8NJa6pxAkEF4Rcz4g.e.nQPAFSIb1Rf9W2.tzLzmc.B28wj6q', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '4s3XqANJwFpsKJ3jqYQYBjfad9E4pD5WMfUu8s3qiowkhOSuhLPKziCKpDrj', NULL, '2025-12-18 12:37:38', '2025-12-18 12:37:38', NULL),
(4, 'shivlesh', 'kumar', 'shivlesh', '+91', 'IND', '8878804624', 'shiv@mail.com', NULL, '$2y$12$Titp1lbX7spejGZ905YTBeMZZ1O..6KAIBch5Ptdil7f7nwO8V5yS', 'android', 'abcd', 'abcd', 'user', 1, 'uploads/profile/1766558484.jpg', 'my name is shivlesh', 1, 1, NULL, '2025-12-24 17:07:49', '2025-12-19 11:02:56', '2025-12-24 11:41:24', NULL),
(5, 'sunillll', 'rawal', 'sunil', '+91', 'IND', '8878804624', 'sunil@gmail.com', NULL, '$2y$12$9tiUjfFUkjaTIn.tfN1QtO5jKUhZ8eo1Y9Imb6e3fSN921KzcKDdu', 'android', 'abcd', 'abcd', 'user', 0, 'uploads/profile/1766743997.png', 'chcuvu', 1, 1, NULL, '2025-12-31 16:21:01', '2025-12-19 11:09:06', '2025-12-31 10:51:01', NULL),
(6, 'avdesh', 'kumar', NULL, '+91', 'IND', '8878804624', 'avdesh@gmail.com', NULL, '$2y$12$Cfcnyo6Vr6ok1dSdhE.y2OpVcBwOSkuzThHFNdjFzZbi7arAe2qbW', 'android', 'abcd', 'abcd', 'user', 0, 'uploads/blank/default.webp', NULL, 0, 0, NULL, '2025-12-23 20:17:14', '2025-12-19 15:19:50', '2025-12-25 10:47:26', NULL),
(7, 'roky', 'lala', NULL, '+91', 'IND', '7691912642', 'roky@mailinator.com', NULL, '$2y$12$2EJvrXVax.d.2/2JMq2SIeQIO9BI.65IioCOT5YWIS6kQt0D2GEsO', 'android', 'abcd', 'abcd', 'user', 1, 'uploads/profile/1766745441.jpg', NULL, 1, 1, NULL, '2025-12-26 21:51:47', '2025-12-23 16:29:31', '2025-12-26 16:21:47', NULL),
(9, 'D', 'K', NULL, '+30', 'IND', '6955669977', 'dimitriskariotis@gmail.com', NULL, '$2y$12$8j2fRipPiD9SGUjEEJxque/Ks2nK89tWMwtks9FZ85/O9gCSysLfe', 'android', '12345', 'abcdefg', 'user', 1, 'uploads/blank/default.webp', NULL, 1, 0, NULL, NULL, '2025-12-25 16:45:44', '2025-12-26 14:45:12', '2025-12-26 14:45:12'),
(10, 'jolly', 'begam', NULL, '+91', 'IND', '4564564564', 'jolly99@mailinator.com', NULL, '$2y$12$xP63eiqqjcGKdnWmsoaz4OHvnTk/w6Bah2bp9mG5TC7PxsRyqFBV2', 'android', '12345', 'abcdefg', 'user', 0, 'uploads/blank/default.webp', NULL, 0, 0, NULL, NULL, '2025-12-26 11:35:09', '2025-12-26 11:35:09', NULL),
(11, 'D', 'K', NULL, '+30', 'IND', '6955669977', 'dimitriskariotis@gmail.com', NULL, '$2y$12$0pZRfjBfbLLzr8fa/.viv.KkNv574RWOsQrgoNXKK/kdUFilYpMJC', 'android', '12345', 'abcdefg', 'user', 1, 'uploads/blank/default.webp', NULL, 1, 0, NULL, NULL, '2025-12-26 14:47:21', '2025-12-26 15:45:36', NULL),
(12, 'motti', 'parker', 'motty', '+91', 'IND', '1236541231', 'motti@mailinator.com', NULL, '$2y$12$way0Vp0a7kM/G1/GNPI4FOWWMnWXDp80TAsMVfhGls2u58rfsRcPC', 'android', '12345', 'abcdefg', 'user', 1, 'uploads/profile/1766746373.jpg', 'it\'s ok', 1, 1, NULL, NULL, '2025-12-26 15:46:59', '2025-12-26 16:12:43', NULL),
(13, 'sunill', 'basuu', NULL, '+91', 'IND', '8528528523', 'basu@mailinator.com', NULL, '$2y$12$rPAofRPxkzOKUU8.AAVANeJ2a4maxqRABVnquSEjyvOeeqDBz3XIu', 'android', '12345', 'abcdefg', 'user', 0, 'uploads/blank/default.webp', NULL, 0, 0, NULL, NULL, '2025-12-26 16:16:15', '2025-12-26 16:16:15', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `abouts`
--
ALTER TABLE `abouts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `create_events`
--
ALTER TABLE `create_events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_category` (`category_id`);

--
-- Indexes for table `device_infos`
--
ALTER TABLE `device_infos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tipster_id` (`tipster_id`),
  ADD KEY `category` (`category`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `privacies`
--
ALTER TABLE `privacies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `terms`
--
ALTER TABLE `terms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tips`
--
ALTER TABLE `tips`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `tipster_own_subscriptions`
--
ALTER TABLE `tipster_own_subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tipster_id` (`tipster_id`),
  ADD KEY `plan_id` (`plan_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tipster_id` (`tipster_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `subscription_id` (`subscription_id`);

--
-- Indexes for table `unlock_accesses`
--
ALTER TABLE `unlock_accesses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `unlock_accesses_tipster_id_foreign` (`tipster_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `abouts`
--
ALTER TABLE `abouts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=250;

--
-- AUTO_INCREMENT for table `create_events`
--
ALTER TABLE `create_events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `device_infos`
--
ALTER TABLE `device_infos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `privacies`
--
ALTER TABLE `privacies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `terms`
--
ALTER TABLE `terms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tips`
--
ALTER TABLE `tips`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tipster_own_subscriptions`
--
ALTER TABLE `tipster_own_subscriptions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `unlock_accesses`
--
ALTER TABLE `unlock_accesses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `create_events`
--
ALTER TABLE `create_events`
  ADD CONSTRAINT `fk_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_2` FOREIGN KEY (`category`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `fk_tipster_user` FOREIGN KEY (`tipster_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `tips`
--
ALTER TABLE `tips`
  ADD CONSTRAINT `tips_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `tipster_own_subscriptions`
--
ALTER TABLE `tipster_own_subscriptions`
  ADD CONSTRAINT `tipster_own_subscriptions_ibfk_1` FOREIGN KEY (`tipster_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `tipster_own_subscriptions_ibfk_2` FOREIGN KEY (`plan_id`) REFERENCES `subscriptions` (`id`);

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`tipster_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `transactions_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `transactions_ibfk_3` FOREIGN KEY (`subscription_id`) REFERENCES `subscriptions` (`id`);

--
-- Constraints for table `unlock_accesses`
--
ALTER TABLE `unlock_accesses`
  ADD CONSTRAINT `unlock_accesses_tipster_id_foreign` FOREIGN KEY (`tipster_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
