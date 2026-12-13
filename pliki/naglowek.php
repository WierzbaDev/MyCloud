<?php // wspólny początek stron: Bootstrap + navbar; logowanie i rejestracja ustawiają $bez_navbara = true ?>
<!DOCTYPE html>
<html lang="pl">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Wierzbiański</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>
</head>
<body>
<?php if (empty($bez_navbara)) { ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-3">
	<div class="container-fluid">
		<a class="navbar-brand" href="index1.php"><i class="bi bi-cloud"></i> MyCloud</a>
		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main_nav">
			<span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse" id="main_nav">
			<ul class="navbar-nav">
				<li class="nav-item"><a class="nav-link" href="index1.php">Mój dysk</a></li>
				<li class="nav-item"><a class="nav-link" href="wyloguj.php">Wyloguj (<?php echo $_SESSION['user']; ?>)</a></li>
			</ul>
		</div>
	</div>
</nav>
<?php } ?>
<div class="container mt-4">
<?php if (isset($_SESSION['msg'])) { echo "<div class='alert alert-info'>" . $_SESSION['msg'] . "</div>"; unset($_SESSION['msg']); } ?>
