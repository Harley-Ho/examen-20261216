<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="./assets/style.css">
    <title>Liste</title>
</head>
<body>
    <div class="container py-5 d-flex align-items-center justify-content-center flex-column">
        <h1 class="display-2">Liste d'intervention</h1>
        <form action="/liste" method="POST" class="d-flex gap-3 align-items-end" style="width:500px;">
            <div class="flex-grow-1">
                <label for="date" class="form-label fw-bold">Date</label>
                <input type="date" id="date" name="date" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Filtrer</button>
        </form>
        <div class="w-100">
            <?php if (!empty($liste)) { ?>
                <table class="table table-bordered table-striped text-center align-middle mt-4">
                    <thead class="table-dark">
                        <tr>
                            <th>Tracteur</th>
                            <th>Chauffeur</th>
                            <th>Hectares travaillés</th>
                            <th>Recette</th>
                            <th>Gasoil</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($liste as $l) { ?>
                            <tr>
                                <td><?= $l['nom_tracteur'] ?></td>
                                <td><?= $l['nom_chauffeur'] ?></td>
                                <td><?= $l['hectare'] ?></td>
                                <td><?= $l['recette'] ?> Ar</td>
                                <td><?= $l['gasoil'] ?> Ar</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php } ?>
        </div>
    </div>
</body>
</html>