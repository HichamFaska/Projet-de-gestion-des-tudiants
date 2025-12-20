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

        public function create(array $etudiant):bool{
            try{
                $stmt = $this->conn->prepare("INSERT INTO etudiants (nom, prenom, sexe, adresse, tel, dateNaissance, filiere, annee, typeBac) VALUES
                    (?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$etudiant['nom'],$etudiant['prenom'],$etudiant['sexe'],$etudiant['adresse'],$etudiant['tel'],$etudiant['dateNaissance'],$etudiant['filiere'],$etudiant['annee'],$etudiant['typeBac']]);
                return true;
            }
            catch(PDOException $e){
                throw new PDOException("Oups, une erreur est survenue!!");
            }
        }

        public function delete(int $id):void{
            try{
                $stmt = $this->conn->prepare("DELETE FROM etudiants WHERE matricule = :id");
                $stmt->execute([':id' => $id]);
            }
            catch(PDOException $e){
                throw new PDOException("Erreur lors de la suppression de l’étudiant.");
            }
        }

        public function find(int $id){
            try{
                $stmt = $this->conn->prepare("SELECT * FROM etudiants WHERE matricule = :id");
                $stmt->execute([':id' => $id]);
                return $stmt->fetch();
            }
            catch(PDOException $e){
                throw new PDOException("matricule invalide!!!");
            }
        }

        public function update($data){
            try{
                $stmt = $this->conn->prepare("UPDATE etudiants SET nom = :nom, prenom = :prenom, sexe = :sexe, adresse = :adresse, tel = :tel, dateNaissance = :dateNaissance, filiere = :filiere, annee = :annee, typeBac = :typeBac
                    WHERE matricule = :matricule"
                );
                $stmt->execute(['nom' => $data['nom'], 'prenom' => $data['prenom'], 'sexe' => $data['sexe'], 'adresse' => $data['adresse'], 'tel' => $data['tel'], 'dateNaissance' => $data['dateNaissance'], 'filiere' => $data['filiere'], 'annee' => $data['annee'], 'typeBac' => $data['typeBac'], 'matricule' => $data['matricule'],]);
            }
            catch(PDOException $e){
                throw new PDOException("une Erreur est survenue lors de la modification");
            }
        }
    }