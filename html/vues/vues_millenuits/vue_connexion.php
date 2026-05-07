<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - MILLENUITS_CR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5" style="max-width: 400px;">    
    <div class="text-center mb-4">
        <h2>Millenuits</h2>
        <p>Veuillez vous identifier</p>
    </div>
    <?php 
    if (isset($erreur)) { 
    ?>
        <div class="alert alert-danger text-center">
            <?php echo $erreur; ?>
        </div>
    <?php 
    } 
    ?>
    <form action="index.php?action=connecter" method="POST">        
        <div class="mb-3">
            <label>Identifiant</label>
            <input type="text" name="login" class="form-control" required>
        </div>        
        <div class="mb-3">
            <label>Mot de passe</label>
            <input type="password" name="mdp" class="form-control" required>
        </div>       
        <button type="submit" class="btn btn-primary w-100 mb-3">Connexion</button>        
        <div class="text-center">
            <a href="index.php?action=accueil">Retour à l'accueil</a>
        </div>       
    </form>
</div>
</body>
</html>