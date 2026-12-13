<?php
// Główny widok dysku: lista plików i podkatalogów
require 'funkcje.php';
$dir  = wybrany_podkatalog();
$path = sciezka($dir);

// lista zawartości katalogu bez "." i ".." najpierw katalogi, potem pliki
$katalogi = [];
$pliki = [];
foreach (scandir($path) as $nazwa) {
	if ($nazwa == '.' || $nazwa == '..') continue;
	if (is_dir("$path/$nazwa")) { $katalogi[] = $nazwa; } else { $pliki[] = $nazwa; }
}

require 'naglowek.php';
?>
<h4><i class="bi bi-hdd"></i> /<?php echo h($_SESSION['user']) . ($dir != '' ? '/' . h($dir) : ''); ?></h4>

<!-- pasek ikon -->
<div class="mb-3 fs-4">
<?php if ($dir == '') { ?>
	<!-- tworzenie podkatalogów tylko w katalogu macierzystym -->
	<a href="katalog1.php" title="Nowy katalog"><i class="bi bi-folder-plus"></i></a>
<?php } else { ?>
	<!-- level up powrót do katalogu macierzystego -->
	<a href="index1.php" title="W górę"><i class="bi bi-arrow-up-circle"></i></a>
<?php } ?>
	<!-- upload pliku do bieżącego katalogu -->
	<a href="select.php?dir=<?php echo rawurlencode($dir); ?>" title="Wyślij plik"><i class="bi bi-cloud-upload"></i></a>
</div>

<?php if (!$katalogi && !$pliki) { echo "<p class='text-muted'>Katalog jest pusty.</p>"; } ?>

<table class="table table-sm align-middle">
<?php
// podkatalogi nazwa jest linkiem do wejścia
foreach ($katalogi as $k) {
	echo "<tr><td style='width:40px'><i class='bi bi-folder-fill text-warning fs-5'></i></td>";
	echo "<td><a href='index1.php?dir=" . rawurlencode($k) . "'>" . h($k) . "</a></td>";
	echo "<td></td>";
	echo "<td style='width:40px'><a href='usun.php?nazwa=" . rawurlencode($k) . "' onclick=\"return confirm('Usunąć katalog razem z zawartością?')\" title='Usuń'><i class='bi bi-trash text-danger'></i></a></td></tr>";
}

// pliki nazwa jest linkiem do pliku, multimedia wyświetlane w aplikacji
foreach ($pliki as $p) {
	$url = url_pliku($dir, $p);
	$ext = strtolower(pathinfo($p, PATHINFO_EXTENSION));

	if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'])) {
		$ikona = 'bi-file-image';
		// miniatura - po kliknięciu obrazek w pełnym rozmiarze w nowej karcie
		$podglad = "<a href='$url' target='_blank'><img src='$url' style='max-height:80px; max-width:120px'></a>";
		$link = "<a href='$url' target='_blank'>" . h($p) . "</a>";
	} elseif (in_array($ext, ['mp3', 'wav', 'ogg', 'm4a'])) {
		$ikona = 'bi-file-music';
		$podglad = "<audio controls preload='none' src='$url'></audio>";   // bez autoodtwarzania
		$link = "<a href='$url' download>" . h($p) . "</a>";
	} elseif (in_array($ext, ['mp4', 'webm', 'ogv'])) {
		$ikona = 'bi-file-play';
		$podglad = "<video controls preload='metadata' style='max-width:320px' src='$url'></video>";   // bez autoodtwarzania
		$link = "<a href='$url' download>" . h($p) . "</a>";
	} elseif ($ext == 'pdf') {
		$ikona = 'bi-file-pdf';
		$podglad = '';
		$link = "<a href='$url' target='_blank'>" . h($p) . "</a>";   // przeglądarka otwiera PDF sama
	} else {
		$ikona = 'bi-file-earmark';
		$podglad = '';
		$link = "<a href='$url' download>" . h($p) . "</a>";   // pozostałe pliki pobieranie na dysk
	}

	echo "<tr><td><i class='bi $ikona fs-5'></i></td><td>$link</td><td>$podglad</td>";
	echo "<td><a href='usun.php?dir=" . rawurlencode($dir) . "&nazwa=" . rawurlencode($p) . "' onclick=\"return confirm('Usunąć plik?')\" title='Usuń'><i class='bi bi-trash text-danger'></i></a></td></tr>";
}
?>
</table>
<?php require 'stopka.php'; ?>
