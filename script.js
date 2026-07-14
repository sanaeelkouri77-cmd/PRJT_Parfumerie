let prix50EnMemoire = "";
        let prix100EnMemoire = "";

        const boutons = document.querySelectorAll(".btn-order");

        boutons.forEach(function(bouton){
            bouton.addEventListener("click", function(){
                const nom = bouton.dataset.nom;
                prix50EnMemoire = bouton.dataset.prix50;
                prix100EnMemoire = bouton.dataset.prix100;

                ouvrirFormulaire(nom);
            });
        });

        function ouvrirFormulaire(nom) {

            document.getElementById("form-commande").reset();

            document.getElementById("parfum-choisi").textContent = nom;
            document.getElementById('parfum_input').value = nom;

            document.getElementById("taille50").checked = false;
            document.getElementById("taille100").checked = false;

            document.getElementById("prix_final_input").value = "";

            document.getElementById("espace-commande").classList.add("active");

            
        }

        function mettreAjourPrix(prix) {
            document.getElementById("prix_final_input").value = prix;
        }

        const radioTaille50 = document.getElementById("taille50");
        const radioTaille100 = document.getElementById("taille100");

        radioTaille50.addEventListener("change", function() {
            mettreAjourPrix(prix50EnMemoire);
        });
        radioTaille100.addEventListener("change", function() {
            mettreAjourPrix(prix100EnMemoire);
        });

        const caseCadeau = document.getElementById("checkbox-cadeau");
        caseCadeau.addEventListener("change", function() {
            const zoneMessage = document.getElementById("zone-message-cadeau");
            if (this.checked) {
                zoneMessage.style.display = "flex";
            } else {
                zoneMessage.style.display = "none";
                document.getElementById("message_cadeau").value = "";
            }
        });

        document.getElementById("fermer-popup").addEventListener("click", function(){

              document.getElementById("form-commande").reset();
    document.getElementById("zone-message-cadeau").style.display = "none";

    document.getElementById("espace-commande").classList.remove("active");
});

const informationsMenu = {
promotions: {
    titre: "🔥 Promotions Exclusives",
    texte: `

    <div class="promo-banner">
        <h2>Profitez de nos meilleures offres</h2>
        <p>Jusqu'à -30% sur une sélection de parfums</p>
    </div>

    <div class="promo-grid">

        <div class="promo-card">
            <span class="promo-badge">-20%</span>
            <img src="images/pd.png" alt="Prada Paradoxe">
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
            <img src="images/p3.png" alt="YSL Libre">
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

    `
},
    top: {
        
    titre: "🏆 Les Top Parfums",

    texte: `
<div class="p-5 mb-5 rounded-4 shadow top-section">
    <div class="top-banner">
        <h2>Les parfums les plus appréciés</h2>
        <p>Découvrez les parfums préférés de nos clients grâce à leurs excellents avis.</p>
    </div>
</div>

    <div class="top-grid">

        <!-- Carte 1 -->
        <div class="top-card">

            <img src="images/pd.png" alt="Prada Paradoxe">

            <div class="top-stars">
                ⭐⭐⭐⭐⭐
            </div>

            <h3>Prada Paradoxe</h3>

            <p id="descreption">
                Le parfum  le plus vendu cette année.
                Il séduit par sa fraîcheur, sa puissance et son excellente tenue.
            </p>

        </div>

        <!-- Carte 2 -->
        <div class="top-card">

            <img src="images/p4.png" alt="Miss Dior">

            <div class="top-stars">
                ⭐⭐⭐⭐⭐
            </div>

            <h3>Miss Dior</h3>

            <p id="descreption">
                Une fragrance élégante et raffinée,
                idéale pour toutes les occasions.
            </p>

        </div>

        <!-- Carte 3 -->
        <div class="top-card">

            <img src="images/p3.png" alt="YSL Libre">

            <div class="top-stars">
                ⭐⭐⭐⭐⭐
            </div>

            <h3>YSL Libre</h3>

            <p id="descreption">
                Un parfum luxueux aux notes florales
                apprécié pour sa longue durée.
            </p>

        </div>

        <div class="top-card">

            <img src="images/p7.png" alt="L'interdit">

            <div class="top-stars">
                ⭐⭐⭐⭐⭐
            </div>

            <h3>L'interdit</h3>

            <p id="descreption">
                L'équilibre parfait entre féminité
                mystère et élégance intemporelle.
            </p>

        </div>

    </div><br>

    <h6 id="nom_parfum"> Hypnotic Poison Dior:</h6>
<div class="progress" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
  <div class="progress-bar" style="width:25%; background-color:#6D213C; color:white;">25%</div>
</div><br>

<h6 id="nom_parfum">L'Interdit :</h6>
<div class="progress" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
  <div class="progress-bar" style="width:50%; background-color:#555555; color:white;">50%</div>
</div><br>

<h6 id="nom_parfum">Prada Paradoxe :</h6>
<div class="progress" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">
  <div class="progress-bar" style="width:75%; background-color:#8A6D3B; color:white;">75%</div>
</div><br>

<h6 id="nom_parfum">YSL Libre :</h6>
<div class="progress" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
  <div class="progress-bar" style="width:100%; background-color:#C5A880; color:#111;">100%</div>
</div><br>

<h6 id="nom_parfum">Miss Dior :</h6>
<div class="progress" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
  <div class="progress-bar" style="width:100%; background-color:#1A1A1A; color:white;">100%</div>
</div>
    `
},
                 
    cadeaux: {
        
    titre: "🎁 Service Cadeaux",

    texte: `
<div class="p-5 mb-5 rounded-4 shadow gift-section">
    <div class="gift-banner">
        <h2>Offrez un parfum d'exception</h2>
        <p>
            Faites plaisir à vos proches avec notre service cadeau
            élégant et personnalisé.
        </p>
    </div>
</div>

    <div class="card mb-5 shadow border-0 rounded-4 mx-auto" style="max-width: 850px;">

  <div class="row g-0 align-items-center">

    <div class="col-md-5">
      <img src="images/CADEAUX/pk.png"
           class="img-fluid rounded-start h-100"
           alt="Service Cadeaux">
    </div>

    <div class="col-md-7">

      <div class="card-body p-5">

        <h2 class="card-title fw-bold">
            🎁 Service Cadeaux
        </h2>

        <p class="card-text fs-5">
            Offrez un parfum d'exception à vos proches avec notre
            service cadeau haut de gamme. Chaque commande est
            soigneusement préparée dans un coffret élégant avec
            la possibilité d'ajouter un message personnalisé.
        </p>

        <button id="btn-decouvrir" class="btn btn-dark px-4">
    Découvrir nos parfums
</button>

      </div>

    </div>

  </div>

</div>


    <div class="gift-info">

        <h3>Pourquoi choisir notre service cadeau ?</h3>

        <ul>

            <li>✔ Emballage haut de gamme</li>

            <li>✔ Carte personnalisée offerte</li>

            <li>✔ Livraison rapide partout au Maroc</li>

            <li>✔ Aucun prix visible dans le colis</li>

        </ul>

    </div>

    `
},

};





        // Dictionnaire contenant les informations complètes à afficher pour chaque menu

