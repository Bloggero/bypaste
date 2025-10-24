CREATE TABLE `announcements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `status` int(1) NOT NULL COMMENT '0 = inactive 1 = active',
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
CREATE TABLE `options` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(25) NOT NULL,
  `content` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
CREATE TABLE `pages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` int(1) NOT NULL COMMENT '0 = inactive 1 = active',
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
CREATE TABLE `pastes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `status` int(11) NOT NULL COMMENT '1 = active 2 = expired 3 = removed',
  `title` varchar(255) NOT NULL,
  `slug` char(10) NOT NULL,
  `content` longtext NOT NULL,
  `commentary` text DEFAULT NULL,
  `bannerImg` text DEFAULT NULL,
  `bannerUrl` text DEFAULT NULL,
  `password` char(60) DEFAULT NULL,
  `expiration` text NOT NULL,
  `list` int(1) NOT NULL COMMENT '0 = private 1 = public',
  `captcha` int(1) NOT NULL COMMENT '0 = no 1 = yes',
  `shortener` int(1) NOT NULL COMMENT '0 = no 1 = yes',
  `report` int(1) NOT NULL,
  `views` int(11) NOT NULL,
  `ip` char(39) NOT NULL,
  `date` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2837 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
CREATE TABLE `reports` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `slug` char(10) NOT NULL,
  `type` varchar(100) DEFAULT NULL,
  `commentary` text DEFAULT NULL,
  `status` int(1) NOT NULL COMMENT '0 = unsolved 1 = solved',
  `ip` char(39) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=129 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(20) NOT NULL,
  `status` int(11) NOT NULL COMMENT '0 = un verified 1 = active 2 = inactive',
  `role` char(6) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` char(60) NOT NULL,
  `image` text NOT NULL,
  `token` text NOT NULL,
  `activation_key` varchar(255) DEFAULT NULL,
  `info_profile` text DEFAULT NULL,
  `settings_paste` text DEFAULT NULL,
  `settings_ads` text DEFAULT NULL,
  `shorteners` text DEFAULT NULL,
  `ip` char(39) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=365 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
