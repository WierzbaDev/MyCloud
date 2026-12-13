<?php
// formularz wyboru pliku
require 'funkcje.php';
$dir = wybrany_podkatalog();
require 'naglowek.php';
?>
<h4><i class="bi bi-cloud-upload"></i> Wyślij plik do /<?php echo h($_SESSION['user']) . ($dir != '' ? '/' . h($dir) : ''); ?></h4>
<form action="upload.php" method="post" enctype="multipart/form-data" style="max-width:450px">
	Select file to upload:
	<input type="file" class="form-control my-2" name="fileToUpload" id="fileToUpload" required>
	<input type="hidden" name="dir" value="<?php echo h($dir); ?>">
	<input type="submit" class="btn btn-primary" value="Upload" name="submit">
	<a href="index1.php?dir=<?php echo rawurlencode($dir); ?>" class="btn btn-secondary">Anuluj</a>
</form>
<p class="text-muted small mt-2">Maksymalny rozmiar pliku na tym serwerze: <?php echo ini_get('upload_max_filesize'); ?></p>
<?php require 'stopka.php'; ?>
