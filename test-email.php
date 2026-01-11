<?php
require_once 'includes/mailer.php';

$ok = envoyerEmail("mbayeadama669@gmail.com", "TEST GTS", "<h2>Test OK</h2>");

echo $ok ? "Email envoyé" : "Échec";
