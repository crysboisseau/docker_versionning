<?php
require_once 'passerelles/PasserelleAuthentification.php';
class ControleurAuthentification {
    private $passerelle;
    public function __construct() {
        $this->passerelle = new PasserelleAuthentification();
    }
    public function afficherAccueil() {
        if (isset($_SESSION['utilisateur_connecte'])) {
            require 'vues/vues_millenuits/vue_tableau_bord.php';
        } else {
            require 'vues/vues_millenuits/vue_accueil.php';
        }
    }
    public function afficherFormulaireConnexion() {
        require 'vues/vues_millenuits/vue_connexion.php';
    }
    public function seConnecter() {
        if (isset($_POST['login']) && isset($_POST['mdp'])) {            
            $login = $_POST['login'];
            $mdp = $_POST['mdp'];
            if ($login != "" && $mdp != "") {
                $utilisateur = $this->passerelle->verifierConnexion($login, $mdp);
                if ($utilisateur) {
                    $_SESSION['utilisateur_connecte'] = true;
                    $_SESSION['login'] = $utilisateur['login'];                     
                    header('Location: index.php?action=accueil');
                    exit();
                } else {
                    $erreur = "Identifiants incorrects.";
                    require 'vues/vues_millenuits/vue_connexion.php';
                }
            } else {
                $erreur = "Veuillez remplir tous les champs.";
                require 'vues/vues_millenuits/vue_connexion.php';
            }
        } else {
            $erreur = "Erreur : le formulaire n'a pas été envoyé correctement.";
            require 'vues/vues_millenuits/vue_connexion.php';
        }
    }
    public function seDeconnecter() {
        session_unset();
        session_destroy();
        header('Location: index.php?action=accueil');
        exit();
    }
}