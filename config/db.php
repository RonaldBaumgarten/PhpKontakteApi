<?php

class Datenbank {

	private $host = "localhost";
	private $db_name = "kontaktverwaltung";
	private $benutzer = "root";
	private $kennwort = "";

	public $conn;

	public function verbindung() {
		$this->conn = new PDO("mysql:host={$this->host};dbname={$this->db_name}", $this->benutzer, $this->kennwort);

		return $this->conn;
	}
}

?>
