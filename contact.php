<?php
include "includes/header.php";

$success = "";
$error = "";

// Kontaktformular verarbeiten, wenn es abgeschickt wurde.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Eingaben aus dem Formular lesen und Leerzeichen entfernen.
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $message = trim($_POST["message"] ?? "");

    // Schutz gegen Manipulationen im E-Mail-Header.
    $safeEmailForHeader = str_replace(["\r", "\n"], "", $email);

    // Serverseitige Prüfung als Ergänzung zur JavaScript-Prüfung.
    if ($name === "" || $email === "" || $message === "") {
        $error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($message) < 10) {
        $error = "Please enter a message with at least 10 characters.";
    } else {
        // Empfänger und Betreff der Kontaktmail.
        $to = "p.schlichting@gmx.at";
        $subject = "New contact message from portfolio website";

        // Inhalt der E-Mail zusammenbauen.
        $mailBody = "Name: " . $name . "\n";
        $mailBody .= "Email: " . $email . "\n\n";
        $mailBody .= "Message:\n" . $message;

        // Absenderadresse passend zur aktuellen Domain erzeugen.
        $fromAddress = "no-reply@" . ($_SERVER["SERVER_NAME"] ?? "localhost");

        // E-Mail-Header vorbereiten.
        $headers = "From: Portfolio Website <" . $fromAddress . ">\r\n";
        $headers .= "Reply-To: " . $safeEmailForHeader . "\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        // Mailversand mit technischem Absender starten.
        $mailSent = mail($to, $subject, $mailBody, $headers, "-f" . $fromAddress);

        if ($mailSent) {
            $success = "Your message was sent successfully.";
        } else {
            $error = "The message could not be sent. Please contact me directly by email.";
        }
    }
}
?>

<section>
    <h2>Contact</h2>

    <p>
        You can contact me here:
        <a href="mailto:p.schlichting51@gmail.com">p.schlichting51@gmail.com</a>
    </p>

    <?php if ($success !== ""): ?>
        <p class="success-message"><?php echo htmlspecialchars($success); ?></p>
    <?php endif; ?>

    <?php if ($error !== ""): ?>
        <p class="form-message"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <!-- Kontaktformular mit JavaScript- und PHP-Prüfung -->
    <form id="contactForm" class="contact-form" action="contact.php" method="post" novalidate>
        <label for="name">Name</label>
        <input type="text" id="name" name="name">

        <label for="email">Email</label>
        <input type="email" id="email" name="email">

        <label for="message">Message</label>
        <textarea id="message" name="message" rows="5"></textarea>

        <p id="formMessage" class="form-message"></p>

        <button type="submit">Send</button>
    </form>

    <h3>Social Media</h3>

    <ul>
        <li><a href="https://www.instagram.com/phillipp_rico/" target="_blank" rel="noopener noreferrer">Instagram prv.</a></li>
        <li><a href="https://www.instagram.com/prschlichting_design/" target="_blank" rel="noopener noreferrer">Instagram design</a></li>
        <li><a href="https://www.instagram.com/prschlichting/" target="_blank" rel="noopener noreferrer">Instagram pub.</a></li>
    </ul>
</section>

<script src="assets/js/contact-validation.js"></script>

<?php include "includes/footer.php"; ?>
