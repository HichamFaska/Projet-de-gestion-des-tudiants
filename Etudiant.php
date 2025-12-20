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
        public function search($search){
            try{
                $stmt = $this->conn->prepare("SELECT * FROM etudiants WHERE nom LIKE :search OR prenom LIKE :search OR matricule LIKE :search OR filiere LIKE :search");
                $stmt->execute(['search' => "%$search%"]);
                return $stmt;
            }
            catch(PDOException $e){
                echo $e->getMessage();
            }
        }
    }