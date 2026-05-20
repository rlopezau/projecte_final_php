CREATE DATABASE IF NOT EXISTS torneig;
USE torneig;

-- EQUIPS
CREATE TABLE equips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    ciutat VARCHAR(100) NOT NULL,
    any_fundacio YEAR,
    colors VARCHAR(100)
);

-- JUGADORS
CREATE TABLE jugadors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    posicio VARCHAR(50),
    dorsal INT NOT NULL,
    data_naix DATE,
    id_equip INT,
    FOREIGN KEY (id_equip) REFERENCES equips(id)
);

-- PARTITS
CREATE TABLE partits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    data_partit DATE NOT NULL,
    id_equip_local INT,
    id_equip_visit INT,
    gols_local INT DEFAULT 0,
    gols_visitant INT DEFAULT 0,
    estat ENUM('programat','jugat','cancel·lat') DEFAULT 'programat',

    FOREIGN KEY (id_equip_local) REFERENCES equips(id),
    FOREIGN KEY (id_equip_visit) REFERENCES equips(id)
);