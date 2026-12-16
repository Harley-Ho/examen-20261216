# Journal de travail – TP Préparation Examen (sujet B : coopérative de tracteurs)

> Fichier à remplir **en parallèle** du travail et à rendre avec le projet.
> Renseigner chaque section au fur et à mesure, sans attendre la fin. Les heures sont notées au moment réel de l'action.

---

## 1. Identification du groupe

| Champ | Valeur |
|---|---|
| Promotion | DSP 6 |
| Groupe (numéro ou nom) |  |
| Lien du dépôt Git | https://github.com/Harley-Ho/examen-20261216 |
| SGBD choisi (MySQL ou PostgreSQL) | SQLite |
| Heure de début du TP | 08:42 |
| Heure de fin du TP | 16:29 |

### Membres du binôme

| Nom et prénom | Numéro d'étudiant | Adresse e-mail | Compte Git |
|---|---|---|---|
| Étudiant 1 | RAMANANTSOA Harley-Ho | ramanantsoaharleyho@gmail.com | Harley-Ho |
| Étudiant 2 | RAJAONAH-RATSIMISETRA Soatiana | soatiana.rjnh@gmail.com | Soa10 |

---

## 2. Répartition du travail

Indiquer pour chaque étape le responsable principal, l'heure de début et l'heure de fin.

| Étape | Responsable (E1, E2 ou les deux) | Début | Fin | Terminée (oui, non, partielle) |
|---|---|---|---|---|
| 1. Conception et base de données | E1, E2 | 08:46 | 10:49 | OUI |
| 2. Requêtes SQL : activité et bénéfices | E1,E2 | 10:49 | 11:56 | OUI |
| 3. Pannes et disponibilité | E1 | 11:58 | 12:17 | OUI |
| 4. Salaire et pourcentages modifiables | E1,E2 | 12:01 | 13:25 | OUI |
| 5. Application web (3 pages) | E1,E2 | 13:26 | 16:29 | OUI |
| Bonus : interventions les plus rentables | | | | NON |
| Bonus : taux de pannes mensuel | | | | NON |

### Commits principaux

| Heure | Auteur | Message du commit | Étape concernée |
|---|---|---|---|
| 09:24 | E2 | Tables identifiees et creation du script | Etape 1 |
| 09:24 | E1 | Creation de la structure flight | Etape 1 |
| 10:03 | E1 | Creation et execution de l'init.php pour creer la base | Etape 1 |
| 10:38 | E2 | Fin Etape 1 | Etape 1 |
| 11:10 | E1 | Requete 1 | Etape 2 |
| 11:56 | E2 | Fin Etape 2 | Etape 2 |
| 12:18 | E1 | Etape 3 | Etape 3 |
| 13:04 | E2 | Etape 4 - Salaire journalier de chaque chauffeur | Etape 4 |
| 13:26 | E1 | Fin etape 4 | Etape 4 |
| 15:07 | E2 | requetes liste et salaire | Etape 5 |
| 15:09 | E1 | Fin Partie 5-Formulaire | Etape 5 |
| 16:09 | E1 | Fin Partie 5-Liste | Etape 5 |
| 16:27 | E1 | Fin | Etape 5 |
| 16:30 | E1 | Fin-2 | Etape 5 |


requetes liste et salaire

Etape 4 - Salaire journalier de chaque chauffeur

---

## 3. Étape 1 – Conception et base de données

### 3.1 Tables identifiées

| Table | Rôle | Colonnes principales |
|---|---|---|
| Chauffeur | Contient la liste des chauffeurs | id_chauffeur, nom_chauffeur |
| Tracteur | Contient la liste des tracteurs | id_tracteur, nom_tracteur, recette_min |
| Intervention | Contient les interventions effectuees par jour pour une paire (chauffeur, tracteur) donnee | id_intervention, id_chauffeur, id_tracteur, id_parcelle, date_heure_debut, date_heure_fin, montant_gasoil, recette |
| Parcelle | Contient la liste des parcelles | id_parcelle, nom_parcelle |
| Panne | Contient la liste des pannes des tracteurs | id_panne, id_tracteur, date_heure_debut, date_heure_fin |
| Salaire | Contient le salaire et l'historique de chaque chauffeur | id_salaire, id_chauffeur, id_tracteur, jour, recette |

### 3.2 Schéma (MCD ou MLD)

Coller ici le schéma (image ou texte) :

>![Schema](Captures/schema.png)

### 3.3 Choix de conception à justifier

- Où est enregistré le couple chauffeur et tracteur pour une journée ?
  Réponse : Dans la table Intervention parce que c'est l'intervention qui contient le travail realise par un chauffeur sur un tracteur.
- Comment est modélisée la panne (période avec date de début et date de fin) ?
  Réponse : Elle contient la date de debut et la date de fin de panne pour un tracteur donne, si la date fin est null, le tracteur est donc encore en panne. 
