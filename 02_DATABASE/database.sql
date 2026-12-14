-- =========================================================================
-- DATABASE: komikverse_db
-- Aplikasi: KOMIKVERSE (LibraryKu - Sistem Informasi Perpustakaan Komik)
-- Framework: CodeIgniter 4 | DBMS: MySQL / MariaDB
-- =========================================================================

CREATE DATABASE IF NOT EXISTS `komikverse_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `komikverse_db`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `detail_peminjaman`;
DROP TABLE IF EXISTS `peminjaman`;
DROP TABLE IF EXISTS `anggota`;
DROP TABLE IF EXISTS `komik`;
DROP TABLE IF EXISTS `genres`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Tabel users (Authentication & Role Authorization)
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','petugas','anggota') NOT NULL DEFAULT 'anggota',
  `status` ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabel genres (Kategori / Genre Komik)
CREATE TABLE `genres` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_genre` VARCHAR(60) NOT NULL,
  `slug` VARCHAR(80) NOT NULL,
  `deskripsi` TEXT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_genres_nama` (`nama_genre`),
  UNIQUE KEY `uq_genres_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabel komik (Koleksi Buku Komik)
CREATE TABLE `komik` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_komik` VARCHAR(20) NOT NULL,
  `judul` VARCHAR(150) NOT NULL,
  `penulis` VARCHAR(100) NOT NULL,
  `penerbit` VARCHAR(100) NOT NULL,
  `tahun_terbit` YEAR NOT NULL,
  `volume` VARCHAR(20) NOT NULL,
  `genre_id` INT UNSIGNED NOT NULL,
  `stok_total` INT NOT NULL DEFAULT 1,
  `stok_tersedia` INT NOT NULL DEFAULT 1,
  `rak_lokasi` VARCHAR(30) NOT NULL,
  `sinopsis` TEXT NULL,
  `cover` VARCHAR(255) NULL,
  `is_hot` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_komik_kode` (`kode_komik`),
  KEY `idx_komik_genre` (`genre_id`),
  CONSTRAINT `fk_komik_genre` FOREIGN KEY (`genre_id`) REFERENCES `genres` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabel anggota (Data Anggota Perpustakaan)
CREATE TABLE `anggota` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NULL,
  `kode_anggota` VARCHAR(20) NOT NULL,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  `no_hp` VARCHAR(20) NOT NULL,
  `alamat` TEXT NOT NULL,
  `tanggal_daftar` DATE NOT NULL,
  `status` ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_anggota_kode` (`kode_anggota`),
  UNIQUE KEY `uq_anggota_email` (`email`),
  KEY `idx_anggota_user` (`user_id`),
  CONSTRAINT `fk_anggota_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Tabel peminjaman (Header Transaksi Peminjaman & Pengembalian)
CREATE TABLE `peminjaman` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_pinjam` VARCHAR(25) NOT NULL,
  `anggota_id` INT UNSIGNED NOT NULL,
  `petugas_id` INT UNSIGNED NULL,
  `tanggal_pinjam` DATE NOT NULL,
  `tanggal_jatuh_tempo` DATE NOT NULL,
  `tanggal_kembali` DATE NULL,
  `status` ENUM('menunggu','dipinjam','dikembalikan','terlambat','ditolak') NOT NULL DEFAULT 'menunggu',
  `total_denda` INT NOT NULL DEFAULT 0,
  `catatan` TEXT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_peminjaman_kode` (`kode_pinjam`),
  KEY `idx_peminjaman_anggota` (`anggota_id`),
  KEY `idx_peminjaman_petugas` (`petugas_id`),
  CONSTRAINT `fk_peminjaman_anggota` FOREIGN KEY (`anggota_id`) REFERENCES `anggota` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_peminjaman_petugas` FOREIGN KEY (`petugas_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Tabel detail_peminjaman (Item Komik per Transaksi)
