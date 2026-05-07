<?php require_once 'vues/vues_millenuits/vue_menu.php'; ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4" style="max-width: 750px;">
    
    <h2 class="fw-normal mb-4" style="font-size: 1.5rem;">Ajouter un produit</h2>

    <form action="index.php?action=enregistrer_produit" method="POST" class="border p-4 bg-white shadow-sm rounded border-primary-subtle">
        
        <h5 class="fw-normal mb-3 fs-6 text-dark">Identification du produit</h5>
        <div class="mb-4">
            <input type="text" name="numero" class="form-control mb-2" placeholder="Numéro produit" required>
            <input type="text" name="libelle" class="form-control mb-2" placeholder="Libellé du produit" required>
            <input type="number" step="0.01" name="prix" class="form-control mb-2" placeholder="Prix du produit" required>
            
            <select name="id_categorie" class="form-select" required>
                <option value="" selected disabled>Choisissez une catégorie...</option>
                <?php if (!empty($categories)) { 
                    foreach($categories as $cat) { ?>
                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['libelle']) ?></option>
                <?php } } ?>
            </select>
        </div>

        <h5 class="fw-normal mb-3 fs-6 text-dark">Caractéristiques</h5>
        <div class="row g-2 mb-4">
            <div class="col-md-6">
                <select name="id_densite" class="form-select" required>
                    <option value="" selected disabled>Choisissez une densité...</option>
                    <?php if (!empty($densites)) { 
                        foreach($densites as $d) { ?>
                        <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['libelle']) ?></option>
                    <?php } } ?>
                </select>
            </div>
            <div class="col-md-6">
                <select name="id_garnissage" class="form-select">
                <option value="" selected disabled>Choisissez un type de garnissage...</option>
                    <?php if (!empty($garnissages)) { 
                        foreach($garnissages as $g) { ?>
                        <option value="<?= $g['id_type_garnissage'] ?>"><?= htmlspecialchars($g['libelle_type_garnissage']) ?></option>
                    <?php } } ?>
                </select>
            </div>
        </div>

        <h5 class="fw-normal mb-2 fs-6 text-dark">Tailles</h5>
        <div class="mb-4">
            <select name="tailles[]" class="form-select" multiple size="5" style="overflow-y: auto;">
                <?php if (!empty($tailles)) { 
                    foreach($tailles as $t) { ?>
                    <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['libelle']) ?></option>
                <?php } } ?>
            </select>
            <small class="text-muted fst-italic">Maintenez Ctrl (Windows) ou Cmd (Mac) pour sélectionner plusieurs tailles.</small>
        </div>

        <h5 class="fw-normal mb-2 fs-6 text-dark">Conseils entretien</h5>
        <div class="mb-4">
            <select name="conseils[]" class="form-select" multiple size="5" style="overflow-y: auto;">
                <?php if (!empty($conseils)) { 
                    foreach($conseils as $cons) { ?>
                    <option value="<?= $cons['id'] ?>"><?= htmlspecialchars($cons['libelle']) ?></option>
                <?php } } ?>
            </select>
            <small class="text-muted fst-italic">Maintenez Ctrl (Windows) ou Cmd (Mac) pour sélectionner plusieurs conseils.</small>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-2 border-top">
            <button type="submit" class="btn btn-outline-primary px-4">Valider</button>
            <a href="index.php?action=listeProduits" class="btn btn-outline-dark px-4">Annuler</a>
        </div>

    </form>
</div>