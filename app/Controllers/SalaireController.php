<?php
namespace App\Controllers;

use App\Models\SalaireModel;
use Flight;

class SalaireController
{
    public SalaireModel $salaire_model;

    public function __construct() {
        $this->salaire_model = new SalaireModel(Flight::db());
    }

    public function showSalaire(string $message = '', string $class = ''): void
    {
        Flight::render('salaire', [
            'message' => $message,
            'class' => $class,
            'salaires' => $this->salaire_model->getSalaires()
        ]);
    }

    public function updatePourcentage(): void
    {
        $data = Flight::request()->data;
        $date_effet = (string) $data->date_effet;
        $sup = (float) $data->pourcentage_superieur;
        $inf = (float) $data->pourcentage_inferieur;

        if ($this->salaire_model->insertPourcentage($date_effet, $sup, $inf)) {
            $this->showSalaire('Pourcentages modifiés', 'alert alert-success');
        } else {
            $this->showSalaire('Modification échouée', 'alert alert-danger');
        }
    }
}