-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 22, 2025 at 10:03 AM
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
-- Database: `migo`
--

-- --------------------------------------------------------

--
-- Table structure for table `accommodations`
--

CREATE TABLE `accommodations` (
  `accommodationID` int(11) NOT NULL,
  `accommodationName` varchar(100) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `roomType` varchar(50) DEFAULT NULL,
  `availability` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `activities`
--

CREATE TABLE `activities` (
  `activityID` int(11) NOT NULL,
  `activityName` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `availability` tinyint(1) DEFAULT 1,
  `packageID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activities`
--

INSERT INTO `activities` (`activityID`, `activityName`, `description`, `availability`, `packageID`) VALUES
(1, 'Budget Package', '1.Witness a breathtaking sunset at Tanjung Aru Beach, a must-see evening spot.\r\n2. Marvel at the serene beauty of Masjid Terapung, the floating mosque reflecting on tranquil waters. 3. Explore the vibrant Filipino Market for local handicrafts and seafood. \r\n4. Admire the iconic architecture of Menara Tun Mustapha, a 30-story glass tower. \r\n5 .Hike Bukit Bendera for panoramic city views. \r\n6. Indulge in chocolate delights at Cocoa Kingdom. Shop and dine at Imago Mall, a modern shopping haven.\r\n7. Experience tropical paradise with island hopping to nearby islands. \r\n8. Immerse in history at Sabah Museum. \r\n9. Lastly, visit Masjid Negeri, Sabah\'s grand state mosque.', 1, 1),
(2, 'Budget Package', '1.Witness a breathtaking sunset at Tanjung Aru Beach, a must-see evening spot.\r\n2. Marvel at the serene beauty of Masjid Terapung, the floating mosque reflecting on tranquil waters. \r\n3. Explore the vibrant Filipino Market for local handicrafts and seafood. \r\n4. Admire the iconic architecture of Menara Tun Mustapha, a 30-story glass tower. \r\n5 .Hike Bukit Bendera for panoramic city views. \r\n6. Indulge in chocolate delights at Cocoa Kingdom. Shop and dine at Imago Mall, a modern shopping haven.\r\n7. Experience tropical paradise with island hopping to nearby islands. \r\n8. Immerse in history at Sabah Museum. \r\n9. Lastly, visit Masjid Negeri, Sabah\'s grand state mosque.', 1, 2),
(3, 'Budget Package', '1.Witness a breathtaking sunset at Tanjung Aru Beach, a must-see evening spot.\r\n2. Marvel at the serene beauty of Masjid Terapung, the floating mosque reflecting on tranquil waters. \r\n3. Explore the vibrant Filipino Market for local handicrafts and seafood. \r\n4. Admire the iconic architecture of Menara Tun Mustapha, a 30-story glass tower. \r\n5 .Hike Bukit Bendera for panoramic city views. \r\n6. Indulge in chocolate delights at Cocoa Kingdom. Shop and dine at Imago Mall, a modern shopping haven.\r\n7. Experience tropical paradise with island hopping to nearby islands. \r\n8. Immerse in history at Sabah Museum. \r\n9. Lastly, visit Masjid Negeri, Sabah\'s grand state mosque.', 1, 3),
(4, 'Honeymoon Package', '- Tanjung Aru Sunset: Enjoy the stunning sunset views along the beach.\r\n- Masjid Terapung: Visit the beautiful floating mosque for a peaceful and scenic experience.\r\n- Filipino Market: Shop for local handicrafts, souvenirs, and fresh seafood.\r\n- Menara Tun Mustapha: Explore the iconic 30-story glass tower with panoramic views of the city.\r\n- Bukit Bendera: Hike up for spectacular views of Kota Kinabalu.\r\n- Cocoa Kingdom: Taste delicious chocolates and learn about cocoa processing.\r\n- Imago Mall: A modern shopping center with dining, entertainment, and fashion options.\r\n- Island Hopping: Explore nearby islands like Manukan and Sapi for clear waters and sandy beaches.\r\n- Sabah Museum: Discover the region\'s history, culture, and artifacts.\r\n- Masjid Negeri: Visit the grand state mosque with stunning architecture.\r\n- Candlelight Dinner: Enjoy a romantic evening with a candlelit dinner at a scenic restaurant.\r\n- Drone Shooting: Capture breathtaking aerial shots of the city and landscapes.\r\n- Room Décor: Personalize your room with local decorations for a cozy, cultural touch.', 1, 4),
(5, 'Honeymoon Package', '- Tanjung Aru Sunset: Enjoy the stunning sunset views along the beach.\r\n- Masjid Terapung: Visit the beautiful floating mosque for a peaceful and scenic experience.\r\n- Filipino Market: Shop for local handicrafts, souvenirs, and fresh seafood.\r\n- Menara Tun Mustapha: Explore the iconic 30-story glass tower with panoramic views of the city.\r\n- Bukit Bendera: Hike up for spectacular views of Kota Kinabalu.\r\n- Cocoa Kingdom: Taste delicious chocolates and learn about cocoa processing.\r\n- Imago Mall: A modern shopping center with dining, entertainment, and fashion options.\r\n- Island Hopping: Explore nearby islands like Manukan and Sapi for clear waters and sandy beaches.\r\n- Sabah Museum: Discover the region\'s history, culture, and artifacts.\r\n- Masjid Negeri: Visit the grand state mosque with stunning architecture.\r\n- Candlelight Dinner: Enjoy a romantic evening with a candlelit dinner at a scenic restaurant.\r\n- Drone Shooting: Capture breathtaking aerial shots of the city and landscapes.\r\n- Room Décor: Personalize your room with local decorations for a cozy, cultural touch.', 1, 5),
(6, 'Premium Package', '- Tanjung Aru Beach: Witness a breathtaking sunset at this must-see evening spot.\r\n- Masjid Terapung: Marvel at the floating mosque reflecting on tranquil waters.\r\n- Filipino Market: Explore vibrant stalls offering local handicrafts and fresh seafood.\r\n- Menara Tun Mustapha: Admire the iconic 30-story glass tower with stunning architecture.\r\n- Bukit Bendera: Hike for panoramic views of Kota Kinabalu.\r\n- Cocoa Kingdom: Indulge in delicious chocolates and learn about cocoa production.\r\n- Imago Mall: Shop and dine at a modern shopping mall with a wide range of stores.\r\n- Island Hopping: Experience the tropical beauty of nearby islands like Manukan and Sapi.\r\n- Sabah Museum: Immerse in the region\'s rich history, culture, and artifacts.\r\n- Masjid Negeri: Visit Sabah\'s grand state mosque with its impressive design.', 1, 6),
(7, 'Premium Package', '- Tanjung Aru Beach: Witness a breathtaking sunset at this must-see evening spot.\r\n- Masjid Terapung: Marvel at the floating mosque reflecting on tranquil waters.\r\n- Filipino Market: Explore vibrant stalls offering local handicrafts and fresh seafood.\r\n- Menara Tun Mustapha: Admire the iconic 30-story glass tower with stunning architecture.\r\n- Bukit Bendera: Hike for panoramic views of Kota Kinabalu.\r\n- Cocoa Kingdom: Indulge in delicious chocolates and learn about cocoa production.\r\n- Imago Mall: Shop and dine at a modern shopping mall with a wide range of stores.\r\n- Island Hopping: Experience the tropical beauty of nearby islands like Manukan and Sapi.\r\n- Sabah Museum: Immerse in the region\'s rich history, culture, and artifacts.\r\n- Masjid Negeri: Visit Sabah\'s grand state mosque with its impressive design.', 1, 7),
(8, 'Premium Package', '- Tanjung Aru Beach: Witness a breathtaking sunset at this must-see evening spot.\r\n- Masjid Terapung: Marvel at the floating mosque reflecting on tranquil waters.\r\n- Filipino Market: Explore vibrant stalls offering local handicrafts and fresh seafood.\r\n- Menara Tun Mustapha: Admire the iconic 30-story glass tower with stunning architecture.\r\n- Bukit Bendera: Hike for panoramic views of Kota Kinabalu.\r\n- Cocoa Kingdom: Indulge in delicious chocolates and learn about cocoa production.\r\n- Imago Mall: Shop and dine at a modern shopping mall with a wide range of stores.\r\n- Island Hopping: Experience the tropical beauty of nearby islands like Manukan and Sapi.\r\n- Sabah Museum: Immerse in the region\'s rich history, culture, and artifacts.\r\n- Masjid Negeri: Visit Sabah\'s grand state mosque with its impressive design.', 1, 8),
(9, 'Budget Package', '\r\n- Island Hopping: Discover the beauty of nearby islands like Manukan, Sapi, and Mamutik, each offering pristine beaches, crystal-clear waters, and stunning views. Perfect for a day of exploration and relaxation.\r\n- Snorkeling: Dive into vibrant underwater ecosystems and explore coral reefs, colorful marine life, and crystal-clear waters, making it a must-do activity during your island-hopping adventure.', 1, 17),
(10, 'Budget Package', '\r\n- Island Hopping: Discover the beauty of nearby islands like Manukan, Sapi, and Mamutik, each offering pristine beaches, crystal-clear waters, and stunning views. Perfect for a day of exploration and relaxation.\r\n- Snorkeling: Dive into vibrant underwater ecosystems and explore coral reefs, colorful marine life, and crystal-clear waters, making it a must-do activity during your island-hopping adventure.', 1, 18),
(11, 'Budget Package', '\r\n- Island Hopping: Discover the beauty of nearby islands like Manukan, Sapi, and Mamutik, each offering pristine beaches, crystal-clear waters, and stunning views. Perfect for a day of exploration and relaxation.\r\n- Snorkeling: Dive into vibrant underwater ecosystems and explore coral reefs, colorful marine life, and crystal-clear waters, making it a must-do activity during your island-hopping adventure.', 1, 19),
(12, 'Budget Package', '\r\n- Island Hopping: Discover the beauty of nearby islands like Manukan, Sapi, and Mamutik, each offering pristine beaches, crystal-clear waters, and stunning views. Perfect for a day of exploration and relaxation.\r\n- Snorkeling: Dive into vibrant underwater ecosystems and explore coral reefs, colorful marine life, and crystal-clear waters, making it a must-do activity during your island-hopping adventure.', 1, 20),
(13, 'Honeymoon Package', '- Island Hopping: Explore nearby islands like Manukan, Sapi, and Mamutik, offering serene beaches, clear waters, and breathtaking views.\r\n- Snorkeling: Dive into vibrant coral reefs and discover diverse marine life, perfect for an underwater adventure.\r\n- Candlelight Dinner: Enjoy a romantic and intimate dinner setting with soft candlelight, ideal for a special evening.\r\n- Drone Shooting: Capture stunning aerial views of landscapes, cityscapes, or coastal beauty with drone photography.\r\n- Room Décor: Personalize your space with cultural or cozy decor for a comfortable and aesthetically pleasing ambiance.', 1, 26),
(14, 'Honeymoon Package', '- Island Hopping: Explore nearby islands like Manukan, Sapi, and Mamutik, offering serene beaches, clear waters, and breathtaking views.\r\n- Snorkeling: Dive into vibrant coral reefs and discover diverse marine life, perfect for an underwater adventure.\r\n- Candlelight Dinner: Enjoy a romantic and intimate dinner setting with soft candlelight, ideal for a special evening.\r\n- Drone Shooting: Capture stunning aerial views of landscapes, cityscapes, or coastal beauty with drone photography.\r\n- Room Décor: Personalize your space with cultural or cozy decor for a comfortable and aesthetically pleasing ambiance.', 1, 21),
(15, 'Honeymoon Package', '- Island Hopping: Explore nearby islands like Manukan, Sapi, and Mamutik, offering serene beaches, clear waters, and breathtaking views.\r\n- Snorkeling: Dive into vibrant coral reefs and discover diverse marine life, perfect for an underwater adventure.\r\n- Candlelight Dinner: Enjoy a romantic and intimate dinner setting with soft candlelight, ideal for a special evening.\r\n- Drone Shooting: Capture stunning aerial views of landscapes, cityscapes, or coastal beauty with drone photography.\r\n- Room Décor: Personalize your space with cultural or cozy decor for a comfortable and aesthetically pleasing ambiance.', 1, 22),
(16, 'Honeymoon Package', '- Island Hopping: Explore nearby islands like Manukan, Sapi, and Mamutik, offering serene beaches, clear waters, and breathtaking views.\r\n- Snorkeling: Dive into vibrant coral reefs and discover diverse marine life, perfect for an underwater adventure.\r\n- Candlelight Dinner: Enjoy a romantic and intimate dinner setting with soft candlelight, ideal for a special evening.\r\n- Drone Shooting: Capture stunning aerial views of landscapes, cityscapes, or coastal beauty with drone photography.\r\n- Room Décor: Personalize your space with cultural or cozy decor for a comfortable and aesthetically pleasing ambiance.', 1, 23),
(17, 'Premium Package', '- Island Hopping: Visit nearby islands like Manukan, Sapi, and Mamutik for a day of exploration, with pristine beaches, crystal-clear waters, and scenic views.\r\n- Snorkeling: Discover vibrant underwater life by snorkeling in the clear waters surrounding the islands, where you can explore coral reefs and marine biodiversity.', 1, 24),
(18, 'Premium Package', '- Island Hopping: Visit nearby islands like Manukan, Sapi, and Mamutik for a day of exploration, with pristine beaches, crystal-clear waters, and scenic views.\r\n- Snorkeling: Discover vibrant underwater life by snorkeling in the clear waters surrounding the islands, where you can explore coral reefs and marine biodiversity.', 1, 25),
(19, 'Premium Package', '- Island Hopping: Visit nearby islands like Manukan, Sapi, and Mamutik for a day of exploration, with pristine beaches, crystal-clear waters, and scenic views.\r\n- Snorkeling: Discover vibrant underwater life by snorkeling in the clear waters surrounding the islands, where you can explore coral reefs and marine biodiversity.', 1, 26),
(20, 'Premium Package', '- Island Hopping: Visit nearby islands like Manukan, Sapi, and Mamutik for a day of exploration, with pristine beaches, crystal-clear waters, and scenic views.\r\n- Snorkeling: Discover vibrant underwater life by snorkeling in the clear waters surrounding the islands, where you can explore coral reefs and marine biodiversity.', 1, 27),
(21, 'Premium Package', '- Island Hopping: Visit nearby islands like Manukan, Sapi, and Mamutik for a day of exploration, with pristine beaches, crystal-clear waters, and scenic views.\r\n- Snorkeling: Discover vibrant underwater life by snorkeling in the clear waters surrounding the islands, where you can explore coral reefs and marine biodiversity.', 1, 28),
(22, 'Premium Package', '- Island Hopping: Visit nearby islands like Manukan, Sapi, and Mamutik for a day of exploration, with pristine beaches, crystal-clear waters, and scenic views.\r\n- Snorkeling: Discover vibrant underwater life by snorkeling in the clear waters surrounding the islands, where you can explore coral reefs and marine biodiversity.', 1, 29),
(23, 'Premium Package', '- Island Hopping: Visit nearby islands like Manukan, Sapi, and Mamutik for a day of exploration, with pristine beaches, crystal-clear waters, and scenic views.\r\n- Snorkeling: Discover vibrant underwater life by snorkeling in the clear waters surrounding the islands, where you can explore coral reefs and marine biodiversity.', 1, 30),
(24, 'Premium Package', '- Island Hopping: Visit nearby islands like Manukan, Sapi, and Mamutik for a day of exploration, with pristine beaches, crystal-clear waters, and scenic views.\r\n- Snorkeling: Discover vibrant underwater life by snorkeling in the clear waters surrounding the islands, where you can explore coral reefs and marine biodiversity.', 1, 31),
(25, 'Budget Package', '- Desa Dairy Farm: Visit this picturesque farm with stunning views of Mount Kinabalu, where you can enjoy fresh dairy products and interact with farm animals.\r\n- War Memorial Park: Pay homage to fallen soldiers at this historical park, with beautifully landscaped gardens and informative exhibits about World War II.\r\n- Marakau Fish: Explore the peaceful village and learn about local fish farming in Marakau, known for its fresh catch.\r\n- Nabalu Park: Experience scenic views of Mount Kinabalu, with opportunities for photography and nature walks.\r\n- Sosodikon Hill: Hike this hill for a panoramic view of the surrounding landscape, including the stunning mountain ranges and valleys.\r\n- Alpaca Club: Spend time with friendly alpacas and enjoy a relaxing farm visit in a charming rural setting.\r\n- Poring Hot Spring: Soak in the therapeutic hot springs and enjoy the surrounding natural beauty, including nearby waterfalls and rainforest walks.\r\n- Kundasang Market: Visit this vibrant market to buy fresh local produce, handicrafts, and souvenirs from the area.\r\n- Rafflesia Sightseeing: Witness the rare and giant Rafflesia flower in bloom, a natural wonder that draws nature enthusiasts and photographers.\r\n\r\n\r\n\r\n\r\n\r\n\r\n', 0, 9),
(26, 'Budget Packages', '- Desa Dairy Farm: Visit this picturesque farm with stunning views of Mount Kinabalu, where you can enjoy fresh dairy products and interact with farm animals.\r\n- War Memorial Park: Pay homage to fallen soldiers at this historical park, with beautifully landscaped gardens and informative exhibits about World War II.\r\n- Marakau Fish: Explore the peaceful village and learn about local fish farming in Marakau, known for its fresh catch.\r\n- Nabalu Park: Experience scenic views of Mount Kinabalu, with opportunities for photography and nature walks.\r\n- Sosodikon Hill: Hike this hill for a panoramic view of the surrounding landscape, including the stunning mountain ranges and valleys.\r\n- Alpaca Club: Spend time with friendly alpacas and enjoy a relaxing farm visit in a charming rural setting.\r\n- Poring Hot Spring: Soak in the therapeutic hot springs and enjoy the surrounding natural beauty, including nearby waterfalls and rainforest walks.\r\n- Kundasang Market: Visit this vibrant market to buy fresh local produce, handicrafts, and souvenirs from the area.\r\n- Rafflesia Sightseeing: Witness the rare and giant Rafflesia flower in bloom, a natural wonder that draws nature enthusiasts and photographers.\r\n\r\n\r\n\r\n\r\n\r\n\r\n', 1, 10),
(27, 'Budget Packages', '- Desa Dairy Farm: Visit this picturesque farm with stunning views of Mount Kinabalu, where you can enjoy fresh dairy products and interact with farm animals.\r\n- War Memorial Park: Pay homage to fallen soldiers at this historical park, with beautifully landscaped gardens and informative exhibits about World War II.\r\n- Marakau Fish: Explore the peaceful village and learn about local fish farming in Marakau, known for its fresh catch.\r\n- Nabalu Park: Experience scenic views of Mount Kinabalu, with opportunities for photography and nature walks.\r\n- Sosodikon Hill: Hike this hill for a panoramic view of the surrounding landscape, including the stunning mountain ranges and valleys.\r\n- Alpaca Club: Spend time with friendly alpacas and enjoy a relaxing farm visit in a charming rural setting.\r\n- Poring Hot Spring: Soak in the therapeutic hot springs and enjoy the surrounding natural beauty, including nearby waterfalls and rainforest walks.\r\n- Kundasang Market: Visit this vibrant market to buy fresh local produce, handicrafts, and souvenirs from the area.\r\n- Rafflesia Sightseeing: Witness the rare and giant Rafflesia flower in bloom, a natural wonder that draws nature enthusiasts and photographers.\r\n\r\n\r\n\r\n\r\n\r\n\r\n', 0, 11),
(28, 'Honeymoon Package', '- Desa Dairy Farm: Visit the farm for fresh dairy products and stunning views of Mount Kinabalu, along with the chance to interact with farm animals.\r\n- War Memorial Park: Pay respects at this historical park dedicated to soldiers, featuring peaceful gardens and informative exhibits about World War II.\r\n- Marakau Fish: Explore the peaceful village and local fish farming, where fresh fish is harvested and sold.\r\n- Nabalu Park: Enjoy breathtaking views of Mount Kinabalu and the surrounding landscapes while taking a nature walk or capturing the scenery.\r\n- Sosodikon Hill: Hike for panoramic views of the mountain ranges, valleys, and lush greenery around the area.\r\n- Alpaca Club: Spend time with alpacas in this relaxing farm setting and learn about these charming animals.\r\n- Poring Hot Spring: Soak in the rejuvenating hot springs and explore nearby nature trails, waterfalls, and the rainforest environment.\r\n- Kundasang Market: Browse the vibrant market for fresh local produce, souvenirs, and handmade goods.\r\n- Rafflesia Sightseeing: Witness the rare and giant Rafflesia flower in full bloom, a must-see for nature lovers.\r\n- Candlelight Dinner: Enjoy a romantic, intimate dinner with a soft, cozy candlelight setting, perfect for special occasions.\r\n- Drone Shooting: Capture stunning aerial views of landscapes, mountains, and nature with a drone for unique photography.\r\n- Room Décor: Personalize your room with cultural and cozy décor to create a comfortable and inviting atmosphere.', 1, 12),
(29, 'Honeymoon Package', '- Desa Dairy Farm: Visit the farm for fresh dairy products and stunning views of Mount Kinabalu, along with the chance to interact with farm animals.\r\n- War Memorial Park: Pay respects at this historical park dedicated to soldiers, featuring peaceful gardens and informative exhibits about World War II.\r\n- Marakau Fish: Explore the peaceful village and local fish farming, where fresh fish is harvested and sold.\r\n- Nabalu Park: Enjoy breathtaking views of Mount Kinabalu and the surrounding landscapes while taking a nature walk or capturing the scenery.\r\n- Sosodikon Hill: Hike for panoramic views of the mountain ranges, valleys, and lush greenery around the area.\r\n- Alpaca Club: Spend time with alpacas in this relaxing farm setting and learn about these charming animals.\r\n- Poring Hot Spring: Soak in the rejuvenating hot springs and explore nearby nature trails, waterfalls, and the rainforest environment.\r\n- Kundasang Market: Browse the vibrant market for fresh local produce, souvenirs, and handmade goods.\r\n- Rafflesia Sightseeing: Witness the rare and giant Rafflesia flower in full bloom, a must-see for nature lovers.\r\n- Candlelight Dinner: Enjoy a romantic, intimate dinner with a soft, cozy candlelight setting, perfect for special occasions.\r\n- Drone Shooting: Capture stunning aerial views of landscapes, mountains, and nature with a drone for unique photography.\r\n- Room Décor: Personalize your room with cultural and cozy décor to create a comfortable and inviting atmosphere.', 1, 13),
(30, 'Premium Packages', '- Desa Dairy Farm: Visit this picturesque farm offering fresh dairy products and an amazing view of Mount Kinabalu, along with opportunities to interact with the animals.\r\n- War Memorial Park: A historical park dedicated to the soldiers of World War II, featuring serene gardens and informative exhibits.\r\n- Marakau Fish: Discover local fish farming in Marakau village, known for its fresh catch and peaceful rural setting.\r\n- Nabalu Park: Enjoy panoramic views of Mount Kinabalu and explore the nearby trails, perfect for nature walks and photography.\r\n- Sosodikon Hill: A great spot for hiking, offering stunning views of the surrounding valleys, mountain ranges, and lush greenery.\r\n- Alpaca Club: Get up close with friendly alpacas in a peaceful, farm-like environment and enjoy a relaxing visit.\r\n- Poring Hot Spring: Experience the therapeutic hot springs and natural beauty, along with nearby trails, waterfalls, and the rainforest.\r\n- Kundasang Market: A lively local market where you can buy fresh produce, local handicrafts, and souvenirs.\r\nRafflesia Sightseeing: See the rare and giant Rafflesia flower in bloom, a unique and captivating sight for nature enthusiasts.', 1, 14),
(31, 'Premium Packages', '- Desa Dairy Farm: Visit this picturesque farm offering fresh dairy products and an amazing view of Mount Kinabalu, along with opportunities to interact with the animals.\r\n- War Memorial Park: A historical park dedicated to the soldiers of World War II, featuring serene gardens and informative exhibits.\r\n- Marakau Fish: Discover local fish farming in Marakau village, known for its fresh catch and peaceful rural setting.\r\n- Nabalu Park: Enjoy panoramic views of Mount Kinabalu and explore the nearby trails, perfect for nature walks and photography.\r\n- Sosodikon Hill: A great spot for hiking, offering stunning views of the surrounding valleys, mountain ranges, and lush greenery.\r\n- Alpaca Club: Get up close with friendly alpacas in a peaceful, farm-like environment and enjoy a relaxing visit.\r\n- Poring Hot Spring: Experience the therapeutic hot springs and natural beauty, along with nearby trails, waterfalls, and the rainforest.\r\n- Kundasang Market: A lively local market where you can buy fresh produce, local handicrafts, and souvenirs.\r\nRafflesia Sightseeing: See the rare and giant Rafflesia flower in bloom, a unique and captivating sight for nature enthusiasts.', 1, 15),
(32, 'Premium Packages', '- Desa Dairy Farm: Visit this picturesque farm offering fresh dairy products and an amazing view of Mount Kinabalu, along with opportunities to interact with the animals.\r\n- War Memorial Park: A historical park dedicated to the soldiers of World War II, featuring serene gardens and informative exhibits.\r\n- Marakau Fish: Discover local fish farming in Marakau village, known for its fresh catch and peaceful rural setting.\r\n- Nabalu Park: Enjoy panoramic views of Mount Kinabalu and explore the nearby trails, perfect for nature walks and photography.\r\n- Sosodikon Hill: A great spot for hiking, offering stunning views of the surrounding valleys, mountain ranges, and lush greenery.\r\n- Alpaca Club: Get up close with friendly alpacas in a peaceful, farm-like environment and enjoy a relaxing visit.\r\n- Poring Hot Spring: Experience the therapeutic hot springs and natural beauty, along with nearby trails, waterfalls, and the rainforest.\r\n- Kundasang Market: A lively local market where you can buy fresh produce, local handicrafts, and souvenirs.\r\nRafflesia Sightseeing: See the rare and giant Rafflesia flower in bloom, a unique and captivating sight for nature enthusiasts.', 1, 16);

-- --------------------------------------------------------

--
-- Table structure for table `blog`
--

CREATE TABLE `blog` (
  `blogID` int(11) NOT NULL,
  `title` varchar(150) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `imageURL` varchar(255) DEFAULT NULL,
  `createdBy` int(11) DEFAULT NULL,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog`
--

INSERT INTO `blog` (`blogID`, `title`, `content`, `imageURL`, `createdBy`, `createdAt`) VALUES
(1, 'Discover Semporna: Dive into Paradise', 'Semporna, home to some of the best dive sites in the world, is a diver’s dream. Before you pack your bags, here are some essential tips to help you make the most of your trip:\r\n\r\nBook Dive Tours in Advance: Due to the popularity of Sipadan Island, dive permits are limited. Ensure you book your diving packages early, especially if you plan on visiting Sipadan.\r\nPack Light, but Smart: While diving gear can be rented on-site, it’s a good idea to bring your own snorkel and mask for a better fit. Also, pack lightweight clothing, as the weather is generally hot and humid.\r\nRespect Marine Life: Semporna’s underwater beauty is one of the main draws, so make sure you follow sustainable diving practices. Avoid touching the coral and refrain from feeding the fish to maintain the ecosystem’s integrity.', 'uploads\\sempornaBlog.jpg', 1, '2025-01-22 08:28:35'),
(2, 'Travel Tips for Kundasang: Embrace the Mountain Charm', 'Kundasang’s cool mountain air and lush landscapes provide the perfect getaway from city life. Here’s how to maximize your experience:\r\n\r\nDress in Layers: The temperatures in Kundasang can fluctuate. While it’s cool in the mornings and evenings, the midday sun can be warm. Layer your clothes so you can adjust as needed.\r\n\r\nTake a Guided Tour of Kinabalu Park: To fully experience the biodiversity of Kinabalu Park, consider hiring a local guide who can share insights into the flora and fauna of this UNESCO World Heritage site.\r\n\r\nPoring Hot Springs: After a day of hiking, relax in the Poring Hot Springs. Be sure to bring swimwear for the therapeutic soak and make the most of the natural sulphuric waters.', 'uploads\\KundasangBlog.jpg', 1, '2025-01-22 08:28:35'),
(3, 'Kota Kinabalu: Your Gateway to Adventure', 'As the capital of Sabah, Kota Kinabalu offers a mix of modern attractions and natural beauty. Here are a few tips to help you explore the city:\r\n\r\nPublic Transport: While taxis are available, consider using Grab (a popular ride-sharing service) for more convenience and better prices. If you’re staying in the city center, most attractions are within walking distance.\r\nExplore the Night Market: For an authentic taste of local cuisine, don’t miss the Kota Kinabalu Night Market. Try some street food like sate, mee goreng, and nasi lemak.\r\nIsland Hopping: Kota Kinabalu is just a short boat ride from several beautiful islands. Be sure to pack sunscreen, swimwear, and a camera for some of the best beach and underwater views in Malaysia.', 'uploads\\kotaKinabaluPromo.jpg', 1, '2025-01-22 08:28:35');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `contactID` int(11) NOT NULL,
  `userID` int(11) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` enum('Pending','Resolved') DEFAULT 'Pending',
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `packages`
--

CREATE TABLE `packages` (
  `packageID` int(11) NOT NULL,
  `packageName` varchar(100) DEFAULT NULL,
  `location` enum('KotaKinabalu','Kundasang','Semporna') DEFAULT NULL,
  `type` enum('Budget','Honeymoon','Premium') DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `duration` enum('2D1N','3D2N','4D3N','Custom') DEFAULT NULL,
  `image` varchar(100) NOT NULL,
  `availability` tinyint(1) DEFAULT 1,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `packages`
--

INSERT INTO `packages` (`packageID`, `packageName`, `location`, `type`, `description`, `price`, `duration`, `image`, `availability`, `createdAt`) VALUES
(1, 'Homey Seafron Hostel', 'KotaKinabalu', 'Budget', 'text', 400.00, '2D1N', 'uploads/Homy.jpg', 1, '2025-01-22 08:28:35'),
(2, 'Toojou', 'KotaKinabalu', 'Budget', 'text', 700.00, '3D2N', 'uploads/Toojou.jpg', 1, '2025-01-22 08:28:35'),
(3, 'AC Residence', 'KotaKinabalu', 'Budget', 'text', 700.00, '4D3N', 'uploads/AC_Residence.jpg', 1, '2025-01-22 08:28:35'),
(4, 'Harper Boutique Hotel', 'KotaKinabalu', 'Honeymoon', 'text', 600.00, '2D1N', 'uploads/Harper_Boutique.jpg', 1, '2025-01-22 08:28:35'),
(5, 'Shangri La', 'KotaKinabalu', 'Honeymoon', 'text', 900.00, '3D2N', 'uploads/Sharingla.jpg', 1, '2025-01-22 08:28:35'),
(6, 'Hilton', 'KotaKinabalu', 'Premium', 'text', 800.00, '2D1N', 'uploads/Hilton.jpg', 1, '2025-01-22 08:28:35'),
(7, 'Le Meridien', 'KotaKinabalu', 'Premium', 'text', 1100.00, '3D2N', 'uploads/LeMeridien.jpg', 1, '2025-01-22 08:28:35'),
(8, 'Hyatt Centric', 'KotaKinabalu', 'Premium', 'text', 1400.00, '4D3N', 'uploads/Hyatt.jpg', 1, '2025-01-22 08:28:35'),
(9, 'SF Homestay', 'Kundasang', 'Budget', 'text', 500.00, '2D1N', 'uploads/SFHomestay.jpg', 0, '2025-01-22 08:28:35'),
(10, 'The Explorer', 'Kundasang', 'Budget', 'text', 800.00, '3D2N', 'uploads/Explorer.jpg', 0, '2025-01-22 08:28:35'),
(11, 'Kundasang Trail', 'Kundasang', 'Budget', 'text', 1200.00, '4D3N', 'uploads/KundasangTrail.jpg', 0, '2025-01-22 08:28:35'),
(12, 'Blue Mountain Lodge', 'Kundasang', 'Honeymoon', 'text', 800.00, '2D1N', 'uploads/Blue.jpg', 0, '2025-01-22 08:28:35'),
(13, 'Highland Homestay', 'Kundasang', 'Honeymoon', 'text', 1100.00, '3D2N', 'uploads/HighlandHomestay.jpg', 0, '2025-01-22 08:28:35'),
(14, 'Spring Garden', 'Kundasang', 'Premium', 'text', 1300.00, '2D1N', 'uploads/SpringGarden.jpg', 0, '2025-01-22 08:28:35'),
(15, 'Kinabalu Pine', 'Kundasang', 'Premium', 'text', 1600.00, '3D2N', 'uploads/KinabaluPine.jpg', 0, '2025-01-22 08:28:35'),
(16, 'Ayana Holiday', 'Kundasang', 'Premium', 'text', 2000.00, '4D3N', 'uploads/Ayana.jpg', 0, '2025-01-22 08:28:35'),
(17, 'Bihing Angan Resort', 'Semporna', 'Budget', 'text', 750.00, '2D1N', 'uploads/BihingAngan.jpg', 1, '2025-01-22 08:28:35'),
(18, 'Seaweed', 'Semporna', 'Budget', 'text', 1450.00, '4D3N', 'uploads/Seaweed.jpg', 1, '2025-01-22 08:28:35'),
(19, 'Lato-Lato', 'Semporna', 'Budget', 'text', 750.00, '2D1N', 'uploads/LatoLato.jpg', 1, '2025-01-22 08:28:35'),
(20, 'Nusakuya', 'Semporna', 'Budget', 'text', 1100.00, '3D2N', 'uploads/Nusakuya1.jpg', 1, '2025-01-22 08:28:35'),
(21, 'Dayang Residence', 'Semporna', 'Honeymoon', 'text', 875.00, '2D1N', 'uploads/Dayang.jpg', 1, '2025-01-22 08:28:35'),
(22, 'Danglai', 'Semporna', 'Honeymoon', 'text', 1475.00, '3D2N', 'uploads/Danglai1.jpg', 1, '2025-01-22 08:28:35'),
(23, 'Nusakuya', 'Semporna', 'Honeymoon', 'text', 2000.00, '4D3N', 'uploads/Nusakuya2.jpg', 1, '2025-01-22 08:28:35'),
(24, 'Dayang', 'Semporna', 'Premium', 'text', 1000.00, '2D1N', 'uploads/Dayang2.jpeg', 1, '2025-01-22 08:28:35'),
(25, 'Danglai', 'Semporna', 'Premium', 'text', 1600.00, '3D2N', 'uploads/Danglai2.jpg', 1, '2025-01-22 08:28:35'),
(26, 'Royal', 'Semporna', 'Premium', 'text', 2500.00, '4D3N', 'uploads/Royal.jpg', 1, '2025-01-22 08:28:35'),
(27, 'Sea Star', 'Semporna', 'Premium', 'text', 1000.00, '2D1N', 'uploads/SeaStar.jpg', 1, '2025-01-22 08:28:35'),
(28, 'Crystal', 'Semporna', 'Premium', 'text', 1600.00, '3D2N', 'uploads/Crystal.jpg', 1, '2025-01-22 08:28:35'),
(29, 'Manglami-Lami', 'Semporna', 'Premium', 'text', 2500.00, '4D3N', 'uploads/ManglamiLami.jpg', 1, '2025-01-22 08:28:35'),
(30, 'Jelly Sea', 'Semporna', 'Premium', 'text', 1000.00, '2D1N', 'uploads/JellySea.jpg', 1, '2025-01-22 08:28:35'),
(31, 'Sisipan Island', 'Semporna', 'Premium', 'text', 1600.00, '3D2N', 'uploads/Sisipan.jpg', 1, '2025-01-22 08:28:35');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `paymentID` int(11) NOT NULL,
  `reservationID` int(11) DEFAULT NULL,
  `paymentMethod` enum('Online','Manual Transfer') DEFAULT NULL,
  `paymentStatus` enum('Pending','Paid','Cancelled') DEFAULT 'Pending',
  `amountPaid` decimal(10,2) DEFAULT NULL,
  `paymentDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pricing`
--

CREATE TABLE `pricing` (
  `pricingID` int(11) NOT NULL,
  `packageID` int(11) DEFAULT NULL,
  `duration` enum('2D1N','3D2N','4D3N','Custom') DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `reservationID` int(11) NOT NULL,
  `userID` int(11) DEFAULT NULL,
  `packageID` int(11) DEFAULT NULL,
  `tripDate` date DEFAULT NULL,
  `status` enum('Pending','Confirmed','Cancelled') DEFAULT 'Pending',
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `reviewID` int(11) NOT NULL,
  `userID` int(11) DEFAULT NULL,
  `packageID` int(11) DEFAULT NULL,
  `activityID` int(11) DEFAULT NULL,
  `reviewText` text DEFAULT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userID` int(11) NOT NULL,
  `firstName` varchar(50) DEFAULT NULL,
  `lastName` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phoneNumber` varchar(15) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userID`, `firstName`, `lastName`, `email`, `password`, `phoneNumber`, `role`, `createdAt`) VALUES
(1, 'fiq', 'san', 'fiq@123', '$2y$10$E6/TQtAsiBFe8tG1Alnu8.4KmObBGvPqDo8xeoV2AMzaNYQaZtpgi', '01113278397', 'user', '2025-01-21 19:30:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accommodations`
--
ALTER TABLE `accommodations`
  ADD PRIMARY KEY (`accommodationID`);

--
-- Indexes for table `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`activityID`),
  ADD KEY `fk_packageID` (`packageID`);

--
-- Indexes for table `blog`
--
ALTER TABLE `blog`
  ADD PRIMARY KEY (`blogID`),
  ADD KEY `createdBy` (`createdBy`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`contactID`),
  ADD KEY `userID` (`userID`);

--
-- Indexes for table `packages`
--
ALTER TABLE `packages`
  ADD PRIMARY KEY (`packageID`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`paymentID`),
  ADD KEY `reservationID` (`reservationID`);

--
-- Indexes for table `pricing`
--
ALTER TABLE `pricing`
  ADD PRIMARY KEY (`pricingID`),
  ADD KEY `packageID` (`packageID`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`reservationID`),
  ADD KEY `userID` (`userID`),
  ADD KEY `packageID` (`packageID`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`reviewID`),
  ADD KEY `userID` (`userID`),
  ADD KEY `packageID` (`packageID`),
  ADD KEY `activityID` (`activityID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userID`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accommodations`
--
ALTER TABLE `accommodations`
  MODIFY `accommodationID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `activities`
--
ALTER TABLE `activities`
  MODIFY `activityID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `blog`
--
ALTER TABLE `blog`
  MODIFY `blogID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `contactID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `packages`
--
ALTER TABLE `packages`
  MODIFY `packageID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `paymentID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pricing`
--
ALTER TABLE `pricing`
  MODIFY `pricingID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `reservationID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `reviewID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `userID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activities`
--
ALTER TABLE `activities`
  ADD CONSTRAINT `fk_packageID` FOREIGN KEY (`packageID`) REFERENCES `packages` (`packageID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `blog`
--
ALTER TABLE `blog`
  ADD CONSTRAINT `blog_ibfk_1` FOREIGN KEY (`createdBy`) REFERENCES `users` (`userID`);

--
-- Constraints for table `contacts`
--
ALTER TABLE `contacts`
  ADD CONSTRAINT `contacts_ibfk_1` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`reservationID`) REFERENCES `reservations` (`reservationID`);

--
-- Constraints for table `pricing`
--
ALTER TABLE `pricing`
  ADD CONSTRAINT `pricing_ibfk_1` FOREIGN KEY (`packageID`) REFERENCES `packages` (`packageID`);

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`),
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`packageID`) REFERENCES `packages` (`packageID`);

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`),
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`packageID`) REFERENCES `packages` (`packageID`),
  ADD CONSTRAINT `reviews_ibfk_3` FOREIGN KEY (`activityID`) REFERENCES `activities` (`activityID`);
COMMIT;


/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;


INSERT INTO `users` (`userID`, `firstName`, `lastName`, `email`, `password`, `phoneNumber`, `role`, `createdAt`) VALUES
(1, 'fiq', 'san', 'fiq@123', '$2y$10$E6/TQtAsiBFe8tG1Alnu8.4KmObBGvPqDo8xeoV2AMzaNYQaZtpgi', '01113278397', 'user', '2025-01-21 19:30:22');

INSERT INTO `packages` (`packageName`, `location`, `type`, `description`, `price`, `duration`, `image`, `availability`, `createdAt`) 
VALUES
('Homey Seafron Hostel', 'KotaKinabalu', 'Budget', 'text', 400.00, '2D1N', 'uploads/Homy.jpg', 1, CURRENT_TIMESTAMP),
('Toojou', 'KotaKinabalu', 'Budget', 'text', 700.00, '3D2N', 'uploads/Toojou.jpg', 1, CURRENT_TIMESTAMP),
('AC Residence', 'KotaKinabalu', 'Budget', 'text', 700.00, '4D3N', 'uploads/AC_Residence.jpg', 1, CURRENT_TIMESTAMP),

('Harper Boutique Hotel', 'KotaKinabalu', 'Honeymoon', 'text', 600.00, '2D1N', 'uploads/Harper_Boutique.jpg', 1, CURRENT_TIMESTAMP),
('Shangri La', 'KotaKinabalu', 'Honeymoon', 'text', 900.00, '3D2N', 'uploads/Sharingla.jpg', 1, CURRENT_TIMESTAMP),

('Hilton', 'KotaKinabalu', 'Premium', 'text', 800.00, '2D1N', 'uploads/Hilton.jpg', 1, CURRENT_TIMESTAMP),
('Le Meridien', 'KotaKinabalu', 'Premium', 'text', 1100.00, '3D2N', 'uploads/LeMeridien.jpg', 1, CURRENT_TIMESTAMP),
('Hyatt Centric', 'KotaKinabalu', 'Premium', 'text', 1400.00, '4D3N', 'uploads/Hyatt.jpg', 1, CURRENT_TIMESTAMP),

('SF Homestay', 'Kundasang', 'Budget', 'text', 500.00, '2D1N', 'uploads/SFHomestay.jpg', 0, CURRENT_TIMESTAMP),
('The Explorer', 'Kundasang', 'Budget', 'text', 800.00, '3D2N', 'uploads/Explorer.jpg', 0, CURRENT_TIMESTAMP),
('Kundasang Trail', 'Kundasang', 'Budget', 'text', 1200.00, '4D3N', 'uploads/KundasangTrail.jpg', 0, CURRENT_TIMESTAMP),

('Blue Mountain Lodge', 'Kundasang', 'Honeymoon', 'text', 800.00, '2D1N', 'uploads/Blue.jpg', 0, CURRENT_TIMESTAMP),
('Highland Homestay', 'Kundasang', 'Honeymoon', 'text', 1100.00, '3D2N', 'uploads/HighlandHomestay.jpg', 0, CURRENT_TIMESTAMP),

('Spring Garden', 'Kundasang', 'Premium', 'text', 1300.00, '2D1N', 'uploads/SpringGarden.jpg', 0, CURRENT_TIMESTAMP),
('Kinabalu Pine', 'Kundasang', 'Premium', 'text', 1600.00, '3D2N', 'uploads/KinabaluPine.jpg', 0, CURRENT_TIMESTAMP),
('Ayana Holiday', 'Kundasang', 'Premium', 'text', 2000.00, '4D3N', 'uploads/Ayana.jpg', 0, CURRENT_TIMESTAMP),

('Bihing Angan Resort', 'Semporna', 'Budget', 'text', 750.00, '2D1N', 'uploads/BihingAngan.jpg', 1, CURRENT_TIMESTAMP),
('Seaweed', 'Semporna', 'Budget', 'text', 1450.00, '4D3N', 'uploads/Seaweed.jpg', 1, CURRENT_TIMESTAMP),
('Lato-Lato', 'Semporna', 'Budget', 'text', 750.00, '2D1N', 'uploads/LatoLato.jpg', 1, CURRENT_TIMESTAMP),
('Nusakuya', 'Semporna', 'Budget', 'text', 1100.00, '3D2N', 'uploads/Nusakuya1.jpg', 1, CURRENT_TIMESTAMP),

('Dayang Residence', 'Semporna', 'Honeymoon', 'text', 875.00, '2D1N', 'uploads/Dayang.jpg', 1, CURRENT_TIMESTAMP),
('Danglai', 'Semporna', 'Honeymoon', 'text', 1475.00, '3D2N', 'uploads/Danglai1.jpg', 1, CURRENT_TIMESTAMP),
('Nusakuya', 'Semporna', 'Honeymoon', 'text', 2000.00, '4D3N', 'uploads/Nusakuya2.jpg', 1, CURRENT_TIMESTAMP),

('Dayang', 'Semporna', 'Premium', 'text', 1000.00, '2D1N', 'uploads/Dayang2.jpeg', 1, CURRENT_TIMESTAMP),
('Danglai', 'Semporna', 'Premium', 'text', 1600.00, '3D2N', 'uploads/Danglai2.jpg', 1, CURRENT_TIMESTAMP),
('Royal', 'Semporna', 'Premium', 'text', 2500.00, '4D3N', 'uploads/Royal.jpg', 1, CURRENT_TIMESTAMP),
('Sea Star', 'Semporna', 'Premium', 'text', 1000.00, '2D1N', 'uploads/SeaStar.jpg', 1, CURRENT_TIMESTAMP),
('Crystal', 'Semporna', 'Premium', 'text', 1600.00, '3D2N', 'uploads/Crystal.jpg', 1, CURRENT_TIMESTAMP),
('Manglami-Lami', 'Semporna', 'Premium', 'text', 2500.00, '4D3N', 'uploads/ManglamiLami.jpg', 1, CURRENT_TIMESTAMP),
('Jelly Sea', 'Semporna', 'Premium', 'text', 1000.00, '2D1N', 'uploads/JellySea.jpg', 1, CURRENT_TIMESTAMP),
('Sisipan Island', 'Semporna', 'Premium', 'text', 1600.00, '3D2N', 'uploads/Sisipan.jpg', 1, CURRENT_TIMESTAMP);



INSERT INTO `blog` (`blogID`, `title`, `content`, `imageURL`, `createdBy`, `createdAt`) 
VALUES
('1', 'Discover Semporna: Dive into Paradise', 'Semporna, home to some of the best dive sites in the world, is a diver’s dream. Before you pack your bags, here are some essential tips to help you make the most of your trip:\r\n\r\nBook Dive Tours in Advance: Due to the popularity of Sipadan Island, dive permits are limited. Ensure you book your diving packages early, especially if you plan on visiting Sipadan.\r\nPack Light, but Smart: While diving gear can be rented on-site, it’s a good idea to bring your own snorkel and mask for a better fit. Also, pack lightweight clothing, as the weather is generally hot and humid.\r\nRespect Marine Life: Semporna’s underwater beauty is one of the main draws, so make sure you follow sustainable diving practices. Avoid touching the coral and refrain from feeding the fish to maintain the ecosystem’s integrity.', 'uploads\\sempornaBlog.jpg', '1', current_timestamp()),
('2', 'Travel Tips for Kundasang: Embrace the Mountain Charm', 'Kundasang’s cool mountain air and lush landscapes provide the perfect getaway from city life. Here’s how to maximize your experience:\r\n\r\nDress in Layers: The temperatures in Kundasang can fluctuate. While it’s cool in the mornings and evenings, the midday sun can be warm. Layer your clothes so you can adjust as needed.\r\n\r\nTake a Guided Tour of Kinabalu Park: To fully experience the biodiversity of Kinabalu Park, consider hiring a local guide who can share insights into the flora and fauna of this UNESCO World Heritage site.\r\n\r\nPoring Hot Springs: After a day of hiking, relax in the Poring Hot Springs. Be sure to bring swimwear for the therapeutic soak and make the most of the natural sulphuric waters.', 'uploads\\KundasangBlog.jpg', '1', current_timestamp()),
('3', 'Kota Kinabalu: Your Gateway to Adventure', 'As the capital of Sabah, Kota Kinabalu offers a mix of modern attractions and natural beauty. Here are a few tips to help you explore the city:\r\n\r\nPublic Transport: While taxis are available, consider using Grab (a popular ride-sharing service) for more convenience and better prices. If you’re staying in the city center, most attractions are within walking distance.\r\nExplore the Night Market: For an authentic taste of local cuisine, don’t miss the Kota Kinabalu Night Market. Try some street food like sate, mee goreng, and nasi lemak.\r\nIsland Hopping: Kota Kinabalu is just a short boat ride from several beautiful islands. Be sure to pack sunscreen, swimwear, and a camera for some of the best beach and underwater views in Malaysia.', 'uploads\\kotaKinabaluPromo.jpg', '1', current_timestamp());

