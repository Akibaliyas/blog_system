-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 17, 2026 at 03:58 AM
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
-- Database: `blog_system_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `author_id` int(11) DEFAULT NULL,
  `author_name` varchar(100) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `title`, `content`, `image`, `author_id`, `author_name`, `category`, `views`, `created_at`) VALUES
(1, 'Welcome to Our Blog', 'This is your first blog post. Start sharing your amazing content with the world!', NULL, 1, 'Administrator', 'Announcement', 120, '2026-06-07 13:18:11'),
(2, 'Web Development Tips', 'Learn the best practices for modern web development...', '1780839106_basic_photography_2RInQKF.png', 1, 'Administrator', 'Technology', 86, '2026-06-07 13:18:11'),
(3, 'Travel Adventures', 'Explore amazing destinations and travel tips...', NULL, 1, 'Administrator', 'Travel', 201, '2026-06-07 13:18:11'),
(4, 'Aqib Ali Ilyas', 'My Homeland\r\n\r\nHello everyone! My name is Aqib Ali Ilyas, and I come from the breathtaking region of Gilgit Baltistan, Pakistan. Growing up surrounded by the mighty Karakoram mountains, pristine lakes, and warm-hearted people has shaped who I am today. The beauty of Hunza, Skardu, and Nagar Valley is not just in their landscapes but in the spirit of their people.\r\n\r\nMy Education\r\n\r\nCurrently, I am studying Bachelor of Computer Science (BCS) at FAST National University of Computer and Emerging Sciences, Islamabad Campus. FAST is one of Pakistan\'s top institutions for computer science, and I feel proud and honored to be a student here. The journey from the mountains to the capital city has been exciting and full of learning.\r\n\r\nWhat I Love Doing\r\n\r\nI am deeply passionate about web development, especially working with PHP. There is something magical about building websites and web applications from scratch. Watching your code come to life on a browser screen never gets old!\r\n\r\nI enjoy creating:\r\n\r\nDynamic websites\r\n\r\nBlogging platforms\r\n\r\nUser authentication systems\r\n\r\nDatabase-driven applications\r\n\r\nMy Dream\r\n\r\nMy dream is to become a skilled full-stack web developer and use my knowledge to help my community back in Gilgit Baltistan. I want to build digital solutions that can promote tourism, education, and local businesses from my beautiful homeland.\r\n\r\nWhat Drives Me\r\n\r\nThe support of my family back in Gilgit Baltistan keeps me motivated. Every line of code I write is a step toward a better future for myself and my community. The mountains taught me patience, and FAST is teaching me technology. Together, they make me unstoppable.\r\n\r\nA Little Advice\r\n\r\nTo anyone starting their coding journey: don\'t give up. The first time I wrote PHP code, nothing worked. But I kept trying, kept learning, and now I am building complete blog systems like BlogSphere. If a guy from the mountains can do it, so can you!\r\n\r\nThank you for reading my story. I am excited to share more about my coding journey, my projects, and my beautiful region of Gilgit Baltistan. Stay connected!\r\n\r\nWith warmth from the mountains,\r\nAqib Ali Ilyas\r\nGilgit Baltistan | FAST Islamabad', '1780838565_IMG_20230409_202841_274.jpg', 1, 'Administrator', 'Lifestyle', 4, '2026-06-07 13:22:45'),
(5, 'Kharpocha Fort: The Crown of Skardu, Gilgit Baltistan', ' A Fortress in the Sky\r\n\r\nPerched high on a rocky mountain overlooking the beautiful city of Skardu, Kharpocha Fort stands as a silent witness to centuries of history, bravery, and love. Locally known as the \"Fort of the King,\" this magnificent structure is one of the most iconic landmarks of Gilgit Baltistan.\r\n\r\nWhere is Kharpocha Fort?\r\n\r\nKharpocha Fort is located in Skardu, the largest city in Gilgit Baltistan. The fort sits on a hilltop at an elevation of about 2,300 meters (7,500 feet) above sea level. From its walls, you can see the entire Skardu valley, the mighty Indus River flowing below, and on clear days, the majestic peaks of the Karakoram range.\r\n\r\nA Rich History\r\n\r\nThe fort is believed to be over 700 years old. It was built by the Maqpon rulers of Skardu, who once ruled this region. The most famous among them was Ali Sher Khan Anchan, a great warrior and king who expanded his kingdom from Gilgit Baltistan to Ladakh and even parts of China.\r\n\r\nThe name \"Kharpocha\" comes from two Balti words:\r\n\r\nKhar meaning \"King\"\r\n\r\nPocha meaning \"Son\"\r\n\r\nSo Kharpocha means \"Son of the King\" or \"Prince\'s Fort.\"\r\n\r\nA Witness to Battles\r\n\r\nOver the centuries, Kharpocha Fort saw many battles and changed hands several times. It was attacked by Sikhs, Dogras, and even the British. The fort\'s thick walls, secret tunnels, and strategic location made it nearly impossible to conquer. Even today, you can see bullet marks and signs of old wars on its walls.\r\n\r\nThe Tragic Love Story\r\n\r\nLike many old forts, Kharpocha has its own tragic love story. Legend says that a prince of Skardu fell in love with a princess from a rival kingdom. Their families opposed the marriage, and the lovers decided to meet secretly at the fort. When their families found out, a battle broke out. The prince fought bravely but was killed. Heartbroken, the princess jumped from the fort\'s walls into the Indus River below. Locals say on full moon nights, you can still hear her cries echoing from the mountains.\r\n\r\nWhat You Will See Today\r\n\r\nToday, Kharpocha Fort is a protected heritage site. Though time and weather have damaged parts of it, the fort still stands proud. Visitors can explore:\r\n\r\nThe Main Tower – Offers breathtaking 360-degree views of Skardu\r\n\r\nAncient Walls – Thick stone walls that have survived centuries\r\n\r\nUnderground Tunnels – Secret passages that once led to the Indus River\r\n\r\nOld Rooms – Where kings and soldiers once lived\r\n\r\nCannon Points – Where old cannons were placed to defend the city\r\n\r\nBest Time to Visit\r\n\r\nThe best time to visit Kharpocha Fort is from April to October. During these months, the weather is pleasant, and the views are crystal clear. If you go in spring (April-May) , you will see apricot and cherry blossoms covering the valley. In autumn (September-October) , the trees turn golden and red, making the view even more magical.\r\n\r\nWhat Makes It Special\r\n\r\nSunrise View – Watching the sun rise behind the mountains from the fort is unforgettable\r\n\r\nNight Sky – The fort offers amazing views of the starry sky away from city lights\r\n\r\nPhotography – Every corner of the fort looks like a painting\r\n\r\nIndus River View – See the mighty Indus flowing like a silver ribbon below\r\n\r\nHow to Get There\r\n\r\nFrom Skudar city center, the fort is only a 20-minute drive. You can hire a jeep or a taxi. The last part requires a 15-20 minute uphill walk, so wear comfortable shoes. The climb is worth every step!\r\n\r\nTips for Visitors\r\n\r\nWear good walking shoes as the climb can be steep\r\n\r\nCarry water, especially in summer\r\n\r\nVisit early morning or late afternoon to avoid the heat\r\n\r\nDon\'t forget your camera – you will want to capture everything\r\n\r\nHire a local guide to hear the amazing stories and legends\r\n\r\nWhy You Should Visit\r\n\r\nKharpocha Fort is not just an old building. It is a piece of living history. Standing on its walls, you feel connected to the kings, soldiers, and lovers who walked there centuries ago. The view of Skardu valley, the Indus River, and the snow-capped peaks will take your breath away.\r\n\r\nFor anyone visiting Gilgit Baltistan, Kharpocha Fort is a must-see. It represents the strength, beauty, and rich culture of the Balti people.\r\n\r\nFinal Words\r\n\r\nAs someone from Gilgit Baltistan, I feel proud every time I see Kharpocha Fort. It reminds me that my homeland has a history as grand and mighty as its mountains. If you ever come to Skardu, do not miss the chance to visit this crown of the valley.\r\n\r\nThe walls have stories to tell. Are you ready to listen?\r\n\r\nAqib Ali Ilyas\r\n(Proud son of Gilgit Baltistan)', '1780839060_Kharpocho_Fort_skardu.jpg', 1, 'Administrator', 'Lifestyle', 11, '2026-06-07 13:30:21'),
(6, 'Gilgit Baltistan: A Journey Through Thousands of Years of History', 'The Land of Giants\r\n\r\nGilgit Baltistan, often called the \"Roof of the World,\" is a region where history meets legend. Located in the northernmost part of Pakistan, this breathtaking land is home to some of the world\'s highest mountains, including K2, Nanga Parbat, and Gasherbrum. But beyond the peaks and valleys lies a history as grand and mysterious as the mountains themselves.\r\n\r\nAncient Beginnings\r\n\r\nThe history of Gilgit Baltistan dates back over 3,000 years. Archaeological discoveries have revealed that this region was part of ancient trade routes that connected Central Asia, China, South Asia, and the Middle East.\r\n\r\nThe Stone Age\r\n\r\nEvidence of human settlement from the Stone Age has been found in various caves and sites across the region. Stone tools, pottery, and ancient carvings show that people lived here thousands of years ago, hunting, farming, and trading with neighboring civilizations.\r\n\r\nThe Buddhist Era (3rd Century BC – 7th Century AD)\r\n\r\nGilgit Baltistan was once a major center of Buddhism. The great Buddhist emperor Ashoka (268-232 BC) sent missionaries to this region to spread the teachings of Buddha. For nearly a thousand years, Buddhism flourished here.\r\n\r\nEvidence of Buddhism:\r\n\r\nAncient Buddhist stupas and monasteries\r\n\r\nRock carvings of Buddha along the Karakoram Highway\r\n\r\nThe famous Gilgit Manuscripts – some of the oldest Buddhist texts in the world, discovered in 1931\r\n\r\nSacred relics found in Skardu, Hunza, and Gilgit\r\n\r\nThe arrival of Islam (14th – 16th Century)\r\n\r\nIslam came to Gilgit Baltistan through Sufi missionaries and traders. The most famous figure was Mir Sayyid Ali Hamadani, a Persian Sufi saint who visited the region in the 14th century. Over time, the local rulers and people embraced Islam, mostly following the Shia and Ismaili sects.\r\n\r\nThe Local Kingdoms\r\n\r\nFor centuries, Gilgit Baltistan was divided into several small kingdoms, each ruled by its own king (called \"Mir\" or \"Raja\").\r\n\r\nMajor Kingdoms:\r\n\r\nKingdom of Gilgit – Ruled by the Trakane dynasty, later the Katoor dynasty\r\n\r\nKingdom of Skardu (Balistan) – Ruled by the Maqpon dynasty\r\n\r\nKingdom of Hunza – Ruled by the Ayasho dynasty\r\n\r\nKingdom of Nagar – Ruled by the same family as Hunza but often rivals\r\n\r\nKingdom of Chitral – Connected through culture and trade\r\n\r\nKingdom of Punial, Yasin, and Ghizer – Smaller independent states\r\n\r\nThe Legendary Ruler: Ali Sher Khan Anchan\r\n\r\nThe most famous ruler of Skardu was Ali Sher Khan Anchan (16th century). He was a great warrior, statesman, and builder. Under his rule:\r\n\r\nThe kingdom expanded to Ladakh and parts of China\r\n\r\nKharpocha Fort was strengthened and expanded\r\n\r\nTrade routes were secured\r\n\r\nArts and culture flourished\r\n\r\nHe is still remembered as a hero and is called the \"Lion of Baltistan.\"\r\n\r\nThe Great Game Era (19th Century)\r\n\r\nThe 19th century brought major changes. The British Empire, Russian Empire, and Chinese Empire were all trying to control Central Asia. This rivalry was called \"The Great Game.\"\r\n\r\nGilgit Baltistan became a strategic location because it sat at the crossroads of three empires.\r\n\r\nKey Events:\r\n\r\n1840s – The Dogra army from Kashmir, under Maharaja Gulab Singh, attacked and conquered Skardu and Ladakh\r\n\r\n1860s – Gilgit came under Dogra rule\r\n\r\n1889 – The British established the Gilgit Agency to keep an eye on Russian expansion\r\n\r\n1935 – The British took direct control of Gilgit on a 60-year lease\r\n\r\nThe Liberation of Gilgit Baltistan (1947)\r\n\r\nOne of the most heroic chapters in the history of Gilgit Baltistan is the Liberation of 1947.\r\n\r\nWhen British India was divided into Pakistan and India in August 1947, the princely state of Kashmir, including Gilgit Baltistan, was ruled by Maharaja Hari Singh, a Hindu Dogra ruler. The people of Gilgit Baltistan were mostly Muslim and wanted to join Pakistan.\r\n\r\nThe Brave Uprising:\r\n\r\nOn November 1, 1947, the people of Gilgit Baltistan, led by Major William Brown (a British officer) and local freedom fighters, rose against the Dogra forces. The Gilgit Scouts played a crucial role.\r\n\r\nKey Leaders:\r\n\r\nMirza Hassan Khan – Local leader and freedom fighter\r\n\r\nColonel Aslam Khan – Sent by the Government of Pakistan\r\n\r\nRaja Shah Rais Khan – Leader from Hunza\r\n\r\nSubedar Major Babar Khan – Gilgit Scout hero\r\n\r\nWithin a week, the Dogra forces were defeated. The Dogra governor, Brigadier Ghansara Singh, was captured and later killed. The flag of Pakistan was raised in Gilgit on November 16, 1947.\r\n\r\nThis was the first liberation of any part of Kashmir from Dogra rule. The people of Gilgit Baltistan had freed themselves and declared their allegiance to Pakistan.\r\n\r\n???????? Gilgit Baltistan Today\r\n\r\nAfter 1947, Gilgit Baltistan remained under Pakistani administration but with a special status.\r\n\r\nImportant Milestones:\r\n\r\n1970 – Gilgit Baltistan was given the status of a \"Federally Administered Northern Areas\" (FANA)\r\n\r\n1999 – The Karakoram University was established in Gilgit\r\n\r\n2009 – The Gilgit-Baltistan Empowerment and Self-Governance Order was issued, giving more rights to the people\r\n\r\n2019 – Gilgit Baltistan was promised a provincial status (still pending)\r\n\r\n2020 – The first ever Gilgit Baltistan Chief Minister election was held\r\n\r\nCultural Heritage\r\n\r\nThe history of Gilgit Baltistan is not just in books. It lives in the culture, language, music, and traditions of the people.\r\n\r\nLanguages:\r\n\r\nShina – Spoken in Gilgit, Ghizer, and Diamer\r\n\r\nBalti – Spoken in Skardu, Shigar, and Kharmang (closely related to Tibetan)\r\n\r\nBurushaski – A unique language spoken only in Hunza, Nagar, and Yasin (not related to any other language in the world!)\r\n\r\nWakhi – Spoken in Gojal and the upper Hunza valley\r\n\r\nKhowar – Spoken in Ghizer and Chitral border areas\r\n\r\nFestivals:\r\n\r\nNauroz – Persian New Year celebrated in March\r\n\r\nShandur Polo Festival – The world\'s highest polo ground\r\n\r\nJashn-e-Baharan – Spring festival celebrating the blooming of apricot and cherry trees\r\n\r\nGinani – Harvest festival in Baltistan\r\n\r\nMusic and Dance:\r\n\r\nDumhal – Traditional dance performed on special occasions\r\n\r\nSword dances – Showing the warrior spirit of the people\r\n\r\nRubab and Surnai – Traditional musical instruments\r\n\r\nFamous Historical Sites\r\n\r\nGilgit Baltistan is filled with historical places that tell the story of its rich past:\r\n\r\nKharpocha Fort (Skardu) – 700+ years old, witness to many battles\r\n\r\nAltit Fort (Hunza) – Over 900 years old, one of the oldest forts in the region\r\n\r\nBaltit Fort (Hunza) – 700 years old, former home of the Mirs of Hunza\r\n\r\nShigar Fort (Shigar) – Beautiful fort now turned into a heritage hotel\r\n\r\nRakaposhi Viewpoint – Ancient rock carvings and inscriptions\r\n\r\nKargah Buddha (Gilgit) – Giant carved Buddha statue from the 7th century\r\n\r\nDanyore Rock – Ancient petroglyphs along the Gilgit River\r\n\r\nThe Gilgit Manuscripts\r\n\r\nDiscovered in 1931, the Gilgit Manuscripts are among the oldest Buddhist texts in the world. They are written on birch bark and date back to the 5th to 6th centuries AD. These manuscripts are so important that they are kept in a special vault in the National Museum of Pakistan in Karachi.\r\n\r\nFamous People from Gilgit Baltistan\r\n\r\nGilgit Baltistan has produced many remarkable people:\r\n\r\nAli Sher Khan Anchan – Legendary ruler of Skardu\r\n\r\nMirza Hassan Khan – Freedom fighter of 1947\r\n\r\nRaja Sahib of Hunza – Longest-reigning king in the world (60+ years)\r\n\r\nMuhammad Ali Saif – First Pakistani to climb Nanga Parbat from the treacherous Rupal Face\r\n\r\nSamina Baig – First Pakistani woman to climb Mount Everest (from Hunza)\r\n\r\nMirza Ali Baig – Famous mountaineer and brother of Samina Baig\r\n\r\nGeneral Aslam Beg – Former Chief of Army Staff of Pakistan (originally from Yasin)\r\n\r\nWhy Gilgit Baltistan Matters\r\n\r\nGilgit Baltistan is not just beautiful. It is historically and strategically important:\r\n\r\nSilk Road Connection – Ancient trade route between China, Central Asia, and South Asia\r\n\r\nKarakoram Highway – The eighth wonder of the world, connecting Pakistan and China\r\n\r\nChina-Pakistan Economic Corridor (CPEC) – A modern-day Silk Road passing through Gilgit Baltistan\r\n\r\nWater Resources – The Indus River and its tributaries flow through the region, providing water to all of Pakistan\r\n\r\nTourism Potential – Home to K2, Nanga Parbat, Rakaposhi, and dozens of other 7,000+ meter peaks\r\n\r\nA Message from a Son of Gilgit Baltistan\r\n\r\nAs someone born and raised in this beautiful land, I feel proud of every bit of its history. The people of Gilgit Baltistan are brave, hospitable, and deeply connected to their roots. Despite living in harsh mountain conditions, they have preserved their culture, defended their land, and welcomed travelers from around the world for thousands of years.\r\n\r\nThe history of Gilgit Baltistan teaches us:\r\n\r\nCourage – The people never surrendered to oppression\r\n\r\nResilience – Surviving and thriving in one of the harshest environments on Earth\r\n\r\nHospitality – Welcoming travelers and traders for thousands of years\r\n\r\nUnity – Different kingdoms and communities living and working together\r\n\r\nFinal Thoughts\r\n\r\nThe history of Gilgit Baltistan is like its mountains – deep, majestic, and full of hidden treasures. From ancient Buddhist civilizations to Islamic kingdoms, from the Great Game to the Liberation of 1947, this region has seen it all.\r\n\r\nToday, Gilgit Baltistan stands as a proud part of Pakistan, preserving its unique identity while embracing the future. The young generation, including myself, is working to build a better tomorrow while never forgetting the sacrifices of our ancestors.\r\n\r\nIf you ever get a chance to visit Gilgit Baltistan, do not just look at the mountains. Listen to the stories. Talk to the elders. Visit the forts. Touch the ancient rock carvings. You will feel the history come alive.\r\n\r\nThe mountains have witnessed thousands of years of history. Now, it is our turn to write the next chapter.\r\n\r\nAqib Ali Ilyas\r\n(Proud son of Gilgit Baltistan)\r\nFauust, Islamabad', '', 1, 'Administrator', 'General', 3, '2026-06-07 13:37:49');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `email`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$VHKTTBv/kGQvmgGQKvtewOoyoC627xbZ20tq3wzYYc1WDT7XNH0pC', 'Administrator', 'admin@blog.com', 'admin', '2026-06-07 13:18:11'),
(2, 'john', '$2y$10$CHoqX3viC7JKAp3d.73w5.eVhJ/uH/OnLko46iyE8aoPmSgBgbW9i', 'John Doe', 'john@example.com', 'user', '2026-06-07 13:18:11'),
(3, 'zakir_1', '$2y$10$FykfJ9ny034qtwVhaLDpHO1fRAxbVsliyodpk5cRT4tEU51hVGiia', 'Zakir', 'zakir@gmail.com', 'user', '2026-06-08 18:31:55');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `author_id` (`author_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