- Où est stocké le montant de recette minimum par tracteur ?
  Réponse : Dans la table Tracteur car chaque tracteur possede une recette minimum.
- Où sont stockés les pourcentages de salaire (6 % et 20 %) ?
  Réponse : Ils ne sont stockes nulle part mais sont dans la requete.

### 3.4 Script de création et données de test

Fichiers du dépôt : `database/cooperative.sql`

```sql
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
```

Jeu de données : 3 tracteurs,3 chauffeurs,10 interventions,3 jours couverts.

---

## 4. Étape 2 – Requêtes SQL : activité et bénéfices

### Demande 1 – Liste par jour des tracteurs et du chauffeur (hectares, recette, gasoil)

```sql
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
```

Résultat obtenu (copie du tableau ou capture) :
```text
2026-12-14|1|TR001|1|RABEMANANJARA Tanjona|32.0|320000.0|80000.0
2026-12-14|2|TR002|2|RAZAFIMBELO Ryan|15.0|150000.0|38000.0
2026-12-14|3|TR003|3|RAJAOSON Nomena|16.5|165000.0|42000.0
2026-12-15|2|TR002|1|RABEMANANJARA Tanjona|14.5|145000.0|36000.0
2026-12-15|2|TR002|2|RAZAFIMBELO Ryan|16.0|160000.0|40000.0
2026-12-15|3|TR003|3|RAJAOSON Nomena|17.5|175000.0|44000.0
2026-12-16|1|TR001|1|RABEMANANJARA Tanjona|12.0|120000.0|32000.0
2026-12-16|1|TR001|3|RAJAOSON Nomena|19.0|190000.0|46000.0
2026-12-16|3|TR003|2|RAZAFIMBELO Ryan|15.5|155000.0|39000.0
```

Difficultés rencontrées :

### Demande 2 – Total du bénéfice par tracteur

```sql
  SELECT 
    Intervention.id_tracteur AS id,
    nom_tracteur AS nom,
    SUM(COALESCE(recette, 0) - COALESCE(montant_gasoil, 0)) AS benefice
  FROM Intervention
  JOIN Tracteur ON Tracteur.id_tracteur = Intervention.id_tracteur
  GROUP BY Intervention.id_tracteur;
```

Résultat obtenu :
```text
1|TR001|472000.0
2|TR002|341000.0
3|TR003|370000.0
```

Vérification manuelle d'au moins un total (calcul à la main) :

### Demande 3 – Total du bénéfice par jour

```sql
  SELECT 
    DATE(date_heure_debut) AS jour,
    SUM(COALESCE(recette, 0) - COALESCE(montant_gasoil, 0)) AS benefice
  FROM Intervention
  GROUP BY jour;
```

Résultat obtenu :
```text
2026-12-14|475000.0
2026-12-15|360000.0
2026-12-16|348000.0
```

---

## 5. Étape 3 – Pannes et disponibilité

### Demande 4 – Tracteurs disponibles à une date donnée

Dates testées (au moins une date avec panne, une date sans panne, une date en limite de période) :

| Date testée | Tracteurs attendus | Tracteurs obtenus | Conforme |
|---|---|---|---|
| 2026-12-14 | 1,3 | 1,3 | oui |
| 2026-12-15 | 2 | 2 | oui |
| 2026-12-16 | 1,3 | 1,3  | oui |

```sql
  SELECT
      id_tracteur AS ID_TRACTEUR,E2 | Etape 4 - Salaire journalier de chaque chauffeur" | Etape 4 |
      nom_tracteur AS NOM_TRACTEUR
  FROM Tracteur 
  WHERE id_tracteur NOT IN(
      SELECT id_tracteur
      FROM Panne
      WHERE date(date_debut)<='2026-12-16'
      AND (date(date_fin) IS NULL OR date(date_fin)>='2026-12-16')
  );
```

---

## 6. Étape 4 – Salaire des chauffeurs

### Demande 5 – Salaire journalier de chaque chauffeur

Règle appliquée : 20 % si recette journalière ≥ recette minimum, 6 % sinon.

```sql
  SELECT 
    DATE(inter.date_heure_debut) AS JOUR,
    SUM(inter.recette) AS RECETTE_JOURNALIERE,
    CASE
        WHEN SUM(inter.recette)>=t.recette_min THEN (SUM(inter.recette)*20)/100
        ELSE (SUM(inter.recette)*6)/100
    END AS SALAIRE,
    t.recette_min AS RECETTE_MIN,
    inter.id_chauffeur AS ID_CHAUFFEUR,
    c.nom_chauffeur AS NOM_CHAUFFEUR
  FROM Intervention inter
  JOIN Chauffeur c ON c.id_chauffeur=inter.id_chauffeur
  JOIN Tracteur t ON t.id_tracteur=inter.id_tracteur
  GROUP BY JOUR,inter.id_chauffeur,inter.id_tracteur;
```

Résultat obtenu :

