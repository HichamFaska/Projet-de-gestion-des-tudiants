<?php
    require_once "Database.php";
    require_once "Etudiant.php";

    $etudiantStmt = (new Etudiant())->all();

    $xml = new DOMDocument('1.0', 'UTF-8');
    $xml->formatOutput = true;

    $racine = $xml->createElement('etudiants');
    $xml->appendChild($racine);
    while($tabetudiant = $etudiantStmt->fetch()){
        $etudiant = $xml->createElement('etudiant');
        $etudiant->setAttribute('matricule', $tabetudiant->matricule);
        $identite = $xml->createElement("identite");
        $nom = $xml->createElement('nom', $tabetudiant->nom);
        $prenom = $xml->createElement('prenom', $tabetudiant->prenom);
        $sexe = $xml->createElement('sexe', $tabetudiant->sexe);
        $dateNaissance = $xml->createElement('dateNaissance', $tabetudiant->dateNaissance);
        
        $identite->appendChild($nom);
        $identite->appendChild($prenom);
        $identite->appendChild($sexe);
        $identite->appendChild($dateNaissance);

        $etudiant->appendChild($identite);


        $coordonnees = $xml->createElement('coordonnees');
        $adresse = $xml->createElement('adresse',$tabetudiant->adresse);
        $tel = $xml->createElement('telephone',$tabetudiant->tel);
        
        $coordonnees->appendChild($adresse);
        $coordonnees->appendChild($tel);

        $etudiant->appendChild($coordonnees);

        $idenScolaire = $xml->createElement('identiteScolaire');
        $filiere = $xml->createElement('filiere', $tabetudiant->filiere);
        $annee = $xml->createElement('annee', $tabetudiant->annee);
        $typeBac = $xml->createElement('typeBac', $tabetudiant->typeBac);

        $idenScolaire->appendChild($filiere);
        $idenScolaire->appendChild($annee);
        $idenScolaire->appendChild($typeBac);

        $etudiant->appendChild($idenScolaire);
        $racine->appendChild($etudiant);
    }
    
    header('Content-Type: application/xml; charset=UTF-8');
    header('Content-Disposition: attachment; filename="etudiants.xml"');
    header('Cache-Control: no-cache, must-revalidate');
    header('Pragma: no-cache');
    
    header('Refresh: 1; url=dashboard.php');
    echo $xml->saveXML();
    exit;