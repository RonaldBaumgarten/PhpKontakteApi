<?php
include "app/models/Kontakt.php";

class Kontaktcontroller {
	public $db;
	public $kontakt;
	public $baseUrl;

	public function __construct() {
		$datenbank = new Datenbank();
		$this->db=$datenbank->verbindung();
		$this->kontakt = new Kontakt($this->db);
		$this->baseUrl = $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] . '/kontaktverwaltung/';
	}

	// alle Buecher anzeigen
	public function indexseite() {
		// Controller -> Model
		$info = $this->kontakt->alleanzeigen();

		// Controller -> View
		require_once "app/views/alle_kontakte.php";  // dadurch kennt allebuecher.php die $info!

	}

	// Seite um Buch hinzuzufuegen
	public function kontakthinzufuegen() {
		// Controller -> View
		require_once "app/views/kontakthinzufuegen.php";
	}

	// neues Buch speichern
	public function neuenkontaktspeichern(){
		if($_SERVER['REQUEST_METHOD']=== "POST"){
			$this->kontakt->nachname=$_POST['nachname'];
			$this->kontakt->vorname=$_POST['vorname'];
			$this->kontakt->email=$_POST['email'];
			$this->kontakt->telefon=$_POST['telefon'];

			if($this->kontakt->erstellen()){
				header("location:" . $this->baseUrl);
			}else{
				echo "Fehler beim Hinzufuegen!";
			}
		}
	}

	public function loeschen($id){
		$this->kontakt->id = $id;
		if($this->kontakt->kontaktloeschen()) {
			header("location:" . $this->baseUrl);
		}else{
			echo "Fehler beim Loeschen!";
		}
	}

	// Seite um ein Buch zu finden und dann die Info zum bearbeiten senden
	public function kontaktfinden($id){
		// Controller -> View
		$this->kontakt->id = $id;
		$this->kontakt->kontaktfinden();
		
		require_once "app/views/kontaktbearbeiten.php"; // das Formular zum Bearbeiten
	}

	public function kontaktaktualisieren($id){
		if($_SERVER['REQUEST_METHOD']==='POST'){
			$this->kontakt->id=$id;
			$this->kontakt->vorname=$_POST['vorname'];
			$this->kontakt->nachname=$_POST['nachname'];
			$this->kontakt->email=$_POST['email'];
			$this->kontakt->telefon=$_POST['telefon'];


			if($this->kontakt->aktualisieren()){
				header("location:" . $this->baseUrl );
			}else{
				echo "Fehler beim Aktualisieren!";
			}
		}
	}
}

?>
