<?php  
	
	require_once 'Database.php';//permet d'appeller le fichier u e seule fois dans le programmme
	
	class ArticleDB{

		private $database;

		public function __construct(){
			$this->database = new Database();
		}

		public function create($intitule, $pu, $stock){
			
			$sql = "INSERT INTO article (intitule, pu, stock) VALUES (?, ?, ?)";
			$params = array($intitule, $pu, $stock);
			    
			$this->database->request($sql, $params);
		}

		public function read($idarticle){
			$sql = "SELECT * FROM article WHERE idarticle=?";
			$params = array($idarticle);
			$req=$this->database->request($sql, $params);
			return $this->database->recover($req,true);
		}

		public function readAll(){
			$sql = "SELECT * FROM article order by idarticle desc";
			$req=$this->database->request($sql, null);
			return $this->database->recover($req,false);
		}


		public function update($idarticle, $intitule, $pu, $stock){
			
			$sql = "UPDATE article SET intitule =?, pu =?, stock =?  WHERE idarticle=?";
			$params = array($intitule, $pu, $stock, $idarticle);//ici, on met l'idarticle a la fin pour respecter l'ordre des pointes d'interrogation.

			$this->database->request($sql,$params);
		}


		public function delete($idarticle){
			
			$sql = "DELETE FROM article WHERE idarticle=?";
			$params = array($idarticle);

			$this->database->request($sql, $params);

		}
	}


?>