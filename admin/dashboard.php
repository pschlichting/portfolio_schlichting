<?php
session_start();

// Zugriff nur erlauben, wenn ein Admin eingeloggt ist.
if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: login.php");
    exit;
}

include "../includes/db.php";

// Alle Projekte für die Backend-Übersicht laden.
$stmt = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC");
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<main class="content">
    <h2>Admin Dashboard</h2>

    <p>
        Logged in as:
        <strong><?php echo htmlspecialchars($_SESSION["admin_username"]); ?></strong>
    </p>

    <p>
        <a href="project-create.php">Create New Project</a> |
        <a href="logout.php">Logout</a> |
        <a href="../index.php">Back to Website</a>
    </p>

    <h3>Projects</h3>

    <?php if (count($projects) > 0): ?>
        <?php foreach ($projects as $project): ?>
            <!-- Einzelnes Projekt im Backend anzeigen -->
            <article class="project-card">
                <h3><?php echo htmlspecialchars($project["title"]); ?></h3>

                <p>
                    <strong>Category:</strong>
                    <?php echo htmlspecialchars($project["category"]); ?>
                </p>

                <p>
                    <?php echo nl2br(htmlspecialchars($project["description"])); ?>
                </p>

                <p class="admin-actions">
                    <a href="project-edit.php?id=<?php echo $project["id"]; ?>">Edit</a> |
                    <a href="project-delete.php?id=<?php echo $project["id"]; ?>">Delete</a>
                </p>
            </article>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No projects found.</p>
    <?php endif; ?>
</main>

</body>
</html>
