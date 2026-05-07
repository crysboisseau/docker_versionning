<?php
class ControleurContacts {
    public function afficherLesContacts() {       
        require 'vues/vues_contacts/vue_liste_contacts.php';
    }
    public function ajouterUnContact() {       
        require 'vues/vues_contacts/vue_ajouter_contact.php';
    }
}
?>