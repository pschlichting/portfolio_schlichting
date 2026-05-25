<?php
session_start();
include "../includes/db.php";

$error = "";

// Loginformular verarbeiten.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    // Benutzer sicher per Prepared Statement aus der Datenbank laden.
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Passwort mit dem gespeicherten Hash vergleichen.
    if ($user && password_verify($password, $user["password_hash"])) {
        $_SESSION["admin_logged_in"] = true;
        $_SESSION["admin_username"] = $user["username"];

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<main class="content">
    <h2>Admin Login</h2>

    <?php if ($error !== ""): ?>
        <p class="form-message"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <!-- Loginformular für das Backend -->
    <form method="post" class="contact-form">
        <label for="username">Username</label>
        <input type="text" id="username" name="username">

        <label for="password">Password</label>
        <input type="password" id="password" name="password">

        <button type="submit">Login</button>
    </form>

    <p>
        <a href="../index.php">Back to website</a>
    </p>
</main>

</body>
</html>
