<?php
// Crée la base SQLite et quelques données : php database/init.php
$pdo = new PDO('sqlite:' . __DIR__ . '/cooperative.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec('CREATE TABLE IF NOT EXISTS Chauffeur(
    id_chauffeur INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_chauffeur TEXT NOT NULL
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS Tracteur(
    id_tracteur INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_tracteur TEXT NOT NULL,
    recette_min REAL NOT NULL
);');

$pdo->exec('CREATE TABLE IF NOT EXISTS Parcelle(
    id_parcelle INTEGER PRIMARY KEY AUTOINCREMENT,
    nom_parcelle TEXT NOT NULL
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS Intervention(
    id_intervention INTEGER PRIMARY KEY AUTOINCREMENT,
    id_chauffeur INTEGER NOT NULL,
    id_tracteur INTEGER NOT NULL,
    id_parcelle INTEGER NOT NULL,
    date_heure_debut TEXT NOT NULL,
    date_heure_fin TEXT,
    montant_gasoil REAL NOT NULL,
    recette REAL NOT NULL,
    hectare REAL NOT NULL,
    FOREIGN KEY (id_chauffeur) REFERENCES Chauffeur(id_chauffeur),
    FOREIGN KEY (id_tracteur) REFERENCES Tracteur(id_tracteur),
    FOREIGN KEY (id_parcelle) REFERENCES Parcelle(id_parcelle)
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS Panne(
    id_panne INTEGER PRIMARY KEY AUTOINCREMENT,
    id_tracteur INTEGER NOT NULL,
    date_debut TEXT NOT NULL,
    date_fin TEXT,
    FOREIGN KEY (id_tracteur) REFERENCES Tracteur(id_tracteur)
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS Salaire(
    id_salaire INTEGER PRIMARY KEY AUTOINCREMENT,
    id_chauffeur INTEGER NOT NULL,
    id_tracteur INTEGER NOT NULL,
    jour TEXT NOT NULL,
    recette REAL NOT NULL,
    FOREIGN KEY (id_chauffeur) REFERENCES Chauffeur(id_chauffeur),
    FOREIGN KEY (id_tracteur) REFERENCES Tracteur(id_tracteur)
)');

$pdo->exec('CREATE TABLE IF NOT EXISTS Pourcentage(
    id_pourcentage INTEGER PRIMARY KEY AUTOINCREMENT,
    date_effet TEXT NOT NULL,
    pourcentage_superieur NUMBER NOT NULL,
    pourcentage_inferieur NUMBER NOT NULL
)');

$pdo->beginTransaction();

$st=$pdo->prepare('INSERT INTO Chauffeur(nom_chauffeur) VALUES(?)');
foreach (
    ['RABEMANANJARA Tanjona',
     'RAZAFIMBELO Ryan',
     'RAJAOSON Nomena']
    as $nom_chauffeur) {
    $st->execute([$nom_chauffeur]);
}

$st=$pdo->prepare('INSERT INTO Tracteur(nom_tracteur,recette_min) VALUES(?,?)');
foreach(
    [['TR001',60000.0],
     ['TR002',50000.0],
     ['TR003',40000.0]
    ]
    as $row){
    $st->execute($row);
}

$st=$pdo->prepare('INSERT INTO Parcelle(nom_parcelle) VALUES(?)');
foreach(
    ['Vinaninkarena',
     'Antanety',
     'Behenjy']
    as $parcelle){
    $st->execute([$parcelle]);
}

$st=$pdo->prepare('INSERT INTO Intervention(id_chauffeur,id_tracteur,id_parcelle,date_heure_debut,date_heure_fin,montant_gasoil,recette,hectare) VALUES(?,?,?,?,?,?,?,?)');
foreach(
    [[1,1,1,'2026-12-14 07:30:00','2026-12-14 11:30:00',45000.0,180000.0,18.0],
     [2,2,2,'2026-12-14 08:00:00','2026-12-14 12:00:00',38000.0,150000.0,15.0],
     [3,3,3,'2026-12-14 09:00:00','2026-12-14 13:30:00',42000.0,165000.0,16.5],
     [1,1,2,'2026-12-14 14:00:00','2026-12-14 17:30:00',35000.0,140000.0,14.0],
     [2,2,1,'2026-12-15 07:00:00','2026-12-15 11:00:00',40000.0,160000.0,16.0],
     [3,3,2,'2026-12-15 08:30:00','2026-12-15 12:30:00',44000.0,175000.0,17.5],
     [1,2,3,'2026-12-15 13:30:00','2026-12-15 17:00:00',36000.0,145000.0,14.5],
     [3,1,1,'2026-12-16 07:15:00','2026-12-16 11:15:00',46000.0,190000.0,19.0],
     [2,3,3,'2026-12-16 08:00:00','2026-12-16 11:45:00',39000.0,155000.0,15.5],
     [1,1,2,'2026-12-16 13:00:00','2026-12-16 16:00:00',32000.0,120000.0,12.0]]
    as $intervention){
    $st->execute($intervention);
}

$st=$pdo->prepare('INSERT INTO Panne(id_tracteur, date_debut, date_fin) VALUES(?, ?, ?)');
foreach (
    [[2,'2026-12-14 14:00:00','2026-12-14 16:30:00'],
     [3,'2026-12-15 14:00:00','2026-12-15 16:00:00'],
     [1,'2026-12-15 15:30:00','2026-12-15 17:15:00'],
     [2,'2026-12-16 09:30:00',null],
    ]as $panne){
    $st->execute($panne);
}

$st=$pdo->prepare('INSERT INTO pourcentage(date_effet,pourcentage_superieur,pourcentage_inferieur) VALUES(?, ?, ?)');
foreach (
    [['2026-12-14',20,6],
     ['2026-12-15',30,10],
     ['2026-12-16',20,6],
    ]as $pourcentage){
    $st->execute($pourcentage);
}

$pdo->commit();

echo "Base créée : database/cooperative.sqlite\n";