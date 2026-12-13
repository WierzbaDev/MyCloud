<?php
require 'sesja.php';
if (isset($_SESSION['loggedin'])) { header('Location: index1.php'); exit(); }
$bez_navbara = true;   // logowanie bez navbara
require 'naglowek.php';
?>
<h4><i class="bi bi-cloud"></i> MyCloud - logowanie</h4>
<form method="post" action="weryfikuj.php" style="max-width:330px">
	<input type="text" class="form-control mb-2" name="user" placeholder="Login" required>
	<input type="password" class="form-control mb-3" name="pass" placeholder="Hasło" required>
	<button type="submit" class="btn btn-primary w-100">Zaloguj</button>
</form>
<p class="mt-3">Nie masz konta? <a href="rejestracja.php">Zarejestruj się</a></p>
<?php require 'stopka.php'; ?>
