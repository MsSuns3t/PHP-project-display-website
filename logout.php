<?php
// Sessie destroy om de gebruiker uit te loggen, daarna terugsturen naar-
// login-pagina met success melding
session_start();
session_destroy();
header('location: index.php?logout=1');