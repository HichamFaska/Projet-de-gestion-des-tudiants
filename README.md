# Gestion des Étudiants – BTS

Application web développée en **PHP (PDO)** permettant la gestion des étudiants du BTS.

## Fonctionnalités
- Affichage de la liste des étudiants
- Ajout d'un étudiant (modal Bootstrap)
- Modification des informations d'un étudiant
- Suppression d'un étudiant
- Recherche en temps réel (AJAX)
- Affichage détaillé d'un étudiant
- Export des étudiants en XML
- Génération de la liste des étudiants en PDF

## Technologies utilisées
- PHP (PDO)
- MySQL
- Bootstrap 5
- Font Awesome
- JavaScript (AJAX)
- FPDF

## Structure du projet
/assets → fichiers JS
/fpdf → bibliothèque FPDF
Database.php → la class de connexion à la base de données
Etudiant.php → classe model Étudiant
dashboard.php → page principale
add.php → ajout d'un étudiant
edit.php → modification d'un étudiant
show.php → affichage d'un étudiant
delete.php → suppression
export.php → export XML
download.php → génération PDF
Pdf.php → classe PDF héritant de FPDF
searchEtudiant.php → recherche AJAX


## Installation
1. executer le fichier `bts_db.sql` dans SGBDR mysql
2. Configurer les accès dans `Database.php`
3. Lancer le projet sur un serveur local (WAMP/XAMPP)

## Auteur
Projet réalisé dans le cadre de pratiquer les commandes git