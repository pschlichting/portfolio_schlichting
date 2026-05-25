<?php

// Session starten, falls sie noch nicht aktiv ist.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Alle Profilbilder laden, deren Dateiname mit "profile" beginnt.
$profileFiles = glob(__DIR__ . "/../assets/img/profile*.*");

// Erlaubte Dateiformate für Profilbilder.
$allowedExtensions = ["jpg", "jpeg", "png", "gif", "webp"];

// Zuordnung einzelner Profilbilder zu einer Seltenheitsstufe.
$profileRarities = [
    "profile1.gif" => "epic",
    "profile2.gif" => "common",
    "profile3.gif" => "rare",
    "profile4.gif" => "epic",
    "profile5.gif" => "legendary",
    "profile6.jpg" => "common",
    "profile7.png" => "rare",
    "profile8.jpg" => "common",
    "profile9.gif" => "rare",
    "profile10.gif" => "common",
    "profile11.gif" => "rare",
    "profile12.jpg" => "rare",
    "profile13.jpg" => "legendary",
    "profile14.jpg" => "common",
    "profile15.jpg" => "common",
    "profile16.jpg" => "common",
    "profile17.jpg" => "epic",
    "profile18.jpg" => "legendary",
    "profile19.gif" => "rare",
    "profile20.jpg" => "common",
    "profile21.jpg" => "rare",
    "profile22.jpg" => "common",
    "profile23.jpg" => "epic",
    "profile24.jpg" => "rare",
    "profile25.jpg" => "legendary",
    "profile26.jpg" => "epic",
    "profile27.jpg" => "common",
    "profile28.jpg" => "common",
    "profile29.jpg" => "rare",
    "profile31.jpg" => "common",
    "profile32.jpg" => "rare",
    "profile33.jpg" => "rare",
    "profile34.jpg" => "legendary",
    "profile35.jpg" => "rare"
];

// Gewichtung der Seltenheitsstufen für die Zufallsauswahl.
$rarityWeights = [
    "common" => 700,
    "rare" => 200,
    "epic" => 90,
    "legendary" => 10
];

// Angezeigte Drop-Chancen auf der Website.
$rarityDisplayChances = [
    "common" => "70",
    "rare" => "20",
    "epic" => "9.9",
    "legendary" => "1"
];

// Lesbare Namen für die Anzeige.
$rarityLabels = [
    "common" => "Common",
    "rare" => "Rare",
    "epic" => "Epic",
    "legendary" => "Legendary"
];

// Profilbilder nach Seltenheitsstufe gruppieren.
$profilesByRarity = [
    "common" => [],
    "rare" => [],
    "epic" => [],
    "legendary" => []
];

// Dateien prüfen und in die passende Seltenheitsgruppe einordnen.
foreach ($profileFiles as $filePath) {
    $fileName = basename($filePath);
    $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedExtensions, true)) {
        continue;
    }

    $rarity = $profileRarities[$fileName] ?? "common";

    if (!isset($profilesByRarity[$rarity])) {
        $rarity = "common";
    }

    $profilesByRarity[$rarity][] = $fileName;
}

// Wählt anhand der Gewichtung eine Seltenheitsstufe aus.
function chooseRandomRarity(array $profilesByRarity, array $rarityWeights): ?string
{
    $availableRarities = [];

    foreach ($rarityWeights as $rarity => $weight) {
        if (!empty($profilesByRarity[$rarity])) {
            $availableRarities[$rarity] = $weight;
        }
    }

    if (empty($availableRarities)) {
        return null;
    }

    $totalWeight = array_sum($availableRarities);
    $randomNumber = random_int(1, $totalWeight);
    $currentWeight = 0;

    foreach ($availableRarities as $rarity => $weight) {
        $currentWeight += $weight;

        if ($randomNumber <= $currentWeight) {
            return $rarity;
        }
    }

    return array_key_first($availableRarities);
}

// Wählt ein zufälliges Bild innerhalb der gezogenen Seltenheitsstufe aus.
function chooseRandomProfileFromRarity(array $profilesByRarity, string $rarity): ?string
{
    if (empty($profilesByRarity[$rarity])) {
        return null;
    }

    $randomIndex = array_rand($profilesByRarity[$rarity]);
    return $profilesByRarity[$rarity][$randomIndex];
}

// Zufällige Seltenheit und dazu passendes Profilbild bestimmen.
$selectedRarity = chooseRandomRarity($profilesByRarity, $rarityWeights);
$selectedFile = $selectedRarity !== null
    ? chooseRandomProfileFromRarity($profilesByRarity, $selectedRarity)
    : null;

$selectedProfile = null;

// Daten des gezogenen Profilbilds für die Anzeige vorbereiten.
if ($selectedRarity !== null && $selectedFile !== null) {
    $selectedProfile = [
        "file" => $selectedFile,
        "rarity" => $selectedRarity,
        "label" => $rarityLabels[$selectedRarity] ?? "Common",
        "chance" => $rarityDisplayChances[$selectedRarity] ?? "0"
    ];
}

// Session-Statistik vorbereiten.
if (!isset($_SESSION["profile_stats"])) {
    $_SESSION["profile_stats"] = [
        "total" => 0,
        "common" => 0,
        "rare" => 0,
        "epic" => 0,
        "legendary" => 0
    ];
}

// Gezogene Seltenheit in der Session-Statistik zählen.
if ($selectedProfile !== null) {
    $rarityForStats = $selectedProfile["rarity"];

    $_SESSION["profile_stats"]["total"]++;

    if (isset($_SESSION["profile_stats"][$rarityForStats])) {
        $_SESSION["profile_stats"][$rarityForStats]++;
    }
}
