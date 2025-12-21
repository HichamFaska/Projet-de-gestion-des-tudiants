<?php
    require_once "Database.php";
    require_once "Etudiant.php";
    session_start();

    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    if($id > 0){
        try{
            $etudiant = (new Etudiant())->find($id);
        }
        catch(PDOException $e){
            $_SESSION['erreur'] = $e->getMessage();
            header('Location: dashboard.php');
            exit;
        }
    }
    else{
        $_SESSION['erreur'] = "matricule invalide!!!";
        header('Location: dashboard.php');
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">
                            <i class="fa fa-user"></i>
                            Détails de l’étudiant N° <?= $etudiant->matricule; ?>
                        </h5>
                    </div>

                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Nom :</strong> <?= htmlspecialchars($etudiant->nom); ?>
                            </div>
                            <div class="col-md-6">
                                <strong>Prénom :</strong> <?= htmlspecialchars($etudiant->prenom); ?>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-3">
                                <strong>Sexe :</strong>
                                <?= ($etudiant->sexe === 'H') ? 'Homme' : 'Femme'; ?>
                            </div>
                            <div class="col-md-5">
                                <strong>Date de naissance :</strong>
                                <?= $etudiant->dateNaissance; ?>
                            </div>
                            <div class="col-md-4">
                                <strong>Téléphone :</strong>
                                <?= htmlspecialchars($etudiant->tel); ?>
                            </div>
                        </div>

                        <div class="mb-3">
                            <strong>Adresse :</strong><br>
                            <?= nl2br(htmlspecialchars($etudiant->adresse)); ?>
                        </div>

                        <hr>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong>Filière :</strong>
                                <?= $etudiant->filiere; ?>
                            </div>
                            <div class="col-md-4">
                                <strong>Année :</strong>
                                <?= $etudiant->annee; ?>
                            </div>
                            <div class="col-md-4">
                                <strong>Type de Bac :</strong>
                                <?= $etudiant->typeBac; ?>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer text-end">
                        <a href="dashboard.php" class="btn btn-secondary">
                            <i class="fa fa-arrow-left"></i> Retour
                        </a>
                        <a href="edit.php?id=<?= $etudiant->matricule; ?>" class="btn btn-dark">
                            <i class="fa fa-edit"></i> Modifier
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
    