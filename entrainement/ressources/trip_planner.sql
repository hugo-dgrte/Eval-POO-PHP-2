CREATE DATABASE IF NOT EXISTS `database`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `database`;

-- Table des voyages
CREATE TABLE trips (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    budget INT NOT NULL COMMENT 'Budget estimé en euros',
    season ENUM(
        'printemps',
        'ete',
        'automne',
        'hiver'
    ) NOT NULL DEFAULT 'ete',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

-- Table des étapes
CREATE TABLE steps (
    id INT PRIMARY KEY AUTO_INCREMENT,
    trip_id INT NOT NULL,
    destination VARCHAR(120) NOT NULL,
    duration VARCHAR(50) NOT NULL,
    FOREIGN KEY (trip_id) REFERENCES trips (id) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

-- Données de test
INSERT INTO
    trips (
        title,
        description,
        budget,
        season
    )
VALUES (
        'Road trip en Islande',
        'Un itinéraire inoubliable le long de la Route 1 entre cascades majestueuses, plages de sable noir et sources chaudes naturelles. Idéal pour les amateurs de grands espaces et de paysages volcaniques.',
        1850,
        'ete'
    ),
    (
        'Découverte du Japon traditionnel',
        'Un voyage culturel mêlant temples anciens, quartiers historiques et gastronomie locale. Ce parcours traverse les incontournables de l\'archipel en profitant de la floraison des cerisiers.',
        2600,
        'printemps'
    ),
    (
        'Escapade en Andalousie',
        'Une immersion dans le sud de l\'Espagne à travers ses palais mauresques, ses villages blancs et ses places animées. Un climat doux et ensoleillé parfait pour visiter sans la foule estivale.',
        950,
        'automne'
    ),
    (
        'Séjour en Laponie finlandaise',
        'Une aventure hivernale au-delà du cercle polaire arctique : chasse aux aurores boréales, balades en raquettes dans les forêts enneigées et découverte de la culture sami.',
        2200,
        'hiver'
    );

INSERT INTO
    steps (trip_id, destination, duration)
VALUES
    (1, 'Reykjavík', '2 jours'),
    (1, 'Cercle d\'Or', '1 jour'),
    (1, 'Vík í Mýrdal', '2 jours'),
    (1, 'Lagune glaciaire de Jökulsárlón', '2 jours'),
    (2, 'Tokyo', '4 jours'),
    (2, 'Hakone & Mont Fuji', '2 jours'),
    (2, 'Kyoto', '4 jours'),
    (2, 'Osaka', '2 jours'),
    (3, 'Séville', '3 jours'),
    (3, 'Cordoue', '1 jour'),
    (3, 'Grenade', '2 jours'),
    (3, 'Ronda', '1 jour'),
    (4, 'Rovaniemi', '2 jours'),
    (4, 'Levi', '3 jours'),
    (4, 'Inari', '2 jours');
