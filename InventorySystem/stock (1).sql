-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 14, 2026 at 06:16 AM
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
-- Database: `stock`
--

-- --------------------------------------------------------

--
-- Table structure for table `attributes`
--

CREATE TABLE `attributes` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attribute_value`
--

CREATE TABLE `attribute_value` (
  `id` int(11) NOT NULL,
  `value` varchar(255) NOT NULL,
  `attribute_parent_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `attribute_value`
--

INSERT INTO `attribute_value` (`id`, `value`, `attribute_parent_id`) VALUES
(5, 'Blue', 2),
(6, 'White', 2),
(7, 'M', 3),
(8, 'L', 3),
(9, 'Green', 2),
(10, 'Black', 2),
(12, 'Grey', 2),
(13, 'S', 3);

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `active`) VALUES
(4, 'ABC Inc.', 1),
(5, 'FAS PAC', 1),
(6, 'Aluminum Foil/Wax', 1),
(7, 'Aluminum Foil', 1),
(8, 'Gold Wrap', 1),
(9, 'Wax Paper 100m', 1),
(10, 'Greaseproof', 1),
(11, 'Bento Box', 1),
(12, 'Chopstick/BBQ Stick', 1),
(13, 'Chopstick 20cm', 1),
(14, 'Chopstick 21cm', 1),
(15, '6 BBQ Stick', 1),
(16, '8 BBQ Stick', 1),
(17, '10 BBQ Stick', 1),
(18, '12 BBQ Stick', 1),
(19, 'Toothpick', 1),
(20, 'Clear Container-MX', 1),
(21, 'MX 500', 1),
(22, 'CLEAR PACK', 1),
(23, 'OPS35', 1),
(24, 'OPS38', 1),
(25, 'SHC-2H', 1),
(26, 'OP-L5', 1),
(27, 'WF-168', 1),
(28, 'SSC-2', 1),
(29, 'SSC-5', 1),
(30, 'SSC-8', 1),
(31, 'Container Black-FAS PACK', 1),
(32, 'BLK RO25-LP', 1),
(33, 'BLK RO40L-LP', 1),
(34, 'BLK ROB12-LP', 1),
(35, 'BLK ROB25', 1),
(36, 'BLK RE500TW-LP', 1),
(37, 'BLK RE750TW-LP', 1),
(38, 'BLK SQ500', 1),
(39, 'BLK SQ1000-LP', 1),
(40, 'Container Black-LS', 1),
(41, 'LS SQ750 Black', 1),
(42, 'Container Black-SKZ', 1),
(43, 'SK RO1000 Blk', 1),
(44, 'SK RO1250 BLK', 1),
(45, 'SK RO1500 Blk', 1),
(46, 'SK RO1500B Blk', 1),
(47, 'SK RO2000 Blk', 1),
(48, 'Sk RO2500 Blk', 1),
(49, 'SK RO3000 Blk', 1),
(50, 'SK RO3500 Blk', 1),
(51, 'SK MS-750 Blk', 1),
(52, 'SK RE2000 BLK', 1),
(53, 'SK RE3200 Blk', 1),
(54, 'SK RE5000 Blk', 1),
(55, 'Container Black-VMC', 1),
(56, 'VMC 10 BLK', 1),
(57, 'VMC 16 BLK', 1),
(58, 'VMC 30 BLK', 1),
(59, 'VMC 500 BLK', 1),
(60, 'VMC 500 BLK FG', 1),
(61, 'VMC 750 BLK', 1),
(62, 'VMC 1000 BLK', 1),
(63, 'VMC 1600 Blk', 1),
(64, 'VMC RE3200 Blk', 1),
(65, 'VMC FG 500 Blk', 1),
(66, 'VMC FG 750 Blk', 1),
(67, 'VMC SQ2000 Blk', 1),
(68, 'VMC SQ2000 LP Blk', 1),
(69, 'VMC Bio 500ml', 1),
(70, 'VMC Bio 750ml', 1),
(71, 'VMC Bio 1000ml', 1),
(72, 'VMC Bio RO16', 1),
(73, 'Container Clear-EZ PACK', 1),
(74, 'EZ10-LP', 1),
(75, 'EZ16-LP', 1),
(76, 'EZ30-LP', 1),
(77, 'EZ500-LP', 1),
(78, 'EZ750-LP', 1),
(79, 'EZ1000-LP', 1),
(80, 'EZ10', 1),
(81, 'EZ16', 1),
(82, 'EZ30', 1),
(83, 'EZ40', 1),
(84, 'EZ750', 1),
(85, 'EZ1000', 1),
(86, 'EZ1600', 1),
(87, 'EZ2500', 1),
(88, 'EZ 3200', 1),
(89, 'EZ SQ1000', 1),
(90, 'EZ SQ1500', 1),
(91, 'Container Clear-FAS PACK', 1),
(92, 'RO3', 1),
(93, 'RO10-LP', 1),
(94, 'RO16-LP', 1),
(95, 'RO20-LP', 1),
(96, 'RO24', 1),
(97, 'RO25-LP', 1),
(98, 'RO30-LP', 1),
(99, 'RO40L-LP', 1),
(100, 'FP Insert RO40', 1),
(101, 'RO70', 1),
(102, 'RO75', 1),
(103, 'RO85', 1),
(104, 'RO100', 1),
(105, 'RO120', 1),
(106, 'RE500-LP', 1),
(107, 'RE650-LP', 1),
(108, 'RE750-LP', 1),
(109, 'RE1000-LP', 1),
(110, 'RE1200', 1),
(111, 'RE1600', 1),
(112, 'RE2500-LP', 1),
(113, 'RE3200', 1),
(114, 'RE5000', 1),
(115, 'RE500TW-LP', 1),
(116, 'RE750TW-LP', 1),
(117, 'RE750-3-LP', 1),
(118, 'SQ500-LP', 1),
(119, 'SQ1000-LP', 1),
(120, 'SQ1500-LP', 1),
(121, 'SQ2000', 1),
(122, 'SQ3000', 1),
(123, 'ROB12-LP', 1),
(124, 'ROB25', 1),
(125, 'ROB35 FP', 1),
(126, 'ROB 30', 1),
(127, 'Leche Flan', 1),
(128, 'Container Clear-FAS PACK STD', 1),
(129, 'RO20', 1),
(130, 'RO50 STD', 1),
(131, 'Container Clear-KLIO', 1),
(132, 'K750TW', 1),
(133, 'K750TW STD', 1),
(134, 'RO125', 1),
(135, 'RO1000', 1),
(136, 'RO1000 STD', 1),
(137, 'RO2300', 1),
(138, 'Container Clear-LS', 1),
(139, 'LS RE500', 1),
(140, 'LS RE750', 1),
(141, 'LS RE1000', 1),
(142, 'LS RE750 TW', 1),
(143, 'LS RO10', 1),
(144, 'LS RO16', 1),
(145, 'LS RO1000', 1),
(146, 'LS RO2000', 1),
(147, 'Container Clear-SKZ', 1),
(148, 'SK1oz', 1),
(149, 'SK2oz', 1),
(150, 'SK3oz', 1),
(151, 'SK4oz', 1),
(152, 'SK10', 1),
(153, 'SK16', 1),
(154, 'SK25', 1),
(155, 'SK30', 1),
(156, 'SK40', 1),
(157, 'RO1250', 1),
(158, 'RO1500', 1),
(159, 'RO2000', 1),
(160, 'RO2500', 1),
(161, 'RO3000', 1),
(162, 'Insert RO1500', 1),
(163, 'Insert RO1000', 1),
(164, 'SK650', 1),
(165, 'SK1000', 1),
(166, 'SK1200', 1),
(167, 'SK1500', 1),
(168, 'Bowl 750', 1),
(169, 'Container Clear-BIBBO', 1),
(170, 'B-750', 1),
(171, 'B-500', 1),
(172, 'B-10oz', 1),
(173, 'B-1oz', 1),
(174, 'B-3oz', 1),
(175, 'B-4oz', 1),
(176, 'B-16oz.', 1),
(177, 'Container Clear-VMC', 1),
(178, 'VMC 1oz', 1),
(179, 'VMC 10', 1),
(180, 'VMC 16', 1),
(181, 'VMC 30', 1),
(182, 'VMC 500', 1),
(183, 'VMC 750', 1),
(184, 'VMC 1000', 1),
(185, 'VMC RE1600', 1),
(186, 'VMC RE3200', 1),
(187, 'VMC SQ2000 LP', 1),
(188, 'Container White-VMC', 1),
(189, 'VMC RE3200 W', 1),
(190, 'Cup G-PET', 1),
(191, 'G-Pet Cup 22oz', 1),
(192, 'G-Pet Cup 16oz', 1),
(193, 'G-Pet Cup 12oz', 1),
(194, 'Cup G-PET Lid', 1),
(195, 'G-Pet Domelid', 1),
(196, 'G-Pet Flatlid', 1),
(197, 'G-Pet Strawles', 1),
(198, 'Cups Coffee', 1),
(199, '8oz DW Kraft', 1),
(200, '12oz DW Kraft', 1),
(201, '16oz DW Kraft', 1),
(202, '8oz DW White', 1),
(203, '12oz DW White', 1),
(204, '16oz DW White', 1),
(205, '8oz DW Black', 1),
(206, '12oz DW Black', 1),
(207, '8oz DW Green', 1),
(208, '8oz DW Purple', 1),
(209, '16oz DW Black', 1),
(210, '8oz RippleCup-K', 1),
(211, '12oz Ripple-K', 1),
(212, '16oz Ripple', 1),
(213, '8oz RippleCup-B', 1),
(214, '12oz RippleCup-B', 1),
(215, '16oz Ripple B', 1),
(216, '12oz Ripple R', 1),
(217, '8oz EU', 1),
(218, '12oz EU', 1),
(219, '16oz EU', 1),
(220, '22oz EU', 1),
(221, 'Stirrer', 1),
(222, 'Wooden Stirrer', 1),
(223, 'Bamboo Stirrer', 1),
(224, 'Cups Coffee Lid', 1),
(225, '80mm PS Lid-B', 1),
(226, '80mm PS Lid-W', 1),
(227, '90mm PS Lid-B', 1),
(228, '90mm PS Lid-W', 1),
(229, '90mm PS Lid-P', 1),
(230, '90mm Conjoined', 1),
(231, '90mm LP Black', 1),
(232, '90mm Leakproof-Trans', 1),
(233, '90mm Leakproof-W', 1),
(234, 'Cups Coffee Paper', 1),
(235, '3oz SPE', 1),
(236, '5oz SPE-Tri', 1),
(237, '5oz SPE', 1),
(238, '6.5oz SPE', 1),
(239, '8oz SPE', 1),
(240, '8oz DPE', 1),
(241, '10oz DPE', 1),
(242, '12oz DPE', 1),
(243, '16oz DPE', 1),
(244, '22oz DPE', 1),
(245, '32oz DPE', 1),
(246, '16oz DPE Black', 1),
(247, '22oz DPE Black', 1),
(248, '12oz 95mm DPE', 1),
(249, '16oz 95mm DPE', 1),
(250, '22oz 95mm DPE', 1),
(251, 'Cups Coffee Paper Lid', 1),
(252, 'PS Lid 6.5/8oz', 1),
(253, 'PS FLAT LID 30CC', 1),
(254, 'PS Flat Lid 12oz', 1),
(255, 'PS Flat Lid 16oz', 1),
(256, 'PP 32oz Flat L', 1),
(257, 'Cups Dabba PET CUP', 1),
(258, 'PETCUP8', 1),
(259, 'PETCUP9', 1),
(260, 'PETCUP12', 1),
(261, 'PETCUP16', 1),
(262, 'PETCUP22', 1),
(263, 'PETCUP20', 1),
(264, 'PETCUP24', 1),
(265, 'SLIMCUP8oz', 1),
(266, 'SLIMCUP10oz', 1),
(267, 'SlimCup12oz', 1),
(268, 'DC 6oz PET', 1),
(269, 'DC 8oz PET', 1),
(270, 'Cups Dabba PET Cup Lid', 1),
(271, 'Flat Lid w/ hole', 1),
(272, 'Flat Lid no hole', 1),
(273, 'Dome w/ hole', 1),
(274, 'Dome no hole', 1),
(275, 'Strawless FL', 1),
(276, 'Sealing Film', 1),
(277, 'Cups Plastic 90mm soft/hard', 1),
(278, 'Frosted500ml', 1),
(279, 'Slim Cup 16oz', 1),
(280, 'Slim Cup 22oz', 1),
(281, 'U Slim 16oz', 1),
(282, 'U Slim 22oz', 1),
(283, 'Hard Cup 500ml', 1),
(284, 'Hard Cup 700ml', 1),
(285, 'Cups Plastic 90mm soft/hard Lid', 1),
(286, '90mm Strawless', 1),
(287, '90mm Hard Lid-Clear', 1),
(288, '90mm Hard LidW', 1),
(289, '90mm Hard Lid-B', 1),
(290, '90mm Bear Lid', 1),
(291, '90mm PET Bear', 1),
(292, '90mm Flatlid L', 1),
(293, '90mm Dome PET', 1),
(294, '95mm PET Bear', 1),
(295, 'Cups Plastic Holder', 1),
(296, 'Single Plastic', 1),
(297, 'Double Plastic', 1),
(298, 'Cups Plastic PP Imp.', 1),
(299, 'Y250', 1),
(300, 'Y360', 1),
(301, 'JKY-200', 1),
(302, 'JKY-360', 1),
(303, 'JKY-500', 1),
(304, 'JKY-700', 1),
(305, 'Y500', 1),
(306, 'Y700', 1),
(307, '1 Liter Cup', 1),
(308, 'STC Y32oz', 1),
(309, 'Cups Plastic PP U', 1),
(310, 'U 12oz', 1),
(311, 'JKU-360', 1),
(312, 'JKU-500', 1),
(313, 'JKU-700', 1),
(314, 'U 16oz', 1),
(315, 'U 22oz', 1),
(316, 'U 12oz C', 1),
(317, 'U 16oz C', 1),
(318, 'U 22oz C', 1),
(319, 'Cups Plastic PP-Lid', 1),
(320, 'Dome Lid 95mm', 1),
(321, 'JKDomelid 95mm', 1),
(322, 'JKFlatlid 95mm', 1),
(323, 'JKStrawless 95mm', 1),
(324, 'Flat Lid 95mm', 1),
(325, '1 Liter Flat L', 1),
(326, 'STC FLID 95mm', 1),
(327, 'STC 116mm Dome', 1),
(328, 'STC SL 95mm', 1),
(329, 'Cups SC PET CUP', 1),
(330, 'SC PET 12oz', 1),
(331, 'SC PET 16oz', 1),
(332, 'SC PET 22oz', 1),
(333, 'Dabba Flat Lid', 1),
(334, 'StrawlessFL-LP', 1),
(335, 'Drinking Straw-Paper', 1),
(336, '6mm Paper Straw', 1),
(337, '6mm Ind.', 1),
(338, '12mm Paper Straw', 1),
(339, '12mm Paper Straw I', 1),
(340, '12mm 9inch', 1),
(341, 'Drinking Straw-Plastic', 1),
(342, 'EZ Bending Strw', 1),
(343, 'DW 8.5 Reg', 1),
(344, 'DW 9.5 Reg', 1),
(345, 'DW 10.5 Reg', 1),
(346, '21cm Sago IWB', 1),
(347, '23cm Sago IWB', 1),
(348, '21cm Hard Straw', 1),
(349, '23cm Hard Straw', 1),
(350, 'Hard Straw Black', 1),
(351, 'Sago regular kg', 1),
(352, 'Sago Pointed KG', 1),
(353, 'STC Sago PT B', 1),
(354, 'STC HardStrawG', 1),
(355, 'Egg Tray/Quail Tray', 1),
(356, '4s Large', 1),
(357, '6s Large', 1),
(358, '10s Large', 1),
(359, '12s Regular_V2', 1),
(360, '12s Regular_V1', 1),
(361, '12s Large', 1),
(362, '12s Jumbo', 1),
(363, '30s Cover', 1),
(364, '30s Pallet', 1),
(365, 'Quail Tray', 1),
(366, 'Spit Guard', 1),
(367, 'Foodwrap', 1),
(368, '12 x 300m', 1),
(369, '12 x 500m', 1),
(370, '15 x 500m', 1),
(371, '18 x 500m', 1),
(372, 'Gloves', 1),
(373, 'PE Gloves', 1),
(374, 'PE Gloves-P', 1),
(375, 'Vinyl Gloves L', 1),
(376, 'Latex gloves', 1),
(377, 'Vinyl Gloves Blk', 1),
(378, 'Vinyl Gloves Clr', 1),
(379, 'Hard/Bento Bowl', 1),
(380, 'RB500Bowl', 1),
(381, 'RB850Bowl', 1),
(382, 'RB1000Bowl', 1),
(383, 'Hard/Soft Bento Box', 1),
(384, '1 Div Red/Blk', 1),
(385, '2 Div Red/Black', 1),
(386, '3 Div Red/Black', 1),
(387, '4 Div Red/Black', 1),
(388, '5 Div Red/Black', 1),
(389, 'JKRed 2Div', 1),
(390, 'JKRed 3Div', 1),
(391, 'JKRed 4Div', 1),
(392, 'JKClear 5Div', 1),
(393, '2 Div', 1),
(394, '3 Div', 1),
(395, '4 Div', 1),
(396, '5 Div', 1),
(397, 'LS 2 Div', 1),
(398, 'LS 3 Div', 1),
(399, 'LS 4 Div', 1),
(400, 'Black 2 Div', 1),
(401, 'Black 3 Div', 1),
(402, 'Black 4 Div', 1),
(403, 'LS Blk 3 Div', 1),
(404, 'MX 4 Div Clear', 1),
(405, 'MX 5 Div Clear', 1),
(406, 'Soft 4 Div', 1),
(407, 'VMC 3DIV Clear', 1),
(408, 'VMC 3DIV Clear - LP', 1),
(409, 'Round Blk 3Div', 1),
(410, 'SKZ 5 DIV BLK', 1),
(411, 'Hard/Soft Bento Box Red-1st Concept', 1),
(412, 'Bento 3Div R/B', 1),
(413, 'Bento 4Div R/B', 1),
(414, 'Liquid Cleaner', 1),
(415, 'Packaging Tape - Synergy', 1),
(416, 'PT40Ux100M CLR', 1),
(417, 'PT43ux100m CLR', 1),
(418, 'PT72x100 CLR', 1),
(419, 'PT43ux100m TAN', 1),
(420, 'Paper Bag Brown (Synergy)', 1),
(421, '#35-Brown', 1),
(422, '#1-Brown', 1),
(423, '#2-Brown', 1),
(424, '#3-Brown', 1),
(425, '#4-Brown', 1),
(426, '#5-Brown', 1),
(427, '#6-Brown', 1),
(428, '#8-Brown', 1),
(429, '#10-Brown', 1),
(430, '#12-Brown', 1),
(431, '#16-Brown', 1),
(432, '#20 80gsm', 1),
(433, '#20-Brown', 1),
(434, '#25-Brown', 1),
(435, '#35-Brownx500', 1),
(436, '#35-Brownx1000', 1),
(437, '#45-Brown', 1),
(438, '#45-Imported', 1),
(439, '#50-Brown', 1),
(440, '#20-Imported', 1),
(441, '#20-Brown-P', 1),
(442, '#6-White', 1),
(443, '#35-Handle', 1),
(444, 'Paper Bowl-BC', 1),
(445, '220 CC DPE', 1),
(446, '260 CC DPE', 1),
(447, '320 CC DPE', 1),
(448, '390 CC DPE', 1),
(449, '520 CC DPE', 1),
(450, '550 CC DPE', 1),
(451, '750 CC DPE', 1),
(452, '780 CC DPE', 1),
(453, '850 CC DPE', 1),
(454, '1000 CC DPE', 1),
(455, '85 oz Bucket', 1),
(456, '30 CC SPE', 1),
(457, 'Paper Bowl-BC Lid Cover/Insert', 1),
(458, 'Lid 260/320cc', 1),
(459, 'Lid 390cc', 1),
(460, 'Lid 520cc', 1),
(461, 'Lid 550/750cc', 1),
(462, 'Lid 780/850/1000cc', 1),
(463, 'PS Lid 30cc', 1),
(464, 'PS Lid 260/320', 1),
(465, 'PS Lid 520cc', 1),
(466, 'Insert', 1),
(467, 'Paper Bowl-WF Lid Cover/Insert', 1),
(468, 'WF Insert', 1),
(469, 'WF Lid 780-1000cc', 1),
(470, 'Paper Kraft Bowl & Soup (Body)', 1),
(471, 'KB 500ml', 1),
(472, 'KB 750ml', 1),
(473, 'KB 1090ml', 1),
(474, 'KB 1000ml', 1),
(475, 'KB 1300ml', 1),
(476, 'KB 1200ml', 1),
(477, 'Paper Kraft Bowl & Soup Lid', 1),
(478, '500/750ml/1000mlPET', 1),
(479, '1090ml PET', 1),
(480, '1200ml PET', 1),
(481, '1300ml PET', 1),
(482, 'Paper Meal Box-BS', 1),
(483, 'Nacho XL BS', 1),
(484, 'NachoTray-S', 1),
(485, 'NachoTray-M', 1),
(486, 'NachoTray-L', 1),
(487, 'Nacho Special', 1),
(488, 'Burger Box BS', 1),
(489, 'BS Chleo M31', 1),
(490, 'Hotdog Box BS', 1),
(491, 'LBM BS Clamshell', 1),
(492, 'LB1 BS', 1),
(493, 'BS 700cc', 1),
(494, 'BS 1300cc', 1),
(495, 'BS 1300cc STD', 1),
(496, '2500cc BS', 1),
(497, '2 Division LB2 BS', 1),
(498, 'Paper Meal Box-WHITE', 1),
(499, 'Chleo M31', 1),
(500, 'M31 DPE', 1),
(501, 'Cleo M35', 1),
(502, 'M35 DPE', 1),
(503, 'BC M35', 1),
(504, 'Spag Box Large', 1),
(505, 'M44', 1),
(506, 'M47 SPC', 1),
(507, 'M47 Meal box', 1),
(508, 'BC M45 DPE', 1),
(509, 'NB2 700cc', 1),
(510, 'NB2  700cc 600s', 1),
(511, 'BC 850cc', 1),
(512, 'STC 1300cc', 1),
(513, 'MealBox 1300cc', 1),
(514, '880cc Half Chicken', 1),
(515, 'Mealbox 3500cc', 1),
(516, '1500cc W Chicken', 1),
(517, '2700cc White', 1),
(518, 'LB1', 1),
(519, 'Ecoss LB2', 1),
(520, 'Cleo LB2', 1),
(521, 'MealBox 2Div', 1),
(522, 'LB2 Trigem', 1),
(523, 'LR LB2', 1),
(524, 'LB3 Trigem', 1),
(525, 'Ecoss LB3', 1),
(526, 'LB3 Plain', 1),
(527, '3 Division LB3', 1),
(528, 'LBW 3Div', 1),
(529, '4 Division LB4', 1),
(530, 'Spag Box White PP', 1),
(531, 'Paper Plate', 1),
(532, '5x5 Round', 1),
(533, '7x7 Round', 1),
(534, '5x5 Square Plate', 1),
(535, '7x7 Square Plate', 1),
(536, 'Silver 9 Ecoss', 1),
(537, 'Silver 9 Trigem', 1),
(538, 'Eco Living Plate', 1),
(539, 'Paper Holder', 1),
(540, 'PET Bottle', 1),
(541, 'DW SQ 200ml', 1),
(542, 'DW SQ 250ml', 1),
(543, 'PPBOTTLE300ml', 1),
(544, 'DW SQ 300ml', 1),
(545, 'DW SQ 350ml', 1),
(546, 'DW SQ500ml', 1),
(547, 'PET bowl TF', 1),
(548, 'ZY-130D', 1),
(549, 'Pet Cup-ECO', 1),
(550, 'ECO8-CLR', 1),
(551, 'ECO10-CLR', 1),
(552, 'ECO12-CLR', 1),
(553, 'ECO8-W', 1),
(554, 'ECO10-W', 1),
(555, 'ECO12-W', 1),
(556, 'ECO16-W', 1),
(557, 'PET Jar', 1),
(558, 'Lengua PET90mm', 1),
(559, 'Lengua PET96mm', 1),
(560, 'Plastic Bilao', 1),
(561, 'Bilao 15', 1),
(562, 'Bilao 10', 1),
(563, 'Bilao 12', 1),
(564, 'Bilao 14', 1),
(565, 'Bilao 16', 1),
(566, 'Bilao 18', 1),
(567, 'Plastic Sando Bag', 1),
(568, 'Jumper-Mini-W', 1),
(569, 'Jumper-Tiny', 1),
(570, 'Jumper-M-W', 1),
(571, 'Jumper-M-C', 1),
(572, 'Jumper-M-R', 1),
(573, 'Jumper-L-C', 1),
(574, 'Jumper-L', 1),
(575, 'Expo-Tiny-CLR', 1),
(576, 'Expo-Med-CLR', 1),
(577, 'Expo-Large', 1),
(578, 'Finest-Tiny-W', 1),
(579, 'Finest-Med-W', 1),
(580, 'Finest-Large-W', 1),
(581, 'Ultra-Tiny-W', 1),
(582, 'Ultra-Medium-W', 1),
(583, 'Ultra-L-W', 1),
(584, 'Diplo-XL', 1),
(585, 'Diplo-Jumbo', 1),
(586, 'Jumper-Bio-Mn', 1),
(587, 'Jumper-Bio-T', 1),
(588, 'Jumper-Bio-M', 1),
(589, 'Jumper-Bio-L', 1),
(590, 'Jumper-Bio-XL', 1),
(591, 'Mercury-T-G', 1),
(592, 'Mercury-M', 1),
(593, 'PE Dear Diet', 1),
(594, 'Dolphin-Tiny-W', 1),
(595, 'Dolphin-M-W', 1),
(596, 'Dolphin', 1),
(597, 'Canada-M-W', 1),
(598, 'Canada-XL-W', 1),
(599, 'Plastic Supot', 1),
(600, 'Cutty Sark', 1),
(601, '3x10', 1),
(602, 'Eagle', 1),
(603, '4x8 A1', 1),
(604, '4x8 SP', 1),
(605, '4x12', 1),
(606, '8x11 Labo', 1),
(607, 'Okay Bag 16x24', 1),
(608, 'Okay Bag 20x30', 1),
(609, '8x12 SP', 1),
(610, '10x14 Labo', 1),
(611, '10x14 SP', 1),
(612, 'Plastic Utensils', 1),
(613, 'Bibbo Fork', 1),
(614, 'Bibbo Spoon', 1),
(615, 'EZ-Fork', 1),
(616, 'EZ-Spoon', 1),
(617, 'Spoon VMC', 1),
(618, 'Fork VMC', 1),
(619, 'LS Fork', 1),
(620, 'LS Spoon', 1),
(621, 'BNW Black Spoon', 1),
(622, 'BNW Black Fork', 1),
(623, 'BNW Big Fork', 1),
(624, 'BNW Big Spoon', 1),
(625, 'Spork LS', 1),
(626, 'Spork BNW', 1),
(627, 'Sfork Wht VMC', 1),
(628, 'Sfork Blk VMC', 1),
(629, 'Bio Spork', 1),
(630, 'Bio Fork', 1),
(631, 'Bio Spoon', 1),
(632, 'Fork-S10', 1),
(633, 'Spoon-S10', 1),
(634, 'IceCream Spoon', 1),
(635, 'Sundae Spn BNW', 1),
(636, 'FGSpoonSoup', 1),
(637, 'Sp & Fk Single Set', 1),
(638, 'Knife', 1),
(639, 'CS  Big  Fork', 1),
(640, 'CS  Big Spoon', 1),
(641, 'Wooden Spoon', 1),
(642, 'Wooden Fork', 1),
(643, 'Pouch Chicken Bag', 1),
(644, 'CB300x220', 1),
(645, 'Pouch-Nylon/PE', 1),
(646, '180x260', 1),
(647, '200x300', 1),
(648, 'Pouch-Stand up w/zip', 1),
(649, 'SUP 80Z-CLR', 1),
(650, 'SUP 100Z-CLR', 1),
(651, 'SUP 130Z-CLR', 1),
(652, 'SUP 150ZV2-CLR', 1),
(653, 'SUP 170Z-CLR', 1),
(654, 'SUP 80Z-HCHM', 1),
(655, 'SUP 100Z-HCHM', 1),
(656, 'SUP 130Z-HCHM', 1),
(657, 'SUP 150ZV2-HCHM', 1),
(658, 'SUP 170Z-HCHM', 1),
(659, 'SUP 120Z-3SCLR', 1),
(660, 'SUP 165Z-3SCLR', 1),
(661, 'PP Clamshell - STC', 1),
(662, 'Clamshell CB1', 1),
(663, 'Clamshell CB2', 1),
(664, 'Clamshell CB2D', 1),
(665, 'Sacks', 1),
(666, 'PPWoven White', 1),
(667, 'Sauce Cup - PET Dabba', 1),
(668, 'Pet SC 2oz', 1),
(669, 'PET SC 3oz', 1),
(670, 'PET SC 4oz', 1),
(671, 'PET SC 5oz', 1),
(672, 'PET SC 6oz', 1),
(673, 'Sauce Cup Hinged-DW', 1),
(674, 'HingedCup10ml', 1),
(675, 'HingedCup20ml', 1),
(676, 'HingedCup30ml', 1),
(677, 'HingedCup45ml', 1),
(678, 'HingedCup60ml', 1),
(679, 'HingedCup75ml', 1),
(680, 'HingedCup90ml', 1),
(681, 'HingedCup105ml', 1),
(682, 'HingedCup120ml', 1),
(683, 'HingedCup150ml', 1),
(684, 'HingedCup200ml', 1),
(685, 'HingedCup250ml', 1),
(686, 'Sauce Cup Hinged-FAS', 1),
(687, 'SC 20ml', 1),
(688, 'SC 30ml', 1),
(689, 'SC 60ml', 1),
(690, 'SC 90ml', 1),
(691, 'SC 120ml', 1),
(692, 'SC 150ml', 1),
(693, 'SC 250ml', 1),
(694, 'Sauce Cup Hinged-LS', 1),
(695, 'LS 1oz', 1),
(696, 'LS 2oz', 1),
(697, 'LS 3oz', 1),
(698, 'Sauce Cup Lid - PET Dabba', 1),
(699, 'PET LID', 1),
(700, 'Sauce Cup-Dabba', 1),
(701, 'Dabba 1oz', 1),
(702, 'Dabba 2oz', 1),
(703, 'Dabba 3oz', 1),
(704, 'Dabba 4oz', 1),
(705, 'Dabba 6oz', 1),
(706, 'Dabba PP Lid', 1),
(707, 'Sauce Cup-Gravy', 1),
(708, '30ml Clr Lid', 1),
(709, '30ml clr', 1),
(710, '30ml', 1),
(711, '30ml Lids', 1),
(712, '1.5oz GravyCup', 1),
(713, '2.5oz GravyCup', 1),
(714, '3.5oz GravyCup', 1),
(715, 'Gravy Cup Lid', 1),
(716, 'CC210', 1),
(717, 'CC240', 1),
(718, 'CC Lid', 1),
(719, 'SC180', 1),
(720, 'SC180-FLID', 1),
(721, 'SC180-CupLid', 1),
(722, 'Straw Pantali', 1),
(723, 'Stretch Film', 1),
(724, '20micronx500m', 1),
(725, '15micronx500-6', 1),
(726, '15micronx300m', 1),
(727, 'SF 17x500', 1),
(728, '17micronx500m', 1),
(729, '165mmx500m', 1),
(730, '15micronx300-8', 1),
(731, 'Sushi Trays', 1),
(732, 'Party Tray RND', 1),
(733, 'Tissue Paper', 1),
(734, 'BTVP-48/200/2P', 1),
(735, 'Pre Cut Tissue', 1),
(736, 'Precut Brown', 1),
(737, 'Quarter Fold-W', 1),
(738, 'Quarter Fold-B', 1),
(739, 'BTVP-48/1/150', 1),
(740, 'TNVP-5/1000', 1),
(741, 'PTVP-I', 1),
(742, 'PTVP-I 30gsm', 1),
(743, 'KTVP-I', 1),
(744, 'KTVP-TWIN', 1),
(745, 'KTVP-I/24/85', 1),
(746, 'HRT-6/200/1Ply', 1),
(747, 'J-Roll Tissue', 1),
(748, 'Trash Bag', 1),
(749, 'Small Black', 1),
(750, 'Medium Black', 1),
(751, 'Large Black', 1),
(752, 'XL Trash Bag Black', 1),
(753, 'XXL Black', 1),
(754, 'XL Clear', 1),
(755, 'XXL Clear', 1),
(756, 'Medium Green', 1),
(757, 'XXL Green', 1),
(758, 'Medium Yellow', 1),
(759, 'Large Yellow', 1),
(760, 'XXL Yellow', 1),
(761, 'Trash Bag Rolled', 1),
(762, 'Small Black R', 1),
(763, 'Medium Black R', 1),
(764, 'Large Black R', 1),
(765, 'XL Black R', 1),
(766, 'XXL Black Roll', 1),
(767, 'Medium Clear R', 1),
(768, 'Large Clear R', 1),
(769, 'XL Clear R', 1),
(770, 'XXL Clear Roll', 1),
(771, 'XXL Yellow R', 1),
(772, 'Tray-Aluminum', 1),
(773, '1009-B', 1),
(774, 'AC3326M', 1),
(775, 'AC3326M-L', 1),
(776, 'Printed Items', 1),
(777, 'Casino', 1),
(778, 'Buko Twist', 1),
(779, '12oz FGreen DW', 1),
(780, 'Bibbo RE750', 1),
(781, 'TRUFORM', 1),
(782, 'VMC', 1),
(783, 'FAS', 1),
(784, 'SHUREDEAL', 1),
(785, 'BRIGHTCUPS', 1),
(786, 'STYROTECH', 1),
(787, 'HAHSY', 1),
(788, 'HEJAM', 1),
(789, 'GEORGE ENTS', 1),
(790, 'ALL YEAR', 1);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `active`) VALUES
(4, 'Microscope', 1);

