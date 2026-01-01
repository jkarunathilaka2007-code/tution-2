-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql100.infinityfree.com
-- Generation Time: Dec 31, 2025 at 11:41 PM
-- Server version: 10.6.22-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_40275469_techhub_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cameras`
--

CREATE TABLE `cameras` (
  `id` int(11) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `model` varchar(100) DEFAULT NULL,
  `camera_type` varchar(100) DEFAULT NULL,
  `sensor_type` varchar(100) DEFAULT NULL,
  `megapixels` varchar(50) DEFAULT NULL,
  `lens_focal_length` varchar(100) DEFAULT NULL,
  `aperture` varchar(50) DEFAULT NULL,
  `zoom` varchar(100) DEFAULT NULL,
  `iso_range` varchar(100) DEFAULT NULL,
  `shutter_speed` varchar(100) DEFAULT NULL,
  `image_stabilization` varchar(50) DEFAULT NULL,
  `display` varchar(100) DEFAULT NULL,
  `viewfinder` varchar(100) DEFAULT NULL,
  `video_resolution` varchar(100) DEFAULT NULL,
  `connectivity` varchar(100) DEFAULT NULL,
  `battery_life` varchar(100) DEFAULT NULL,
  `storage_type` varchar(100) DEFAULT NULL,
  `weight` varchar(50) DEFAULT NULL,
  `dimensions` varchar(100) DEFAULT NULL,
  `additional_features` text DEFAULT NULL,
  `main_image` varchar(255) DEFAULT NULL,
  `extra_image` varchar(255) DEFAULT NULL,
  `review_link1` varchar(255) DEFAULT NULL,
  `review_link2` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cameras`
--

INSERT INTO `cameras` (`id`, `brand`, `model`, `camera_type`, `sensor_type`, `megapixels`, `lens_focal_length`, `aperture`, `zoom`, `iso_range`, `shutter_speed`, `image_stabilization`, `display`, `viewfinder`, `video_resolution`, `connectivity`, `battery_life`, `storage_type`, `weight`, `dimensions`, `additional_features`, `main_image`, `extra_image`, `review_link1`, `review_link2`, `created_at`) VALUES
(2, 'Nikon', 'COOLPIX P1100', 'Bridge (fixed-lens, superzoom)', 'CMOS (1/2.3-inch type)', '16.0 effective megapixels', 'NIKKOR lens, 4.3-539 mm (equivalent to 24-3000 mm in 35mm format)', 'f/2.8 – f/8 (variable)', 'Optical: 125×; Digital/“Dynamic Fine Zoom” up to approx 4× (or “equivalent approx 12000 mm”)', 'ISO 100–6400', 'Still images: 1/4000 s max; also up to 60 s min (and longer in special', 'Optical VR (lens-shift) + electronic VR for movies', '3.2-inch vari-angle TFT LCD, approx 921k-dots', 'Electronic viewfinder (OLED), approx 2,359k-dots', '4K UHD (3840×2160) at 30/25p; Full HD 1080p; etc', 'USB-C, HDMI micro (Type D), Wi-Fi & Bluetooth & accessory terminal & hot shoe', 'Approx. 250–260 shots (CIPA) with included Lithium-Ion battery (EN-EL20a)', 'SD / SDHC / SDXC memory cards (UHS-I support)', 'Approx. 1410 g (including battery & memory card)', '146.3 × 118.8 × 181.3 mm (5.8 × 4.7 × 7.2 in)', 'RAW (NRW) support; Bird-watching mode with expanded AF area; Fireworks mode; Accessory shoe; Vari-angle LCD; Control ring; Macro close-focusing to ~1 cm at wide end; Super-telephoto reach; etc.', 'uploads/6901b6a065a39_011738709149_1877284.jpg', 'uploads/6901b6a065b44_011738709312_IMG_2421901.jpg', 'https://youtu.be/1OmDxMq7MRQ?si=qwe9QZJNQZxKe5_y', 'https://youtu.be/gHS8xMLBV88?si=yMd9mny_j7ABDyMf', '2025-10-29 06:39:28'),
(3, 'Sony', 'Cyber-shot DSC-RX10 IV', 'Bridge (fixed-lens, superzoom)', '1-inch (13.2 × 8.8 mm) Stacked CMOS (“Exmor RS”)', 'Effective ~20.1 MP (≈21 MP actual)', 'ZEISS Vario-Sonnar T* lens; 8.8-220 mm (35 mm equivalent approx. 24-600 mm)', 'f/2.4 (wide) – f/4 (tele)', 'Optical 25× (24-600 mm eq)', 'ISO 100-12,800 (expandable to 64-25,600)', 'Mechanical: up to ~1/32000 s (with electronic shutter) and minimum ~30 s; Continuous shooting up to ', 'Optical SteadyShot lens-based stabilization (4.5 s', '3.0″ tilting LCD touchscreen, approx 1.44 million dots', 'Electronic Viewfinder (EVF), approx 2,359k‐dots (≈2.36 million) OLED, covering 100%', '4K UHD (3840×2160) up to 30p; Full HD up to 120p or higher (super-slow motion up to 960fps)', 'Wi-Fi, NFC, Bluetooth; Micro HDMI (Type D), USB Micro, microphone input', 'Approx 370 shots (CIPA) with NP-FW50 battery (varies by usage)', 'SD / SDHC / SDXC memory cards + Memory Stick Duo/Pro Hybrid slot', 'Approximately 1,095 g with battery and memory card', 'Approx 132.5 × 94.0 × 145.0 mm (W×H×D) (lens extended)', '• Ultra-fast AF acquisition ~0.03 s with 315 point phase-detection AF \r\nSTEMMER IMAGING USA\r\n+1\r\n\r\n• RAW image capture support \r\nDPReview\r\n\r\n• Proxy video recording for easier editing \r\nSony\r\n\r\n• Weather/dust-resistant magnesium alloy body (in many markets)', 'uploads/69020ed066b2f_021505211426_IMG_868051.jpg', 'uploads/69020ed0670e2_021505211426_IMG_868055.jpg', 'https://youtu.be/piVizzzImEU?si=-b-4vcay8DTzVfU4', 'https://youtu.be/4Cw856cbyNI?si=UoHlMAr2wUzUGlB3', '2025-10-29 12:55:44'),
(4, 'Nikon', 'Nikon COOLPIX P1000', 'Bridge (fixed‐lens superzoom)', 'CMOS, 1/2.3-inch type (6.17 × 4.55 mm approx)', '16.0 effective megapixels', 'NIKKOR lens, 4.3-539 mm (35 mm equivalent: 24-3000 mm)', 'f/2.8 (wide) – f/8 (tele)', 'Optical: 125×; Dynamic Fine Zoom up to ~250×', 'ISO 100-6400', 'Still images: 1/4000 s max; 30 s min (manual)', 'Dual Detect Optical VR (vibration reduction)', '3.2″ vari-angle LCD, approx 921k-dots', 'Electronic Viewfinder (OLED) approx 2.36 million dots', '4K UHD (3840×2160) up to 30p; Full HD up to 60p', 'Wi-Fi, Bluetooth (SnapBridge), HDMI, micro-phone input', 'Approx ~250 shots (CIPA standard)', 'SD / SDHC / SDXC memory cards', 'Approx 1415 g (with battery & memory card)', '146.3 × 118.8 × 181.3 mm', 'RAW image support; integrated control ring; super-telephoto capability; hot shoe for external flashes; built-in hot shoe & accessory terminal', 'uploads/69020fb0a51ca_031531191035_1423182.jpg', 'uploads/69020fb0a5510_031531191633_IMG_1022842.jpg', 'https://youtu.be/7dJfRBpXXhg?si=WtCm9l5ColWbyBZE', 'https://youtu.be/BZOpBHGUBxY?si=l00A0i_mb9EWaJwm', '2025-10-29 12:59:28');

