<?php
namespace App\Models;

use PDO;

class ParcelleModel
{
    public function __construct(private PDO $db) {}

    public function findAllParcelle(): array
    {
        return $this->db->query('SELECT
                id_parcelle,
                nom_parcelle
            FROM Parcelle
        ')->fetchAll();
    }
}