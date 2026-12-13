<?php
// pkt 6f: formularz z nazwą nowego podkatalogu
require 'funkcje.php';
require 'naglowek.php';
?>
<h4><i class="bi bi-folder-plus"></i> Nowy katalog</h4>
<form method="post" action="katalog2.php" style="max-width:330px">
	<input type="text" class="form-control mb-1" name="nazwa" placeholder="Nazwa katalogu" maxlength="50" required>
	<div class="form-text mb-3">Litery, cyfry, spacja, _ - . (bez / i \)</div>
	<button type="submit" class="btn btn-primary">Utwórz</button>
	<a href="index1.php" class="btn btn-secondary">Anuluj</a>
</form>
<?php require 'stopka.php'; ?>
