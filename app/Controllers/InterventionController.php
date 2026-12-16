<?php
namespace App\Controllers;

use PDO;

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
        $this->intervention_model=new InterventionModel(Flight::db());
        $this->tracteur_model=new TracteurModel(Flight::db());
        $this->chauffeur_model=new ChauffeurModel(Flight::db());
        $this->parcelle_model=new ParcelleModel(Flight::db());
    }

    public function showListe(): void
    {
        Flight::render('liste');
    }

    public function showListeFilter(): void
    {
        $data=Flight::request()->data; 
        $date=$data->date;
        $liste=$this->intervention_model->getListe($date);
        if($liste){
            Flight::render('liste',['liste'=>$liste,'Insertion reussie','alert alert-success']);
        }
        else{
            Flight::render('liste',['liste'=>$liste,'Insertion echouee','alert alert-danger']);
        }
        
    }


    public function showFormulaire(string $message = '', string $class = ''): void
    {
        Flight::render('formulaire',[
            'message'=>$message,
            'class'=>$class,
            'tracteur'=>$this->tracteur_model->findAllTracteur(),
            'chauffeur'=>$this->chauffeur_model->findAllChauffeur(),
            'parcelle'=>$this->parcelle_model->findAllParcelle()
        ]);
    }

    public function insertIntervention(): void
    {
        $data=Flight::request()->data;   

        $id_tracteur=(int) $data->id_tracteur;
        $id_chauffeur=(int) $data->id_chauffeur;
        $id_parcelle=(int) $data->id_parcelle;
        $date_heure_debut=$data->date_heure_debut;
        $date_heure_fin=$data->date_heure_fin;
        $montant_gasoil=(float) $data->montant_gasoil;
        $recette=(float) $data->recette;
        $hectare=(float) $data->hectare;

        if($this->intervention_model->insertIntervention($id_tracteur,$id_chauffeur,$id_parcelle,$date_heure_debut,$date_heure_fin,$montant_gasoil,$recette,$hectare)){
            $this->showFormulaire('Insertion reussie','alert alert-success');
        }
        else{
            $this->showFormulaire('Insertion echouee','alert alert-danger');
        }
    }

    public function getSalaire(PDO $db): array{
        return $this->$db->query('  SELECT 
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
        ')->fetchAll();
    }
}