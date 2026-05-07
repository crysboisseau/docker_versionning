<?php require_once 'vues/vues_millenuits/vue_menu.php'; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-4">    
    <h2>Liste des commerciaux par secteur</h2>
    <a href="index.php?action=ajouter_commercial" class="btn btn-primary mb-4">Ajouter un commercial</a>
    <?php 
    foreach ($commerciauxParSecteur as $nomSecteur => $listeCommerciaux) { 
    ?>        
        <h3><?php echo $nomSecteur; ?></h3>        
        <table class="table table-striped mb-5">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Fixe</th>
                    <th>Portable</th>
                </tr>
            </thead>
            <tbody>                
                <?php 
                if (empty($listeCommerciaux)) { 
                ?>
                    <tr>
                        <td colspan="5">Aucun commercial enregistré pour ce secteur.</td>
                    </tr>
                <?php 
                } else { 
                    foreach ($listeCommerciaux as $unCommercial) { 
                ?>
                        <tr>
                            <td><?php echo $unCommercial['nom']; ?></td>
                            <td><?php echo $unCommercial['prenom']; ?></td>
                            <td><?php echo $unCommercial['mail']; ?></td>
                            <td><?php echo $unCommercial['tel_fixe']; ?></td>
                            <td><?php echo $unCommercial['tel_portable']; ?></td>
                        </tr>
                <?php 
                    } 
                } 
                ?>                
            </tbody>
        </table>
    <?php 
    } 
    ?>
</div>