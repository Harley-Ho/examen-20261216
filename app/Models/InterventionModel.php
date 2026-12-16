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
}