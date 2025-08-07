i<?php  
	
	require_once 'Database.php';//permet d'appeller le fichier u e seule fois dans le programmme
	
	class UserDB{

		private $database;

		public function __construct(){
			$this->database = new Database();
		}
		public function create($non, $telephone, $adresse, $username, $password, $role){
			
			$sql = "INSERT INTO user (nom, telephone, adresse, username, password, role) VALUES (?, ?, ?,?,?,?)";
			$params = array($non, $telephone, $adresse, $username, $password, $role);
			    
			$this->database->request($sql, $params);
		}

		public function read($iduser){
			$sql = "SELECT * FROM user WHERE iduser=?";
			$params = array($iduser);
			$req=$this->database->request($sql, $params);
			return $this->database->recover($req,true);
		}

		public function readAll(){
			$sql = "SELECT * FROM user order by iduser desc";
			$req=$this->database->request($sql, null);
			return $this->database->recover($req,false);
		}

		public function readRole($role){
			$sql = "SELECT * FROM user where role=? order by iduser desc";
			$params = array($iduser);
			$req=$this->database->request($sql, null);
			return $this->database->recover($req,false);
		}

		public function readConnexion($username,$password){

			$sql = "SELECT * FROM user where username=? and password=?";
			$params = array($username,$password);

			$req=$this->database->request($sql, $params);
			return $this->database->recover($req,true);
		}


		public function update($iduser, $non, $telephone, $adresse, $username, $password, $role){
			
			$sql = "UPDATE user SET nom = ?, telephone = ?, adresse = ?, username = ?, password = ?, role = ?  WHERE iduser=?";
			$params = array($non, $telephone, $adresse, $username, $password, $role, $iduser);//ici, on met l'iduser a la fin pour respecter l'ordre des pointes d'interrogation.

			$this->database->request($sql,$params);
		}


		public function delete($iduser){
			
			$sql = "DELETE FROM user WHERE iduser=?";
			$params = array($iduser);

			$this->database->request($sql, $params);

		}
	}


?>