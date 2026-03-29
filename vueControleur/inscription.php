<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title>Vérification et inscription ou non à la newsletter</title>
    </head>
    <body>
        <?php
        include_once '../modele/mesFonctionsAccesAuxDonnees.php';
        //récupération des valeurs stockées par le serveur Web 
        //suite à l'envoi par la méthode POST 
        //des valeurs saisies dans le formulaire
       // var_dump($_POST);
        $mailAbonne = htmlspecialchars(trim($_POST['eMail'])); //correspondance avec le name dans le formuaire...
        
        if ($mailAbonne == $_POST['eMail'])
        {
             $formatMailOk=true;
        }
        else
        {
            $formatMailOk=false;
            echo 'tentative d\'injection de type XSS - login refusé';
        }
        
        if ($formatMailOk){
        $paysAbonne = $_POST['pays']; //correspondance avec le name dans le formuaire...
        $periodiciteAbonne = $_POST['periode']; //correspondance avec le name dans le formuaire...
        
        $mailAbonne=trim($mailAbonne); //nécessaire uniquement pour saisie dans zone de texte
        
         $lePdo = connexionBDD();
         $nbCarMaxLogin = tailleChamps($lePdo);
         if(strlen($mailAbonne)>$nbCarMaxLogin){
                 echo 'Le login ne peut contenir plus de '.$nbCarMaxLogin.'<br/>';
                $formatMailOk=false;
                
            }
        else {
            
             $formatMailOk = filter_var($mailAbonne, FILTER_VALIDATE_EMAIL);
        }
        
        
        if ($formatMailOk){
         
          if (testMail($lePdo, $mailAbonne)== false){
                  inscritAbonne($lePdo, $mailAbonne, $paysAbonne, $periodiciteAbonne);
                  echo "inscription confirmée. Vous recevrez bientôt notre newsletter";
          }
              else {
                  echo "vous êtes déjà inscrit à notre newsletter";
              }
       }
       else {
           echo "votre saisie ne correspond pas à un format de mail valide";
       }
        }
        ?>
    </body>
</html>
