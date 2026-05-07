<?php
require_once 'Connexion.php';

class PasserelleProduits {

    public function getTous() {
        $sql = "SELECT 
                    p.*, 
                    c.libelle AS categorie, 
                    d.libelle AS densite, 
                    g.libelle_type_garnissage AS garnissage,
                    GROUP_CONCAT(t.libelle SEPARATOR ', ') AS tailles
                FROM produit p
                LEFT JOIN categorie c ON p.id_categorie = c.id
                LEFT JOIN densite_garnissage d ON p.id_densite_garnissage = d.id
                LEFT JOIN type_garnissage g ON p.id_type_garnissage = g.id_type_garnissage
                LEFT JOIN produit_taille pt ON p.id = pt.id_produit
                LEFT JOIN taille t ON pt.id_taille = t.id
                GROUP BY p.id
                ORDER BY c.libelle, p.libelle";

        return Connexion::getInstance()->getPdo()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCategories() { return Connexion::getInstance()->getPdo()->query("SELECT * FROM categorie")->fetchAll(PDO::FETCH_ASSOC); }
    public function getDensites() { return Connexion::getInstance()->getPdo()->query("SELECT * FROM densite_garnissage")->fetchAll(PDO::FETCH_ASSOC); }
    public function getGarnissages() { return Connexion::getInstance()->getPdo()->query("SELECT * FROM type_garnissage")->fetchAll(PDO::FETCH_ASSOC); }
    public function getTailles() { return Connexion::getInstance()->getPdo()->query("SELECT * FROM taille")->fetchAll(PDO::FETCH_ASSOC); }
    public function getConseils() { return Connexion::getInstance()->getPdo()->query("SELECT * FROM conseil_lavage")->fetchAll(PDO::FETCH_ASSOC); }

 public function ajouterComplet($num, $lib, $prix, $id_cat, $id_den, $id_gar, $tailles, $conseils) {
        $pdo = Connexion::getInstance()->getPdo();
        
        // 1. Sécurité
        $id_cat = is_numeric($id_cat) ? (int)$id_cat : null;
        $id_den = is_numeric($id_den) ? (int)$id_den : null;
        $id_gar = is_numeric($id_gar) ? (int)$id_gar : null;

        $sql = "INSERT INTO produit (id, libelle, prix, id_categorie, id_densite_garnissage, id_type_garnissage) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$num, $lib, $prix, $id_cat, $id_den, $id_gar]);

        $idProduit = $num; 

        if (!empty($tailles)) {
            $stmtTaille = $pdo->prepare("INSERT INTO produit_taille (id_produit, id_taille) VALUES (?, ?)");
            foreach ($tailles as $idTaille) {
                $stmtTaille->execute([$idProduit, $idTaille]);
            }
        }

        if (!empty($conseils)) {
            $stmtConseil = $pdo->prepare("INSERT INTO conseil_produit (id_produit, id_conseil) VALUES (?, ?)");
            foreach ($conseils as $idConseil) {
                $stmtConseil->execute([$idProduit, $idConseil]);
            }
        }
    }  
}