-- --------------------------------------------------------

--
-- Table structure for table `company`
--

CREATE TABLE `company` (
  `id` int(11) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `service_charge_value` varchar(255) NOT NULL,
  `vat_charge_value` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `currency` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `company`
--

INSERT INTO `company` (`id`, `company_name`, `service_charge_value`, `vat_charge_value`, `address`, `phone`, `country`, `message`, `currency`) VALUES
(1, 'Sonpac Marketing', '0', '0', '53 5th St, Grace Park East, Caloocan, 1403 Metro Manila', '(123) 456-7890', 'Philippines', 'Sample message<br>', 'PHP');

-- --------------------------------------------------------

--
-- Table structure for table `groups`
--

CREATE TABLE `groups` (
  `id` int(11) NOT NULL,
  `group_name` varchar(255) NOT NULL,
  `permission` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `groups`
--

INSERT INTO `groups` (`id`, `group_name`, `permission`) VALUES
(1, 'Administrator', 'a:36:{i:0;s:10:\"createUser\";i:1;s:10:\"updateUser\";i:2;s:8:\"viewUser\";i:3;s:10:\"deleteUser\";i:4;s:11:\"createGroup\";i:5;s:11:\"updateGroup\";i:6;s:9:\"viewGroup\";i:7;s:11:\"deleteGroup\";i:8;s:11:\"createBrand\";i:9;s:11:\"updateBrand\";i:10;s:9:\"viewBrand\";i:11;s:11:\"deleteBrand\";i:12;s:14:\"createCategory\";i:13;s:14:\"updateCategory\";i:14;s:12:\"viewCategory\";i:15;s:14:\"deleteCategory\";i:16;s:11:\"createStore\";i:17;s:11:\"updateStore\";i:18;s:9:\"viewStore\";i:19;s:11:\"deleteStore\";i:20;s:15:\"createAttribute\";i:21;s:15:\"updateAttribute\";i:22;s:13:\"viewAttribute\";i:23;s:15:\"deleteAttribute\";i:24;s:13:\"createProduct\";i:25;s:13:\"updateProduct\";i:26;s:11:\"viewProduct\";i:27;s:13:\"deleteProduct\";i:28;s:11:\"createOrder\";i:29;s:11:\"updateOrder\";i:30;s:9:\"viewOrder\";i:31;s:11:\"deleteOrder\";i:32;s:11:\"viewReports\";i:33;s:13:\"updateCompany\";i:34;s:11:\"viewProfile\";i:35;s:13:\"updateSetting\";}'),
(4, 'Owners', 'a:36:{i:0;s:10:\"createUser\";i:1;s:10:\"updateUser\";i:2;s:8:\"viewUser\";i:3;s:10:\"deleteUser\";i:4;s:11:\"createGroup\";i:5;s:11:\"updateGroup\";i:6;s:9:\"viewGroup\";i:7;s:11:\"deleteGroup\";i:8;s:11:\"createBrand\";i:9;s:11:\"updateBrand\";i:10;s:9:\"viewBrand\";i:11;s:11:\"deleteBrand\";i:12;s:14:\"createCategory\";i:13;s:14:\"updateCategory\";i:14;s:12:\"viewCategory\";i:15;s:14:\"deleteCategory\";i:16;s:11:\"createStore\";i:17;s:11:\"updateStore\";i:18;s:9:\"viewStore\";i:19;s:11:\"deleteStore\";i:20;s:15:\"createAttribute\";i:21;s:15:\"updateAttribute\";i:22;s:13:\"viewAttribute\";i:23;s:15:\"deleteAttribute\";i:24;s:13:\"createProduct\";i:25;s:13:\"updateProduct\";i:26;s:11:\"viewProduct\";i:27;s:13:\"deleteProduct\";i:28;s:11:\"createOrder\";i:29;s:11:\"updateOrder\";i:30;s:9:\"viewOrder\";i:31;s:11:\"deleteOrder\";i:32;s:11:\"viewReports\";i:33;s:13:\"updateCompany\";i:34;s:11:\"viewProfile\";i:35;s:13:\"updateSetting\";}');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `bill_no` varchar(255) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_address` varchar(255) NOT NULL,
  `customer_phone` varchar(255) NOT NULL,
  `date_time` varchar(255) NOT NULL,
  `gross_amount` varchar(255) NOT NULL,
  `service_charge_rate` varchar(255) NOT NULL,
  `service_charge` varchar(255) NOT NULL,
  `vat_charge_rate` varchar(255) NOT NULL,
  `vat_charge` varchar(255) NOT NULL,
  `net_amount` varchar(255) NOT NULL,
  `discount` varchar(255) NOT NULL,
  `paid_status` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `bill_no`, `customer_name`, `customer_address`, `customer_phone`, `date_time`, `gross_amount`, `service_charge_rate`, `service_charge`, `vat_charge_rate`, `vat_charge`, `net_amount`, `discount`, `paid_status`, `user_id`) VALUES
(2, 'BILPR-DE93', 'KRISTYAN', 'DYAN', '09222222222', '1774937251', '1475.00', '13', '191.75', '10', '147.50', '1814.25', '', 2, 1),
(3, 'BILPR-6FB1', 'KRISTYAN', 'DYAN', '0922222222', '1774937442', '1475.00', '13', '191.75', '10', '147.50', '1814.25', '', 2, 1),
(4, 'BILPR-86E1', 'danreb', 'ay quezon province', '02020202002', '1775879275', '3295.00', '13', '428.35', '10', '329.50', '4052.85', '', 2, 1),
(5, 'BILPR-7514', 'sabon', 'pabango', '12344553553', '1775884232', '14655.00', '0', '0', '0', '0', '14655.00', '', 2, 1),
(6, '201613232', 'KRISTYAN', 'CALOOCAN', '09222222222', '1775887410', '2950.00', '0', '0', '0', '0', '2950.00', '', 2, 1),
(7, '201613233', 'KRISTYAN', 'CALOOCAN', '09222222222', '1775887943', '5900.00', '0', '0', '0', '0', '5900.00', '', 2, 1),
(8, '25000', 'KRISTYAN', 'CALOOCAN', '09222222222', '1775888255', '5900.00', '0', '0', '0', '0', '5900.00', '', 2, 1),
(10, '25001', 'LEO', 'TUGEGARAW', '09132654953', '1775893350', '1820.00', '0', '0', '0', '0', '1820.00', '', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders_item`
--

CREATE TABLE `orders_item` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `qty` varchar(255) NOT NULL,
  `rate` varchar(255) NOT NULL,
  `amount` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `orders_item`
--

INSERT INTO `orders_item` (`id`, `order_id`, `product_id`, `qty`, `rate`, `amount`) VALUES
(3, 2, 4, '1', '1475', '1475.00'),
(4, 3, 4, '1', '1475', '1475.00'),
(5, 4, 4, '1', '1475', '1475.00'),
(6, 4, 3, '1', '1820', '1820.00'),
(7, 5, 4, '1', '1475', '1475.00'),
(8, 5, 3, '1', '1820', '1820.00'),
(9, 5, 4, '1', '1475', '1475.00'),
(10, 5, 3, '1', '1820', '1820.00'),
(11, 5, 4, '1', '1475', '1475.00'),
(12, 5, 3, '1', '1820', '1820.00'),
(13, 5, 4, '1', '1475', '1475.00'),
(14, 5, 3, '1', '1820', '1820.00'),
(15, 5, 4, '1', '1475', '1475.00'),
(16, 6, 4, '2', '1475', '2950.00'),
(17, 7, 4, '4', '1475', '5900.00'),
(18, 8, 4, '4', '1475', '5900.00'),
(26, 10, 3, '1', '1820', '1820.00');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `sku` varchar(255) NOT NULL,
  `cost_price` varchar(255) NOT NULL DEFAULT '0',
  `price` varchar(255) NOT NULL,
  `qty` varchar(255) NOT NULL,
  `image` text NOT NULL,
  `description` text NOT NULL,
  `attribute_value_id` text DEFAULT NULL,
  `brand_id` text NOT NULL,
  `category_id` text NOT NULL,
  `store_id` int(11) NOT NULL,
  `availability` int(11) NOT NULL,
  `balance` varchar(255) DEFAULT '0',
  `actual_inventory` varchar(255) DEFAULT '0',
  `qty_actual_inventory` varchar(255) DEFAULT '0',
  `units` varchar(255) DEFAULT '',
  `amount_per_item_cog` varchar(255) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stores`
--

CREATE TABLE `stores` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `stores`
--

INSERT INTO `stores` (`id`, `name`, `active`) VALUES
(3, 'COFTA', 1),
(4, 'Synergy', 0),
(5, 'additional', 0),
(6, 'ecological', 0),
(7, 'worldform', 0),
(8, 'skz', 0),
(9, '1st Concept', 0),
(10, 'bright cups', 0),
(11, 'Greeco', 0),
(12, 'Trigem / Hahsy', 0),
(13, 'world form', 0),
(14, 'jk', 0),
(15, 'done well', 0),
(16, 'styrotech', 0),
(17, 'Truform', 0),
(18, 'Brightcups', 0),
(19, 'Shuredeal', 0),
(20, 'Shguredeal', 0),
(21, 'vmc', 0),
(22, 'Hejam', 0),
(23, 'Donewell', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `firstname` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `gender` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `firstname`, `lastname`, `phone`, `gender`) VALUES
(1, 'admin', '$2y$10$ZrBk2zWOLhPAaOhncDBJv.pKAfhFYywahFQXY4NXDmhOcaRtLdAfS', 'admin@admin.com', 'admin', 'a', '12345678910', 1);

-- --------------------------------------------------------

--
-- Table structure for table `user_group`
--

CREATE TABLE `user_group` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `user_group`
--

INSERT INTO `user_group` (`id`, `user_id`, `group_id`) VALUES
(1, 1, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attributes`
--
ALTER TABLE `attributes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attribute_value`
--
ALTER TABLE `attribute_value`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `company`
--
ALTER TABLE `company`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `groups`
--
ALTER TABLE `groups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders_item`
--
ALTER TABLE `orders_item`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stores`
--
ALTER TABLE `stores`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_group`
--
ALTER TABLE `user_group`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attributes`
--
ALTER TABLE `attributes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `attribute_value`
--
ALTER TABLE `attribute_value`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=791;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `company`
--
ALTER TABLE `company`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `groups`
--
ALTER TABLE `groups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `orders_item`
--
ALTER TABLE `orders_item`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1619;

--
-- AUTO_INCREMENT for table `stores`
--
ALTER TABLE `stores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user_group`
--
ALTER TABLE `user_group`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
