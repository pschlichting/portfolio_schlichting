<?php
session_start();

include "includes/header.php";

// Einfaches Passwort für den geschützten Downloadbereich.
$downloadPassword = "school123";
$error = "";

// Passwort prüfen, wenn das Formular abgeschickt wurde.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $enteredPassword = trim($_POST["password"] ?? "");

    if ($enteredPassword === $downloadPassword) {
        // Downloadbereich in der aktuellen Session freischalten.
        $_SESSION["downloads_unlocked"] = true;
    } else {
        $error = "Wrong password. Please try again.";
    }
}

// Prüfen, ob der Downloadbereich bereits freigeschaltet ist.
$downloadsUnlocked = isset($_SESSION["downloads_unlocked"]) && $_SESSION["downloads_unlocked"] === true;
?>

<section>
    <h2>Downloads</h2>

    <?php if (!$downloadsUnlocked): ?>
        <p>
            Please enter the password to access the download area.
        </p>

        <?php if ($error !== ""): ?>
            <p class="form-message"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <!-- Passwortformular für Downloads -->
        <form method="post" class="contact-form">
            <label for="password">Password</label>
            <input type="password" id="password" name="password">

            <button type="submit">Unlock Downloads</button>
        </form>
    <?php else: ?>
        <p class="success-message">
            Download area unlocked.
        </p>

        <p>
            <a href="lock-downloads.php">Lock download area</a>
        </p>

        <!-- Downloadlinks werden erst nach Passwortfreigabe angezeigt -->
        <ul class="download-list">
            <li>
                <a href="download-file.php?file=cv">Download CV</a>
            </li>
            <li>
                <a href="download-file.php?file=project">Download Project Documentation</a>
            </li>
        </ul>
    <?php endif; ?>
</section>

<?php include "includes/footer.php"; ?>
