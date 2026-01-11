<?php
require_once 'config.php';

// Destruction de la session
session_destroy();

// Redirection vers l'accueil
header('Location: index.php');
exit;
?>

