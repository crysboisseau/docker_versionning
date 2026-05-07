<?php
session_start();
require_once 'controleurs/ControleurAuthentification.php';
require_once 'controleurs/ControleurCommerciaux.php';
require_once 'controleurs/ControleurContacts.php';
require_once 'controleurs/ControleurDistributeurs.php';
require_once 'controleurs/ControleurProduits.php';
$ctrlAuth = new ControleurAuthentification();
$ctrlCommerciaux = new ControleurCommerciaux();
$ctrlContacts = new ControleurContacts();
$ctrlDistributeurs = new ControleurDistributeurs();
$ctrlProduits = new ControleurProduits();
if (isset($_GET['action'])) {
    $action = $_GET['action'];
} else {
    $action = 'accueil'; 
}
switch ($action) {
    case 'accueil':
        $ctrlAuth->afficherAccueil();
        break;
    case 'formConnexion':
        $ctrlAuth->afficherFormulaireConnexion();
        break;
    case 'connecter':
        $ctrlAuth->seConnecter();
        break;
    case 'deconnecter':
        $ctrlAuth->seDeconnecter();
        break;
    case 'listeCommerciaux':
    case 'commerciaux':
        $ctrlCommerciaux->afficherLesCommerciaux();
        break;        
    case 'ajouter_commercial':
    case 'ajouterCommercial':
        $ctrlCommerciaux->afficherFormulaireAjout();
        break;    
    case 'enregistrer_commercial':
        $ctrlCommerciaux->enregistrer();
        break;
    case 'listeProduits':
    case 'produits':
        $ctrlProduits->lister();
        break;
    case 'ajouter_produit':
        $ctrlProduits->afficherFormulaireAjout();
        break;
    case 'enregistrer_produit':
        $ctrlProduits->enregistrer();
        break;
    case 'listeDistributeurs':
        $ctrlDistributeurs->afficherLesDistributeurs();
        break;
    case 'ajouterDistributeur':
        $ctrlDistributeurs->ajouterUnDistributeur();
        break;
    case 'listeContacts':
        $ctrlContacts->afficherLesContacts();
        break;
    case 'ajouterContact':
        $ctrlContacts->ajouterUnContact();
        break;
    default:
        $ctrlAuth->afficherAccueil();
        break;
}
?>