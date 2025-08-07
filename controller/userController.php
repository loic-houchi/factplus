<?php 
	require_once '../service.php';
	$action=$_GET['action'];

	if ($action == 'create') {
		$nom= $_POST['nom'];
		$telephone= $_POST['telephone'];
		$adresse= $_POST['adresse'];
		$username=$_POST['username'];
		$password=$_POST['password'];
		$role= $_POST['role'];



		$userdb->create($nom, $telephone, $adresse, $username, $password, $role);

		$_SESSION['error']= array(
			'type' => 'success',
			'message' => 'Utilisateur ajouté avec succes.'
		);
		header('Location: ../app.php?view=user');
	}

 ?>