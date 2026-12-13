<?php
require 'sesja.php';
require 'db.php';
date_default_timezone_set('Europe/Warsaw');

$user = htmlentities($_POST['user'] ?? '', ENT_QUOTES, "UTF-8");
$pass = htmlentities($_POST['pass'] ?? '', ENT_QUOTES, "UTF-8");

$link = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (!$link) { echo "Błąd: " . mysqli_connect_error(); exit(); }
mysqli_query($link, "SET NAMES 'utf8'");
$user = mysqli_real_escape_string($link, $user);

// 1: szukamy loginu
$result = mysqli_query($link, "SELECT * FROM zad5_users WHERE username='$user'");
$rekord = mysqli_fetch_array($result);

// 2: sprawdzamy hasło
$ok = ($rekord && $rekord['password'] == $pass);

// zapis daty i godziny KAŻDEJ próby logowania - pomyślnej i błędnej - w tabeli goscieportalu
$teraz   = date('Y-m-d H:i:s');
$ip      = mysqli_real_escape_string($link, $_SERVER['REMOTE_ADDR']);
$browser = mysqli_real_escape_string($link, $_SERVER['HTTP_USER_AGENT'] ?? '');
$wynik   = $ok ? 'OK' : 'BLAD';
mysqli_query($link, "INSERT INTO zad5_goscieportalu (datetime, ipaddress, username, wynik, browser)
                     VALUES ('$teraz', '$ip', '$user', '$wynik', '$browser')");
mysqli_close($link);

if (!$ok) {
	$_SESSION['msg'] = "Błędny login lub hasło";
	header('Location: logowanie.php');
	exit();
}

$_SESSION['loggedin'] = true;
$_SESSION['user'] = $rekord['username'];
$_SESSION['katalog'] = 'pliki/' . $rekord['username'];   // ścieżka katalogu macierzystego w sesji
if (!is_dir($_SESSION['katalog'])) { mkdir($_SESSION['katalog'], 0755); }   // na wypadek, gdyby katalog został usunięty ręcznie
header('Location: index1.php');   // po zalogowaniu od razu lista plików
