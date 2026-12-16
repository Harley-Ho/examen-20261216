<?php
use App\Controllers\InterventionController;
use App\Controllers\SalaireController;

Flight::route('GET /',[InterventionController::class,'showFormulaire']);
Flight::route('POST /',[InterventionController::class,'insertIntervention']);
Flight::route('GET /liste',[InterventionController::class,'showListe']);
Flight::route('POST /liste',[InterventionController::class,'showListeFilter']);
Flight::route('GET /salaire',[SalaireController::class,'showSalaire']);
Flight::route('POST /salaire',[SalaireController::class,'updatePourcentage']);