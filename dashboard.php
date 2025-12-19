<?php
    require_once "Database.php";
    require_once "Etudiant.php";

    $etudiantStmt = (new Etudiant())->all();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class = "container my-3">
        <div class = "card card-body my-2">
            <div class = "d-flex justify-content-between align-items-center my-3">
                <h3 class = "fw-bold"><i class="fa fa-user"></i> Liste des etudiant du BTS</h3>
                <div class = "d-flex justify-content-between align-items-center gap-2">
                    <a class = "btn btn-sm btn-dark text-white" href="addStudiant.php"><i class="fa fa-plus"></i></a>
                    <a class="btn btn-sm btn-dark text-white" href="export.php" title="Exporter">Exporter <i class="fa fa-file-export"></i></a>
                    <a class = "btn btn-sm btn-dark text-white" href="download.php"><i class="fa fa-download"></i></a>
                </div>
            </div>
            <div class = "table-responsive">
                <table class = "table table-sm table-hover">
                    <thead>
                        <tr>
                            <th>Numéro</th>
                            <th>Nom</th>
                            <th>Prenom</th>
                            <th>Date de naissance</th>
                            <th>filiére</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $hasContent = false; ?>
                        <?php while($tabEtudiant = $etudiantStmt->fetch()): ?>
                            <?php $hasContent = true; ?>
                            <tr>
                                <td><?= $tabEtudiant->matricule; ?></td>
                                <td><?= $tabEtudiant->nom; ?></td>
                                <td><?= $tabEtudiant->prenom; ?></td>
                                <td><?= $tabEtudiant->dateNaissance; ?></td>
                                <td><?= $tabEtudiant->filiere; ?></td>
                                <td>
                                    <a class = "btn btn-sm btn-dark text-white" href="show.php"><i class="fa fa-eye"></i></a>
                                    <a class = "btn btn-sm btn-dark text-white" href="edit.php"><i class="fa fa-edit"></i></a>
                                    <a class = "btn btn-sm btn-dark text-white" href="delete.php"><i class="fa fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        <?php if(!$hasContent): ?>
                            <tr>
                                <td colspan="100%" class = "text-center py-3">Aucun étudiant</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>