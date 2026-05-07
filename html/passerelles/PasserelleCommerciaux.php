<?php
require_once 'Connexion.php';

class PasserelleCommerciaux {
    public function getTous() {
        $sql = "SELECT c.*, s.nom_secteur 
                FROM commercial c 
                LEFT JOIN secteur s ON c.id_secteur = s.id 
                ORDER BY s.nom_secteur, c.nom";
        return Connexion::getInstance()->getPdo()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ajouter($id, $nom, $pre, $mail, $fixe, $port, $id_sec) {
        $sql = "INSERT INTO commercial (id, nom, prenom, mail, tel_fixe, tel_portable, id_secteur) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = Connexion::getInstance()->getPdo()->prepare($sql);
        return $stmt->execute([$id, $nom, $pre, $mail, $fixe, $port, $id_sec]);
    }

    public function getSecteurs() {
        return Connexion::getInstance()->getPdo()->query("SELECT * FROM secteur")->fetchAll(PDO::FETCH_ASSOC);
    }
}