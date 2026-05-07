<?php 
require_once 'vue_menu.php'; 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord - Millenuits</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">    
    <div class="alert alert-success">
        <h4>Bienvenue, <?php echo $_SESSION['login']; ?> !</h4>
        <p>Vous êtes connecté avec succès au système de gestion Millenuits.</p>
    </div>
    <div id="hotelCarousel" class="carousel slide mt-5" data-bs-ride="carousel" style="max-width: 800px; margin: auto;">        
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="assets/images/image1.jpg" class="d-block w-100" alt="Image 1" style="height: 400px; object-fit: cover;">
            </div>
            <div class="carousel-item">
                <img src="assets/images/image2.jpg" class="d-block w-100" alt="Image 2" style="height: 400px; object-fit: cover;">
            </div>
            <div class="carousel-item">
                <img src="assets/images/image3.jpg" class="d-block w-100" alt="Image 3" style="height: 400px; object-fit: cover;">
            </div>
            <div class="carousel-item">
                <img src="assets/images/image4.jpg" class="d-block w-100" alt="Image 4" style="height: 400px; object-fit: cover;">
            </div>
            <div class="carousel-item">
                <img src="assets/images/image5.jpg" class="d-block w-100" alt="Image 5" style="height: 400px; object-fit: cover;">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#hotelCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#hotelCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>        
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>