<?php
namespace App\Controllers;

use App\Models\InterventionModel;
use App\Models\ChauffeurModel;
use App\Models\TracteurModel;
use App\Models\ParcelleModel;
use Flight;

class InterventionController
{
    public InterventionModel $intervention_model;
    public TracteurModel $tracteur_model;
    public ChauffeurModel $chauffeur_model;
    public ParcelleModel $parcelle_model;

    public function __construct() {
        $this->cooperative_model=new InterventionModel(Flight::db());
        $this->tracteur_model=new TracteurModel(Flight::db());
        $this->chauffeur_model=new ChauffeurModel(Flight::db());
        $this->parcelle_model=new ParcelleModel(Flight::db());
    }

    public function showFormulaire(): void
    {
        Flight::render('formulaire',[
            'tracteur'=>$this->tracteur_model->findAllTracteur(),
            'chauffeur'=>$this->chauffeur_model->findAllChauffeur(),
            'parcelle'=>$this->parcelle_model->findAllParcelle()
            ]);
    }
}