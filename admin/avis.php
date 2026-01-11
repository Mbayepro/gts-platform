<?php
require_once '../config.php';
require_once '../includes/database.php';
require_once 'includes/header.php';

$page_title = 'Modération des Avis - GTS';
$message = '';
$erreur = '';

$pdo = getDB();

// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'modifier_statut') {
        $id = intval($_POST['id'] ?? 0);
        $statut = $_POST['statut'] ?? '';
        
        $stmt = $pdo->prepare("UPDATE avis SET statut = ? WHERE id = ?");
        if ($stmt->execute([$statut, $id])) {
            // Mettre à jour la note moyenne du cours
            $stmt = $pdo->prepare("SELECT cours_id FROM avis WHERE id = ?");
            $stmt->execute([$id]);
            $avis = $stmt->fetch();
            
            if ($avis) {
                $stmt = $pdo->prepare("SELECT AVG(note) as moyenne, COUNT(*) as total FROM avis WHERE cours_id = ? AND statut = 'approuve'");
                $stmt->execute([$avis['cours_id']]);
                $stats = $stmt->fetch();
                
                $stmt = $pdo->prepare("UPDATE cours SET note_moyenne = ?, nombre_avis = ? WHERE id = ?");
                $stmt->execute([$stats['moyenne'] ?? 0, $stats['total'] ?? 0, $avis['cours_id']]);
            }
            
            $message = 'Statut de l\'avis modifié avec succès !';
        } else {
            $erreur = 'Erreur lors de la modification';
        }
    }
    
    if ($action === 'supprimer') {
        $id = intval($_POST['id'] ?? 0);
        
        // Récupérer le cours_id avant suppression
        $stmt = $pdo->prepare("SELECT cours_id FROM avis WHERE id = ?");
        $stmt->execute([$id]);
        $avis = $stmt->fetch();
        $cours_id = $avis['cours_id'];
        
        $stmt = $pdo->prepare("DELETE FROM avis WHERE id = ?");
        if ($stmt->execute([$id])) {
            // Mettre à jour la note moyenne du cours
            $stmt = $pdo->prepare("SELECT AVG(note) as moyenne, COUNT(*) as total FROM avis WHERE cours_id = ? AND statut = 'approuve'");
            $stmt->execute([$cours_id]);
            $stats = $stmt->fetch();
            
            $stmt = $pdo->prepare("UPDATE cours SET note_moyenne = ?, nombre_avis = ? WHERE id = ?");
            $stmt->execute([$stats['moyenne'] ?? 0, $stats['total'] ?? 0, $cours_id]);
            
            $message = 'Avis supprimé avec succès !';
        } else {
            $erreur = 'Erreur lors de la suppression';
        }
    }
}

// Filtres
$filtre_statut = $_GET['statut'] ?? '';
$recherche = $_GET['recherche'] ?? '';

$sql = "SELECT a.*, u.prenom, u.nom, u.email, c.titre as cours_titre
        FROM avis a
        JOIN utilisateurs u ON a.utilisateur_id = u.id
        JOIN cours c ON a.cours_id = c.id
        WHERE 1=1";
$params = [];

if ($filtre_statut) {
    $sql .= " AND a.statut = ?";
    $params[] = $filtre_statut;
}

if ($recherche) {
    $sql .= " AND (u.nom LIKE ? OR u.prenom LIKE ? OR c.titre LIKE ?)";
    $params[] = "%$recherche%";
    $params[] = "%$recherche%";
    $params[] = "%$recherche%";
}

$sql .= " ORDER BY a.date_creation DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$avis_liste = $stmt->fetchAll();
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

<div class="card-admin">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4><i class="bi bi-star me-2"></i>Modération des Avis</h4>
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
                    <option value="en_attente" <?php echo $filtre_statut === 'en_attente' ? 'selected' : ''; ?>>En attente</option>
                    <option value="approuve" <?php echo $filtre_statut === 'approuve' ? 'selected' : ''; ?>>Approuvé</option>
                    <option value="rejete" <?php echo $filtre_statut === 'rejete' ? 'selected' : ''; ?>>Rejeté</option>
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
                    <th>Élève</th>
                    <th>Cours</th>
                    <th>Note</th>
                    <th>Commentaire</th>
                    <th>Date</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($avis_liste)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted">Aucun avis trouvé</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($avis_liste as $avis): ?>
                        <tr>
                            <td><?php echo $avis['id']; ?></td>
                            <td>
                                <?php echo htmlspecialchars($avis['prenom'] . ' ' . $avis['nom']); ?><br>
                                <small class="text-muted"><?php echo htmlspecialchars($avis['email']); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($avis['cours_titre']); ?></td>
                            <td>
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="bi bi-star<?php echo $i <= $avis['note'] ? '-fill text-warning' : ''; ?>"></i>
                                <?php endfor; ?>
                                <span class="ms-2"><?php echo $avis['note']; ?>/5</span>
                            </td>
                            <td>
                                <?php if ($avis['commentaire']): ?>
                                    <button class="btn btn-sm btn-link p-0" data-bs-toggle="modal" data-bs-target="#modalCommentaire<?php echo $avis['id']; ?>">
                                        Voir commentaire
                                    </button>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('d/m/Y', strtotime($avis['date_creation'])); ?></td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo $avis['statut'] === 'approuve' ? 'success' : 
                                        ($avis['statut'] === 'en_attente' ? 'warning' : 'danger'); 
                                ?>">
                                    <?php echo ucfirst($avis['statut']); ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalStatut<?php echo $avis['id']; ?>">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Supprimer cet avis ?');">
                                    <input type="hidden" name="action" value="supprimer">
                                    <input type="hidden" name="id" value="<?php echo $avis['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        
                        <!-- Modal Commentaire -->
                        <?php if ($avis['commentaire']): ?>
                        <div class="modal fade" id="modalCommentaire<?php echo $avis['id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Commentaire</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p><?php echo nl2br(htmlspecialchars($avis['commentaire'])); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Modal Modifier Statut -->
                        <div class="modal fade" id="modalStatut<?php echo $avis['id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Modifier le Statut</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST">
                                        <div class="modal-body">
                                            <input type="hidden" name="action" value="modifier_statut">
                                            <input type="hidden" name="id" value="<?php echo $avis['id']; ?>">
                                            <div class="mb-3">
                                                <label class="form-label">Statut</label>
                                                <select class="form-select" name="statut" required>
                                                    <option value="en_attente" <?php echo $avis['statut'] === 'en_attente' ? 'selected' : ''; ?>>En attente</option>
                                                    <option value="approuve" <?php echo $avis['statut'] === 'approuve' ? 'selected' : ''; ?>>Approuvé</option>
                                                    <option value="rejete" <?php echo $avis['statut'] === 'rejete' ? 'selected' : ''; ?>>Rejeté</option>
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