-- --------------------------------------------------------

--
-- Table structure for table `devices`
--

CREATE TABLE `devices` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `ram` varchar(50) DEFAULT NULL,
  `storage` varchar(50) DEFAULT NULL,
  `battery` varchar(100) DEFAULT NULL,
  `network` varchar(100) DEFAULT NULL,
  `launch` varchar(100) DEFAULT NULL,
  `body` varchar(200) DEFAULT NULL,
  `display` varchar(100) DEFAULT NULL,
  `platform` varchar(100) DEFAULT NULL,
  `memory` varchar(100) DEFAULT NULL,
  `main_camera` varchar(200) DEFAULT NULL,
  `selfie_camera` varchar(200) DEFAULT NULL,
  `sounds` varchar(200) DEFAULT NULL,
  `comms` varchar(200) DEFAULT NULL,
  `features` text DEFAULT NULL,
  `review1` varchar(255) DEFAULT NULL,
  `review2` varchar(255) DEFAULT NULL,
  `main_image` varchar(255) DEFAULT NULL,
  `extra_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL
) ;

--
-- Dumping data for table `devices`
--

INSERT INTO `devices` (`id`, `name`, `brand`, `ram`, `storage`, `battery`, `network`, `launch`, `body`, `display`, `platform`, `memory`, `main_camera`, `selfie_camera`, `sounds`, `comms`, `features`, `review1`, `review2`, `main_image`, `extra_images`, `created_at`) VALUES
(3, 'Samsung Galaxy A06', 'samsung', '6GB', '128GB', 'Type	Li-Po 5000 mAh, non-removable Charging	25W wired', 'Technology	GSM / HSPA / LTE 2G bands	GSM 850 / 900 / 1800 / 1900 - SIM 1 & SIM 2 (dual-SIM model onl', 'Announced	2024, August 16 Status	Available. Released 2024, August 22', 'Dimensions	167.3 x 77.3 x 8 mm (6.59 x 3.04 x 0.31 in) Weight	189 g (6.67 oz) Build	Glass front, plastic back, plastic frame SIM	Single SIM (Nano-SIM) or Dual SIM (Nano-SIM, dual stand-by)', 'Type	PLS LCD Size	6.7 inches, 108.4 cm2 (~83.8% screen-to-body ratio) Resolution	720 x 1600 pixels, ', 'OS	Android 14, up to 2 major Android upgrades Chipset	Mediatek Helio G85 (12 nm) CPU	Octa-core (2x2.', 'Card slot	microSDXC (dedicated slot) Internal	64GB 4GB RAM, 128GB 6GB RAM', 'Dual	50 MP, f/1.8, (wide), AF 2 MP, f/2.4, (depth) Features	LED flash Video	1080p@30/60fps', 'Single	8 MP, f/2.0 Video	Yes', 'Loudspeaker	Yes 3.5mm jack	Yes', '', 'Sensors	Fingerprint (side-mounted), accelerometer, proximity, compass', 'https://youtu.be/jwrRHnYIID4?si=tFWW90Xc-R2ej204', 'https://youtu.be/ymBzbdns8MM?si=2ydyatPfAxDYZ-jd', '1761572363mainSamsungGalaxyA06-500x500.jpg', NULL, '2025-10-27 13:39:23'),
(4, 'Infinix Hot 40i', 'infinix', '8GB', '128GB', 'Type	5000 mAh, non-removable Charging	18W wired Reverse wired', 'Technology	GSM / HSPA / LTE 2G bands	GSM 850 / 900 / 1800 / 1900 - SIM 1 & SIM 2 3G bands	HSDPA 850 ', 'Announced	2023, December 05 Status	Available. Released 2023, December', 'Dimensions	163.6 x 75.6 x 8.3 mm (6.44 x 2.98 x 0.33 in)                          Weight	190 g (6.70 oz) Build	Glass front, plastic back, plastic frame SIM	Dual SIM (Nano-SIM, dual stand-by)', 'Type	IPS LCD, 90Hz, 480 nits (peak) Size	6.56 inches, 103.4 cm2 (~83.6% screen-to-body ratio) Resolu', 'OS	Android 13, XOS 13 Chipset	Unisoc T606 (12 nm) CPU	Octa-core (2x1.6 GHz Cortex-A75 & 6x1.6 GHz Co', 'Card slot	microSDXC (dedicated slot) Internal	128GB 4GB RAM, 128GB 8GB RAM, 256GB 8GB RAM', 'Single	50 MP, f/1.6, (wide), AF 0.08 MP, (auxiliary lens) Features	Quad-LED flash, HDR, panorama Video	1080p@30fps', 'Single	32 MP, f/2.2, (wide) Features	Dual-LED flash Video	1080p@30fps', 'Loudspeaker	Yes 3.5mm jack	Yes', 'WLAN	Wi-Fi 802.11 a/b/g/n/ac, dual-band Bluetooth	Yes Positioning	GPS NFC	Yes (market/region dependent) Radio	FM radio USB	USB Type-C 2.0, OTG', 'Sensors	Fingerprint (side-mounted), accelerometer, proximity, compass', 'https://youtu.be/eB5cMCZANr8?si=FIi5RCkGhQkctUvx', 'https://youtu.be/yIv7_3pkqgg?si=UwBOnF0lA5tEYoJ9', '68ff8293e4509.jpg', NULL, '2025-10-27 14:32:51'),
(6, 'Samsung Galaxy S25', 'samsung', '12GB', '156GB', 'Active use score 13:09h', 'Technology	GSM / CDMA / HSPA / EVDO / LTE / 5G 2G bands	GSM 850 / 900 / 1800 / 1900  	CDMA 800 / 190', 'Launch	Announced	2025, January 22 Status	Available. Released 2025, February 03', 'Dimensions	146.9 x 70.5 x 7.2 mm (5.78 x 2.78 x 0.28 in) Weight	162 g (5.71 oz) Build	Glass front (Gorilla Glass Victus 2), glass back (Gorilla Glass Victus 2), aluminum frame SIM	Nano-SIM + Nano-SIM ', 'Type	Dynamic LTPO AMOLED 2X, 120Hz, 480Hz PWM, HDR10+, 2600 nits (peak) Size	6.2 inches, 94.4 cm2 (~', 'OS	Android 15, up to 7 major Android upgrades, One UI 7 Chipset	Qualcomm SM8750-AC Snapdragon 8 Elit', 'Card slot	No Internal	128GB 12GB RAM, 256GB 12GB RAM, 512GB 12GB RAM  	UFS 4.0', 'Triple	50 MP, f/1.8, 24mm (wide), 1/1.56\", 1.0µm, dual pixel PDAF, OIS 10 MP, f/2.4, 67mm (telephoto), 1/3.94\", 1.0µm, PDAF, OIS, 3x optical zoom 12 MP, f/2.2, 13mm, 120˚ (ultrawide), 1/2.55\" 1.4µm, S', 'Single	12 MP, f/2.2, 26mm (wide), 1/3.2\", 1.12µm, dual pixel PDAF Features	HDR, HDR10+ Video	4K@30/60fps, 1080p@30fps', 'Loudspeaker	Yes, with stereo speakers 3.5mm jack	No  	32-bit/384kHz audio Tuned by AKG', 'WLAN	Wi-Fi 802.11 a/b/g/n/ac/6e/7, tri-band, Wi-Fi Direct Bluetooth	5.4, A2DP, LE Positioning	GPS, GLONASS, BDS, GALILEO, QZSS NFC	Yes Radio	No USB	USB Type-C 3.2, DisplayPort 1.2, OTG', 'Sensors	Fingerprint (under display, ultrasonic), accelerometer, gyro, proximity, compass, barometer\r\n 	Samsung DeX, Samsung Wireless DeX (desktop experience support)\r\nCircle to Search', 'https://youtu.be/1HFLee3XkcE?si=jLJbHlQExHHl_Sja', 'https://youtu.be/5-iw87Uocn0?si=Rcl8Pt7XPf2uoJxz', '69001cd1eb4f0.jpg', NULL, '2025-10-28 01:30:58'),
(7, 'Samsung Galaxy A16 5G', 'samsung', '8GB', '256GB', 'Type	5000 mAh Charging	25W wired', 'Technology	GSM / HSPA / LTE / 5G', 'Announced	2024, October 07', 'Dimensions	164.4 x 77.9 x 7.9 mm (6.47 x 3.07 x 0.31 in) Weight	200 g (7.05 oz) Build	Glass front, plastic back, plastic frame SIM	Nano-SIM Nano-SIM + Nano-SIM  	IP54 dust protected and water resistan', 'Type	Super AMOLED, 90Hz, 800 nits (HBM) Size	6.7 inches, 110.2 cm2 (~86.0% screen-to-body ratio) Res', 'OS	Android 14, up to 6 major Android upgrades, One UI 6.1 Chipset	Exynos 1330 (5 nm) or Mediatek Dim', 'Card slot	microSDXC (uses shared SIM slot) Internal	128GB 4GB RAM, 128GB 6GB RAM, 128GB 8GB RAM, 256', 'Triple	50 MP, f/1.8, (wide), 1/2.76\", 0.64µm, AF 5 MP, f/2.2, (ultrawide), 1/5.0\", 1.12µm 2 MP, f/2.4, (macro) Features	LED flash, panorama, HDR Video	1080p@30fps, gyro-EIS', 'Single	13 MP, f/2.0, (wide), 1/3.1\", 1.12µm Video	1080p@30fps', 'Loudspeaker	Yes 3.5mm jack	No', 'WLAN	Wi-Fi 802.11 a/b/g/n/ac, dual-band, Wi-Fi Direct Bluetooth	5.3, A2DP, LE Positioning	GPS, GALILEO, GLONASS, BDS, QZSS NFC	Yes (market/region dependent) Radio	No USB	USB Type-C 2.0', 'Sensors	Fingerprint (side-mounted), accelerometer, gyro, compass\r\n 	Virtual proximity sensing', 'https://youtu.be/ZLIjzl4JqJI?si=yLwZcqRo2FxSymOV', 'https://youtu.be/34I0qptu2DA?si=6NAgWNsFCTQfqFif', '69001dd0db8b1.jpg', NULL, '2025-10-28 01:35:12'),
(8, 'Samsung Galaxy F06 5G', 'samsung', '4GB', '128GB', 'Type	Li-Ion 5000 mAh Charging	25W wired', 'Technology	GSM / HSPA / LTE / 5G 2G bands	GSM 850 / 900 / 1800 / 1900 3G bands	HSDPA 850 / 900 / 210', '2025, February 12', '167.4 x 77.4 x 8 mm (6.59 x 3.05 x 0.31 in) Weight	191 g (6.74 oz) Build	Glass front, plastic back, plastic frame SIM	Nano-SIM + Nano-SIM', 'Type	PLS LCD, 800 nits (HBM) Size	6.7 inches, 108.4 cm2 (~83.6% screen-to-body ratio) Resolution	720', 'OS	Android 15, up to 4 major Android upgrades, One UI Core 7.0 Chipset	Mediatek Dimensity 6300 (6 nm', 'Card slot	microSDXC (uses shared SIM slot) Internal	64GB 4GB RAM, 128GB 4GB RAM, 128GB 6GB RAM', 'Dual	50 MP, f/1.8, (wide), PDAF 2 MP, f/2.4, (depth) Features	LED flash Video	1080p@30/60fps', 'Single	8 MP, f/2.0, (wide), 1/4.0\", 1.12µm Video	Yes', 'Loudspeaker	Yes 3.5mm jack	Yes', 'WLAN	Wi-Fi 802.11 a/b/g/n/ac, dual-band, Wi-Fi Direct Bluetooth	5.3, A2DP, LE Positioning	GPS, GLONASS, GALILEO, BDS NFC	No Radio	Unspecified USB	USB Type-C 2.0, OTG', 'Sensors	Fingerprint (side-mounted), accelerometer, proximity, compass', 'https://youtu.be/bqO7RB_BPas?si=rsGL900pnLyl-3wt', 'https://youtu.be/bdWP3LrHIGI?si=yLYm4szw6XcSbU3C', '69001ee150bda.jpg', NULL, '2025-10-28 01:39:45'),
(9, 'Samsung Galaxy M16 5G', 'samsung', '6GB', '128GB', 'Type	5000 mAh Charging	25W wired', 'Technology	GSM / HSPA / LTE / 5G 2G bands	GSM 850 / 900 / 1800 / 1900 3G bands	HSDPA 850 / 900 / 170', 'Announced	2025, February 27 Status	Available. Released 2025, March 05', 'Dimensions	164.4 x 77.9 x 7.9 mm (6.47 x 3.07 x 0.31 in) Weight	191 g (6.74 oz) Build	Glass front, plastic back, plastic frame SIM	Nano-SIM + Nano-SIM', 'Type	Super AMOLED, 90Hz, 800 nits (HBM) Size	6.7 inches, 110.2 cm2 (~86.0% screen-to-body ratio) Res', 'OS	Android 15, up to 6 major Android upgrades, One UI 7 Chipset	Mediatek Dimensity 6300 (6 nm) CPU	O', 'Card slot	microSDXC (uses shared SIM slot) Internal	128GB 4GB RAM, 128GB 6GB RAM, 128GB 8GB RAM, 256', 'Triple	50 MP, f/1.8, (wide), 1/2.76\", 0.64µm, AF 5 MP, f/2.2, (ultrawide), 1/5.0\", 1.12µm 2 MP, f/2.4, (macro) Features	LED flash, panorama, HDR Video	1080p@30fps, gyro-EIS', 'Single	13 MP, f/2.0, (wide), 1/3.1\", 1.12µm Video	1080p@30fps', 'Loudspeaker	Yes 3.5mm jack	No', 'WLAN	Wi-Fi 802.11 a/b/g/n/ac, dual-band, Wi-Fi Direct Bluetooth	5.3, A2DP, LE Positioning	GPS, GALILEO, GLONASS, BDS, QZSS NFC	Yes Radio	No USB	USB Type-C 2.0', 'Sensors	Fingerprint (side-mounted), accelerometer, gyro, proximity, compass', 'https://youtu.be/Kwu7_knqNJo?si=qdDP1o8ZdymfwCf6', 'https://youtu.be/rsVhw5BmrTM?si=cXe2OtYR8gx4zl78', '69001fd4bd04e.jpg', NULL, '2025-10-28 01:43:48');

-- --------------------------------------------------------

--
-- Table structure for table `laptops`
--

CREATE TABLE `laptops` (
  `id` int(11) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `laptop_name` varchar(255) DEFAULT NULL,
  `main_image` varchar(255) DEFAULT NULL,
  `extra_images` text DEFAULT NULL,
  `processor` varchar(255) DEFAULT NULL,
  `chipset` varchar(255) DEFAULT NULL,
  `storage` varchar(100) DEFAULT NULL,
  `memory` varchar(100) DEFAULT NULL,
  `display` varchar(255) DEFAULT NULL,
  `graphics` varchar(100) DEFAULT NULL,
  `screen_to_body_ratio` varchar(50) DEFAULT NULL,
  `color_gamut` varchar(50) DEFAULT NULL,
  `brightness` varchar(50) DEFAULT NULL,
  `dimensions` varchar(100) DEFAULT NULL,
  `weight` varchar(50) DEFAULT NULL,
  `battery_type` varchar(100) DEFAULT NULL,
  `battery_life` varchar(100) DEFAULT NULL,
  `battery_recharge_time` varchar(100) DEFAULT NULL,
  `wireless` varchar(255) DEFAULT NULL,
  `product_color` varchar(100) DEFAULT NULL,
  `keyboard` varchar(255) DEFAULT NULL,
  `camera` varchar(255) DEFAULT NULL,
  `audio` varchar(100) DEFAULT NULL,
  `pointing_device` varchar(100) DEFAULT NULL,
  `ports` text DEFAULT NULL,
  `power_supply_type` varchar(100) DEFAULT NULL,
  `operating_system` varchar(100) DEFAULT NULL,
  `review_link1` varchar(255) DEFAULT NULL,
  `review_link2` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laptops`
