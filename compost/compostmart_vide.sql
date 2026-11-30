-- Création de la table des composts
CREATE TABLE composts (
    id INTEGER PRIMARY KEY AUTO_INCREMENT,
    latitude REAL NOT NULL,
    longitude REAL NOT NULL,
    type TEXT NOT NULL,
    publique TEXT NOT NULL
);


CREATE TABLE elements (
    id INTEGER PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(255) NOT NULL UNIQUE
);


CREATE TABLE regles (
    id_compost INTEGER NOT NULL,
    id_element INTEGER NOT NULL,
    autorise BOOLEAN NOT NULL,
    PRIMARY KEY (id_compost, id_element),
    FOREIGN KEY (id_compost) REFERENCES composts(id) ON DELETE CASCADE,
    FOREIGN KEY (id_element) REFERENCES elements(id) ON DELETE CASCADE
);


