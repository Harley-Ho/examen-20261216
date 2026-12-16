<?php
namespace App\Models;

use PDO;

class InterventionModel
{
    public function __construct(private PDO $db) {}


    public function insertIntervention($id_tracteur,$id_chauffeur,$id_parcelle,$date_heure_debut,$date_heure_fin,$montant_gasoil,$recette,$hectare): bool
    {
        $stmt=$this->db->prepare('INSERT INTO Intervention(id_chauffeur,id_tracteur,id_parcelle,date_heure_debut,date_heure_fin,montant_gasoil,recette,hectare)VALUES(?,?,?,?,?,?,?,?)');
        return $stmt->execute([$id_chauffeur,$id_tracteur,$id_parcelle,$date_heure_debut,$date_heure_fin !== ''?$date_heure_fin:null,$montant_gasoil,$recette,$hectare]);
    }

    public function getListe($date): array{
        $stmt=$this->db->prepare(' SELECT
            DATE(inter.date_heure_debut) AS jour,
            t.id_tracteur AS id_tracteur,
            t.nom_tracteur AS nom_tracteur,
            c.id_chauffeur AS id_chauffeur,
            c.nom_chauffeur AS nom_chauffeur,
            SUM(inter.hectare) AS hectare, 
            SUM(inter.recette) AS recette,
            SUM(inter.montant_gasoil) AS gasoil
        FROM Intervention inter
        JOIN Tracteur t ON inter.id_tracteur=t.id_tracteur
        JOIN Chauffeur c ON inter.id_chauffeur=c.id_chauffeur
        JOIN Parcelle p ON p.id_parcelle=inter.id_parcelle
        WHERE jour=?
        GROUP BY
            DATE(inter.date_heure_debut),
            t.id_tracteur,
            c.id_chauffeur
        ORDER BY
            JOUR,
            t.id_tracteur;
        ');
        $stmt->execute([$date]);
        return $stmt->fetchAll();
    }
}