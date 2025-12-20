<?php
    require_once "Database.php";
    require_once "Etudiant.php";
    session_start();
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
    <?php if(isset($_SESSION['succes'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa fa-check-circle me-2"></i><?= $_SESSION['succes']; unset($_SESSION['succes']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['erreur'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa fa-exclamation-triangle me-2"></i><?= $_SESSION['erreur']; unset($_SESSION['erreur']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <div class="card card-body my-2">
        <div class="d-flex justify-content-between align-items-center my-3">
            <h3 class="fw-bold"><i class="fa fa-user"></i> Liste des étudiants du BTS</h3>
            <div class="d-flex gap-2">
                <button class="btn btn-sm btn-dark text-white" data-bs-toggle="modal" data-bs-target="#addEtudiantModal" ><i class="fa fa-plus"></i></button>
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

<!-- boite modal pour ajouter un etudiant  -->
    <div class="modal fade" id="addEtudiantModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">

                <form action="addStudiant.php" method="POST">

                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fa fa-user-plus"></i> Ajouter un étudiant
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">Nom</label>
                                <input type="text" name="nom" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Prénom</label>
                                <input type="text" name="prenom" class="form-control" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Sexe</label>
                                <select name="sexe" class="form-select" required>
                                    <option value="">Choisir</option>
                                    <option value="H">Homme</option>
                                    <option value="F">Femme</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Date de naissance</label>
                                <input type="date" name="dateNaissance" class="form-control">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Téléphone</label>
                                <input type="text" name="tel" class="form-control">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Adresse</label>
                                <textarea name="adresse" class="form-control" rows="2"></textarea>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Filière</label>
                                <select name="filiere" class="form-select" required>
                                    <option value="">Choisir</option>
                                    <option value="DWFS">DWFS</option>
                                    <option value="MI">MI</option>
                                    <option value="PME">PME</option>
                                    <option value="ENGER">ENGER</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Année</label>
                                <select name="annee" class="form-select" required>
                                    <option value="">Choisir</option>
                                    <option value="1er">1ère année</option>
                                    <option value="2eme">2ème année</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Type de Bac</label>
                                <select name="typeBac" class="form-select" required>
                                    <option value="">Choisir</option>
                                    <option value="SM">SM</option>
                                    <option value="PC">PC</option>
                                    <option value="SVT">SVT</option>
                                </select>
                            </div>

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Annuler
                        </button>
                        <button type="submit" class="btn btn-dark">
                            Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
