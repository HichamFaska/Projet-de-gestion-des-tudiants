<?php
    class Etudiant{
        private PDO $conn;
        
        public function __construct(){
            $this->conn = Database::getInstance()->getConnexion();
        }

        public function all(){
            try{
                $stmt = $this->conn->prepare("SELECT * FROM etudiants");
                $stmt->execute();
                return $stmt;
            }
            catch(PDOException $e){
                echo $e->getMessage();
            }
        }
    }