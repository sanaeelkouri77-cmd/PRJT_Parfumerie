<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Administration</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">

        <span class="navbar-brand">
            Back Office - Parfumerie
        </span>

        <a href="logout.php" class="btn btn-outline-light">
            Déconnexion
        </a>

    </div>
</nav>

<div class="container mt-5">

<h2>Bienvenue Administrateur</h2>

<hr>

<div class="row">

<div class="col-md-4">

<div class="card shadow">

<div class="card-body text-center">

<h5>Gestion des parfums</h5>

<a href="liste_parfums.php" class="btn btn-dark mt-3">
Gérer
</a>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow">

<div class="card-body text-center">

<h5>Commandes</h5>

<a href="commandes.php" class="btn btn-dark mt-3">
Voir
</a>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow">

<div class="card-body text-center">

<h5>Clients</h5>

<a href="clients.php" class="btn btn-dark mt-3">
Consulter
</a>

</div>

</div>

</div>

</div>

</div>

</body>

</html>