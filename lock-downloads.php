<?php
session_start();

// Download-Freischaltung aus der aktuellen Session entfernen.
unset($_SESSION["downloads_unlocked"]);

// Zur Downloadseite zurückleiten.
header("Location: downloads.php");
exit;
