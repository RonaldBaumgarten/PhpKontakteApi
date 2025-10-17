<?php

include "config/db.php";

class Buch {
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
/*
	public function alleanzeigen() {
		$sql="SELECT * FROM buecher";
		// prepare - methode der PDO-Klasse
		$res = $this->conn->prepare($sql);

		// execute
		$res->execute();

		return $res;
	}
 */
	public function erstellen() {
		$sql = "INSERT INTO buecher values(null, :t, :a, :ej, :g)";
		$res = $this->conn->prepare($sql);
		$exres=$res->execute(
			[
				"t"=>$this->titel,
				"a"=>$this->autor,
				"ej"=>$this->erscheinungsjahr,
				"g"=>$this->genre
			]
		);

		if($exres){
			return true;
		}
		return false;
	}
/*
	public function buchloeschen(){
		$sql = "DELETE FROM buecher WHERE id = :idnummer";
		$res = $this->conn->prepare($sql);
		$exres=$res->execute(["idnummer"=>$this->id]);

		if($exres){
			return true;
		}
		return false;
	}

	public function einbuchzufinden(){
		// Abfrage
		$sql = "SELECT * FROM buecher WHERE id = :idnummer";
		// prepare
		$res = $this->conn->prepare($sql);
		// execute
		$res->execute(["idnummer"=>$this->id]);
		$datei = $res->fetch(PDO::FETCH_ASSOC);

		$this->titel = $datei['titel'];
		$this->autor = $datei['autor'];
		$this->erscheinungsjahr = $datei['erscheinungsjahr'];
		$this->genre = $datei['genre'];

	}

	public function aktualisieren(){
		// Abfrage
		$sql = "UPDATE buecher SET titel= :t, autor= :a, erscheinungsjahr= :ej, genre= :g 
			WHERE id= :idnummer";
		// prepare
		$res = $this->conn->prepare($sql);
		// execute
		$exres = $res->execute([
			"t"=>$this->titel,
			"a"=>$this->autor,
			"ej"=>$this->erscheinungsjahr,
			"g"=>$this->genre,
			"idnummer"=>$this->id
		]);

		if($exres){
			return true;
		}
		return false;
	}
 */
}

?>
