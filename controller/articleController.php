<?php 
	require_once '../service.php';
	$action=$_GET['action'];

	if ($action == 'create') {
		$intitule= $_POST['intitule'];
		$pu= $_POST['pu'];
		$stock= $_POST['stock'];

		$articledb->create($intitule, $pu, $stock);

		$_SESSION['error']= array(
			'type' => 'success',
			'message' => 'Article ajouté avec succes.'
		);
		header('Location: ../app.php?view=article');
	}

	if ($action == 'update') {
		$idarticle= $_POST['idarticle'];
		$intitule= $_POST['intitule'];
		$pu= $_POST['pu'];
		$stock= $_POST['stock'];

		$articledb->update($idarticle, $intitule, $pu, $stock);

		$_SESSION['error']= array(
			'type' => 'success',
			'message' => 'Article modifié avec succes.'
		);
		header('Location: ../app.php?view=article');
	}

	if ($action == 'delete') {
		$idarticle= $_GET['key'];

		$articledb->delete($idarticle);

		$_SESSION['error']= array(
			'type' => 'success',
			'message' => 'Article supprimé avec succes.'
		);
		header('Location: ../app.php?view=article');
	}
 ?>