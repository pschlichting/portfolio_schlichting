<?php
session_start();

// Zugriff auf Dateien nur erlauben, wenn der Downloadbereich freigeschaltet ist.
if (!isset($_SESSION["downloads_unlocked"]) || $_SESSION["downloads_unlocked"] !== true) {
    header("Location: downloads.php");
    exit;
}

// Nur diese Dateien dürfen über die Download-Funktion geladen werden.
$allowedFiles = [
    "cv" => "cv.pdf",
    "project" => "project-documentation.pdf"
];

// Gewünschte Datei aus der URL lesen.
$fileKey = $_GET["file"] ?? "";

// Schutz vor beliebigen Datei-Aufrufen.
if (!array_key_exists($fileKey, $allowedFiles)) {
    die("Invalid file.");
}

$fileName = $allowedFiles[$fileKey];
$filePath = __DIR__ . "/assets/downloads/" . $fileName;

// Prüfen, ob die Datei wirklich existiert.
if (!file_exists($filePath)) {
    die("File not found.");
}

// PDF-Datei als Download an den Browser ausliefern.
header("Content-Type: application/pdf");
header("Content-Disposition: attachment; filename=\"" . basename($fileName) . "\"");
header("Content-Length: " . filesize($filePath));

readfile($filePath);
exit;
