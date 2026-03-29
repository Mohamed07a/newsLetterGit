<!DOCTYPE html>
<html lang="fr">
<head>
    <title>TP newsletter</title>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <link href="../styles/stylesNewsLetter.css" rel="stylesheet" type="text/css" />
</head>
<body>
<form name="inscription" id="inscription" method="post" action="inscription.php">
    <div id="titreForm">Inscription à notre Newsletter</div>
    <div id="corpForm">
	<fieldset id="coordonnees"><br />
	<p>
            <label for="eMail" title="Veuillez saisir votre adresse email" class="oblig">* e-Mail :</label>
            <input type="text" name="eMail" id="eMail" title="Veuillez saisir votre adresse e-mail" />
            <a href="#" class="aide" title="Votre adresse e-mail ne sera pas utilisée à des fins commerciales">
                <img src="../img/icon_help.gif" alt="icone d'aide"/>
            </a>
	</p>
	<p>
            <label for="pays" title="Veuillez choisir votre pays" class="oblig">* Pays :</label>
            <select id="pays" name="pays" title="Veuillez choisir votre pays">
                <?php
                include_once '../modele/mesFonctionsAccesAuxDonnees.php';
                $lePdo = connexionBDD();
                $lesPays = getLesPays($lePdo);
                
                foreach($lesPays as $unPays){
                    echo '<option value="'.$unPays['id'].'">'.$unPays['nom'].'</option>';
                }
                ?>
	    </select>
	</p>
	</fieldset>
	<br />
	<fieldset id="periodicite"> <legend>Périodicité</legend>
	<span class="legende">Choisissez la fréquence à laquelle vous souhaitez recevoir notre newsletter :</span>
	<p>
            <input type="radio" name="periode" id="periodeH" value="52" checked="checked" />
            <label for="periodeH" title="Notre newsletter vous sera envoyée toutes les semaines">Newsletter hebdomadaire</label>
            <br />
            <input type="radio" name="periode" id="periodeM" value="12" />
            <label for="periodeM" title="Notre newsletter vous sera envoyée tous les mois">Newsletter mensuelle</label>
            <br />
            <input type="radio" name="periode" id="periodeT" value="4" />
            <label for="periodeT" title="Notre newsletter vous sera envoyée tous les trimestres">Newsletter trimestrielle</label>
	</p>
	</fieldset>
        <br />
	<em>* Champs obligatoires</em>
    </div>
    <div id="piedForm">
			<input type="submit" name="valid" id="valid" value="S'inscrire" />
    </div>
</form>
    
</body>
</html>


	

