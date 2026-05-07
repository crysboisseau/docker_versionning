<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - MILLENUITS_CR</title>   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-white">
<div class="d-flex justify-content-between align-items-center p-3 bg-light border-bottom">
    <div>
        <img src="assets/images/Logo_mille_nuits.png" alt="Logo Mille Nuits" height="60">
    </div>    
    <div>
        <a href="index.php?action=formConnexion" class="btn btn-outline-secondary">
            Se connecter
        </a>
    </div>
</div>
<div class="container text-center mt-5">   
    <h2>Bienvenue sur l'application MILLENUITS_CR</h2>
    <p>Vous devez vous connecter pour accéder à l'application.</p>
    <div id="monCarrousel" class="carousel slide mt-4" data-bs-ride="carousel" style="max-width: 800px; margin: auto;">        
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="assets/images/image1.jpg" class="d-block w-100" alt="Image 1">
            </div>
            <div class="carousel-item">
                <img src="assets/images/image2.jpg" class="d-block w-100" alt="Image 2">
            </div>
            <div class="carousel-item">
                <img src="assets/images/image3.jpg" class="d-block w-100" alt="Image 3">
            </div>
            <div class="carousel-item">
                <img src="assets/images/image4.jpg" class="d-block w-100" alt="Image 4">
            </div>
            <div class="carousel-item">
                <img src="assets/images/image5.jpg" class="d-block w-100" alt="Image 5">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#monCarrousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#monCarrousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </button>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>