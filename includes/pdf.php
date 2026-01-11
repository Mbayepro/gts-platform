<?php
// Charger l'autoload Composer si présent
$autoload = __DIR__ . '/../vendor/autoload.php';
if (file_exists($autoload)) {
    require_once $autoload;
}

function genererPdfDepuisHtml(string $html): ?string {
    $class = 'Dompdf\\Dompdf';
    if (!class_exists($class)) {
        return null;
    }
    try {
        $dompdf = new $class();
        if (method_exists($dompdf, 'set_option')) {
            $dompdf->set_option('isRemoteEnabled', true);
        }
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        return $dompdf->output();
    } catch (Throwable $e) {
        error_log('PDF generation error: ' . $e->getMessage());
        return null;
    }
}

function creerEtSauvegarderFacturePdf(int $achat_id): ?string {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM achats WHERE id = ?");
    $stmt->execute([$achat_id]);
    $a = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$a) return null;
    ob_start();
    $_GET['id'] = $achat_id;
    if (!defined('FACTURE_RENDER_CONTEXT')) {
        define('FACTURE_RENDER_CONTEXT', 'internal');
    }
    include __DIR__ . '/../facture.php';
    $html = ob_get_clean();
    $pdf = genererPdfDepuisHtml($html);
    if (!$pdf) return null;
    $year = date('Y', strtotime($a['date_achat']));
    $dir = __DIR__ . '/../factures/' . $year;
    if (!is_dir($dir)) mkdir($dir, 0775, true);
    $num = 'GTS-' . $year . '-' . str_pad((string)$achat_id, 6, '0', STR_PAD_LEFT);
    $file = $num . '.pdf';
    $full = $dir . '/' . $file;
    file_put_contents($full, $pdf);
    $relative = 'factures/' . $year . '/' . $file;
    ensureFacturePdfColumn();
    setFacturePdfPath($achat_id, $relative);
    return $relative;
}
