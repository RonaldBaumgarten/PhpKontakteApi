<?php

include "config/db.php";

class Kontakt {
	// Die Attribute 
	public $nachname;
	public $vorname;
	public $email;
	public $telefon;

	private $conn;

	// Konstruktor
	public function __construct($db) {
		$this->conn=$db;
	}

	public function alleanzeigen() {
		$sql="SELECT * FROM kontakt";
		// prepare - methode der PDO-Klasse
		$res = $this->conn->prepare($sql);

		// execute
		$res->execute();

		return $res;
	}

	public function erstellen() {
		$sql = "INSERT INTO kontakt VALUES(null, :n, :v, :e, :t)";
		$res = $this->conn->prepare($sql);
		$exres=$res->execute(
			[
				"n"=>$this->nachname,
				"v"=>$this->vorname,
				"e"=>$this->email,
				"t"=>$this->telefon
			]
		);

		if($exres){
			return true;
		}
		return false;
	}

	public function kontaktloeschen(){
		$sql = "DELETE FROM kontakt WHERE id = :id";
		$res = $this->conn->prepare($sql);
		$exres=$res->execute(["id"=>$this->id]);

		if($exres){
			return true;
		}
		return false;
	}

	public function kontaktfinden(){
		// Abfrage
		$sql = "SELECT * FROM kontakt WHERE id = :id";
		// prepare
		$res = $this->conn->prepare($sql);
		// execute
		$res->execute(["id"=>$this->id]);
		$datei = $res->fetch(PDO::FETCH_ASSOC);

		$this->nachname = $datei['nachname'];
		$this->vorname = $datei['vorname'];
		$this->email = $datei['email'];
		$this->telefon = $datei['telefon'];
	}

	public function aktualisieren(){
		// Abfrage
		$sql = "UPDATE kontakt SET nachname= :n, vorname= :v, email= :e, telefon= :t 
			WHERE id= :id";
		// prepare
		$res = $this->conn->prepare($sql);
		// execute
		$exres = $res->execute([
			"n"=>$this->nachname,
			"v"=>$this->vorname,
			"e"=>$this->email,
			"t"=>$this->telefon,
			"id"=>$this->id
		]);

		if($exres){
			return true;
		}
		return false;
	}
}

?>
