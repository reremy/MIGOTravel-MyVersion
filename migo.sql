-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 23, 2025 at 10:45 AM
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
  `availability` tinyint(1) DEFAULT 1,
  `type` enum('Budget','Honeymoon','Premium') NOT NULL DEFAULT 'Budget',
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accommodations`
--

INSERT INTO `accommodations` (`accommodationID`, `accommodationName`, `location`, `availability`, `type`, `image`) VALUES
(1, 'Homey Seafron Hostel', 'KotaKinabalu', 1, 'Budget', 'uploads/Homy.jpg'),
(2, 'Toojou', 'KotaKinabalu', 1, 'Budget', 'uploads/Toojou.jpg'),
(3, 'AC Residence', 'KotaKinabalu', 1, 'Budget', 'uploads/AC_Residence.jpg'),
(4, 'Harper boutique Hotel', 'KotaKinabalu', 1, 'Honeymoon', 'uploads/Harper_Boutique.jpg'),
(5, 'Shangri La', 'KotaKinabalu', 1, 'Honeymoon', 'uploads/Sharingla.jpg'),
(6, 'Hilton', 'KotaKinabalu', 1, 'Premium', 'uploads/Hilton.jpg'),
(7, 'Le Meridien', 'KotaKinabalu', 1, 'Premium', 'uploads/LeMeridien.jpg'),
(8, 'Hyatt Centric', 'KotaKinabalu', 1, 'Premium', 'uploads/Hyatt.jpg'),
(9, 'Bihing Angan Resort', 'Semporna', 1, 'Budget', 'uploads/BihingAngan.jpg'),
(10, 'Panghalian', 'Semporna', 1, 'Budget', 'uploads/Hilton.jpg'),
(11, 'Seeweed', 'Semporna', 1, 'Budget', 'uploads/Seaweed.jpg'),
(12, 'Lato-lato', 'Semporna', 1, 'Budget', 'uploads/LatoLato.jpg'),
(13, 'Nusakuya', 'Semporna', 1, 'Budget', 'uploads/Nusakuya1.jpg'),
(14, 'Aidil', 'Semporna', 1, 'Budget', 'uploads/Hilton.jpg'),
(15, 'Dayang Resort', 'Semporna', 1, 'Honeymoon', 'uploads/Dayang.jpg'),
(16, 'Danglai', 'Semporna', 1, 'Honeymoon', 'uploads/Danglai1.jpg'),
(17, 'Nusakuya', 'Semporna', 1, 'Honeymoon', 'uploads/Nusakuya2.jpg'),
(18, 'Royal', 'Semporna', 1, 'Honeymoon', 'uploads/Royal.jpg'),
(19, 'Dayang', 'Semporna', 1, 'Premium', 'uploads/Dayang2.jpg'),
(20, 'Danglai', 'Semporna', 1, 'Premium', 'uploads/Danglai2.jpg'),
(21, 'Royal', 'Semporna', 1, 'Premium', 'uploads/Royal.jpg'),
(22, 'Sea Star', 'Semporna', 1, 'Premium', 'uploads/SeaStar.jpg'),
(23, 'Crystal', 'Semporna', 1, 'Premium', 'uploads/Crystal.jpg'),
(24, 'Maglami-lami', 'Semporna', 1, 'Premium', 'uploads/ManglamiLami.jpg'),
(25, 'Jelly Sea', 'Semporna', 1, 'Premium', 'uploads/JellySea.jpg'),
(26, 'Sisipan Island', 'Semporna', 1, 'Premium', 'uploads/Sisipan.jpg'),
(27, 'SF Homestay', 'Kundasang', 1, 'Budget', 'uploads/SFHomestay.jpg'),
(28, 'The Explorer', 'Kundasang', 1, 'Budget', 'uploads/Explorer.jpg'),
(29, 'Kundasang Trail', 'Kundasang', 1, 'Budget', 'uploads/KundasangTrail.jpg'),
(30, 'Blue Mountain Lodge', 'Kundasang', 1, 'Honeymoon', 'uploads/Blue.jpg'),
(31, 'Highland Homestay', 'Kundasang', 1, 'Honeymoon', 'uploads/HighlandHomestay.jpg'),
(32, 'Spring Garden', 'Kundasang', 1, 'Premium', 'uploads/SpringGarden.jpg'),
(33, 'Kinabalu Pine', 'Kundasang', 1, 'Premium', 'uploads/KinabaluPine.jpg'),
(34, 'Ayana Holiday', 'Kundasang', 1, 'Premium', 'uploads/Ayana.jpg');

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
(33, 'Budget Package Activities', '1. Tjg Aru Sunset – Witness the breathtaking beauty of the sunset at Tjg Aru, where the sky meets the sea in a stunning display of colors. The perfect spot to unwind and enjoy nature\'s masterpiece!\r\n\r\n2. Masjid Terapung – Experience tranquility at Masjid Terapung, a majestic floating mosque on the water. Its serene surroundings and stunning architecture make it a must-see landmark in Sabah.\r\n\r\n3. Filipino Market – Dive into the vibrant culture of Sabah at the Filipino Market! Shop for local crafts, fresh produce, and unique souvenirs. It\'s the heart of local flavor and tradition.\r\n\r\n4. Menara Tun Mustapha – Soar to new heights at Menara Tun Mustapha! This iconic tower offers panoramic views of Kota Kinabalu and its surroundings, making it a perfect spot for breathtaking photos.\r\n\r\n5. Bukit Bendera – Escape to the cool highlands of Bukit Bendera, where lush greenery, fresh air, and stunning views await. Enjoy a relaxing hike or take the cable car for an unforgettable experience.\r\n\r\n6. Cocoa Kingdom – Indulge in the rich world of chocolate at Cocoa Kingdom! Discover how Sabah’s finest cocoa is turned into delightful treats, and sample a range of delicious chocolates.\r\n\r\n7. Imago – Shop, dine, and have fun at Imago, the ultimate shopping and entertainment destination. With a wide range of stores, cafes, and attractions, it\'s the perfect place for a day out!\r\n\r\n8. Island Hopping – Embark on a thrilling island-hopping adventure in the turquoise waters of Sabah. Explore the beauty of nearby islands, relax on pristine beaches, and enjoy water sports and activities.\r\n\r\n9. Muzium Sabah – Discover the rich history and culture of Sabah at Muzium Sabah. From ancient artifacts to local traditions, this museum offers a fascinating insight into the heritage of the region.\r\n\r\n10. Masjid Negeri – A symbol of faith and architectural beauty, Masjid Negeri is a majestic mosque that stands tall in the heart of Sabah. Visit to appreciate its grandeur and peaceful ambiance.', 1, 1),
(34, 'Honeymoon Package Activities', '1. Tjg Aru Sunset – Witness the breathtaking beauty of the sunset at Tjg Aru, where the sky meets the sea in a stunning display of colors. The perfect spot to unwind and enjoy nature\'s masterpiece!\r\n\r\n2. Masjid Terapung – Experience tranquility at Masjid Terapung, a majestic floating mosque on the water. Its serene surroundings and stunning architecture make it a must-see landmark in Sabah.\r\n\r\n3. Filipino Market – Dive into the vibrant culture of Sabah at the Filipino Market! Shop for local crafts, fresh produce, and unique souvenirs. It\'s the heart of local flavor and tradition.\r\n\r\n4. Menara Tun Mustapha – Soar to new heights at Menara Tun Mustapha! This iconic tower offers panoramic views of Kota Kinabalu and its surroundings, making it a perfect spot for breathtaking photos.\r\n\r\n5. Bukit Bendera – Escape to the cool highlands of Bukit Bendera, where lush greenery, fresh air, and stunning views await. Enjoy a relaxing hike or take the cable car for an unforgettable experience.\r\n\r\n6. Cocoa Kingdom – Indulge in the rich world of chocolate at Cocoa Kingdom! Discover how Sabah’s finest cocoa is turned into delightful treats, and sample a range of delicious chocolates.\r\n\r\n7. Imago – Shop, dine, and have fun at Imago, the ultimate shopping and entertainment destination. With a wide range of stores, cafes, and attractions, it\'s the perfect place for a day out!\r\n\r\n8. Island Hopping – Embark on a thrilling island-hopping adventure in the turquoise waters of Sabah. Explore the beauty of nearby islands, relax on pristine beaches, and enjoy water sports and activities.\r\n\r\n9. Muzium Sabah – Discover the rich history and culture of Sabah at Muzium Sabah. From ancient artifacts to local traditions, this museum offers a fascinating insight into the heritage of the region.\r\n\r\n10. Masjid Negeri – A symbol of faith and architectural beauty, Masjid Negeri is a majestic mosque that stands tall in the heart of Sabah. Visit to appreciate its grandeur and peaceful ambiance.\r\n\r\n11. Candlelight Dinner – Set the mood for a romantic evening with a candlelight dinner at one of Sabah’s scenic restaurants. Enjoy delicious cuisine while basking in the soft glow of candles, creating an unforgettable dining experience.\r\n\r\n12. Drone Shooting – Capture stunning aerial views of Sabah’s landscapes with a drone shooting session. Whether it’s the city skyline, lush jungles, or pristine beaches, these breathtaking shots will leave you speechless.\r\n\r\n13. Room Décor – Transform your space with personalized room décor that reflects your style. From cozy atmospheres to luxurious settings, let your room tell a unique story with creative and beautiful designs.', 0, 1),
(35, 'Premium Package Activities', '1. Tjg Aru Sunset – Witness the breathtaking beauty of the sunset at Tjg Aru, where the sky meets the sea in a stunning display of colors. The perfect spot to unwind and enjoy nature\'s masterpiece!\r\n\r\n2. Masjid Terapung – Experience tranquility at Masjid Terapung, a majestic floating mosque on the water. Its serene surroundings and stunning architecture make it a must-see landmark in Sabah.\r\n\r\n3. Filipino Market – Dive into the vibrant culture of Sabah at the Filipino Market! Shop for local crafts, fresh produce, and unique souvenirs. It\'s the heart of local flavor and tradition.\r\n\r\n4. Menara Tun Mustapha – Soar to new heights at Menara Tun Mustapha! This iconic tower offers panoramic views of Kota Kinabalu and its surroundings, making it a perfect spot for breathtaking photos.\r\n\r\n5. Bukit Bendera – Escape to the cool highlands of Bukit Bendera, where lush greenery, fresh air, and stunning views await. Enjoy a relaxing hike or take the cable car for an unforgettable experience.\r\n\r\n6. Cocoa Kingdom – Indulge in the rich world of chocolate at Cocoa Kingdom! Discover how Sabah’s finest cocoa is turned into delightful treats, and sample a range of delicious chocolates.\r\n\r\n7. Imago – Shop, dine, and have fun at Imago, the ultimate shopping and entertainment destination. With a wide range of stores, cafes, and attractions, it\'s the perfect place for a day out!\r\n\r\n8. Island Hopping – Embark on a thrilling island-hopping adventure in the turquoise waters of Sabah. Explore the beauty of nearby islands, relax on pristine beaches, and enjoy water sports and activities.\r\n\r\n9. Muzium Sabah – Discover the rich history and culture of Sabah at Muzium Sabah. From ancient artifacts to local traditions, this museum offers a fascinating insight into the heritage of the region.\r\n\r\n10. Masjid Negeri – A symbol of faith and architectural beauty, Masjid Negeri is a majestic mosque that stands tall in the heart of Sabah. Visit to appreciate its grandeur and peaceful ambiance.\r\n', 1, 3),
(36, 'Budget Package Activities', '1. Island Hopping – Set sail on an unforgettable island-hopping adventure! Explore Sabah’s stunning islands, each offering pristine beaches, crystal-clear waters, and the perfect escape into nature. Whether for relaxation or adventure, every stop is a new paradise waiting to be discovered.\r\n\r\n2. Snorkeling – Dive into the vibrant underwater world of Sabah with a snorkeling experience like no other. Swim with colorful coral reefs, tropical fish, and marine life in crystal-clear waters. A must-do for anyone looking to explore the beauty beneath the surface.', 1, 7),
(37, 'Honeymoon Package Activities', '1. Island Hopping – Set sail on an unforgettable island-hopping adventure! Explore Sabah’s stunning islands, each offering pristine beaches, crystal-clear waters, and the perfect escape into nature. Whether for relaxation or adventure, every stop is a new paradise waiting to be discovered.\r\n\r\n2. Snorkeling – Dive into the vibrant underwater world of Sabah with a snorkeling experience like no other. Swim with colorful coral reefs, tropical fish, and marine life in crystal-clear waters. A must-do for anyone looking to explore the beauty beneath the surface.\r\n\r\n3. Candlelight Dinner – Set the perfect ambiance with a romantic candlelight dinner. Enjoy a delicious meal surrounded by the soft glow of candles and the serene atmosphere, creating an intimate and unforgettable dining experience.\r\n\r\n4. Drone Shooting – Capture stunning aerial views with drone shooting! Whether it\'s the beautiful coastline, lush landscapes, or cityscapes, elevate your photography skills and get incredible shots from above that showcase the beauty of Sabah from a new perspective.\r\n\r\n5. Room Décor – Transform your room into a cozy, stylish retreat with personalized room décor. From elegant designs to creative touches, create the perfect atmosphere that matches your unique taste and adds a touch of personality to your space.', 1, 8),
(38, 'Premium Package Activities', '1. Island Hopping – Set sail on an unforgettable island-hopping adventure! Explore Sabah’s stunning islands, each offering pristine beaches, crystal-clear waters, and the perfect escape into nature. Whether for relaxation or adventure, every stop is a new paradise waiting to be discovered.\r\n\r\n2. Snorkeling – Dive into the vibrant underwater world of Sabah with a snorkeling experience like no other. Swim with colorful coral reefs, tropical fish, and marine life in crystal-clear waters. A must-do for anyone looking to explore the beauty beneath the surface.\r\n\r\n3. Candlelight Dinner – Set the perfect ambiance with a romantic candlelight dinner. Enjoy a delicious meal surrounded by the soft glow of candles and the serene atmosphere, creating an intimate and unforgettable dining experience.', 0, 1),
(39, 'Budget Package Activities', '1. Desa Dairy Farm – Visit Desa Dairy Farm and experience the charm of rural Sabah. Known for its lush green pastures and fresh milk, this farm offers a picturesque setting with stunning views of Mount Kinabalu and is perfect for a relaxing day out with family or friends.\r\n\r\n2. War Memorial Park – Pay your respects and learn about history at War Memorial Park. This serene park honors those who fought in the war, featuring well-maintained gardens, historical markers, and tranquil surroundings that invite reflection and appreciation.\r\n\r\n2. Marakau Fish – Indulge in fresh seafood at Marakau Fish, where you can savor the best catch of the day. Whether grilled, fried, or served in traditional dishes, it’s the perfect place for seafood lovers to enjoy a delicious meal in a relaxed setting.\r\n\r\n3. Nabalu Park – Immerse yourself in the beauty of Nabalu Park, where cool air, lush greenery, and breathtaking views of Mount Kinabalu await. It’s the ideal spot for nature lovers and hikers looking to enjoy Sabah’s scenic wonders.\r\n\r\n4. Sosodikon Hill – Hike up to Sosodikon Hill for a panoramic view of the stunning valley and surrounding landscapes. The challenging trek is rewarded with unforgettable views, making it a must-visit for adventurous souls and nature enthusiasts.\r\n\r\n5. Alpaca Club – Meet friendly alpacas at the Alpaca Club! A fun and unique experience for families and animal lovers, you can interact with these gentle creatures while enjoying the peaceful countryside atmosphere.\r\n\r\n6. Poring Hot Spring – Relax and rejuvenate in the natural warmth of Poring Hot Springs. Known for its therapeutic properties, this natural spa offers the perfect way to unwind in the heart of nature, surrounded by lush jungle.\r\n\r\n7. Kundasang Market – Explore the lively Kundasang Market, where local produce, fresh fruits, vegetables, and handicrafts are abundant. It’s the best place to experience the vibrant culture of the area and take home a piece of Sabah.\r\n\r\n8. Rafflesia Sightseeing – Witness the breathtaking beauty of the Rafflesia, the world’s largest flower, in its natural habitat. Take a guided tour and marvel at this rare and fascinating bloom, an unforgettable experience for nature enthusiasts.', 0, 1),
(40, 'Honeymoon Package Activities', '1. Desa Dairy Farm – Visit Desa Dairy Farm and experience the charm of rural Sabah. Known for its lush green pastures and fresh milk, this farm offers a picturesque setting with stunning views of Mount Kinabalu and is perfect for a relaxing day out with family or friends.\r\n\r\n2. War Memorial Park – Pay your respects and learn about history at War Memorial Park. This serene park honors those who fought in the war, featuring well-maintained gardens, historical markers, and tranquil surroundings that invite reflection and appreciation.\r\n\r\n2. Marakau Fish – Indulge in fresh seafood at Marakau Fish, where you can savor the best catch of the day. Whether grilled, fried, or served in traditional dishes, it’s the perfect place for seafood lovers to enjoy a delicious meal in a relaxed setting.\r\n\r\n3. Nabalu Park – Immerse yourself in the beauty of Nabalu Park, where cool air, lush greenery, and breathtaking views of Mount Kinabalu await. It’s the ideal spot for nature lovers and hikers looking to enjoy Sabah’s scenic wonders.\r\n\r\n4. Sosodikon Hill – Hike up to Sosodikon Hill for a panoramic view of the stunning valley and surrounding landscapes. The challenging trek is rewarded with unforgettable views, making it a must-visit for adventurous souls and nature enthusiasts.\r\n\r\n5. Alpaca Club – Meet friendly alpacas at the Alpaca Club! A fun and unique experience for families and animal lovers, you can interact with these gentle creatures while enjoying the peaceful countryside atmosphere.\r\n\r\n6. Poring Hot Spring – Relax and rejuvenate in the natural warmth of Poring Hot Springs. Known for its therapeutic properties, this natural spa offers the perfect way to unwind in the heart of nature, surrounded by lush jungle.\r\n\r\n7. Kundasang Market – Explore the lively Kundasang Market, where local produce, fresh fruits, vegetables, and handicrafts are abundant. It’s the best place to experience the vibrant culture of the area and take home a piece of Sabah.\r\n\r\n8. Rafflesia Sightseeing – Witness the breathtaking beauty of the Rafflesia, the world’s largest flower, in its natural habitat. Take a guided tour and marvel at this rare and fascinating bloom, an unforgettable experience for nature enthusiasts.\r\n\r\n9. Candlelight Dinner – Set the perfect ambiance with a romantic candlelight dinner. Enjoy a delicious meal surrounded by the soft glow of candles and the serene atmosphere, creating an intimate and unforgettable dining experience.\r\n\r\n10. Drone Shooting – Capture stunning aerial views with drone shooting! Whether it\'s the beautiful coastline, lush landscapes, or cityscapes, elevate your photography skills and get incredible shots from above that showcase the beauty of Sabah from a new perspective.\r\n\r\n11. Room Décor – Transform your room into a cozy, stylish retreat with personalized room décor. From elegant designs to creative touches, create the perfect atmosphere that matches your unique taste and adds a touch of personality to your space.', 1, 5),
(41, 'Premium Package Activities', '1. Desa Dairy Farm – Visit Desa Dairy Farm and experience the charm of rural Sabah. Known for its lush green pastures and fresh milk, this farm offers a picturesque setting with stunning views of Mount Kinabalu and is perfect for a relaxing day out with family or friends.\r\n\r\n2. War Memorial Park – Pay your respects and learn about history at War Memorial Park. This serene park honors those who fought in the war, featuring well-maintained gardens, historical markers, and tranquil surroundings that invite reflection and appreciation.\r\n\r\n2. Marakau Fish – Indulge in fresh seafood at Marakau Fish, where you can savor the best catch of the day. Whether grilled, fried, or served in traditional dishes, it’s the perfect place for seafood lovers to enjoy a delicious meal in a relaxed setting.\r\n\r\n3. Nabalu Park – Immerse yourself in the beauty of Nabalu Park, where cool air, lush greenery, and breathtaking views of Mount Kinabalu await. It’s the ideal spot for nature lovers and hikers looking to enjoy Sabah’s scenic wonders.\r\n\r\n4. Sosodikon Hill – Hike up to Sosodikon Hill for a panoramic view of the stunning valley and surrounding landscapes. The challenging trek is rewarded with unforgettable views, making it a must-visit for adventurous souls and nature enthusiasts.\r\n\r\n5. Alpaca Club – Meet friendly alpacas at the Alpaca Club! A fun and unique experience for families and animal lovers, you can interact with these gentle creatures while enjoying the peaceful countryside atmosphere.\r\n\r\n6. Poring Hot Spring – Relax and rejuvenate in the natural warmth of Poring Hot Springs. Known for its therapeutic properties, this natural spa offers the perfect way to unwind in the heart of nature, surrounded by lush jungle.\r\n\r\n7. Kundasang Market – Explore the lively Kundasang Market, where local produce, fresh fruits, vegetables, and handicrafts are abundant. It’s the best place to experience the vibrant culture of the area and take home a piece of Sabah.\r\n\r\n8. Rafflesia Sightseeing – Witness the breathtaking beauty of the Rafflesia, the world’s largest flower, in its natural habitat. Take a guided tour and marvel at this rare and fascinating bloom, an unforgettable experience for nature enthusiasts.', 1, 6);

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
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `accommodationID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `packages`
--

