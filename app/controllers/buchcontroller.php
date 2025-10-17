<?php
include "app/models/Kontakt.php";

class Buchcontroller {
	public $db;
	public $kontakt;

	public function __construct() {
		$datenbank = new Datenbank();
		$this->db=$datenbank->verbindung();
		$this->buch = new Buch($this->db);
	}

	// alle Buecher anzeigen
	public function indexseite() {
		// Controller -> Model
		$info = $this->buch->alleanzeigen();

		// Controller -> View
		require_once "app/views/allebuecher.php";  // dadurch kennt allebuecher.php die $info!

	}

	// Seite um Buch hinzuzufuegen
	public function buchhinzufuegen() {
		// Controller -> View
		require_once "app/views/buchhinzufuegen.php";
	}

	// neues Buch speichern
	public function neuesbuchspeichern(){
		if($_SERVER['REQUEST_METHOD']=== "POST"){
			$this->buch->titel=$_POST['titel'];
			$this->buch->autor=$_POST['autor'];
			$this->buch->erscheinungsjahr=$_POST['erscheinungsjahr'];
			$this->buch->genre=$_POST['genre'];

			if($this->buch->erstellen()){
				header("location:index.php");
			}else{
				echo "Fehler beim Hinzufuegen!";
			}
		}
	}

	public function loeschen($idnummer){
		$this->buch->id = $idnummer;
		if($this->buch->buchloeschen()) {
			header("location:index.php");
		}else{
			echo "Fehler beim Loeschen!";
		}
	}

	// Seite um ein Buch zu finden und dann die Info zum bearbeiten senden
	public function buchfinden($id){
		// Controller -> View
		$this->buch->id = $id;
		$this->buch->einbuchzufinden();
		
		require_once "app/views/buchbearbeiten.php"; // das Formular zum Bearbeiten
	}

	public function buchaktualisieren($id){
		if($_SERVER['REQUEST_METHOD']==='POST'){
			$this->buch->id=$id;
			$this->buch->titel=$_POST['neuetitel'];
			$this->buch->autor=$_POST['neueautor'];
			$this->buch->erscheinungsjahr=$_POST['neueserscheinungsjahr'];
			$this->buch->genre=$_POST['neugenre'];

			if($this->buch->aktualisieren()){
				header("location:index.php");
			}else{
				echo "Fehler beim Aktualisieren!";
			}
		}
	}

}

?>
