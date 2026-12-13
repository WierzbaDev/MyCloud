<?php
require 'sesja.php';
require 'db.php';

function wroc($msg, $gdzie) {
	$_SESSION['msg'] = $msg;
	header("Location: $gdzie");
	exit();
}

$user  = $_POST['user'] ?? '';
$pass  = htmlentities($_POST['pass'] ?? '', ENT_QUOTES, "UTF-8");
$pass2 = htmlentities($_POST['pass2'] ?? '', ENT_QUOTES, "UTF-8");

// login będzie nazwą katalogu, więc dopuszczamy tylko bezpieczne znaki
if (!preg_match('/^[A-Za-z0-9_-]{1,20}$/', $user)) {
	wroc("Login może zawierać tylko litery (bez polskich znaków), cyfry, _ oraz -", 'rejestracja.php');
}
if ($pass != $pass2) {
	wroc("Hasła nie są identyczne", 'rejestracja.php');
}

$link = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (!$link) { echo "Błąd: " . mysqli_connect_error(); exit(); }
mysqli_query($link, "SET NAMES 'utf8'");
$pass = mysqli_real_escape_string($link, $pass);   // $user przeszedł regex, więc nie ma w nim znaków specjalnych

$ok = mysqli_query($link, "INSERT INTO zad5_users (username, password) VALUES ('$user', '$pass')");
mysqli_close($link);
if (!$ok) {
	wroc("Taki login jest już zajęty", 'rejestracja.php');
}

// po rejestracji tworzymy katalog macierzysty o nazwie loginu
if (!is_dir("pliki/$user")) { mkdir("pliki/$user", 0755); }

wroc("Konto utworzone, możesz się zalogować", 'logowanie.php');
