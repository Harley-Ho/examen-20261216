<?php
use App\Controllers\InterventionController;

Flight::route('GET /',[InterventionController::class,'showFormulaire']);
Flight::route('POST /',[InterventionController::class,'insertIntervention']);
Flight::route('GET /liste',[InterventionController::class,'showListe']);
Flight::route('POST /liste',[InterventionController::class,'showListeFilter']);