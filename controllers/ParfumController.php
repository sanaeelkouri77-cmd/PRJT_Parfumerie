
<?php
require_once __DIR__ . "/../vendor/autoload.php";
// require_once("../models/Parfum.php");
use App\Models\Parfum;
$parfum = new Parfum();

if(isset($_POST["ajouter"])){

    $nom = $_POST["nom"];
    $description = $_POST["description"];
    $prix50 = $_POST["prix50"];
    $prix100 = $_POST["prix100"];
    $saison = $_POST["saison"];

    // Image
    $image = $_FILES["image"]["name"];
    $tmp = $_FILES["image"]["tmp_name"];

    move_uploaded_file($tmp, "../images/".$image);

    $parfum->ajouter($nom, $description, $prix50, $prix100, $image, $saison);

    header("Location: ../admin/liste_parfums.php");
    exit();
}


/* Modifier */

if(isset($_POST["modifier"])){

    $id = $_POST["id"];
    $nom = $_POST["nom"];
    $description = $_POST["description"];
    $prix50 = $_POST["prix50"];
    $prix100 = $_POST["prix100"];
    $image = $_POST["image"];

    $parfum->modifier($id, $nom, $description, $prix50, $prix100, $image);

    header("Location: http://localhost/parfumerie/admin/liste_parfums.php");
    exit();
}

/* Supprimer */

if(isset($_GET["supprimer"])){

    $parfum->supprimer($_GET["supprimer"]);

    header("Location: ../admin/liste_parfums.php");
    exit();
}