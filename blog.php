<?php
include "includes/header.php";
include "includes/db.php";

// Projekte aus der Datenbank laden.
$stmt = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC");
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section>
    <h2>Here are my Projects:</h2>

    <!-- Link zum Backend-Login für die Projektverwaltung -->
    <p>
        <a href="admin/login.php">Admin Login</a>
    </p>

    <?php if (count($projects) > 0): ?>
        <?php foreach ($projects as $project): ?>
            <!-- Einzelnes Projekt aus der Datenbank -->
            <article class="project-card">
                <h3><?php echo htmlspecialchars($project["title"]); ?></h3>

                <p>
                    <strong>Category:</strong>
                    <?php echo htmlspecialchars($project["category"]); ?>
                </p>

                <p>
                    <?php echo nl2br(htmlspecialchars($project["description"])); ?>
                </p>
            </article>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No projects found.</p>
    <?php endif; ?>
</section>

<?php include "includes/footer.php"; ?>
