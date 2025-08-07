<?php  
	require_once'../service.php';

	session_unset();//detruirt toute les sessions;

	$_SESSION['error']= array(
			'type' => 'info',
			'message' => 'Aurevoir et a la prochaine.'
		);
		header('Location: ../index.php');
 ?>