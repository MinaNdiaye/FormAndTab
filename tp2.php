<?php
$fichier = "personne.json";

/* 1. Charger les personnes existantes */
$personnes = [];
if (file_exists($fichier)) {
    $personnes = json_decode(file_get_contents($fichier), true);
}

/* 2. Traitement du formulaire */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $personne = [
        "prenom" => htmlspecialchars($_POST["prenom"]),
        "nom"    => htmlspecialchars($_POST["nom"]),
        "adr"    => htmlspecialchars($_POST["adr"]),
        "tel"    => htmlspecialchars($_POST["tel"])
    ];

    /* 3. Ajouter au tableau */
    $personnes[] = $personne;

    /* 4. Sauvegarder dans personne.json */
    file_put_contents(
        $fichier,
        json_encode($personnes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );
}
?>  
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP2 Form & Table</title>
    <link rel="stylesheet" href="bootstrap.css">
</head>
<body>
    <h1 class="text-center text-primary">TP Form & Table</h1>
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <form method="post">
                        <div class="card-header">Ajout Personne</div>
                        <div class="card-body">
                            <div>
                                <label for="prenom">Prénom</label>
                                <input class="form-control" type="text" name="prenom" id="prenom">
                            </div>
                            <div>
                                <label for="nom">Nom</label>
                                <input class="form-control" type="text" name="nom" id="nom">
                            </div>
                            <div>
                                <label for="adr">Adresse</label>
                                <input class="form-control" type="text" name="adr" id="adr">
                            </div>
                            <div>
                                <label for="tel">Téléphone</label>
                                <input class="form-control" type="text" name="tel" id="tel">
                            </div>
                            <div class="mt-2">
                                <button class="btn btn-primary" name="send">Enregistrer</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Liste des personnes</div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th>#</th>
                                <th>Prénom</th>
                                <th>Nom</th>
                                <th>Adresse</th>
                                <th>Téléphone</th>
                            </tr>
    <?php if (!empty($personnes)) : ?>
    <?php foreach ($personnes as $index => $p) : ?>
        <tr>
            <td><?= $index + 1 ?></td>
            <td><?= $p["prenom"] ?></td>
            <td><?= $p["nom"] ?></td>
            <td><?= $p["adr"] ?></td>
            <td><?= $p["tel"] ?></td>
        </tr>
    <?php endforeach; ?>
<?php else : ?>
    <tr>
        <td colspan="5">Aucune personne enregistrée</td>
    </tr>
<?php endif; ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
   

</body>

</html>