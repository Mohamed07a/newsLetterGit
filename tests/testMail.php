<?php
//on insère le fichier qui contient les fonctions
include_once '../modele/mesFonctionsAccesAuxDonnees.php';

//appel de la fonction qui permet de se connecter à la base de données
$lePdo = connexionBDD();

var_dump(testMail($lePdo, 'toto@gmail.com')); //cas où mail existe

var_dump(testMail($lePdo, 't@gmail.com')); //cas où mail n'existe pas
