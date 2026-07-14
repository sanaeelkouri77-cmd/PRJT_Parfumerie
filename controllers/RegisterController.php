<?php

use App\Models\Admin;
session_start();

require_once("../models/Admin.php");


if (isset($_POST["register"])) {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Hash the password before saving it
    $password = password_hash($password, PASSWORD_DEFAULT);
    $role = "client";
    // Register the user
    $admin = new Admin();
    $user = $admin->Register($name, $email, $password,$role);

    if ($user) {
        header("Location: ../index.php");
    exit();
    } else {
        header("Location : ../admin/Regester.php");
        exit();
    }
}

?>