<?php
// 1. Configuration des identifiants de la base de données (XAMPP par défaut)
$host = "localhost";
$username = "root";
$password = "";
$dbname = "parfumerie_db";

try {
    // Connexion sécurisée à MySQL via l'interface PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Activer la gestion des erreurs sous forme d'exceptions
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

// 2. Vérifier si le formulaire a bien été soumis via la méthode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Récupérer et sécuriser les données reçues pour éviter les failles et injections de scripts
    $nom       = htmlspecialchars(trim($_POST['nom']));
    $telephone = htmlspecialchars(trim($_POST['telephone']));
    $ville     = htmlspecialchars(trim($_POST['ville']));
    $adresse   = htmlspecialchars(trim($_POST['adresse']));
    $parfum    = htmlspecialchars(trim($_POST['parfum_selectionne']));

    // Vérifier sommairement que les champs obligatoires ne sont pas vides
    if (!empty($nom) && !empty($telephone) && !empty($ville) && !empty($adresse) && !empty($parfum)) {
        
        try {
            // Préparer la requête SQL d'insertion (méthode sécurisée contre les injections SQL)
            $sql = "INSERT INTO commandes (nom_client, telephone, ville, adresse, parfum, date_commande) 
                    VALUES (:nom, :telephone, :ville, :adresse, :parfum, NOW())";
            
            $stmt = $pdo->prepare($sql);
            
            // Lier les valeurs sécurisées aux paramètres de la requête
            $stmt->execute([
                ':nom'       => $nom,
                ':telephone' => $telephone,
                ':ville'     => $ville,
                ':adresse'   => $adresse,
                ':parfum'    => $parfum
            ]);
         // refcommande
            $id = $pdo->lastInsertId();

           $refcommande = "CMD-" . str_pad($id, 4, "0", STR_PAD_LEFT);

           $sql = "UPDATE commandes SET refcommande = :ref WHERE id = :id";
           $stmt = $pdo->prepare($sql);
           $stmt->execute([
            ':ref' => $refcommande,
            ':id'  => $id
           ]);

            // Affichage d'un message de confirmation professionnel après succès
            echo "
            <!DOCTYPE html>
            <html lang='fr'>
            <head>
                <meta charset='UTF-8'>
                <title>Commande Confirmée</title>
                <style>
                    body { font-family: 'Helvetica Neue', sans-serif; background-color: #fcfbfa; text-align: center; padding: 50px; color: #333; }
                    .success-box { background: white; max-width: 500px; margin: 0 auto; padding: 40px; border: 1px solid #eeeeee; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-radius: 4px; }
                    h1 { color: #c5a880; font-weight: 300; letter-spacing: 2px; }
                    p { font-size: 1.1rem; line-height: 1.6; }
                    .btn-back { display: inline-block; margin-top: 25px; padding: 10px 20px; background: #111; color: white; text-decoration: none; text-transform: uppercase; letter-spacing: 1px; font-size: 0.9rem; }
                    .btn-back:hover { background: #c5a880; }
                </style>
            </head>
            <body>
                <div class='success-box'>
                    <h1>Merci pour votre commande !</h1>
                    <p>Votre demande pour le parfum <strong>$parfum</strong> a bien été enregistrée.</p>
                    <p><strong>Référence de votre commande :</strong> $refcommande</p>
                    <p>Notre équipe va vous contacter au <strong>$telephone</strong> pour valider la livraison.</p>
                    <a href='index.php' class='btn-back'>Retour à la boutique</a>
                </div>
            </body>
            </html>
            ";

        } catch (PDOException $e) {
            echo "Erreur lors de l'enregistrement de la commande : " . $e->getMessage();
        }

    } else {
        echo "Veuillez remplir tous les champs obligatoires du formulaire.";
    }
} else {
    // Redirection vers la boutique si quelqu'un tente d'accéder au fichier PHP directement
    header("Location: index.html");
    exit();
}
?>