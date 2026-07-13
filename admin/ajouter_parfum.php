<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un parfum</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<h2>Ajouter un parfum</h2>

<form method="POST"
      action="../controllers/ParfumController.php"
      enctype="multipart/form-data">

    <div class="mb-3">
        <label>Nom du parfum</label>
        <input type="text" name="nom" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control"></textarea>
    </div>
    <div class="mb-3">
        <label>Prix 50 ml</label>
        <input type="number" step="0.01" name="prix50" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Prix 100 ml</label>
        <input type="number" step="0.01" name="prix100" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Nom de l'image</label>
        <input type="file" name="image" class="form-control" required>
    </div>

    <div class="mb-3">
    <label>Saison</label>
    <select name="saison" class="form-control" required>
        <option value="printemps">Printemps</option>
        <option value="été">Été</option>
        <option value="automne">Automne</option>
        <option value="hiver">Hiver</option>
        <option value="Polyvalents">Polyvalents</option>
    </select>
</div>

    <button type="submit" name="ajouter" class="btn btn-success">
        Ajouter
    </button>

</form>

</div>

</body>
</html>