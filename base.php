<?php

$connection = new SQLITE3 ("urkim.db");

$connection -> exec("CREATE TABLE IF NOT EXISTS utilisateur ( 
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                username VARCHAR(25) NOT NULL,
                motdepasse VARCHAR (25) NOT NULL)");

$connection -> exec ("CREATE TABLE IF NOT EXISTS etudiant (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                Matricule_etudiant  VARCHAR (25),
                nom_etudiant VARCHAR(25) NOT NULL,
                postnom_etudiant VARCHAR (25),
                prenom_etudiant VARCHAR (25),
                sexe_etudiant VARCHAR (15),
                DateNaissance DATE,
                adresse_etudiant VARCHAR (25),
                telephone_etudiant VARCHAR (25))
");  

?>

