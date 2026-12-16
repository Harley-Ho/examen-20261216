<?php
use App\Controllers\InterventionController;

Flight::route('GET /',[InterventionController::class,'showFormulaire']);

