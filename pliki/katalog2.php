<?php
// pkt 6f: utworzenie podkatalogu wewnątrz katalogu macierzystego (tylko jeden poziom)
require 'funkcje.php';

$nazwa = trim($_POST['nazwa'] ?? '');
// bez ukośników i kropek na początku - nie da się wyjść poza katalog ani utworzyć ukrytego katalogu
if (!preg_match('/^[\p{L}0-9 _-][\p{L}0-9 _.-]*$/u', $nazwa)) {
	$_SESSION['msg'] = "Niedozwolona nazwa katalogu";
	header('Location: katalog1.php');
	exit();
}

$nowy = $_SESSION['katalog'] . '/' . $nazwa;
if (file_exists($nowy)) {
	$_SESSION['msg'] = "Katalog lub plik o nazwie " . h($nazwa) . " już istnieje";
} elseif (mkdir($nowy, 0755)) {
	$_SESSION['msg'] = "Utworzono katalog " . h($nazwa);
} else {
	$_SESSION['msg'] = "Nie udało się utworzyć katalogu";
}
header('Location: index1.php');
