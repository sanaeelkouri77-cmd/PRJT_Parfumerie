<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Administrateur</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container">

<div class="row justify-content-center mt-5">

<div class="col-md-5">

<div class="card shadow">

<div class="card-header bg-dark text-white text-center">
<h3>Connexion Administrateur</h3>
</div>

<div class="card-body">

<form method="POST" action="../controllers/loginController.php">

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Mot de passe</label>
<input type="password" name="motdepasse" class="form-control" required>
</div>

<button type="submit" name="connexion" class="btn btn-dark w-100">
Se connecter
</button>

</form>

</div>

</div>

</div>

</div>

</div>

</body>

</html>