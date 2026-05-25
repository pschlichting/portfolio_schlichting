<?php
session_start();

// Seite nur für eingeloggte Admins freigeben.
if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: login.php");
    exit;
}

include "../includes/db.php";

// Ohne Projekt-ID zurück zum Dashboard.
if (!isset($_GET["id"])) {
    header("Location: dashboard.php");
    exit;
}

// Projekt-ID aus der URL lesen und als Zahl behandeln.
$id = (int) $_GET["id"];

// Projekt zuerst laden, damit es vor dem Löschen angezeigt werden kann.
$stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
$stmt->execute([$id]);
$project = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$project) {
    header("Location: dashboard.php");
    exit;
}

// Projekt erst nach Bestätigung per POST löschen.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Project</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<main class="content">
    <h2>Delete Project</h2>

    <p>
        Do you really want to delete this project?
    </p>

    <article class="project-card">
        <h3><?php echo htmlspecialchars($project["title"]); ?></h3>
        <p><?php echo nl2br(htmlspecialchars($project["description"])); ?></p>
    </article>

    <!-- Sicherheitsabfrage: Löschen erst nach Klick auf den Button -->
    <form method="post">
        <button type="submit">Yes, Delete Project</button>
    </form>

    <p>
        <a href="dashboard.php">Cancel</a>
    </p>
</main>

</body>
</html>
