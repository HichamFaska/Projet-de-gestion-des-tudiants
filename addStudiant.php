<?php
    require_once "Database.php";
    require_once "Etudiant.php";
    session_start();
    
    if($_SERVER['REQUEST_METHOD'] === "POST"){
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $sexe = $_POST['sexe'];
        $adresse = $_POST['adresse'];
        $tel = $_POST['tel'];
        $dateNaissance = $_POST['dateNaissance'];
        $filiere = $_POST['filiere'];
        $annee = $_POST['annee'];
        $typeBac = $_POST['typeBac'];

        try{
            $succes = (new Etudiant())->create(compact('nom','prenom', 'sexe', 'adresse', 'tel', 'dateNaissance', 'filiere', 'annee', 'typeBac'));
            if($succes){
                $_SESSION['succes'] = "Étudions ajouté avec succès";
            }
        }
        catch(PDOException $e){
            $_SESSION['erreur'] = $e->getMessage(); 
        }

        header('location: dashboard.php');
        exit;
    }