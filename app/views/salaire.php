<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="./assets/style.css">
    <title>Salaire journalier</title>
</head>
<body>
    <div class="container py-5 d-flex align-items-center justify-content-center flex-column">
        <h1 class="display-2">Salaire journalier</h1>
        <form action="/salaire" method="POST" class="d-flex gap-3 align-items-end" style="width:700px;">
            <div class="flex-grow-1">
                <label for="pourcentage_superieur" class="form-label fw-bold">Pourcentage superieur</label>
                <input type="number" step="0.01" id="pourcentage_superieur" name="pourcentage_superieur" class="form-control">
            </div>
            <div class="flex-grow-1">
                <label for="pourcentage_inferieur" class="form-label fw-bold">Pourcentage inferieur</label>
                <input type="number" step="0.01" id="pourcentage_inferieur" name="pourcentage_inferieur" class="form-control">
            </div>
            <div class="flex-grow-1">
                <label for="date_effet" class="form-label fw-bold">À partir du</label>
                <input type="date" id="date_effet" name="date_effet" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Modifier</button>
        </form>
        <div class="w-100">
            <?php if (!empty($salaires)) { ?>
                <table class="table table-bordered table-striped text-center align-middle mt-4">
                    <thead class="table-dark">
                        <tr>
                            <th>Jour</th>
                            <th>Chauffeur</th>
                            <th>Recette du jour</th>
                            <th>Recette minimum</th>
                            <th>Salaire</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($salaires as $s) { ?>
                            <tr>
                                <td><?= $s['jour'] ?></td>
                                <td><?= $s['nom_chauffeur'] ?></td>
                                <td><?= $s['recette_journaliere'] ?> Ar</td>
                                <td><?= $s['recette_min'] ?> Ar</td>
                                <td><?= $s['salaire'] ?> Ar</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php } ?>
        </div>
    </div>
</body>
</html>