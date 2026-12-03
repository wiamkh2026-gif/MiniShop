CREATE DATABASE IF NOT EXISTS minishop
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE minishop;

DROP TABLE IF EXISTS lignes_commande;
DROP TABLE IF EXISTS commandes;
DROP TABLE IF EXISTS produits;
DROP TABLE IF EXISTS utilisateurs;

CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('client', 'admin') NOT NULL DEFAULT 'client',
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    slug VARCHAR(180) NOT NULL UNIQUE,
    description TEXT NOT NULL,
    prix DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    categorie VARCHAR(80) NOT NULL DEFAULT 'Informatique',
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    statut VARCHAR(40) NOT NULL DEFAULT 'Validée',
    date_commande DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_commandes_utilisateur
        FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE lignes_commande (
    id INT AUTO_INCREMENT PRIMARY KEY,
    commande_id INT NOT NULL,
    produit_id INT NULL,
    nom_produit VARCHAR(150) NOT NULL,
    prix_unitaire DECIMAL(10, 2) NOT NULL,
    quantite INT NOT NULL,
    sous_total DECIMAL(10, 2) NOT NULL,
    CONSTRAINT fk_lignes_commande
        FOREIGN KEY (commande_id) REFERENCES commandes(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_lignes_produit
        FOREIGN KEY (produit_id) REFERENCES produits(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES
('Administrateur MiniShop', 'admin@minishop.ma', '$2y$10$gJyuqNhbaYZG8ihZiwR3QugOUOEeh5cbtu2YhJPmDYldUcA07V2jW', 'admin'),
('Sara Bennani', 'sara@minishop.ma', '$2y$10$cnfC9cNfyuPmHGNIjkuzxOr72H76uEpOU6.ajRQYs3wvGXy1I2ZYy', 'client');


INSERT INTO produits (nom, slug, description, prix, stock, categorie) VALUES
(
    'Cle USB 64 Go',
    'cle-usb-64-go',
    'Cle USB 3.2 compacte avec boitier metallique resistant, ideale pour transferer rapidement documents, cours et sauvegardes au quotidien.',
    89.00,
    35,
    'Stockage'
),
(
    'Souris sans fil ergonomique',
    'souris-sans-fil-ergonomique',
    'Souris optique silencieuse avec capteur reglable jusqu''à 2400 DPI, prise en main confortable et recepteur USB discret.',
    149.00,
    22,
    'Périphériques'
),
(
    'Clavier mecanique compact',
    'clavier-mecanique-compact',
    'Clavier AZERTY filaire au format compact 87 touches avec interrupteurs lineaires reactifs et chassis robuste pour le développement.',
    420.00,
    14,
    'Peripheriques'
),
(
    'Disque SSD externe 500 Go',
    'disque-ssd-externe-500-go',
    'SSD portable USB-C offrant des debits eleves pour sauvegarder vos projets, machines virtuelles et fichiers volumineux en deplacement.',
    590.00,
    12,
    'Stockage'
),
(
    'Casque audio filaire avec micro',
    'casque-audio-filaire-avec-micro',
    'Casque stereo leger avec coussinets respirants et microphone antibruit rabattable, adapte aux visioconferences et cours en ligne.',
    260.00,
    18,
    'Audio'
),
(
    'Hub USB-C 6 en 1',
    'hub-usb-c-6-en-1',
    'Adaptateur multiprises en aluminium dote d''une sortie HDMI 4K, de trois ports USB 3.0, d''un lecteur de carte SD et d''un port d''alimentation.',
    230.00,
    25,
    'Connectique'
),
(
    'Ecran LED 24 pouces Full HD',
    'ecran-led-24-pouces-full-hd',
    'Moniteur IPS 24 pouces a bords fins avec resolution 1920x1080, filtre anti-lumiere bleue et entrees HDMI et DisplayPort.',
    1250.00,
    8,
    'Écrans'
),
(
    'Support ordinateur portable en aluminium',
    'support-ordinateur-portable-en-aluminium',
    'Support pliable et reglable en hauteur conçu pour ameliorer la posture devant l''ecran et favoriser la ventilation du PC portable.',
    175.00,
    20,
    'Accessoires'
),
(
    'Cable HDMI tresse 2 metres',
    'cable-hdmi-tresse-2-metres',
    'Cable HDMI haute vitesse avec gaine en nylon tresse et connecteurs plaques or pour relier un ordinateur a un moniteur ou un videoprojecteur.',
    65.00,
    40,
    'Connectique'
),
(
    'Webcam HD 1080p',
    'webcam-hd-1080p',
    'Camera USB Full HD avec correction automatique de la luminosite, double microphone integre et pince universelle pour ecran.',
    310.00,
    15,
    'Peripheriques'
);
