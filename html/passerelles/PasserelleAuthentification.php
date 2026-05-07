<?php
require_once 'Connexion.php';
class PasserelleAuthentification {
    public function verifierConnexion($login, $motDePasse) {
        $pdo = Connexion::getInstance()->getPdo();
        $sql = "SELECT * FROM utilisateur WHERE login = :login AND mot_de_passe = :mdp"; 
        $requete = $pdo->prepare($sql);
        $requete->execute([
            'login' => $login,
            'mdp' => $motDePasse 
        ]);    
        return $requete->fetch(PDO::FETCH_ASSOC);
    }
}
?>