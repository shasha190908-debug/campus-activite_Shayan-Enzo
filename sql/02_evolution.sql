USE campus_activites;

DROP TABLE IF EXISTS inscription;
DROP TABLE IF EXISTS activite;
DROP TABLE IF EXISTS compte;
DROP TABLE IF EXISTS categorie;

CREATE TABLE categorie (
                           id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                           libelle VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE compte (
                        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                        nom VARCHAR(80) NOT NULL,
                        prenom VARCHAR(80) NOT NULL,
                        email VARCHAR(190) NOT NULL UNIQUE,
                        mot_de_passe VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE activite (
                          id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                          titre VARCHAR(120) NOT NULL,
                          description TEXT NOT NULL,
                          date_activite DATETIME NOT NULL,
                          lieu VARCHAR(120) NOT NULL,
                          capacite INT UNSIGNED NOT NULL,
                          etat VARCHAR(20) NOT NULL DEFAULT 'ouverte',
                          id_categorie INT UNSIGNED NULL,
                          id_organisateur INT UNSIGNED NULL,
                          FOREIGN KEY (id_categorie) REFERENCES categorie(id),
                          FOREIGN KEY (id_organisateur) REFERENCES compte(id)
) ENGINE=InnoDB;

CREATE TABLE inscription (
                             id_compte INT UNSIGNED NOT NULL,
                             id_activite INT UNSIGNED NOT NULL,
                             date_inscription DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                             PRIMARY KEY (id_compte, id_activite),
                             FOREIGN KEY (id_compte) REFERENCES compte(id),
                             FOREIGN KEY (id_activite) REFERENCES activite(id)
) ENGINE=InnoDB;

INSERT INTO categorie (id, libelle) VALUES
                                        (1, 'Atelier'),
                                        (2, 'Rencontre'),
                                        (3, 'Sport'),
                                        (4, 'Jeu');

INSERT INTO activite (id, titre, description, date_activite, lieu, capacite, id_categorie) VALUES
                                                                                               (1, 'Atelier réparation', 'Diagnostiquez une panne simple.', TIMESTAMP(CURRENT_DATE + INTERVAL 7 DAY, '14:00:00'), 'Salle B12', 12, 1),
                                                                                               (2, 'Découverte du jeu vidéo', 'Créez un niveau jouable en équipe.', TIMESTAMP(CURRENT_DATE + INTERVAL 10 DAY, '16:30:00'), 'Salle informatique', 16, 4),
                                                                                               (3, 'Rencontre avec des anciens', 'Échangez sur les métiers après le BTS.', TIMESTAMP(CURRENT_DATE + INTERVAL 15 DAY, '17:00:00'), 'Auditorium', 30, 2),
                                                                                               (4, 'Tournoi du campus', 'Activité passée pour tester le filtre de dates.', TIMESTAMP(CURRENT_DATE - INTERVAL 2 DAY, '15:00:00'), 'Gymnase', 24, 3);