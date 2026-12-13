<?php
// Wspólne funkcje dysku. Każdy skrypt dysku zaczyna się od sprawdzenia logowania.
require 'sesja.php';
if (!isset($_SESSION['loggedin'], $_SESSION['katalog'])) { header('Location: logowanie.php'); exit(); }

// Zwraca nazwę podkatalogu z parametru ?dir= albo '' (katalog macierzysty).
// basename() obcina np. "../../" użytkownik nie wyjdzie poza swój katalog macierzysty.
function wybrany_podkatalog() {
	$dir = basename($_GET['dir'] ?? $_POST['dir'] ?? '');
	if ($dir == '' || $dir == '.' || $dir == '..' || !is_dir($_SESSION['katalog'] . '/' . $dir)) {
		return '';
	}
	return $dir;
}

// Pełna ścieżka na serwerze do bieżącego katalogu
function sciezka($dir) {
	return $dir == '' ? $_SESSION['katalog'] : $_SESSION['katalog'] . '/' . $dir;
}

// Adres URL pliku (polskie znaki i spacje w nazwie zakodowane, żeby link działał)
function url_pliku($dir, $plik) {
	$czesci = ['pliki', $_SESSION['user']];
	if ($dir != '') { $czesci[] = $dir; }
	$czesci[] = $plik;
	return implode('/', array_map('rawurlencode', $czesci));
}

// Tekst bezpieczny do wstawienia w HTML
function h($tekst) {
	return htmlspecialchars($tekst, ENT_QUOTES, 'UTF-8');
}
