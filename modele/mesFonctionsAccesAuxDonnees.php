<?php

function connexionBDD()
{
$bdd = 'mysql:host=localhost;dbname=newsletter';
$user ='root';
$password = '';
try {
   
    $ObjConnexion=new PDO($bdd,$user,$password,array(
           PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
}
 catch (PDOException $e)
 {
     echo $e->getMessage();
 }
return $ObjConnexion;
}

function deconnexionBDD($cnx)
{
    $cnx=null;
}


function inscritAbonne($pdo, $email, $pays, $periodicite)
{
   
    $pdoStatement = $pdo->prepare("INSERT INTO abonnes VALUES (null, :leMail, :lePays, now(), :laPeriodicite)");
    $bv1 = $pdoStatement->bindValue(':leMail', $email);
    $bv2 = $pdoStatement->bindValue(':lePays', $pays);
    $bv3 = $pdoStatement->bindValue(':laPeriodicite', $periodicite);
//    var_dump($bv1);
//    var_dump($bv2);
//    var_dump($bv3);
    $execution = $pdoStatement->execute();
    return $execution;
    
}

function testMail($pdo, $email){
    $pdoStatement = $pdo->prepare("SELECT count(*) as nbMail FROM abonnes WHERE email = :leMail");
    $bv1 = $pdoStatement->bindValue(':leMail', $email);
   // var_dump($bv1);
    $execution = $pdoStatement->execute();
    $resultatRequete = $pdoStatement->fetch();
    if ($resultatRequete['nbMail']==0)
        $mailTrouve = false;
    else
        $mailTrouve=true;
    
    return $mailTrouve;
}


function getLesPays($pdo){
    $pdoStatement = $pdo->prepare("SELECT id, nom FROM pays ORDER BY nom");
    $execution = $pdoStatement->execute();
    $resultatRequete = $pdoStatement->fetchAll();
    return $resultatRequete;
}

function tailleChamps($pdo){
    
//  $pdoStatement = $pdo->prepare("SELECT id, nom FROM pays ORDER BY nom");
//    $execution = $pdoStatement->execute();
//   $infosID=$pdoStatement->getColumnMeta(0);
//     var_dump($infosID);
//    var_dump($infosID['native_type']);
//
//   $infosNom = $pdoStatement->getColumnMeta(1);
//   var_dump($infosNom);
//   var_dump($execution);
    
    
     $pdoStatement = $pdo->prepare("SELECT CHARACTER_MAXIMUM_LENGTH FROM INFORMATION_SCHEMA.COLUMNS
WHERE table_name = 'abonnes' AND COLUMN_NAME = 'email'");
    $execution = $pdoStatement->execute();
$leResultat = $pdoStatement->fetch();
      
      return $leResultat['CHARACTER_MAXIMUM_LENGTH'];
 
      
       
       
}
?>

