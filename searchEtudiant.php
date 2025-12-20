<?php
    require_once "Database.php";
    require_once "Etudiant.php";

    $search = isset($_GET['search']) ? $_GET['search'] : '';

    if($search != ''){
        $etudiantStmt = (new Etudiant())->search($search);
    } else {
        $etudiantStmt = (new Etudiant())->all();
    }

    $hasContent = false;

    while($tabEtudiant = $etudiantStmt->fetch(PDO::FETCH_OBJ)){
        $hasContent = true;
        echo "<tr>
                <td>{$tabEtudiant->matricule}</td>
                <td>{$tabEtudiant->nom}</td>
                <td>{$tabEtudiant->prenom}</td>
                <td>{$tabEtudiant->dateNaissance}</td>
                <td>{$tabEtudiant->filiere}</td>
                <td>
                    <a class='btn btn-sm btn-dark text-white' href='show.php?id={$tabEtudiant->matricule}'><i class='fa fa-eye'></i></a>
                    <a class='btn btn-sm btn-dark text-white' href='edit.php?id={$tabEtudiant->matricule}' ><i class='fa fa-edit'></i></a>
                    <a class='btn btn-sm btn-dark text-white' href='delete.php?id={$tabEtudiant->matricule}' onclick=\"return confirm('Voulez-vous vraiment supprimer ?');\"><i class='fa fa-trash'></i></a>
                </td>
            </tr>";
    }

    if(!$hasContent){
        echo "<tr><td colspan='6' class='text-center py-3'>Aucun étudiant</td></tr>";
    }
