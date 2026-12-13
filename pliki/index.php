<?php
require 'sesja.php';
// strona startowa: zalogowany od razu widzi swój dysk, niezalogowany widzi formularz logowania
header('Location: ' . (isset($_SESSION['loggedin']) ? 'index1.php' : 'logowanie.php'));
