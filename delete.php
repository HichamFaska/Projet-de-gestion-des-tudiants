<?php
    require_once "Database.php";
    require_once "Etudiant.php";
    session_start();

    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    if($id > 0){
        try{
            $succes = (new Etudiant())->delete($id);
            $_SESSION['succes'] = "Étudiant supprimé avec succès";
        }
        catch(PDOException $e){
            $_SESSION['erreur'] = $e->getMessage();
        }
    }
    else {
        $_SESSION['error'] = "Identifiant étudiant invalide.";
    }

    header('Location: dashboard.php');
    exit;
    