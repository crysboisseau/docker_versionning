<?php
class ControleurDistributeurs {
    public function afficherLesDistributeurs() {
        require 'vues/vues_distributeurs/vue_liste_distributeurs.php';
    }
    public function ajouterUnDistributeur() {
        require 'vues/vues_distributeurs/vue_ajouter_distributeur.php';
    }
}
?>