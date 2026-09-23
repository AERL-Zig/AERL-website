/*====================================================
    BASE DE DONNEES AERL
    Version : 3.1 - Finale
=====================================================*/

DROP DATABASE IF EXISTS aerl_db;

CREATE DATABASE aerl_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE aerl_db;

/*====================================================
    TABLE : ROLES
=====================================================*/

CREATE TABLE roles(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE,
    description TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP
);

/*====================================================
    TABLE : UTILISATEURS
=====================================================*/

CREATE TABLE utilisateurs(

    id INT AUTO_INCREMENT PRIMARY KEY,

    role_id INT NOT NULL,

    nom VARCHAR(100) NOT NULL,

    prenom VARCHAR(100) NOT NULL,

    email VARCHAR(150) NOT NULL UNIQUE,

    mot_de_passe VARCHAR(255) NOT NULL,

    telephone VARCHAR(30),

    photo VARCHAR(255),

    actif BOOLEAN DEFAULT TRUE,

    dernier_login DATETIME NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_role
        FOREIGN KEY(role_id)
        REFERENCES roles(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

/*====================================================
    TABLE : JOURNAL DES ACTIVITES
=====================================================*/

CREATE TABLE journal_activites(

    id INT AUTO_INCREMENT PRIMARY KEY,

    utilisateur_id INT,

    action VARCHAR(200) NOT NULL,

    table_concernee VARCHAR(100),

    description TEXT,

    adresse_ip VARCHAR(45),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_user_log
        FOREIGN KEY(utilisateur_id)
        REFERENCES utilisateurs(id)
        ON DELETE SET NULL
);

/*====================================================
    TABLE : PARAMETRES
=====================================================*/

CREATE TABLE parametres(

    id INT AUTO_INCREMENT PRIMARY KEY,

    nom_amicale VARCHAR(200) NOT NULL,

    slogan VARCHAR(255),

    logo VARCHAR(255),

    banniere VARCHAR(255),

    email VARCHAR(150),

    telephone VARCHAR(30),

    adresse TEXT,

    facebook VARCHAR(255),

    instagram VARCHAR(255),

    linkedin VARCHAR(255),

    youtube VARCHAR(255),

    whatsapp VARCHAR(255),

    couleur_principale VARCHAR(20) DEFAULT '#1e3a8a',

    couleur_secondaire VARCHAR(20) DEFAULT '#3b82f6',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP
);

/*====================================================
    TABLE : INFORMATIONS
=====================================================*/

CREATE TABLE informations(

    id INT AUTO_INCREMENT PRIMARY KEY,

    section VARCHAR(100) NOT NULL UNIQUE,

    contenu LONGTEXT NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP
);

/*====================================================
        INDEX
=====================================================*/

CREATE INDEX idx_nom
ON utilisateurs(nom);

/*====================================================
    TABLE : PRESIDENTS
=====================================================*/

CREATE TABLE presidents(

    id INT AUTO_INCREMENT PRIMARY KEY,

    nom VARCHAR(150) NOT NULL,

    photo VARCHAR(255),

    mandat_debut YEAR NOT NULL,

    mandat_fin YEAR,

    fondateur BOOLEAN DEFAULT FALSE,

    biographie TEXT,

    ordre INT DEFAULT 1,

    actif BOOLEAN DEFAULT TRUE,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP

);

/*====================================================
    TABLE : BUREAU EXECUTIF
=====================================================*/

CREATE TABLE bureau_executif(

    id INT AUTO_INCREMENT PRIMARY KEY,

    nom VARCHAR(150) NOT NULL,

    poste VARCHAR(100) NOT NULL,

    photo VARCHAR(255),

    telephone VARCHAR(30),

    email VARCHAR(150),

    ordre INT DEFAULT 1,

    actif BOOLEAN DEFAULT TRUE,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP

);

/*====================================================
    TABLE : COMMISSIONS
=====================================================*/

CREATE TABLE commissions(

    id INT AUTO_INCREMENT PRIMARY KEY,

    nom VARCHAR(120) NOT NULL UNIQUE,

    description TEXT,

    icone VARCHAR(100),

    couleur VARCHAR(20),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP

);

/*====================================================
    TABLE : MEMBRES COMMISSION
=====================================================*/

CREATE TABLE membres_commission(

    id INT AUTO_INCREMENT PRIMARY KEY,

    commission_id INT NOT NULL,

    nom VARCHAR(150) NOT NULL,

    fonction VARCHAR(120),

    photo VARCHAR(255),

    telephone VARCHAR(30),

    email VARCHAR(150),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_commission
        FOREIGN KEY (commission_id)
        REFERENCES commissions(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE

);

/*====================================================
    TABLE : MEMBRES
=====================================================*/

CREATE TABLE membres(

    id INT AUTO_INCREMENT PRIMARY KEY,

    matricule VARCHAR(30) UNIQUE,

    nom VARCHAR(120) NOT NULL,

    prenom VARCHAR(120) NOT NULL,

    sexe ENUM('Masculin','Feminin'),

    date_naissance DATE,

    telephone VARCHAR(30),

    email VARCHAR(150),

    departement VARCHAR(120),

    niveau VARCHAR(50),

    annee_universitaire VARCHAR(20),

    photo VARCHAR(255),

    statut ENUM('Actif','Inactif') DEFAULT 'Actif',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP

);

/*==========================
INDEX
===========================*/

CREATE INDEX idx_president_nom
ON presidents(nom);

CREATE INDEX idx_bureau_poste
ON bureau_executif(poste);

CREATE INDEX idx_membre_nom
ON membres(nom);

/*====================================================
    TABLE : CATEGORIES_EVENEMENTS
=====================================================*/

CREATE TABLE categories_evenements(

    id INT AUTO_INCREMENT PRIMARY KEY,

    nom VARCHAR(100) NOT NULL UNIQUE,

    description TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP

);

/*====================================================
    TABLE : EVENEMENTS
=====================================================*/

CREATE TABLE evenements(

    id INT AUTO_INCREMENT PRIMARY KEY,

    categorie_id INT NOT NULL,

    titre VARCHAR(200) NOT NULL,

    description LONGTEXT,

    date_evenement DATE NOT NULL,

    heure TIME,

    lieu VARCHAR(200),

    image_couverture VARCHAR(255),

    publie BOOLEAN DEFAULT TRUE,

    created_by INT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_categorie_evenement
        FOREIGN KEY(categorie_id)
        REFERENCES categories_evenements(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT fk_evenement_user
        FOREIGN KEY(created_by)
        REFERENCES utilisateurs(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE

);

/*====================================================
    TABLE : ALBUMS
=====================================================*/

CREATE TABLE albums(

    id INT AUTO_INCREMENT PRIMARY KEY,

    evenement_id INT NOT NULL,

    titre VARCHAR(200) NOT NULL,

    description TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_album_evenement
        FOREIGN KEY(evenement_id)
        REFERENCES evenements(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE

);

/*====================================================
    TABLE : GALERIE
=====================================================*/

CREATE TABLE galerie(

    id INT AUTO_INCREMENT PRIMARY KEY,

    album_id INT NOT NULL,

    photo VARCHAR(255) NOT NULL,

    description TEXT,

    ordre INT DEFAULT 1,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_galerie_album
        FOREIGN KEY(album_id)
        REFERENCES albums(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE

);

/*====================================================
    TABLE : CATEGORIES_DOCUMENTS
=====================================================*/

CREATE TABLE categories_documents(

    id INT AUTO_INCREMENT PRIMARY KEY,

    nom VARCHAR(100) UNIQUE NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP

);

/*====================================================
    TABLE : DOCUMENTS
=====================================================*/

CREATE TABLE documents(

    id INT AUTO_INCREMENT PRIMARY KEY,

    categorie_id INT NOT NULL,

    titre VARCHAR(250) NOT NULL,

    fichier VARCHAR(255) NOT NULL,

    description TEXT,

    telechargements INT DEFAULT 0,

    publie BOOLEAN DEFAULT TRUE,

    created_by INT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_document_categorie
        FOREIGN KEY(categorie_id)
        REFERENCES categories_documents(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT fk_document_user
        FOREIGN KEY(created_by)
        REFERENCES utilisateurs(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE

);

/*====================================================
                INDEX
=====================================================*/

CREATE INDEX idx_evenement_date
ON evenements(date_evenement);

CREATE INDEX idx_evenement_titre
ON evenements(titre);

CREATE INDEX idx_album
ON albums(evenement_id);

CREATE INDEX idx_galerie
ON galerie(album_id);

CREATE INDEX idx_document
ON documents(titre);

/*====================================================
    TABLE : PARTENAIRES
=====================================================*/

CREATE TABLE partenaires(

    id INT AUTO_INCREMENT PRIMARY KEY,

    nom VARCHAR(150) NOT NULL,

    logo VARCHAR(255),

    site_web VARCHAR(255),

    description TEXT,

    actif BOOLEAN DEFAULT TRUE,

    ordre INT DEFAULT 1,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP

);

/*====================================================
    TABLE : SPONSORS
=====================================================*/

CREATE TABLE sponsors(

    id INT AUTO_INCREMENT PRIMARY KEY,

    nom VARCHAR(150) NOT NULL,

    logo VARCHAR(255),

    telephone VARCHAR(30),

    email VARCHAR(150),

    site_web VARCHAR(255),

    description TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP

);

/*====================================================
    TABLE : MESSAGES
=====================================================*/

CREATE TABLE messages(

    id INT AUTO_INCREMENT PRIMARY KEY,

    nom VARCHAR(150) NOT NULL,

    email VARCHAR(150),

    telephone VARCHAR(30),

    sujet VARCHAR(200),

    message LONGTEXT NOT NULL,

    lu BOOLEAN DEFAULT FALSE,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);

/*====================================================
    TABLE : NEWSLETTER
=====================================================*/

CREATE TABLE newsletter(

    id INT AUTO_INCREMENT PRIMARY KEY,

    email VARCHAR(150) UNIQUE NOT NULL,

    actif BOOLEAN DEFAULT TRUE,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);

/*====================================================
    TABLE : COTISATIONS
=====================================================*/

CREATE TABLE cotisations(

    id INT AUTO_INCREMENT PRIMARY KEY,

    membre_id INT NOT NULL,

    annee YEAR NOT NULL,

    montant DECIMAL(10,2) NOT NULL,

    statut ENUM(
        'Non payée',
        'Partiellement payée',
        'Payée'
    ) DEFAULT 'Non payée',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT unique_cotisation_membre_annee
        UNIQUE (membre_id, annee),

    CONSTRAINT fk_cotisation_membre
        FOREIGN KEY(membre_id)
        REFERENCES membres(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE

);

/*====================================================
    TABLE : PAIEMENTS
=====================================================*/

CREATE TABLE paiements(

    id INT AUTO_INCREMENT PRIMARY KEY,

    cotisation_id INT NOT NULL,

    montant DECIMAL(10,2) NOT NULL,

    mode_paiement ENUM(
        'Espèces',
        'Wave',
        'Orange Money',
        'Free Money',
        'Virement bancaire'
    ) DEFAULT 'Espèces',

    reference VARCHAR(150),

    date_paiement DATETIME DEFAULT CURRENT_TIMESTAMP,

    created_by INT,

    CONSTRAINT fk_paiement_cotisation
        FOREIGN KEY(cotisation_id)
        REFERENCES cotisations(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_paiement_user
        FOREIGN KEY(created_by)
        REFERENCES utilisateurs(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE

);

/*====================================================
                INDEX
=====================================================*/

CREATE INDEX idx_partenaire_nom
ON partenaires(nom);

CREATE INDEX idx_message_email
ON messages(email);

CREATE INDEX idx_cotisation
ON cotisations(annee);

CREATE INDEX idx_paiement
ON paiements(date_paiement);

/*====================================================
        INDEX COMPLEMENTAIRES
=====================================================*/

CREATE INDEX idx_evenement_createur
ON evenements(created_by);

CREATE INDEX idx_document_createur
ON documents(created_by);

CREATE INDEX idx_bureau_actif_ordre
ON bureau_executif(actif, ordre);

CREATE INDEX idx_president_ordre
ON presidents(ordre);

CREATE INDEX idx_galerie_ordre
ON galerie(album_id, ordre);

CREATE INDEX idx_cotisation_membre
ON cotisations(membre_id);

/*====================================================
            INSERT ROLES
=====================================================*/

INSERT INTO roles(nom,description) VALUES
('Super Admin','Contrôle total du système'),
('Administrateur','Gestion complète du site'),
('Editeur','Ajout et modification du contenu'),
('Président','Consultation et gestion institutionnelle'),
('Communication','Gestion des actualités et événements');


/*====================================================
            INSERT COMMISSIONS
=====================================================*/

INSERT INTO commissions(nom,description,icone,couleur) VALUES
('Sociale',
'Organisation des activités sociales',
'fa-users',
'#3b82f6'),

('Pédagogique',
'Suivi académique des étudiants',
'fa-graduation-cap',
'#10b981'),

('Sportive',
'Organisation des activités sportives',
'fa-futbol',
'#f59e0b'),

('Organisation',
'Organisation des cérémonies et événements',
'fa-calendar-check',
'#ef4444');


/*====================================================
        CATEGORIES EVENEMENTS
=====================================================*/

INSERT INTO categories_evenements(nom,description) VALUES

('Accueil','Accueil des nouveaux étudiants'),

('Réunion','Réunion de bureau'),

('Culture','Manifestations culturelles'),

('Sport','Compétitions sportives'),

('Formation','Formation des étudiants'),

('Conférence','Conférences');


/*====================================================
        CATEGORIES DOCUMENTS
=====================================================*/

INSERT INTO categories_documents(nom) VALUES

('Statuts'),
('PV'),
('Rapport'),
('Compte rendu'),
('Règlement intérieur'),
('Autres');


/*====================================================
        PARAMETRES DU SITE
=====================================================*/

INSERT INTO parametres(

nom_amicale,

slogan,

email,

telephone,

adresse,

facebook,

instagram,

linkedin,

youtube,

whatsapp

)

VALUES(

'Amicale des Étudiants Ressortissants de Louga à Ziguinchor',

'Unis par nos origines, engagés pour notre avenir.',

'aerlziguinchor@gmail.com',

'+221 77 241 25 93',

'Université Assane Seck de Ziguinchor',

'https://AERL.com/',

'https://insta_aerl.com/',

'https://AERL/Z.com/',

'https://AERL/Z.com/',

'https://t.me/aerlzig'

);


/*====================================================
        INFORMATIONS DU SITE
=====================================================*/

INSERT INTO informations(section,contenu) VALUES

('Historique',
'L''historique de l''AERL sera complété depuis le panneau d''administration.'),

('Mission',
'Notre mission sera modifiable par les administrateurs.'),

('Vision',
'Notre vision sera modifiable depuis le tableau de bord.'),

('Présentation',
'Présentation officielle de l''AERL.'),

('Mot du Président',
'Message du président actuel.');

/*====================================================
                VUE : EVENEMENTS
=====================================================*/

CREATE VIEW vue_evenements AS
SELECT
    e.id,
    e.titre,
    e.date_evenement,
    e.heure,
    e.lieu,
    c.nom AS categorie,
    e.publie
FROM evenements e
JOIN categories_evenements c
ON e.categorie_id = c.id;


/*====================================================
        VUE : BUREAU EXECUTIF
=====================================================*/

CREATE VIEW vue_bureau AS
SELECT
    nom,
    poste,
    telephone,
    email
FROM bureau_executif
WHERE actif = TRUE
ORDER BY ordre;


/*====================================================
            VUE : PRESIDENTS
=====================================================*/

CREATE VIEW vue_presidents AS
SELECT
    nom,
    mandat_debut,
    mandat_fin,
    fondateur
FROM presidents
ORDER BY ordre;

/*====================================================
TRIGGER : AJOUT EVENEMENT
=====================================================*/

DELIMITER $$

CREATE TRIGGER trg_evenement_insert
AFTER INSERT
ON evenements
FOR EACH ROW
BEGIN

INSERT INTO journal_activites(

utilisateur_id,

action,

table_concernee,

description

)

VALUES(

NEW.created_by,

'INSERT',

'evenements',

CONCAT('Ajout de l''évènement : ',NEW.titre)

);

END$$

DELIMITER ;

DELIMITER $$

CREATE TRIGGER trg_document_insert
AFTER INSERT
ON documents
FOR EACH ROW
BEGIN

INSERT INTO journal_activites(

utilisateur_id,

action,

table_concernee,

description

)

VALUES(

NEW.created_by,

'INSERT',

'documents',

CONCAT('Ajout du document : ',NEW.titre)

);

END$$

DELIMITER ;

DELIMITER $$

CREATE PROCEDURE nombre_membres()

BEGIN

SELECT COUNT(*) AS total_membres

FROM membres;

END$$

DELIMITER ;

DELIMITER $$

CREATE PROCEDURE nombre_evenements()

BEGIN

SELECT COUNT(*) AS total_evenements

FROM evenements;

END$$

DELIMITER ;

DELIMITER $$

CREATE PROCEDURE nombre_documents()

BEGIN

SELECT COUNT(*) AS total_documents

FROM documents;

END$$

DELIMITER ;

DELIMITER $$

CREATE PROCEDURE derniers_messages()

BEGIN

SELECT *

FROM messages

ORDER BY created_at DESC

LIMIT 10;

END$$

DELIMITER ;

/*====================================================
    TABLE : PERMISSIONS
    Gestion fine des droits des utilisateurs
=====================================================*/

CREATE TABLE permissions(

    id INT AUTO_INCREMENT PRIMARY KEY,

    nom VARCHAR(100) NOT NULL UNIQUE,

    description VARCHAR(255),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP

);


/*====================================================
    TABLE : ROLE_PERMISSIONS
    Relation entre les rôles et leurs permissions
=====================================================*/

CREATE TABLE role_permissions(

    id INT AUTO_INCREMENT PRIMARY KEY,

    role_id INT NOT NULL,

    permission_id INT NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_role_permission_role
        FOREIGN KEY(role_id)
        REFERENCES roles(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_role_permission_permission
        FOREIGN KEY(permission_id)
        REFERENCES permissions(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT unique_role_permission
        UNIQUE(role_id, permission_id)

);


/*====================================================
    TABLE : SESSIONS
    Gestion des sessions des utilisateurs
=====================================================*/

CREATE TABLE sessions(

    id INT AUTO_INCREMENT PRIMARY KEY,

    utilisateur_id INT NOT NULL,

    token VARCHAR(255) NOT NULL UNIQUE,

    adresse_ip VARCHAR(45),

    user_agent TEXT,

    date_connexion DATETIME DEFAULT CURRENT_TIMESTAMP,

    date_expiration DATETIME NOT NULL,

    actif BOOLEAN DEFAULT TRUE,

    CONSTRAINT fk_session_user
        FOREIGN KEY(utilisateur_id)
        REFERENCES utilisateurs(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE

);


/*====================================================
    TABLE : NOTIFICATIONS
=====================================================*/

CREATE TABLE notifications(

    id INT AUTO_INCREMENT PRIMARY KEY,

    utilisateur_id INT,

    titre VARCHAR(200) NOT NULL,

    message TEXT NOT NULL,

    type ENUM(
        'information',
        'succes',
        'alerte',
        'erreur'
    ) DEFAULT 'information',

    lu BOOLEAN DEFAULT FALSE,

    lien VARCHAR(255),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_notification_user
        FOREIGN KEY(utilisateur_id)
        REFERENCES utilisateurs(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE

);


/*====================================================
    TABLE : LOGS_ERREURS
    Enregistrement des erreurs importantes
=====================================================*/

CREATE TABLE logs_erreurs(

    id INT AUTO_INCREMENT PRIMARY KEY,

    utilisateur_id INT NULL,

    message TEXT NOT NULL,

    fichier VARCHAR(255),

    ligne INT,

    adresse_ip VARCHAR(45),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_error_user
        FOREIGN KEY(utilisateur_id)
        REFERENCES utilisateurs(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE

);


/*====================================================
    TABLE : PARAMETRES_EMAIL
    Configuration future des emails
=====================================================*/

CREATE TABLE parametres_email(

    id INT AUTO_INCREMENT PRIMARY KEY,

    serveur_smtp VARCHAR(255),

    port_smtp INT DEFAULT 587,

    utilisateur_smtp VARCHAR(150),

    mot_de_passe_smtp VARCHAR(255),

    chiffrement ENUM(
        'TLS',
        'SSL',
        'Aucun'
    ) DEFAULT 'TLS',

    email_expediteur VARCHAR(150),

    nom_expediteur VARCHAR(150),

    actif BOOLEAN DEFAULT FALSE,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP

);


/*====================================================
                    INDEX
=====================================================*/

CREATE INDEX idx_session_user
ON sessions(utilisateur_id);

CREATE INDEX idx_session_expiration
ON sessions(date_expiration);

CREATE INDEX idx_notification_user
ON notifications(utilisateur_id);

CREATE INDEX idx_notification_lu
ON notifications(lu);

CREATE INDEX idx_error_date
ON logs_erreurs(created_at);

CREATE INDEX idx_error_user
ON logs_erreurs(utilisateur_id);
/*====================================================
        PERMISSIONS INITIALES
=====================================================*/

INSERT INTO permissions(nom, description) VALUES

('dashboard.consulter',
 'Accéder au tableau de bord'),

('membres.consulter',
 'Consulter les membres'),

('membres.ajouter',
 'Ajouter un membre'),

('membres.modifier',
 'Modifier un membre'),

('membres.supprimer',
 'Supprimer un membre'),

('evenements.consulter',
 'Consulter les événements'),

('evenements.ajouter',
 'Ajouter un événement'),

('evenements.modifier',
 'Modifier un événement'),

('evenements.supprimer',
 'Supprimer un événement'),

('galerie.gerer',
 'Gérer la galerie'),

('documents.gerer',
 'Gérer les documents'),

('presidents.gerer',
 'Gérer les présidents'),

('bureau.gerer',
 'Gérer le bureau exécutif'),

('commissions.gerer',
 'Gérer les commissions'),

('partenaires.gerer',
 'Gérer les partenaires'),

('messages.consulter',
 'Consulter les messages'),

('newsletter.gerer',
 'Gérer la newsletter'),

('utilisateurs.gerer',
 'Gérer les utilisateurs'),

('parametres.gerer',
 'Modifier les paramètres du site'),

('journal.consulter',
 'Consulter le journal des activités');
 /*====================================================
    PERMISSIONS DU SUPER ADMIN
=====================================================*/

INSERT INTO role_permissions(role_id, permission_id)

SELECT
    r.id,
    p.id

FROM roles r

CROSS JOIN permissions p

WHERE r.nom = 'Super Admin';