```text
2026-12-14|320000.0|64000.0|60000.0|1|RABEMANANJARA Tanjona
2026-12-14|150000.0|30000.0|50000.0|2|RAZAFIMBELO Ryan
2026-12-14|165000.0|33000.0|40000.0|3|RAJAOSON Nomena
2026-12-15|145000.0|29000.0|50000.0|1|RABEMANANJARA Tanjona
2026-12-15|160000.0|32000.0|50000.0|2|RAZAFIMBELO Ryan
2026-12-15|175000.0|35000.0|40000.0|3|RAJAOSON Nomena
2026-12-16|120000.0|24000.0|60000.0|1|RABEMANANJARA Tanjona
2026-12-16|155000.0|31000.0|40000.0|2|RAZAFIMBELO Ryan
2026-12-16|190000.0|38000.0|60000.0|3|RAJAOSON Nomena
```

### Modification des pourcentages

Méthode choisie pour conserver les anciens salaires corrects (historique, date d'effet, autre) :

Schéma de la table des pourcentages :

```sql
  CREATE TABLE IF NOT EXISTS Pourcentage(
    id_pourcentage INTEGER PRIMARY KEY AUTOINCREMENT,
    date_effet TEXT NOT NULL,
    pourcentage_superieur NUMBER NOT NULL,
    pourcentage_inferieur NUMBER NOT NULL
  );
```

Test réalisé (avant et après modification) :

| Chauffeur | Jour | Salaire avant modification | Salaire après modification | Identique pour les anciens jours |
|---|---|---|---|---|
| RABEMANANJARA Tanjona | 2026-12-14 | 64000.0 | 64000.0 | OUI |
| RAZAFIMBELO Ryan | 2026-12-14 | 30000.0 | 30000.0 | OUI |
| RAJAOSON Nomena | 2026-12-14 | 40000.0 | 40000.0 | OUI |
| RABEMANANJARA Tanjona | 2026-12-15 | 29000.0 | 43500.0 | NON |
| RAZAFIMBELO Ryan | 2026-12-15 | 32000.0 | 48000.0 | NON |
| RAJAOSON Nomena | 2026-12-15 | 35000.0 | 52500.0 | NON |
| RABEMANANJARA Tanjona | 2026-12-16 | 24000.0 | 24000.0 | OUI |
| RAZAFIMBELO Ryan | 2026-12-16 | 31000.0 | 31000.0 | OUI |
| RAJAOSON Nomena | 2026-12-16 | 38000.0 | 38000.0 | OUI |


---

## 7. Étape 5 – Application web (PHP Flight MVC)

### 7.1 Structure du projet

| Élément | Fichier ou dossier |
|---|---|
| Fichier de routes | route.php |
| Contrôleurs | InterventionContoller.php |
| Modèles ou accès base de données | InterventionModel.php, ChauffeurModel.php, ParcelleModel.php, TracteurModel.php |
| Vues | formulaire.php, liste.php, salaire.php |
| Configuration de la base | database/init.php |

### 7.2 Pages réalisées

| Page | Route | Contrôleur et méthode | Réalisée (oui, non, partielle) | Responsable |
|---|---|---|---|---|
| Saisie d'une intervention | / | InterventionController.php ( insertIntervention(), showFormulaire() ) | OUI | E1 |
| Liste par jour avec filtre sur la date | InterventionController.php | OUI | E1,E2 |
| Salaire journalier et modification des pourcentages | SalaireController | OUI | E1,E2 |

### 7.3 Captures d'écran

Ajouter les images dans le dossier `captures/` du dépôt et les référencer :

- Saisie d'une intervention : 
>![Schema](Captures/saisie.png)
- Liste par jour :
>![Schema](Captures/liste.png)
- Salaire : 
>![Schema](Captures/salaire.png)

### 7.4 Fonctionnalités non terminées ou limites connues

-
-

---

## 8. Bonus (si le temps le permet)

### Interventions les plus rentables par jour

```sql

```

### Taux de pannes par mois (en pourcentage, 22 jours de travail par mois)

```sql

```

---

## 9. Usage de l'IA

Lister **chaque** prompt utilisé (assistant IA, moteur de recherche, forum), sans en omettre.

| N° | Heure | Étudiant | Outil | Prompt envoyé (copie intégrale) | Utilisation de la réponse (reprise telle quelle, adaptée, rejetée) |
|---|---|---|---|---|---|
| 1 | | | | | |
| 2 | | | | | |
| 3 | | | | | |

### Exemple de réponse de l'IA corrigée ou rejetée

Décrire un cas où la réponse proposée était fausse ou inadaptée, et la correction apportée :

---

## 10. Bilan

### Fonctionnalités opérationnelles

- Toutes

### Points bloquants restants

-

### Apprentissages principaux (3 lignes maximum par étudiant)

- Étudiant 1 :
- Étudiant 2 :

### Déclaration

Nous déclarons que chaque membre du binôme peut expliquer l'ensemble du code et des requêtes rendus.

Signatures (noms) : Harley,Soatiana
