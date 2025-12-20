<?php
    require_once "Database.php";
    require_once "Etudiant.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des étudiants BTS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <script src="assets/main.js" defer></script>
</head>
<body>
<div class="container my-3">
    <div class="card card-body my-2">
        <div class="d-flex justify-content-between align-items-center my-3">
            <h3 class="fw-bold"><i class="fa fa-user"></i> Liste des étudiants du BTS</h3>
            <div class="d-flex gap-2">
                <a class="btn btn-sm btn-dark text-white" href="addStudiant.php"><i class="fa fa-plus"></i></a>
                <a class="btn btn-sm btn-dark text-white" href="export.php"><i class="fa fa-file-export"></i> Exporter</a>
                <a class="btn btn-sm btn-dark text-white" href="download.php"><i class="fa fa-download"></i></a>
            </div>
        </div>

        <!-- Champ de recherche -->
        <div class="mb-3">
            <input type="text" id="searchInput" class="form-control" placeholder="Rechercher un étudiant...">
        </div>

        <!-- Tableau -->
        <div class="table-responsive">
            <table class="table table-sm table-hover" id="students-table">
                <thead>
                    <tr>
                        <th>Numéro</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Date de naissance</th>
                        <th>Filière</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Les résultats seront injectés ici via AJAX -->
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
