<?php
session_start();

// Admin-Session beenden und zurück zum Login leiten.
session_destroy();

header("Location: login.php");
exit;
