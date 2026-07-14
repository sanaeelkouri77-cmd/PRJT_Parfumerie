<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parfumerie</title>
    <link rel="stylesheet" href="style.css">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
     <link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>


<body>
<!-- 
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Navbar</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="promotion copy.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Link</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Dropdown
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Action</a></li>
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link disabled" aria-disabled="true">Disabled</a>
        </li>
      </ul>
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>   -->

 <?php 

 include("admin/menu.php");
 ?>
 

<div id="carousel-boutique">
<div id="carouselExample" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="images/SLIDE/poo.png" class="d-block w-100 carousel-img" alt="...">
    </div>
    <div class="carousel-item">
      <img src="images/SLIDE/jjn.png" class="d-block w-100 carousel-img" alt="...">
    </div>
    <div class="carousel-item">
      <img src="images/SLIDE/llm.png" class="d-block w-100 carousel-img" alt="...">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
</div><br><br>


<?php
 include("admin/header.php");
 ?>


    <main id="parfums" class="products-container">
    <div class="search-form-container" style="width: 100%; display: flex; justify-content: center; margin-bottom: 30px; padding: 0 15px;">
    <div class="search-form" style="width: 100%; max-width: 500px; display: flex;">
        <input type="text" id="searchInput" placeholder="Rechercher un parfum dans la boutique..." onkeyup="filtrerParfums()" style="flex:1; padding:12px; background:#222327; color:#fff; border:1px solid #c5a880; border-radius:4px 0 0 4px; font-size:16px; outline:none;">
        <button type="button" onclick="filtrerParfums()" style="padding: 12px 24px; border: 1px solid #333; border-left: none; background-color: #333; color: white; border-radius: 0 4px 4px 0; cursor: pointer; font-size: 16px; font-weight: 500; transition: background 0.2s;">
            <i class="bi bi-search"></i> Rechercher
        </button>
    </div>
</div>

 <?php
 require_once("admin/produit.php");
 ?>

