<?php
require 'sesja.php';
$bez_navbara = true;   // rejestracja bez navbara
require 'naglowek.php';
?>
<h4><i class="bi bi-cloud"></i> MyCloud - rejestracja</h4>
<form method="post" action="rejestruj.php" style="max-width:330px">
	<input type="text" class="form-control mb-1" name="user" placeholder="Login" maxlength="20" pattern="[A-Za-z0-9_-]+" required>
	<div class="form-text mb-2">Login: tylko litery (bez polskich znaków), cyfry, _ oraz - (będzie nazwą Twojego katalogu).</div>
	<input type="password" class="form-control mb-2" name="pass" placeholder="Hasło" maxlength="20" required>
	<input type="password" class="form-control mb-3" name="pass2" placeholder="Powtórz hasło" maxlength="20" required>
	<button type="submit" class="btn btn-primary w-100">Zarejestruj</button>
</form>
<p class="mt-3">Masz już konto? <a href="logowanie.php">Zaloguj się</a></p>
<?php require 'stopka.php'; ?>
