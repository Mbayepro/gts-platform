<?php

// MODE : sandbox (test) ou live (production)
define('PAYDUNYA_MODE', 'sandbox');

// Clés PayDunya – SANDBOX pour le moment
define('PAYDUNYA_MASTER_KEY', 'YOUR_MASTER_KEY');
define('PAYDUNYA_PUBLIC_KEY', 'YOUR_PUBLIC_KEY');
define('PAYDUNYA_PRIVATE_KEY', 'YOUR_PRIVATE_KEY');
define('PAYDUNYA_TOKEN', 'YOUR_TOKEN');

// URLs de notification automatiques
define('PAYDUNYA_RETURN_URL', SITE_URL . 'paydunya-retour.php');
define('PAYDUNYA_CANCEL_URL', SITE_URL . 'paydunya-annulation.php');
define('PAYDUNYA_NOTIFICATION_URL', SITE_URL . 'paydunya-notification.php');
