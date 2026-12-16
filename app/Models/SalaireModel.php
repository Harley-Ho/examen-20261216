<?php
namespace App\Models;

use PDO;

class SalaireModel
{
    public function __construct(private PDO $db) {}

    public function getSalaires(): array
    {
        return $this->db->query('SELECT 
                DATE(inter.date_heure_debut) AS jour,
                SUM(inter.recette) AS recette_journaliere,
                CASE
                    WHEN SUM(inter.recette)>=t.recette_min THEN (SUM(inter.recette)*p.pourcentage_superieur)/100
                    ELSE (SUM(inter.recette)*p.pourcentage_inferieur)/100
                END AS salaire,
                t.recette_min AS recette_min,
                inter.id_chauffeur AS id_chauffeur,
                c.nom_chauffeur AS nom_chauffeur
            FROM Intervention inter
            JOIN Chauffeur c ON c.id_chauffeur=inter.id_chauffeur
            JOIN Tracteur t ON t.id_tracteur=inter.id_tracteur
            JOIN Pourcentage p ON p.date_effet=jour
            GROUP BY jour,inter.id_chauffeur,inter.id_tracteur
        ')->fetchAll();
    }

    public function insertPourcentage(string $date_effet, float $sup, float $inf): bool
    {
        $stmt = $this->db->prepare('INSERT INTO Pourcentage(date_effet, pourcentage_superieur, pourcentage_inferieur) VALUES(?,?,?)');
        return $stmt->execute([$date_effet, $sup, $inf]);
    }
}