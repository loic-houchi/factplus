<?php

	/***********Gestion des services**************/
	require_once 'service.php';
	/***********Fin Gestion des services**************/

	/*************Gestion des erreurs*************/
      if(isset($_SESSION['error'] )== true){
      $package->getErrorMessage($_SESSION['error']);
      unset($_SESSION['error']);
      }
      /*************Fin Gestion des erreurs*******/

      
	/*************Gestion des profils*************/
	if(isset($_SESSION['profil'] )!= true){
		$_SESSION['error']= array(
			'type' => 'danger',
			'message' => 'Tentative de connexion malveillante.'
		);
      header('Location:index.php');
      }
     /*************Fin Gestion des profils*************/


	/***********Gestion de la vue*****************/
	$view = null;
	if(isset($_GET['view']) == true){
		$view = $_GET['view'];
	}
	/***********Fin Gestion de la vue*****************/

?>

<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" type="text/css" href="css/fontawesome.css"/>
	<link rel="stylesheet" type="text/css" href="css/style.css"/>
	<title>FactPlus</title>
</head>
<body>
		<section id="app_menu">
			<div id="profil">
				<span>FactPlus</span>
				<br />
				<p>
					Salut, FERNAND
				</p>
				<a href="app.php?view=profil" title="mon compte">
					<i class="fas fa-user"></i>
				</a>
				<a href="controller/deconnexionController.php" title="deconexion">
					<i class="fas fa-sign-out-alt"></i>
				</a>
			</div>
			<hr>

			<div id="menu">
				<a href="app.php?view=dashboard">
					<i class="fas fa-tachometer-alt"></i>
					<span>Tableau de bord</span>
				</a>
				<br />
				<a href="app.php?view=commande">
					<i class="fas fa-toolbox"></i>
					<span>Gestion des commandes</span>
				</a>
				<br />

				<a href="app.php?view=article">
					<i class="fas fa-cart-plus"></i>
					<span>Gestion des articles</span>
				</a>
				<br />
				<a href="app.php?view=user">
					<i class="fas fa-users"></i>
					<span>Gestion des utilisateurs</span>
				</a>
			</div>
		</section>

		<section id="app_container">
			<div id="app_notify">
				<span id="hide_menu">
					<i class="fas fa-bars"></i>
				</span>

				<a href="#">
					<i class="fas fa-bell"></i>
					<sup>4</sup>
				</a>
				&nbsp;
				<a href="controller/deconnexionController.php">
					<i class="fas fa-sign-out-alt"></i>
				</a>
			</div>

			<div id="app_module">
			<?php 
				if ($view == null || $view == 'dashboard') {
					include('view/dashboard.php');
				}
				else if ($view == 'profil' ) {
					include('view/profil.php');
				}
				else if ($view == 'user' ) {
					include('view/user/index.php');
				}
				else if ($view == 'create_user' ) {
					include('view/user/create.php');
				}
				else if ($view == 'update_user' ) {
					include('view/user/update.php');
				}
				else if ($view == 'article' ) {
					include('view/article/index.php');
				}
				else if ($view == 'create_article' ) {
					include('view/article/create.php');
				}
				else if ($view == 'update_article' ) {
					include('view/article/update.php');
				}
				else if ($view == 'commande' ) {
					include('view/commande/index.php');
				}
				else if ($view == 'create_commande' ) {
					include('view/commande/create.php');
				}
				else if ($view == 'update_commande' ) {
					include('view/commande/update.php');
				}
			 ?>
			 </div>
		</section>


		<section id="app_footer">
			copyright &copy; 2023 | FactPlus 1.0
		</section>

	<script type="text/javascript" src="js/script.js"></script>
</body>
</html>