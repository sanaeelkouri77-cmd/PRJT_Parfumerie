<?php

require_once("../models/Parfum.php");

$parfum = new Parfum();

$resultat = $parfum->afficherParId($_GET["id"]);
$ligne = $resultat->fetch_assoc();

?>
<!DOCTYPE html>

<html lang="fr">

<head>

<meta charset="UTF-8">

<title>Modifier un parfum</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<h2>Modifier le parfum</h2>

<form method="POST" action="../controllers/ParfumController.php">

<input type="hidden" name="id" value="<?= $ligne["id"] ?>">

<div class="mb-3">

<label>Nom</label>

<input
type="text"
name="nom"
class="form-control"
value="<?= $ligne["nom"] ?>">

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
class="form-control"><?= $ligne["description"] ?></textarea>

</div>

<div class="mb-3">

<label>Prix 50 ml</label>

<input
type="number"
step="0.01"
name="prix50"
class="form-control"
value="<?= $ligne["prix50"] ?>">

</div>

<div class="mb-3">

<label>Prix 100 ml</label>

<input
type="number"
step="0.01"
name="prix100"
class="form-control"
value="<?= $ligne["prix100"] ?>">

</div>

<div class="mb-3">

<label>Image</label>

<input
type="text"
name="image"
class="form-control"
value="<?= $ligne["image"] ?>">

</div>

<button
type="submit"
name="modifier"
class="btn btn-primary">

Enregistrer

</button>

</form>

</div>

</body>

</html>