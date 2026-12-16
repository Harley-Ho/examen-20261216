CREATE TABLE IF NOT EXISTS Chauffeur(
    id_chauffeur INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_chauffeur TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS Tracteur(
    id_tracteur INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_tracteur TEXT NOT NULL,
    recette_min REAL NOT NULL
);

CREATE TABLE IF NOT EXISTS Parcelle(
    id_parcelle INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_parcelle TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS Intervention(
    id_intervention INTEGER PRIMARY KEY AUTOINCREMENT,
    id_chauffeur INTEGER NOT NULL,
    id_tracteur INTEGER NOT NULL,
    id_parcelle INTEGER NOT NULL,
    date_heure_debut TEXT NOT NULL,
    date_heure_fin TEXT,
    montant_gasoil REAL NOT NULL,
    recette REAL NOT NULL,
    distance_km REAL NOT NULL
    FOREIGN KEY (id_chauffeur) REFERENCES Chauffeur(id_chauffeur),
    FOREIGN KEY (id_tracteur) REFERENCES Tracteur(id_tracteur),
    FOREIGN KEY (id_parcelle) REFERENCES Parcelle(id_parcelle)
);

CREATE TABLE IF NOT EXISTS Panne(
    id_panne INTEGER PRIMARY KEY AUTOINCREMENT,
    id_tracteur INTEGER NOT NULL,
    date_debut TEXT NOT NULL,
    date_fin TEXT,
    FOREIGN KEY (id_tracteur) REFERENCES Tracteur(id_tracteur)
);

CREATE TABLE IF NOT EXISTS Salaire(
    id_salaire INTEGER PRIMARY KEY AUTOINCREMENT,
    id_chauffeur INTEGER NOT NULL,
    id_tracteur INTEGER NOT NULL,
    jour TEXT NOT NULL,
    recette REAL NOT NULL,
    FOREIGN KEY (id_chauffeur) REFERENCES Chauffeur(id_chauffeur),
    FOREIGN KEY (id_tracteur) REFERENCES Tracteur(id_tracteur)
);

CREATE TABLE IF NOT EXISTS Pourcentage(
    id_pourcentage INTEGER PRIMARY KEY AUTOINCREMENT,
    date_effet TEXT NOT NULL,
    pourcentage_superieur NUMBER NOT NULL,
    pourcentage_inferieur NUMBER NOT NULL
);

INSERT INTO pourcentage(date_effet,pourcentage_superieur,pourcentage_inferieur) VALUES
(2026-12-14,20,6),
(2026-12-15,30,10),
(2026-12-16,20,6);

INSERT INTO Chauffeur(nom_chauffeur)VALUES
('RABEMANANJARA Tanjona'),
('RAZAFIMBELO Ryan'),
('RAJAOSON Nomena');

INSERT INTO Tracteur(nom_tracteur,recette_min)VALUES
('TR001',150000.0),
('TR002',130000.0),
('TR003',140000.0);

INSERT INTO Parcelle(nom_parcelle)VALUES
('Vinaninkarena'),
('Antanety'),
('Behenjy');

INSERT INTO Intervention(id_chauffeur,id_tracteur,id_parcelle,date_heure_debut,date_heure_fin,montant_gasoil,recette,distance_km) VALUES
(1,1,1,'2026-12-14 07:30:00','2026-12-14 11:30:00',45000.0,180000.0,18),
(2,2,2,'2026-12-14 08:00:00','2026-12-14 12:00:00',38000.0,150000.0,15),
(3,3,3,'2026-12-14 09:00:00','2026-12-14 13:30:00',42000.0,165000.0,16.5),
(1,1,2,'2026-12-14 14:00:00','2026-12-14 17:30:00',35000.0,140000.0,14),
(2,2,1,'2026-12-15 07:00:00','2026-12-15 11:00:00',40000.0,160000.0,16),
(3,3,2,'2026-12-15 08:30:00','2026-12-15 12:30:00',44000.0,175000.0,17.5),
(1,2,3,'2026-12-15 13:30:00','2026-12-15 17:00:00',36000.0,145000.0,14.5),
(3,1,1,'2026-12-16 07:15:00','2026-12-16 11:15:00',46000.0,190000.0,19),
(2,3,3,'2026-12-16 08:00:00','2026-12-16 11:45:00',39000.0,155000.0,15.5),
(1,1,2,'2026-12-16 13:00:00','2026-12-16 16:00:00',32000.0,120000.0,12);

INSERT INTO Panne (id_tracteur,date_heure_debut,date_heure_fin)VALUES
(2,'2026-12-14 14:00:00','2026-12-14 16:30:00'),
(3,'2026-12-15 14:00:00','2026-12-15 16:00:00'),
(1,'2026-12-15 15:30:00','2026-12-15 17:15:00'),
(2,'2026-12-16 09:30:00',NULL);

SELECT
    DATE(inter.date_heure_debut) AS JOUR,
    t.id_tracteur AS ID_TRACTEUR,
    t.nom_tracteur AS NOM_TRACTEUR,
    c.id_chauffeur AS ID_CHAUFFEUR,
    c.nom_chauffeur AS NOM_CHAUFFEUR,
    SUM(inter.hectare) AS HECTARE, 
    SUM(inter.recette) AS RECETTE,
    SUM(inter.montant_gasoil) AS GASOIL
FROM Intervention inter
JOIN Tracteur t ON inter.id_tracteur=t.id_tracteur
JOIN Chauffeur c ON inter.id_chauffeur=c.id_chauffeur
JOIN Parcelle p ON p.id_parcelle=inter.id_parcelle
GROUP BY
    DATE(inter.date_heure_debut),
    t.id_tracteur,
    c.id_chauffeur
ORDER BY
    JOUR,
    t.id_tracteur;

SELECT 
    Intervention.id_tracteur AS id,
    nom_tracteur AS nom,
    SUM(COALESCE(recette, 0) - COALESCE(montant_gasoil, 0)) AS benefice
FROM Intervention
JOIN Tracteur ON Tracteur.id_tracteur = Intervention.id_tracteur
GROUP BY Intervention.id_tracteur;

SELECT 
    DATE(date_heure_debut) AS jour,
    SUM(COALESCE(recette, 0) - COALESCE(montant_gasoil, 0)) AS benefice
FROM Intervention
GROUP BY jour;

SELECT
    id_tracteur AS ID_TRACTEUR,
    nom_tracteur AS NOM_TRACTEUR
FROM Tracteur 
WHERE id_tracteur NOT IN(
    SELECT id_tracteur
    FROM Panne
    WHERE date(date_debut)<='2026-12-15'
    AND (date(date_fin) IS NULL OR date(date_fin)>='2026-12-15')
);

SELECT 
    DATE(inter.date_heure_debut) AS JOUR,
    SUM(inter.recette) AS RECETTE_JOURNALIERE,
    CASE
        WHEN SUM(inter.recette)>=t.recette_min THEN (SUM(inter.recette)*p.pourcentage_superieur)/100
        ELSE (SUM(inter.recette)*p.pourcentage_inferieur)/100
    END AS SALAIRE,
    t.recette_min AS RECETTE_MIN,
    inter.id_chauffeur AS ID_CHAUFFEUR,
    c.nom_chauffeur AS NOM_CHAUFFEUR
FROM Intervention inter
JOIN Chauffeur c ON c.id_chauffeur=inter.id_chauffeur
JOIN Tracteur t ON t.id_tracteur=inter.id_tracteur
JOIN Pourcentage p ON p.date_effet=JOUR
GROUP BY JOUR,inter.id_chauffeur,inter.id_tracteur;

