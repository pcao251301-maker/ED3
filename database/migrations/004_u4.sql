CREATE TABLE IF NOT EXISTS character_profile (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 alias VARCHAR(100) NOT NULL,
 description TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS episode (
 id INT AUTO_INCREMENT PRIMARY KEY,
 season_id INT NOT NULL,
 name VARCHAR(150) NOT NULL,
 episode_number INT NOT NULL,
 synopsis TEXT NOT NULL,
 CONSTRAINT fk_episode_season FOREIGN KEY (season_id) REFERENCES season(id) ON DELETE CASCADE,
 CONSTRAINT uq_episode_season_number UNIQUE (season_id,episode_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS miraculous (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 kwami VARCHAR(100) NOT NULL,
 power VARCHAR(200) NOT NULL,
 description TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO character_profile(name,alias,description)
 SELECT 'Marinette Dupain-Cheng','Ladybug','Heroína de París y portadora del Miraculous de la mariquita.'
 WHERE NOT EXISTS (SELECT 1 FROM character_profile WHERE name='Marinette Dupain-Cheng');
INSERT INTO character_profile(name,alias,description)
 SELECT 'Adrien Agreste','Cat Noir','Compañero de Ladybug y portador del Miraculous del gato.'
 WHERE NOT EXISTS (SELECT 1 FROM character_profile WHERE name='Adrien Agreste');
INSERT INTO miraculous(name,kwami,power,description)
 SELECT 'Miraculous de la mariquita','Tikki','Creación','Pendientes utilizados por Ladybug.'
 WHERE NOT EXISTS (SELECT 1 FROM miraculous WHERE name='Miraculous de la mariquita');
INSERT INTO miraculous(name,kwami,power,description)
 SELECT 'Miraculous del gato','Plagg','Destrucción','Anillo utilizado por Cat Noir.'
 WHERE NOT EXISTS (SELECT 1 FROM miraculous WHERE name='Miraculous del gato');
INSERT INTO episode(season_id,name,episode_number,synopsis)
 SELECT s.id,'Orígenes: Ladybug y Cat Noir',1,'Marinette y Adrien comienzan su aventura como héroes.' FROM season s
 WHERE s.id=(SELECT MIN(id) FROM season) AND NOT EXISTS (SELECT 1 FROM episode e WHERE e.season_id=s.id AND e.episode_number=1);
