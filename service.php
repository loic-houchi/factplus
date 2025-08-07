<?php 
	
	session_start(); //permet d'utiliser les sessions dans tous les fichiers ou 'service.php 'a ete appellé.

	require_once 'model/ArticleDB.php';
	require_once 'model/CommandeDB.php';
	require_once 'model/UserDB.php';
	require_once 'Package.php';

	$articledb= new ArticleDB();
	$commandedb= new CommandeDB();
	$userdb= new UserDB();
	$package= new Package();

 ?>