<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire d'intervention</title>
    <link rel="stylesheet" href="./assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="./assets/style.css">
</head>
<body class="min-vh-100">
    <?php if(isset($message)){?>
        <div class="<?=$class?> text-center" style="position:absolute; width:100%;">
            <p class="m-0"><?= $message;?></p>
        </div>
    <?php } ?>
    <div class="container py-5 d-flex align-items-center justify-content-center flex-column">
        <h1 class="display-2">Formulaire d'insertion Intervention</h1>
        <form action="/" method="POST" class="d-flex gap-3 flex-column">
            <div class="from-group">    
                <label for="id_tracteur" class="form-label fw-bold">Tracteur</label>
                <select name="id_tracteur" id="" class="form-select">
                    <?php for($i=0;$i<count($tracteur);$i++){?>
                        <option value="<?= $tracteur[$i]['id_tracteur']?>"><?= $tracteur[$i]['nom_tracteur']?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group">
                <label for="id_chauffeur" class="form-label fw-bold">Chauffeur</label>
                <select name="id_chauffeur" id="" class="form-select">
                    <?php for($i=0;$i<count($chauffeur);$i++){?>
                        <option value="<?= $chauffeur[$i]['id_chauffeur']?>"><?= $chauffeur[$i]['nom_chauffeur']?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group">
                <label for="id_parcelle" class="form-label fw-bold">Parcelle</label>
                <select name="id_parcelle" id="" class="form-select">
                    <?php for($i=0;$i<count($parcelle);$i++){?>
                        <option value="<?= $parcelle[$i]['id_parcelle']?>"><?= $parcelle[$i]['nom_parcelle']?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group">
                <label for="date_heure_debut" class="form-label fw-bold">Date et Heure Debut</label>
                <input type="text" name="date_heure_debut" class="form-control">
                <p class="text-muted fst-italic fs-6">Format(YYYY-MM-DD HH-MM-SS)</p>
            </div>
            <div class="form-group">
                <label for="date_heure_fin" class="form-label fw-bold">Date et Heure Fin</label>
                <input type="text" name="date_heure_fin" class="form-control">
                <p class="text-muted fst-italic fs-6">Format(YYYY-MM-DD HH-MM-SS)</p>
            </div>
            <div class="form-group">
                 <label for="montant_gasoil" class="form-label fw-bold">Montant Gasoil</label>
                <input type="text" name="montant_gasoil" class="form-control">
            </div>
            <div class="form-group">
                <label for="recette" class="form-label fw-bold">Recette</label>
                <input type="text" name="recette" class="form-control">
            <div class="form-group">
                <label for="hectare" class="form-label fw-bold">Hectare</label>
                <input type="text" name="hectare" class="form-control">
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</body>
</html>