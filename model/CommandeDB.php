<?php  
	
	require_once 'Database.php';//permet d'appeller le fichier u e seule fois dans le programmme
	
	class CommandeDB{

		private $database;

		public function __construct(){
			$this->database = new Database();
		}

		public function create($idarticle,	$iduser, $reference, $qte, $montant, $statut, $jour){
			
			$sql = "INSERT INTO commande (idarticle, iduser, reference, qte, montant, statut, jour) VALUES (?, ?, ?, ?, ?, ?, ?)";
			$params = array($idarticle, $iduser, $reference,	$qte,	$montant, $statut, $jour);
			    
			$this->database->request($sql, $params);
		}

		public function read($idcommande){
			$sql = "SELECT C.*, A.intitule, A.pu, A.stock, U.nom, U.telephone, U.adresse  FROM commande as C
			LEFT JOIN article as A on C.idarticle=A.idarticle
			LEFT JOIN user as U on C.iduser=U.iduser
			where C.idcommande = ?";

			$params = array($idcommande);
			$req=$this->database->request($sql, $params);
			return $this->database->recover($req,true);
		}

		public function readAll(){
			$sql = "SELECT C.*, A.intitule, A.pu, A.stock, U.nom, U.telephone, U.adresse  FROM commande as C 
			LEFT JOIN article as A on C.idarticle=A.idarticle
			LEFT JOIN user as U on C.iduser=U.iduser
			order by C.idcommande desc";
			$req=$this->database->request($sql, null);
			return $this->database->recover($req,false);
		}

		public function readidarticle($idarticle){
			$sql = "SELECT C.*, A.intitule, A.pu, A.stock, U.nom, U.telephone, U.adresse  FROM commande as C
			LEFT JOIN article as A on C.idarticle=A.idarticle
			LEFT JOIN user as U on C.iduser=U.iduser
			where C.idarticle = ?";

			$params = array($idarticle);
			$req=$this->database->request($sql, $params);
			return $this->database->recover($req,true);
		}

		public function readiduser($iduser){
			$sql = "SELECT C.*, A.intitule, A.pu, A.stock, U.nom, U.telephone, U.adresse  FROM commande as C
			LEFT JOIN article as A on C.idarticle=A.idarticle
			LEFT JOIN user as U on C.iduser=U.iduser
			where C.iduser = ?";

			$params = array($iduser);
			$req=$this->database->request($sql, $params);
			return $this->database->recover($req,true);
		}



		public function update($idcommande, $idarticle, $iduser, $reference, $qte, $montant, $statut, $jour){
			
			$sql = "UPDATE commande SET idarticle = ?,	$iduser = ?, reference = ?, qte = ?, montant = ?, statut = ?, jour = ?  WHERE idcommande=?";
			$params = array($idarticle, $iduser, $reference,	$qte,	$montant, $statut, $jour, $idcommande);//ici, on met l'idcommande a la fin pour respecter l'ordre des pointes d'interrogation.

			$this->database->request($sql,$params);
		}


		public function delete($idcommande){
			
			$sql = "DELETE FROM commande WHERE idcommande=?";
			$params = array($idcommande);

			$this->database->request($sql, $params);

		}
	}


?>