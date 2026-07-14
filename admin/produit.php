<?php
require_once __DIR__ . "/../vendor/autoload.php";
// require_once("./models/Parfum.php");
use App\Models\Parfum;
$parfum = new Parfum();

$saison = null;

if (isset($_GET["saison"]) && $_GET["saison"] != "") {
    $saison = $_GET["saison"];
}

$resultat = $parfum->afficherTous($saison);

?>

<?php while ($ligne = $resultat->fetch_assoc()) { ?>
<div class="product-card">

    <div class="product-image">
        <img src="images/<?= $ligne["image"] ?>" alt="<?= $ligne["nom"] ?>">
    </div>

    <div class="product-info">

        <h3><?= $ligne["nom"] ?></h3>

        <p class="price"><?= number_format($ligne["prix100"], 0) ?> DH</p>

        <button class="btn-order"
            data-nom="<?= $ligne["nom"] ?>"
            data-prix50="<?= $ligne["prix50"] ?> DH"
            data-prix100="<?= $ligne["prix100"] ?> DH">

            Commander

        </button>

    </div>

</div>
<?php } ?>