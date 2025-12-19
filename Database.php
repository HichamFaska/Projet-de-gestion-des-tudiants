<?php
    class Database{
        private string $host = "localhost";
        private int $port = 3308;
        private string $password = "faska";
        private String $user = "root";
        private String $dbname = "bts_db";
        private PDO $conn;
        private static ?Database $instance = null;

        private function __construct(){
            try{
                $this->conn = new PDO("mysql:host={$this->host};port={$this->port};dbname={$this->dbname}", $this->user, $this->password);
                $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
            }
            catch(PDOException $e){
                die("Erreur de connexion!!!");
            }
        }

        public static function getInstance():self{
            if(self::$instance === null){
                self::$instance = new Database();
            }
            return self::$instance;
        }

        public function getConnexion():PDO{
            return $this->conn;
        }
    }