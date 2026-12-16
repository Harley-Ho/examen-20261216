<?php
use App\Controllers\InterventionController;

Flight::route('GET /',[InterventionController::class,'showFormulaire']);
Flight::route('POST /',[InterventionController::class,'insertIntervention']);