const carouselBoutique = document.getElementById("carousel-boutique");
const liensCategories = document.querySelectorAll(".nav-link");
const vitrineProduits = document.querySelector(".products-container");
const sectionInfoMenu = document.getElementById("contenu-navigation");
const titreInfoMenu = document.getElementById("titre-info-menu");
const corpsInfoMenu = document.getElementById("corps-info-menu");
const headerParfums = document.getElementById("header-parfums");


liensCategories.forEach(function(lien) {
    lien.addEventListener("click", function(e) {
        e.preventDefault();
        
        // Gérer le style actif doré du menu
        liensCategories.forEach(l => l.classList.remove("active"));
        this.classList.add("active");
        
        const pageCible = this.dataset.page;
            
           if (pageCible === "boutique") {

    carouselBoutique.style.display = "block";
    headerParfums.style.display = "block";  
    vitrineProduits.style.display = "flex";
    sectionInfoMenu.style.display = "none";

} else {

    carouselBoutique.style.display = "none";
    headerParfums.style.display = "none";    
    vitrineProduits.style.display = "none";
    sectionInfoMenu.style.display = "block";

    titreInfoMenu.innerHTML = informationsMenu[pageCible].titre;
    corpsInfoMenu.innerHTML = informationsMenu[pageCible].texte;
}
        // Fermer l'espace commande s'il était ouvert pour ne pas encombrer l'écran
        document.getElementById("espace-commande").classList.remove("active");
    });
});




document.addEventListener("click", function(e){

    if(e.target.classList.contains("promo-btn")){

        const nomProduit = e.target.dataset.produit;

        prix50EnMemoire = e.target.dataset.prix50;
        prix100EnMemoire = e.target.dataset.prix100;

            ouvrirFormulaire(nomProduit);
        }
});

document.addEventListener("click", function (e) {

    if (e.target.id === "btn-decouvrir") {

        liensCategories.forEach(l => l.classList.remove("active"));
        document.getElementById("btn-boutique").classList.add("active");

        carouselBoutique.style.display = "block";
        vitrineProduits.style.display = "flex";
        sectionInfoMenu.style.display = "none";

    }

});


document.getElementById("annee").textContent = new Date().getFullYear();

const btnTop = document.getElementById("btnTop");

// Afficher le bouton après avoir défilé de 200px
window.addEventListener("scroll", function () {

    if (window.scrollY > 200) {
        btnTop.style.display = "block";
    } else {
        btnTop.style.display = "none";
    }

});

// Retour en haut
btnTop.addEventListener("click", function () {

    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });

});

function filtrerParfums() {
    // 1. Récupérer le mot-clé tapé et le mettre en minuscules
    let input = document.getElementById('searchInput');
    let filter = input.value.toLowerCase();
    
    // 2. Sélectionner toutes les cartes de parfums
    let container = document.querySelector('.products-container');
    let cards = container.getElementsByClassName('product-card');
    
    // 3. Parcourir chaque carte
    for (let i = 0; i < cards.length; i++) {
        // Trouver le titre H3 (le nom du parfum) dans la carte
        let titleElement = cards[i].querySelector('.product-info h3');
        if (titleElement) {
            let textValue = titleElement.textContent || titleElement.innerText;
            
            // Si le mot-clé est dans le titre, on affiche la carte, sinon on la cache
            if (textValue.toLowerCase().indexOf(filter) > -1) {
                cards[i].style.display = "";
            } else {
                cards[i].style.display = "none";
            }
        }
    }
}