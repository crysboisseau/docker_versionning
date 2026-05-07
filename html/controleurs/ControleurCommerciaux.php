<?php
require_once 'passerelles/PasserelleCommerciaux.php';

class ControleurCommerciaux {
    private $passerelle;

    public function __construct() {
        $this->passerelle = new PasserelleCommerciaux();
    }

    public function afficherLesCommerciaux() {
        $tous = $this->passerelle->getTous();
        $commerciauxParSecteur = [];
        foreach ($tous as $c) {
            $nomSecteur = $c['nom_secteur'] ?? 'Autre';
            $commerciauxParSecteur[$nomSecteur][] = $c;
        }
        require 'vues/vues_commerciaux/vue_liste_commerciaux.php';
    }

    public function afficherFormulaireAjout() {
        $secteurs = $this->passerelle->getSecteurs();
        require 'vues/vues_commerciaux/vue_ajouter_commercial.php';
    }

    public function enregistrer() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['numero'])) {
            $id = $_POST['numero']; 
            $nom = $_POST['nom'];
            $prenom = $_POST['prenom'];
            $mail = strtolower($prenom) . "." . strtolower($nom) . "@millenuits.com";
            $fixe = $_POST['tel_fixe'];
            $port = $_POST['tel_portable'];
            $id_sec = $_POST['id_secteur'];

            $this->passerelle->ajouter($id, $nom, $prenom, $mail, $fixe, $port, $id_sec);
        }
        header('Location: index.php?action=commerciaux');
        exit();
    }
}