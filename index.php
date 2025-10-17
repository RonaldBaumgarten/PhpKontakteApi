<?php

require_once("app/controllers/kontaktcontroller.php");

if(isset($_GET['aktion'])) {
	$aktion=$_GET['aktion'];
}else{
	$aktion="";
}

$controllerobjekt = new Kontaktcontroller();

switch($aktion){

case 'hinzufuegenseite':
	$controllerobjekt->kontakthinzufuegen();
	break;
case 'speichern':
	$controllerobjekt->neuenkontaktspeichern();
	break;
case 'loeschen':
	$controllerobjekt->loeschen($_GET['id']);
	break;
case 'bearbeiten':
	$controllerobjekt->kontaktfinden($_GET['id']);
	break;
case 'aktualisieren':
	$controllerobjekt->kontaktaktualisieren($_GET['id']);
	break;
default:
	$controllerobjekt->indexseite();
}

?>