INSERT INTO `packages` (`packageID`, `packageName`, `location`, `type`, `description`, `price`, `duration`, `image`, `availability`, `createdAt`, `accommodationID`) VALUES
(1, 'Kota Kinabalu Budget Package', 'KotaKinabalu', 'Budget', 'Affordable seafront hostel for backpackers.', 400.00, '2D1N', 'uploads/KKBudget.jpg', 1, '2025-01-22 00:28:35', NULL),
(2, 'Kota Kinabalu Honeymoon Package', 'KotaKinabalu', 'Honeymoon', 'Perfect romantic getaway for couples.', 600.00, '2D1N', 'uploads/KKHoneymoon.jpg', 0, '2025-01-22 00:28:35', NULL),
(3, 'Kota Kinabalu Premium Package', 'KotaKinabalu', 'Premium', 'Luxurious stay in the heart of the city.', 1100.00, '3D2N', 'uploads/KKPremium.jpg', 1, '2025-01-22 00:28:35', NULL),
(4, 'Kundasang Budget Package', 'Kundasang', 'Budget', 'Affordable homestay with scenic mountain views.', 500.00, '2D1N', 'uploads/KunBudget.jpg', 0, '2025-01-22 00:28:35', NULL),
(5, 'Kundasang Honeymoon Package', 'Kundasang', 'Honeymoon', 'Cozy lodge for a romantic retreat.', 800.00, '2D1N', 'uploads/KunHoneymoon.jpg', 1, '2025-01-22 00:28:35', NULL),
(6, 'Kundasang Premium Package', 'Kundasang', 'Premium', 'Exclusive stay amidst nature.', 1300.00, '2D1N', 'uploads/KunPremium.jpg', 1, '2025-01-22 00:28:35', NULL),
(7, 'Semporna Budget Package', 'Semporna', 'Budget', 'Cozy budget resort near the beach.', 750.00, '2D1N', 'uploads/SemBudget.jpg', 1, '2025-01-22 00:28:35', NULL),
(8, 'Semporna Honeymoon Package', 'Semporna', 'Honeymoon', 'Romantic beachfront residence.', 875.00, '2D1N', 'uploads/SemHoneymoon.jpg', 1, '2025-01-22 00:28:35', NULL),
(9, 'Semporna Premium Package', 'Semporna', 'Premium', 'Exclusive resort with breathtaking views.', 2500.00, '4D3N', 'uploads/SemPremium.jpg', 0, '2025-01-22 00:28:35', NULL);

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
  ADD PRIMARY KEY (`packageID`),
  ADD KEY `fk_packages_accommodations` (`accommodationID`);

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
  MODIFY `accommodationID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `activities`
--
ALTER TABLE `activities`
  MODIFY `activityID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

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
  ADD CONSTRAINT `activities_ibfk_1` FOREIGN KEY (`packageID`) REFERENCES `packages` (`packageID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `blog`
--
ALTER TABLE `blog`
  ADD CONSTRAINT `blog_ibfk_1` FOREIGN KEY (`createdBy`) REFERENCES `users` (`userID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `contacts`
--
ALTER TABLE `contacts`
  ADD CONSTRAINT `contacts_ibfk_1` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`);

--
-- Constraints for table `packages`
--
ALTER TABLE `packages`
  ADD CONSTRAINT `fk_packages_accommodations` FOREIGN KEY (`accommodationID`) REFERENCES `accommodations` (`accommodationID`) ON DELETE SET NULL ON UPDATE CASCADE;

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
