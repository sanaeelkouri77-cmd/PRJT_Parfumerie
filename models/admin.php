<?php

namespace App\Models;

use App\Config\Database;
// require_once("../config/database.php");

class Admin
{
    private $conn;

    public function __construct()
    {
        $this->conn = Database::getInstance()->getConnection();
    }

public function login($email, $motdepasse)
{
    $sql = "SELECT * FROM users WHERE email=?";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($motdepasse, $user["password"])) {
        return $user;
    }

    return false;
}

public function Register($name, $email, $password, $role)
{
    $sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param("ssss", $name, $email, $password, $role);

    return $stmt->execute();
}
}