CREATE TABLE `detail_peminjaman` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `peminjaman_id` INT UNSIGNED NOT NULL,
  `komik_id` INT UNSIGNED NOT NULL,
  `jumlah` INT NOT NULL DEFAULT 1,
  `kondisi_kembali` ENUM('baik','rusak','hilang') NOT NULL DEFAULT 'baik',
  PRIMARY KEY (`id`),
  KEY `idx_detail_peminjaman` (`peminjaman_id`),
  KEY `idx_detail_komik` (`komik_id`),
  CONSTRAINT `fk_detail_peminjaman` FOREIGN KEY (`peminjaman_id`) REFERENCES `peminjaman` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_detail_komik` FOREIGN KEY (`komik_id`) REFERENCES `komik` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================================
-- DATA SAMPLE AWAL (Password semua akun demo: password123)
-- =========================================================================

INSERT INTO `users` (`id`, `nama`, `email`, `password_hash`, `role`, `status`) VALUES
(1, 'Admin Komikverse', 'admin@komikverse.id', '$2y$10$2Q/73didFjbN2JwZRjkq6uZzNYyuro1kmUHX3eodeW.ClOsefQ7uS', 'admin', 'aktif'),
(2, 'Petugas Perpustakaan', 'petugas@komikverse.id', '$2y$10$2Q/73didFjbN2JwZRjkq6uZzNYyuro1kmUHX3eodeW.ClOsefQ7uS', 'petugas', 'aktif'),
(3, 'Raka Pratama', 'raka@komikverse.id', '$2y$10$2Q/73didFjbN2JwZRjkq6uZzNYyuro1kmUHX3eodeW.ClOsefQ7uS', 'anggota', 'aktif');

INSERT INTO `genres` (`id`, `nama_genre`, `slug`, `deskripsi`) VALUES
(1, 'Mad Cave', 'mad-cave', 'Koleksi komik terbitan Mad Cave Studios dengan cerita sci-fi, horor, aksi, dan komedi.'),
(2, 'Image Comics', 'image-comics', 'Komik independen penuh kisah epik, konspirasi, dan sci-fi dari Image Comics.'),
(3, 'Dynamite', 'dynamite', 'Komik aksi, horor klasik, petualangan fantasi, dan sci-fi terbitan Dynamite Entertainment.'),
(4, 'Marvel Comics', 'marvel-comics', 'Semesta superhero dan petualangan aksi ikonik dari Marvel Comics.'),
(5, 'Dark Horse', 'dark-horse', 'Komik petualangan, cyberpunk, fantasi, dan adaptasi populer dari Dark Horse Comics.'),
(6, 'IDW', 'idw', 'Komik waralaba populer seperti Sonic, TMNT, Star Trek, Godzilla, dan thriller dari IDW Publishing.'),
(7, 'Valiant', 'valiant', 'Komik superhero dan sci-fi aksi dari Valiant Entertainment & Alien Books.'),
(8, 'Archie', 'archie', 'Koleksi komik klasik ringan, komedi, dan edisi digest dari Archie Comics.'),
(9, 'DC Comics', 'dc-comics', 'Komik superhero, aksi, dan kisah legendaris dari DC Comics.'),
(10, 'Lainnya', 'lainnya', 'Koleksi komik dari genre atau penerbit lainnya.');

INSERT INTO `komik` (`id`, `kode_komik`, `judul`, `penulis`, `penerbit`, `tahun_terbit`, `volume`, `genre_id`, `stok_total`, `stok_tersedia`, `rak_lokasi`, `sinopsis`, `cover`) VALUES
(1, 'KMK-001', 'The Omega Book', 'Tim Kreatif Mad Cave', 'Mad Cave Studios', 2026, '1 (Ongoing)', 1, 5, 4, 'MC-01', 'The Omega Book has the secrets of the universe in it. All of them. And the priest Brady Parsons has just inherited pages of it from his father. But now, everyone wants that knowledge, they''ll do anything to get it, and if the book falls into the wrong hands it will end the world. No, the universe. To stop that from happening, Brady enters a world of science and mystery he never imagined, he''ll see and do things that nobody has ever seen or done, and he''ll uncover the truth about the amazing things the Omega Book can do, its origins, and even about the father he''s hated his whole life.', 'the_omega_book.jpg'),
(2, 'KMK-002', 'Sunder', 'Pierre-Alexandre Comtois', 'Mad Cave Studios', 2026, '1 (Ongoing)', 1, 5, 4, 'MC-02', 'This is the story of Zeek, a goat-looking orphan living in a monastery within the far reaches of the galaxy. For reasons he was never told, he is restricted from ever going outside the perimeters of the Monastery. Taking care of the library, he reads and transcribes books filled with heroes and adventures, yet never gets to have any of his own. That is, until one day when a magical book appears in the library and attaches itself to him... Magic. Sci-fi. Adventure. Monsters. Welcome to the world of Sunder.', 'sunder.jpg'),
(3, 'KMK-003', 'Speed Racer', 'David Pepose & Davide Tinto', 'Mad Cave Studios', 2025, '1 (Ongoing)', 1, 5, 5, 'MC-03', 'An all-new interpretation of Tatsuo Yoshida''s classic manga/anime, MachGoGoGo, known to Western audiences as Speed Racer! Speed Racer lives for the thrill of the race, but on the underground circuit, the rules are anything goes. Dodging bullets, explosions, and dirty tricks, he''s got one goal: to prove he''s the best. But when a dangerous syndicate targets his family, Speed''s greatest challenge won''t be on the track... it''ll be on the streets. With the police closing in and a masked racer lurking in the shadows, Speed is about to learn that some races can''t be won with horsepower alone. Award-winning writer DAVID PEPOSE (Space Ghost, Captain Planet, Savage Avengers) and superstar artist DAVIDE TINTO (Ultraman: The Mystery of the Ultraseven, Star Wars: Bounty Hunters) co-pilot an action-packed reboot of the classic franchise. Start your engines!', 'speed_racer.jpg'),
(4, 'KMK-004', 'Satanic Panic', 'Tim Kreatif Mad Cave', 'Mad Cave Studios', 2026, '1 (Ongoing)', 1, 4, 3, 'MC-04', 'A sleepy 1980s town is stalked by a masked slasher at the height of the Satanic Panic, where every heavy metal record, Dungeons & Dragons campaign and teenage outsider is treated as evidence of devil worship. As fear spreads and bodies pile up, three local misfits become the prime suspects in a series of gruesome murders. Join D&D geeks and Ozzy enthusiasts Naz, Sal, and Terry as they race to clear their names, survive an increasingly blood-soaked town and unmask the real killer before paranoia claims more innocent lives. But in a community eager to blame the weird kids, proving their innocence may be deadlier than facing the murderer.', 'satanic_panic.jpg'),
(5, 'KMK-005', 'Deicidium', 'Evan Cagle & Tom Muller', 'Image Comics', 2026, '1 (Ongoing)', 2, 5, 5, 'IM-01', 'In a future rebuilt from the ashes of war, belief is no longer sacred-it''s monetized. Humanity has entered a hard-won age of stability, governed by an unholy alliance between global corporations and newly engineered religions. Worship fuels the economy. Faith is power. Salvation is a product. Welcome to the industry of belief. That fragile balance shatters when the old gods return. Ancient deities of fire, wind, jaguars, love, war, and mischief awaken inside ordinary people, transforming neighbors and strangers into living gods. To the powers that be, they aren''t miracles-they''re threats. The great faiths of the new world knew the old gods could one day return, and they planned for such an eventuality. 12 orphans were chosen, bestowed with gifts and taught to be faithless, loveless instruments without reward or remorse. The old gods have returned and the 12 will be unleashed.', 'deicidium.jpg'),
(6, 'KMK-006', 'Vampirella vs. Darkstalkers Special', 'UDON & Dynamite', 'Dynamite Entertainment', 2026, '1 (Complete)', 3, 4, 4, 'DY-01', 'UDON and Dynamite present the first-ever pairing of the videogame sensation Darkstalkers and the first lady of horror: Vampirella! Vampirella, daughter of Lilith and hunter of the night, is on the trail of a soul-sucking succubus whose habits defy those of earthbound fiends. At the same time, Morrigan, princess of the demon realm of the Makai, has been shirking her royal duties and sneaking away to Earth to indulge in the delicious dreams and souls of humans. The two women engage in a cat and mouse game across New York City, both aware of their own similarities as outsider monsters on Earth - all the while both of them are hunted by the notorious monster hunter, Baby Bonnie Hood.', 'vampierella_vs_darkstallkers.jpg'),
(7, 'KMK-007', 'Red Sonja: She-Devil with a Sword', 'Tim Kreatif Dynamite', 'Dynamite Entertainment', 2026, '1 (Ongoing)', 3, 5, 5, 'DY-02', 'Red Sonja must protect the last descendent of an ancient bloodline from a revolutionary movement determined to reshape all of Hyboria! Featuring the debut of the Cult of the Rising Sun and several new friends and foes of the She-Devil with a Sword! Be there!', 'red_sonja_shedevil_with_a_sword.jpg'),
(8, 'KMK-008', 'Black Panther / Namor: Doomed', 'Tim Kreatif Marvel', 'Marvel Comics', 2026, '1 (Ongoing)', 4, 5, 5, 'MV-01', 'BLACK PANTHER AND NAMOR TRAPPED IN HELL... WITH DOOM!!! Black Panther and Namor must investigate Hell when Wakanda and Atlantis are attacked by demons! But once there, these rival kings discover they aren''t alone, as they cross paths with the wandering soul of Doctor Doom!', 'black_panther_namor_doomed.jpg'),
(9, 'KMK-009', 'The X-Files', 'Tim Kreatif Dynamite', 'Dynamite Entertainment', 2026, '1 (Ongoing)', 3, 4, 4, 'DY-03', 'In this new #1 issue, when wild accounts of young people manifesting strange telekinetic powers begin popping up on social media, newly reinstated Special Agents Mulder and Scully are tasked with getting to the truth and debunking an urban legend before it can take hold. But they''re not the only ones looking - and when a shadowy group of neo-conspirators shows the same interest, we learn there might be more of these "gifted" people... and that the origin of their powers is extraterrestrial in nature. Now, shadowy actors within the government plot with powerful outside interests in a race to secure "alien" secrets related to biology, disease, and even everlasting life - leaving Mulder and Scully stuck between the unbelievable and the seemingly miraculous truth.', 'the_x_files.jpg'),
(10, 'KMK-010', 'The Ones II: The Other Ones', 'Brian Michael Bendis & Jacob Edgar', 'Dark Horse Comics', 2026, '1 (Ongoing)', 5, 4, 4, 'DH-01', 'There came a day, a day unlike any other, when all THE CHOSEN ONES from many different mythologies were ordered by a prophecy of the universe to band together and stand up and defeat the ACTUAL CHOSEN ONE. This was all news to the collective chosen ones because not only did they find out there were other chosen ones but that none of them were THE chosen one like they were told (unless this is what they were chosen for, which, spoilers: they were.) Anyway, that first story has been told and told so well that THE ONES ARE BACK for an all-new challenge and a brand-new prophecy to fulfill. In fact, this new first issue is PACKED with the next dozen adventures of the ONES at least! The Ones are back to take on and hold on to something, yes, THE OTHER ONES. Seems there are a few other people on earth who thought or were told THEY were The Ones. And they are not thrilled. This explosive new comedy adventure by THE ONES is by original creators Peabody and Eisner award-winning creator of Ultimate Spider-man, POWERS and Jessica Jones Brian Michael Bendis and cartooning sensation of Batman and The Rocketeer Jacob Edgar.', 'the_ones_ii_the_other_ones.jpg'),
(11, 'KMK-011', 'Star-Crossed', 'Mark Millar & Corrado Mastantuono', 'Dark Horse Comics', 2026, '1 (Ongoing)', 5, 5, 5, 'DH-02', 'The two greatest thieves in the universe have a price on their head and every single bounty hunter alive is out to collect it. Thena Khole and Cody Blue have been living the high life since they robbed the richest woman in the universe, but they put a price on their heads when they did so, and the galaxy''s greatest bounty hunter is now after them for the biggest payday of his career.', 'star_crossed.jpg'),
(12, 'KMK-012', 'Dungeons and Dragons: The Fallbacks', 'Tim Kreatif Dark Horse', 'Dark Horse Comics', 2025, '1 (Ongoing)', 5, 5, 5, 'DH-03', 'In a time of fickle gods and feckless governors, the world yearns for heroes! What it gets are the Fallbacks - a party of daring, dubious, and dysfunctional adventurers who arrive in the city of Loudwater in search of gold and glory. But an encounter with kobold thieves puts the Fallbacks in the crosshairs of a rival team of deeply annoying local heroes. Will the Fallbacks pull off a heist for the ages? Or will they sacrifice it all to put these "heroes" in their place?', 'dungeon_and_dragons_the_fallbacks.jpg'),
(13, 'KMK-013', 'Cyberpunk 2077: Jayk''s Case', 'Tim Kreatif Dark Horse', 'Dark Horse Comics', 2026, '1 (Ongoing)', 5, 5, 5, 'DH-04', 'A private investigator is hired to find the killer of a high-ranking executive, but the objective isn''t for justice - it''s for an escape. Embroiled in a network of Militech agents, he''ll need to find the killer before they do, but what truth are they trying to silence? And with ties to one of Night City''s most dangerous gangs, the death of one corpo may be just the beginning.', 'cyberpunk_2077.jpg'),
(14, 'KMK-014', 'ThunderCats: Lynxana', 'Tim Kreatif Dynamite', 'Dynamite Entertainment', 2026, '1 (Complete)', 3, 4, 4, 'DY-04', 'ThunderCats: Lynxana (2026)', 'thundercats_lynxana.jpg'),
(15, 'KMK-015', 'You''ll Never Leave This Place Alive', 'Jackson Lanzing & Collin Kelly', 'IDW Publishing', 2026, '1 (Ongoing)', 6, 4, 4, 'ID-01', 'Five friends. Four houses. One perfect life. Phoebe Joplin has never questioned the world her parents built: a secluded community where she and her friends were raised to be smarter, stronger, and better than anyone else. No distractions. No dangers. No secrets. Until the night of their graduation. When one of them dies under impossible circumstances, Phee starts to pull at the edges of her perfect life - and finds something far more terrifying than she ever imagined. Because this place isn''t a sanctuary. It''s a cage. And no one who discovers the truth ever leaves it alive.', 'youll_never_leave_this_place_alive.jpg'),
(16, 'KMK-016', 'X-O Manowar: Black, White & Gold', 'Tim Kreatif Valiant', 'Valiant / Alien Books', 2026, '1 (Ongoing)', 7, 4, 4, 'VL-01', 'FOUR STORIES. ONE VISION FOR AN EXPLOSIVE NEW MINI-SERIES ALL BLACK, WHITE & GOLD! Aric of Dacia, a Visigoth warrior with a code of honor, is abducted by aliens and returns to Earth with the Shanhara armor, the most powerful weapon in the universe! But Aric finds that the Earth he''d returned to is very different from the one he left, as over 2,000 years have passed him by!', 'x_o_manowar-black-white-gold.jpg'),
(17, 'KMK-017', 'Weekly World News', 'Kristensen & Judd', 'Mad Cave Studios', 2026, '1 (Ongoing)', 1, 4, 4, 'MC-05', 'HELL TOUPEE A workplace comedy that blends X-Files intrigue with the irreverance of It''s Always Sunny in Philadelphia. The son of one of the most respected journalists in history joins the misfits at the notorious tabloid famous for headlines like "Elvis-is-Alive!," "Bigfoot Sex Slave!," and "Florida Mafia Hires Vampire to Kill O.J.!" In this issue: a conspiracy so deep it may have cracked the ceiling of Hell!', 'weekly_world_news.jpg'),
(18, 'KMK-018', 'The Last Starfighter', 'Tim Kreatif Mad Cave', 'Mad Cave Studios', 2026, '1 (Ongoing)', 1, 5, 5, 'MC-06', 'Small-town teenager Alex Rogan has already saved multiple worlds. But that was only the beginning of his story. Forty years after the cult-classic movie that pioneered CGI and inspired generations of fans, an all-new story picks up from the end credits and takes off for the stars! Now the leader... and sole member... of the Star League, Alex must rebuild the galaxy''s only defense force against Xur and the Ko-Dan Armada. Introducing a new cast of Starfighters alongside fan-favorite faces and new killers and cutthroats in the shadowy employ of the Ko-Dan - The Last Starfighter #1 launches a sci-fi legacy to new heights!', 'the_last_starfighter.jpg'),
(19, 'KMK-019', 'Terrorbytes', 'Mark Russell', 'Mad Cave Studios', 2025, '1 (Ongoing)', 1, 5, 5, 'MC-07', 'In an age where technology intertwines seamlessly with our everyday lives, TERRORBYTES delves deeper into the shadows of our digital existence, exploring the uncharted territories of human consciousness shaped by technological evolution. This new series pushes the boundaries of speculative fiction, presenting stories that challenge the very essence of identity, morality, and reality in a hyper-connected world. In the first issue, a headset that lets users relive their greatest memories at the moment of their death extracts a brutal price.', 'terrorbytes.jpg'),
(20, 'KMK-020', 'Teenage Mutant Ninja Turtles: Holiday Special', 'Tim Kreatif IDW', 'IDW Publishing', 2026, '1 (Complete)', 6, 4, 4, 'ID-02', 'Following the events of "The City That Never Dies," winter has arrived, the holidays are rapidly approaching, and the characters of the TMNT Universe have wounds that need to heal. Tang Shen, inspired by Michelangelo''s love of the holiday season, decides it''s time for the Hamato Clan, their allies, and even some of their enemies to come together to share one holiday meal. But will bad blood within the group allow them to break bread together? And are there external forces waiting outside the meal to break the group''s bones? It''s a holiday story only the Teenage Mutant Ninja Turtles could be a part of!', 'teenage_mutant_ninja_turtles_holiday_special.jpg'),
(21, 'KMK-021', 'The Power Fantasy', 'Kieron Gillen & Caspar Wijngaard', 'Image Comics', 2024, '1 (Ongoing)', 2, 5, 5, 'IM-02', '"Superpowered." You have certain preconceptions. They''re incorrect. Here, that word has a specific technical definition. Namely, "any individual with the destructive capacity of the nuclear arsenal of the USA." There are six such people on Earth. The planet''s survival relies on them never coming into conflict. Come dance to the ticking of the doomsday clock with KIERON GILLEN (THE WICKED + THE DIVINE, DIE) and CASPAR WIJNGAARD (HOME SICK PILOTS, ALL AGAINST ALL). The eternal fight against fighting starts now.', 'the_power_fantasy.jpg'),
(22, 'KMK-022', 'Starship Godzilla: Invasion', 'Tim Kreatif IDW', 'IDW Publishing', 2026, '1 (Ongoing)', 6, 5, 5, 'ID-03', 'Starship Godzilla receives a massive upgrade as a galactic invasion begins! The crew of Starship Godzilla may have won their first battle against the Xiliens, but in doing so they''ve started the war. As they reckon with their actions, they find themselves in need of upgrades for their ship... with bounty-seeking M Space Hunter Nebula Aliens hot on their trail. Meanwhile, the Xiliens put together the final pieces for their new cosmic kaiju weapon...', 'starship_godzilla_invasion.jpg'),
(23, 'KMK-023', 'Star Trek: Red Shirts - Ghost of the 21st Century', 'Tim Kreatif IDW', 'IDW Publishing', 2026, '1 (Ongoing)', 6, 5, 5, 'ID-04', 'On the Federation''s farthest frontier, red shirts don''t just die - they''re used. When conscripted security grunt Harry Deubert finds contraband hidden inside a fallen comrade''s body, he uncovers Section Null - a secret Starfleet directorate turning disposable red shirts into assets in a sprawling criminal conspiracy. Teaming with Lyna Taval, an Andorian officer with her own covert agenda, Deubert digs too deep... and becomes a target.', 'star_trek_red_shirts_gost_of_the_21_century.jpg'),
(24, 'KMK-024', 'Sonic The Hedgehog', 'Tim Kreatif IDW', 'IDW Publishing', 2018, '1 (Ongoing)', 6, 6, 6, 'ID-05', 'SONIC''S RACING INTO A NEW ADVENTURE! After defeating the evil Dr. Eggman''s latest plot, Sonic is racing around the world to shut down the robotic Badnik forces that are still attacking villages. But it''s a big job for one hedgehog-even Sonic! Fortunately, he''ll have some help from his best friend: Tails!', 'sonic_the_hedgehog_2018.jpg'),
(25, 'KMK-025', 'Junk Punch', 'Paul Tobin & Carlos Olivares', 'Mad Cave Studios', 2026, '1 (Ongoing)', 1, 4, 4, 'MC-08', 'In a near-future world, peculiar new compulsions have arisen to afflict individuals in bizarre ways, such as a need to paint all pigeons pink or the unfortunate craving to tell the truth on dating apps. One such individual is Clara Castanelle, aka Junk Punch, who "suffers" an addiction to punching people square in their junk! From Eisner-winning author Paul Tobin and Probably Even More Talented Artist Carlos Olivares comes the story of one woman''s quest to solve a bizarre series of thefts, such as kisses stolen from willing and waiting lips! JUNK PUNCH! It''s entertainment with IMPACT!', 'junk_puch.jpg'),
(26, 'KMK-026', 'Filthy Lambs', 'Paul Allor & Evenhuis', 'Mad Cave Studios', 2026, '1 (Ongoing)', 1, 4, 4, 'MC-09', 'In the basement of Grimaldi Manor, the family patriarch says a prayer and stabs himself in the throat. Blood falls. The demon watches. A woman tries to scream. Upstairs, three generations of the Grimaldi family and a snapping turtle fill the house with unfulfilled promise and joyful childhood shrieks. These are tremendous, terrible times for the lineage! The Grimaldis hold a contract with Their Lord Below for ten more years of prodigious wealth and glory. But old contracts can sour. Monsters can misbehave. And a filthy little lamb can still have teeth.', 'filthy_lambs.jpg'),
(27, 'KMK-027', 'Archie Comics Digest', 'Tim Kreatif Archie', 'Archie Comics', 2025, '1 (Ongoing)', 8, 5, 5, 'AR-01', 'After 50+ years of Archie Digests, our beloved archival collection is getting a new look, and what better time for this treat than Halloween?! Based on the success of our hugely popular Puzzle Book and Word Search series, Archie Comics Digest is back in a big way with the classic stories, puzzles, fashion pages, and pin-ups you know and love, all loaded with Halloween fun!', 'archie_comics_digest.jpg'),
(28, 'KMK-028', 'Wade Wilson: Deadpool', 'Tim Kreatif Marvel', 'Marvel Comics', 2026, '1 (Ongoing)', 4, 6, 6, 'MV-02', 'DANGEROUS. UNHINGED. DEADLY. DEADPOOL is a man on the brink, and that means the jobs are deadlier, the stakes are higher, and the humor is darker than ever before. But WADE WILSON isn''t laughing. A dark memory haunts Deadpool, as a mysterious client leads him down a troubling path. This way lies redemption? No, something far worse. Wade can never be forgiven for what he''s done... the new ongoing series begins!', 'wade_wilson_deadpool.jpg'),
(29, 'KMK-029', 'Star Wars: The Book of Boba Fett', 'Tim Kreatif Marvel', 'Marvel Comics', 2026, '1 (Ongoing)', 4, 5, 5, 'MV-03', 'BOBA FETT HOLDS COURT AND FACES NEW CHALLENGES ON TATOOINE! After escaping from the Sarlacc Pit, Boba Fett has taken over Jabba the Hutt''s syndicate - but does he have what it takes to keep Tatooine in order?', 'star_wars_the_book_of_boba_feet.jpg'),
(30, 'KMK-030', 'Marvel Zombies: War Zone', 'Tim Kreatif Marvel', 'Marvel Comics', 2026, '1 (Ongoing)', 4, 5, 5, 'MV-04', 'ESCAPE THE HUNGER! A ZOMBIE outbreak has hit Manhattan and the whole city is rapidly overrun! As EARTH''S MIGHTIEST HEROES succumb to the virus, a barrier is hastily erected to protect the world but inside the barrier, a war zone has broken out as survivors fight for their lives against the ever-growing horde. However, one man isn''t looking for survival - he''s after answers as he carves a bloody swathe of his own through the ravaged city. And if any zombies get in his way? Well, the PUNISHER has plenty of lead that they can eat!', 'marvel_zombies_war_zone.jpg'),
(31, 'KMK-031', 'Gambit Gone', 'Steve Orlando', 'Marvel Comics', 2026, '1 (Ongoing)', 4, 5, 5, 'MV-05', 'FROM THE PAGES OF X-MEN OF APOCALYPSE! A saga spinning directly out of the shocking conclusion of X-MEN OF APOCALYPSE: OMEGA one which will demand more of the man called GAMBIT than ever before! In two intertwined tales, REMY LEBEAU will face his demons... and the demons of all mutantkind... in a story which will see the limits of the reformed Gambit pushed to their breaking point. What kind of man-what kind of husband-what kind of hero-will emerge?!', 'gambit_gone.jpg'),
(32, 'KMK-032', 'Fugitive X-Force', 'Tim Seeley & Áthila Fabbio', 'Marvel Comics', 2026, '1 (Ongoing)', 4, 4, 4, 'MV-06', 'FIRST, THEY WERE INGLORIOUS... NOW THEY''RE FUGITIVES! When X-Force discovers that their leader Cable''s mind had been compromised, a new leader arises! BOOM-BOOM takes over the team for the first time, but it couldn''t be under worse circumstances: X-Force has been framed for a horrific crime! As they run for their lives from, well, everyone, Domino searches for Cable, but she might not like what she finds! Marvel Art Atelier winner Áthila Fabbio joins legendary writer Tim Seeley for a pulse-pounding new chapter of X-FORCE!', 'fugitive_x_force.jpg'),
(33, 'KMK-033', 'Transformers', 'Tim Kreatif Image', 'Image Comics', 2023, '1 (Ongoing)', 2, 6, 6, 'IM-03', 'Optimus Prime was supposed to have led the Autobots to victory. Instead, the fate of Cybertron is unknown, and his allies have crash-landed far from home, alongside their enemies-the Decepticons. As these titanic forces renew their war on Earth, one thing is immediately clear: the planet will never be the same. New alliances are struck. Battle lines are redrawn. And humanity''s only hope of survival is Optimus Prime. Discover THE TRANSFORMERS like you''ve never seen them before!', 'transformers.jpg'),
(34, 'KMK-034', 'The Princess Murders', 'Tony Fleecs & Tim Seeley', 'Image Comics', 2026, '1 (Ongoing)', 2, 4, 4, 'IM-04', 'Lovely Princess Lottie and her wicked stepsister Edwige have arrived in the Kingdom of Sardinia, where princesses from across the globe have gathered to compete for the hand of the handsome Prince Carlo. But fairy tales have a way of turning... grim. There''s a black-gloved killer stalking the castle halls and no one is safe. Now, our princesses will fight to survive royal politics, and backstabbing, both literal and figurative. The question is no longer Who will win the prince? It''s Who will die first? and Will there be musical numbers?', 'the_princess_murders.jpg'),
(35, 'KMK-035', 'G.I. Joe: A Real American Hero', 'Larry Hama', 'Image Comics', 2011, '1 (Ongoing)', 2, 5, 5, 'IM-05', 'Picking up from where the ORIGINAL G.I. JOE: A REAL AMERICAN HERO comic book ended, Real American Hero is a core fan''s dream come true! Larry Hama continues his classic G.I. JOE run right here, and RELAUNCHES THE ORIGINAL SERIES!', 'gi_joe_a_real_american_hero.jpg'),
(36, 'KMK-036', 'Exquisite Corpses: Lone Gunman', 'Tim Kreatif Image', 'Image Comics', 2026, '1 (Ongoing)', 2, 4, 4, 'IM-06', 'In this can''t-miss follow-up to the first EXQUISITE CORPSES series, Laura and her fellow survivors, Xavi and Jason, have attempted to carve out an existence with her winnings, far away from the evil machinations of the 13 Families. But, two years after the unfathomable events unleashed in their hometown and Laura''s game-winning performance as the Last Gunman, all that they did to survive still haunts them. Now, the legacy of the golden mask refuses to stay silent... and their lives are in danger once again.', 'exquisite_corpse_lone_gunman.jpg'),
(37, 'KMK-037', 'The Department of Truth', 'James Tynion IV & Martin Simmonds', 'Image Comics', 2020, '1 (Ongoing)', 2, 5, 5, 'IM-07', 'Cole Turner has studied conspiracy theories all his life, but he isn''t prepared for what happens when he discovers that all of them are true, from the JFK assassination to flat Earth theory and reptilian shapeshifters. One organization has been covering them up for generations. What is the deep, dark secret behind the Department of Truth?', 'the_departement_of_thruth.jpg'),
(38, 'KMK-038', 'The Doom Patrol', 'Tim Kreatif DC', 'DC Comics', 2026, '1 (Ongoing)', 9, 5, 5, 'DC-01', 'The Doom Patrol is broke. Adopting a heroes-for-hire business model to stave off financial and emotional ruin, the team finds itself responding to a simple case: a missing cat. But when this case proves to be far from simple, the world''s strangest heroes find themselves pulled into a truly out-of-this-world situation! And elsewhere, beyond the view of Robotman, Elasti-Girl, and Negative Man - and perhaps even beyond the veil of our reality - a ghost of the team''s past is preparing to cross into their world.', 'the_doom_patrol.jpg'),
(39, 'KMK-039', 'Hitman: It Was the Nineties Special', 'Garth Ennis & John McCrea', 'DC Comics', 2026, '1 (Complete)', 9, 4, 4, 'DC-02', 'GARTH ENNIS AND JOHN MCCREA RETURN TO HITMAN AFTER 25 YEARS! It''s a Christmas miracle! Garth Ennis and John McCrea return to their quintessential DCU creation, Tommy Monaghan, and the world of Hitman after 25 years for two twisted tales of yuletide cheer, violence, irreverence, and... ninjas?! In the first story, we return to the DC Universe of the 1990s as Tommy is tasked with finding a star to place atop a tree but is targeted by all manner of killers, each of whom has a grudge and is looking to cash in on his head. And in the backup, Baytor mans the bar of a very familiar café and teams up with one of the World''s Finest heroes to save the day. Or does he?', 'hitman_it_was_the_nineties.jpg');

UPDATE `komik` SET `is_hot` = 1 WHERE `kode_komik` IN (
  'KMK-032', 'KMK-024', 'KMK-033', 'KMK-037', 'KMK-021', 'KMK-035',
  'KMK-028', 'KMK-003', 'KMK-038', 'KMK-019', 'KMK-030', 'KMK-008'
);

INSERT INTO `anggota` (`id`, `user_id`, `kode_anggota`, `nama_lengkap`, `email`, `no_hp`, `alamat`, `tanggal_daftar`, `status`) VALUES
(1, 3, 'AGT-2026-001', 'Raka Pratama', 'raka@komikverse.id', '081234567801', 'Jl. Merdeka No. 12, Surabaya', '2026-11-10', 'aktif'),
(2, NULL, 'AGT-2026-002', 'Nadia Putri', 'nadia@example.com', '081234567802', 'Jl. Diponegoro No. 45, Malang', '2026-11-15', 'aktif'),
(3, NULL, 'AGT-2026-003', 'Bima Santoso', 'bima@example.com', '081234567803', 'Jl. Sudirman No. 8, Sidoarjo', '2026-11-20', 'aktif'),
(4, NULL, 'AGT-2026-004', 'Siti Rahma', 'siti@example.com', '081234567804', 'Jl. Pahlawan No. 19, Gresik', '2026-11-25', 'aktif');

INSERT INTO `peminjaman` (`id`, `kode_pinjam`, `anggota_id`, `petugas_id`, `tanggal_pinjam`, `tanggal_jatuh_tempo`, `tanggal_kembali`, `status`, `total_denda`, `catatan`) VALUES
(1, 'PJM-2026-001', 1, 2, '2026-12-01', '2026-12-08', '2026-12-07', 'dikembalikan', 0, 'Kondisi komik sangat baik'),
(2, 'PJM-2026-002', 2, 2, '2026-12-10', '2026-12-17', NULL, 'dipinjam', 0, 'Pinjam mingguan'),
(3, 'PJM-2026-003', 3, 2, '2026-12-02', '2026-12-09', NULL, 'terlambat', 10000, 'Terlambat 5 hari'),
(4, 'PJM-2026-004', 4, 2, '2026-12-04', '2026-12-11', '2026-12-13', 'dikembalikan', 4000, 'Terlambat 2 hari, denda lunas');

INSERT INTO `detail_peminjaman` (`peminjaman_id`, `komik_id`, `jumlah`, `kondisi_kembali`) VALUES
(1, 3, 1, 'baik'),
(2, 1, 1, 'baik'),
(3, 2, 1, 'baik'),
(3, 4, 1, 'baik'),
(4, 5, 1, 'baik');
