<?php
    session_start();
    require_once "Database.php";
    require_once "Etudiant.php";

    $instance = new Etudiant();
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    if ($id > 0) {
        try {
            $etudiant = $instance->find($id);
            if(!$etudiant){
                throw new Exception("Étudiant introuvable!!!");
            }

            if ($_SERVER['REQUEST_METHOD'] === "POST") {
                $data = [
                    'matricule' => intval($_POST['matricule']),
                    'nom' => $_POST['nom'],
                    'prenom' => $_POST['prenom'],
                    'sexe' => $_POST['sexe'],
                    'adresse' => $_POST['adresse'],
                    'tel' => $_POST['tel'],
                    'dateNaissance' => $_POST['dateNaissance'],
                    'filiere' => $_POST['filiere'],
                    'annee' => $_POST['annee'],
                    'typeBac' => $_POST['typeBac']
                ];

                try {
                    $instance->update($data);
                    $_SESSION['succes'] = "Étudiant N° {$data['matricule']} modifié avec succès";
                } catch (PDOException $e) {
                    $_SESSION['erreur'] = $e->getMessage();
                }

                header('Location: dashboard.php');
                exit;
            }
        }
        catch (Exception $e) {
            $_SESSION['erreur'] = $e->getMessage();
            header('Location: dashboard.php');
            exit;
        }
    } else {
        $_SESSION['erreur'] = "Matricule invalide !";
        header('Location: dashboard.php');
        exit;
    }
    
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un étudiant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-3">
    <div class="card card-body">
        <form action="<?= htmlspecialchars($_SERVER['PHP_SELF'])."?id=".$id; ?>" method="POST">
            <input type="hidden" name="matricule" value="<?= $etudiant->matricule; ?>">
            <h3 class="text-center fw-bold mb-3">
                <i class="fa fa-user-plus"></i> Modifier l'étudiant N° <?= $etudiant->matricule; ?>
            </h3>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control" value="<?= $etudiant->nom; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Prénom</label>
                    <input type="text" name="prenom" class="form-control" value="<?= $etudiant->prenom; ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Sexe</label>
                    <select name="sexe" class="form-select" required>
                        <option value="">Choisir</option>
                        <option value="H" <?= ($etudiant->sexe === 'H') ? 'selected' : ''; ?>>Homme</option>
                        <option value="F" <?= ($etudiant->sexe === 'F') ? 'selected' : ''; ?>>Femme</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Date de naissance</label>
                    <input type="date" name="dateNaissance" class="form-control" value="<?= $etudiant->dateNaissance; ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Téléphone</label>
                    <input type="text" name="tel" class="form-control" value="<?= $etudiant->tel; ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Adresse</label>
                    <textarea name="adresse" class="form-control" rows="2"><?= $etudiant->adresse; ?></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Filière</label>
                    <select name="filiere" class="form-select" required>
                        <option value="">Choisir</option>
                        <option value="DWFS" <?= ($etudiant->filiere === 'DWFS') ? 'selected' : ''; ?>>DWFS</option>
                        <option value="MI" <?= ($etudiant->filiere === 'MI') ? 'selected' : ''; ?>>MI</option>
                        <option value="PME" <?= ($etudiant->filiere === 'PME') ? 'selected' : ''; ?>>PME</option>
                        <option value="ENGER" <?= ($etudiant->filiere === 'ENGER') ? 'selected' : ''; ?>>ENGER</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Année</label>
                    <select name="annee" class="form-select" required>
                        <option value="">Choisir</option>
                        <option value="1er" <?= ($etudiant->annee === '1er') ? 'selected' : ''; ?>>1ère année</option>
                        <option value="2eme" <?= ($etudiant->annee === '2eme') ? 'selected' : ''; ?>>2ème année</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Type de Bac</label>
                    <select name="typeBac" class="form-select" required>
                        <option value="">Choisir</option>
                        <option value="SM" <?= ($etudiant->typeBac === 'SM') ? 'selected' : ''; ?>>SM</option>
                        <option value="PC" <?= ($etudiant->typeBac === 'PC') ? 'selected' : ''; ?>>PC</option>
                        <option value="SVT" <?= ($etudiant->typeBac === 'SVT') ? 'selected' : ''; ?>>SVT</option>
                    </select>
                </div>
                <div class="col-12 d-flex justify-content-end gap-2 mt-3">
                    <a href="dashboard.php" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-dark">Modifier</button>
                </div>
            </div>
        </form>
    </div>
</div>
</body>
</html>
