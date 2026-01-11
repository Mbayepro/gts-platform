<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/premium.php';
require_once __DIR__ . '/../includes/mailer.php';

$pdo = getDB();

$email = 'qa.gts@test.local';
$niveau = 'seconde_s';
$now = date('Y-m-d H:i:s');

$u = getUtilisateurByEmail($email);
if (!$u) {
    $hash = password_hash('Test123!', PASSWORD_DEFAULT);
    $pdo->prepare("INSERT INTO utilisateurs(nom, prenom, email, telephone, role, statut, niveau, mot_de_passe, date_inscription) VALUES(?,?,?,?,?,?,?,?,?)")
        ->execute(['QA', 'GTS', $email, '', 'eleve', 'actif', $niveau, $hash, $now]);
    $u = getUtilisateurByEmail($email);
}
$utilisateur_id = (int)$u['id'];

$stmt = $pdo->prepare("SELECT * FROM modules WHERE statut='actif' AND (niveau = ? OR niveau = 'tous') ORDER BY date_creation DESC LIMIT 1");
$stmt->execute([$niveau]);
$module = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$module) {
    $slug = 'module-test-' . substr(md5(uniqid('', true)), 0, 6);
    $pdo->prepare("INSERT INTO modules(nom, slug, description, matiere, niveau, prix, image, actif, statut, date_creation) VALUES(?,?,?,?,?,?,?,?,?,?)")
        ->execute(['Module Test', $slug, 'Test facturation', 'mathematiques', $niveau, 3000, null, 1, 'actif', $now]);
    $stmt->execute([$niveau]);
    $module = $stmt->fetch(PDO::FETCH_ASSOC);
}
$module_id = (int)$module['id'];

$resPremium = activerPremiumAnnuel($utilisateur_id, $niveau, 'wave', 10000);
$resModule = activer_premium_module($utilisateur_id, $module_id, 'wave', (int)($module['prix'] ?? 3000));

$achats = getAchatsByUtilisateur($utilisateur_id);
$premiumPdf = null;
$modulePdf = null;
$premiumId = null;
$moduleId  = null;
foreach ($achats as $a) {
    if ($a['type_achat'] === 'annuel' && !$premiumPdf) {
        $premiumPdf = $a['facture_pdf'] ?? null;
        $premiumId  = $a['id'];
    }
    if ($a['type_achat'] === 'module' && !$modulePdf) {
        $modulePdf = $a['facture_pdf'] ?? null;
        $moduleId  = $a['id'];
    }
}

// Forcer sauvegarde PDF via utilitaire si non déjà fait
if ($premiumId) {
    $forcedPremium = creerEtSauvegarderFacturePdf($premiumId);
    if ($forcedPremium) {
        $premiumPdf = $premiumPdf ?: $forcedPremium;
    }
} else {
    $stmtP = $pdo->prepare("SELECT id FROM achats WHERE utilisateur_id = ? AND type_achat='annuel' ORDER BY id DESC LIMIT 1");
    $stmtP->execute([$utilisateur_id]);
    $rowP = $stmtP->fetch(PDO::FETCH_ASSOC);
    if ($rowP) {
        $premiumId = (int)$rowP['id'];
        $forcedPremium = creerEtSauvegarderFacturePdf($premiumId);
        if ($forcedPremium) {
            $premiumPdf = $forcedPremium;
        }
    }
}
if ($moduleId) {
    $forcedModule = creerEtSauvegarderFacturePdf($moduleId);
    if ($forcedModule) {
        $modulePdf = $modulePdf ?: $forcedModule;
    }
}

$premiumExists = $premiumPdf ? (is_readable(__DIR__ . '/../' . $premiumPdf) ? 'yes' : 'no') : 'no';
$moduleExists  = $modulePdf ? (is_readable(__DIR__ . '/../' . $modulePdf) ? 'yes' : 'no') : 'no';

$okSimpleMail = envoyerEmail($email, 'Test envoi simple GTS', '<p>Test OK</p>') ? 'yes' : 'no';

// Smoke test Dompdf
$dompdfLoaded = class_exists('Dompdf\\Dompdf') ? 'yes' : 'no';
$simplePdf = null;
if ($dompdfLoaded === 'yes') {
    $simplePdf = genererPdfDepuisHtml('<h1>Test Dompdf</h1>');
}
$simplePdfOk = ($simplePdf !== null) ? 'yes' : 'no';

$out = [
    'user' => $email,
    'premium_activation' => $resPremium ? 'ok' : 'fail',
    'module_activation'  => $resModule ? 'ok' : 'fail',
    'premium_achat_id' => $premiumId,
    'premium_facture_pdf_path' => $premiumPdf,
    'premium_facture_pdf_exists' => $premiumExists,
    'module_achat_id' => $moduleId,
    'module_facture_pdf_path' => $modulePdf,
    'module_facture_pdf_exists' => $moduleExists,
    'simple_email_sent' => $okSimpleMail,
    'dompdf_loaded' => $dompdfLoaded,
    'simple_pdf_generated' => $simplePdfOk
];

header('Content-Type: application/json');
echo json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
