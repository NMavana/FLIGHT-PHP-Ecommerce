CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE CHECK (length(trim(nom)) BETWEEN 1 AND 80)
);

INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');

CREATE TABLE produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL CHECK (length(trim(nom)) BETWEEN 1 AND 120),
    prix REAL NOT NULL CHECK (prix > 0),
    description TEXT NOT NULL,
    note INTEGER NOT NULL CHECK (note BETWEEN 1 AND 5),
    photo TEXT NOT NULL,
    categorie_id INTEGER NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie (id)
);

CREATE TABLE produit_photo (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    produit_id INTEGER NOT NULL,
    fichier TEXT NOT NULL,
    FOREIGN KEY (produit_id) REFERENCES produit (id) ON DELETE CASCADE
);

INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
    ('Classic Spring', 120.00, 'Une tenue classique pour le quotidien.', 5, 'men-01.jpg', 1),
    ('Air Force 1 X', 90.00, 'Des chaussures confortables au style sportif.', 4, 'men-02.jpg', 1),
    ('Love Nana 20', 150.00, 'Une tenue élégante pour les beaux jours.', 5, 'men-03.jpg', 1),
    ('New Green Jacket', 75.00, 'Une veste legere et polyvalente.', 4, 'women-01.jpg', 2),
    ('Classic Dress', 45.00, 'Une robe simple et facile a porter.', 5, 'women-02.jpg', 2),
    ('Spring Collection', 130.00, 'Une tenue de printemps aux lignes modernes.', 4, 'women-03.jpg', 2),
    ('School Collection', 80.00, 'Une tenue pratique pour l’ecole.', 5, 'kid-01.jpg', 3),
    ('Summer Cap', 25.00, 'Une casquette legere pour les journees ensoleillees.', 4, 'kid-02.jpg', 3),
    ('Kids T-shirt', 30.00, 'Un t-shirt confortable pour tous les jours.', 4, 'kid-03.jpg', 3);