<?php
//on insère le fichier qui contient les fonctions
include_once '../modele/mesFonctionsAccesAuxDonnees.php';

//appel de la fonction qui permet de se connecter à la base de données
$lePdo = connexionBDD();

var_dump(inscritAbonne($lePdo, 'toto@gmail.com', 1, 4));