--

INSERT INTO `laptops` (`id`, `brand`, `laptop_name`, `main_image`, `extra_images`, `processor`, `chipset`, `storage`, `memory`, `display`, `graphics`, `screen_to_body_ratio`, `color_gamut`, `brightness`, `dimensions`, `weight`, `battery_type`, `battery_life`, `battery_recharge_time`, `wireless`, `product_color`, `keyboard`, `camera`, `audio`, `pointing_device`, `ports`, `power_supply_type`, `operating_system`, `review_link1`, `review_link2`) VALUES
(6, 'hp', 'Hp 15 fd0675TU – i3', 'uploads/lap1.jpg', '', 'Intel Core i3-N305 (6M Cache,8 Core, up to 3.80 GHz)', 'SoC', '512GB Solid State Drive (SSD) PCIe NVMe M.2', '8GB DDR4-SDRAM 3200 MHz (1 x 8 GB)', '15.6” diagonal Full HD (1920 x 1080) IPS anti-glare display, micro-edge, BrightView, 250 nits, 45%', 'Intel UHD Graphics', '85% without speakers', '62.5%', '250 nits', '359.8 mm × 236 mm × 18.6 mm', '1.59 Kg', '3-cell, 41 Wh Li-ion', '7 hours 30 minutes', 'approximately 50% in 45 minutes', 'Wi-Fi 6 (802.11ax) and Bluetooth 5.3', 'Natural Silver look', 'Full-size keyboard with Numeric keypad', 'HP True Vision 720p HD camera with integrated dual array digital microphones', 'Most laptops in this class (15.6″, mainstream) include two stereo speakers, integrated mic, and audi', '1 × USB Type-C® port (SuperSpeed, 5 Gbps data rate) — data transfer only; does not support charging ', '1 x SuperSpeed USB Type-C 5Gbps signaling rate | 2 x SuperSpeed USB Type-A 5Gbps signaling rate | 1 x HDMI 1.4b | 1 x AC smart pin | 1 x headphone/microphone combo', '45W Smart AC Power Adapter', 'Windows 11', 'https://youtu.be/1OmDxMq7MRQ?si=qwe9QZJNQZxKe5_y', 'https://youtu.be/bxCN8zsNtd0?si=OHUXIXOe1V2MZ-Bi'),
(7, 'hp', 'HP Pro Tower 280 G9 Desktop – i5', 'uploads/69016a99da82c_HP-Pro-Tower-280-G9-i7.jpg', '', 'Intel Core i5-13500 (up to 4.8 GHz with Intel® Turbo Boost Technology, 24 MB L3 cache, 14 cores, 20 threads)', 'Intel H670 / H770', '512GB M.2 NVME SSD', '8GB DDR4-3200 MHz RAM', 'P204V Monitor', 'Intel UHD Graphics 770', '85% without speakers', '62.5%', '250 nits', '15.5 × 30.3 × 33.7 cm', '4.7kg', 'Desktop does not have a built-in battery', 'Desktop does not have a built-in battery', 'Desktop does not have a built-in battery', 'Intel 802.11a/b/g/n/ac (2×2) Wi-Fi and Bluetooth 4.2 combo', 'Black', 'additional', 'additional', 'Realtek ALC3867 codec, universal audio jack with CTIA headset support, audio line-out rear ports (3.', '1 headphone/microphone combo; 2 SuperSpeed USB Type-C 10Gbps signaling rate; 4 SuperSpeed USB Type-A', '1 HDMI;1 line in;1 line out;1 power connector;1 RJ-45;1 VGA;2 USB 2.0;1 serial', '180 W external AC power adapter', 'Windows 11', 'https://youtu.be/IUIO5VlQ4I8?si=V8EZmvHK3rSWaJsU', 'https://youtu.be/gHS8xMLBV88?si=yMd9mny_j7ABDyMf'),
(8, 'hp', 'HP Victus 15 fa1393TX Gaming – i5', 'uploads/69016be7acf59_HP-Victus-Gaming-Laptop-07.jpg', '', 'Intel Core i5-13420H 13th Generation (up to 4.6 GHz with Intel Turbo Boost Technology, 12 MB L3 cache, 8 cores, 12 threads)', 'Intel integrated SoC', '512GB PCIe Gen4 NVMe TLC M.2 SSD', '8GB DDR4-3200 MHz RAM', '15.6″ (39.6 cm ″) diagonal, FHD (1920 x 1080), IPS, micro-edge, anti-glare, 250 nits, 45% NTSC', '4GB NVIDIA GeForce RTX 2050 Laptop GPU (4GB GDDR6 dedicated)', '85% without speakers', 'Mica Silver', '250 nits', '35.79 x 25.5 x 2.35 cm', '2.29kg', '3-cell, 52.5 Wh Li-ion polymer', 'Up to 6 hours and 45 minutes', 'Supports battery fast charge: approximately 50% in 30 minutes', 'Intel Wi-Fi 6E AX211 (2×2) and Bluetooth 5.3 wireless card (supporting gigabit data rate)', 'Mica Silver', 'Full-size, backlit, mica silver keyboard with numeric keypad', 'HP Wide Vision 720p HD camera with temporal noise reduction and integrated dual array digital microphones', 'Audio by B&O; Dual speakers; HP Audio Boost', 'HP Imagepad with multi-touch gesture support', '1 USB Type-A 5Gbps signaling rate; 1 USB Type-A 5Gbps\r\nsignaling rate (HP Sleep and Charge); 1 USB Type-C 5Gbps\r\nsignaling rate (DisplayPort™ 1.4, HP Sleep and Charge); 1 HDMI\r\n2.1; 1 RJ-45; 1 AC smart pin; 1 headphone/microphone combo', '180 W external AC power adapter', 'Windows 11 Home Single Language', 'https://youtu.be/BXs367FTZKs?si=5SRWT6GJ6g56bVQU', 'https://youtu.be/j8cgYjmjft8?si=SUwaB7HNlr58M_lj'),
(9, 'hp', 'HP ProBook 440 14 inch G11 – Ultra 5', 'uploads/69016e0e6da8d_HP-ProBook-440-14-inch-G11-Ultra-5-3.jpg', '', 'Intel Core Ultra 5 125U (up to 4.8 GHz with Intel Turbo Boost Technology, 24 MB L3 cache, 16 cores, 22 threads)', 'Intel Core Ultra 5 processor (for example 125H with up to 4.5 GHz P‑core)', '512GB PCIe NVMe SSD', '8GB DDR5-5600 MT/s RAM', '14″ diagonal, WUXGA (1920 x 1200), IPS, anti-glare, 300 nits, 45% NTSC', 'Intel Arc Graphics', '~88.8%', '45% NTSC', '300 nits', 'Approx. 31.86 cm × 22.44 cm × 1.09‑1.70 cm', 'Starting at ~1.39 kg (varies by configuration)', 'HP Long Life 3-cell, 56 Wh Li-ion', 'Up to ~13 hours (manufacturer estimate)', 'Supports ~50% charge in ~30 minutes (Fast Charge)', 'Wi‑Fi 6E (802.11ax) and Bluetooth 5.x support', 'Pike silver aluminum', 'Spill-resistant, optional backlit keyboard with DuraKeys', '5MP IR camera', 'Audio by Poly Studio, dual stereo speakers with discrete amplifiers, integrated dual array microphon', 'ClickPad with multi‑touch gesture support', '2 USB Type-C 20Gbps signaling rate (USB Power Delivery, DisplayPort 1.4, HP Sleep and Charge); 2 USB Type-A 5Gbps signaling rate (1 charging, 1 power); 1 HDMI 2.1; 1 stereo headphone/microphone combo jack; 1 RJ-45', '65W USB Type-C adapter', 'Windows 11 Pro (or FreeDOS depending on configuration)', 'https://youtu.be/zJ6TgIhrLpQ?si=FMWXgEwdQfGCxUM0', 'https://youtu.be/OEL_fi0zwzI?si=Vn0csJHsdjpEhr4d'),
(10, 'Acer', 'Acer (Aspire Go 15, AG15 series)', 'uploads/690409b4b6421_OIP (4).webp', 'uploads/690409b4b696e_download.webp', 'Intel Core i3-N305 (8-core) for model AG15-31P-3947.', 'Integrated with CPU (Intel platform) â€” e.g., the i3-N305 model uses Intel integrated graphics, shared memory.', 'Yet another: Intel Core i7-13620H (AG15-71P-794K).', '128 GB UFS in AG15-31P-3947.256 GB PCIe Gen4 SSD in AG15-51P-51OU.1 TB PCIe Gen4 SSD in AG15-71PT-74', '15.6â€³ Full HD (1920Ã—1080), IPS, 60 Hz, matte â€œComfyViewâ€ finish.', 'Integrated graphics: e.g., Intel UHD Graphics or Intel Iris Xe (depending on CPU) with shared memory', 'Not clearly specified in the series specs I found.', '45% NTSC for AG15-31P-3947.', 'Brightness values (nits) arenâ€™t widely published', 'Example: AG15-71PT-74RF has width 14.29 in (â‰ˆ 362.97 mm) Ã— depth 9.35 in (â‰ˆ 237.49 mm) Ã— heigh', '3.86 lb (~1.75 kg) for AG15-31P-3947.', 'Lithium-Ion or Lithium-Polymer (depending on model). Example: Lithium Polymer for AG15-32P-39R2.', '~12.5 hours for AG15-32P-39R2.', 'Specific recharge time not consistently listed in available spec sheets. You may need a user manual ', 'WiFi 6 (IEEE 802.11ax) + Bluetooth 5.1 or higher in many models', 'Silver (many models use â€œSilverâ€). Example: AG15-31P-3947 is Silver.', 'Full keyboard with numeric pad in many 15â€³ models; e.g., includes numeric pad and â€œCopilotâ€ key in AG15-32P-39R2.  Acer India  Backlit keyboard may not always be included. Example: No backlight in AG15-31P-3947', 'Example: 1080p webcam (depending on model) for AG15-51P-51OU.  PCWorld  Some lower models have 720p webcam.', 'Two built-in stereo speakers + built-in microphone. Example: AG15-31P-3947 has 2 speakers. ', 'Precision Touchpad (Microsoft Precision Touchpad certified) in many models. Example: AG15-31P-3947.', 'Precision Touchpad (Microsoft Precision Touchpad certified) in many models. Example: AG15-31P-3947.', '-', 'Windows 11 Home (S mode on some models) for many versions. Example: AG15-31P-3947 comes with Windows', 'https://youtu.be/h1Kk9RKR5OY?si=DW5FJH_l1sgF7K74', 'https://youtu.be/xsilVWs2efQ?si=RwRoPbpcVVW0mYeq');

