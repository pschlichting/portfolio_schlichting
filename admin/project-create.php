<?php
session_start();

// Seite nur für eingeloggte Admins freigeben.
if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: login.php");
    exit;
}

include "../includes/db.php";

$error = "";

// Neues Projekt speichern, wenn das Formular abgeschickt wurde.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"]);
    $category = trim($_POST["category"]);
    $description = trim($_POST["description"]);

    if ($title === "" || $category === "" || $description === "") {
        $error = "Please fill in all required fields.";
    } else {
        // Prepared Statement schützt vor SQL-Injection.
        $stmt = $pdo->prepare("
            INSERT INTO projects (title, category, description)
            VALUES (?, ?, ?)
        ");

        $stmt->execute([
            $title,
            $category,
            $description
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
    <title>Create Project</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<main class="content">
    <h2>Create New Project</h2>

    <?php if ($error !== ""): ?>
        <p class="form-message"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <!-- Formular zum Erstellen eines neuen Projekts -->
    <form method="post" class="contact-form">
        <label for="title">Title *</label>
        <input type="text" id="title" name="title">

        <label for="category">Category *</label>
        <input type="text" id="category" name="category">

        <label for="description">Description *</label>
        <textarea id="description" name="description" rows="6"></textarea>

        <button type="submit">Save Project</button>
    </form>

    <p>
        <a href="dashboard.php">Back to Dashboard</a>
    </p>
</main>

</body>
</html>
