<?php 
	class 	Database{
		// declaration des variables d'instance
		private $dsn;
		private $username;
		private $password;

		public function __construct(){
			// $this permet d'appeller une variable d'instance;
			$this->dsn="mysql:host=localhost; dbname=factplusbd; port=3306; charset=utf8";
			$this->username="root";
			$this->password="";
		}

		//Cette fonction permet de creer la chaine de connexion entre l'application et la base de donnees;
		public function chaineConnexion(){
	        $pdo = new PDO($this->dsn,$this->username,$this->password);
	        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	        return $pdo;//ce retour de L'objet pdo represente la connexion a la base de donnees
    	}

    	//Cette fonction permet de préparer et d'exécuter les requetes sur la base de donnees;
	    public function request($sql, $params=null){
	    	$pdo= $this->chaineConnexion();
	    	$req= $pdo->prepare($sql);
	    	if ($params == null) {
	    		$req->execute();
	    	}
	    	else{
	    		$req->execute($params);
	    	}
	    	return $req;
	    }

	    //Cette fonction permet de récupérer les données d'une requete;
	    public function recover($req, $one=true){
	    	$datas= null;
	    	$req->setFetchMode(PDO::FETCH_OBJ);//setFetchMode represente le mode de recuperation des donnees d'une requete et utilise la constance de classe PDO::FETCH_OBJ pour recuperer ces valeurs sous forme de tableau numerique "d'objets". 
	    	if ($one == true) {
	    		//recuperation d'un seul element si le parametre booleen $one est a "true"
	    		$datas= $req->fetch();
	    	} else {
	    		//recuperation d'un tableau contenant toutes les lignes retournees par une requete si le parametre booleen $one est a "false"
	    		$datas= $req->fetchAll();
	    	}
	    	return $datas;
	    }
	}

 ?>