CREATE DATABASE IF NOT EXISTS `anime`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `anime`;

CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `Correo` VARCHAR(255) NOT NULL,
  `Usuario` VARCHAR(255) NOT NULL,
  `Clave` VARCHAR(255) NOT NULL,
  `Recordar` VARCHAR(255) DEFAULT NULL,
  `Vencimiento` DATETIME DEFAULT NULL,
  `foto_perfil` VARCHAR(255) DEFAULT 'default.png',
  `token_recuperacion` VARCHAR(100) DEFAULT NULL,
  `token_vencimiento` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_usuarios_usuario` (`Usuario`),
  UNIQUE KEY `uq_usuarios_correo` (`Correo`),
  KEY `idx_usuarios_recordar` (`Recordar`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `animes` (
  `id` INT UNSIGNED NOT NULL,
  `titulo` VARCHAR(255) NOT NULL,
  `titulo_ingles` VARCHAR(255) DEFAULT NULL,
  `tipo` ENUM('TV', 'Movie', 'OVA', 'ONA', 'Special', 'Music') DEFAULT NULL,
  `episodios` INT UNSIGNED NOT NULL DEFAULT 0,
  `estado` VARCHAR(50) DEFAULT NULL,
  `emision_inicio` DATE DEFAULT NULL,
  `sinopsis` TEXT DEFAULT NULL,
  `imagen_url` VARCHAR(255) DEFAULT NULL,
  `score` DECIMAL(4,2) DEFAULT NULL,
  `temporada_ano` INT UNSIGNED DEFAULT NULL,
  `temporada_nombre` ENUM('summer', 'winter', 'spring', 'fall') DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_animes_temporada` (`temporada_nombre`, `temporada_ano`),
  KEY `idx_animes_score` (`score`),
  KEY `idx_animes_estado` (`estado`),
  KEY `idx_animes_titulo` (`titulo`),
  KEY `idx_animes_titulo_ingles` (`titulo_ingles`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `generos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_generos_nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `estudios` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_estudios_nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `anime_generos` (
  `anime_id` INT UNSIGNED NOT NULL,
  `genero_id` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`anime_id`, `genero_id`),
  KEY `idx_anime_generos_genero` (`genero_id`),
  CONSTRAINT `fk_anime_generos_anime`
    FOREIGN KEY (`anime_id`) REFERENCES `animes` (`id`)
    ON DELETE CASCADE,
  CONSTRAINT `fk_anime_generos_genero`
    FOREIGN KEY (`genero_id`) REFERENCES `generos` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `anime_estudios` (
  `anime_id` INT UNSIGNED NOT NULL,
  `estudio_id` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`anime_id`, `estudio_id`),
  KEY `idx_anime_estudios_estudio` (`estudio_id`),
  CONSTRAINT `fk_anime_estudios_anime`
    FOREIGN KEY (`anime_id`) REFERENCES `animes` (`id`)
    ON DELETE CASCADE,
  CONSTRAINT `fk_anime_estudios_estudio`
    FOREIGN KEY (`estudio_id`) REFERENCES `estudios` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `favoritos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_usuario` INT UNSIGNED NOT NULL,
  `id_anime` INT UNSIGNED NOT NULL,
  `fecha_agregado` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_favoritos_usuario_anime` (`id_usuario`, `id_anime`),
  KEY `idx_favoritos_anime` (`id_anime`),
  KEY `idx_favoritos_fecha` (`fecha_agregado`),
  CONSTRAINT `fk_favoritos_usuario`
    FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`)
    ON DELETE CASCADE,
  CONSTRAINT `fk_favoritos_anime`
    FOREIGN KEY (`id_anime`) REFERENCES `animes` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `listas_usuarios` (
  `id_usuario` INT UNSIGNED NOT NULL,
  `id_anime` INT UNSIGNED NOT NULL,
  `estado` ENUM('Plan para ver', 'Viendo', 'Visto', 'Pausado', 'Abandonado') NOT NULL DEFAULT 'Plan para ver',
  `progreso_episodios` INT UNSIGNED NOT NULL DEFAULT 0,
  `puntuacion_personal` INT UNSIGNED NOT NULL DEFAULT 0,
  `fecha_agregado` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_usuario`, `id_anime`),
  KEY `idx_listas_anime` (`id_anime`),
  KEY `idx_listas_estado` (`estado`),
  CONSTRAINT `fk_listas_usuario`
    FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`)
    ON DELETE CASCADE,
  CONSTRAINT `fk_listas_anime`
    FOREIGN KEY (`id_anime`) REFERENCES `animes` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Usuario demo para el login inicial.
-- Credenciales: demo / demo1234
INSERT INTO `usuarios` (`id`, `Correo`, `Usuario`, `Clave`, `foto_perfil`)
VALUES
  (1, 'demo@totalist.local', 'demo', 'demo1234', 'default.png'),
  (2, 'akari@totalist.local', 'akari', 'akari1234', 'default.png')
ON DUPLICATE KEY UPDATE
  `Correo` = VALUES(`Correo`),
  `Usuario` = VALUES(`Usuario`),
  `Clave` = VALUES(`Clave`),
  `foto_perfil` = VALUES(`foto_perfil`);

INSERT INTO `generos` (`nombre`)
VALUES
  ('Action'),
  ('Adventure'),
  ('Award Winning'),
  ('Comedy'),
  ('Drama'),
  ('Ecchi'),
  ('Fantasy'),
  ('Magical Sex Shift'),
  ('Martial Arts'),
  ('Mecha'),
  ('Pets'),
  ('Romance'),
  ('School'),
  ('Sci-Fi'),
  ('Seinen'),
  ('Shounen'),
  ('Slice of Life'),
  ('Space'),
  ('Supernatural')
ON DUPLICATE KEY UPDATE
  `nombre` = VALUES(`nombre`);

INSERT INTO `estudios` (`nombre`)
VALUES
  ('AIC'),
  ('CoMix Wave Films'),
  ('Gainax'),
  ('Kitty Film Mitaka Studio'),
  ('Studio Deen'),
  ('Telecom Animation Film')
ON DUPLICATE KEY UPDATE
  `nombre` = VALUES(`nombre`);

INSERT INTO `animes`
  (`id`, `titulo`, `titulo_ingles`, `tipo`, `episodios`, `estado`, `emision_inicio`, `sinopsis`, `imagen_url`, `score`, `temporada_ano`, `temporada_nombre`)
VALUES
  (1001, 'Tide-Line Blue: Kyoudai', NULL, 'Special', 1, 'Finalizado', '2006-04-26', 'DVD only 13th episode of the series.\n\nGould and Keel work together with the New United Nations and the crew of the last remaining space station "Freedom" (their father) to broadcast a powerful signal all over the world with the new world map for everyone to be available. The episode ends with both of them looking over the horizon, as we see Freedom station falling to earth''s orbit as a shooting star.', 'https://myanimelist.net/images/anime/3/21407l.jpg', 6.57, NULL, NULL),
  (1002, 'Top wo Nerae 2! Diebuster', 'Gunbuster 2', 'OVA', 6, 'Finalizado', '2004-10-03', 'Generations have passed since the war with the Space Monsters started, and none remain who know how it began, with even records of those times being scarce. It is a lost cause, but humanity still fights against them, relying on the "Topless": a group of elite space pilots with special powers that allow them to use the Buster Machines, the last hope against the Space Monsters.\n\nNono, a girl from a remote Martian town, has heard tales all her life of the legendary pilot "Nono-Riri," and wants nothing more than to leave her humble life behind and follow in the footsteps of her idol. Though she has no idea of the dangers that lie ahead, nothing will stop her from achieving her dream. While Nono is down on her luck, she chances upon the lonesome Topless pilot Lal''C Melk Mark, and decides to stake her entire future on following Lal''C, no matter the cost.\n\n[Written by MAL Rewrite]', 'https://myanimelist.net/images/anime/7/50475l.jpg', 7.60, NULL, NULL),
  (1003, 'Aa! Megami-sama! (TV) Specials', 'Ah! My Goddess Specials', 'Special', 3, 'Finalizado', '2005-04-01', 'Due to the recent events that happened on the last episodes of the season, the Goddess have some stability problems with their body systems. The always adult looking Urd becomes a little girl and has a fateful encounter with a boy, whereas little Skuld becomes an adult and wants to experiment adulthood together with Keiichi.', 'https://myanimelist.net/images/anime/2/17893l.jpg', 7.51, NULL, NULL),
  (1004, 'Kanojo to Kanojo no Neko', 'She and Her Cat: Their Standing Points', 'OVA', 1, 'Finalizado', '1999-01-01', 'It was on a rainy spring day that Chobi became a young woman''s pet cat. Though he immediately fell in love with the beautiful and kind person who took him in, he can never hope to fully understand the complex world of humans. Over the course of their first year living in the same apartment, Chobi and his new owner live in their own separate worlds, standing alone yet close together.\n\n[Written by MAL Rewrite]', 'https://myanimelist.net/images/anime/11/73498l.jpg', 7.24, NULL, NULL),
  (1005, 'Star Ocean EX', 'Star Ocean EX', 'TV', 26, 'Finalizado', '2001-04-03', 'Claude C. Kenni, a crewmember on the spaceship Calnus and son of the commander of the ship, is transported to Expel, a backwards planet with swords and magic. He teams up with Rena Lanford, who thinks he is the legendary Warrior of Light, and other characters to investigate the Sorcery Globe, a meteorite that has been causing problems all over the world.\n\n(Source: ANN)', 'https://myanimelist.net/images/anime/1515/94058l.jpg', 6.67, 2001, 'spring'),
  (1006, 'Tenchi Muyou! in Love', 'Tenchi Muyo! In Love', 'Movie', 1, 'Finalizado', '1996-04-20', 'In a dark corner of the universe, intergalactic criminal Kain breaks out of prison and destroys the Galaxy Police Headquarters. Basking in the afterglow of the terror and destruction he has caused, Kain sets his sights toward a much bigger prize waiting on Earth.\n\nMeanwhile, Tenchi Masaki and his crew are watching some old home videos of his mother, Achika. As the film rolls, Achika slowly starts to vanish. While watching her fade away, Tenchi also begins to disappear. However, thanks to a device created by Washuu Hakubi, Tenchi is not gone for good.\n\nThe gang soon learns about Kain and deduce that he must have done something to Achika, which has resulted in time being altered. To save himself and maintain the future, Tenchi travels with the girls back in time to protect his mother from her fate.\n\n[Written by MAL Rewrite]', 'https://myanimelist.net/images/anime/1543/92823l.jpg', 7.46, NULL, NULL),
  (1007, 'Ranma ½ OVA', 'Ranma ½ OVA', 'OVA', 6, 'Finalizado', '1993-10-21', 'Ranma Saotome continues his search for a way to become a normal teenage boy again. He gets into many hilarious situations involving the many girls in his life. One of the biggest challenges is overcoming the proposals from others who have found a suitable bride for Ranma. But he has his own worries and must muster up the best of his wits and martial arts to keep his sanity. It''s not easy being desired by so many women (and men) and not breaking hearts of a few along the way. He just might be able to find it in his heart to confess to Akane or simply find another excuse that he can''t marry such a tomboy girl.\n\n(Source: ANN)', 'https://myanimelist.net/images/anime/12/63459l.jpg', 7.75, NULL, NULL)
ON DUPLICATE KEY UPDATE
  `titulo` = VALUES(`titulo`),
  `titulo_ingles` = VALUES(`titulo_ingles`),
  `tipo` = VALUES(`tipo`),
  `episodios` = VALUES(`episodios`),
  `estado` = VALUES(`estado`),
  `emision_inicio` = VALUES(`emision_inicio`),
  `sinopsis` = VALUES(`sinopsis`),
  `imagen_url` = VALUES(`imagen_url`),
  `score` = VALUES(`score`),
  `temporada_ano` = VALUES(`temporada_ano`),
  `temporada_nombre` = VALUES(`temporada_nombre`);

DELETE FROM `anime_generos`
WHERE `anime_id` IN (1001, 1002, 1003, 1004, 1005, 1006, 1007);

INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1001, `id` FROM `generos` WHERE `nombre` = 'Adventure';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1001, `id` FROM `generos` WHERE `nombre` = 'Drama';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1002, `id` FROM `generos` WHERE `nombre` = 'Award Winning';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1002, `id` FROM `generos` WHERE `nombre` = 'Comedy';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1002, `id` FROM `generos` WHERE `nombre` = 'Drama';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1002, `id` FROM `generos` WHERE `nombre` = 'Sci-Fi';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1002, `id` FROM `generos` WHERE `nombre` = 'Mecha';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1002, `id` FROM `generos` WHERE `nombre` = 'Space';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1003, `id` FROM `generos` WHERE `nombre` = 'Comedy';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1003, `id` FROM `generos` WHERE `nombre` = 'Romance';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1003, `id` FROM `generos` WHERE `nombre` = 'Supernatural';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1003, `id` FROM `generos` WHERE `nombre` = 'Seinen';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1004, `id` FROM `generos` WHERE `nombre` = 'Slice of Life';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1004, `id` FROM `generos` WHERE `nombre` = 'Pets';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1005, `id` FROM `generos` WHERE `nombre` = 'Adventure';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1005, `id` FROM `generos` WHERE `nombre` = 'Fantasy';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1005, `id` FROM `generos` WHERE `nombre` = 'Sci-Fi';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1005, `id` FROM `generos` WHERE `nombre` = 'Shounen';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1006, `id` FROM `generos` WHERE `nombre` = 'Action';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1006, `id` FROM `generos` WHERE `nombre` = 'Comedy';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1006, `id` FROM `generos` WHERE `nombre` = 'Romance';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1006, `id` FROM `generos` WHERE `nombre` = 'Sci-Fi';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1006, `id` FROM `generos` WHERE `nombre` = 'School';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1006, `id` FROM `generos` WHERE `nombre` = 'Space';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1007, `id` FROM `generos` WHERE `nombre` = 'Action';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1007, `id` FROM `generos` WHERE `nombre` = 'Comedy';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1007, `id` FROM `generos` WHERE `nombre` = 'Romance';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1007, `id` FROM `generos` WHERE `nombre` = 'Ecchi';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1007, `id` FROM `generos` WHERE `nombre` = 'Magical Sex Shift';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1007, `id` FROM `generos` WHERE `nombre` = 'Martial Arts';
INSERT IGNORE INTO `anime_generos` (`anime_id`, `genero_id`)
SELECT 1007, `id` FROM `generos` WHERE `nombre` = 'Shounen';

DELETE FROM `anime_estudios`
WHERE `anime_id` IN (1001, 1002, 1003, 1004, 1005, 1006, 1007);

INSERT IGNORE INTO `anime_estudios` (`anime_id`, `estudio_id`)
SELECT 1001, `id` FROM `estudios` WHERE `nombre` = 'Telecom Animation Film';
INSERT IGNORE INTO `anime_estudios` (`anime_id`, `estudio_id`)
SELECT 1002, `id` FROM `estudios` WHERE `nombre` = 'Gainax';
INSERT IGNORE INTO `anime_estudios` (`anime_id`, `estudio_id`)
SELECT 1003, `id` FROM `estudios` WHERE `nombre` = 'AIC';
INSERT IGNORE INTO `anime_estudios` (`anime_id`, `estudio_id`)
SELECT 1004, `id` FROM `estudios` WHERE `nombre` = 'CoMix Wave Films';
INSERT IGNORE INTO `anime_estudios` (`anime_id`, `estudio_id`)
SELECT 1005, `id` FROM `estudios` WHERE `nombre` = 'Studio Deen';
INSERT IGNORE INTO `anime_estudios` (`anime_id`, `estudio_id`)
SELECT 1006, `id` FROM `estudios` WHERE `nombre` = 'AIC';
INSERT IGNORE INTO `anime_estudios` (`anime_id`, `estudio_id`)
SELECT 1007, `id` FROM `estudios` WHERE `nombre` = 'Studio Deen';
INSERT IGNORE INTO `anime_estudios` (`anime_id`, `estudio_id`)
SELECT 1007, `id` FROM `estudios` WHERE `nombre` = 'Kitty Film Mitaka Studio';

INSERT INTO `favoritos` (`id`, `id_usuario`, `id_anime`, `fecha_agregado`)
VALUES
  (1, 1, 1001, '2026-04-18 19:00:00'),
  (2, 1, 1003, '2026-04-19 21:15:00'),
  (3, 2, 1002, '2026-04-17 18:30:00')
ON DUPLICATE KEY UPDATE
  `id_usuario` = VALUES(`id_usuario`),
  `id_anime` = VALUES(`id_anime`),
  `fecha_agregado` = VALUES(`fecha_agregado`);

INSERT INTO `listas_usuarios` (`id_usuario`, `id_anime`, `estado`, `progreso_episodios`, `puntuacion_personal`, `fecha_agregado`)
VALUES
  (1, 1002, 'Viendo', 7, 8, '2026-04-18 20:00:00'),
  (1, 1004, 'Plan para ver', 0, 0, '2026-04-19 10:00:00'),
  (1, 1005, 'Visto', 1, 7, '2026-04-12 22:00:00'),
  (2, 1007, 'Viendo', 4, 8, '2026-04-19 11:00:00')
ON DUPLICATE KEY UPDATE
  `estado` = VALUES(`estado`),
  `progreso_episodios` = VALUES(`progreso_episodios`),
  `puntuacion_personal` = VALUES(`puntuacion_personal`),
  `fecha_agregado` = VALUES(`fecha_agregado`);
