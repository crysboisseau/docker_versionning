<?php require_once 'vues/vues_millenuits/vue_menu.php'; ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h4 text-secondary mb-0">Liste des produits</h2>
        <a href="index.php?action=ajouter_produit" class="btn btn-outline-primary shadow-sm">
            Ajouter un produit
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-light border-bottom">
                    <tr class="small text-muted text-uppercase">
                        <th class="ps-4" style="width: 20%">Catégorie</th>
                        <th style="width: 25%">Libellé</th>
                        <th style="width: 10%">Prix</th>
                        <th style="width: 25%">Caractéristiques</th>
                        <th style="width: 20%">Tailles</th>
                    </tr>
                </thead>
                <tbody class="small">
                    <?php if (empty($produits)): ?>
                        <tr><td colspan="5" class="text-center p-4 text-muted">Aucun produit enregistré.</td></tr>
                    <?php else: ?>
                        <?php foreach ($produits as $unProduit): ?>
                            <tr>
                                <td class="ps-4 text-primary fw-bold">
                                    <?= (!empty($unProduit['categorie'])) ? htmlspecialchars($unProduit['categorie']) : "Non définie" ?>
                                </td>
                                
                                <td class="fw-medium">
                                    <?= htmlspecialchars($unProduit['libelle']) ?>
                                </td>
                                
                                <td>
                                    <span class="badge bg-light text-dark border"><?= htmlspecialchars($unProduit['prix']) ?> €</span>
                                </td>
                                
                                <td>
                                    <span class="text-muted">Densité :</span> 
                                    <?= (!empty($unProduit['densite'])) ? htmlspecialchars($unProduit['densite']) : "-" ?>
                                    <br>
                                    <span class="text-muted">Garniss. :</span> 
                                    <?= (!empty($unProduit['garnissage'])) ? htmlspecialchars($unProduit['garnissage']) : "-" ?>
                                </td>
                                
                                <td>
                                    <?= (!empty($unProduit['tailles'])) ? htmlspecialchars($unProduit['tailles']) : "-" ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>