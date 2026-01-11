<?php
require_once 'config.php';
require_once 'includes/database.php';
require_once 'includes/premium.php';
require_once 'includes/flash.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: modules.php');
    exit;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$utilisateur_id = $_SESSION['utilisateur_id'] ?? 0;
$role = $_SESSION['role'] ?? null;

$module_id = isset($_POST['module_id']) ? (int)$_POST['module_id'] : 0;

if ($utilisateur_id <= 0 || $role !== 'eleve') {
    setFlash('error', "Veuillez vous connecter en tant qu'élève.");
    header('Location: connexion.php?redirect=module-detail.php?id=' . $module_id);
    exit;
}

$module = getModuleById($module_id);
if (!$module) {
    setFlash('error', 'Module introuvable.');
    header('Location: modules.php');
    exit;
}

// Déjà possédé ?
if (utilisateurPossedeModule($utilisateur_id, $module_id)) {
    setFlash('success', 'Vous avez déjà ce module.');
    header('Location: module-detail.php?id=' . $module_id);
    exit;
}

// Paiement simplifié (Option 1) : activation immédiate
$methode = 'wave';
// API paiement à activer (PayDunya / Wave / OM):
// ici, paiement simulé et activation immédiate Option 1
$prix    = (int)($module['prix'] ?? 10000);

$ok = activer_premium_module($utilisateur_id, $module_id, $methode, $prix);

if ($ok) {
    setFlash('success', 'Achat du module confirmé. Accès activé.');
} else {
    setFlash('error', "Une erreur est survenue lors de l'activation du module.");
}

header('Location: module-detail.php?id=' . $module_id);
exit;

