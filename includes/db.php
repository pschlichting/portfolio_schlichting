<?php

// Prüfen, ob die Website lokal über XAMPP oder online am Server läuft.
$isLocal = in_array($_SERVER["SERVER_NAME"] ?? "", ["localhost", "127.0.0.1"], true);

if ($isLocal) {
    // Lokale Datenbank-Zugangsdaten für XAMPP.
    $host = "localhost";
    $dbname = "school_bio_db";
    $username = "root";
    $password = "";
} else {
    // Online-Datenbank-Zugangsdaten für lima-city.
    // Das echte Passwort wurde für GitHub durch einen Platzhalter ersetzt.
    $host = "localhost";
    $dbname = "db_445570_2";
    $username = "USER445570_portf";
    $password = "HIER_PASSWORT_EINTRAGEN";
}

try {
    // Verbindung zur MySQL-Datenbank mit PDO herstellen.
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    // Datenbankfehler als Exceptions ausgeben.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $error) {
    // Abbruch mit Fehlermeldung, falls keine Verbindung möglich ist.
    die("Database connection failed: " . $error->getMessage());
}
