<?php
namespace App\Models;

use PDO;

class ChauffeurModel
{
    public function __construct(private PDO $db) {}

    public function findAllChauffeur(): array
    {
        return $this->db->query('SELECT
                id_chauffeur,
                nom_chauffeur
            FROM Chauffeur
        ')->fetchAll();
    }
}