<?php
require_once '../config.php';
require_once '../includes/database.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['ordre'])) {
    $pdo = getDB();
    foreach ($data['ordre'] as $index => $idChapitre) {
        $stmt = $pdo->prepare("UPDATE chapitres SET ordre = ? WHERE id = ?");
        $stmt->execute([$index + 1, $idChapitre]);
    }
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false]);
}
