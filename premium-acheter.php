<?php
require_once 'config.php';
require_once 'includes/database.php';
require_once 'includes/premium.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérification : utilisateur connecté + rôle élève
if (!isset($_SESSION['utilisateur_id']) || ($_SESSION['role'] ?? null) !== 'eleve') {
    $_SESSION['flash_error'] = "Veuillez vous connecter pour activer Premium.";
    header("Location: connexion.php");
    exit;
}

$utilisateur_id = (int)$_SESSION['utilisateur_id'];

// Vérification du niveau envoyé
if (empty($_POST['niveau'])) {
    $_SESSION['flash_error'] = "Niveau Premium non spécifié.";
    header("Location: dashboard.php");
    exit;
}

$niveau = trim($_POST['niveau']);

// Niveaux autorisés (adapter aux tiens si besoin)
$niveaux_valides = [
    'seconde_s',
    'premiere_s1',
    'premiere_s2',
    'terminale_s1',
    'terminale_s2'
];

if (!in_array($niveau, $niveaux_valides, true)) {
    $_SESSION['flash_error'] = "Niveau Premium invalide.";
    header("Location: dashboard.php");
    exit;
}

// Vérifier si déjà Premium annuel actif pour ce niveau
$premium_actuel = getPremiumAnnuel($utilisateur_id, $niveau);
if ($premium_actuel) {
    $_SESSION['flash_success'] = "Votre Premium est déjà actif pour ce niveau.";
    header("Location: dashboard.php");
    exit;
}

// Prix Premium Annuel en CFA
$prixPremium = 10000;

// Activation Premium Annuel (nouvelle fonction du premium.php PRO)
$ok = activerPremiumAnnuel(
    $utilisateur_id,  // id utilisateur
    $niveau,          // niveau (seconde_s, premiere_s1, etc.)
    "wave",           // API paiement à activer (PayDunya / Wave / OM) → Option 1: activation immédiate
    $prixPremium      // montant
);

if ($ok) {
    $_SESSION['flash_success'] = "Premium activé avec succès. Vous avez 1 an d'accès complet à tous les cours de ce niveau.";
} else {
    $_SESSION['flash_error'] = "Une erreur est survenue lors de l'activation Premium.";
}

header("Location: dashboard.php");
exit;
