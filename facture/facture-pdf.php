<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/pdf.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$achat_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($achat_id <= 0) {
    http_response_code(400);
    echo 'ID de facture manquant';
    exit;
}

$pdo = getDB();

// Récupère achat + utilisateur + cours
$stmt = $pdo->prepare("SELECT a.*, u.nom, u.prenom, u.email, u.telephone, u.niveau, c.titre AS cours_titre, c.matiere AS cours_matiere, m.nom AS module_nom
                        FROM achats a
                        JOIN utilisateurs u ON u.id = a.utilisateur_id
                        LEFT JOIN cours c ON c.id = a.cours_id
                        LEFT JOIN modules m ON m.id = a.module_id
                        WHERE a.id = ?");
$stmt->execute([$achat_id]);
$achat = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$achat) {
    http_response_code(404);
    echo 'Facture introuvable';
    exit;
}

// Restriction: proprietaire ou admin
if (!isset($_SESSION['utilisateur_id']) || ($_SESSION['role'] ?? null) !== 'admin') {
    if (($_SESSION['utilisateur_id'] ?? 0) !== (int)$achat['utilisateur_id']) {
        http_response_code(403);
        echo 'Accès non autorisé';
        exit;
    }
}

// Construire HTML à partir du template existant
ob_start();
// Satisfaire les attentes de facture.php
$_GET['id'] = $achat_id;
include __DIR__ . '/../facture.php';
$html = ob_get_clean();

$pdfBinary = genererPdfDepuisHtml($html);
if (!$pdfBinary) {
    // Fallback: afficher HTML
    echo $html;
    exit;
}

// Sauvegarde dans /factures/YYYY/
$year = date('Y', strtotime($achat['date_achat']));
$dir = __DIR__ . '/../factures/' . $year;
if (!is_dir($dir)) {
    mkdir($dir, 0775, true);
}

// Numéro de facture format fichier: GTS-YYYY-000001
$numero = 'GTS-' . $year . '-' . str_pad((string)$achat_id, 6, '0', STR_PAD_LEFT);
$filename = $numero . '.pdf';
$fullpath = $dir . '/' . $filename;
file_put_contents($fullpath, $pdfBinary);

// Chemin relatif pour DB
$relative = 'factures/' . $year . '/' . $filename;
ensureFacturePdfColumn();
setFacturePdfPath($achat_id, $relative);

// Télécharger le PDF
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . strlen($pdfBinary));
echo $pdfBinary;
exit;

