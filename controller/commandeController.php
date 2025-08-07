<?php 
	require_once '../service.php';
	$action=$_GET['action'];

	if ($action == 'create') {
		$idarticle= $_POST['idarticle'];
		$article = $articledb->read($idarticle);
		$iduser= $_POST['iduser'];
		$reference= 'FP'.rand(1,1000);
		$qte=$_POST['qte'];
		$montant=floatval($article->pu)*intval($qte);
		$statut= $_POST['statut'];
		$date_jour=date('Y/m/d');



		$commandedb->create($idarticle,	$iduser, $reference, $qte, $montant, $statut, $date_jour);

		$_SESSION['error']= array(
			'type' => 'success',
			'message' => 'Commande ajouté avec succes.'
		);
		header('Location: ../app.php?view=commande');
	}

		if ($action == 'update') {
		$idcommande= $_POST['idcommande'];
		$idarticle= $_POST['idarticle'];
		$article = $articledb->read($idarticle);
		$iduser= $_POST['iduser'];
		$qte=$_POST['qte'];
		$montant=floatval($article->pu)*intval($qte);
		$statut= $_POST['statut'];

		$commandedb->update($idarticle,	$iduser, $qte, $montant, $statut);

		$_SESSION['error']= array(
			'type' => 'success',
			'message' => 'Commande modifié avec succes.'
		);
		header('Location: ../app.php?view=commande');
	}

 ?>