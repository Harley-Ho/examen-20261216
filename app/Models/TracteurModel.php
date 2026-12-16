<?php
namespace App\Models;

use PDO;

class TracteurModel
{
    public function __construct(private PDO $db) {}

    public function findAllTracteur(): array
    {
        return $this->db->query('SELECT
                id_tracteur,
                nom_tracteur
            FROM Tracteur
        ')->fetchAll();
    }
}