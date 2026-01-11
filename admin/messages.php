<?php
require_once '../config.php';
require_once '../includes/database.php';
require_once 'includes/header.php';

$page_title = 'Gestion des Messages - GTS';
$message = '';
$erreur = '';

$pdo = getDB();

// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'modifier_statut') {
        $id = intval($_POST['id'] ?? 0);
        $statut = $_POST['statut'] ?? '';
        
        $stmt = $pdo->prepare("UPDATE messages_contact SET statut = ? WHERE id = ?");
        if ($stmt->execute([$statut, $id])) {
            $message = 'Statut du message modifié avec succès !';
        } else {
            $erreur = 'Erreur lors de la modification';
        }
    }
    
    if ($action === 'supprimer') {
        $id = intval($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("DELETE FROM messages_contact WHERE id = ?");
        if ($stmt->execute([$id])) {
            $message = 'Message supprimé avec succès !';
        } else {
            $erreur = 'Erreur lors de la suppression';
        }
    }
}

// Filtres
$filtre_statut = $_GET['statut'] ?? '';
$recherche = $_GET['recherche'] ?? '';

$sql = "SELECT * FROM messages_contact WHERE 1=1";
$params = [];

if ($filtre_statut) {
    $sql .= " AND statut = ?";
    $params[] = $filtre_statut;
}

if ($recherche) {
    $sql .= " AND (nom LIKE ? OR email LIKE ? OR sujet LIKE ?)";
    $params[] = "%$recherche%";
    $params[] = "%$recherche%";
    $params[] = "%$recherche%";
}

$sql .= " ORDER BY date_creation DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$messages = $stmt->fetchAll();

// Statistiques
$stmt = $pdo->query("SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN statut = 'non_lu' THEN 1 ELSE 0 END) as non_lus
    FROM messages_contact");
$stats = $stmt->fetch();
?>

<?php if ($message): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle"></i> <?php echo htmlspecialchars($message); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($erreur): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle"></i> <?php echo htmlspecialchars($erreur); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Statistiques -->
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card-admin">
            <h6 class="text-muted">Total Messages</h6>
            <h3 class="mb-0"><?php echo number_format($stats['total']); ?></h3>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card-admin">
            <h6 class="text-muted">Messages Non Lus</h6>
            <h3 class="mb-0 text-warning"><?php echo number_format($stats['non_lus']); ?></h3>
        </div>
    </div>
</div>

<div class="card-admin">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4><i class="bi bi-envelope me-2"></i>Gestion des Messages</h4>
    </div>
    
    <!-- Filtres -->
    <form method="GET" class="mb-4">
        <div class="row g-3">
            <div class="col-md-6">
                <input type="text" class="form-control" name="recherche" placeholder="Rechercher..." value="<?php echo htmlspecialchars($recherche); ?>">
            </div>
            <div class="col-md-4">
                <select class="form-select" name="statut">
                    <option value="">Tous les statuts</option>
                    <option value="non_lu" <?php echo $filtre_statut === 'non_lu' ? 'selected' : ''; ?>>Non lu</option>
                    <option value="lu" <?php echo $filtre_statut === 'lu' ? 'selected' : ''; ?>>Lu</option>
                    <option value="repondu" <?php echo $filtre_statut === 'repondu' ? 'selected' : ''; ?>>Répondu</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Filtrer</button>
            </div>
        </div>
    </form>
    
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Sujet</th>
                    <th>Date</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($messages)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">Aucun message trouvé</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($messages as $msg): ?>
                        <tr class="<?php echo $msg['statut'] === 'non_lu' ? 'table-warning' : ''; ?>">
                            <td><?php echo $msg['id']; ?></td>
                            <td><?php echo htmlspecialchars($msg['nom']); ?></td>
                            <td><?php echo htmlspecialchars($msg['email']); ?></td>
                            <td><?php echo htmlspecialchars($msg['sujet']); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($msg['date_creation'])); ?></td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo $msg['statut'] === 'non_lu' ? 'warning' : 
                                        ($msg['statut'] === 'repondu' ? 'success' : 'info'); 
                                ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $msg['statut'])); ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#modalMessage<?php echo $msg['id']; ?>">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalStatut<?php echo $msg['id']; ?>">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Supprimer ce message ?');">
                                    <input type="hidden" name="action" value="supprimer">
                                    <input type="hidden" name="id" value="<?php echo $msg['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        
                        <!-- Modal Voir Message -->
                        <div class="modal fade" id="modalMessage<?php echo $msg['id']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Message de <?php echo htmlspecialchars($msg['nom']); ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <strong>Email:</strong> <?php echo htmlspecialchars($msg['email']); ?><br>
                                            <strong>Sujet:</strong> <?php echo htmlspecialchars($msg['sujet']); ?><br>
                                            <strong>Date:</strong> <?php echo date('d/m/Y H:i', strtotime($msg['date_creation'])); ?>
                                        </div>
                                        <hr>
                                        <div>
                                            <strong>Message:</strong>
                                            <p class="mt-2"><?php echo nl2br(htmlspecialchars($msg['message'])); ?></p>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>?subject=Re: <?php echo urlencode($msg['sujet']); ?>" class="btn btn-primary">
                                            <i class="bi bi-reply"></i> Répondre
                                        </a>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Modal Modifier Statut -->
                        <div class="modal fade" id="modalStatut<?php echo $msg['id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Modifier le Statut</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST">
                                        <div class="modal-body">
                                            <input type="hidden" name="action" value="modifier_statut">
                                            <input type="hidden" name="id" value="<?php echo $msg['id']; ?>">
                                            <div class="mb-3">
                                                <label class="form-label">Statut</label>
                                                <select class="form-select" name="statut" required>
                                                    <option value="non_lu" <?php echo $msg['statut'] === 'non_lu' ? 'selected' : ''; ?>>Non lu</option>
                                                    <option value="lu" <?php echo $msg['statut'] === 'lu' ? 'selected' : ''; ?>>Lu</option>
                                                    <option value="repondu" <?php echo $msg['statut'] === 'repondu' ? 'selected' : ''; ?>>Répondu</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                            <button type="submit" class="btn btn-primary">Modifier</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

