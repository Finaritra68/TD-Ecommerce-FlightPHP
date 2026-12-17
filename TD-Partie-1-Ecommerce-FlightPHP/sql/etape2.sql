PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL NOT NULL,
    description TEXT,
    photo TEXT NOT NULL,
    categorie_id INTEGER NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);

INSERT INTO produit (nom, prix, description, photo, categorie_id)
SELECT 'New Green Jacket', 75.00, 'Veste verte, coupe droite.', 'assets/images/women-01.jpg', 1
WHERE NOT EXISTS (SELECT 1 FROM produit WHERE nom = 'New Green Jacket');

INSERT INTO produit (nom, prix, description, photo, categorie_id)
SELECT 'Classic Dress', 45.00, 'Robe simple, du jour au soir.', 'assets/images/women-02.jpg', 1
WHERE NOT EXISTS (SELECT 1 FROM produit WHERE nom = 'Classic Dress');

INSERT INTO produit (nom, prix, description, photo, categorie_id)
SELECT 'Spring Collection', 130.00, 'Ensemble de printemps.', 'assets/images/women-03.jpg', 1
WHERE NOT EXISTS (SELECT 1 FROM produit WHERE nom = 'Spring Collection');

INSERT INTO produit (nom, prix, description, photo, categorie_id)
SELECT 'Classic Spring', 120.00, 'Tenue de printemps.', 'assets/images/men-01.jpg', 2
WHERE NOT EXISTS (SELECT 1 FROM produit WHERE nom = 'Classic Spring');

INSERT INTO produit (nom, prix, description, photo, categorie_id)
SELECT 'Air Force 1 X', 90.00, 'Basket basse blanche, talon et semelle noirs.', 'assets/images/men-02.jpg', 2
WHERE NOT EXISTS (SELECT 1 FROM produit WHERE nom = 'Air Force 1 X');

INSERT INTO produit (nom, prix, description, photo, categorie_id)
SELECT 'Love Nana 20', 150.00, 'Sweat à capuche.', 'assets/images/men-03.jpg', 2
WHERE NOT EXISTS (SELECT 1 FROM produit WHERE nom = 'Love Nana 20');

INSERT INTO produit (nom, prix, description, photo, categorie_id)
SELECT 'School Collection', 80.00, 'Tenue d''école.', 'assets/images/kid-01.jpg', 3
WHERE NOT EXISTS (SELECT 1 FROM produit WHERE nom = 'School Collection');

INSERT INTO produit (nom, prix, description, photo, categorie_id)
SELECT 'Summer Cap', 12.00, 'Casquette d''été.', 'assets/images/kid-02.jpg', 3
WHERE NOT EXISTS (SELECT 1 FROM produit WHERE nom = 'Summer Cap');

INSERT INTO produit (nom, prix, description, photo, categorie_id)
SELECT 'Classic Kid', 30.00, 'Tenue enfant, résistante.', 'assets/images/kid-03.jpg', 3
WHERE NOT EXISTS (SELECT 1 FROM produit WHERE nom = 'Classic Kid');