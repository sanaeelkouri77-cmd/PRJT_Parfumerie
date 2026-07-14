<?php
require_once __DIR__ . '/../vendor/autoload.php';
// require_once("../models/Parfum.php");
use App\Models\Parfum;
$parfum = new Parfum();

$resultat = $parfum->afficherTous(null);

?>

<!DOCTYPE html>

<html lang="fr">

<head>

<meta charset="UTF-8">

<title>Liste des parfums</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Liste des parfums</h2>

<a href="ajouter_parfum.php" class="btn btn-success mb-3">
Ajouter un parfum
</a>



<table class="table table-bordered">

<tr>

<th>ID</th>

<th>Nom</th>

<th>Description</th>

<th>Prix50</th>

<th>Prix100</th>

<th>Image</th>

<th>Actions</th>

</tr>

<?php while($ligne = $resultat->fetch_assoc()){ ?>

<tr>

<td><?= $ligne["id"] ?></td>

<td><?= $ligne["nom"] ?></td>

<td><?= $ligne["description"] ?></td>

<td><?= $ligne["prix50"] ?></td>

<td><?= $ligne["prix100"] ?></td>

<td><?= $ligne["image"] ?></td>

<td>

<a href="modifier_parfum.php?id=<?= $ligne["id"] ?>" class="btn btn-warning">
Modifier
</a>

<a href="../controllers/ParfumController.php?supprimer=<?= $ligne["id"] ?>"
   class="btn btn-danger"
   onclick="return confirm('Voulez-vous vraiment supprimer ce parfum ?')">
    Supprimer
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>

</html>