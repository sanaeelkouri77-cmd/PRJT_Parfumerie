<?php
namespace App\Models;
use App\Config\Database;
// require_once(__DIR__ . "/../config/database.php");

class Parfum
{
    private $conn;
    public function __construct()
    {
        $this->conn = Database::getInstance()->getConnection();
    }

    // Ajouter un parfum
    public function ajouter($nom, $description, $prix50, $prix100, $image, $saison)
{
  $sql = "INSERT INTO parfums(nom, description, prix50, prix100, image, saison)
        VALUES(?,?,?,?,?,?)";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param("ssddss",
    $nom,
    $description,
    $prix50,
    $prix100,
    $image,
    $saison
);

    return $stmt->execute();
}
    // Afficher tous les parfums
public function afficherTous($saison)
{
    if ($saison !== null) {

        $sql = "SELECT * FROM parfums WHERE saison = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $saison);
        $stmt->execute();

        return $stmt->get_result();
    }

    return $this->conn->query("SELECT * FROM parfums");
}
    // Afficher un parfum par son id
    public function afficherParId($id)
    {
        $sql = "SELECT * FROM parfums WHERE id=?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result();
    }

    // Modifier un parfum
    public function modifier($id, $nom, $description, $prix50, $prix100, $image)
    {
        $sql = "UPDATE parfums
                SET nom=?, description=?, prix50=?, prix100=?, image=?
                WHERE id=?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssddsi", $nom, $description, $prix50, $prix100, $image, $id);

        return $stmt->execute();
    }

    // Supprimer un parfum
    public function supprimer($id)
    {
        $sql = "DELETE FROM parfums WHERE id=?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}