<!-- <div class="product-card "> 
            <div class="product-image">
                <img src="images/pd.png" alt="prada Paradox">
            </div>
            <div class="product-info">
                <h3 >prada Paradox</h3>
                <p class="price">1480 DH</p>
                <button class="btn-order"
                        data-nom="prada Paradox"
                        data-prix50="1100 DH" data-prix100="1480 DH">Commander</button>
            </div>
        </div>

        <div class="product-card  ">
            <div class="product-image">
                <img src="images/gb.png" alt="Gucci Bloom">
            </div>
            <div class="product-info">
                <h3 >Gucci Bloom</h3>
                <p class="price">1665 DH</p>
                <button class="btn-order"
                        data-nom="Gucci Bloom"
                        data-prix50="1222 DH" data-prix100="1665 DH">Commander</button>
            </div>
        </div>

        <div class="product-card  ">
            <div class="product-image">
                <img src="images/p3.png" alt="YSL Libre">
            </div>
            <div class="product-info">
                <h3 >YSL Libre</h3>
                <p class="price">1100 DH</p>
                <button class="btn-order"
                        data-nom="YSL Libre"
                        data-prix50="800 DH" data-prix100="1100 DH">Commander</button>
            </div>
        </div>
        <div class="product-card ">
            <div class="product-image">
                <img src="images/p4.png" alt="Miss Dior">
            </div>
            <div class="product-info">
                <h3 >Miss Dior</h3>
                <p class="price">2100 DH</p>
                <button class="btn-order"
                        data-nom="Miss Dior"
                        data-prix50="1500 DH" data-prix100="2100 DH">Commander</button>
            </div>
        </div>
        <div class="product-card  ">
            <div class="product-image">
                <img src="images/p5.png" alt="COCO Mademoiselle Channel">
            </div>
            <div class="product-info">
                <h3 >COCO Mademoiselle Chanel</h3>
                <p class="price">1950 DH</p>
                <button class="btn-order"
                        data-nom="COCO Mademoiselle Channel"
                        data-prix50="1400 DH" data-prix100="1950 DH">Commander</button>
            </div>
        </div>
        <div class="product-card  ">
            <div class="product-image">
                <img src="images/p6.png" alt="Hypnotic Poison Dior">
            </div>
            <div class="product-info">
                <h3 >Hypnotic Poison Dior</h3>
                <p class="price">1900 DH</p>
                <button class="btn-order"
                        data-nom="Hypnotic Poison Dior"
                        data-prix50="1350 DH" data-prix100="1900 DH">Commander</button>
            </div>
        </div>
        <div class="product-card  ">
            <div class="product-image">
                <img src="images/p7.png" alt="L'interdit">
            </div>
            <div class="product-info">
                <h3 >L'interdit</h3>
                <p class="price">1700 DH</p>
                <button class="btn-order"
                        data-nom="L'interdit"
                        data-prix50="1200 DH" data-prix100="1700 DH">Commander</button>
            </div>
        </div>
        <div class="product-card ">
            <div class="product-image">
                <img src="images/p8.png" alt="Comme une Evidence">
            </div>
            <div class="product-info">
                <h3>Comme une Evidence</h3>
                <p class="price">550 DH</p>
                <button class="btn-order"
                        data-nom="Comme une Evidence"
                        data-prix50="450 DH" data-prix100="550 DH">Commander</button>
            </div>
        </div>
        <div class="product-card ">
            <div class="product-image">
                <img src="images/p9.png" alt="Gucci Flora">
            </div>
            <div class="product-info">
                <h3 >Gucci Flora</h3>
                <p class="price">1800 DH</p>
                <button class="btn-order"
                        data-nom="Gucci Flora"
                        data-prix50="1300 DH" data-prix100="1800 DH">Commander</button>
            </div>
        </div>
        <div class="product-card  ">
            <div class="product-image">
                 <img src="images/p10.png" class="card-img-top" alt="...">
            </div>
            <div class="product-info">
                 <h3 >KAYALI</h3>
                 <p class="price">1800 DH</p>
                <button class="btn-order"
                data-nom="KAYALI"
                data-prix50="1150 DH" data-prix100="1650 DH">Commander</button>
           </div>
       </div>
       <div class="product-card ">
            <div class="product-image">
                 <img src="images/p11.png" class="card-img-top" alt="...">
            </div>
       <div class="product-info">
                 <h3 >J'Adore Dior</h3>
                 <p class="price">1950 DH</p>
                <button class="btn-order"
                data-nom="J'Adore Dior"
                data-prix50="1350 DH" data-prix100="1950 DH">Commander</button>
           </div>
       </div>
        <div class="product-card ">
            <div class="product-image">
                 <img src="images/p12.png" class="card-img-top" alt="...">
            </div>
       <div class="product-info">
                 <h3 >La Vie est Belle</h3>
                 <p class="price">1620 DH</p>
                <button class="btn-order"
                data-nom="La Vie est Belle"
                data-prix50="1120 DH" data-prix100="1620 DH">Commander</button>
           </div>
       </div>

       <div class="product-card ">
            <div class="product-image">
                <img src="images/lb.png" alt="Light Blue">
            </div>
            <div class="product-info">
                <h3 >Light Blue</h3>
                <p class="price">1350 DH</p>
                <button class="btn-order"
                        data-nom="Light Blue"
                        data-prix50="950 DH" data-prix100="1350 DH">Commander</button>
            </div>
        </div>
            <div class="product-card  ">
            <div class="product-image">
                <img src="images/mw.png" alt="My Way">
            </div>
            <div class="product-info">
                <h3 >May Way</h3>
                <p class="price">1650 DH</p>
                <button class="btn-order"
                        data-nom="May Way"
                        data-prix50="1150 DH" data-prix100="1650 DH">Commander</button>
            </div>
        </div>
            <div class="product-card ">
            <div class="product-image">
                <img src="images/lv.png" alt="Valentino">
            </div>
            <div class="product-info">
                <h3 >Valentino Born in Roma</h3>
                <p class="price">1750 DH</p>
                <button class="btn-order"
                        data-nom="Valentino"
                        data-prix50="1250 DH" data-prix100="1750 DH">Commander</button>
            </div>
        </div> 
      
 -->
        


    </main>

    <!-- Section Informations dynamiques du menu -->
