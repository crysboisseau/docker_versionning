<?php
class Connexion {
    private static $instance = null;
    private $pdo;
    private function __construct() {        
        $host = 'bd';
        $dbname = 'bd_millenuits';
        $user = 'root';
        $pass = '';
        try {
            $this->pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
        } catch (PDOException $e) {
            die("Erreur de connexion à la base de données : " . $e->getMessage());
        }
    }
    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Connexion();
        }
        return self::$instance;
    }
    public function getPdo() {
        return $this->pdo;
    }
}
?>
