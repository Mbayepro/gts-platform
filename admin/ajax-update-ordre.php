<?php
require_once '../config.php';
require_once '../includes/database.php';

header('Content-Type: application/json; charset=utf-8');

// Optionnel : vérifier que l'utilisateur est admin (selon ta logique d'authentification)
// ex: require_once 'includes/auth.php'; vérifier $_SESSION['is_admin'] etc.

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Méthode non autorisée'
    ]);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Payload JSON invalide'
    ]);
    exit;
}

$cours_id = isset($data['cours_id']) ? (int)$data['cours_id'] : 0;
$ordreIds = isset($data['ordre']) && is_array($data['ordre']) ? $data['ordre'] : [];

if ($cours_id <= 0 || empty($ordreIds)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Paramètres manquants ou invalides'
    ]);
    exit;
}

$pdo = getDB();

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("
        UPDATE chapitres 
        SET ordre = :ordre 
        WHERE id = :id 
          AND cours_id = :cours_id
    ");

    $ordreNum = 1;
    foreach ($ordreIds as $chapitreId) {
        $chapitreId = (int)$chapitreId;
        if ($chapitreId <= 0) {
            continue;
        }

        $stmt->execute([
            ':ordre'    => $ordreNum,
            ':id'       => $chapitreId,
            ':cours_id' => $cours_id
        ]);

        $ordreNum++;
    }

    $pdo->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Ordre mis à jour avec succès'
    ]);
} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erreur serveur: ' . $e->getMessage()
    ]);
}
