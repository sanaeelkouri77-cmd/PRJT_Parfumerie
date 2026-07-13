<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Promotions</title>

    <link rel="stylesheet" href="../style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<h1>🔥 Promotions Exclusives</h1>


    <div class="promo-banner">
        <h2>Profitez de nos meilleures offres</h2>
        <p>Jusqu'à -30% sur une sélection de parfums</p>
    </div>

    <div class="promo-grid">

        <div class="promo-card">
            <span class="promo-badge">-20%</span>
            <img src="../images/pd.png" alt="Prada Paradoxe">
            <h3>Prada Paradoxe</h3>

            <div class="promo-prix">
        <p>
            <strong>50 ml</strong><br>
            <span class="ancien-prix">1210 DH</span>
            <span class="nouveau-prix">968 DH</span>
        </p>

        <p>
            <strong>100 ml</strong><br>
            <span class="ancien-prix">1480 DH</span>
            <span class="nouveau-prix">1184 DH</span>
        </p>

          </div>

    <button class="promo-btn"
            data-produit="Prada Paradoxe"
            data-prix50="968 DH"
            data-prix100="1184 DH">
        Commander
    </button>

        </div>
        <div class="promo-card">
            <span class="promo-badge">-30%</span>
            <img src="../images/p3.png" alt="YSL Libre">
            <h3>YSL Libre</h3>
            <div class="promo-prix">
            <p>
                <strong>50 ml</strong><br>
                <span class="ancien-prix">800 DH</span>
                <span class="nouveau-prix">650 DH</span>
            </p>
            <p>
                <strong>100 ml</strong><br>
                <span class="ancien-prix">1100 DH</span>
                <span class="nouveau-prix">770 DH</span>
            </p>
            </div>

            <button class="promo-btn"
                    data-produit="YSL Libre"
                    data-prix50="650 DH"
                    data-prix100="770 DH">
                Commander
            </button>
        </div>

    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>