<section id="contenu-navigation" style="max-width: 1000px; margin: 40px auto; padding: 20px; display: none;">
    <div id="zone-texte-menu"
style="
background:#222327;
color:#f5f5f5;
padding:40px;
border-radius:15px;
box-shadow:0 10px 25px rgba(0,0,0,.35);
border:1px solid rgba(197,168,128,.25);
">
        <!-- Le contenu va changer dynamiquement ici grâce au JavaScript -->
        <h2 id="titre-info-menu" style="text-transform: uppercase; letter-spacing: 2px; margin-bottom: 20px; color: var(--primary-color);"></h2>
        <div id="corps-info-menu" style="font-size: 1.1rem; color: var(--text-color); line-height: 1.8;"></div>
    </div>
</section>




    <section id="espace-commande" class="checkout-section">
        <div class="checkout-box">
             <button id="fermer-popup" class="close-btn">✖</button>
            <h2>Finaliser votre commande</h2>
            <p class="selected-product">
                Produit sélectionné : <strong id="parfum-choisi">-</strong>
            </p>
            
            <form id="form-commande" action="traiter_commande.php" method="POST" class="order-form">
                
                <div class="form-group">
                    <label for="nom">Nom complet *</label>
                    <input type="text" id="nom" name="nom" placeholder="Votre nom et prenom" required>
                </div>

                <div class="form-group">
                    <label for="telephone">Numéro de téléphone *</label>
                    <input type="tel" id="telephone" name="telephone" placeholder="Votre numéro" pattern="[0-9]{10}" required>
                </div>

                <div class="form-group">
                    <label for="ville">Ville *</label>
                    <input type="text" id="ville" name="ville" placeholder="Votre ville" required>
                </div>

                <div class="form-group">
                    <label for="adresse">Adresse de livraison *</label>
                    <textarea id="adresse" name="adresse" rows="3" placeholder="votre adresse exacte de livraison" required></textarea>
                </div>

                <div class="form-group">
                    <input type="hidden" id="parfum_input" name="parfum_selectionne">
                </div>

                <div class="form-group">
                    <label>Taille du flacon *</label>
                    <div class="taille-options">
                        <label class="radio-label"><input type="radio" name="taille" value="50ml" id="taille50" required> 50 ml</label>
                        <label class="radio-label"><input type="radio" name="taille" value="100ml" id="taille100" required> 100 ml</label>
                    </div>
                </div>

                <div class="form-group">
                    <label class="cadeau-label">
                        <input type="checkbox" name="est_cadeau" id="checkbox-cadeau" value="Oui"> 🎁 Offrir ce parfum en cadeau ?
                    </label>
                </div>

                <div class="form-group zone-message" id="zone-message-cadeau">
                     <label for="message_cadeau">Mot personnalisé à joindre</label>
                     <textarea id="message_cadeau" name="message_cadeau" rows="2" placeholder="Ex: Joyeux anniversaire !"></textarea>
                </div>

                <input type="hidden" id="prix_final_input" name="prix_final">
                
                <button type="submit" class="btn-submit">Confirmer la commande</button>
            </form>
        </div>
    </section>
    <footer class="text-center py-4">
        <hr class="my-4 border-secondary opacity-25">


        <div class="my-3">

        <a href="https://www.instagram.com/" target="_blank" class="text-darck fs-2 me-2">
            <i class="bi bi-instagram"></i>
        </a>
        
        <a href="https://www.facebook.com/" target="_blank" class="text-darck fs-2 me-2">
            <i class="bi bi-facebook"></i>
        </a>
        
        
        <a href="https://wa.me/212600000000" target="_blank" class="text-darck fs-2 mx-2">
            <i class="bi bi-whatsapp"></i>
        </a>

        </div>


        
    <p class="text-secondary mb-0">
    © <span id="annee"></span> Parfumerie de Luxe - Tous droits réservés.
    </p>
   

    </footer>

   

<button id="btnTop">↑</button>
<script src="script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
