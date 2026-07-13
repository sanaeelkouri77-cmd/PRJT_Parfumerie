<?php

use App\Database\Database;
require_once __DIR__ . "/../vendor/autoload.php";

session_start();
use App\Models\Admin;
// require_once("../models/Admin.php");

if(isset($_POST["connexion"])){

    $admin = new Admin();

    $user = $admin->login( 
        $_POST["email"],
        $_POST["motdepasse"]);
if ($user) {
    
    if ($user["role"] == "admin") {

        $_SESSION["admin"] = $user["id"];
        header("Location: ../admin/liste_parfums.php");
        exit();

    } else {
        $_SESSION["client"] = $user["id"];
        header("Location: ../index.php");
        exit();
    }
} else {

    header("Location: ../admin/login.php");
    exit();

}

}