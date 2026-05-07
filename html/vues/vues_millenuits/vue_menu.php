<nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
    <div class="container-fluid">        
        <a class="navbar-brand" href="index.php?action=accueil">
            <img src="assets/images/Logo_mille_nuits.png" alt="Logo Mille Nuits" height="60">
        </a>       
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
            <span class="navbar-toggler-icon"></span>
        </button>       
        <div class="collapse navbar-collapse" id="menuPrincipal">            
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php?action=listeCommerciaux">Commerciaux</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?action=listeDistributeurs">Distributeurs</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?action=listeContacts">Contacts</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?action=listeProduits">Produits</a>
                </li>
            </ul>           
            <div class="d-flex align-items-center">
                <span class="me-3">
                    Connecté en tant que : 
                    <strong>
                        <?php 
                        if (isset($_SESSION['login'])) {
                            echo $_SESSION['login']; 
                        } else {
                            echo "Utilisateur";
                        }
                        ?>
                    </strong>
                </span>               
                <a href="index.php?action=deconnecter" class="btn btn-danger">Se déconnecter</a>
            </div>           
        </div>        
    </div>
</nav>