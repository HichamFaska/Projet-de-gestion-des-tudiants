<?php
    require_once "Database.php";
    require_once "Etudiant.php";
    require_once "fpdf/fpdf.php";
    require_once "Pdf.php";

    $etudiantStmt = (new Etudiant())->all();
    $pdf = new Pdf();
    $pdf->SetFont('Arial','B',10);
    $pdf->AliasNbPages();
    function addligne($tabEtudiant){
        global $pdf;
        $pdf->SetTextColor(0,0,0);
        $pdf->Cell(7, 10, iconv('UTF-8', 'ISO-8859-1', $tabEtudiant->matricule), 1, 0, 'C');
        $pdf->Cell(20, 10, iconv('UTF-8', 'ISO-8859-1', $tabEtudiant->nom), 1, 0, 'C');
        $pdf->Cell(20, 10, iconv('UTF-8', 'ISO-8859-1', $tabEtudiant->prenom), 1, 0, 'C');
        $pdf->Cell(10, 10, iconv('UTF-8', 'ISO-8859-1', $tabEtudiant->sexe), 1, 0, 'C');
        $pdf->Cell(53, 10, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $tabEtudiant->adresse), 1, 0, 'C');
        $pdf->Cell(23, 10, iconv('UTF-8', 'ISO-8859-1', $tabEtudiant->tel), 1, 0, 'C');
        $pdf->Cell(20, 10, iconv('UTF-8', 'ISO-8859-1', $tabEtudiant->dateNaissance), 1, 0, 'C');
        $pdf->Cell(15, 10, iconv('UTF-8', 'ISO-8859-1', $tabEtudiant->filiere), 1, 0, 'C');
        $pdf->Cell(12, 10, iconv('UTF-8', 'ISO-8859-1', $tabEtudiant->annee), 1, 0, 'C');
        $pdf->Cell(10, 10, iconv('UTF-8', 'ISO-8859-1', $tabEtudiant->typeBac), 1, 1, 'C');

    }
    function entete(){
        global $pdf;
        $pdf->AddPage();
        $pdf->SetY(35);
        $pdf->SetFillColor(178, 184, 195);
        $pdf->SetTextColor(255,255,255);
        $pdf->Cell(7, 10, iconv('UTF-8', 'ISO-8859-1', 'N°'), 1, 0, 'C', true);
        $pdf->Cell(20, 10, iconv('UTF-8', 'ISO-8859-1', 'Nom'), 1, 0, 'C',true);
        $pdf->Cell(20, 10, iconv('UTF-8', 'ISO-8859-1', 'Prenom'), 1, 0, 'C',true);
        $pdf->Cell(10, 10, iconv('UTF-8', 'ISO-8859-1', 'Sexe'), 1, 0, 'C',true);
        $pdf->Cell(53, 10, iconv('UTF-8', 'ISO-8859-1', 'Adresse'), 1, 0, 'C',true);
        $pdf->Cell(23, 10, iconv('UTF-8', 'ISO-8859-1', 'Tel'), 1, 0, 'C',true);
        $pdf->Cell(20, 10, iconv('UTF-8', 'ISO-8859-1', 'Naissance'), 1, 0, 'C',true);
        $pdf->Cell(15, 10, iconv('UTF-8', 'ISO-8859-1', 'Filiere'), 1, 0, 'C',true);
        $pdf->Cell(12, 10, iconv('UTF-8', 'ISO-8859-1', 'Année'), 1, 0, 'C',true);
        $pdf->Cell(10, 10, iconv('UTF-8', 'ISO-8859-1', 'Bac'), 1, 1, 'C',true);
    }

    $ligne = 1;
    entete();
    while($tabEtudiant = $etudiantStmt->fetch()){
        if($ligne > 22){
            entete();
            $ligne = 1;
        }
        else{
            addligne($tabEtudiant);
            $ligne++;
        }
    }

    $pdf->Output('D', 'Liste des etudiants.pdf');