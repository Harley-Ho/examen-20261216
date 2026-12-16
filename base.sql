CREATE TABLE IF NOT EXISTS Chauffeur (
    id_chauffeur INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_chauffeur TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS Tracteur (
    id_tracteur INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_tracteur TEXT NOT NULL,
    recette_min REAL NOT NULL
);

CREATE TABLE IF NOT EXISTS Parcelle (
    id_parcelle INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_parcelle TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS Intervention (
    id_intervention INTEGER PRIMARY KEY AUTOINCREMENT,
    id_chauffeur INTEGER NOT NULL,
    id_tracteur INTEGER NOT NULL,
    id_parcelle INTEGER NOT NULL,
    date_heure_debut TEXT NOT NULL,
    date_heure_fin TEXT,
    montant_gasoil REAL NOT NULL,
    recette REAL NOT NULL,
    FOREIGN KEY (id_chauffeur) REFERENCES Chauffeur(id_chauffeur),
    FOREIGN KEY (id_tracteur) REFERENCES Tracteur(id_tracteur),
    FOREIGN KEY (id_parcelle) REFERENCES Parcelle(id_parcelle)
);

CREATE TABLE IF NOT EXISTS Panne (
    id_panne INTEGER PRIMARY KEY AUTOINCREMENT,
    id_tracteur INTEGER NOT NULL,
    date_heure_debut TEXT NOT NULL,
    date_heure_fin TEXT,
    FOREIGN KEY (id_tracteur) REFERENCES Tracteur(id_tracteur)
);

CREATE TABLE IF NOT EXISTS Salaire (
    id_salaire INTEGER PRIMARY KEY AUTOINCREMENT,
    id_chauffeur INTEGER NOT NULL,
    id_tracteur INTEGER NOT NULL,
    jour TEXT NOT NULL,
    recette REAL NOT NULL,
    FOREIGN KEY (id_chauffeur) REFERENCES Chauffeur(id_chauffeur),
    FOREIGN KEY (id_tracteur) REFERENCES Tracteur(id_tracteur)
);