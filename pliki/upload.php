<?php
// odbiór przesłanego pliku (na podstawie upload.php z instrukcji)
require 'funkcje.php';
$dir = wybrany_podkatalog();

function wroc($msg, $dir) {
	$_SESSION['msg'] = $msg;
	header('Location: index1.php?dir=' . rawurlencode($dir));
	exit();
}

// plik większy niż post_max_size PHP nie przekazuje wtedy żadnych danych formularza
if (!isset($_FILES["fileToUpload"])) {
	wroc("Plik nie dotarł na serwer - prawdopodobnie jest większy niż limit serwera (" . ini_get('post_max_size') . ")", $dir);
}
if ($_FILES["fileToUpload"]["error"] == UPLOAD_ERR_INI_SIZE) {
	wroc("Plik jest większy niż limit serwera (" . ini_get('upload_max_filesize') . ")", $dir);
}
if ($_FILES["fileToUpload"]["error"] != UPLOAD_ERR_OK) {
	wroc("Error uploading file (kod błędu " . $_FILES["fileToUpload"]["error"] . ")", $dir);
}

$nazwa = basename($_FILES["fileToUpload"]["name"]);
// nazwy zaczynające się od kropki (np. .htaccess) mogłyby zmienić ustawienia serwera w katalogu - blokujemy
if ($nazwa == '' || $nazwa[0] == '.') {
	wroc("Niedozwolona nazwa pliku", $dir);
}

// $target_dir = katalog macierzysty zalogowanego użytkownika (+ ewentualny podkatalog) zamiast "user_login"
$target_dir  = sciezka($dir);
$target_file = $target_dir . "/" . $nazwa;

if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
	wroc(h($nazwa) . " uploaded.", $dir);
} else {
	wroc("Error uploading file.", $dir);
}
