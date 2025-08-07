
<!-- Les variables supers globales en PHP sont : _GET et _POST pour la soummission des formulaires et _SESSION pour les sessions -->

<?php 

      require_once 'service.php';

      /*************Gestion des erreurs*************/
      if(isset($_SESSION['error'] )== true){
      $package->getErrorMessage($_SESSION['error']);
      unset($_SESSION['error']);
      }
      /*************Fin Gestion des erreurs************/

 ?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">	
	<link rel="stylesheet" type="text/css" href="css/fontawesome.css"/>
	<link rel="stylesheet" type="text/css" href="css/connexion.css"/>
	<title> FactPlus - Connexion</title>

</head>
<body>
	<section id="app_container">
		<div id="app_logo">
			FactPlus
			<div>
				Factures pour tous.
			</div>
		</div>
      <br /><br >
      <div id="app_connexion">
         	<form name="form_connexion" id="form_connexion" method="POST" action="controller/connexionController.php">
         		<fieldset>
         			<legend>Connectez-vous!!!</legend>

         			<p class="field">
         				<label for="username">Nom d'utilisateur</label>
         				<br />
         				<input type="text" name="username" id="username" required />
         			</p>
         			<p class="field">
         				<label for="password">Mot de passe</label>
         				<br />
         				<input type="password" name="password" id="password" required />
         			</p>
         			<p class="buttons">
         				<input type="submit" name="connexion" value="connexion" id="connexion" />
         			</p>

         		</fieldset>
         	</form>
         </div>
	</section>

</body>
</html>