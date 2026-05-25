<?php
session_start();

// Seite nur für eingeloggte Admins freigeben.
if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: login.php");
    exit;
}

include "../includes/db.php";

$error = "";

// Ohne Projekt-ID zurück zum Dashboard.
if (!isset($_GET["id"])) {
    header("Location: dashboard.php");
    exit;
}

// Projekt-ID aus der URL lesen und als Zahl behandeln.
$id = (int) $_GET["id"];

// Bestehendes Projekt aus der Datenbank laden.
$stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
$stmt->execute([$id]);
$project = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$project) {
    header("Location: dashboard.php");
    exit;
}

// Geänderte Projektdaten speichern.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"]);
    $category = trim($_POST["category"]);
    $description = trim($_POST["description"]);

    if ($title === "" || $category === "" || $description === "") {
        $error = "Please fill in all required fields.";
    } else {
        // Prepared Statement zum sicheren Aktualisieren des Projekts.
        $stmt = $pdo->prepare("
            UPDATE projects
            SET title = ?, category = ?, description = ?
            WHERE id = ?
        ");

        $stmt->execute([
            $title,
            $category,
            $description,
            $id
        ]);

        header("Location: dashboard.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Project</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<main class="content">
    <h2>Edit Project</h2>

    <?php if ($error !== ""): ?>
        <p class="form-message"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <!-- Formular zum Bearbeiten eines Projekts -->
    <form method="post" class="contact-form">
        <label for="title">Title *</label>
        <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($project["title"]); ?>">

        <label for="category">Category *</label>
        <input type="text" id="category" name="category" value="<?php echo htmlspecialchars($project["category"]); ?>">

        <label for="description">Description *</label>
        <textarea id="description" name="description" rows="6"><?php echo htmlspecialchars($project["description"]); ?></textarea>

        <button type="submit">Update Project</button>
    </form>

    <p>
        <a href="dashboard.php">Back to Dashboard</a>
    </p>
</main>

</body>
</html>