-- --------------------------------------------------------

--
-- Table structure for table `smartwatchers`
--

CREATE TABLE `smartwatchers` (
  `id` int(11) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `model_name` varchar(200) DEFAULT NULL,
  `display_type_size` varchar(100) DEFAULT NULL,
  `resolution` varchar(50) DEFAULT NULL,
  `touchscreen` varchar(10) DEFAULT NULL,
  `operating_system` varchar(50) DEFAULT NULL,
  `processor_chipset` varchar(100) DEFAULT NULL,
  `battery_capacity_life` varchar(50) DEFAULT NULL,
  `charging_type` varchar(50) DEFAULT NULL,
  `connectivity` varchar(100) DEFAULT NULL,
  `sensors` varchar(200) DEFAULT NULL,
  `water_resistance_ip` varchar(50) DEFAULT NULL,
  `memory_storage` varchar(50) DEFAULT NULL,
  `strap_build_material` varchar(100) DEFAULT NULL,
  `weight_dimensions` varchar(100) DEFAULT NULL,
  `features` text DEFAULT NULL,
  `main_image` varchar(255) DEFAULT NULL,
  `extra_images` text DEFAULT NULL,
  `review_link1` varchar(255) DEFAULT NULL,
  `review_link2` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `smartwatchers`
--

INSERT INTO `smartwatchers` (`id`, `brand`, `model_name`, `display_type_size`, `resolution`, `touchscreen`, `operating_system`, `processor_chipset`, `battery_capacity_life`, `charging_type`, `connectivity`, `sensors`, `water_resistance_ip`, `memory_storage`, `strap_build_material`, `weight_dimensions`, `features`, `main_image`, `extra_images`, `review_link1`, `review_link2`) VALUES
(5, 'Haylou', 'Watch 2 Pro (LS02 Pro)', '1.85″ IPS LCD, Touchscreen', '240 × 284 pixels', 'smooth', 'Android & iOS (via “Haylou Fun” app)', 'Realtek 8762C', '250 mAh; Up to 10 days typical, ~20 days basic mod', 'Magnetic / Pin charger (5V input)', 'Bluetooth v5.3', 'Heart rate monitor, SpO₂ sensor, Accelerometer, Sleep/stress/female health monitoring', 'IP68', 'Not specified', '22 mm Silicone strap, Metal bezel/body', '51.4 g (with strap); 48.82 × 37.70 × 10.83 mm', '100+ workout modes, Custom watch faces, Remote camera, Music control, Notifications, “Raise to wake”', 'uploads/69019da583d73_01Haylou_Watch_2_pro_8-700x700 (1).webp', 'uploads/69019da584090_01haylou-watch-2-pro-ls02-Simplytek-lk-4-150x150.webp', 'https://youtu.be/Dvatrufn-9U?si=qcRgquYqJ3glT8yY', 'https://youtu.be/S3YBO4jRUzM?si=gcknGkLjV6jo_Ex0'),
(6, 'Haylou', 'Haylou IRON N1 Smart Watch', '2.13″ AMOLED HD display ', '410 × 502 pixels (331 ppi) ', 'Yes', 'Connects via “Haylou Fun” app; supports Android 6.', 'Not specified in available sources', '850 mAh battery; approx 25‑30 days typical use, up', 'Magnetic fast charging (~4 hours full) ', 'Bluetooth v5.3', 'Heart rate sensor, SpO₂ (blood oxygen) sensor, motion sensor ', '5 ATM waterproof (adult swimming suitable) ', 'Not clearly specified', 'Aviation‑grade metal frame / rugged build; strap material not detailed', 'Body size ~52.8 × 44.7 × 14.3 mm; watch weight ~86.4 g', 'Bluetooth calling, SOS emergency call, 100+ workout modes, compass/barometer/altimeter for outdoors, multiple watch faces\r\n', 'uploads/69019e5edcfa1_02Haylou-IRON-N1-Smart-Watch-8-700x700.webp', 'uploads/69019e5edd243_02Haylou-IRON-N1-Smart-Watch-8-700x700.jpg', 'https://youtu.be/IrcDYLpV6cU?si=9VSBPE4Lmh4UokXN', 'https://youtu.be/YWfUFtK955M?si=1iA_0LeFX9RmdCPK'),
(7, 'Haylou', 'Solar Ultra ', '1.6″ AMOLED HD display, 60Hz refresh rate, up to 1000 nits brightness.', '480 × 480 pixel', 'Yes – Touc', 'Works via “Haylou Fun” app (Android/iOS compatible', 'Not officially specified in publicly‑available spec sheets', '~450 mAh; Up to ~12 days typical use, up to ~22 da', 'Standard proprietary charging (magnetic/clip) – de', 'Bluetooth v5.3; supports Bluetooth calling.', 'Heart‑rate monitor; SpO₂ (blood oxygen) sensor; motion/accelerometer; compass/altitude/barometer in some versions', '5 ATM water resistance (suitable for swimming)', 'Not clearly specified in official spec sheets', 'Zinc‑alloy bezel (lightweight alloy case) + interchangeable strap; strap width ~22 mm.', 'Body size approx 51.4 × 51.4 × 15.12 mm; Weight ~56.6 g (including strap)', '170+ workout modes; GPS and multi‑satellite positioning (in many versions); automatic sport recognition; Bluetooth calls; voice assistant; custom watch faces; sync with Strava.', 'uploads/69023cc55e465_03HAYLOU-Solar-Ultra-Smart-Watch-23.webp', 'uploads/69023cc55e5a9_03LS23_-2_d35c56a9-67a9-4cf1-9439-96f19aabce9d-700x700.webp', 'https://youtu.be/KhL-GgxH6T4?si=Cg_jBbj79BbTfiPP', 'https://youtu.be/ymZr_THpWLI?si=vpoZ49Pc9Uw9XF_J'),
(8, 'CMF', 'CMF Watch 3 Pro', '1.43″ circular AMOLED display (466 × 466 pixels) with 60 Hz refresh rate.', '466 × 466 pixels, ~326 ppi; peak brightness up to ', 'Yes — touc', 'Proprietary smartwatch firmware; works with the “N', 'Not officially detailed in publicly available specs', 'Battery: ~350 mAh. Typical usage up to ~13 days; h', 'Standard charging cable/charging line; full charge', 'Bluetooth v5.3; built‑in microphone & speaker for Bluetooth calling; dual‑band GPS (L1 + L5) with GL', '4‑channel heart rate sensor, SpO₂ (blood oxygen) sensor, accelerometer, gyroscope, ambient light sensor, stress & sleep monito', 'IP68 rated (dust & water resistance)', 'Memory / Storage (RAM/Internal) Not clearly specif', ' Metal middle frame (brushed finish) + liquid silicone strap in some listings', 'Weight: ≈51 g (varies by colour/strap). Dimensions vary (thickness ~14.4 mm‑15.2 mm depending on var', '120+ watch faces; 130+ sport modes; auto recognition of 7 core activities; AI fitness coaching & running guidance; gesture control; voice assistant; camera/music control; full call support', 'uploads/69023e0669cb8_04gsmarena_002-700x686.jpg', 'uploads/69023e0669e17_04829484-Product-4-I-638888326213230327-700x700.jpg', 'https://youtu.be/YOFa0XxhEyM?si=rRVUJrV4NUYnfXpk', 'https://youtu.be/FFMC74Tst6A?si=xmzV9FrEWijxTAN4'),
(9, 'Mibro', 'Mibro Watch C4', ' 2.01″ TFT, 240 × 296 pixels, 60 Hz refresh rate', 'no informations about resolution.', 'Yes ', 'Android 5.0+ / iOS 10.0+ (via Mibro Fit app)', ' Not publicly detailed ', 'Typical use ~10 days; standby ~45 days; Music ~5 h', ' Magnetic charging port', ' Bluetooth v5.3, built‑in mic & speaker for calls', 'Heart rate (PPG), SpO₂, accelerometer; sleep & women’s health tracking', '2 ATM', 'Not clearly specified ', 'Zinc alloy + PC + 20% GF body; strap width approx 22 mm ', '51 × 41 × 9.8 mm; ~29 g body only (≈45 g with strap', '100+ sport modes, BT calling, notifications, music control, ultra‑slim', 'uploads/69023eb601aeb_05Mibro-Smart-Watch-C4-10-700x700.webp', 'uploads/69023eb601f13_05M-Mibro_Smart_Watch_C4-01_06_1500x-700x793.webp', 'https://youtu.be/-25PpVxWmDQ?si=y1xv5jj5-XZCpdwO', 'https://youtu.be/IwEIyUMsq3s?si=7VMfCOgGSu2bkJX4'),
(10, 'Apple', 'Apple Watch Series 11', 'Always-On Retina wide-angle LTPO OLED display; available in two sizes: 42 mm (â€œ42 caseâ€) and 46 ', 'â€¢ 42 mm size: 374 Ã— 446 pixels (989 sq mm displ', 'Yes (As a ', 'watchOS (the latest version supported on Apple Wat', 'S10 chip (64-bit dual-core processor with 4-core Neural Engine)', 'â€¢ Up to 24 hours of normal use.  Apple +1  â€¢ U', '(Normal Apple Watch charging â€“ wireless / magnet', 'â€¢ Cellular (GPS + Cellular models) with 5G support (new antenna architecture)  Apple +1  â€¢ GPS, ', 'â€¢ Optical heart sensor, electrical heart sensor (ECG) â€¢ Blood Oxygen sensor â€¢ Wrist temperature sensor (used for e.g., retrospective ovulation estimation) â€¢ Always-on altimeter, compass, accel', 'â€¢ Water resistant to 50 m (WR50) as typical of A', 'â€¢ Internal storage: 64 GB capacity mentioned in ', 'â€¢ Case options: Aluminum (in various finishes: Rose Gold, Silver, Space Gray, Jet Black) and Titan', 'â€¢ 46 mm size (aluminum, GPS): Height 46 mm, Width 39 mm, Depth 9.7 mm, Weight 37.8 g.  Apple +1  â', 'â€¢ Hypertension notifications: can alert if patterns suggest possible high blood pressure. \r\nApple\r\n+1\r\n\r\nâ€¢ Sleep Score: gives a nightly sleep quality score and analysis of sleep stages. \r\nApple\r\n+1\r\n\r\nâ€¢ Advanced fitness metrics: custom workouts, heart-rate zones, fitness tracking etc. \r\nApple\r\n\r\nâ€¢ 5G cellular connectivity (in cellular models) for streaming, calls without iPhone nearby. \r\nApple\r\n+1\r\n\r\nâ€¢ Tougher front glass: Aluminum models use Ion-X glass with a ceramic coating doubling scratch resistance vs prior generation.', 'uploads/690360890eba7_1OIP.webp', 'uploads/690360890f25a_OIP (3).webp', 'https://youtu.be/rgiM1u1XfpM?si=jRkK-MZMo4hATb3s', 'https://youtu.be/7r5ix8Ou6hU?si=LkLCAVNha0dH9Yvx');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`) VALUES
(1, 'admin', 'admin@gmail.com', '$2y$10$0idyRENATjLonuhijWAidOZOi6/fOL02O1AT/CfLjxqmAhdGB4PSi'),
(5, 'janith', 'jkarunathilaka2007@gmail.com', '$2y$10$Y8MQD4fKPdZXItO.ONDe3.OccPhSjE5zo8IZz4FdB3wxl634wSMm.'),
(6, 'Sanithu ', 'saniirajakaruna@gmail.com', '$2y$10$WTu.N6c682scuaCoz.nmduEo22yAkSiFFW8lT.sz7apIYP/bKzuTO');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cameras`
--
ALTER TABLE `cameras`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `laptops`
--
ALTER TABLE `laptops`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `smartwatchers`
--
ALTER TABLE `smartwatchers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cameras`
--
ALTER TABLE `cameras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `devices`
--
ALTER TABLE `devices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `laptops`
--
ALTER TABLE `laptops`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `smartwatchers`
--
ALTER TABLE `smartwatchers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
