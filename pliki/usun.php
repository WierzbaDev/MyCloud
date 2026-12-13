<?php
// usuwanie pliku albo podkatalogu (razem z jego plikami)
require 'funkcje.php';

$dir   = wybrany_podkatalog();
$nazwa = basename($_GET['nazwa'] ?? '');
$cel   = sciezka($dir) . '/' . $nazwa;

if ($nazwa == '' || $nazwa == '.' || $nazwa == '..' || !file_exists($cel)) {
	$_SESSION['msg'] = "Nie ma takiego pliku ani katalogu";
} elseif (is_dir($cel)) {
	// najpierw usuwamy pliki z katalogu, dopiero potem sam katalog
	foreach (scandir($cel) as $p) {
		if ($p != '.' && $p != '..') { unlink("$cel/$p"); }
	}
	rmdir($cel);
	$_SESSION['msg'] = "Usunięto katalog " . h($nazwa);
} else {
	unlink($cel);
	$_SESSION['msg'] = "Usunięto plik " . h($nazwa);
}
header('Location: index1.php?dir=' . rawurlencode($dir));
