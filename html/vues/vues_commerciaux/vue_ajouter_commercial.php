<?php require_once 'vues/vues_millenuits/vue_menu.php'; ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<div class="container mt-4" style="max-width: 700px;">

    <h2 class="fw-normal">Ajouter un commercial</h2>
    <p class="text-muted small mb-4">* indique un champ obligatoire</p>

    <form action="index.php?action=enregistrer_commercial" method="POST" class="border p-4 shadow-sm bg-white rounded">

        <h4 class="fw-normal mb-3">Identification</h4>

        <div class="mb-3">
            <input type="text" name="numero" class="form-control" placeholder="Numéro commercial *" required>
        </div>

        <div class="row g-0 mb-4">
            <div class="col-md-6">
                <input type="text" name="nom" class="form-control rounded-0 rounded-start" placeholder="Nom du commercial *" required>
            </div>
            <div class="col-md-6">
                <input type="text" name="prenom" class="form-control rounded-0 rounded-end" placeholder="Prénom du commercial *" required>
            </div>
        </div>

        <h4 class="fw-normal mb-3">Coordonnées</h4>

        <div class="row g-0 mb-4">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-telephone-fill"></i></span>
                    <input type="text" name="tel_fixe" class="form-control" placeholder="Téléphone fixe">
                </div>
            </div>

            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-smartphone"></i></span>
                    <input type="text" name="tel_portable" class="form-control" placeholder="Téléphone portable *" required>
                </div>
            </div>
        </div>

        <h4 class="fw-normal mb-3">Secteur d'affectation *</h4>

        <div class="mb-4">
            <select name="id_secteur" class="form-select" required>
                <option value="" selected disabled>Choisissez le secteur d'affectation...</option>
                <?php foreach ($secteurs as $unSecteur) { ?>
                    <option value="<?php echo $unSecteur['id']; ?>">
                        <?php echo $unSecteur['nom_secteur']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-3">
            <button type="submit" class="btn btn-outline-primary px-4 shadow-sm">Valider</button>
            <a href="index.php?action=commerciaux" class="btn btn-outline-dark px-4 shadow-sm">Annuler</a>
        </div>

    </form>
</div>