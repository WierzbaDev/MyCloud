<?php
// Osobna sesja dla MyCloud. Wszystkie zadania (z1-z5) są na tej samej domenie i domyślnie dzieliłyby
// jedną sesję zalogowanie w innym zadaniu "logowałoby" też tutaj, bez ścieżki do katalogu macierzystego.
session_name('MYCLOUD');
session_start();
