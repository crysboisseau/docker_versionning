<?php
require_once 'passerelles/PasserelleProduits.php';

class ControleurProduits {
    private $passerelle;

    public function __construct() {
        $this->passerelle = new PasserelleProduits();
    }

    public function lister() {
        $produits = $this->passerelle->getTous();
        require 'vues/vues_produits/vue_liste_produits.php';
    }

    public function afficherFormulaireAjout() {
        $categories = $this->passerelle->getCategories();
        $densites = $this->passerelle->getDensites();
        $garnissages = $this->passerelle->getGarnissages();
        $tailles = $this->passerelle->getTailles();
        $conseils = $this->passerelle->getConseils();
        
        require 'vues/vues_produits/vue_ajouter_produit.php';
    }

    public function enregistrer() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['libelle'])) {

            $numero = $_POST['numero'] ?? '';
            $libelle = $_POST['libelle'];
            $prix = $_POST['prix'] ?? 0;
            $id_categorie = $_POST['id_categorie'] ?? null;
            $id_densite = $_POST['id_densite'] ?? null;
            $id_garnissage = $_POST['id_garnissage'] ?? null;

            $tailles = $_POST['tailles'] ?? [];
            $conseils = $_POST['conseils'] ?? [];

            $this->passerelle->ajouterComplet($numero, $libelle, $prix, $id_categorie, $id_densite, $id_garnissage, $tailles, $conseils);
        }

        header('Location: index.php?action=listeProduits');
        exit();
    }
}